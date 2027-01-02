<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\GalleryType;
use App\Events\HomepageChanged;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GalleryRequest;
use App\Models\Gallery;
use App\Models\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(Request $request): View
    {
        $types = array_values(array_filter(GalleryType::cases(), fn (GalleryType $type) => $type->enabled()));
        abort_if($types === [], 404);

        $type = GalleryType::tryFrom($request->string('type')->value());
        $type = in_array($type, $types, true) ? $type : $types[0];

        return view('admin.galleries.index', [
            'types' => $types,
            'type' => $type,
            'galleries' => Gallery::query()
                ->select(['id', 'title', 'slug', 'type', 'cover_id', 'items', 'published_at', 'updated_at'])
                ->where('type', $type->value)
                ->with('cover')
                ->orderByDesc('id')
                ->simplePaginate(20)
                ->withQueryString(),
        ]);
    }

    public function create(Request $request): View
    {
        $type = GalleryType::tryFrom($request->string('type')->value());
        abort_unless($type?->enabled() ?? false, 404);

        return $this->form(new Gallery(['type' => $type, 'items' => []]));
    }

    public function store(GalleryRequest $request): RedirectResponse
    {
        abort_unless($request->galleryType()?->enabled() ?? false, 404);

        return $this->saved(Gallery::query()->create($request->attributesForSaving()));
    }

    public function edit(Gallery $gallery): View
    {
        abort_unless($gallery->type->enabled(), 404);

        return $this->form($gallery);
    }

    public function update(GalleryRequest $request, Gallery $gallery): RedirectResponse
    {
        abort_unless($gallery->type->enabled(), 404);
        $gallery->update($request->attributesForSaving());

        return $this->saved($gallery);
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        abort_unless($gallery->type->enabled(), 404);
        $gallery->delete();
        HomepageChanged::dispatch();

        return redirect()->route('admin.galleries.index', ['type' => $gallery->type->value])->with('status', __('galleries.deleted'));
    }

    private function saved(Gallery $gallery): RedirectResponse
    {
        HomepageChanged::dispatch();

        return redirect()->route('admin.galleries.index', ['type' => $gallery->type->value])->with('status', __('galleries.saved'));
    }

    private function form(Gallery $gallery): View
    {
        /** @var list<array{media?: int|string, caption?: string|null}> $photos */
        $photos = array_values((array) session()->getOldInput('photos', $gallery->type === GalleryType::Photo ? $gallery->items : []));
        $media = Media::query()->whereKey(array_column($photos, 'media'))->get()->keyBy('id');
        $coverId = session()->getOldInput('cover_id', $gallery->cover_id);

        return view('admin.galleries.form', [
            'gallery' => $gallery,
            'cover' => $coverId ? Media::query()->find((int) $coverId) : null,
            'photos' => array_values(array_filter(array_map(fn (array $photo): ?array => isset($photo['media'], $media[(int) $photo['media']])
                ? ['media' => (int) $photo['media'], 'thumb' => $media[(int) $photo['media']]->url(400), 'caption' => (string) ($photo['caption'] ?? '')]
                : null, $photos))),
            'videos' => $gallery->type === GalleryType::Video ? implode("\n", array_map(
                fn (array $item): string => 'https://youtu.be/'.($item['youtube'] ?? '').($item['caption'] !== '' ? ' | '.$item['caption'] : ''),
                $gallery->items,
            )) : '',
        ]);
    }
}
