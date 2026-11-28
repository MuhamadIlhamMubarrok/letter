<?php

declare(strict_types=1);

namespace App\Domains\DigitalStory\Requests;

use App\Domains\DigitalStory\Enums\StoryDurationPlan;
use App\Domains\DigitalStory\Enums\StoryType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class CreateIntakeLinkRequest extends FormRequest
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
            'story_type' => ['required', new Enum(StoryType::class)],
            'duration_plan' => ['required', new Enum(StoryDurationPlan::class)],
            'order_code' => ['nullable', 'string', 'max:60'],
            'customer_phone' => ['nullable', 'string', 'max:30'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'story_type' => 'Kategori Produk',
            'duration_plan' => 'Paket Masa Aktif',
            'order_code' => 'Nomor Pesanan',
            'customer_phone' => 'Nomor WhatsApp Pemesan',
        ];
    }
}
