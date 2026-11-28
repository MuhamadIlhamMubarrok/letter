<?php

declare(strict_types=1);

namespace App\Domains\DigitalStory\Actions;

use App\Domains\DigitalStory\Enums\StoryFulfillmentStatus;
use App\Domains\DigitalStory\Enums\StoryStatus;
use App\Domains\DigitalStory\Enums\StoryTemplateKey;
use App\Domains\DigitalStory\Models\DigitalStory;
use Carbon\Carbon;
use DomainException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SubmitCustomerIntakeAction
{
    public function __construct(
        private readonly UpdateStoryAction $updateStoryAction,
        private readonly GenerateStoryQrCodeAction $generateQrCodeAction,
    ) {
    }

    /**
     * Save customer-submitted self-service intake data into the DRAFT story for admin validation.
     *
     * @param array<string, mixed> $payload
     * @param array<int, UploadedFile> $photos
     *
     * @throws DomainException
     */
    public function execute(
        DigitalStory $story,
        array $payload,
        array $photos = [],
        ?UploadedFile $audioFile = null,
    ): DigitalStory {
        if (! $story->canAcceptIntakeSubmission()) {
            throw new DomainException('Link pengisian data ini sudah digunakan atau tidak lagi aktif.');
        }

        return DB::transaction(function () use ($story, $payload, $photos, $audioFile): DigitalStory {
            // Enforce template belongs to this story's product type (anti parameter tampering)
            if (! empty($payload['template_key'])) {
                $chosenTemplate = StoryTemplateKey::from((string) $payload['template_key']);
                if ($chosenTemplate->storyType() !== $story->story_type) {
                    throw new DomainException('Template yang dipilih tidak sesuai dengan jenis produk pesanan.');
                }
            }

            // Enforce total photos limit <= 12
            $existingCount = $story->media()->count();
            $deletedCount = ! empty($payload['delete_photos']) && is_array($payload['delete_photos'])
                ? count($payload['delete_photos'])
                : 0;
            $remainingCount = max(0, $existingCount - $deletedCount);
            $newValidCount = count(array_filter($photos, fn ($f) => $f instanceof UploadedFile && $f->isValid()));

            if (($remainingCount + $newValidCount) > 12) {
                throw new DomainException('Total foto maksimal adalah 12 foto.');
            }

            // Strip any privileged/admin-only keys before delegating to UpdateStoryAction
            $safePayload = collect($payload)->except([
                'story_type',
                'duration_plan',
                'status',
                'fulfillment_status',
                'order_code',
                'customer_phone',
                'notes',
                'save_to_track_library',
                'audio_url',
            ])->all();

            $updated = $this->updateStoryAction->execute(
                story: $story,
                payload: $safePayload,
                newPhotos: $photos,
                audioFile: $audioFile,
            );

            // Apply optional captions to newly added photos if provided
            if (! empty($payload['photo_captions']) && is_array($payload['photo_captions'])) {
                $mediaItems = $updated->media()->orderBy('sort_order')->get()->values();
                foreach ($payload['photo_captions'] as $idx => $caption) {
                    if (isset($mediaItems[$idx]) && $caption !== null && $caption !== '') {
                        $mediaItems[$idx]->update(['caption' => Str::limit(trim((string) $caption), 255, '')]);
                    }
                }
            }

            // Replace placeholder draft-* slug with readable slug from customer's title
            if (str_starts_with($updated->slug, 'draft-')) {
                $slugPrefix = Str::limit(Str::slug($updated->title), 35, '') ?: 'story';
                $newSlug = $slugPrefix . '-' . strtolower(Str::random(6));
                while (DigitalStory::where('slug', $newSlug)->where('id', '!=', $updated->id)->exists()) {
                    $newSlug = $slugPrefix . '-' . strtolower(Str::random(8));
                }
                $updated->slug = $newSlug;
                $updated->qr_code_path = $this->generateQrCodeAction->execute($updated->public_url, $updated->slug);
            }

            // Keep DRAFT status & null expired_at until admin validates and publishes
            $updated->status = StoryStatus::DRAFT;
            $updated->fulfillment_status = StoryFulfillmentStatus::DRAFTING;
            $updated->intake_submitted_at = Carbon::now();
            $updated->intake_unlocked = false;
            $updated->expired_at = null;
            $updated->save();

            return $updated->load(['media', 'rsvps', 'occasion', 'track']);
        });
    }
}
