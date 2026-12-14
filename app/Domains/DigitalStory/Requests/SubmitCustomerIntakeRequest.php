<?php

declare(strict_types=1);

namespace App\Domains\DigitalStory\Requests;

use App\Domains\DigitalStory\Enums\StoryTemplateKey;
use App\Domains\DigitalStory\Enums\StoryType;
use App\Domains\DigitalStory\Models\DigitalStory;
use App\Domains\DigitalStory\Support\LetterCardConfig;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class SubmitCustomerIntakeRequest extends FormRequest
{
    /**
     * Public self-service endpoint authorized via high-entropy intake_token in route.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prepare wedding default text fallbacks based on the locked story record's type.
     */
    protected function prepareForValidation(): void
    {
        $token = (string) $this->route('token');
        $story = DigitalStory::where('intake_token', $token)->first();

        if ($story && $story->story_type === StoryType::WEDDING_INVITATION) {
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'template_key' => ['required', new Enum(StoryTemplateKey::class)],
            'occasion_id' => ['nullable', 'integer', 'exists:story_occasions,id'],
            'card_frame' => ['nullable', 'string', Rule::in(LetterCardConfig::frameKeys())],
            'card_ornament' => ['nullable', 'string', Rule::in(LetterCardConfig::ornamentKeys())],
            'card_style' => ['nullable', 'string', Rule::in(LetterCardConfig::styleKeys())],
            'title' => ['required', 'string', 'max:150'],
            'sender_name' => ['required', 'string', 'max:100'],
            'recipient_name' => ['required', 'string', 'max:100'],
            'message' => ['required', 'string', 'min:5'],
            'event_date' => ['nullable', 'date'],

            // Audio (reusable track selection or customer upload)
            'selected_track_id' => ['nullable', 'integer', 'exists:story_tracks,id'],
            'audio_file' => ['nullable', 'file', 'mimes:mp3,wav,ogg,m4a', 'max:15360'],
            'audio_title' => ['nullable', 'string', 'max:150'],
            'audio_start_sec' => ['nullable', 'numeric', 'min:0'],
            'audio_end_sec' => ['nullable', 'numeric', 'min:0'],

            // Photos (max 12)
            'photos' => ['nullable', 'array', 'max:12'],
            'photos.*' => ['file', 'image', 'mimes:jpeg,png,webp,jpg', 'max:5120'],
            'photo_captions' => ['nullable', 'array'],
            'photo_captions.*' => ['nullable', 'string', 'max:255'],
            'delete_photos' => ['nullable', 'array'],
            'delete_photos.*' => ['integer'],

            // Wedding details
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

            'ceremony_date' => ['nullable', 'date'],
            'wedding_ceremony_time' => ['nullable', 'string', 'max:100'],
            'ceremony_venue_name' => ['nullable', 'string', 'max:150'],
            'ceremony_venue_address' => ['nullable', 'string', 'max:255'],
            'ceremony_maps_url' => ['nullable', 'url', 'max:500'],

            'reception_date' => ['nullable', 'date'],
            'wedding_reception_time' => ['nullable', 'string', 'max:100'],
            'wedding_venue_name' => ['nullable', 'string', 'max:150'],
            'wedding_venue_address' => ['nullable', 'string', 'max:255'],
            'wedding_maps_url' => ['nullable', 'url', 'max:500'],

            'bank_1_name' => ['nullable', 'string', 'max:50'],
            'bank_1_number' => ['nullable', 'string', 'max:50'],
            'bank_1_holder' => ['nullable', 'string', 'max:100'],
            'bank_2_name' => ['nullable', 'string', 'max:50'],
            'bank_2_number' => ['nullable', 'string', 'max:50'],
            'bank_2_holder' => ['nullable', 'string', 'max:100'],
            'gift_delivery_address' => ['nullable', 'string', 'max:300'],

            'holy_verse_text' => ['nullable', 'string', 'max:1000'],
            'holy_verse_source' => ['nullable', 'string', 'max:100'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'template_key' => 'Pilihan Template Desain',
            'occasion_id' => 'Kategori Momen',
            'title' => 'Judul Surat / Undangan',
            'sender_name' => 'Nama Pengirim / Mempelai',
            'recipient_name' => 'Nama Penerima / Pasangan',
            'message' => 'Isi Pesan / Sambutan',
            'event_date' => 'Tanggal Momen / Hari H',
            'photos' => 'Foto Kenangan',
            'audio_file' => 'File Musik',
        ];
    }
}
