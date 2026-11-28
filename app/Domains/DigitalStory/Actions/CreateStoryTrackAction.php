<?php

declare(strict_types=1);

namespace App\Domains\DigitalStory\Actions;

use App\Domains\DigitalStory\Models\StoryTrack;
use DomainException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CreateStoryTrackAction
{
    /**
     * Store a reusable music track in the CMS library inside a DB transaction.
     *
     * @param array<string, mixed> $payload
     *
     * @throws DomainException
     */
    public function execute(array $payload, ?UploadedFile $audioFile = null): StoryTrack
    {
        return DB::transaction(function () use ($payload, $audioFile): StoryTrack {
            $filePath = ! empty($payload['file_path']) ? (string) $payload['file_path'] : null;

            if ($audioFile !== null) {
                if (! $audioFile->isValid()) {
                    throw new DomainException('File audio yang diunggah tidak valid atau rusak.');
                }

                $ext = $audioFile->getClientOriginalExtension() ?: 'mp3';
                $filename = 'track_' . Str::uuid()->toString() . '.' . $ext;
                $filePath = $audioFile->storeAs('stories/tracks', $filename, 'public');
            } elseif ($filePath === null && ! empty($payload['audio_url'])) {
                $filePath = trim((string) $payload['audio_url']);
            }

            if (empty($filePath)) {
                throw new DomainException('Harap unggah file audio atau masukkan URL audio yang valid.');
            }

            $title = trim((string) ($payload['title'] ?? ''));
            if ($title === '') {
                $title = $audioFile !== null
                    ? pathinfo($audioFile->getClientOriginalName(), PATHINFO_FILENAME)
                    : 'Lagu Tanpa Judul';
            }

            $startSec = isset($payload['default_start_sec']) && $payload['default_start_sec'] !== ''
                ? max(0.0, (float) $payload['default_start_sec'])
                : 0.0;

            $endSec = isset($payload['default_end_sec']) && $payload['default_end_sec'] !== ''
                ? max(0.0, (float) $payload['default_end_sec'])
                : null;

            return StoryTrack::create([
                'title' => Str::limit($title, 150, ''),
                'artist' => ! empty($payload['artist']) ? trim((string) $payload['artist']) : null,
                'category' => ! empty($payload['category']) ? trim((string) $payload['category']) : 'umum',
                'file_path' => $filePath,
                'default_start_sec' => $startSec,
                'default_end_sec' => $endSec,
            ]);
        });
    }
}
