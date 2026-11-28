<?php

declare(strict_types=1);

namespace App\Domains\DigitalStory\Requests;

use App\Domains\DigitalStory\Enums\OccasionDateMode;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StoreStoryOccasionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Normalize checkbox boolean values before validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'show_romantic_extras' => $this->boolean('show_romantic_extras'),
            'is_default' => $this->boolean('is_default'),
        ]);
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80'],
            'icon' => ['nullable', 'string', 'max:20'],
            'date_label' => ['nullable', 'string', 'max:120'],
            'date_mode' => ['required', new Enum(OccasionDateMode::class)],
            'date_badge_prefix' => ['nullable', 'string', 'max:100'],
            'title_placeholder' => ['nullable', 'string', 'max:150'],
            'envelope_subtitle' => ['nullable', 'string', 'max:150'],
            'greeting_badge' => ['nullable', 'string', 'max:120'],
            'greeting_subtitle' => ['nullable', 'string', 'max:150'],
            'footer_tagline' => ['nullable', 'string', 'max:120'],
            'show_romantic_extras' => ['boolean'],
            'is_default' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'Nama Kategori Momen',
            'icon' => 'Ikon Emoji',
            'date_label' => 'Label Input Tanggal',
            'date_mode' => 'Mode Tampilan Tanggal',
            'date_badge_prefix' => 'Awalan Badge Tanggal',
        ];
    }
}
