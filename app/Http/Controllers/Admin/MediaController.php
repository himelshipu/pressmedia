<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Models\User;
use App\Support\Images;
use App\Support\Like;
use App\Support\MediaLibrary;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * JSON endpoints behind the media picker.
 */
class MediaController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $search = $request->string('search')->trim()->value();
        $page = Media::query()
            ->select(['id', 'path', 'sizes', 'alt'])
            ->when($search !== '', fn ($query) => $query->where('alt', 'like', Like::contains($search)))
            ->orderByDesc('id')
            ->simplePaginate(24);

        return response()->json([
            'items' => collect($page->items())->map(fn (Media $media) => $media->toPicker()),
            'more' => $page->hasMorePages(),
        ]);
    }

    public function store(Request $request, MediaLibrary $library): JsonResponse
    {
        $request->validate([
            'file' => ['required', ...Images::rules()],
            'alt' => ['nullable', 'string', 'max:255'],
        ]);

        /** @var User $user */
        $user = $request->user();
        $file = $request->file('file');
        abort_unless($file instanceof \Illuminate\Http\UploadedFile, 422);

        $media = $library->add($file, $user, $request->string('alt')->trim()->value() ?: null);

        return response()->json($media->toPicker(), 201);
    }

    public function update(Request $request, Media $media): JsonResponse
    {
        $data = $request->validate(['alt' => ['nullable', 'string', 'max:255']]);
        $media->update(['alt' => $data['alt'] ?? null]);

        return response()->json($media->toPicker());
    }
}
