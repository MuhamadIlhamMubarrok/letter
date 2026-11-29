<?php

declare(strict_types=1);

namespace App\Domains\DigitalStory\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PrintBatchStoriesRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Normalize comma-separated `ids` query string into a clean integer array.
     */
    protected function prepareForValidation(): void
    {
        $rawIds = $this->input('ids');

        if (is_string($rawIds)) {
            $parsed = array_values(array_unique(array_filter(
                array_map('intval', explode(',', $rawIds)),
                static fn (int $id): bool => $id > 0
            )));
            $this->merge(['ids' => $parsed]);
        } elseif (is_array($rawIds)) {
            $parsed = array_values(array_unique(array_filter(
                array_map('intval', $rawIds),
                static fn (int $id): bool => $id > 0
            )));
            $this->merge(['ids' => $parsed]);
        }
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'ids' => ['required', 'array', 'min:1', 'max:40'],
            'ids.*' => ['integer', 'exists:digital_stories,id'],
            'size' => ['nullable', 'string', 'in:a6,business-card'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'ids.required' => 'Pilih minimal 1 pesanan untuk dicetak.',
            'ids.min' => 'Pilih minimal 1 pesanan untuk dicetak.',
            'ids.max' => 'Maksimal 40 pesanan berbeda dalam satu sesi cetak batch.',
        ];
    }
}
