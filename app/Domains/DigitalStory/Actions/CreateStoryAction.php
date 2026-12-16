<?php

declare(strict_types=1);

namespace App\Domains\DigitalStory\Actions;

use App\Core\Services\ImageOptimizer;
use App\Domains\DigitalStory\Enums\StoryDurationPlan;
use App\Domains\DigitalStory\Enums\StoryFulfillmentStatus;
use App\Domains\DigitalStory\Enums\StoryStatus;
use App\Domains\DigitalStory\Enums\StoryTemplateKey;
use App\Domains\DigitalStory\Enums\StoryTemplateTheme;
use App\Domains\DigitalStory\Enums\StoryType;
use App\Domains\DigitalStory\Models\DigitalStory;
use App\Domains\DigitalStory\Models\StoryMedia;
use App\Domains\DigitalStory\Models\StoryOccasion;
use App\Domains\DigitalStory\Support\LetterCardConfig;
use App\Domains\DigitalStory\Templates\StoryTemplateRegistry;
use Carbon\Carbon;
use DomainException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CreateStoryAction
{
    public function __construct(
        private readonly GenerateStoryQrCodeAction $generateQrCodeAction,
        private readonly ImageOptimizer $imageOptimizer = new ImageOptimizer(),
        private readonly ?ResolveStoryAudioAction $resolveStoryAudioAction = null,
    ) {
    }

    /**
     * Create a new Digital Story / Wedding Invitation inside a single DB transaction.
     *
     * @param array<string, mixed> $payload
     * @param array<int, UploadedFile> $photos
     * @param UploadedFile|null $audioFile
     * @return DigitalStory
     *
     * @throws DomainException
     */
    public function execute(
        array $payload,
        array $photos = [],
        ?UploadedFile $audioFile = null,
    ): DigitalStory {
        return DB::transaction(function () use ($payload, $photos, $audioFile): DigitalStory {
            $storyType = $payload['story_type'] instanceof StoryType
                ? $payload['story_type']
                : StoryType::from((string) $payload['story_type']);

            $durationPlan = $payload['duration_plan'] instanceof StoryDurationPlan
                ? $payload['duration_plan']
                : StoryDurationPlan::from((string) $payload['duration_plan']);

            $theme = isset($payload['theme'])
                ? ($payload['theme'] instanceof StoryTemplateTheme ? $payload['theme'] : StoryTemplateTheme::from((string) $payload['theme']))
                : StoryTemplateTheme::ROMANTIC_ROSE;

            // Generate high-entropy, unique slug
            $baseTitle = ! empty($payload['title']) ? (string) $payload['title'] : 'story';
            $slugPrefix = Str::limit(Str::slug($baseTitle), 35, '');
            if (empty($slugPrefix)) {
                $slugPrefix = 'story';
            }
            $slug = $slugPrefix . '-' . strtolower(Str::random(6));

            while (DigitalStory::where('slug', $slug)->exists()) {
                $slug = $slugPrefix . '-' . strtolower(Str::random(8));
            }

            // Calculate expiration date
            $expiredAt = $durationPlan->calculateExpiry(Carbon::now());

            // Resolve audio (upload + optional library save, reusable library track, or URL)
            $audioResolver = $this->resolveStoryAudioAction ?? app(ResolveStoryAudioAction::class);
            $resolvedAudio = $audioResolver->execute($payload, $audioFile);

            // Structure metadata for wedding details if applicable
            $metadata = [];
            if ($storyType === StoryType::WEDDING_INVITATION) {
                // Groom Photo processing
                $groomPhoto = null;
                if (isset($payload['groom_photo']) && $payload['groom_photo'] instanceof UploadedFile && $payload['groom_photo']->isValid()) {
                    $savedPath = $this->imageOptimizer->optimizeAndStore($payload['groom_photo'], 'stories/couples');
                    $groomPhoto = 'storage/' . $savedPath;
                } elseif (! empty($payload['groom_photo_url'])) {
                    $groomPhoto = (string) $payload['groom_photo_url'];
                }

                // Bride Photo processing
                $bridePhoto = null;
                if (isset($payload['bride_photo']) && $payload['bride_photo'] instanceof UploadedFile && $payload['bride_photo']->isValid()) {
                    $savedPath = $this->imageOptimizer->optimizeAndStore($payload['bride_photo'], 'stories/couples');
                    $bridePhoto = 'storage/' . $savedPath;
                } elseif (! empty($payload['bride_photo_url'])) {
                    $bridePhoto = (string) $payload['bride_photo_url'];
                }

                $metadata = [
                    'groom_full_name' => $payload['groom_full_name'] ?? null,
                    'groom_nickname' => $payload['groom_nickname'] ?? null,
                    'groom_parents' => $payload['groom_parents'] ?? null,
                    'groom_instagram' => $payload['groom_instagram'] ?? null,
                    'groom_bio' => $payload['groom_bio'] ?? null,
                    'groom_photo' => $groomPhoto,

                    'bride_full_name' => $payload['bride_full_name'] ?? null,
                    'bride_nickname' => $payload['bride_nickname'] ?? null,
                    'bride_parents' => $payload['bride_parents'] ?? null,
                    'bride_instagram' => $payload['bride_instagram'] ?? null,
                    'bride_bio' => $payload['bride_bio'] ?? null,
                    'bride_photo' => $bridePhoto,

                    'ceremony_date' => $payload['ceremony_date'] ?? null,
                    'ceremony_time' => $payload['wedding_ceremony_time'] ?? null,
                    'ceremony_venue' => $payload['ceremony_venue_name'] ?? null,
                    'ceremony_venue_address' => $payload['ceremony_venue_address'] ?? null,
                    'ceremony_maps_url' => $payload['ceremony_maps_url'] ?? null,

                    'reception_date' => $payload['reception_date'] ?? null,
                    'reception_time' => $payload['wedding_reception_time'] ?? null,
                    'venue_name' => $payload['wedding_venue_name'] ?? null,
                    'venue_address' => $payload['wedding_venue_address'] ?? null,
                    'maps_url' => $payload['wedding_maps_url'] ?? null,

                    'bank_1_name' => $payload['bank_1_name'] ?? null,
                    'bank_1_number' => $payload['bank_1_number'] ?? null,
                    'bank_1_holder' => $payload['bank_1_holder'] ?? null,
                    'bank_2_name' => $payload['bank_2_name'] ?? null,
                    'bank_2_number' => $payload['bank_2_number'] ?? null,
                    'bank_2_holder' => $payload['bank_2_holder'] ?? null,
                    'gift_delivery_address' => $payload['gift_delivery_address'] ?? null,

                    'holy_verse_text' => $payload['holy_verse_text'] ?? null,
                    'holy_verse_source' => $payload['holy_verse_source'] ?? null,
                ];
            }

            // Resolve occasion category for love letters (snapshot stored in metadata for resilience)
            $occasion = null;
            if ($storyType === StoryType::LOVE_LETTER) {
                $occasion = ! empty($payload['occasion_id'])
                    ? StoryOccasion::find((int) $payload['occasion_id'])
                    : (StoryOccasion::where('is_default', true)->first() ?? StoryOccasion::ordered()->first());

                if ($occasion) {
                    $metadata['occasion'] = $occasion->toSnapshotArray();
                }
            }

            // Audio trimming cut settings
            if (isset($payload['audio_start_sec']) && $payload['audio_start_sec'] !== '') {
                $metadata['audio_start_sec'] = (float) $payload['audio_start_sec'];
            }
            if (isset($payload['audio_end_sec']) && $payload['audio_end_sec'] !== '') {
                $metadata['audio_end_sec'] = (float) $payload['audio_end_sec'];
            }

            $templateRegistry = app(StoryTemplateRegistry::class);
            $templateKey = ! empty($payload['template_key'])
                ? ($payload['template_key'] instanceof StoryTemplateKey ? $payload['template_key'] : StoryTemplateKey::tryFrom((string) $payload['template_key']))
                : null;
            if (! $templateKey) {
                $templateKey = $templateRegistry->defaultForType($storyType);
            }

            if ($storyType === StoryType::LOVE_LETTER) {
                $defaults = LetterCardConfig::defaultForTemplate($templateKey);
                $metadata['letter_card'] = [
                    'frame' => ! empty($payload['card_frame']) && in_array($payload['card_frame'], LetterCardConfig::frameKeys(), true)
                        ? (string) $payload['card_frame']
                        : $defaults['frame'],
                    'ornament' => ! empty($payload['card_ornament']) && in_array($payload['card_ornament'], LetterCardConfig::ornamentKeys(), true)
                        ? (string) $payload['card_ornament']
                        : $defaults['ornament'],
                    'style' => ! empty($payload['card_style']) && in_array($payload['card_style'], LetterCardConfig::styleKeys(), true)
                        ? (string) $payload['card_style']
                        : $defaults['style'],
                ];
            }

            $fulfillmentStatus = ! empty($payload['fulfillment_status'])
                ? ($payload['fulfillment_status'] instanceof StoryFulfillmentStatus ? $payload['fulfillment_status'] : StoryFulfillmentStatus::tryFrom((string) $payload['fulfillment_status']))
                : StoryFulfillmentStatus::DRAFTING;
            if (! $fulfillmentStatus) {
                $fulfillmentStatus = StoryFulfillmentStatus::DRAFTING;
            }

            // Create story record
            $trackingCode = ! empty($payload['tracking_code'])
                ? strtoupper(trim((string) $payload['tracking_code']))
                : null;
            $orderCode = ! empty($payload['order_code'])
                ? trim((string) $payload['order_code'])
                : $trackingCode;

            $story = new DigitalStory();
            $story->order_code = $orderCode;
            $story->tracking_code = $trackingCode;
            $story->customer_phone = ! empty($payload['customer_phone']) ? (string) $payload['customer_phone'] : null;
            $story->fulfillment_status = $fulfillmentStatus;
            $story->template_key = $templateKey;
            $story->slug = $slug;
            $story->story_type = $storyType;
            $story->occasion_id = $occasion?->id;
            $story->duration_plan = $durationPlan;
            $story->status = StoryStatus::ACTIVE;
            $story->theme = $theme;
            $story->title = (string) $payload['title'];
            $story->sender_name = (string) $payload['sender_name'];
            $story->recipient_name = (string) $payload['recipient_name'];
            $story->message = (string) $payload['message'];
            $story->event_date = ! empty($payload['event_date']) ? Carbon::parse($payload['event_date']) : null;
            $story->audio_path = $resolvedAudio['audio_path'];
            $story->audio_title = $resolvedAudio['audio_title'];
            $story->story_track_id = $resolvedAudio['story_track_id'];
            $story->expired_at = $expiredAt;
            $story->notes = ! empty($payload['notes']) ? (string) $payload['notes'] : null;
            $story->metadata = $metadata;
            $story->views_count = 0;
            $story->save();

            // Handle multi-photos upload for Polaroid gallery (Auto converted to WebP & compressed < 100KB)
            $photoCaptions = is_array($payload['photo_captions'] ?? null) ? array_values($payload['photo_captions']) : [];
            $sortOrder = 0;
            foreach (array_values($photos) as $photoIndex => $photo) {
                if (! $photo instanceof UploadedFile || ! $photo->isValid()) {
                    continue;
                }

                $storedPath = $this->imageOptimizer->optimizeAndStore(
                    file: $photo,
                    directory: 'stories/media',
                    customFilename: 'polaroid_' . Str::uuid()->toString(),
                    maxKb: 100,
                );

                $rawCaption = $photoCaptions[$photoIndex] ?? null;
                $cleanCaption = $rawCaption !== null && trim((string) $rawCaption) !== ''
                    ? Str::limit(trim((string) $rawCaption), 255, '')
                    : null;

                $media = new StoryMedia();
                $media->digital_story_id = $story->id;
                $media->file_path = $storedPath;
                $media->file_name = pathinfo($photo->getClientOriginalName(), PATHINFO_FILENAME) . '.webp';
                $media->mime_type = 'image/webp';
                $media->caption = $cleanCaption;
                $media->sort_order = $sortOrder++;
                $media->save();
            }

            // Generate SVG QR Code instantly
            $qrPath = $this->generateQrCodeAction->execute($story->public_url, $story->slug);
            $story->qr_code_path = $qrPath;
            $story->save();

            return $story->load(['media', 'rsvps']);
        });
    }
}
