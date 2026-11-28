<?php

declare(strict_types=1);

namespace App\Domains\DigitalStory\Enums;

enum OccasionDateMode: string
{
    case COUNT_UP = 'count_up';
    case COUNT_DOWN = 'count_down';
    case DATE_BADGE = 'date_badge';
    case BIRTH_AGE = 'birth_age';
    case NONE = 'none';

    /**
     * Human-readable Indonesian label for admin selection.
     */
    public function label(): string
    {
        return match ($this) {
            self::COUNT_UP => 'Hitung Hari Bersama (Count-up)',
            self::COUNT_DOWN => 'Hitung Mundur Menuju Hari H (Countdown)',
            self::DATE_BADGE => 'Badge Tanggal Momen / Pencapaian',
            self::BIRTH_AGE => 'Tanggal Kelahiran / Hitung Usia',
            self::NONE => 'Sembunyikan Tanggal di Surat',
        };
    }

    /**
     * Short explanation of how the date appears on the public digital letter.
     */
    public function description(): string
    {
        return match ($this) {
            self::COUNT_UP => 'Cocok untuk Jadian / Anniversary (tampil: "Sudah X Hari Bersama").',
            self::COUNT_DOWN => 'Cocok untuk menanti hari spesial (tampil hitung mundur Hari, Jam, Menit, Detik secara live).',
            self::DATE_BADGE => 'Cocok untuk Wisuda, Ulang Tahun, atau Ucapan Umum (tampil: "🎓 Momen Wisuda • 28 Nov 2026").',
            self::BIRTH_AGE => 'Cocok untuk Kelahiran Bayi (tampil tanggal lahir & usia hari/bulan).',
            self::NONE => 'Tanggal hanya disimpan di catatan order CMS, tidak ditampilkan di halaman surat.',
        };
    }
}
