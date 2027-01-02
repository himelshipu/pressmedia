<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReporterRequest;
use App\Models\News;
use App\Models\Reporter;
use App\Support\Images;
use App\Support\Like;
use App\Support\Slug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ReporterController extends Controller
{
    public function __construct(private readonly Images $images)
    {
    }

    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->value();

        return view('admin.reporters.index', [
            'search' => $search,
            'reporters' => Reporter::query()
                ->select(['id', 'name', 'designation', 'photo', 'is_active'])
                ->withCount('news')
                ->when($search !== '', fn ($query) => $query->where('name', 'like', Like::contains($search)))
                ->orderByDesc('is_active')
                ->orderBy('name')
                ->simplePaginate(24)
                ->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('admin.reporters.form', ['reporter' => new Reporter(['is_active' => true])]);
    }

    public function store(ReporterRequest $request): RedirectResponse
    {
        Reporter::query()->create($this->attributes($request, new Reporter()));

        return redirect()->route('admin.reporters.index')->with('status', __('reporters.saved'));
    }

    public function edit(Reporter $reporter): View
    {
        return view('admin.reporters.form', ['reporter' => $reporter]);
    }

    public function update(ReporterRequest $request, Reporter $reporter): RedirectResponse
    {
        $reporter->update($this->attributes($request, $reporter));

        return redirect()->route('admin.reporters.index')->with('status', __('reporters.saved'));
    }

    public function destroy(Reporter $reporter): RedirectResponse
    {
        if (News::withTrashed()->where('reporter_id', $reporter->id)->exists()) {
            return back()->with('error', __('reporters.has_news'));
        }

        $this->deletePhoto($reporter->photo);
        $reporter->delete();

        return redirect()->route('admin.reporters.index')->with('status', __('reporters.deleted'));
    }

    /**
     * @return array<string, mixed>
     */
    private function attributes(ReporterRequest $request, Reporter $reporter): array
    {
        $data = Arr::except($request->validated(), ['photo', 'remove_photo']);
        $slug = Slug::make((string) ($data['slug'] ?? '') ?: (string) $data['name'], 'reporter');
        $data['slug'] = Slug::unique(Reporter::query(), $slug, $reporter->id);

        $upload = $request->file('photo');

        if ($upload || $request->boolean('remove_photo')) {
            $data['photo'] = $upload ? $this->images->storeAvatar($upload->getPathname(), 'reporters') : null;
            $this->deletePhoto($reporter->photo);
        }

        return $data;
    }

    private function deletePhoto(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
