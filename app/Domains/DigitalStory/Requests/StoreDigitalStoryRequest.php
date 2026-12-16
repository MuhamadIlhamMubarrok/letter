<?php

declare(strict_types=1);

namespace App\Domains\DigitalStory\Requests;

use App\Domains\DigitalStory\Enums\StoryDurationPlan;
use App\Domains\DigitalStory\Enums\StoryFulfillmentStatus;
use App\Domains\DigitalStory\Enums\StoryTemplateKey;
use App\Domains\DigitalStory\Enums\StoryTemplateTheme;
use App\Domains\DigitalStory\Enums\StoryType;
use App\Domains\DigitalStory\Support\LetterCardConfig;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class StoreDigitalStoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Prepare data before validation to streamline wedding invitations vs love letters.
     */
    protected function prepareForValidation(): void
    {
        if (! $this->filled('theme')) {
            $this->merge(['theme' => 'romantic_rose']);
        }

        if ($this->input('story_type') === 'wedding_invitation') {
            $groom = $this->input('groom_nickname') ?: ($this->input('groom_full_name') ?: 'Mempelai Pria');
            $bride = $this->input('bride_nickname') ?: ($this->input('bride_full_name') ?: 'Mempelai Wanita');

            if (! $this->filled('sender_name')) {
                $this->merge(['sender_name' => $groom]);
            }
            if (! $this->filled('recipient_name')) {
                $this->merge(['recipient_name' => $bride]);
            }
            if (! $this->filled('title')) {
                $this->merge(['title' => "The Wedding of {$groom} & {$bride}"]);
            }
            if (! $this->filled('message')) {
                $this->merge(['message' => 'Dengan penuh rasa syukur kepada Tuhan Yang Maha Esa, kami bermaksud mengundang Bapak/Ibu/Saudara/i untuk hadir dan memberikan doa restu pada hari bahagia pernikahan kami.']);
            }
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'order_code' => ['nullable', 'string', 'max:60'],
            'tracking_code' => ['nullable', 'string', 'max:50', 'unique:digital_stories,tracking_code'],
            'customer_phone' => ['nullable', 'string', 'max:30'],
            'template_key' => ['nullable', new Enum(StoryTemplateKey::class)],
            'fulfillment_status' => ['nullable', new Enum(StoryFulfillmentStatus::class)],
            'notes' => ['nullable', 'string', 'max:2000'],
            'story_type' => ['required', new Enum(StoryType::class)],
            'occasion_id' => ['nullable', 'integer', 'exists:story_occasions,id'],
            'duration_plan' => ['required', new Enum(StoryDurationPlan::class)],
            'theme' => ['required', new Enum(StoryTemplateTheme::class)],
            'card_frame' => ['nullable', 'string', Rule::in(LetterCardConfig::frameKeys())],
            'card_ornament' => ['nullable', 'string', Rule::in(LetterCardConfig::ornamentKeys())],
            'card_style' => ['nullable', 'string', Rule::in(LetterCardConfig::styleKeys())],
            'title' => ['required', 'string', 'max:150'],
            'sender_name' => ['required', 'string', 'max:100'],
            'recipient_name' => ['required', 'string', 'max:100'],
            'message' => ['required', 'string', 'min:5'],
            'event_date' => ['nullable', 'date'],
            'audio_file' => ['nullable', 'file', 'mimes:mp3,wav,ogg,m4a', 'max:15360'],
            'audio_url' => ['nullable', 'url', 'max:500'],
            'audio_title' => ['nullable', 'string', 'max:150'],
            'selected_track_id' => ['nullable', 'integer', 'exists:story_tracks,id'],
            'save_to_track_library' => ['nullable', 'boolean'],
            'track_category' => ['nullable', 'string', 'in:romantis,wisuda,kelahiran,wedding,umum'],
            'audio_start_sec' => ['nullable', 'numeric', 'min:0'],
            'audio_end_sec' => ['nullable', 'numeric', 'min:0'],
            'photos' => ['nullable', 'array', 'max:12'],
            'photos.*' => ['file', 'image', 'mimes:jpeg,png,webp,jpg', 'max:5120'],
            'photo_captions' => ['nullable', 'array'],
            'photo_captions.*' => ['nullable', 'string', 'max:255'],

            // Wedding Mempelai Pria & Wanita
            'groom_full_name' => ['nullable', 'string', 'max:150'],
            'groom_nickname' => ['nullable', 'string', 'max:60'],
            'groom_parents' => ['nullable', 'string', 'max:255'],
            'groom_instagram' => ['nullable', 'string', 'max:100'],
            'groom_bio' => ['nullable', 'string', 'max:500'],
            'groom_photo' => ['nullable', 'file', 'image', 'mimes:jpeg,png,webp,jpg', 'max:5120'],

            'bride_full_name' => ['nullable', 'string', 'max:150'],
            'bride_nickname' => ['nullable', 'string', 'max:60'],
            'bride_parents' => ['nullable', 'string', 'max:255'],
            'bride_instagram' => ['nullable', 'string', 'max:100'],
            'bride_bio' => ['nullable', 'string', 'max:500'],
            'bride_photo' => ['nullable', 'file', 'image', 'mimes:jpeg,png,webp,jpg', 'max:5120'],

            // Wedding Akad Nikah
            'ceremony_date' => ['nullable', 'date'],
            'wedding_ceremony_time' => ['nullable', 'string', 'max:100'],
            'ceremony_venue_name' => ['nullable', 'string', 'max:150'],
            'ceremony_venue_address' => ['nullable', 'string', 'max:255'],
            'ceremony_maps_url' => ['nullable', 'url', 'max:500'],

            // Wedding Resepsi
            'reception_date' => ['nullable', 'date'],
            'wedding_reception_time' => ['nullable', 'string', 'max:100'],
            'wedding_venue_name' => ['nullable', 'string', 'max:150'],
            'wedding_venue_address' => ['nullable', 'string', 'max:255'],
            'wedding_maps_url' => ['nullable', 'url', 'max:500'],

            // Digital Gift / Amplop & Rekening
            'bank_1_name' => ['nullable', 'string', 'max:50'],
            'bank_1_number' => ['nullable', 'string', 'max:50'],
            'bank_1_holder' => ['nullable', 'string', 'max:100'],
            'bank_2_name' => ['nullable', 'string', 'max:50'],
            'bank_2_number' => ['nullable', 'string', 'max:50'],
            'bank_2_holder' => ['nullable', 'string', 'max:100'],
            'gift_delivery_address' => ['nullable', 'string', 'max:300'],

            // Holy Verse / Quotes
            'holy_verse_text' => ['nullable', 'string', 'max:1000'],
            'holy_verse_source' => ['nullable', 'string', 'max:100'],
        ];
    }

    /**
     * Custom attribute names for clear Indonesian validation errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'story_type' => 'Tipe Cerita / Undangan',
            'occasion_id' => 'Kategori Momen Surat',
            'duration_plan' => 'Paket Durasi Hosting',
            'theme' => 'Tema Desain',
            'title' => 'Judul Surat / Acara',
            'sender_name' => 'Nama Pengirim / Mempelai',
            'recipient_name' => 'Nama Penerima / Pasangan',
            'message' => 'Pesan Emosional / Surat Kenangan',
            'event_date' => 'Tanggal Momen / Acara',
            'audio_file' => 'File Musik Kenangan',
            'audio_url' => 'URL Musik Kenangan',
            'audio_title' => 'Judul Lagu Kenangan',
            'photos' => 'Foto Polaroid',
            'wedding_venue_name' => 'Nama Tempat Resepsi',
            'wedding_venue_address' => 'Alamat Lengkap Lokasi',
            'wedding_maps_url' => 'Tautan Google Maps',
        ];
    }

    /**
     * Custom Indonesian messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'min' => ':attribute minimal harus :min karakter.',
            'max' => ':attribute tidak boleh lebih dari :max.',
            'url' => ':attribute harus berupa tautan URL yang valid (diawali https://).',
            'date' => 'Format :attribute tidak valid.',
            'exists' => ':attribute yang dipilih tidak ditemukan.',
            'mimes' => 'Format file :attribute harus berupa :values.',
            'photos.max' => 'Jumlah foto maksimal adalah 12 foto.',
            'photos.*.image' => 'Setiap foto wajib berupa gambar yang valid (JPG, PNG, WEBP).',
            'photos.*.mimes' => 'Format setiap foto wajib JPG, PNG, atau WEBP.',
            'photos.*.max' => 'Ukuran setiap foto maksimal 5MB.',
            'audio_file.mimes' => 'Format file audio wajib MP3, WAV, OGG, atau M4A.',
            'audio_file.max' => 'Ukuran file audio maksimal 15MB.',
        ];
    }
}
