<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Finds a place inside a story's text for one advert.
 */
class ArticleBody
{
    /**
     * Pictures inside the text load when the reader gets near them.
     */
    public static function lazyImages(string $html): string
    {
        return str_replace('<img ', '<img loading="lazy" decoding="async" ', $html);
    }

    /**
     * Cut after the given number of paragraphs, never inside a list, quote or
     * table. The second part is empty when the story is too short for that.
     *
     * @return array{0: string, 1: string}
     */
    public static function split(string $html, int $after = 3): array
    {
        preg_match_all('#<(/?)(p|blockquote|ul|ol|table|figure)\b[^>]*>#i', $html, $tags, PREG_SET_ORDER | PREG_OFFSET_CAPTURE);

        $depth = 0;
        $paragraphs = 0;

        foreach ($tags as $tag) {
            $closing = $tag[1][0] === '/';

            if (strtolower($tag[2][0]) !== 'p') {
                $depth += $closing ? -1 : 1;

                continue;
            }

            if (! $closing || $depth > 0 || ++$paragraphs < $after) {
                continue;
            }

            $cut = $tag[0][1] + strlen($tag[0][0]);
            $rest = substr($html, $cut);

            return trim($rest) === '' ? [$html, ''] : [substr($html, 0, $cut), $rest];
        }

        return [$html, ''];
    }
}
