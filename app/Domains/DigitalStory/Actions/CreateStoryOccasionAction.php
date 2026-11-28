<?php

declare(strict_types=1);

namespace App\Domains\DigitalStory\Actions;

use App\Domains\DigitalStory\Enums\OccasionDateMode;
use App\Domains\DigitalStory\Models\StoryOccasion;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CreateStoryOccasionAction
{
    /**
     * Create a new digital letter occasion category.
     *
     * @param array<string, mixed> $payload
     */
    public function execute(array $payload): StoryOccasion
    {
        return DB::transaction(function () use ($payload): StoryOccasion {
            $baseSlug = Str::slug((string) $payload['name']) ?: 'kategori-momen';
            $slug = $baseSlug;
            $suffix = 1;

            while (StoryOccasion::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . (++$suffix);
            }

            $isDefault = (bool) ($payload['is_default'] ?? false);
            if ($isDefault) {
                StoryOccasion::query()->update(['is_default' => false]);
            }

            $nextOrder = ((int) StoryOccasion::max('sort_order')) + 1;

            return StoryOccasion::create([
                'slug' => $slug,
                'name' => trim((string) $payload['name']),
                'icon' => trim((string) ($payload['icon'] ?? '💌')) ?: '💌',
                'date_label' => trim((string) ($payload['date_label'] ?? '')) ?: 'Tanggal Momen Spesial (Opsional)',
                'date_mode' => $payload['date_mode'] ?? OccasionDateMode::DATE_BADGE->value,
                'date_badge_prefix' => trim((string) ($payload['date_badge_prefix'] ?? '')) ?: null,
                'title_placeholder' => trim((string) ($payload['title_placeholder'] ?? '')) ?: null,
                'envelope_subtitle' => trim((string) ($payload['envelope_subtitle'] ?? '')) ?: null,
                'greeting_badge' => trim((string) ($payload['greeting_badge'] ?? '')) ?: null,
                'greeting_subtitle' => trim((string) ($payload['greeting_subtitle'] ?? '')) ?: null,
                'footer_tagline' => trim((string) ($payload['footer_tagline'] ?? '')) ?: null,
                'show_romantic_extras' => (bool) ($payload['show_romantic_extras'] ?? false),
                'is_default' => $isDefault,
                'sort_order' => (int) ($payload['sort_order'] ?? $nextOrder),
            ]);
        });
    }
}
