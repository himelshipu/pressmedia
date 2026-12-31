<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Models\Category;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    /**
     * A category lives at /{slug}, so it may not take the address of a page.
     */
    public const RESERVED = [
        'admin', 'install', 'tag', 'event', 'reporter', 'reporters', 'search', 'archive', 'videos',
        'photos', 'page', 'dev', 'up', 'v', 'storage', 'build', 'register', 'login',
    ];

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
        /** @var Category|null $category */
        $category = $this->route('category');

        return [
            'name' => ['required', 'string', 'max:100'],
            'slug' => [
                'required', 'string', 'max:100', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::notIn(self::RESERVED),
                Rule::unique('categories', 'slug')->ignore($category?->id),
            ],
            'parent_id' => [
                'nullable', 'integer',
                // Two levels only: the parent must itself be top level.
                Rule::exists('categories', 'id')->whereNull('parent_id'),
                function (string $attribute, mixed $value, Closure $fail) use ($category): void {
                    if ($category === null || $value === null) {
                        return;
                    }

                    if ((int) $value === $category->id || $category->children()->exists()) {
                        $fail(__('categories.cannot_nest'));
                    }
                },
            ],
            'description' => ['nullable', 'string', 'max:255'],
            'color' => ['nullable', 'hex_color'],
            'is_active' => ['boolean'],
        ];
    }
}
