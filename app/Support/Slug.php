<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Slug
{
    /**
     * Lower case, hyphenated, keeping Bangla letters as they are.
     */
    public static function make(string $text, string $fallback = 'item'): string
    {
        $slug = trim((string) preg_replace('/[^\p{L}\p{M}\p{N}]+/u', '-', Str::lower($text)), '-');

        return $slug !== '' ? Str::limit($slug, 180, '') : $fallback;
    }

    /**
     * Add -2, -3, … until no other record has the slug.
     *
     * @param  Builder<covariant Model>  $query
     */
    public static function unique(Builder $query, string $slug, ?int $ignoreId = null): string
    {
        $candidate = $slug;

        for ($i = 2; (clone $query)->where('slug', $candidate)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists(); $i++) {
            $candidate = "{$slug}-{$i}";
        }

        return $candidate;
    }
}
