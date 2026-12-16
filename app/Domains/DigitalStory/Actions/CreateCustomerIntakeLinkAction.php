<?php

declare(strict_types=1);

namespace App\Domains\DigitalStory\Actions;

use App\Domains\DigitalStory\Enums\StoryDurationPlan;
use App\Domains\DigitalStory\Enums\StoryFulfillmentStatus;
use App\Domains\DigitalStory\Enums\StoryStatus;
use App\Domains\DigitalStory\Enums\StoryTemplateTheme;
use App\Domains\DigitalStory\Enums\StoryType;
use App\Domains\DigitalStory\Models\DigitalStory;
use App\Domains\DigitalStory\Templates\StoryTemplateRegistry;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CreateCustomerIntakeLinkAction
{
    public function __construct(
        private readonly StoryTemplateRegistry $templateRegistry,
    ) {
    }

    /**
     * Create a DRAFT order slot with a unique self-service intake token for the customer.
     *
     * @param array<string, mixed> $payload
     */
    public function execute(array $payload): DigitalStory
    {
        return DB::transaction(function () use ($payload): DigitalStory {
            $storyType = $payload['story_type'] instanceof StoryType
                ? $payload['story_type']
                : StoryType::from((string) $payload['story_type']);

            $durationPlan = $payload['duration_plan'] instanceof StoryDurationPlan
                ? $payload['duration_plan']
                : StoryDurationPlan::from((string) $payload['duration_plan']);

            $slug = 'draft-' . strtolower(Str::random(10));
            while (DigitalStory::where('slug', $slug)->exists()) {
                $slug = 'draft-' . strtolower(Str::random(12));
            }

            $token = Str::random(40);
            while (DigitalStory::where('intake_token', $token)->exists()) {
                $token = Str::random(40);
            }

            $trackingCode = ! empty($payload['tracking_code'])
                ? strtoupper(trim((string) $payload['tracking_code']))
                : null;
            $orderCode = ! empty($payload['order_code'])
                ? trim((string) $payload['order_code'])
                : $trackingCode;
            $orderLabel = $orderCode ? ' (' . $orderCode . ')' : '';

            return DigitalStory::create([
                'order_code' => $orderCode,
                'tracking_code' => $trackingCode,
                'customer_phone' => ! empty($payload['customer_phone']) ? trim((string) $payload['customer_phone']) : null,
                'notes' => ! empty($payload['notes']) ? trim((string) $payload['notes']) : null,
                'slug' => $slug,
                'intake_token' => $token,
                'intake_unlocked' => false,
                'story_type' => $storyType,
                'template_key' => $this->templateRegistry->defaultForType($storyType),
                'duration_plan' => $durationPlan,
                'status' => StoryStatus::DRAFT,
                'fulfillment_status' => StoryFulfillmentStatus::PENDING_CONTENT,
                'theme' => StoryTemplateTheme::ROMANTIC_ROSE,
                'title' => 'Menunggu Data Pemesan' . $orderLabel,
                'sender_name' => 'Pemesan',
                'recipient_name' => 'Penerima',
                'message' => 'Menunggu pengisian data dari customer.',
                'expired_at' => null,
                'published_at' => null,
                'views_count' => 0,
            ]);
        });
    }
}
