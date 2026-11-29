<?php

declare(strict_types=1);

namespace App\Domains\DigitalStory\Requests;

use App\Domains\DigitalStory\Support\PrintCardConfig;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SavePrintCardStyleRequest extends FormRequest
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
        $hexRule = ['required', 'string', 'regex:/^#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/'];

        return [
            'design' => ['required', 'string', Rule::in(PrintCardConfig::designKeys())],
            'preset' => ['required', 'string', 'max:40'],
            'colors' => ['required', 'array'],
            'colors.bg' => $hexRule,
            'colors.surface' => $hexRule,
            'colors.accentInk' => $hexRule,
            'colors.flower1' => $hexRule,
            'colors.flower2' => $hexRule,
            'colors.leaf' => $hexRule,
        ];
    }
}
