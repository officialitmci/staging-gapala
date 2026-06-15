<?php

namespace App\Models;

use DOMDocument;
use DOMElement;
use DOMNode;
use Illuminate\Database\Eloquent\Model;

class PointPolicySbg extends Model
{
    protected $table = 'point_policy_sbgs';

    protected $fillable = [
        'policy_sbg_id',
        'text',
    ];

    private const ALLOWED_TAGS = [
        'p',
        'br',
        'ol',
        'ul',
        'li',
        'strong',
        'b',
        'em',
        'i',
        'u',
        's',
        'span',
    ];

    public function setTextAttribute($value): void
    {
        $this->attributes['text'] = self::sanitizeEditorHtml((string) $value);
    }

    public static function sanitizeEditorHtml(?string $html): string
    {
        $html = trim((string) $html);

        if ($html === '') {
            return '';
        }

        $previousErrors = libxml_use_internal_errors(true);

        $document = new DOMDocument('1.0', 'UTF-8');
        $document->loadHTML(
            mb_convert_encoding('<div>' . $html . '</div>', 'HTML-ENTITIES', 'UTF-8'),
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );

        $root = $document->documentElement;

        if ($root instanceof DOMElement) {
            self::sanitizeNode($root);
            $html = self::innerHtml($root);
        } else {
            $html = '';
        }

        libxml_clear_errors();
        libxml_use_internal_errors($previousErrors);

        return trim($html);
    }

    public static function hasMeaningfulText(?string $html): bool
    {
        $sanitized = self::sanitizeEditorHtml($html);
        $plainText = strip_tags(str_replace(['&nbsp;', "\xc2\xa0"], ' ', $sanitized));
        $plainText = html_entity_decode($plainText, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $plainText = preg_replace('/\s+/u', ' ', $plainText) ?? '';

        return trim($plainText) !== '';
    }

    public function policySbg()
    {
        return $this->belongsTo(PolicySbg::class);
    }

    private static function sanitizeNode(DOMNode $node): void
    {
        for ($child = $node->firstChild; $child !== null; $child = $nextSibling) {
            $nextSibling = $child->nextSibling;

            if (!($child instanceof DOMElement)) {
                continue;
            }

            $tagName = strtolower($child->tagName);

            if (in_array($tagName, ['script', 'style', 'iframe', 'object', 'embed'], true)) {
                $node->removeChild($child);
                continue;
            }

            if (!in_array($tagName, self::ALLOWED_TAGS, true)) {
                self::unwrapNode($child);
                continue;
            }

            self::sanitizeAttributes($child);
            self::sanitizeNode($child);
        }
    }

    private static function sanitizeAttributes(DOMElement $element): void
    {
        if (!$element->hasAttributes()) {
            return;
        }

        $attributesToRemove = [];

        foreach ($element->attributes as $attribute) {
            $name = strtolower($attribute->nodeName);

            if ($element->tagName === 'li' && $name === 'data-list') {
                if (in_array($attribute->nodeValue, ['ordered', 'bullet'], true)) {
                    continue;
                }

                $attributesToRemove[] = $attribute->nodeName;
                continue;
            }

            if ($name !== 'class') {
                $attributesToRemove[] = $attribute->nodeName;
                continue;
            }

            $classes = preg_split('/\s+/', trim($attribute->nodeValue)) ?: [];
            $classes = array_values(array_filter($classes, static function (string $class): bool {
                return preg_match('/^ql-align-(center|right|justify)$/', $class) === 1
                    || preg_match('/^ql-indent-[1-8]$/', $class) === 1;
            }));

            if ($classes === []) {
                $attributesToRemove[] = $attribute->nodeName;
                continue;
            }

            $element->setAttribute('class', implode(' ', $classes));
        }

        foreach ($attributesToRemove as $attributeName) {
            $element->removeAttribute($attributeName);
        }
    }

    private static function unwrapNode(DOMElement $element): void
    {
        $parent = $element->parentNode;

        if (!$parent) {
            return;
        }

        while ($element->firstChild) {
            $parent->insertBefore($element->firstChild, $element);
        }

        $parent->removeChild($element);
    }

    private static function innerHtml(DOMElement $element): string
    {
        $html = '';

        foreach ($element->childNodes as $child) {
            $html .= $element->ownerDocument?->saveHTML($child) ?? '';
        }

        return $html;
    }
}
