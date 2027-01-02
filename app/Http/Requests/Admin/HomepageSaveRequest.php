<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * The whole homepage as the manager screen holds it: order, switches and pins.
 */
class HomepageSaveRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'sections' => ['required', 'array', 'max:100'],
            'sections.*' => ['integer', 'distinct', 'exists:home_sections,id'],
            'active' => ['array'],
            'active.*' => ['integer'],
            'pins' => ['array'],
            'pins.*' => ['array'],
            'pins.*.*.position' => ['required', 'integer', 'between:1,12'],
            'pins.*.*.news_id' => ['required', 'integer', 'exists:news,id'],
            'pins.*.*.expires_at' => ['nullable', 'date'],
        ];
    }
}
