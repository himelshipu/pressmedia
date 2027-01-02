<?php

declare(strict_types=1);

namespace App\Support;

use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

/**
 * Only what the editor can produce survives. Everything else is removed before
 * it reaches the database.
 */
class BodySanitizer
{
    public const MAX_LENGTH = 500000;

    private readonly HtmlSanitizer $sanitizer;

    public function __construct()
    {
        $config = (new HtmlSanitizerConfig())
            ->withMaxInputLength(self::MAX_LENGTH * 4)
            ->allowElement('a', ['href', 'target'])
            ->forceAttribute('a', 'rel', 'noopener noreferrer')
            ->allowLinkSchemes(['http', 'https', 'mailto', 'tel'])
            ->allowRelativeLinks()
            ->allowElement('img', ['src', 'alt', 'width', 'height'])
            ->allowMediaSchemes(['http', 'https'])
            ->allowRelativeMedias();

        // A figure may stand for a video or another story; see ArticleBody::embeds().
        $config = $config->allowElement('figure', ['data-youtube', 'data-related']);

        foreach (['p', 'h2', 'h3', 'h4', 'br', 'hr', 'strong', 'b', 'em', 'i', 'u', 's', 'blockquote', 'ul', 'ol', 'li', 'figcaption'] as $element) {
            $config = $config->allowElement($element);
        }

        // Unwrap, so that pasted text is not lost with its wrapper.
        foreach (['div', 'span', 'font', 'section', 'article'] as $element) {
            $config = $config->blockElement($element);
        }

        $this->sanitizer = new HtmlSanitizer($config);
    }

    public function clean(string $html): string
    {
        return trim($this->sanitizer->sanitize($html));
    }

    public static function plainText(string $html): string
    {
        $spaced = (string) preg_replace('/<(\/(p|h[2-4]|li|blockquote)|br\s*\/?)>/i', '$0 ', $html);

        return trim((string) preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($spaced), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    }
}
