<?php

declare(strict_types=1);

namespace App\Domains\DigitalStory\Actions;

use App\Domains\DigitalStory\Models\DigitalStory;
use App\Domains\DigitalStory\Models\StoryTrack;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DeleteStoryTrackAction
{
    /**
     * Delete a track from the library safely, preserving physical file if still referenced by published stories.
     */
    public function execute(StoryTrack $track): void
    {
        DB::transaction(function () use ($track): void {
            $path = $track->file_path;
            $track->delete();

            $isLocalStorage = $path
                && ! str_starts_with($path, 'http://')
                && ! str_starts_with($path, 'https://')
                && ! str_starts_with(ltrim($path, '/'), 'music/');

            if ($isLocalStorage && ! DigitalStory::where('audio_path', $path)->exists() && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        });
    }
}
