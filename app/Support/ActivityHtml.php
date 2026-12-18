<?php

namespace App\Support;

use App\Models\MediaAsset;
use Illuminate\Support\Facades\Storage;

class ActivityHtml
{
    private const TAGS = ['p', 'br', 'h2', 'h3', 'h4', 'strong', 'em', 'u', 's', 'blockquote', 'ol', 'ul', 'li', 'a', 'span', 'img'];

    /** Tags that may carry the editor's alignment and indentation classes. */
    private const BLOCKS = ['p', 'h2', 'h3', 'h4', 'li', 'blockquote'];

    public static function clean(?string $html): string
    {
        $document = new \DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="utf-8" ?><div>'.($html ?? '').'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        $render = function ($node) use (&$render): string {
            if ($node instanceof \DOMText) {
                // Pasted documents may use non-breaking spaces between every word.
                // Restore natural wrapping without altering paragraphs or explicit breaks.
                $text = str_replace(["\u{00A0}", "\u{202F}"], ' ', $node->textContent);

                return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            }
            if (! $node instanceof \DOMElement) {
                return '';
            }
            $tag = strtolower($node->tagName);
            if (in_array($tag, ['script', 'style', 'iframe', 'object', 'svg', 'math', 'template'])) {
                return '';
            }
            if ($tag === 'img') {
                return self::image($node);
            }
            $content = '';
            foreach ($node->childNodes as $child) {
                $content .= $render($child);
            }
            if (! in_array($tag, self::TAGS)) {
                return $content;
            }
            if ($tag === 'br') {
                return '<br>';
            }
            $attributes = '';
            if ($tag === 'a') {
                $href = $node->getAttribute('href');
                if (preg_match('~^(https?://|mailto:|/[^/]|#)~i', $href) && ! preg_match('/[\x00-\x20\\\\]/', $href)) {
                    $attributes = ' href="'.htmlspecialchars($href, ENT_QUOTES, 'UTF-8').'" rel="noopener noreferrer"';
                }
            }
            if ($tag === 'span') {
                $color = self::color($node->getAttribute('style'));
                if (! $color) {
                    return $content;
                }
                $attributes = ' style="color: '.$color.'"';
            }
            if (in_array($tag, self::BLOCKS)) {
                $classes = array_values(array_filter(
                    preg_split('/\s+/', $node->getAttribute('class')) ?: [],
                    fn ($class) => preg_match('/^(ql-align-(center|right|justify)|ql-indent-[1-8])$/', $class)
                ));
                if ($classes) {
                    $attributes .= ' class="'.implode(' ', $classes).'"';
                }
            }

            return '<'.$tag.$attributes.'>'.$content.'</'.$tag.'>';
        };
        $result = '';
        foreach ($document->childNodes as $node) {
            $result .= $render($node);
        }

        return $result;
    }

    /** Only a text colour written as #hex or rgb() survives; any other style is dropped. */
    private static function color(string $style): ?string
    {
        if (! preg_match('/(?:^|;)\s*color\s*:\s*(#[0-9a-f]{3}(?:[0-9a-f]{3})?|rgb\(\s*\d{1,3}\s*,\s*\d{1,3}\s*,\s*\d{1,3}\s*\))\s*(?:;|$)/i', $style, $match)) {
            return null;
        }

        return strtolower(preg_replace('/\s+/', '', $match[1]));
    }

    /** Images are kept only when they point to a publishable file of the media library. */
    private static function image(\DOMElement $node): string
    {
        $asset = self::asset($node->getAttribute('src'));
        if (! $asset) {
            return '';
        }
        $alt = trim($node->getAttribute('alt')) ?: (string) ($asset->alt ?: '');
        $size = $asset->width && $asset->height ? ' width="'.(int) $asset->width.'" height="'.(int) $asset->height.'"' : '';

        return '<img src="'.htmlspecialchars($asset->publicUrl(), ENT_QUOTES, 'UTF-8').'" alt="'.htmlspecialchars($alt, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8').'"'.$size.' loading="lazy">';
    }

    private static function asset(string $src): ?MediaAsset
    {
        $path = parse_url($src, PHP_URL_PATH);
        if (! is_string($path) || $path === '' || str_contains($path, '..')) {
            return null;
        }
        $path = rawurldecode($path);
        $storage = rtrim((string) parse_url(Storage::disk('public')->url(''), PHP_URL_PATH), '/').'/';
        $query = str_starts_with($path, $storage)
            ? MediaAsset::where('disk', 'public')->where('path', substr($path, strlen($storage)))
            : MediaAsset::where('disk', 'builtin')->where('path', ltrim($path, '/'));
        $asset = $query->where('kind', 'image')->first();

        return $asset && $asset->isPubliclyAvailable() ? $asset : null;
    }
}
