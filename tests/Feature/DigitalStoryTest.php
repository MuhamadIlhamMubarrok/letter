<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Domains\DigitalStory\Actions\CreateStoryAction;
use App\Domains\DigitalStory\Actions\ExtendStoryDurationAction;
use App\Domains\DigitalStory\Actions\GenerateStoryQrCodeAction;
use App\Domains\DigitalStory\Enums\OccasionDateMode;
use App\Domains\DigitalStory\Enums\StoryDurationPlan;
use App\Domains\DigitalStory\Enums\StoryFulfillmentStatus;
use App\Domains\DigitalStory\Enums\StoryStatus;
use App\Domains\DigitalStory\Enums\StoryTemplateKey;
use App\Domains\DigitalStory\Enums\StoryTemplateTheme;
use App\Domains\DigitalStory\Enums\StoryType;
use App\Domains\DigitalStory\Models\DigitalStory;
use App\Domains\DigitalStory\Models\StoryMedia;
use App\Domains\DigitalStory\Models\StoryOccasion;
use App\Domains\DigitalStory\Models\StoryTrack;
use App\Domains\DigitalStory\Models\StoryRsvp;
use App\Domains\DigitalStory\Templates\StoryTemplateRegistry;
use App\Domains\Auth\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DigitalStoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    /**
     * Test story duration calculation and expiration date.
     */
    public function test_duration_plan_calculates_expiry_correctly(): void
    {
        $now = Carbon::parse('2026-11-11 12:00:00');
        Carbon::setTestNow($now);

        $oneMonthExpiry = StoryDurationPlan::ONE_MONTH->calculateExpiry($now);
        $this->assertNotNull($oneMonthExpiry);
        $this->assertEquals('2026-12-11 23:59:59', $oneMonthExpiry->format('Y-m-d H:i:s'));

        $sixMonthsExpiry = StoryDurationPlan::SIX_MONTHS->calculateExpiry($now);
        $this->assertNotNull($sixMonthsExpiry);
        $this->assertEquals('2027-05-10 23:59:59', $sixMonthsExpiry->format('Y-m-d H:i:s'));

        $lifetimeExpiry = StoryDurationPlan::LIFETIME->calculateExpiry($now);
        $this->assertNull($lifetimeExpiry);

        Carbon::setTestNow();
    }

    /**
     * Test CreateStoryAction creates record, media, and QR code within transaction.
     */
    public function test_create_story_action_executes_successfully(): void
    {
        $action = app(CreateStoryAction::class);

        $photo1 = UploadedFile::fake()->image('polaroid1.jpg', 600, 600);
        $photo2 = UploadedFile::fake()->image('polaroid2.jpg', 600, 600);

        $story = $action->execute(
            payload: [
                'story_type' => StoryType::LOVE_LETTER,
                'duration_plan' => StoryDurationPlan::ONE_MONTH,
                'theme' => StoryTemplateTheme::ROMANTIC_ROSE,
                'title' => 'Surat Cinta Untuk Dinda',
                'sender_name' => 'Rian',
                'recipient_name' => 'Dinda',
                'message' => 'Terima kasih telah menemani perjalananku selama ini...',
                'event_date' => '2026-02-14',
                'photo_captions' => ['Hari pertama kita bertemu', 'Liburan di Bandung'],
            ],
            photos: [$photo1, $photo2]
        );

        $this->assertDatabaseHas('digital_stories', [
            'id' => $story->id,
            'title' => 'Surat Cinta Untuk Dinda',
            'sender_name' => 'Rian',
            'recipient_name' => 'Dinda',
            'status' => StoryStatus::ACTIVE->value,
            'story_type' => StoryType::LOVE_LETTER->value,
            'duration_plan' => StoryDurationPlan::ONE_MONTH->value,
        ]);

        $this->assertNotNull($story->slug);
        $this->assertNotNull($story->expired_at);
        $this->assertNotNull($story->qr_code_path);

        // Verify storage stores relative path and file exists
        Storage::disk('public')->assertExists($story->qr_code_path);
        $this->assertFalse(str_starts_with($story->qr_code_path, 'http'));

        // Verify media relation
        $this->assertCount(2, $story->media);
        foreach ($story->media as $mediaItem) {
            Storage::disk('public')->assertExists($mediaItem->file_path);
            $this->assertFalse(str_starts_with($mediaItem->file_path, 'http'));
        }
    }

    /**
     * Test active and expired query scopes.
     */
    public function test_active_and_expired_scopes(): void
    {
        // 1. Active story (future expiry)
        $activeStory = DigitalStory::create([
            'slug' => 'active-story-' . uniqid(),
            'story_type' => StoryType::LOVE_LETTER,
            'duration_plan' => StoryDurationPlan::ONE_MONTH,
            'status' => StoryStatus::ACTIVE,
            'theme' => StoryTemplateTheme::ROMANTIC_ROSE,
            'title' => 'Active Story',
            'sender_name' => 'A',
            'recipient_name' => 'B',
            'message' => 'Active message',
            'expired_at' => Carbon::now()->addDays(15),
        ]);

        // 2. Lifetime story (expired_at is null)
        $lifetimeStory = DigitalStory::create([
            'slug' => 'lifetime-story-' . uniqid(),
            'story_type' => StoryType::LOVE_LETTER,
            'duration_plan' => StoryDurationPlan::LIFETIME,
            'status' => StoryStatus::ACTIVE,
            'theme' => StoryTemplateTheme::CLASSIC_GOLD,
            'title' => 'Lifetime Story',
            'sender_name' => 'A',
            'recipient_name' => 'B',
            'message' => 'Lifetime message',
            'expired_at' => null,
        ]);

        // 3. Expired story (past expiry)
        $expiredStory = DigitalStory::create([
            'slug' => 'expired-story-' . uniqid(),
            'story_type' => StoryType::LOVE_LETTER,
            'duration_plan' => StoryDurationPlan::ONE_MONTH,
            'status' => StoryStatus::ACTIVE,
            'theme' => StoryTemplateTheme::RUSTIC_BOTANICAL,
            'title' => 'Expired Story',
            'sender_name' => 'A',
            'recipient_name' => 'B',
            'message' => 'Expired message',
            'expired_at' => Carbon::now()->subDay(),
        ]);

        $activeIds = DigitalStory::active()->pluck('id')->all();
        $this->assertContains($activeStory->id, $activeIds);
        $this->assertContains($lifetimeStory->id, $activeIds);
        $this->assertNotContains($expiredStory->id, $activeIds);

        $expiredIds = DigitalStory::expired()->pluck('id')->all();
        $this->assertContains($expiredStory->id, $expiredIds);
        $this->assertNotContains($activeStory->id, $expiredIds);
        $this->assertNotContains($lifetimeStory->id, $expiredIds);
    }

    /**
     * Test extending story duration via action.
     */
    public function test_extend_story_duration_action(): void
    {
        $story = DigitalStory::create([
            'slug' => 'extend-test-' . uniqid(),
            'story_type' => StoryType::LOVE_LETTER,
            'duration_plan' => StoryDurationPlan::ONE_MONTH,
            'status' => StoryStatus::EXPIRED,
            'theme' => StoryTemplateTheme::ROMANTIC_ROSE,
            'title' => 'Test Extend',
            'sender_name' => 'A',
            'recipient_name' => 'B',
            'message' => 'Message',
            'expired_at' => Carbon::now()->subDays(5),
        ]);

        $action = app(ExtendStoryDurationAction::class);
        $extended = $action->execute($story, StoryDurationPlan::SIX_MONTHS);

        $this->assertEquals(StoryStatus::ACTIVE, $extended->status);
        $this->assertEquals(StoryDurationPlan::SIX_MONTHS, $extended->duration_plan);
        $this->assertTrue($extended->expired_at->isFuture());
    }

    /**
     * Test public viewer route renders active story and increments views_count.
     */
    public function test_public_viewer_renders_and_increments_views(): void
    {
        $story = DigitalStory::create([
            'slug' => 'public-test-' . uniqid(),
            'story_type' => StoryType::LOVE_LETTER,
            'duration_plan' => StoryDurationPlan::ONE_MONTH,
            'status' => StoryStatus::ACTIVE,
            'theme' => StoryTemplateTheme::ROMANTIC_ROSE,
            'title' => 'Cerita Publik',
            'sender_name' => 'Romeo',
            'recipient_name' => 'Juliet',
            'message' => 'Pesan cinta yang indah...',
            'expired_at' => Carbon::now()->addDays(10),
            'views_count' => 0,
        ]);

        $response = $this->get(route('story.public.show', ['slug' => $story->slug]));
        $response->assertStatus(200);
        $response->assertSee('Cerita Publik');
        $response->assertSee('Juliet');
        $response->assertSee('Romeo');

        $story->refresh();
        $this->assertEquals(1, $story->views_count);

        // Same session should not increment views again
        $this->get(route('story.public.show', ['slug' => $story->slug]));
        $story->refresh();
        $this->assertEquals(1, $story->views_count);
    }

    /**
     * Test public viewer returns graceful expiration view (410) when story has expired.
     */
    public function test_public_viewer_graceful_expiration_when_expired(): void
    {
        $expiredStory = DigitalStory::create([
            'slug' => 'expired-public-' . uniqid(),
            'story_type' => StoryType::LOVE_LETTER,
            'duration_plan' => StoryDurationPlan::ONE_MONTH,
            'status' => StoryStatus::ACTIVE,
            'theme' => StoryTemplateTheme::ROMANTIC_ROSE,
            'title' => 'Cerita Telah Berakhir',
            'sender_name' => 'A',
            'recipient_name' => 'B',
            'message' => 'Pesan lama',
            'expired_at' => Carbon::now()->subHours(2),
        ]);

        $response = $this->get(route('story.public.show', ['slug' => $expiredStory->slug]));
        $response->assertStatus(410);
        $response->assertSee('Masa Aktif Kenangan Ini Telah Berakhir');
    }

    /**
     * Test RSVP submission for wedding invitations.
     */
    public function test_rsvp_submission_for_wedding_invitation(): void
    {
        $wedding = DigitalStory::create([
            'slug' => 'wedding-dinda-rian-' . uniqid(),
            'story_type' => StoryType::WEDDING_INVITATION,
            'duration_plan' => StoryDurationPlan::ONE_YEAR,
            'status' => StoryStatus::ACTIVE,
            'theme' => StoryTemplateTheme::CLASSIC_GOLD,
            'title' => 'The Wedding of Dinda & Rian',
            'sender_name' => 'Dinda & Rian',
            'recipient_name' => 'Keluarga Besar',
            'message' => 'Mengundang bapak/ibu...',
            'expired_at' => Carbon::now()->addMonths(6),
        ]);

        $response = $this->postJson(route('story.public.rsvp', ['slug' => $wedding->slug]), [
            'guest_name' => 'Budi Santoso',
            'attendance_status' => 'attending',
            'guest_count' => 2,
            'wishes' => 'Selamat menempuh hidup baru! Semoga samawa selalu.',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);

        $this->assertDatabaseHas('story_rsvps', [
            'digital_story_id' => $wedding->id,
            'guest_name' => 'Budi Santoso',
            'attendance_status' => 'attending',
            'guest_count' => 2,
        ]);
    }

    /**
     * Test admin routes authorization (IDOR and auth middleware check).
     */
    public function test_admin_routes_require_authentication(): void
    {
        $response = $this->get(route('admin.digital-stories.index'));
        $response->assertRedirect(); // redirects to secret admin login

        $user = User::factory()->create();

        // Create a sample story with full relations to ensure view renders table row components
        $story = DigitalStory::create([
            'order_code' => 'MF-TEST-001',
            'customer_phone' => '081234567890',
            'fulfillment_status' => StoryFulfillmentStatus::READY_TO_PRINT,
            'template_key' => StoryTemplateKey::VINTAGE_ENVELOPE,
            'slug' => 'test-auth-story-' . uniqid(),
            'story_type' => StoryType::LOVE_LETTER,
            'duration_plan' => StoryDurationPlan::ONE_MONTH,
            'status' => StoryStatus::ACTIVE,
            'theme' => StoryTemplateTheme::ROMANTIC_ROSE,
            'title' => 'Story For View Testing',
            'sender_name' => 'Faris',
            'recipient_name' => 'Sarah',
            'message' => 'Pesan pengujian dashboard admin...',
            'event_date' => Carbon::now()->subMonths(1),
            'expired_at' => Carbon::now()->addDays(20),
        ]);

        $this->assertNotNull($story->getPublicUrl());
        $this->assertNotNull($story->getPrintCardUrl());
        $this->assertNotNull($story->getWhatsAppFollowUpUrl());
        $this->assertStringContainsString('<svg', $story->generateQrSvg());

        $authResponse = $this->actingAs($user)->get(route('admin.digital-stories.index'));
        $authResponse->assertStatus(200);
        $authResponse->assertSee('Story For View Testing');
        $authResponse->assertSee('MF-TEST-001');
    }

    /**
     * Test wedding invitation creation with full metadata (photos, banks, ceremony, reception).
     */
    public function test_wedding_invitation_creation_with_metadata(): void
    {
        $action = app(CreateStoryAction::class);

        $groomPhoto = UploadedFile::fake()->image('groom.jpg', 600, 600);
        $bridePhoto = UploadedFile::fake()->image('bride.jpg', 600, 600);

        $story = $action->execute(
            payload: [
                'story_type' => StoryType::WEDDING_INVITATION,
                'duration_plan' => StoryDurationPlan::LIFETIME,
                'theme' => StoryTemplateTheme::CLASSIC_GOLD,
                'title' => 'The Wedding of Daffa & Caca',
                'sender_name' => 'Daffa & Caca',
                'recipient_name' => 'Bapak/Ibu Tamu Undangan',
                'message' => 'Dengan memohon rahmat Allah SWT...',
                'event_date' => '2026-12-25 09:00:00',

                // Groom & Bride details
                'groom_full_name' => 'Daffa Ramadhan, S.T.',
                'groom_nickname' => 'Daffa',
                'groom_parents' => 'Putra bungsu Bpk. Bambang & Ibu Nur',
                'groom_instagram' => '@daffarmdhn',
                'groom_photo' => $groomPhoto,

                'bride_full_name' => 'Clarissa Putri, S.I.Kom.',
                'bride_nickname' => 'Caca',
                'bride_parents' => 'Putri pertama Bpk. Rudi & Ibu Dewi',
                'bride_instagram' => '@clarissaptr',
                'bride_photo' => $bridePhoto,

                // Ceremony & Reception
                'ceremony_date' => '2026-12-25',
                'wedding_ceremony_time' => '08:00 - 10:00 WIB',
                'ceremony_venue_name' => 'Masjid Agung Al-Azhar',
                'ceremony_venue_address' => 'Jl. Sisingamangaraja No. 1, Jakarta Selatan',
                'ceremony_maps_url' => 'https://maps.google.com/?q=alazhar',

                'reception_date' => '2026-12-25',
                'wedding_venue_name' => 'Grand Ballroom Plataran',
                'wedding_venue_address' => 'Jl. Sudirman Kav 21 Jakarta',
                'wedding_maps_url' => 'https://maps.google.com/?q=plataran',
                'wedding_reception_time' => '11:00 - 14:00 WIB',

                // Bank accounts
                'bank_1_name' => 'BCA',
                'bank_1_number' => '8020998812',
                'bank_1_holder' => 'Clarissa Putri',
                'bank_2_name' => 'Mandiri',
                'bank_2_number' => '137001928382',
                'bank_2_holder' => 'Daffa Ramadhan',
                'gift_delivery_address' => 'Jl. Anggrek Ceria No. 12, Kebayoran Baru',
            ]
        );

        $this->assertEquals(StoryType::WEDDING_INVITATION, $story->story_type);
        $this->assertEquals(StoryDurationPlan::LIFETIME, $story->duration_plan);
        $this->assertNull($story->expired_at);
        $this->assertFalse($story->is_expired);

        $details = $story->wedding_details;
        $this->assertEquals('Grand Ballroom Plataran', $details['venue_name']);
        $this->assertEquals('08:00 - 10:00 WIB', $details['ceremony_time']);
        $this->assertEquals('Daffa', $story->getGroomNickname());
        $this->assertEquals('Caca', $story->getBrideNickname());
        $this->assertEquals('Daffa Ramadhan, S.T.', $story->getGroomFullName());
        $this->assertEquals('Clarissa Putri, S.I.Kom.', $story->getBrideFullName());
        $this->assertNotNull($details['groom_photo']);
        $this->assertNotNull($details['bride_photo']);
        $this->assertStringContainsString('storage/stories/couples', $details['groom_photo']);
        $this->assertStringContainsString('storage/stories/couples', $details['bride_photo']);
        $this->assertEquals('8020998812', $details['bank_1_number']);
        $this->assertEquals('137001928382', $details['bank_2_number']);
    }

    /**
     * Test SVG QR Code generator output validity.
     */
    public function test_qr_code_generator_produces_valid_svg(): void
    {
        $action = app(GenerateStoryQrCodeAction::class);
        $path = $action->execute('https://majaflower.com/s/sample-slug-test', 'sample-slug-test');

        $this->assertEquals('stories/qr/sample-slug-test.svg', $path);
        Storage::disk('public')->assertExists($path);

        $content = Storage::disk('public')->get($path);
        $this->assertStringContainsString('<svg', $content);
        $this->assertStringContainsString('</svg>', $content);
    }

    /**
     * Test staff can view and render print layout card.
     */
    public function test_staff_can_view_print_layout_card(): void
    {
        $user = User::factory()->create();

        $story = DigitalStory::create([
            'slug' => 'print-card-test-' . uniqid(),
            'story_type' => StoryType::LOVE_LETTER,
            'duration_plan' => StoryDurationPlan::ONE_MONTH,
            'status' => StoryStatus::ACTIVE,
            'theme' => StoryTemplateTheme::ROMANTIC_ROSE,
            'title' => 'Kartu Ucapan Buket Spesial',
            'sender_name' => 'Bintang',
            'recipient_name' => 'Bulan',
            'message' => 'Semoga bunga ini membuatmu tersenyum.',
        ]);

        $response = $this->actingAs($user)->get(route('admin.digital-stories.print', $story));
        $response->assertStatus(200);
        $response->assertSee('Cetak Kartu QR Buket');
        $response->assertSee('Download Kartu PNG', false);
        $response->assertSee('QR Saja (PNG)', false);
        $response->assertSee('Cetak / Simpan PDF', false);
        $response->assertSee('Taman Bunga Rimbun', false);
        $response->assertSee('Buket Pita Manis', false);
        $response->assertSee('Tangkai Tulip Besar', false);
        $response->assertSee('Botanical Elegan', false);
        $response->assertSee('Blush Sakura', false);
        $response->assertSee('Custom Hex', false);
        $response->assertSee('updateHexColor', false);
        $response->assertSee('qr-artwork-a6', false);
        $response->assertSee('Bulan');
        $response->assertSee('Bintang');
        $response->assertSee('ID: ' . $story->slug);
    }

    /**
     * Test CMS order follow-up and WhatsApp link generation.
     */
    public function test_cms_pipeline_and_whatsapp_follow_up_url(): void
    {
        $story = DigitalStory::create([
            'slug' => 'order-followup-' . uniqid(),
            'order_code' => 'MF-202611-0089',
            'customer_phone' => '081299887766',
            'fulfillment_status' => StoryFulfillmentStatus::PENDING_CONTENT,
            'story_type' => StoryType::LOVE_LETTER,
            'duration_plan' => StoryDurationPlan::ONE_MONTH,
            'status' => StoryStatus::ACTIVE,
            'theme' => StoryTemplateTheme::ROMANTIC_ROSE,
            'title' => 'Pesanan Buket Mawar Pink',
            'sender_name' => 'Andi',
            'recipient_name' => 'Siti',
            'message' => 'Menunggu kelengkapan pesan dari Andi...',
        ]);

        $this->assertEquals('6281299887766', $story->clean_customer_phone);
        $this->assertNotNull($story->whatsapp_follow_up_url);
        $this->assertStringContainsString('https://wa.me/6281299887766', $story->whatsapp_follow_up_url);
        $this->assertStringContainsString('MF-202611-0089', urldecode($story->whatsapp_follow_up_url));
    }

    /**
     * Test multi-template registry and dynamic template rendering.
     */
    public function test_multi_template_registry_and_rendering(): void
    {
        $registry = app(StoryTemplateRegistry::class);

        $this->assertGreaterThanOrEqual(4, $registry->forType(StoryType::LOVE_LETTER)->count());
        $this->assertGreaterThanOrEqual(3, $registry->forType(StoryType::WEDDING_INVITATION)->count());
        $this->assertContains(StoryTemplateKey::WEDDING_CUTE_PASTEL, $registry->forType(StoryType::WEDDING_INVITATION));
        $this->assertContains(StoryTemplateKey::WEDDING_CLASSIC_HERITAGE, $registry->forType(StoryType::WEDDING_INVITATION));
        $this->assertContains(StoryTemplateKey::WEDDING_ELEGANT_LUXURY, $registry->forType(StoryType::WEDDING_INVITATION));

        // Test rendering a specific template (Midnight Rose)
        $story = DigitalStory::create([
            'slug' => 'midnight-test-' . uniqid(),
            'template_key' => StoryTemplateKey::MIDNIGHT_ROSE,
            'story_type' => StoryType::LOVE_LETTER,
            'duration_plan' => StoryDurationPlan::ONE_MONTH,
            'status' => StoryStatus::ACTIVE,
            'theme' => StoryTemplateTheme::ROMANTIC_ROSE,
            'title' => 'Mawar Tengah Malam',
            'sender_name' => 'Adit',
            'recipient_name' => 'Bella',
            'message' => 'Pesona mawar di keheningan malam...',
        ]);

        $response = $this->get(route('story.public.show', ['slug' => $story->slug]));
        $response->assertStatus(200);
        $response->assertSee('Midnight Rose Edition');
        $response->assertSee('Bella');
        $response->assertSee('Adit');
    }

    /**
     * Test quick update fulfillment status in CMS.
     */
    public function test_quick_update_fulfillment_status(): void
    {
        $user = User::factory()->create();

        $story = DigitalStory::create([
            'slug' => 'fulfillment-update-' . uniqid(),
            'fulfillment_status' => StoryFulfillmentStatus::DRAFTING,
            'story_type' => StoryType::LOVE_LETTER,
            'duration_plan' => StoryDurationPlan::ONE_MONTH,
            'status' => StoryStatus::ACTIVE,
            'theme' => StoryTemplateTheme::ROMANTIC_ROSE,
            'title' => 'Update Status Test',
            'sender_name' => 'Faris',
            'recipient_name' => 'Gita',
            'message' => 'Konten...',
        ]);

        $response = $this->actingAs($user)->patch(route('admin.digital-stories.fulfillment', $story), [
            'fulfillment_status' => StoryFulfillmentStatus::READY_TO_PRINT->value,
        ]);

        $response->assertRedirect();
        $story->refresh();
        $this->assertEquals(StoryFulfillmentStatus::READY_TO_PRINT, $story->fulfillment_status);
    }

    /**
     * Test public live template preview renders with demo data and share buttons.
     */
    public function test_public_template_live_preview_renders_with_demo_data_and_share_buttons(): void
    {
        // 1. Test Love Letter Template Preview
        $loveResponse = $this->get(route('story.public.preview', ['templateKey' => 'vintage_envelope']));
        $loveResponse->assertStatus(200);
        $loveResponse->assertSee('Contoh Template Live');
        $loveResponse->assertSee('Salin Link Contoh');
        $loveResponse->assertSee('Share WA');
        $loveResponse->assertSee('Adinda Kirana');
        $loveResponse->assertSee('Rian Pratama');

        // 2. Test Wedding Invitation Template Preview
        $weddingResponse = $this->get(route('story.public.preview', ['templateKey' => 'online_wedding']));
        $weddingResponse->assertStatus(200);
        $weddingResponse->assertSee('Contoh Template Live');
        $weddingResponse->assertSee('The Wedding of Adinda & Rian');
        $weddingResponse->assertSee('Grand Glasshouse Ballroom Maja');

        // 3. Test Invalid Template Key returns 404
        $invalidResponse = $this->get(route('story.public.preview', ['templateKey' => 'invalid_template_xyz']));
        $invalidResponse->assertStatus(404);
    }

    /**
     * Test demo rsvp returns friendly success response without modifying database.
     */
    public function test_demo_rsvp_submission_returns_friendly_response(): void
    {
        $response = $this->postJson(route('story.public.rsvp', ['slug' => 'demo-online_wedding']), [
            'guest_name' => 'Demo Guest',
            'attendance_status' => 'attending',
            'guest_count' => 2,
            'wishes' => 'Semoga bahagia selalu!',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Terima kasih atas doa restunya! (Mode Pratinjau Demo)',
        ]);
    }

    /**
     * Test all template views render with zero exceptions in preview and live mode.
     */
    public function test_all_templates_render_successfully(): void
    {
        $registry = app(StoryTemplateRegistry::class);

        foreach ($registry->all() as $template) {
            $response = $this->get(route('story.public.preview', ['templateKey' => $template->value]));
            $response->assertStatus(200);
            $response->assertSee($template->title());
        }
    }

    /**
     * Test standardized Lucu, Klasik, and Elegan templates for both Surat and Undangan.
     */
    public function test_standardized_lucu_klasik_elegan_templates_for_surat_and_undangan(): void
    {
        $registry = app(StoryTemplateRegistry::class);

        // 1. Verify Surat (Love Letter) theme taxonomy
        $this->assertEquals('lucu', StoryTemplateKey::ONLINE_LOVE_LETTER->themeStyle());
        $this->assertEquals('klasik', StoryTemplateKey::VINTAGE_ENVELOPE->themeStyle());
        $this->assertEquals('elegan', StoryTemplateKey::MIDNIGHT_ROSE->themeStyle());
        $this->assertEquals(StoryType::LOVE_LETTER, StoryTemplateKey::ONLINE_LOVE_LETTER->storyType());
        $this->assertEquals(StoryType::LOVE_LETTER, StoryTemplateKey::VINTAGE_ENVELOPE->storyType());
        $this->assertEquals(StoryType::LOVE_LETTER, StoryTemplateKey::MIDNIGHT_ROSE->storyType());

        // 2. Verify Undangan (Wedding Invitation) theme taxonomy
        $this->assertEquals('lucu', StoryTemplateKey::WEDDING_CUTE_PASTEL->themeStyle());
        $this->assertEquals('klasik', StoryTemplateKey::WEDDING_CLASSIC_HERITAGE->themeStyle());
        $this->assertEquals('elegan', StoryTemplateKey::WEDDING_ELEGANT_LUXURY->themeStyle());
        $this->assertEquals(StoryType::WEDDING_INVITATION, StoryTemplateKey::WEDDING_CUTE_PASTEL->storyType());
        $this->assertEquals(StoryType::WEDDING_INVITATION, StoryTemplateKey::WEDDING_CLASSIC_HERITAGE->storyType());
        $this->assertEquals(StoryType::WEDDING_INVITATION, StoryTemplateKey::WEDDING_ELEGANT_LUXURY->storyType());

        // 3. Test Live Rendering of Undangan Lucu (Cute Pastel)
        $cuteWedding = DigitalStory::create([
            'slug' => 'wedding-cute-' . uniqid(),
            'story_type' => StoryType::WEDDING_INVITATION,
            'template_key' => StoryTemplateKey::WEDDING_CUTE_PASTEL,
            'duration_plan' => StoryDurationPlan::ONE_YEAR,
            'status' => StoryStatus::ACTIVE,
            'theme' => StoryTemplateTheme::ROMANTIC_ROSE,
            'title' => 'The Wedding of Daffa & Caca 💕',
            'sender_name' => 'Keluarga Bpk. Bambang',
            'recipient_name' => 'Sahabat Tercinta',
            'message' => 'Dengan penuh rasa syukur kami mengundang...',
            'event_date' => now()->addDays(20),
        ]);
        $responseCute = $this->get(route('story.public.show', $cuteWedding->slug) . '?to=Budi');
        $responseCute->assertStatus(200);
        $responseCute->assertSee('Budi');
        $responseCute->assertSee('The Wedding of Daffa & Caca 💕');

        // 4. Test Live Rendering of Undangan Klasik (Classic Heritage)
        $classicWedding = DigitalStory::create([
            'slug' => 'wedding-classic-' . uniqid(),
            'story_type' => StoryType::WEDDING_INVITATION,
            'template_key' => StoryTemplateKey::WEDDING_CLASSIC_HERITAGE,
            'duration_plan' => StoryDurationPlan::ONE_YEAR,
            'status' => StoryStatus::ACTIVE,
            'theme' => StoryTemplateTheme::RUSTIC_BOTANICAL,
            'title' => 'The Wedding of Raden Arya & Dyah Ayu 📜',
            'sender_name' => 'Keluarga Bpk. Ir. H. Bambang Kusuma',
            'recipient_name' => 'Tamu Terhormat',
            'message' => 'Merupakan suatu kehormatan bagi kami...',
            'event_date' => now()->addDays(20),
        ]);
        $responseClassic = $this->get(route('story.public.show', $classicWedding->slug) . '?to=Ibu+Siti');
        $responseClassic->assertStatus(200);
        $responseClassic->assertSee('Ibu Siti');
        $responseClassic->assertSee('The Wedding of Raden Arya & Dyah Ayu 📜');

        // 5. Test Live Rendering of Undangan Elegan (Elegant Luxury)
        $luxuryWedding = DigitalStory::create([
            'slug' => 'wedding-luxury-' . uniqid(),
            'story_type' => StoryType::WEDDING_INVITATION,
            'template_key' => StoryTemplateKey::WEDDING_ELEGANT_LUXURY,
            'duration_plan' => StoryDurationPlan::ONE_YEAR,
            'status' => StoryStatus::ACTIVE,
            'theme' => StoryTemplateTheme::MODERN_EMERALD,
            'title' => 'The Royal Wedding of Leonardo & Kimberly ✨',
            'sender_name' => 'Keluarga Bpk. William Adisurya',
            'recipient_name' => 'Distinguished VIP Guest',
            'message' => 'We cordially invite you to celebrate...',
            'event_date' => now()->addDays(20),
        ]);
        $responseLuxury = $this->get(route('story.public.show', $luxuryWedding->slug) . '?to=Mr.+Alexander');
        $responseLuxury->assertStatus(200);
        $responseLuxury->assertSee('Mr. Alexander');
        $responseLuxury->assertSee('The Royal Wedding of Leonardo & Kimberly ✨');
    }

    /**
     * Test wedding personalized guest link generator, persistence, and personalized invitation cover.
     */
    public function test_wedding_guest_link_generator_and_personalized_invitation_cover(): void
    {
        $user = User::factory()->create();

        $wedding = DigitalStory::create([
            'order_code' => 'MF-WED-GUEST',
            'slug' => 'wedding-personal-' . uniqid(),
            'story_type' => StoryType::WEDDING_INVITATION,
            'duration_plan' => StoryDurationPlan::ONE_YEAR,
            'status' => StoryStatus::ACTIVE,
            'theme' => StoryTemplateTheme::CLASSIC_GOLD,
            'template_key' => StoryTemplateKey::ONLINE_WEDDING,
            'title' => 'The Wedding of Sarah & Dimas',
            'sender_name' => 'Sarah',
            'recipient_name' => 'Dimas',
            'message' => 'Pernikahan agung...',
        ]);

        // 1. Staff accesses dedicated guest link generator workspace
        $viewResponse = $this->actingAs($user)->get(route('admin.digital-stories.guests', $wedding));
        $viewResponse->assertStatus(200);
        $viewResponse->assertSee('Generator Undangan Personal');
        $viewResponse->assertSee('Salin Seluruh Link Undangan Sekaligus');
        $viewResponse->assertSee('Tanpa Barcode');

        // Verify fulfillment WhatsApp message for wedding focuses on links without barcode/bouquet wording
        $weddingWa = urldecode(StoryFulfillmentStatus::COMPLETED->generateWaMessage($wedding));
        $this->assertStringContainsString('Link Utama Undangan', $weddingWa);
        $this->assertStringNotContainsString('QR Code', $weddingWa);
        $this->assertStringNotContainsString('buket', $weddingWa);

        // 2. Staff pastes raw guest names line-by-line and saves
        $rawGuestNames = "Bpk. Budi Santoso & Keluarga\ndr. Hendra Pratama\nSiti Aminah";
        $saveResponse = $this->actingAs($user)->postJson(route('admin.digital-stories.guests.save', $wedding), [
            'guest_names' => $rawGuestNames,
            'wa_template' => "Halo {nama_tamu}, hadir yuk di {judul_acara}: {link_undangan}"
        ]);

        $saveResponse->assertStatus(200);
        $saveResponse->assertJson([
            'success' => true,
            'count' => 3,
        ]);

        $wedding->refresh();
        $guestList = $wedding->getGuestList();
        $this->assertCount(3, $guestList);
        $this->assertEquals('Bpk. Budi Santoso & Keluarga', $guestList[0]);

        // 3. Verify helper methods produce proper URLs and messages
        $invitationUrl = $wedding->getGuestInvitationUrl('Bpk. Budi Santoso & Keluarga');
        $this->assertStringContainsString('to=Bpk.', $invitationUrl);
        $this->assertStringContainsString('Budi', $invitationUrl);

        $waMsg = $wedding->generateWaMessageForGuest('Bpk. Budi Santoso & Keluarga');
        $this->assertStringContainsString('Bpk. Budi Santoso & Keluarga', $waMsg);
        $this->assertStringContainsString($invitationUrl, $waMsg);

        // 4. Guest visits personal link and sees personalized cover & name on invitation
        $guestVisitResponse = $this->get(route('story.public.show', [
            'slug' => $wedding->slug,
            'to' => 'Bpk. Budi Santoso & Keluarga'
        ]));
        $guestVisitResponse->assertStatus(200);
        $guestVisitResponse->assertSee('Bpk. Budi Santoso &amp; Keluarga', false);
        $guestVisitResponse->assertSee('The Wedding Invitation');
        $guestVisitResponse->assertSee('Buka Undangan');
    }

    /**
     * Test admin can store and update story via HTTP Form Request endpoints.
     */
    public function test_admin_can_store_and_update_story_via_http_endpoints(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $storePayload = [
            'story_type' => StoryType::LOVE_LETTER->value,
            'duration_plan' => StoryDurationPlan::ONE_MONTH->value,
            'theme' => StoryTemplateTheme::ROMANTIC_ROSE->value,
            'title' => 'Kisah Kasih Endpoint Test',
            'sender_name' => 'Alif',
            'recipient_name' => 'Bintang',
            'message' => 'Pesan cinta via form request controller...',
            'photos' => [UploadedFile::fake()->image('wedding-raw.jpg', 1200, 1200)],
        ];

        $storeResponse = $this->actingAs($user)->post(route('admin.digital-stories.store'), $storePayload);
        $storeResponse->assertRedirect();

        $story = DigitalStory::where('title', 'Kisah Kasih Endpoint Test')->with('media')->first();
        $this->assertNotNull($story);
        $this->assertCount(1, $story->media);
        $storedMedia = $story->media->first();
        $this->assertStringEndsWith('.webp', $storedMedia->file_path);
        $this->assertEquals('image/webp', $storedMedia->mime_type);
        Storage::disk('public')->assertExists($storedMedia->file_path);
        $this->assertLessThanOrEqual(100 * 1024, strlen(Storage::disk('public')->get($storedMedia->file_path)));

        $updateResponse = $this->actingAs($user)->put(route('admin.digital-stories.update', $story), [
            'title' => 'Kisah Kasih Endpoint Test (Updated)',
            'message' => 'Pesan cinta yang telah diperbarui...',
            'sender_name' => 'Alif Updated',
            'recipient_name' => 'Bintang Updated',
            'theme' => StoryTemplateTheme::MODERN_EMERALD->value,
            'duration_plan' => StoryDurationPlan::SIX_MONTHS->value,
            'status' => StoryStatus::ACTIVE->value,
            'new_photos' => [UploadedFile::fake()->image('wedding-update.jpg', 1000, 1000)],
        ]);

        $updateResponse->assertRedirect(route('admin.digital-stories.index'));
        $story->refresh();
        $this->assertEquals('Kisah Kasih Endpoint Test (Updated)', $story->title);
        $this->assertCount(2, $story->media);

        foreach ($story->media as $mediaItem) {
            $this->assertStringEndsWith('.webp', $mediaItem->file_path);
            $this->assertEquals('image/webp', $mediaItem->mime_type);
            Storage::disk('public')->assertExists($mediaItem->file_path);
            $this->assertLessThanOrEqual(100 * 1024, strlen(Storage::disk('public')->get($mediaItem->file_path)));
        }
    }

    /**
     * Test admin can delete story from pipeline with transaction and storage cleanup.
     */
    public function test_admin_can_delete_story_from_pipeline(): void
    {
        $user = User::factory()->create();

        $story = DigitalStory::create([
            'slug' => 'to-delete-' . uniqid(),
            'story_type' => StoryType::LOVE_LETTER,
            'duration_plan' => StoryDurationPlan::ONE_MONTH,
            'status' => StoryStatus::ACTIVE,
            'theme' => StoryTemplateTheme::ROMANTIC_ROSE,
            'title' => 'Pesanan Yang Akan Dihapus',
            'sender_name' => 'Fulan',
            'recipient_name' => 'Fulanah',
            'message' => 'Konten...',
        ]);

        $indexResponse = $this->actingAs($user)->get(route('admin.digital-stories.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('openDeleteModal');

        $deleteResponse = $this->actingAs($user)->delete(route('admin.digital-stories.destroy', $story));
        $deleteResponse->assertRedirect(route('admin.digital-stories.index'));
        $deleteResponse->assertSessionHas('success');

        $this->assertSoftDeleted('digital_stories', ['id' => $story->id]);
    }

    /**
     * Test audio trimming start and end cut persistence and accessors.
     */
    public function test_audio_trimming_start_and_end_cut_persistence(): void
    {
        $user = User::factory()->create();

        $storePayload = [
            'story_type' => StoryType::WEDDING_INVITATION->value,
            'duration_plan' => StoryDurationPlan::LIFETIME->value,
            'theme' => StoryTemplateTheme::CLASSIC_GOLD->value,
            'title' => 'Wedding Audio Trim Test',
            'sender_name' => 'Romeo',
            'recipient_name' => 'Juliet',
            'message' => 'Pesan pernikahan dengan audio cut...',
            'audio_title' => 'Acoustic Guitar Romance',
            'audio_start_sec' => 45.5,
            'audio_end_sec' => 120.0,
        ];

        $storeResponse = $this->actingAs($user)->post(route('admin.digital-stories.store'), $storePayload);
        $storeResponse->assertRedirect();

        $story = DigitalStory::where('title', 'Wedding Audio Trim Test')->firstOrFail();
        $this->assertEquals(45.5, $story->audio_start_sec);
        $this->assertEquals(120.0, $story->audio_end_sec);
        $this->assertEquals('00:45', $story->audio_start_formatted);
        $this->assertEquals('02:00', $story->audio_end_formatted);

        // Update audio trimming cut
        $updateResponse = $this->actingAs($user)->put(route('admin.digital-stories.update', $story), [
            'title' => 'Wedding Audio Trim Test (Re-Cut)',
            'sender_name' => 'Romeo',
            'recipient_name' => 'Juliet',
            'message' => 'Pesan pernikahan dengan audio cut...',
            'audio_start_sec' => 60,
            'audio_end_sec' => 180,
        ]);

        $updateResponse->assertRedirect(route('admin.digital-stories.index'));
        $story->refresh();
        $this->assertEquals(60.0, $story->audio_start_sec);
        $this->assertEquals(180.0, $story->audio_end_sec);
        $this->assertEquals('01:00', $story->audio_start_formatted);
        $this->assertEquals('03:00', $story->audio_end_formatted);
    }

    /**
     * Test love letter photo section is optional: hidden when no photos exist, shown when photos exist, and demo still shows sample photos.
     */
    public function test_love_letter_photo_section_is_optional(): void
    {
        $user = User::factory()->create();

        // 1. Store love letter via HTTP endpoint without uploading any photos
        $storeResponse = $this->actingAs($user)->post(route('admin.digital-stories.store'), [
            'story_type' => StoryType::LOVE_LETTER->value,
            'template_key' => StoryTemplateKey::ONLINE_LOVE_LETTER->value,
            'duration_plan' => StoryDurationPlan::ONE_MONTH->value,
            'theme' => StoryTemplateTheme::ROMANTIC_ROSE->value,
            'title' => 'Surat Cinta Tanpa Foto',
            'sender_name' => 'Raka',
            'recipient_name' => 'Nadia',
            'message' => 'Meskipun tanpa foto, surat ini penuh ketulusan untukmu.',
        ]);
        $storeResponse->assertRedirect();

        $storyWithoutPhotos = DigitalStory::where('title', 'Surat Cinta Tanpa Foto')->with('media')->firstOrFail();
        $this->assertCount(0, $storyWithoutPhotos->media);

        // 2. Verify all love-letter templates hide the photo section when no photos exist
        $loveLetterTemplates = [
            StoryTemplateKey::ONLINE_LOVE_LETTER,
            StoryTemplateKey::VINTAGE_ENVELOPE,
            StoryTemplateKey::MIDNIGHT_ROSE,
            StoryTemplateKey::RETRO_POLAROID,
            StoryTemplateKey::MINIMALIST_AESTHETIC,
        ];

        foreach ($loveLetterTemplates as $tpl) {
            $storyWithoutPhotos->update(['template_key' => $tpl]);

            $response = $this->get(route('story.public.show', ['slug' => $storyWithoutPhotos->slug]));
            $response->assertStatus(200);
            $response->assertSee('Surat Cinta Tanpa Foto');
            $response->assertSee('Meskipun tanpa foto, surat ini penuh ketulusan untukmu.');
            $response->assertDontSee('Foto Kita & Catatan Rahasia', false);
            $response->assertDontSee('Koleksi Kenangan Manis', false);
            $response->assertDontSee('class="flip-card', false);
            $response->assertDontSee('images.unsplash.com/photo-1518895949257', false);
        }

        // 3. Upload a photo via update endpoint and verify photo section is displayed
        $updateWithPhoto = $this->actingAs($user)->put(route('admin.digital-stories.update', $storyWithoutPhotos), [
            'title' => 'Surat Cinta Dengan Foto',
            'sender_name' => 'Raka',
            'recipient_name' => 'Nadia',
            'message' => 'Kini surat ini dilengkapi satu foto kenangan spesial.',
            'new_photos' => [UploadedFile::fake()->image('kenangan.jpg', 800, 800)],
        ]);
        $updateWithPhoto->assertRedirect(route('admin.digital-stories.index'));

        $storyWithoutPhotos->refresh();
        $storyWithoutPhotos->load('media');
        $this->assertCount(1, $storyWithoutPhotos->media);

        $responseWithPhoto = $this->get(route('story.public.show', ['slug' => $storyWithoutPhotos->slug]));
        $responseWithPhoto->assertStatus(200);
        $responseWithPhoto->assertSee('Foto Kita & Catatan Rahasia', false);
        $responseWithPhoto->assertSee('Koleksi Kenangan Manis', false);
        $responseWithPhoto->assertSee('class="flip-card', false);
        $responseWithPhoto->assertSee($storyWithoutPhotos->media->first()->file_url, false);

        // 4. Delete the photo and verify photo section disappears again
        $photoId = $storyWithoutPhotos->media->first()->id;
        $this->actingAs($user)->put(route('admin.digital-stories.update', $storyWithoutPhotos), [
            'title' => 'Surat Cinta Dengan Foto',
            'sender_name' => 'Raka',
            'recipient_name' => 'Nadia',
            'message' => 'Kini surat ini kembali tanpa foto.',
            'delete_photos' => [$photoId],
        ])->assertRedirect(route('admin.digital-stories.index'));

        $responseAfterDelete = $this->get(route('story.public.show', ['slug' => $storyWithoutPhotos->slug]));
        $responseAfterDelete->assertStatus(200);
        $responseAfterDelete->assertDontSee('Foto Kita & Catatan Rahasia', false);
        $responseAfterDelete->assertDontSee('class="flip-card', false);

        // 5. Verify live template demo preview still displays demo photos
        $demoResponse = $this->get(route('story.public.preview', ['templateKey' => StoryTemplateKey::ONLINE_LOVE_LETTER->value]));
        $demoResponse->assertStatus(200);
        $demoResponse->assertSee('Foto Kita & Catatan Rahasia', false);
    }

    /**
     * Test admin can add and delete letter occasion categories, and existing stories preserve their snapshot.
     */
    public function test_admin_can_create_update_and_delete_story_occasions(): void
    {
        $user = User::factory()->create();

        // Default seeded occasions exist and admin views render cleanly without leaked JS
        $this->assertGreaterThanOrEqual(5, StoryOccasion::count());
        $this->assertDatabaseHas('story_occasions', ['slug' => 'wisuda-kelulusan']);
        $this->assertDatabaseHas('story_occasions', ['slug' => 'kelahiran-bayi']);

        $createPage = $this->actingAs($user)->get(route('admin.digital-stories.create'));
        $createPage->assertStatus(200);
        $createPage->assertSee('x-data="majaOccasionSelector(', false);
        $createPage->assertDontSee('meta[name=\"csrf-token\"]', false);

        $occasionsPage = $this->actingAs($user)->get(route('admin.occasions.index'));
        $occasionsPage->assertStatus(200);
        $occasionsPage->assertSee('x-data="majaOccasionManager(', false);
        $occasionsPage->assertDontSee('meta[name=\\"csrf-token\\"]', false);

        // Create new custom occasion via JSON endpoint
        $createRes = $this->actingAs($user)->postJson(route('admin.occasions.store'), [
            'name' => 'Hari Ibu',
            'icon' => '💐',
            'date_label' => 'Tanggal Hari Ibu (Opsional)',
            'date_mode' => OccasionDateMode::DATE_BADGE->value,
            'date_badge_prefix' => '💐 Spesial Hari Ibu',
            'greeting_badge' => '💐 Selamat Hari Ibu! 💐',
            'greeting_subtitle' => 'Terima kasih atas doa dan kasih sayangmu sepanjang masa.',
            'show_romantic_extras' => false,
        ]);

        $createRes->assertStatus(201)->assertJsonPath('success', true);
        $occasionId = (int) $createRes->json('occasion.id');

        $this->assertDatabaseHas('story_occasions', [
            'id' => $occasionId,
            'name' => 'Hari Ibu',
            'show_romantic_extras' => false,
        ]);

        // Create a digital story linked to that custom occasion
        $storyRes = $this->actingAs($user)->post(route('admin.digital-stories.store'), [
            'story_type' => StoryType::LOVE_LETTER->value,
            'occasion_id' => $occasionId,
            'template_key' => StoryTemplateKey::ONLINE_LOVE_LETTER->value,
            'duration_plan' => StoryDurationPlan::ONE_MONTH->value,
            'theme' => StoryTemplateTheme::RUSTIC_BOTANICAL->value,
            'title' => 'Untuk Bunda Tercinta',
            'sender_name' => 'Raka',
            'recipient_name' => 'Bunda',
            'message' => 'Terima kasih selalu menjadi rumah terbaik bagi kami.',
            'event_date' => '2026-12-22',
        ]);
        $storyRes->assertRedirect();

        $story = DigitalStory::where('title', 'Untuk Bunda Tercinta')->firstOrFail();
        $this->assertEquals($occasionId, $story->occasion_id);

        // Delete the occasion category
        $deleteRes = $this->actingAs($user)->deleteJson(route('admin.occasions.destroy', $occasionId));
        $deleteRes->assertOk()->assertJsonPath('success', true);
        $this->assertDatabaseMissing('story_occasions', ['id' => $occasionId]);

        // Story retains its snapshot and still renders without romantic mini-game
        $story->refresh();
        $this->assertNull($story->occasion_id);

        $publicRes = $this->get(route('story.public.show', ['slug' => $story->slug]));
        $publicRes->assertStatus(200);
        $publicRes->assertSee('Selamat Hari Ibu!', false);
        $publicRes->assertSee('Spesial Hari Ibu', false);
        $publicRes->assertDontSee('Kamu sayang sama aku gak?', false);
        $publicRes->assertDontSee('3 Kupon Cinta Resmi', false);
    }

    /**
     * Test non-romantic occasions (graduation, newborn) and empty event_date render appropriately.
     */
    public function test_letter_adapts_date_and_copy_to_occasion_category(): void
    {
        $user = User::factory()->create();
        $wisuda = StoryOccasion::where('slug', 'wisuda-kelulusan')->firstOrFail();
        $kelahiran = StoryOccasion::where('slug', 'kelahiran-bayi')->firstOrFail();

        // 1. Graduation with date
        $this->actingAs($user)->post(route('admin.digital-stories.store'), [
            'story_type' => StoryType::LOVE_LETTER->value,
            'occasion_id' => $wisuda->id,
            'template_key' => StoryTemplateKey::ONLINE_LOVE_LETTER->value,
            'duration_plan' => StoryDurationPlan::ONE_MONTH->value,
            'theme' => StoryTemplateTheme::MODERN_EMERALD->value,
            'title' => 'Selamat Wisuda S.Kom',
            'sender_name' => 'Teman Seperjuangan',
            'recipient_name' => 'Nadia',
            'message' => 'Selamat atas gelar barunya, semoga ilmunya berkah!',
            'event_date' => '2026-11-28',
        ])->assertRedirect();

        $gradStory = DigitalStory::where('title', 'Selamat Wisuda S.Kom')->firstOrFail();
        $gradView = $this->get(route('story.public.show', ['slug' => $gradStory->slug]));
        $gradView->assertStatus(200);
        $gradView->assertSee('Happy Graduation!', false);
        $gradView->assertSee('Momen Wisuda', false);
        $gradView->assertSee('Rayakan Momen Ini', false);
        $gradView->assertDontSee('Aku Masih Naksir Kamu', false);
        $gradView->assertDontSee('Bebas Ngambek 24 Jam', false);

        // 2. Newborn birth without date -> no 520-day fallback pill shown
        $this->actingAs($user)->post(route('admin.digital-stories.store'), [
            'story_type' => StoryType::LOVE_LETTER->value,
            'occasion_id' => $kelahiran->id,
            'template_key' => StoryTemplateKey::ONLINE_LOVE_LETTER->value,
            'duration_plan' => StoryDurationPlan::ONE_MONTH->value,
            'theme' => StoryTemplateTheme::RUSTIC_BOTANICAL->value,
            'title' => 'Selamat Datang Baby Kenzo',
            'sender_name' => 'Keluarga Besar',
            'recipient_name' => 'Baby Kenzo',
            'message' => 'Semoga tumbuh sehat dan bahagia selalu.',
            'event_date' => '',
        ])->assertRedirect();

        $babyStory = DigitalStory::where('title', 'Selamat Datang Baby Kenzo')->firstOrFail();
        $this->assertNull($babyStory->event_date);

        $babyView = $this->get(route('story.public.show', ['slug' => $babyStory->slug]));
        $babyView->assertStatus(200);
        $babyView->assertSee('Selamat Datang Buah Hati!', false);
        $babyView->assertDontSee('520 Hari', false);
        $babyView->assertDontSee('Aku Masih Naksir Kamu', false);

        // 3. Countdown occasion renders live countdown widget
        $countdownOccasion = app(\App\Domains\DigitalStory\Actions\CreateStoryOccasionAction::class)->execute([
            'name' => 'Countdown Hari Spesial',
            'icon' => '⏳',
            'date_label' => 'Tanggal Target Countdown',
            'date_mode' => OccasionDateMode::COUNT_DOWN->value,
            'date_badge_prefix' => '⏳ Menuju Hari H',
            'greeting_badge' => '⏳ Menghitung Hari ✨',
            'show_romantic_extras' => false,
        ]);

        $this->actingAs($user)->post(route('admin.digital-stories.store'), [
            'story_type' => StoryType::LOVE_LETTER->value,
            'occasion_id' => $countdownOccasion->id,
            'template_key' => StoryTemplateKey::ONLINE_LOVE_LETTER->value,
            'duration_plan' => StoryDurationPlan::ONE_MONTH->value,
            'theme' => StoryTemplateTheme::MODERN_EMERALD->value,
            'title' => 'Menuju Hari Bahagia',
            'sender_name' => 'Tim Maja',
            'recipient_name' => 'Nadia',
            'message' => 'Sebentar lagi hari spesialmu tiba!',
            'event_date' => Carbon::now()->addDays(10)->format('Y-m-d'),
        ])->assertRedirect();

        $countdownStory = DigitalStory::where('title', 'Menuju Hari Bahagia')->firstOrFail();
        $countdownView = $this->get(route('story.public.show', ['slug' => $countdownStory->slug]));
        $countdownView->assertStatus(200);
        $countdownView->assertSee('isCountdownMode: true', false);
        $countdownView->assertSee('Menuju Hari H', false);
        $countdownView->assertSee('x-text="cdDays"', false);
    }

    /**
     * Test reusable music track library upload, reuse across stories, and safe deletion.
     */
    public function test_reusable_audio_track_library_and_safe_deletion(): void
    {
        $user = User::factory()->create();

        // 1. Admin tracks index renders cleanly
        $this->actingAs($user)->get(route('admin.tracks.index'))
            ->assertStatus(200)
            ->assertSee('Pustaka Musik Reusable');

        // 2. Uploading audio with save_to_track_library=1 stores relative path & creates StoryTrack
        $audioUpload = UploadedFile::fake()->create('perfect-song.mp3', 200, 'audio/mpeg');
        $this->actingAs($user)->post(route('admin.digital-stories.store'), [
            'story_type' => StoryType::LOVE_LETTER->value,
            'template_key' => StoryTemplateKey::ONLINE_LOVE_LETTER->value,
            'duration_plan' => StoryDurationPlan::ONE_MONTH->value,
            'theme' => StoryTemplateTheme::ROMANTIC_ROSE->value,
            'title' => 'Surat Pertama Pakai Lagu',
            'sender_name' => 'Rian',
            'recipient_name' => 'Dinda',
            'message' => 'Lagu ini kusimpan agar bisa dipakai ulang.',
            'audio_file' => $audioUpload,
            'audio_title' => 'Perfect Acoustic',
            'save_to_track_library' => '1',
        ])->assertRedirect();

        $story1 = DigitalStory::where('title', 'Surat Pertama Pakai Lagu')->firstOrFail();
        $this->assertNotNull($story1->story_track_id);
        $this->assertStringStartsWith('stories/tracks/', (string) $story1->audio_path);
        $this->assertFalse(str_starts_with((string) $story1->audio_path, 'http'));
        Storage::disk('public')->assertExists($story1->audio_path);

        $track = StoryTrack::findOrFail($story1->story_track_id);

        // 3. Second story reuses the same track via selected_track_id
        $this->actingAs($user)->post(route('admin.digital-stories.store'), [
            'story_type' => StoryType::LOVE_LETTER->value,
            'template_key' => StoryTemplateKey::ONLINE_LOVE_LETTER->value,
            'duration_plan' => StoryDurationPlan::ONE_MONTH->value,
            'theme' => StoryTemplateTheme::ROMANTIC_ROSE->value,
            'title' => 'Surat Kedua Pakai Lagu Sama',
            'sender_name' => 'Budi',
            'recipient_name' => 'Siti',
            'message' => 'Menggunakan ulang lagu yang sama tanpa upload ulang.',
            'selected_track_id' => $track->id,
        ])->assertRedirect();

        $story2 = DigitalStory::where('title', 'Surat Kedua Pakai Lagu Sama')->firstOrFail();
        $this->assertEquals($track->id, $story2->story_track_id);
        $this->assertEquals($story1->audio_path, $story2->audio_path);

        // 4. Deleting story1 keeps shared track file intact for story2 & library
        $this->actingAs($user)->delete(route('admin.digital-stories.destroy', $story1))->assertRedirect();
        Storage::disk('public')->assertExists($track->file_path);

        // 5. Deleting track from library while story2 still uses it keeps physical file safe
        $this->actingAs($user)->deleteJson(route('admin.tracks.destroy', $track))->assertOk();
        $this->assertDatabaseMissing('story_tracks', ['id' => $track->id]);
        Storage::disk('public')->assertExists($track->file_path);

        // 6. Deleting the last referencing story cleans up the orphaned file
        $this->actingAs($user)->delete(route('admin.digital-stories.destroy', $story2))->assertRedirect();
        Storage::disk('public')->assertMissing($track->file_path);
    }

    /**
     * Test authentication security hardening defaults and strict password policy.
     */
    public function test_auth_security_defaults_and_strict_password_policy(): void
    {
        // Verify hashing, session, and auth hardening defaults
        $this->assertEquals('argon2id', config('hashing.driver'));
        $this->assertEquals(65536, config('hashing.argon.memory'));
        $this->assertEquals(1, config('hashing.argon.threads'));
        $this->assertEquals(4, config('hashing.argon.time'));

        $this->assertTrue((bool) config('session.encrypt'));
        $this->assertEquals(60, config('session.lifetime'));
        $this->assertTrue((bool) config('session.http_only'));
        $this->assertEquals('strict', config('session.same_site'));
        $this->assertEquals(900, config('auth.password_timeout'));

        // Verify weak password is rejected and strong 12+ char mixed-case/number/symbol password succeeds
        $user = User::factory()->create([
            'password' => 'OldStrong#2026',
        ]);
        $this->assertStringStartsWith('$2y$', $legacyBcrypt = \Illuminate\Support\Facades\Hash::driver('bcrypt')->make('LegacyPass#2026!'));
        \Illuminate\Support\Facades\DB::table('users')->insert([
            'name' => 'Legacy Admin',
            'email' => 'legacy-admin@majaflower.test',
            'password' => $legacyBcrypt,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->assertTrue(\Illuminate\Support\Facades\Auth::attempt([
            'email' => 'legacy-admin@majaflower.test',
            'password' => 'LegacyPass#2026!',
        ]));
        $rehashed = \Illuminate\Support\Facades\DB::table('users')->where('email', 'legacy-admin@majaflower.test')->value('password');
        $this->assertStringStartsWith('$argon2id$', (string) $rehashed);
        \Illuminate\Support\Facades\Auth::logout();

        $weakRes = $this->actingAs($user)->put(route('admin.password.update'), [
            'current_password' => 'OldStrong#2026',
            'password' => 'short123',
            'password_confirmation' => 'short123',
        ]);
        $weakRes->assertSessionHasErrors('password');

        $strongRes = $this->actingAs($user)->put(route('admin.password.update'), [
            'current_password' => 'OldStrong#2026',
            'password' => 'NewMaja#2026!Secure',
            'password_confirmation' => 'NewMaja#2026!Secure',
        ]);
        $strongRes->assertRedirect(route('admin.password.edit'));
        $strongRes->assertSessionHasNoErrors();

        $user->refresh();
        $this->assertStringStartsWith('$argon2id$', (string) $user->password);
    }

    /**
     * Test complete self-service customer intake link lifecycle:
     * create link -> customer fills form -> draft blocks public view -> admin validates & publishes -> duration starts at publish.
     */
    public function test_customer_self_service_intake_and_admin_publish_lifecycle(): void
    {
        $admin = User::factory()->create();
        $wisuda = StoryOccasion::where('slug', 'wisuda-kelulusan')->firstOrFail();
        $track = StoryTrack::firstOrFail();

        // 1. Admin creates unique self-service intake link for love_letter (1 month plan)
        $intakeRes = $this->actingAs($admin)->postJson(route('admin.digital-stories.intake.create'), [
            'story_type' => StoryType::LOVE_LETTER->value,
            'duration_plan' => StoryDurationPlan::ONE_MONTH->value,
            'order_code' => 'MF-INTAKE-001',
            'customer_phone' => '08123456789',
        ]);

        $intakeRes->assertStatus(201)->assertJsonPath('success', true);
        $storyId = (int) $intakeRes->json('story_id');
        $story = DigitalStory::findOrFail($storyId);

        $this->assertEquals(StoryStatus::DRAFT, $story->status);
        $this->assertNull($story->expired_at);
        $this->assertNotNull($story->intake_token);

        // 2. Guest opens self-service intake form and sees guided interactive sections
        \Illuminate\Support\Facades\Auth::logout();
        $formPage = $this->get(route('story.intake.show', ['token' => $story->intake_token]));
        $formPage->assertStatus(200);
        $formPage->assertSee('Pengisian Data', false);
        $formPage->assertSee('Apa fungsi bagian ini?', false);
        $formPage->assertDontSee('Kelola Pustaka', false);

        // 3. Customer submits form (including parameter tampering attempt on duration_plan/status)
        $photo1 = UploadedFile::fake()->image('grad1.jpg', 600, 600);
        $photo2 = UploadedFile::fake()->image('grad2.jpg', 600, 600);

        $submitRes = $this->post(route('story.intake.store', ['token' => $story->intake_token]), [
            'template_key' => StoryTemplateKey::VINTAGE_ENVELOPE->value,
            'occasion_id' => $wisuda->id,
            'title' => 'Selamat Wisuda Nadia!',
            'sender_name' => 'Raka',
            'recipient_name' => 'Nadia',
            'message' => 'Selamat atas gelar sarjananya, bangga sekali!',
            'event_date' => '2026-11-28',
            'selected_track_id' => $track->id,
            'photos' => [$photo1, $photo2],
            'photo_captions' => ['Sidang Skripsi', 'Foto Wisuda'],
            // Tampering attempts must be ignored
            'duration_plan' => StoryDurationPlan::LIFETIME->value,
            'status' => StoryStatus::ACTIVE->value,
        ]);

        $submitRes->assertRedirect(route('story.intake.submitted', ['token' => $story->intake_token]));

        $story->refresh();
        $story->load('media');
        $this->assertEquals(StoryStatus::DRAFT, $story->status);
        $this->assertEquals(StoryDurationPlan::ONE_MONTH, $story->duration_plan);
        $this->assertNull($story->expired_at);
        $this->assertNotNull($story->intake_submitted_at);
        $this->assertEquals($track->id, $story->story_track_id);
        $this->assertCount(2, $story->media);

        // 4. Draft is blocked publicly (423) and intake link is locked after submission
        $this->get(route('story.public.show', ['slug' => $story->slug]))->assertStatus(423);
        $this->get(route('story.intake.show', ['token' => $story->intake_token]))
            ->assertStatus(200)
            ->assertSee('Data Anda Berhasil Dikirim!');

        // 5. Logged-in admin can preview draft and publish it; duration starts at publish
        Carbon::setTestNow(Carbon::parse('2026-11-28 20:00:00'));
        $this->actingAs($admin)->get(route('story.public.show', ['slug' => $story->slug]))->assertStatus(200);

        $publishRes = $this->actingAs($admin)->post(route('admin.digital-stories.publish', $story));
        $publishRes->assertRedirect();

        $story->refresh();
        $this->assertEquals(StoryStatus::ACTIVE, $story->status);
        $this->assertEquals(StoryFulfillmentStatus::READY_TO_PRINT, $story->fulfillment_status);
        $this->assertNotNull($story->published_at);
        $this->assertEquals('2026-12-28 23:59:59', $story->expired_at?->format('Y-m-d H:i:s'));

        // 6. Now public viewer works for guests too
        \Illuminate\Support\Facades\Auth::logout();
        $this->get(route('story.public.show', ['slug' => $story->slug]))
            ->assertStatus(200)
            ->assertSee('Selamat Wisuda Nadia!');

        Carbon::setTestNow();
    }

    /**
     * Ensure every Blade view compiles cleanly during view:cache and standalone error pages render.
     */
    public function test_all_blade_views_compile_with_view_cache_and_error_views_render(): void
    {
        $this->artisan('view:cache')->assertExitCode(0);
        $this->artisan('view:clear')->assertExitCode(0);

        $html404 = view('errors.404')->render();
        $html500 = view('errors.500')->render();

        $this->assertStringContainsString('404', $html404);
        $this->assertStringContainsString('500', $html500);
        $this->assertStringContainsString('Maja Flower', $html500);
    }

    /**
     * Ensure inline category creation modal has all fields synced and additional default occasions are migrated.
     */
    public function test_inline_occasion_modal_has_complete_fields_and_migrated_occasions_exist(): void
    {
        $admin = User::factory()->create();

        $this->assertDatabaseHas('story_occasions', ['slug' => 'welcome-home-ldr']);
        $this->assertDatabaseHas('story_occasions', ['slug' => 'countdown-hari-spesial']);

        $createPage = $this->actingAs($admin)->get(route('admin.digital-stories.create'));
        $createPage->assertStatus(200);
        $createPage->assertSee('Subjudul Amplop Depan', false);
        $createPage->assertSee('Tagline Footer', false);
        $createPage->assertSee('Jadikan kategori default saat membuat surat baru', false);
        $createPage->assertSee('welcome-home-ldr', false);
        $createPage->assertSee('countdown-hari-spesial', false);
        $createPage->assertSee('name="theme"', false);
    }

    /**
     * Ensure creating a love letter from admin create form succeeds without explicit theme and validation errors render clearly.
     */
    public function test_admin_create_love_letter_succeeds_and_validation_errors_are_visible(): void
    {
        $admin = User::factory()->create();

        // 1. Validation error must flash back and render visibly in admin layout
        $invalidRes = $this->actingAs($admin)
            ->from(route('admin.digital-stories.create'))
            ->post(route('admin.digital-stories.store'), [
                'story_type' => StoryType::LOVE_LETTER->value,
                'duration_plan' => StoryDurationPlan::ONE_MONTH->value,
                'title' => 'Tes Validasi',
                'sender_name' => 'Raka',
                'recipient_name' => 'Nadia',
                'message' => 'Hai', // too short (< 5 chars)
            ]);

        $invalidRes->assertRedirect(route('admin.digital-stories.create'));
        $invalidRes->assertSessionHasErrors('message');

        $this->actingAs($admin)
            ->get(route('admin.digital-stories.create'))
            ->assertSee('Data belum dapat disimpan')
            ->assertSee('minimal harus 5 karakter');

        // 2. Submitting without explicit theme (or using form default) saves cleanly
        $validRes = $this->actingAs($admin)->post(route('admin.digital-stories.store'), [
            'story_type' => StoryType::LOVE_LETTER->value,
            'template_key' => StoryTemplateKey::ONLINE_LOVE_LETTER->value,
            'duration_plan' => StoryDurationPlan::ONE_MONTH->value,
            'title' => 'Surat Tanpa Input Theme Manual',
            'sender_name' => 'Raka',
            'recipient_name' => 'Nadia',
            'message' => 'Pesan panjang yang valid untuk disimpan di CMS.',
        ]);

        $validRes->assertRedirect();
        $this->assertDatabaseHas('digital_stories', [
            'title' => 'Surat Tanpa Input Theme Manual',
            'theme' => StoryTemplateTheme::ROMANTIC_ROSE->value,
        ]);
    }

    /**
     * Ensure both love letter and wedding templates enable immediate autoplay + gesture unlock audio hooks.
     */
    public function test_public_story_templates_enable_autoplay_on_open(): void
    {
        foreach (StoryTemplateKey::cases() as $template) {
            $res = $this->get(route('story.public.preview', ['templateKey' => $template->value]));
            $res->assertStatus(200);
            $res->assertSee('window.majaInitStoryAudio(this)', false);
            $res->assertSee('autoplay playsinline', false);
        }
    }

    /**
     * Ensure admin can save per-card color/design style and render multi-order A4 batch print studio.
     */
    public function test_admin_can_save_per_card_print_style_and_render_a4_batch_print(): void
    {
        $admin = User::factory()->create();

        $storyA = DigitalStory::create([
            'slug' => 'batch-a-' . uniqid(),
            'order_code' => 'MF-BATCH-01',
            'story_type' => StoryType::LOVE_LETTER,
            'duration_plan' => StoryDurationPlan::ONE_MONTH,
            'status' => StoryStatus::ACTIVE,
            'theme' => StoryTemplateTheme::ROMANTIC_ROSE,
            'title' => 'Kartu Pertama',
            'sender_name' => 'Rafi',
            'recipient_name' => 'Salsa',
            'message' => 'Pesan pertama untuk batch print.',
        ]);

        $storyB = DigitalStory::create([
            'slug' => 'batch-b-' . uniqid(),
            'order_code' => 'MF-BATCH-02',
            'story_type' => StoryType::LOVE_LETTER,
            'duration_plan' => StoryDurationPlan::ONE_MONTH,
            'status' => StoryStatus::ACTIVE,
            'theme' => StoryTemplateTheme::MODERN_EMERALD,
            'title' => 'Kartu Kedua',
            'sender_name' => 'Bima',
            'recipient_name' => 'Nayla',
            'message' => 'Pesan kedua untuk batch print.',
        ]);

        // Unauthenticated requests must be redirected
        $this->get(route('admin.digital-stories.print-batch', ['ids' => "{$storyA->id},{$storyB->id}"]))
            ->assertRedirect();

        // Persist custom colors for storyA
        $saveRes = $this->actingAs($admin)->patchJson(route('admin.digital-stories.print-style', $storyA), [
            'design' => 'tulip_garden',
            'preset' => 'custom',
            'colors' => [
                'bg' => '#1e293b',
                'surface' => '#ffffff',
                'accentInk' => '#0f172a',
                'flower1' => '#f43f5e',
                'flower2' => '#fb7185',
                'leaf' => '#10b981',
            ],
        ]);

        $saveRes->assertStatus(200)->assertJsonPath('success', true);
        $storyA->refresh();
        $this->assertEquals('tulip_garden', $storyA->metadata['print_card']['design']);
        $this->assertEquals('#1E293B', $storyA->metadata['print_card']['colors']['bg']);

        // Batch print endpoint renders both stories with per-story SVG prefixes and saved style
        $batchRes = $this->actingAs($admin)->get(route('admin.digital-stories.print-batch', [
            'ids' => "{$storyA->id},{$storyB->id}",
        ]));

        $batchRes->assertStatus(200);
        $batchRes->assertSee('Studio Cetak Batch Kertas A4');
        $batchRes->assertSee('Salsa');
        $batchRes->assertSee('Nayla');
        $batchRes->assertSee('#1E293B');
        $batchRes->assertSee("qr-batch-{$storyA->id}");
        $batchRes->assertSee("qr-batch-{$storyB->id}");

        // Single print card view loads saved style and A4 auto-fill sheet
        $singleRes = $this->actingAs($admin)->get(route('admin.digital-stories.print', $storyA));
        $singleRes->assertStatus(200);
        $singleRes->assertSee('Penuhi 1 Lembar A4 saat Cetak');
        $singleRes->assertSee('#1E293B');
    }

    /**
     * Ensure every message and wedding template uses the local Christina Perri - A Thousand Years
     * audio file by default (for previews and stories without custom audio), while preserving custom audio.
     */
    public function test_all_templates_and_library_use_default_local_thousand_years_audio(): void
    {
        $expectedAudioUrl = DigitalStory::defaultAudioUrl();
        $expectedTitle = DigitalStory::defaultAudioTitle();

        $this->assertStringContainsString('/music/Christina%20Perri%20-%20A%20Thousand%20Years', $expectedAudioUrl);
        $this->assertStringContainsString('%26', $expectedAudioUrl);
        $this->assertEquals('Christina Perri - A Thousand Years (Piano Cover)', $expectedTitle);

        // 1. All 9 template live previews use the local default track and never Mixkit
        foreach (StoryTemplateKey::cases() as $template) {
            $preview = $this->get(route('story.public.preview', ['templateKey' => $template->value]));
            $preview->assertStatus(200);
            $preview->assertSee('src="' . $expectedAudioUrl . '"', false);
            $preview->assertDontSee('assets.mixkit.co', false);
        }

        // 2. Published story without custom audio falls back to the local default track
        $storyWithoutAudio = DigitalStory::create([
            'slug' => 'default-audio-fallback-' . uniqid(),
            'story_type' => StoryType::WEDDING_INVITATION,
            'template_key' => StoryTemplateKey::ONLINE_WEDDING,
            'duration_plan' => StoryDurationPlan::ONE_YEAR,
            'status' => StoryStatus::ACTIVE,
            'theme' => StoryTemplateTheme::MODERN_EMERALD,
            'title' => 'Pernikahan Tanpa Audio Custom',
            'sender_name' => 'Raka',
            'recipient_name' => 'Dina',
            'message' => 'Mohon doa restu untuk pernikahan kami.',
            'audio_path' => null,
            'audio_title' => null,
        ]);

        $fallbackRes = $this->get(route('story.public.show', ['slug' => $storyWithoutAudio->slug]));
        $fallbackRes->assertStatus(200);
        $fallbackRes->assertSee('src="' . $expectedAudioUrl . '"', false);
        $fallbackRes->assertDontSee('assets.mixkit.co', false);

        // 3. Published story WITH custom audio keeps its custom audio track
        $storyWithCustomAudio = DigitalStory::create([
            'slug' => 'custom-audio-keep-' . uniqid(),
            'story_type' => StoryType::LOVE_LETTER,
            'template_key' => StoryTemplateKey::ONLINE_LOVE_LETTER,
            'duration_plan' => StoryDurationPlan::ONE_YEAR,
            'status' => StoryStatus::ACTIVE,
            'theme' => StoryTemplateTheme::ROMANTIC_ROSE,
            'title' => 'Surat Dengan Audio Custom',
            'sender_name' => 'Andi',
            'recipient_name' => 'Maya',
            'message' => 'Surat dengan lagu pilihan sendiri.',
            'audio_path' => 'stories/audio/custom-song.mp3',
            'audio_title' => 'Lagu Pilihan Sendiri',
        ]);

        $customRes = $this->get(route('story.public.show', ['slug' => $storyWithCustomAudio->slug]));
        $customRes->assertStatus(200);
        $customRes->assertSee('stories/audio/custom-song.mp3', false);
        $customRes->assertDontSee($expectedAudioUrl, false);

        // 4. StoryTrack library preset migrated cleanly to local default track
        $presetTrack = StoryTrack::where('file_path', DigitalStory::defaultAudioPath())->first();
        $this->assertNotNull($presetTrack);
        $this->assertEquals($expectedAudioUrl, $presetTrack->audio_url);
        $this->assertEquals($expectedTitle, $presetTrack->display_title);
        $this->assertDatabaseMissing('story_tracks', [
            'file_path' => 'https://assets.mixkit.co/music/preview/mixkit-romantic-moment-1144.mp3',
        ]);
        $this->assertDatabaseMissing('story_tracks', [
            'file_path' => 'https://assets.mixkit.co/music/preview/mixkit-wedding-acoustic-guitar-384.mp3',
        ]);
    }

    /**
     * Ensure each Polaroid flip-card back side renders its own photo caption instead of a duplicate static message.
     */
    public function test_love_letter_polaroid_back_renders_individual_photo_captions(): void
    {
        $story = DigitalStory::create([
            'slug' => 'polaroid-caption-back-' . uniqid(),
            'story_type' => StoryType::LOVE_LETTER,
            'template_key' => StoryTemplateKey::ONLINE_LOVE_LETTER,
            'duration_plan' => StoryDurationPlan::ONE_YEAR,
            'status' => StoryStatus::ACTIVE,
            'theme' => StoryTemplateTheme::ROMANTIC_ROSE,
            'title' => 'Surat Dengan Caption Berbeda',
            'sender_name' => 'Raka',
            'recipient_name' => 'Salsa',
            'message' => 'Setiap foto punya kenangan dan catatan sendiri.',
        ]);

        StoryMedia::create([
            'digital_story_id' => $story->id,
            'file_path' => 'stories/media/foto-1.webp',
            'file_name' => 'foto-1.webp',
            'mime_type' => 'image/webp',
            'caption' => '"Pertama kali kita nonton hujan bareng di kafe sudut kota"',
            'sort_order' => 0,
        ]);

        StoryMedia::create([
            'digital_story_id' => $story->id,
            'file_path' => 'stories/media/foto-2.webp',
            'file_name' => 'foto-2.webp',
            'mime_type' => 'image/webp',
            'caption' => 'Senyuman paling manis waktu liburan ke Bandung',
            'sort_order' => 1,
        ]);

        StoryMedia::create([
            'digital_story_id' => $story->id,
            'file_path' => 'stories/media/foto-3.webp',
            'file_name' => 'foto-3.webp',
            'mime_type' => 'image/webp',
            'caption' => null,
            'sort_order' => 2,
        ]);

        $response = $this->get(route('story.public.show', ['slug' => $story->slug]));
        $response->assertStatus(200);

        // Each photo with a caption renders that caption inside the scrollable back-side quote block without double quotes
        $response->assertSee('"Pertama kali kita nonton hujan bareng di kafe sudut kota"', false);
        $response->assertDontSee('""Pertama kali', false);
        $response->assertSee('"Senyuman paling manis waktu liburan ke Bandung"', false);
        $response->assertSee('polaroid-note-scroll', false);
        $response->assertSee('scrollbar-color: #FF4D6D #FFF0F3;', false);

        // Only the third photo without a caption uses the default fallback text
        $response->assertSee('"Momen ini gak akan pernah terlupakan. Terima kasih sudah selalu ada di sampingku! ❤️"', false);
        $this->assertSame(
            1,
            substr_count($response->getContent(), 'Momen ini gak akan pernah terlupakan. Terima kasih sudah selalu ada di sampingku! ❤️')
        );
    }

    /**
     * Ensure new website-aligned letter themes (Maja Botanical & Royal Emerald) and card frame/ornament/style
     * customization persist through create/update and render cleanly in the public letter view.
     */
    public function test_website_letter_themes_and_card_frame_ornament_style_customization(): void
    {
        $admin = User::factory()->create();

        // 1. Both new website themes render live previews cleanly with their official palette & defaults
        $majaPreview = $this->get(route('story.public.preview', ['templateKey' => StoryTemplateKey::MAJA_BOTANICAL->value]));
        $majaPreview->assertStatus(200);
        $majaPreview->assertSee('Maja Atelier Dark Botanical', false);
        $majaPreview->assertSee('data-card-frame="floral_corner"', false);
        $majaPreview->assertSee('data-card-ornament="botanical_leaves"', false);
        $majaPreview->assertSee('data-card-style="botanical_glass"', false);
        $majaPreview->assertSee('scrollbar-color: #9FCB98 #202b20;', false);

        $royalPreview = $this->get(route('story.public.preview', ['templateKey' => StoryTemplateKey::ROYAL_EMERALD_LETTER->value]));
        $royalPreview->assertStatus(200);
        $royalPreview->assertSee('Royal Emerald', false);
        $royalPreview->assertSee('data-card-frame="double_frame"', false);
        $royalPreview->assertSee('data-card-ornament="sparkles_stars"', false);
        $royalPreview->assertSee('scrollbar-color: #D4AF37 #182C22;', false);

        // 2. Admin can create a love letter with custom theme + frame + ornament + style
        $createRes = $this->actingAs($admin)->post(route('admin.digital-stories.store'), [
            'story_type' => StoryType::LOVE_LETTER->value,
            'template_key' => StoryTemplateKey::MAJA_BOTANICAL->value,
            'duration_plan' => StoryDurationPlan::ONE_YEAR->value,
            'theme' => StoryTemplateTheme::MODERN_EMERALD->value,
            'title' => 'Surat Khusus Tema Website Maja',
            'sender_name' => 'Ilham',
            'recipient_name' => 'Ayu',
            'message' => 'Semoga hari-harimu selalu seindah taman botani Maja Flower.',
            'card_frame' => 'scallop_lace',
            'card_ornament' => 'butterflies_bloom',
            'card_style' => 'parchment_classic',
        ]);

        $createRes->assertRedirect();
        $story = DigitalStory::where('title', 'Surat Khusus Tema Website Maja')->firstOrFail();

        $this->assertEquals('scallop_lace', $story->metadata['letter_card']['frame']);
        $this->assertEquals('butterflies_bloom', $story->metadata['letter_card']['ornament']);
        $this->assertEquals('parchment_classic', $story->metadata['letter_card']['style']);

        // 3. Public letter page reflects the saved frame, ornament, and style
        $publicRes = $this->get(route('story.public.show', ['slug' => $story->slug]));
        $publicRes->assertStatus(200);
        $publicRes->assertSee('data-card-frame="scallop_lace"', false);
        $publicRes->assertSee('data-card-ornament="butterflies_bloom"', false);
        $publicRes->assertSee('data-card-style="parchment_classic"', false);
        $publicRes->assertSee('letter-frame-scallop', false);
        $publicRes->assertSee('letter-style-parchment', false);

        // 4. Admin can update customization cleanly
        $updateRes = $this->actingAs($admin)->put(route('admin.digital-stories.update', $story), [
            'story_type' => StoryType::LOVE_LETTER->value,
            'template_key' => StoryTemplateKey::ROYAL_EMERALD_LETTER->value,
            'duration_plan' => StoryDurationPlan::ONE_YEAR->value,
            'theme' => StoryTemplateTheme::CLASSIC_GOLD->value,
            'title' => 'Surat Khusus Tema Website Maja',
            'sender_name' => 'Ilham',
            'recipient_name' => 'Ayu',
            'message' => 'Semoga hari-harimu selalu seindah taman botani Maja Flower.',
            'card_frame' => 'double_frame',
            'card_ornament' => 'minimal_none',
            'card_style' => 'editorial_modern',
        ]);

        $updateRes->assertRedirect();
        $story->refresh();
        $this->assertEquals('double_frame', $story->metadata['letter_card']['frame']);
        $this->assertEquals('minimal_none', $story->metadata['letter_card']['ornament']);
        $this->assertEquals('editorial_modern', $story->metadata['letter_card']['style']);

        // 5. Admin create/edit forms expose the customizer component
        $this->actingAs($admin)->get(route('admin.digital-stories.create'))
            ->assertStatus(200)
            ->assertSee('Pilih Bingkai, Ornamen &amp; Gaya Kartu', false);
        $this->actingAs($admin)->get(route('admin.digital-stories.edit', $story))
            ->assertStatus(200)
            ->assertSee('Pilih Bingkai, Ornamen &amp; Gaya Kartu', false);

        // 6. Print QR Card Studio exposes all website-theme designs & auto-matches story template
        $storyForPrint = DigitalStory::create([
            'slug' => 'maja-print-match-' . uniqid(),
            'story_type' => StoryType::LOVE_LETTER,
            'template_key' => StoryTemplateKey::MAJA_BOTANICAL,
            'duration_plan' => StoryDurationPlan::ONE_YEAR,
            'status' => StoryStatus::ACTIVE,
            'theme' => StoryTemplateTheme::MODERN_EMERALD,
            'title' => 'Kartu Cetak Tema Maja',
            'sender_name' => 'Ilham',
            'recipient_name' => 'Ayu',
            'message' => 'Pesan spesial untuk kartu cetak tema Maja Botanical.',
        ]);

        $resolvedPrint = \App\Domains\DigitalStory\Support\PrintCardConfig::resolveStyleForStory($storyForPrint);
        $this->assertEquals('maja_signature', $resolvedPrint['design']);
        $this->assertEquals('maja_night', $resolvedPrint['preset']);
        $this->assertEquals('#111711', $resolvedPrint['colors']['bg']);

        $printRes = $this->actingAs($admin)->get(route('admin.digital-stories.print', $storyForPrint));
        $printRes->assertStatus(200);
        $printRes->assertSee('Maja Dark Botanical', false);
        $printRes->assertSee('Midnight Rose', false);
        $printRes->assertSee('Royal Emerald Gold', false);
        $printRes->assertSee('Vintage Envelope', false);
        $printRes->assertSee('Retro Polaroid', false);

        // 7. Admin can persist one of the new website-theme print card designs
        $this->actingAs($admin)->patchJson(route('admin.digital-stories.print-style', $storyForPrint), [
            'design' => 'royal_emerald',
            'preset' => 'royal_emerald',
            'colors' => [
                'bg' => '#091510',
                'surface' => '#13221B',
                'accentInk' => '#D4AF37',
                'flower1' => '#E5C158',
                'flower2' => '#F5E6BE',
                'leaf' => '#1F4E3D',
            ],
        ])->assertStatus(200)->assertJsonPath('style.design', 'royal_emerald');
    }
}
