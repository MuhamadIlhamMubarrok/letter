<?php

declare(strict_types=1);

namespace App\Domains\DigitalStory\Actions;

use App\Domains\DigitalStory\Models\StoryOccasion;
use Illuminate\Support\Facades\DB;

class DeleteStoryOccasionAction
{
    /**
     * Delete an occasion category safely (existing stories preserve snapshot in metadata).
     */
    public function execute(StoryOccasion $occasion): void
    {
        DB::transaction(function () use ($occasion): void {
            $wasDefault = $occasion->is_default;
            $occasion->delete();

            if ($wasDefault) {
                $replacement = StoryOccasion::ordered()->first();
                if ($replacement) {
                    $replacement->update(['is_default' => true]);
                }
            }
        });
    }
}
