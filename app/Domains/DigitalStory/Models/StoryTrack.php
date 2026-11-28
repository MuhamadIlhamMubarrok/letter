<?php

declare(strict_types=1);

namespace App\Domains\DigitalStory\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class StoryTrack extends Model
{
    use HasFactory;

    protected $table = 'story_tracks';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'artist',
        'category',
        'file_path',
        'default_start_sec',
        'default_end_sec',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'default_start_sec' => 'float',
        'default_end_sec' => 'float',
    ];

    /**
     * Stories referencing this track.
     *
     * @return HasMany<DigitalStory, $this>
     */
    public function stories(): HasMany
    {
        return $this->hasMany(DigitalStory::class, 'story_track_id');
    }

    /**
     * Order tracks newest first.
     *
     * @param Builder<StoryTrack> $query
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderByDesc('id');
    }

    /**
     * Resolve dynamic public playback URL from relative storage path or external URL.
     */
    public function getAudioUrlAttribute(): string
    {
        if (str_starts_with($this->file_path, 'http://') || str_starts_with($this->file_path, 'https://')) {
            return $this->file_path;
        }

        return Storage::disk('public')->url($this->file_path);
    }

    /**
     * Formatted title including artist when present.
     */
    public function getDisplayTitleAttribute(): string
    {
        return $this->artist ? "{$this->artist} - {$this->title}" : $this->title;
    }

    /**
     * Convert track into lightweight array for AlpineJS UI.
     *
     * @return array<string, mixed>
     */
    public function toPickerArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'artist' => $this->artist,
            'display_title' => $this->display_title,
            'category' => $this->category,
            'audio_url' => $this->audio_url,
            'is_local' => ! str_starts_with($this->file_path, 'http://') && ! str_starts_with($this->file_path, 'https://'),
            'default_start_sec' => (float) ($this->default_start_sec ?? 0),
            'default_end_sec' => $this->default_end_sec !== null ? (float) $this->default_end_sec : null,
        ];
    }
}
