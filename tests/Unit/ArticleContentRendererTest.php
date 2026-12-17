<?php

use App\Services\ArticleContentRenderer;

beforeEach(function () {
    $this->renderer = new ArticleContentRenderer;
});

test('dangerous html is removed', function (string $input, string $forbidden) {
    expect(strtolower($this->renderer->toHtml($input)))->not->toContain($forbidden);
})->with([
    'script tag' => ['<p>Hi</p><script>alert(1)</script>', '<script'],
    'event handler' => ['<p>Hi</p><img src="https://example.com/a.png" onerror="alert(1)">', 'onerror'],
    'javascript link' => ['<p><a href="javascript:alert(1)">Click</a></p>', 'javascript:'],
    'data link' => ['<p><a href="data:text/html;base64,PHNjcmlwdD4=">Click</a></p>', 'data:'],
    'iframe' => ['<p>Hi</p><iframe src="https://example.com"></iframe>', '<iframe'],
    'inline style' => ['<p style="position:fixed">Hi</p>', 'style='],
    'form' => ['<form action="https://example.com"><input name="password"></form>', '<form'],
    'svg' => ['<svg onload="alert(1)"><circle /></svg>', '<svg'],
]);

test('safe formatting is kept', function () {
    $html = $this->renderer->toHtml(
        '<h2>Title</h2><p>Some <strong>bold</strong> and <em>italic</em> text.</p>'
        .'<ul><li>One</li></ul><pre><code>echo 1;</code></pre>'
        .'<p><a href="https://laravel.com">Laravel</a> <img src="https://example.com/a.png" alt="A"></p>'
    );

    expect($html)
        ->toContain('<h2>Title</h2>')
        ->toContain('<strong>bold</strong>')
        ->toContain('<em>italic</em>')
        ->toContain('<li>One</li>')
        ->toContain('<pre><code>echo 1;</code></pre>')
        ->toContain('href="https://laravel.com"')
        ->toContain('rel="noopener noreferrer nofollow"')
        ->toContain('src="https://example.com/a.png"');
});

test('plain text is escaped and split into paragraphs', function () {
    expect($this->renderer->toHtml("First line\nsame paragraph\n\nSecond 1 < 2 & 3 > 2"))
        ->toBe("<p>First line<br>\nsame paragraph</p>\n<p>Second 1 &lt; 2 &amp; 3 &gt; 2</p>");
});

test('long content is not truncated', function () {
    $content = str_repeat('<p>'.str_repeat('a', 990).'</p>', 50);

    expect($this->renderer->toHtml($content))->toBe($content);
});

test('empty content renders nothing', function (?string $content) {
    expect($this->renderer->toHtml($content))->toBe('');
})->with([null, '', "  \n "]);
