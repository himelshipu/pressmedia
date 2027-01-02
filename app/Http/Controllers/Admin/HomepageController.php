<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\SectionType;
use App\Events\HomepageChanged;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HomepageSaveRequest;
use App\Http\Requests\Admin\HomeSectionRequest;
use App\Http\Requests\Admin\ReorderRequest;
use App\Models\Category;
use App\Models\HomePlacement;
use App\Models\HomeSection;
use App\Models\SpecialEvent;
use App\Support\Home\Layout;
use App\Support\Home\Manager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class HomepageController extends Controller
{
    public function index(Manager $manager): View
    {
        return view('admin.homepage.index', [
            'rows' => $manager->rows(),
            'types' => $this->types(),
            // Only the shape of the preview depends on it; its name is not shown.
            'shape' => in_array(setting('home_layout'), ['magazine', 'modern'], true) ? (string) setting('home_layout') : 'classic',
        ]);
    }

    public function save(HomepageSaveRequest $request, Layout $layout): RedirectResponse
    {
        /** @var array{sections: list<int|string>, active?: list<int|string>, pins?: array<int|string, array<int, array{position: int|string, news_id: int|string, expires_at?: string|null}>>} $data */
        $data = $request->validated();

        $layout->save(
            array_map(intval(...), $data['sections']),
            array_map(intval(...), $data['active'] ?? []),
            $data['pins'] ?? [],
        );

        return $this->changed('homepage.published');
    }

    public function create(Request $request): View
    {
        $type = SectionType::tryFrom($request->string('type')->value());
        abort_unless($type !== null && $type->isAvailable(), 404);

        return $this->form(new HomeSection(['type' => $type, 'items' => 6, 'is_active' => true]));
    }

    public function store(HomeSectionRequest $request): RedirectResponse
    {
        $last = (int) HomeSection::query()->max('sort_order');
        HomeSection::query()->create([...$request->validated(), 'sort_order' => $last + 1]);

        return $this->changed('homepage.saved');
    }

    public function edit(HomeSection $section): View
    {
        return $this->form($section);
    }

    public function update(HomeSectionRequest $request, HomeSection $section): RedirectResponse
    {
        $section->update($request->validated());

        return $this->changed('homepage.saved');
    }

    public function destroy(HomeSection $section): RedirectResponse
    {
        $section->delete();

        return $this->changed('homepage.deleted');
    }

    public function unpin(HomePlacement $placement): RedirectResponse
    {
        $placement->delete();

        return $this->changed('homepage.unpinned');
    }

    public function reorder(ReorderRequest $request): JsonResponse
    {
        /** @var list<int> $ids */
        $ids = array_map('intval', $request->validated('ids'));
        abort_unless(HomeSection::query()->whereKey($ids)->count() === count($ids), 422);

        DB::transaction(function () use ($ids): void {
            foreach ($ids as $position => $id) {
                HomeSection::query()->whereKey($id)->update(['sort_order' => $position + 1]);
            }
        });
        HomepageChanged::dispatch();

        return response()->json(['ok' => true]);
    }

    private function changed(string $message): RedirectResponse
    {
        HomepageChanged::dispatch();

        return redirect()->route('admin.homepage.index')->with('status', __($message));
    }

    /**
     * @return array<string, string>
     */
    private function types(): array
    {
        $types = [];

        foreach (SectionType::cases() as $type) {
            if ($type->isAvailable()) {
                $types[$type->value] = $type->label();
            }
        }

        return $types;
    }

    private function form(HomeSection $section): View
    {
        $styles = [];

        foreach ($section->type->styles() as $style) {
            $styles[$style] = (string) __('homepage.styles.'.$style);
        }

        return view('admin.homepage.form', [
            'section' => $section,
            'styles' => $styles,
            'categories' => $section->type === SectionType::Category ? Category::options() : [],
            'events' => $section->type === SectionType::Event ? SpecialEvent::query()->orderByDesc('starts_at')->limit(50)->pluck('name', 'id') : [],
        ]);
    }
}
