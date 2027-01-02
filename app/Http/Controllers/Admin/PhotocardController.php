<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Photocard;
use App\Support\Images;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Intervention\Image\Format;

class PhotocardController extends Controller
{
    public function index(): View
    {
        return view('admin.photocards.index', [
            'cards' => Photocard::query()->with('news:id,title')->latest('id')->simplePaginate(24),
            'stories' => News::query()->published()->latest('published_at')->limit(10)->get(['id', 'title', 'published_at']),
        ]);
    }

    public function create(News $news): View
    {
        $news->load(['thumbnail', 'category:id,name']);

        return view('admin.photocards.create', ['news' => $news]);
    }

    /**
     * The picture is drawn in the browser, which shapes Bangla correctly.
     */
    public function store(Request $request, News $news, Images $images): JsonResponse
    {
        $data = $request->validate([
            'file' => ['required', 'file', 'image', 'mimes:png', 'max:'.(int) config('pressmedia.uploads.max_kilobytes'), 'dimensions:width=1080,height=1080'],
            'template' => ['required', Rule::in(Photocard::TEMPLATES)],
        ]);

        // Written again from the pixels, so nothing else in the file is kept.
        $path = 'photocards/'.Str::uuid().'.png';
        Storage::disk('public')->put($path, $images->read($request->file('file')->getPathname())->encodeUsingFormat(Format::PNG)->toString());

        $card = new Photocard(['news_id' => $news->id, 'image' => $path, 'template' => $data['template']]);
        $card->setAttribute('created_by', $request->user()?->getAuthIdentifier());
        $card->save();

        return response()->json(['url' => $card->url()], 201);
    }

    public function destroy(Photocard $photocard): RedirectResponse
    {
        Storage::disk('public')->delete($photocard->image);
        $photocard->delete();

        return redirect()->route('admin.photocards.index')->with('status', __('photocards.deleted'));
    }
}
