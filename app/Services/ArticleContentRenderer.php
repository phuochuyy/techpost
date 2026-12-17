<?php

namespace App\Services;

use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

/**
 * Turns stored article content into HTML that is safe to print.
 *
 * Content may be HTML or plain text. HTML keeps formatting such as headings,
 * lists, links and images, but loses scripts, event handlers, inline styles
 * and unsafe URLs. Plain text is escaped and split into paragraphs.
 */
class ArticleContentRenderer
{
    private HtmlSanitizer $sanitizer;

    public function __construct()
    {
        $this->sanitizer = new HtmlSanitizer(
            (new HtmlSanitizerConfig)
                ->allowSafeElements()
                ->allowLinkSchemes(['https', 'http', 'mailto'])
                ->allowRelativeLinks()
                ->allowMediaSchemes(['https', 'http'])
                ->allowRelativeMedias()
                ->forceAttribute('a', 'rel', 'noopener noreferrer nofollow')
                ->withMaxInputLength(-1)
        );
    }

    public function toHtml(?string $content): string
    {
        $content = trim((string) $content);

        if ($content === '') {
            return '';
        }

        if ($content === strip_tags($content)) {
            return $this->plainTextToHtml($content);
        }

        return $this->sanitizer->sanitize($content);
    }

    private function plainTextToHtml(string $text): string
    {
        $paragraphs = preg_split('/\R\s*\R/', $text);

        return collect($paragraphs)
            ->map(fn (string $paragraph) => '<p>'.nl2br(e(trim($paragraph)), false).'</p>')
            ->implode("\n");
    }
}
