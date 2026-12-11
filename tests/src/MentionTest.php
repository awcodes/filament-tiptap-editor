<?php

function mentionJson(mixed $href): array
{
    return [
        'type' => 'doc',
        'content' => [
            ['type' => 'paragraph', 'content' => [
                ['type' => 'mention', 'attrs' => ['id' => '1', 'label' => 'Bob', 'href' => $href, 'target' => '_blank', 'data' => []]],
            ]],
        ],
    ];
}

dataset('unsafe mention hrefs', [
    'javascript' => 'javascript:alert(document.domain)',
    'uppercase javascript' => 'JavaScript:alert(1)',
    'whitespace in scheme' => "java\tscript:alert(1)",
    'leading whitespace' => " \njavascript:alert(1)",
    'data' => 'data:text/html,<script>alert(1)</script>',
    'vbscript' => 'vbscript:msgbox(1)',
]);

dataset('safe mention hrefs', [
    'https' => 'https://example.com/users/1',
    'http' => 'http://example.com/users/1',
    'mailto' => 'mailto:bob@example.com',
    'relative path' => '/users/1',
    'scheme-relative' => '//example.com/users/1',
]);

it('drops an unsafe mention href', function (string $href) {
    $html = tiptap_converter()->asHTML(mentionJson($href));

    expect($html)
        ->toBe('<p><a target="_blank" data-mention-id="1">Bob</a></p>')
        ->not->toContain('href');
})->with('unsafe mention hrefs');

it('keeps a safe mention href', function (string $href) {
    $html = tiptap_converter()->asHTML(mentionJson($href));

    expect($html)->toBe('<p><a href="' . e($href) . '" target="_blank" data-mention-id="1">Bob</a></p>');
})->with('safe mention hrefs');

it('renders a mention without an href unchanged', function (mixed $href) {
    expect(tiptap_converter()->asHTML(mentionJson($href)))
        ->toBe('<p><a target="_blank" data-mention-id="1">Bob</a></p>');
})->with(['empty string' => '', 'null' => null]);
