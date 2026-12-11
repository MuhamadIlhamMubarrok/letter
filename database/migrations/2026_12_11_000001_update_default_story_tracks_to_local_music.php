<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const LEGACY_MIXKIT_PATHS = [
        'https://assets.mixkit.co/music/preview/mixkit-romantic-moment-1144.mp3',
        'https://assets.mixkit.co/music/preview/mixkit-wedding-acoustic-guitar-384.mp3',
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $defaultPath = (string) config(
            'digital_story.default_audio.path',
            'music/Christina Perri - A Thousand Years Piano Cover with Strings (with Lyrics & PIANO SHEET).mp3'
        );
        $defaultTitle = (string) config(
            'digital_story.default_audio.track_title',
            'A Thousand Years (Piano Cover)'
        );
        $defaultArtist = (string) config(
            'digital_story.default_audio.artist',
            'Christina Perri'
        );
        $defaultDisplayTitle = (string) config(
            'digital_story.default_audio.title',
            'Christina Perri - A Thousand Years (Piano Cover)'
        );

        DB::transaction(function () use ($defaultPath, $defaultTitle, $defaultArtist, $defaultDisplayTitle): void {
            $now = now();

            $existingLocal = DB::table('story_tracks')
                ->where('file_path', $defaultPath)
                ->first();

            $legacyTracks = DB::table('story_tracks')
                ->whereIn('file_path', self::LEGACY_MIXKIT_PATHS)
                ->orderBy('id')
                ->get();

            $canonicalTrackId = $existingLocal?->id;

            if ($canonicalTrackId === null && $legacyTracks->isNotEmpty()) {
                $firstLegacy = $legacyTracks->first();
                $canonicalTrackId = $firstLegacy->id;

                DB::table('story_tracks')
                    ->where('id', $canonicalTrackId)
                    ->update([
                        'title' => $defaultTitle,
                        'artist' => $defaultArtist,
                        'category' => 'romantis',
                        'file_path' => $defaultPath,
                        'default_start_sec' => 0,
                        'default_end_sec' => null,
                        'updated_at' => $now,
                    ]);
            } elseif ($canonicalTrackId === null) {
                $canonicalTrackId = DB::table('story_tracks')->insertGetId([
                    'title' => $defaultTitle,
                    'artist' => $defaultArtist,
                    'category' => 'romantis',
                    'file_path' => $defaultPath,
                    'default_start_sec' => 0,
                    'default_end_sec' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            $redundantLegacyIds = $legacyTracks
                ->pluck('id')
                ->filter(fn ($id): bool => (int) $id !== (int) $canonicalTrackId)
                ->values()
                ->all();

            if (! empty($redundantLegacyIds)) {
                DB::table('digital_stories')
                    ->whereIn('story_track_id', $redundantLegacyIds)
                    ->update([
                        'story_track_id' => $canonicalTrackId,
                        'audio_path' => $defaultPath,
                        'audio_title' => $defaultDisplayTitle,
                        'updated_at' => $now,
                    ]);

                DB::table('story_tracks')
                    ->whereIn('id', $redundantLegacyIds)
                    ->delete();
            }

            DB::table('digital_stories')
                ->whereIn('audio_path', self::LEGACY_MIXKIT_PATHS)
                ->update([
                    'story_track_id' => $canonicalTrackId,
                    'audio_path' => $defaultPath,
                    'audio_title' => $defaultDisplayTitle,
                    'updated_at' => $now,
                ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $defaultPath = (string) config(
            'digital_story.default_audio.path',
            'music/Christina Perri - A Thousand Years Piano Cover with Strings (with Lyrics & PIANO SHEET).mp3'
        );

        DB::transaction(function () use ($defaultPath): void {
            $now = now();

            $localTrack = DB::table('story_tracks')
                ->where('file_path', $defaultPath)
                ->first();

            if ($localTrack) {
                DB::table('story_tracks')
                    ->where('id', $localTrack->id)
                    ->update([
                        'title' => 'Acoustic Melody of Love',
                        'artist' => 'Maja Atelier Preset',
                        'category' => 'romantis',
                        'file_path' => self::LEGACY_MIXKIT_PATHS[0],
                        'updated_at' => $now,
                    ]);
            }

            $weddingExists = DB::table('story_tracks')
                ->where('file_path', self::LEGACY_MIXKIT_PATHS[1])
                ->exists();

            if (! $weddingExists) {
                DB::table('story_tracks')->insert([
                    'title' => 'Canon in D (Acoustic Guitar Romance)',
                    'artist' => 'Maja Atelier Preset',
                    'category' => 'wedding',
                    'file_path' => self::LEGACY_MIXKIT_PATHS[1],
                    'default_start_sec' => 0,
                    'default_end_sec' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        });
    }
};
