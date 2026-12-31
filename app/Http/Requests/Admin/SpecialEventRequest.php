<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Models\SpecialEvent;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class SpecialEventRequest extends FormRequest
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
        /** @var SpecialEvent|null $event */
        $event = $this->route('event');

        return [
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:150', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('events', 'slug')->ignore($event?->id)],
            'description' => ['nullable', 'string', 'max:1000'],
            'banner_id' => ['nullable', 'integer', 'exists:media,id'],
            'color' => ['nullable', 'hex_color'],
            'starts_at' => ['required', 'date_format:Y-m-d'],
            'ends_at' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:starts_at'],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * The form asks for dates; an event lasts until the end of its last day.
     *
     * @return array<string, mixed>
     */
    public function attributesForSaving(): array
    {
        $data = $this->validated();
        $data['starts_at'] = Carbon::parse($data['starts_at'])->startOfDay();
        $data['ends_at'] = empty($data['ends_at']) ? null : Carbon::parse($data['ends_at'])->endOfDay();

        return $data;
    }
}
