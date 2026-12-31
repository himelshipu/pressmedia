<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Models\Page;
use App\Support\BodySanitizer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PageRequest extends FormRequest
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
        /** @var Page|null $page */
        $page = $this->route('page');

        return [
            'title' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:150', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('pages', 'slug')->ignore($page?->id)],
            'body' => ['nullable', 'string', 'max:'.BodySanitizer::MAX_LENGTH],
        ];
    }

    /**
     * The text is sanitised, and an empty editor counts as no text.
     *
     * @return array<string, mixed>
     */
    public function attributesForSaving(BodySanitizer $sanitizer): array
    {
        $data = $this->validated();
        $body = $sanitizer->clean((string) ($data['body'] ?? ''));
        $empty = BodySanitizer::plainText($body) === '' && ! str_contains($body, '<img');
        $data['body'] = $empty ? null : $body;

        return $data;
    }
}
