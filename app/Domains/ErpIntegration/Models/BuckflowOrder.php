<?php

declare(strict_types=1);

namespace App\Domains\ErpIntegration\Models;

use App\Domains\ErpIntegration\Concerns\ReadOnlyErpModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BuckflowOrder extends Model
{
    use ReadOnlyErpModel;
    use SoftDeletes;

    protected $connection = 'buckflow';

    protected $table = 'orders';

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'has_online_letter' => 'boolean',
        'is_digital_only' => 'boolean',
        'total_amount' => 'float',
        'deadline_at' => 'datetime',
        'event_date' => 'date',
        'created_at' => 'datetime',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'total_cogs',
    ];

    /**
     * Scope pesanan ERP yang menyertakan request surat online dan belum dibatalkan.
     *
     * @param Builder<BuckflowOrder> $query
     */
    public function scopeWithOnlineLetter(Builder $query): Builder
    {
        return $query
            ->where('has_online_letter', true)
            ->where('status', '!=', 'cancelled');
    }

    /**
     * Scope pencarian berdasarkan tracking_code (case-insensitive).
     *
     * @param Builder<BuckflowOrder> $query
     */
    public function scopeByTrackingCode(Builder $query, string $trackingCode): Builder
    {
        return $query->whereRaw('UPPER(tracking_code) = ?', [strtoupper(trim($trackingCode))]);
    }

    public function getOnlineLetterTypeLabelAttribute(): string
    {
        return match ($this->online_letter_type) {
            'wedding_invitation' => 'Undangan Pernikahan Online',
            default => 'Surat Cinta / Ucapan Online',
        };
    }

    public function getOnlineLetterDurationLabelAttribute(): string
    {
        return match ($this->online_letter_duration) {
            '6_months' => '6 Bulan',
            '1_year' => '1 Tahun',
            'lifetime' => 'Selamanya (Lifetime)',
            default => '1 Bulan',
        };
    }

    public function getErpDetailUrlAttribute(): string
    {
        $baseUrl = rtrim((string) config('services.buckflow.url', 'http://127.0.0.1:8001'), '/');

        return $baseUrl . '/orders/' . $this->id;
    }
}
