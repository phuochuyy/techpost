<?php

use App\Models\Article;

test('the article page does not print unsafe html from the content', function () {
    $article = Article::factory()->published()->create([
        'content' => '<p>Safe paragraph</p><script>alert("xss")</script><img src="x" onerror="alert(1)">',
    ]);

    $this->get(route('articles.show', $article->slug))
        ->assertOk()
        ->assertSee('<p>Safe paragraph</p>', false)
        ->assertDontSee('alert("xss")', false)
        ->assertDontSee('onerror', false);
});
