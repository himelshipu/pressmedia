<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Enums\SectionType;
use App\Models\HomeSection;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * The type is chosen when a section is added and does not change afterwards.
 */
class HomeSectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_active' => $this->boolean('is_active')]);
    }

    public function sectionType(): ?SectionType
    {
        $section = $this->route('section');

        return $section instanceof HomeSection ? $section->type : SectionType::tryFrom($this->string('type')->value());
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        $type = $this->sectionType();
        $styles = $type?->styles() ?? [];
        $creating = ! $this->route('section') instanceof HomeSection;
        $available = array_filter(SectionType::cases(), fn (SectionType $case) => $case->isAvailable());

        return [
            ...($creating ? ['type' => ['required', Rule::in(array_column($available, 'value'))]] : []),
            'title' => ['nullable', 'string', 'max:100'],
            'items' => ['required', 'integer', 'between:'.HomeSection::MIN_ITEMS.','.HomeSection::MAX_ITEMS],
            'style' => ['nullable', Rule::in($styles)],
            'category_id' => [$type === SectionType::Category ? 'required' : 'exclude', 'integer', 'exists:categories,id'],
            'event_id' => [$type === SectionType::Event ? 'required' : 'exclude', 'integer', 'exists:events,id'],
            'is_active' => ['boolean'],
        ];
    }
}
