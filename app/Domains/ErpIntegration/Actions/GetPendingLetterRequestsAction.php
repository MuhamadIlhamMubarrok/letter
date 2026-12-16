<?php

declare(strict_types=1);

namespace App\Domains\ErpIntegration\Actions;

use App\Domains\DigitalStory\Models\DigitalStory;
use App\Domains\ErpIntegration\Models\BuckflowOrder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Throwable;

class GetPendingLetterRequestsAction
{
    /**
     * Ambil daftar pesanan dari BucketFlow ERP yang membutuhkan Surat Online
     * dan belum dibuatkan record di database db_letter.
     *
     * @return array{orders: Collection<int, BuckflowOrder>, count: int, erp_available: bool, error: ?string}
     */
    public function execute(?int $limit = null): array
    {
        try {
            $processedCodes = DigitalStory::withTrashed()
                ->whereNotNull('tracking_code')
                ->pluck('tracking_code')
                ->map(static fn (string $code): string => strtoupper(trim($code)))
                ->all();

            $query = BuckflowOrder::query()
                ->select([
                    'id',
                    'tracking_code',
                    'customer_name',
                    'customer_phone',
                    'status',
                    'payment_status',
                    'total_amount',
                    'greeting_card_message',
                    'has_online_letter',
                    'is_digital_only',
                    'online_letter_type',
                    'online_letter_duration',
                    'online_letter_notes',
                    'event_date',
                    'deadline_at',
                    'created_at',
                ])
                ->withOnlineLetter()
                ->when(count($processedCodes) > 0, function ($q) use ($processedCodes): void {
                    $q->whereNotIn('tracking_code', $processedCodes);
                })
                ->orderByRaw('CASE WHEN deadline_at IS NULL THEN 1 ELSE 0 END')
                ->orderBy('deadline_at', 'asc')
                ->orderByDesc('created_at');

            $totalCount = (clone $query)->count();

            if ($limit !== null && $limit > 0) {
                $query->limit($limit);
            }

            return [
                'orders' => $query->get(),
                'count' => $totalCount,
                'erp_available' => true,
                'error' => null,
            ];
        } catch (Throwable $e) {
            Log::warning('Gagal membaca antrian request surat online dari BucketFlow ERP.', [
                'message' => $e->getMessage(),
            ]);

            return [
                'orders' => collect(),
                'count' => 0,
                'erp_available' => false,
                'error' => 'Koneksi ke database BucketFlow ERP sedang tidak tersedia. Pastikan database ERP aktif dan migrasi terbaru sudah dijalankan.',
            ];
        }
    }

    /**
     * Format ringkasan ringan untuk dropdown notifikasi lonceng admin (JSON).
     *
     * @return array{count: int, erp_available: bool, items: array<int, array<string, mixed>>}
     */
    public function executeSummary(int $limit = 5): array
    {
        $result = $this->execute(limit: $limit);

        $items = $result['orders']->map(static fn (BuckflowOrder $order): array => [
            'tracking_code' => $order->tracking_code,
            'customer_name' => $order->customer_name,
            'type_label' => $order->online_letter_type_label,
            'is_digital_only' => (bool) $order->is_digital_only,
            'created_at_human' => $order->created_at?->diffForHumans() ?? '-',
            'create_url' => route('admin.digital-stories.create', ['tracking_code' => $order->tracking_code]),
        ])->values()->all();

        return [
            'count' => $result['count'],
            'erp_available' => $result['erp_available'],
            'items' => $items,
        ];
    }
}
