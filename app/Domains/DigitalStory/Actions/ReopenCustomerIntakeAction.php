<?php

declare(strict_types=1);

namespace App\Domains\DigitalStory\Actions;

use App\Domains\DigitalStory\Enums\StoryFulfillmentStatus;
use App\Domains\DigitalStory\Models\DigitalStory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReopenCustomerIntakeAction
{
    /**
     * Reopen a customer self-service intake link so the customer can revise submitted data.
     */
    public function execute(DigitalStory $story): DigitalStory
    {
        return DB::transaction(function () use ($story): DigitalStory {
            if (empty($story->intake_token)) {
                $token = Str::random(40);
                while (DigitalStory::where('intake_token', $token)->exists()) {
                    $token = Str::random(40);
                }
                $story->intake_token = $token;
            }

            $story->intake_unlocked = true;
            $story->fulfillment_status = StoryFulfillmentStatus::PENDING_CONTENT;
            $story->save();

            return $story->refresh();
        });
    }
}
