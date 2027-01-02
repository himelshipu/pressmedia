<?php

declare(strict_types=1);

namespace App\Support\Seo;

use App\Models\LiveUpdate;
use App\Models\News;
use App\Models\Reporter;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Structured data for search engines. Nothing here may come from a user
 * account: authors are reporters, a written byline or the paper itself.
 */
class Schema
{
    /**
     * @return array<string, mixed>
     */
    public static function organization(): array
    {
        $logo = setting('logo');

        return array_filter([
            '@type' => 'NewsMediaOrganization',
            '@id' => url('/').'#organization',
            'name' => site_name(),
            'url' => url('/'),
            'logo' => is_string($logo) && $logo !== '' ? url(Storage::disk('public')->url($logo)) : null,
            'sameAs' => array_values(array_filter([
                setting('facebook_url'), setting('youtube_url'), setting('x_url'), setting('instagram_url'),
            ])),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public static function website(): array
    {
        return [
            '@type' => 'WebSite',
            'name' => site_name(),
            'url' => url('/'),
            'inLanguage' => 'bn',
            'publisher' => ['@id' => url('/').'#organization'],
        ];
    }

    /**
     * Needs category, reporter and thumbnail loaded.
     *
     * @param  Collection<int, LiveUpdate>|null  $updates  of a live story
     * @return array<string, mixed>
     */
    public static function article(News $news, ?Collection $updates = null): array
    {
        $published = $news->published_at?->toIso8601String();
        $image = $news->thumbnail?->socialUrl();

        $author = match (true) {
            $news->reporter !== null => [
                '@type' => 'Person',
                'name' => $news->reporter->name,
                'url' => route('reporter', [$news->reporter->id, $news->reporter->slug]),
            ],
            filled($news->byline_text) => ['@type' => 'Person', 'name' => $news->byline_text],
            default => ['@id' => url('/').'#organization', '@type' => 'NewsMediaOrganization', 'name' => site_name()],
        };

        return array_filter([
            '@type' => $news->is_live ? 'LiveBlogPosting' : 'NewsArticle',
            'headline' => $news->title,
            'description' => $news->meta_description ?: $news->excerpt,
            'mainEntityOfPage' => $news->url(),
            'image' => $image === null ? null : [url($image)],
            'datePublished' => $published,
            'dateModified' => $news->updated_at?->max($news->published_at)->toIso8601String(),
            'coverageStartTime' => $news->is_live ? $published : null,
            'articleSection' => $news->category?->name,
            'inLanguage' => 'bn',
            'author' => $author,
            'publisher' => self::organization(),
            'liveBlogUpdate' => $updates?->map(fn (LiveUpdate $update): array => [
                '@type' => 'BlogPosting',
                'headline' => $update->title ?: Str::limit($update->content, 100),
                'articleBody' => $update->content,
                'datePublished' => $update->created_at->toIso8601String(),
            ])->all(),
        ]);
    }

    /**
     * @param  array<string, string>  $trail  label => address, after the front page
     * @return array<string, mixed>
     */
    public static function breadcrumbs(array $trail): array
    {
        $items = [];

        foreach ([(string) __('site.home') => route('home'), ...$trail] as $name => $address) {
            $items[] = ['@type' => 'ListItem', 'position' => count($items) + 1, 'name' => $name, 'item' => $address];
        }

        return ['@type' => 'BreadcrumbList', 'itemListElement' => $items];
    }

    /**
     * @return array<string, mixed>
     */
    public static function person(Reporter $reporter): array
    {
        $photo = $reporter->photoUrl();

        return array_filter([
            '@type' => 'Person',
            'name' => $reporter->name,
            'url' => route('reporter', [$reporter->id, $reporter->slug]),
            'jobTitle' => $reporter->designation,
            'description' => $reporter->bio,
            'image' => $photo === null ? null : url($photo),
            'sameAs' => array_values(array_filter([$reporter->facebook, $reporter->twitter])),
            'worksFor' => ['@type' => 'NewsMediaOrganization', 'name' => site_name()],
        ]);
    }
}
