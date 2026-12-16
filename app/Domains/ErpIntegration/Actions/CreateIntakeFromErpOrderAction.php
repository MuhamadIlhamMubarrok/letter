<?php

declare(strict_types=1);

namespace App\Domains\ErpIntegration\Actions;

use App\Domains\DigitalStory\Actions\CreateCustomerIntakeLinkAction;
use App\Domains\DigitalStory\Enums\StoryDurationPlan;
use App\Domains\DigitalStory\Enums\StoryType;
use App\Domains\DigitalStory\Models\DigitalStory;
use App\Domains\ErpIntegration\Models\BuckflowOrder;
use DomainException;

class CreateIntakeFromErpOrderAction
{
    public function __construct(
        private readonly CreateCustomerIntakeLinkAction $createIntakeLinkAction,
    ) {
    }

    /**
     * Buat slot link isi data (intake) di db_letter berdasarkan pesanan dari BucketFlow ERP.
     *
     * @throws DomainException
     */
    public function execute(string $trackingCode): DigitalStory
    {
        $normalizedCode = strtoupper(trim($trackingCode));

        $existing = DigitalStory::withTrashed()
            ->whereRaw('UPPER(tracking_code) = ?', [$normalizedCode])
            ->first();

        if ($existing !== null) {
            throw new DomainException("Pesanan {$normalizedCode} sudah terdaftar di CMS Surat Online.");
        }

        $erpOrder = BuckflowOrder::query()
            ->withOnlineLetter()
            ->byTrackingCode($normalizedCode)
            ->first();

        if ($erpOrder === null) {
            throw new DomainException("Pesanan {$normalizedCode} dengan request surat online tidak ditemukan di BucketFlow ERP.");
        }

        $storyType = StoryType::tryFrom((string) $erpOrder->online_letter_type) ?? StoryType::LOVE_LETTER;
        $durationPlan = StoryDurationPlan::tryFrom((string) $erpOrder->online_letter_duration) ?? StoryDurationPlan::ONE_MONTH;

        $notesParts = array_filter([
            $erpOrder->online_letter_notes ? 'Brief Kasir: ' . $erpOrder->online_letter_notes : null,
            $erpOrder->greeting_card_message ? 'Ucapan Awal: ' . $erpOrder->greeting_card_message : null,
            $erpOrder->is_digital_only ? 'Tipe: Surat Online Saja (Digital Only)' : 'Tipe: Buket + Surat Online',
        ]);

        return $this->createIntakeLinkAction->execute([
            'tracking_code' => $erpOrder->tracking_code,
            'order_code' => $erpOrder->tracking_code,
            'customer_phone' => $erpOrder->customer_phone,
            'story_type' => $storyType,
            'duration_plan' => $durationPlan,
            'notes' => implode("\n", $notesParts),
        ]);
    }
}
