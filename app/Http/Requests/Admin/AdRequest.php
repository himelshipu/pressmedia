<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Enums\AdPosition;
use App\Enums\AdType;
use App\Models\Ad;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_active' => $this->boolean('is_active')]);
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'position' => ['required', Rule::enum(AdPosition::class)],
            'type' => ['required', Rule::enum(AdType::class)],
            'code' => ['nullable', 'required_if:type,adsense', 'string', 'max:5000', function (string $attribute, mixed $value, Closure $fail): void {
                if ($this->input('type') === AdType::AdSense->value && Ad::adSenseUnit((string) $value) === null) {
                    $fail(__('ads.bad_code'));
                }
            }],
            'image_id' => ['nullable', 'required_if:type,image', 'integer', 'exists:media,id'],
            'link' => ['nullable', 'url:http,https', 'max:500'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', ...($this->filled('starts_at') ? ['after:starts_at'] : [])],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * What belongs to the other kind of advert is not kept.
     *
     * @return array<string, mixed>
     */
    public function attributesForSaving(): array
    {
        $data = $this->validated();

        return $data['type'] === AdType::AdSense->value
            ? [...$data, 'image_id' => null, 'link' => null]
            : [...$data, 'code' => null];
    }
}
