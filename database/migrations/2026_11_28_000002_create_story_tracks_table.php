<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('story_tracks', function (Blueprint $table): void {
            $table->id();
            $table->string('title', 150);
            $table->string('artist', 100)->nullable();
            $table->string('category', 50)->default('umum')->index();
            $table->string('file_path', 500);
            $table->float('default_start_sec')->default(0);
            $table->float('default_end_sec')->nullable();
            $table->timestamps();
        });

        Schema::table('digital_stories', function (Blueprint $table): void {
            $table->foreignId('story_track_id')
                ->nullable()
                ->after('audio_title')
                ->constrained('story_tracks')
                ->nullOnDelete();
        });

        $now = now();

        DB::table('story_tracks')->insert([
            [
                'title' => 'Acoustic Melody of Love',
                'artist' => 'Maja Atelier Preset',
                'category' => 'romantis',
                'file_path' => 'https://assets.mixkit.co/music/preview/mixkit-romantic-moment-1144.mp3',
                'default_start_sec' => 0,
                'default_end_sec' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Canon in D (Acoustic Guitar Romance)',
                'artist' => 'Maja Atelier Preset',
                'category' => 'wedding',
                'file_path' => 'https://assets.mixkit.co/music/preview/mixkit-wedding-acoustic-guitar-384.mp3',
                'default_start_sec' => 0,
                'default_end_sec' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('digital_stories', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('story_track_id');
        });

        Schema::dropIfExists('story_tracks');
    }
};
