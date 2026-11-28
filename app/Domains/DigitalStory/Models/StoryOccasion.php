<?php

declare(strict_types=1);

namespace App\Domains\DigitalStory\Models;

use App\Domains\DigitalStory\Enums\OccasionDateMode;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StoryOccasion extends Model
{
    use HasFactory;

    protected $table = 'story_occasions';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'slug',
        'name',
        'icon',
        'date_label',
        'date_mode',
        'date_badge_prefix',
        'title_placeholder',
        'envelope_subtitle',
        'greeting_badge',
        'greeting_subtitle',
        'footer_tagline',
        'show_romantic_extras',
        'is_default',
        'sort_order',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'date_mode' => OccasionDateMode::class,
        'show_romantic_extras' => 'boolean',
        'is_default' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Stories associated with this occasion.
     *
     * @return HasMany<DigitalStory, $this>
     */
    public function stories(): HasMany
    {
        return $this->hasMany(DigitalStory::class, 'occasion_id');
    }

    /**
     * Order occasions with default first, then custom sort order.
     *
     * @param Builder<StoryOccasion> $query
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderByDesc('is_default')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    /**
     * Convert occasion config into a self-contained snapshot array for metadata and frontend state.
     *
     * @return array<string, mixed>
     */
    public function toSnapshotArray(): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'name' => $this->name,
            'icon' => $this->icon ?: '💌',
            'date_label' => $this->date_label ?: 'Tanggal Momen Spesial (Opsional)',
            'date_mode' => $this->date_mode?->value ?? OccasionDateMode::DATE_BADGE->value,
            'date_badge_prefix' => $this->date_badge_prefix ?: '📅 Momen Spesial',
            'title_placeholder' => $this->title_placeholder ?: 'Contoh: Pesan Spesial Untukmu',
            'envelope_subtitle' => $this->envelope_subtitle ?: 'Ada pesan spesial buat kamu...',
            'greeting_badge' => $this->greeting_badge ?: '✨ Pesan Spesial Untukmu ✨',
            'greeting_subtitle' => $this->greeting_subtitle ?: 'Ditulis dengan tulus dan penuh kehangatan',
            'footer_tagline' => $this->footer_tagline ?: 'With Warmest Wishes',
            'show_romantic_extras' => (bool) $this->show_romantic_extras,
        ];
    }

    /**
     * Fallback configuration for legacy stories created before occasion categories existed.
     *
     * @return array<string, mixed>
     */
    public static function legacyRomanticFallback(): array
    {
        return [
            'id' => null,
            'slug' => 'anniversary',
            'name' => 'Pasangan / Anniversary',
            'icon' => '💕',
            'date_label' => 'Tanggal Jadian / Anniversary (Opsional)',
            'date_mode' => OccasionDateMode::COUNT_UP->value,
            'date_badge_prefix' => '⏳ Momen Spesial',
            'title_placeholder' => 'Contoh: Untuk Dinda Tercinta di Hari Anniversary ke-3',
            'envelope_subtitle' => 'Ada kiriman rahasia buat kamu...',
            'greeting_badge' => '✨ Halo Manusia Favoritku! ✨',
            'greeting_subtitle' => 'Ditulis dengan penuh rasa sayang & sedikit baper ❤️',
            'footer_tagline' => 'Forever & Always With Love',
            'show_romantic_extras' => true,
        ];
    }
}
