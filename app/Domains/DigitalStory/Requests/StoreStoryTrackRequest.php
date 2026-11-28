<?php

declare(strict_types=1);

namespace App\Domains\DigitalStory\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStoryTrackRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'artist' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'in:romantis,wisuda,kelahiran,wedding,umum'],
            'audio_file' => ['nullable', 'required_without:audio_url', 'file', 'mimes:mp3,wav,ogg,m4a', 'max:15360'],
            'audio_url' => ['nullable', 'required_without:audio_file', 'url', 'max:500'],
            'default_start_sec' => ['nullable', 'numeric', 'min:0'],
            'default_end_sec' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'Judul Lagu',
            'artist' => 'Nama Penyanyi / Artis',
            'category' => 'Kategori Suasana',
            'audio_file' => 'File Audio',
            'audio_url' => 'URL Audio',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'audio_file.required_without' => 'Harap unggah file audio atau masukkan URL audio.',
            'audio_url.required_without' => 'Harap unggah file audio atau masukkan URL audio.',
            'audio_file.max' => 'Ukuran file audio maksimal 15MB.',
        ];
    }
}
