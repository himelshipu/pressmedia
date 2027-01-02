<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Enums\GalleryType;
use App\Models\Gallery;
use App\Support\YouTube;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * The type is chosen when a gallery is made and does not change afterwards.
 */
class GalleryRequest extends FormRequest
{
    private const MAX_ITEMS = 60;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_published' => $this->boolean('is_published')]);
    }

    public function galleryType(): ?GalleryType
    {
        $gallery = $this->route('gallery');

        return $gallery instanceof Gallery ? $gallery->type : GalleryType::tryFrom($this->string('type')->value());
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        $gallery = $this->route('gallery');
        $video = $this->galleryType() === GalleryType::Video;

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:150', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('galleries', 'slug')->ignore($gallery instanceof Gallery ? $gallery->id : null)],
            'cover_id' => ['nullable', 'integer', 'exists:media,id'],
            'is_published' => ['boolean'],
            'videos' => $video ? ['required', 'string', 'max:10000', function (string $attribute, mixed $value, Closure $fail) {
                $lines = $this->videoLines();

                if ($lines === [] || count($lines) > self::MAX_ITEMS || in_array(null, array_column($lines, 'youtube'), true)) {
                    $fail('galleries.bad_links')->translate(['max' => self::MAX_ITEMS]);
                }
            }] : ['exclude'],
            'photos' => $video ? ['exclude'] : ['required', 'array', 'list', 'max:'.self::MAX_ITEMS],
            'photos.*.media' => $video ? ['exclude'] : ['required', 'integer', 'exists:media,id'],
            'photos.*.caption' => $video ? ['exclude'] : ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * One video per line: the link, then optionally "| caption".
     *
     * @return list<array{youtube: string|null, caption: string}>
     */
    private function videoLines(): array
    {
        $lines = [];

        foreach (preg_split('/\R/u', $this->string('videos')->value()) ?: [] as $line) {
            if (trim($line) === '') {
                continue;
            }

            [$link, $caption] = array_pad(explode('|', $line, 2), 2, '');
            $lines[] = ['youtube' => YouTube::id($link), 'caption' => Str::limit(trim($caption), 255, '')];
        }

        return $lines;
    }

    /**
     * @return array<string, mixed>
     */
    public function attributesForSaving(): array
    {
        $data = $this->validated();
        $gallery = $this->route('gallery');
        $type = $this->galleryType();

        $items = $type === GalleryType::Video ? $this->videoLines() : array_map(
            fn (array $photo): array => ['media' => (int) $photo['media'], 'caption' => trim((string) ($photo['caption'] ?? ''))],
            (array) $data['photos'],
        );

        return [
            'title' => $data['title'],
            'slug' => $data['slug'] ?? ($gallery instanceof Gallery ? $gallery->slug : Str::lower(Str::random(10))),
            'type' => $type,
            // An album without a chosen cover shows its first photo.
            'cover_id' => $data['cover_id'] ?? ($type === GalleryType::Photo ? $items[0]['media'] ?? null : null),
            'items' => $items,
            // Keeps its place in the list when it is edited later.
            'published_at' => $data['is_published']
                ? ($gallery instanceof Gallery ? $gallery->published_at ?? now() : now())
                : null,
        ];
    }
}
