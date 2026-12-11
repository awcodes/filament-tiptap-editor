<?php

declare(strict_types=1);

namespace FilamentTiptapEditor\Extensions\Nodes;

use Tiptap\Core\Node;
use Tiptap\Marks\Link;

class Mention extends Node
{
    public static $name = 'mention';

    public function renderText($node)
    {
        return $node->attrs->label;
    }

    public function renderHTML($node, $HTMLAttributes = []): array
    {
        $dataAttributes = [
            'data-mention-id' => $node->attrs->id,
        ];

        if ($node->attrs->data) {
            $dataAttributes['data-mention-data'] = json_encode($node->attrs->data);
        }

        if (property_exists($node->attrs, 'href')) {
            return [
                'a',
                [
                    'href' => static::sanitizeHref($node->attrs->href),
                    'target' => $node->attrs->target,
                    ...$dataAttributes,
                ],
            ];
        }

        return [
            'span',
            [
                'data-mention-id' => $node->attrs->id,
                ...$dataAttributes,
            ],
            0,
        ];
    }

    /**
     * Uses the same scheme allowlist as the Link mark, so a `javascript:` or `data:`
     * href is dropped instead of rendered as a clickable link.
     */
    protected static function sanitizeHref(mixed $href): ?string
    {
        if (! is_string($href) || $href === '') {
            return null;
        }

        return (new Link)->isAllowedUri($href) ? $href : null;
    }
}
