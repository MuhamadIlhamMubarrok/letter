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
        Schema::create('story_occasions', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->string('name', 80);
            $table->string('icon', 20)->default('💌');
            $table->string('date_label', 120)->default('Tanggal Momen Spesial (Opsional)');
            $table->string('date_mode', 30)->default('date_badge');
            $table->string('date_badge_prefix', 100)->nullable();
            $table->string('title_placeholder', 150)->nullable();
            $table->string('envelope_subtitle', 150)->nullable();
            $table->string('greeting_badge', 120)->nullable();
            $table->string('greeting_subtitle', 150)->nullable();
            $table->string('footer_tagline', 120)->nullable();
            $table->boolean('show_romantic_extras')->default(false);
            $table->boolean('is_default')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::table('digital_stories', function (Blueprint $table): void {
            $table->foreignId('occasion_id')
                ->nullable()
                ->after('story_type')
                ->constrained('story_occasions')
                ->nullOnDelete();
        });

        $now = now();

        DB::table('story_occasions')->insert([
            [
                'slug' => 'pasangan-anniversary',
                'name' => 'Pasangan / Anniversary',
                'icon' => '💕',
                'date_label' => 'Tanggal Jadian / Anniversary (Opsional)',
                'date_mode' => 'count_up',
                'date_badge_prefix' => '💕 Sejak',
                'title_placeholder' => 'Contoh: Untuk Dinda Tercinta di Hari Anniversary ke-3',
                'envelope_subtitle' => 'Ada kiriman rahasia buat kamu...',
                'greeting_badge' => '✨ Halo Manusia Favoritku! ✨',
                'greeting_subtitle' => 'Ditulis dengan penuh rasa sayang & sedikit baper ❤️',
                'footer_tagline' => 'Forever & Always With Love',
                'show_romantic_extras' => true,
                'is_default' => true,
                'sort_order' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'wisuda-kelulusan',
                'name' => 'Wisuda / Kelulusan',
                'icon' => '🎓',
                'date_label' => 'Tanggal Wisuda / Sidang (Opsional)',
                'date_mode' => 'date_badge',
                'date_badge_prefix' => '🎓 Momen Wisuda',
                'title_placeholder' => 'Contoh: Selamat Wisuda, Sarjana Kebanggaan!',
                'envelope_subtitle' => 'Ada ucapan selamat spesial buat kamu...',
                'greeting_badge' => '🎓 Happy Graduation! 🎓',
                'greeting_subtitle' => 'Bangga sekali atas perjuangan dan pencapaian luar biasamu hari ini ✨',
                'footer_tagline' => 'Wishing You Bright Chapters Ahead',
                'show_romantic_extras' => false,
                'is_default' => false,
                'sort_order' => 2,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'kelahiran-bayi',
                'name' => 'Kelahiran Buah Hati',
                'icon' => '🍼',
                'date_label' => 'Tanggal Lahir Bayi (Opsional)',
                'date_mode' => 'birth_age',
                'date_badge_prefix' => '🍼 Lahir pada',
                'title_placeholder' => 'Contoh: Selamat Datang ke Dunia, Baby Kenzo!',
                'envelope_subtitle' => 'Ada doa & sambutan hangat untuk si kecil...',
                'greeting_badge' => '🍼 Selamat Datang Buah Hati! 🍼',
                'greeting_subtitle' => 'Semoga menjadi anak yang sehat, ceria, dan membawa kebahagiaan selalu 🤍',
                'footer_tagline' => 'Welcome to the World, Little One',
                'show_romantic_extras' => false,
                'is_default' => false,
                'sort_order' => 3,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'ulang-tahun',
                'name' => 'Ulang Tahun',
                'icon' => '🎂',
                'date_label' => 'Tanggal Ulang Tahun (Opsional)',
                'date_mode' => 'date_badge',
                'date_badge_prefix' => '🎂 Hari Spesial',
                'title_placeholder' => 'Contoh: Selamat Ulang Tahun ke-24, Sahabat Terbaikku!',
                'envelope_subtitle' => 'Ada kejutan ucapan ulang tahun buat kamu...',
                'greeting_badge' => '🎂 Happy Birthday! 🎂',
                'greeting_subtitle' => 'Semoga segala doa baik, kebahagiaan, dan hal indah menyertaimu di usia baru ✨',
                'footer_tagline' => 'Cheers to Another Wonderful Year',
                'show_romantic_extras' => false,
                'is_default' => false,
                'sort_order' => 4,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'ucapan-umum',
                'name' => 'Ucapan Umum / Terima Kasih',
                'icon' => '🌸',
                'date_label' => 'Tanggal Momen Spesial (Opsional)',
                'date_mode' => 'date_badge',
                'date_badge_prefix' => '🌸 Momen Spesial',
                'title_placeholder' => 'Contoh: Terima Kasih Atas Segalanya, Ibu / Sahabat',
                'envelope_subtitle' => 'Ada pesan hangat khusus untukmu...',
                'greeting_badge' => '🌸 Pesan Tulus Untukmu 🌸',
                'greeting_subtitle' => 'Dirangkai bersama bunga segar dengan penuh rasa hormat dan kasih 🌿',
                'footer_tagline' => 'Sent With Warmest Appreciation',
                'show_romantic_extras' => false,
                'is_default' => false,
                'sort_order' => 5,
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
            $table->dropConstrainedForeignId('occasion_id');
        });

        Schema::dropIfExists('story_occasions');
    }
};
