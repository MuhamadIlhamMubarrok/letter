<?php

declare(strict_types=1);

namespace App\Domains\DigitalStory\Actions;

use App\Domains\DigitalStory\Enums\OccasionDateMode;
use App\Domains\DigitalStory\Models\StoryOccasion;
use Illuminate\Support\Facades\DB;

class UpdateStoryOccasionAction
{
    /**
     * Update an existing digital letter occasion category.
     *
     * @param array<string, mixed> $payload
     */
    public function execute(StoryOccasion $occasion, array $payload): StoryOccasion
    {
        return DB::transaction(function () use ($occasion, $payload): StoryOccasion {
            $isDefault = (bool) ($payload['is_default'] ?? $occasion->is_default);
            if ($isDefault && ! $occasion->is_default) {
                StoryOccasion::where('id', '!=', $occasion->id)->update(['is_default' => false]);
            }

            $occasion->update([
                'name' => trim((string) ($payload['name'] ?? $occasion->name)),
                'icon' => trim((string) ($payload['icon'] ?? $occasion->icon)) ?: '💌',
                'date_label' => trim((string) ($payload['date_label'] ?? $occasion->date_label)) ?: 'Tanggal Momen Spesial (Opsional)',
                'date_mode' => $payload['date_mode'] ?? $occasion->date_mode?->value ?? OccasionDateMode::DATE_BADGE->value,
                'date_badge_prefix' => trim((string) ($payload['date_badge_prefix'] ?? '')) ?: null,
                'title_placeholder' => trim((string) ($payload['title_placeholder'] ?? '')) ?: null,
                'envelope_subtitle' => trim((string) ($payload['envelope_subtitle'] ?? '')) ?: null,
                'greeting_badge' => trim((string) ($payload['greeting_badge'] ?? '')) ?: null,
                'greeting_subtitle' => trim((string) ($payload['greeting_subtitle'] ?? '')) ?: null,
                'footer_tagline' => trim((string) ($payload['footer_tagline'] ?? '')) ?: null,
                'show_romantic_extras' => array_key_exists('show_romantic_extras', $payload)
                    ? (bool) $payload['show_romantic_extras']
                    : $occasion->show_romantic_extras,
                'is_default' => $isDefault,
            ]);

            return $occasion->refresh();
        });
    }
}
