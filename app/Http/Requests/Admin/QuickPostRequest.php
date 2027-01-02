<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

/**
 * The quick post of a phone: the same rules as the full editor, with the story
 * typed as plain text.
 */
class QuickPostRequest extends NewsRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'body' => $this->paragraphs((string) $this->input('story')),
            // One switch: marking it breaking also alerts the readers.
            'send_push' => $this->boolean('is_breaking'),
        ]);

        if (! in_array($this->input('action'), ['save', 'publish'], true)) {
            $this->merge(['action' => 'save']);
        }

        parent::prepareForValidation();
    }

    /**
     * A blank line starts a paragraph; a single line break stays a line break.
     */
    private function paragraphs(string $text): string
    {
        $blocks = preg_split('/\R\s*\R/u', trim($text)) ?: [];

        return implode('', array_map(
            fn (string $block): string => '<p>'.(string) preg_replace('/\R/u', '<br>', e(trim($block))).'</p>',
            array_filter($blocks, fn (string $block): bool => trim($block) !== ''),
        ));
    }
}
