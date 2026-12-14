<?php

namespace Woven\LlmsTxt;

class HtmlToMarkdown
{
    public static function convert(string $html): string
    {
        $html = trim($html);

        if ($html === '') {
            return '';
        }

        $dom = new \DOMDocument();
        libxml_use_internal_errors(true);

        $dom->loadHTML(
            '<div>' . mb_encode_numericentity($html, [0x80, 0x10FFFF, 0, ~0], 'UTF-8') . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );

        libxml_clear_errors();

        $wrapper = $dom->documentElement;
        $markdown = self::convertNode($wrapper);

        $markdown = preg_replace('/\n{4,}/', "\n\n\n", $markdown);
        $markdown = trim($markdown);

        return $markdown;
    }

    private static function convertNode(\DOMNode $node, bool $inline = false): string
    {
        $result = '';

        foreach ($node->childNodes as $child) {
            if ($child->nodeType === XML_TEXT_NODE) {
                $text = $child->textContent;

                if ($inline) {
                    $text = preg_replace('/\s+/', ' ', $text);
                } else {
                    $text = trim($text);
                    if ($text === '') {
                        continue;
                    }
                }

                $result .= $text;
            } elseif ($child->nodeType === XML_ELEMENT_NODE) {
                $result .= self::convertElement($child, $inline);
            }
        }

        return $result;
    }

    private static function convertElement(\DOMElement $element, bool $parentInline): string
    {
        $tag = strtolower($element->tagName);

        switch ($tag) {
            case 'h1':
            case 'h2':
            case 'h3':
            case 'h4':
            case 'h5':
            case 'h6':
                $level = (int) substr($tag, 1);
                $inner = self::convertNode($element, true);
                return "\n" . str_repeat('#', $level) . ' ' . trim($inner) . "\n\n";

            case 'p':
                $inner = self::convertNode($element, true);
                $trimmed = trim($inner);

                if ($trimmed === '') {
                    return '';
                }

                return "\n" . $trimmed . "\n\n";

            case 'a':
                $href = $element->getAttribute('href');

                if (self::hasBlockChildren($element)) {
                    $inner = trim(self::convertNode($element, false));
                    return $inner === '' ? '' : "\n" . $inner . "\n\n";
                }

                $inner = self::convertNode($element, true);

                if ($href !== '' && trim($inner) !== '') {
                    return '[' . trim($inner) . '](' . $href . ')';
                }

                return trim($inner);

            case 'strong':
            case 'b':
                $inner = self::convertNode($element, true);
                return '**' . trim($inner) . '**';

            case 'em':
            case 'i':
                $inner = self::convertNode($element, true);
                return '*' . trim($inner) . '*';

            case 'br':
                return "\n";

            case 'hr':
                return "\n---\n";

            case 'ul':
                return self::convertList($element, '-', 0);

            case 'ol':
                return self::convertList($element, 'ordered', 0);

            case 'li':
                return '';

            case 'blockquote':
                $inner = self::convertNode($element);
                $lines = explode("\n", trim($inner));
                $quoted = '';

                foreach ($lines as $line) {
                    $quoted .= '> ' . $line . "\n";
                }

                return "\n" . $quoted . "\n";

            case 'pre':
                $code = $element->textContent;
                return "\n```\n" . trim($code) . "\n```\n\n";

            case 'code':
                return '`' . $element->textContent . '`';

            case 'img':
                $alt = $element->getAttribute('alt');
                $src = $element->getAttribute('src');

                if ($src !== '') {
                    return '![' . $alt . '](' . $src . ')';
                }

                return '';

            case 'picture':
                foreach ($element->childNodes as $child) {
                    if ($child->nodeType === XML_ELEMENT_NODE && strtolower($child->tagName) === 'img') {
                        return self::convertElement($child, false);
                    }
                }
                return '';

            case 'figure':
                $img = '';
                $caption = '';
                foreach ($element->childNodes as $child) {
                    if ($child->nodeType === XML_ELEMENT_NODE) {
                        $tag = strtolower($child->tagName);
                        if (in_array($tag, ['picture', 'img'])) {
                            $img = self::convertElement($child, false);
                        } elseif ($tag === 'figcaption') {
                            $caption = trim(self::convertNode($child, true));
                        }
                    }
                }
                $result = "\n" . trim($img);
                if ($caption !== '') {
                    $result .= "\n" . $caption;
                }
                return $result . "\n\n";

            case 'div':
            case 'section':
            case 'article':
            case 'main':
            case 'header':
            case 'footer':
            case 'nav':
            case 'aside':
            case 'figcaption':
            case 'span':
                return self::convertNode($element);

            case 'canvas':
            case 'source':
            case 'svg':
                return '';

            default:
                return self::convertNode($element);
        }
    }

    private static function hasBlockChildren(\DOMElement $element): bool
    {
        foreach ($element->childNodes as $child) {
            if ($child->nodeType === XML_ELEMENT_NODE) {
                $tag = strtolower($child->tagName);
                if (in_array($tag, [
                    'div', 'section', 'article', 'nav', 'aside', 'header', 'footer', 'main',
                    'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
                    'p', 'ul', 'ol', 'li', 'blockquote', 'pre', 'figure',
                    'table', 'tr', 'td', 'th', 'hr',
                ])) {
                    return true;
                }
            }
        }
        return false;
    }

    private static function convertList(\DOMElement $element, string $style, int $depth): string
    {
        $result = "\n";
        $index = 1;

        foreach ($element->childNodes as $child) {
            if (
                $child->nodeType === XML_ELEMENT_NODE
                && strtolower($child->tagName) === 'li'
            ) {
                $prefix = str_repeat('  ', $depth);

                if ($style === 'ordered') {
                    $result .= $prefix . $index . '. ';
                    $index++;
                } else {
                    $result .= $prefix . '- ';
                }

                $result .= self::convertListItem($child, $depth + 1, $style) . "\n";
            }
        }

        return $result;
    }

    private static function convertListItem(
        \DOMElement $element,
        int $depth,
        string $listStyle
    ): string {
        $text = '';

        foreach ($element->childNodes as $child) {
            if ($child->nodeType === XML_TEXT_NODE) {
                $text .= trim($child->textContent);
            } elseif ($child->nodeType === XML_ELEMENT_NODE) {
                $tag = strtolower($child->tagName);

                if (in_array($tag, ['ul', 'ol'])) {
                    $nestedStyle = $tag === 'ul' ? '-' : 'ordered';
                    $text .= "\n" . self::convertList($child, $nestedStyle, $depth);
                } elseif ($tag === 'p') {
                    $text .= self::convertNode($child, true);
                } elseif ($tag === 'br') {
                    $text .= "\n";
                } elseif ($tag === 'a') {
                    $inner = self::convertNode($child, true);
                    $href = $child->getAttribute('href');

                    if ($href !== '' && trim($inner) !== '') {
                        $text .= '[' . trim($inner) . '](' . $href . ')';
                    } else {
                        $text .= trim($inner);
                    }
                } elseif (in_array($tag, ['strong', 'b'])) {
                    $text .= '**' . trim(self::convertNode($child, true)) . '**';
                } elseif (in_array($tag, ['em', 'i'])) {
                    $text .= '*' . trim(self::convertNode($child, true)) . '*';
                } elseif ($tag === 'code') {
                    $text .= '`' . $child->textContent . '`';
                } else {
                    $text .= self::convertNode($child, true);
                }
            }
        }

        return trim($text);
    }
}
