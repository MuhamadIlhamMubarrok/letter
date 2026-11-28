<?php

declare(strict_types=1);

namespace App\Domains\DigitalStory\Actions;

use App\Domains\DigitalStory\Enums\StoryFulfillmentStatus;
use App\Domains\DigitalStory\Enums\StoryStatus;
use App\Domains\DigitalStory\Models\DigitalStory;
use Carbon\Carbon;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PublishStoryAction
{
    public function __construct(
        private readonly GenerateStoryQrCodeAction $generateQrCodeAction,
    ) {
    }

    /**
     * Validate and publish a story, starting its active duration from the moment of publication.
     *
     * @throws DomainException
     */
    public function execute(DigitalStory $story): DigitalStory
    {
        return DB::transaction(function () use ($story): DigitalStory {
            if (empty(trim($story->title)) || empty(trim($story->message))) {
                throw new DomainException('Judul dan isi pesan tidak boleh kosong sebelum dipublish.');
            }

            if ($story->status === StoryStatus::DRAFT && $story->intake_submitted_at === null && str_starts_with($story->slug, 'draft-')) {
                throw new DomainException('Customer belum mengisi data atau konten masih kosong.');
            }

            $now = Carbon::now();
            $story->status = StoryStatus::ACTIVE;
            $story->published_at = $story->published_at ?? $now;
            $story->expired_at = $story->duration_plan->calculateExpiry($now);
            $story->fulfillment_status = StoryFulfillmentStatus::READY_TO_PRINT;
            $story->intake_unlocked = false;

            if (empty($story->qr_code_path) || ! Storage::disk('public')->exists($story->qr_code_path)) {
                $story->qr_code_path = $this->generateQrCodeAction->execute($story->public_url, $story->slug);
            }

            $story->save();

            return $story->refresh();
        });
    }
}
