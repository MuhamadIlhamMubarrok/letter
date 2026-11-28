<?php

declare(strict_types=1);

use App\Domains\DigitalStory\Enums\OccasionDateMode;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $now = now();

        $additionalOccasions = [
            [
                'slug' => 'welcome-home-ldr',
                'name' => 'Welcome Home / LDR',
                'icon' => '🏡',
                'date_label' => 'Tanggal Kepulangan / Pertemuan (Opsional)',
                'date_mode' => OccasionDateMode::DATE_BADGE->value,
                'date_badge_prefix' => '🏡 Welcome Home',
                'title_placeholder' => 'Contoh: Welcome Home, My Love',
                'envelope_subtitle' => 'Ada surat hangat menyambut kepulanganmu...',
                'greeting_badge' => '🏡 Welcome Home, My Love ❤️',
                'greeting_subtitle' => 'Terima kasih sudah bertahan melewati jarak & waktu bersama ✨',
                'footer_tagline' => 'More Laughter, Fewer Goodbyes ❤️',
                'show_romantic_extras' => true,
                'is_default' => false,
                'sort_order' => 6,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'countdown-hari-spesial',
                'name' => 'Countdown Hari Spesial',
                'icon' => '⏳',
                'date_label' => 'Tanggal Target Hitung Mundur',
                'date_mode' => OccasionDateMode::COUNT_DOWN->value,
                'date_badge_prefix' => '⏳ Menuju Hari Spesial',
                'title_placeholder' => 'Contoh: Menghitung Hari Menuju Ulang Tahunmu',
                'envelope_subtitle' => 'Ada hitung mundur spesial yang sedang menantimu...',
                'greeting_badge' => '⏳ Menghitung Hari Menuju Momen Spesial ✨',
                'greeting_subtitle' => 'Setiap detik terasa semakin dekat menuju hari yang kita nantikan 💫',
                'footer_tagline' => 'Counting Down Every Moment',
                'show_romantic_extras' => true,
                'is_default' => false,
                'sort_order' => 7,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        foreach ($additionalOccasions as $item) {
            $exists = DB::table('story_occasions')
                ->where('slug', $item['slug'])
                ->exists();

            if (! $exists) {
                DB::table('story_occasions')->insert($item);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('story_occasions')
            ->whereIn('slug', ['welcome-home-ldr', 'countdown-hari-spesial'])
            ->delete();
    }
};
