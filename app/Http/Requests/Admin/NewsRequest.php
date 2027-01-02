<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Enums\Permission;
use App\Models\HomeSection;
use App\Models\News;
use App\Models\SpecialEvent;
use App\Support\BodySanitizer;
use App\Support\Package;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class NewsRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var News|null $news */
        $news = $this->route('news');
        $user = $this->user();

        if (! $user || ! ($news ? $user->can('update', $news) : $user->can('create', News::class))) {
            return false;
        }

        return $this->input('action') === 'save' || $user->can('publish', News::class);
    }

    protected function prepareForValidation(): void
    {
        $flags = ['is_breaking', 'is_lead', ...(feature('live') ? ['is_live'] : [])];

        foreach ($flags as $flag) {
            $this->merge([$flag => $this->boolean($flag)]);
        }

        if ($this->maySendPush()) {
            $this->merge(['send_push' => $this->boolean('send_push')]);
        }

        $this->merge([
            'action' => $this->input('action', 'save'),
            'tags' => array_values(array_filter((array) $this->input('tags', []), fn ($tag) => is_string($tag) && trim($tag) !== '')),
        ]);
    }

    private function maySendPush(): bool
    {
        return feature('webpush') && (bool) $this->user()?->can(Permission::SendPush->value);
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        /** @var News|null $news */
        $news = $this->route('news');

        return [
            'action' => ['required', Rule::in(['save', 'publish', 'unpublish'])],
            'shoulder' => ['nullable', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'sub_title' => ['nullable', 'string', 'max:255'],
            'body' => ['nullable', 'string', 'max:'.BodySanitizer::MAX_LENGTH],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            // An inactive reporter stays selectable on work already credited to them.
            'reporter_id' => ['nullable', 'integer', Rule::exists('reporters', 'id')->where(
                fn ($query) => $query->where(fn ($q) => $q->where('is_active', true)->orWhere('id', $news?->reporter_id)),
            )],
            'byline_text' => ['nullable', 'string', 'max:100'],
            // Only running events are offered; the current one may stay.
            ...(feature('events') ? ['event_id' => ['nullable', 'integer', Rule::in([
                ...SpecialEvent::query()->ongoing()->pluck('id')->all(),
                ...($news?->event_id ? [$news->event_id] : []),
            ])]] : []),
            // Absent for anyone who may not pin, which leaves pins untouched.
            ...($this->user()?->can(Permission::PinToHomepage->value) ? [
                'pin_section' => ['nullable', 'integer', 'exists:home_sections,id'],
                'pin_position' => ['nullable', 'integer', 'between:1,'.HomeSection::MAX_ITEMS],
                'pin_expires_at' => ['nullable', 'date', 'after:now'],
            ] : []),
            'thumbnail_id' => ['nullable', 'integer', 'exists:media,id'],
            'thumbnail_caption' => ['nullable', 'string', 'max:255'],
            'tags' => ['array', 'max:20'],
            'tags.*' => ['string', 'max:100'],
            'is_breaking' => ['boolean'],
            'is_lead' => ['boolean'],
            // Absent for anyone who may not send alerts, which leaves the choice untouched.
            ...($this->maySendPush() ? ['send_push' => ['boolean']] : []),
            ...(feature('live') ? ['is_live' => ['boolean']] : []),
            'slug' => ['nullable', 'string', 'max:150', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'published_at' => ['nullable', 'date'],
        ];
    }

    /**
     * @return list<callable(Validator): void>
     */
    public function after(): array
    {
        return [function (Validator $validator): void {
            /** @var News|null $news */
            $news = $this->route('news');
            $action = $this->input('action');
            $goingLive = $action === 'publish' || ($action === 'save' && $news?->state() !== 'draft' && $news !== null);
            $body = (string) $this->input('body');

            if ($action === 'publish' && ! $this->user()?->isSuperadmin() && app(Package::class)->blocksPublishing()) {
                $validator->errors()->add('action', __('admin.package.blocked'));
            }

            if ($goingLive && BodySanitizer::plainText($body) === '' && ! str_contains($body, '<img')) {
                $validator->errors()->add('body', __('news.body_required'));
            }
        }];
    }
}
