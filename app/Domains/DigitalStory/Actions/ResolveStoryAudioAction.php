<?php

declare(strict_types=1);

namespace App\Domains\DigitalStory\Actions;

use App\Domains\DigitalStory\Models\DigitalStory;
use App\Domains\DigitalStory\Models\StoryTrack;
use DomainException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ResolveStoryAudioAction
{
    public function __construct(
        private readonly CreateStoryTrackAction $createStoryTrackAction,
    ) {
    }

    /**
     * Resolve story audio path, title, and optional reusable track reference.
     *
     * @param array<string, mixed> $payload
     * @return array{audio_path: ?string, audio_title: ?string, story_track_id: ?int}
     *
     * @throws DomainException
     */
    public function execute(
        array $payload,
        ?UploadedFile $audioFile = null,
        ?DigitalStory $existingStory = null,
    ): array {
        $resolvedTitle = ! empty($payload['audio_title'])
            ? trim((string) $payload['audio_title'])
            : ($existingStory?->audio_title ?: null);

        // 1. New audio file upload takes precedence
        if ($audioFile instanceof UploadedFile) {
            if (! $audioFile->isValid()) {
                throw new DomainException('File audio yang diunggah tidak valid atau rusak.');
            }

            $this->cleanupReplacedSingleUseAudio($existingStory);

            if (! empty($payload['save_to_track_library'])) {
                $track = $this->createStoryTrackAction->execute([
                    'title' => $resolvedTitle ?: pathinfo($audioFile->getClientOriginalName(), PATHINFO_FILENAME),
                    'category' => (string) ($payload['track_category'] ?? 'umum'),
                    'default_start_sec' => $payload['audio_start_sec'] ?? 0,
                    'default_end_sec' => $payload['audio_end_sec'] ?? null,
                ], $audioFile);

                return [
                    'audio_path' => $track->file_path,
                    'audio_title' => $resolvedTitle ?: $track->display_title,
                    'story_track_id' => $track->id,
                ];
            }

            $ext = $audioFile->getClientOriginalExtension() ?: 'mp3';
            $filename = 'audio_' . Str::uuid()->toString() . '.' . $ext;
            $storedPath = $audioFile->storeAs('stories/audio', $filename, 'public');

            return [
                'audio_path' => $storedPath,
                'audio_title' => $resolvedTitle ?: pathinfo($audioFile->getClientOriginalName(), PATHINFO_FILENAME),
                'story_track_id' => null,
            ];
        }

        // 2. Reusable track selected from CMS library
        if (! empty($payload['selected_track_id'])) {
            $track = StoryTrack::find((int) $payload['selected_track_id']);
            if ($track) {
                if ($existingStory && $existingStory->audio_path !== $track->file_path) {
                    $this->cleanupReplacedSingleUseAudio($existingStory);
                }

                return [
                    'audio_path' => $track->file_path,
                    'audio_title' => $resolvedTitle ?: $track->display_title,
                    'story_track_id' => $track->id,
                ];
            }
        }

        // 3. Explicit external URL fallback
        if (! empty($payload['audio_url'])) {
            return [
                'audio_path' => trim((string) $payload['audio_url']),
                'audio_title' => $resolvedTitle,
                'story_track_id' => null,
            ];
        }

        return [
            'audio_path' => $existingStory?->audio_path,
            'audio_title' => $resolvedTitle,
            'story_track_id' => $existingStory?->story_track_id,
        ];
    }

    /**
     * Delete old single-use local audio only if it is not part of the reusable library or shared.
     */
    private function cleanupReplacedSingleUseAudio(?DigitalStory $existingStory): void
    {
        if (! $existingStory || ! $existingStory->audio_path) {
            return;
        }

        $oldPath = $existingStory->audio_path;
        if (
            str_starts_with($oldPath, 'http://')
            || str_starts_with($oldPath, 'https://')
            || str_starts_with($oldPath, 'stories/tracks/')
            || str_starts_with(ltrim($oldPath, '/'), 'music/')
        ) {
            return;
        }

        $isShared = DigitalStory::where('id', '!=', $existingStory->id)->where('audio_path', $oldPath)->exists()
            || StoryTrack::where('file_path', $oldPath)->exists();

        if (! $isShared && Storage::disk('public')->exists($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }
    }
}
