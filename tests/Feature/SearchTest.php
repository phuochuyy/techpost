<?php

use App\Models\Article;

test('search keeps the search term across pages', function () {
    Article::factory()->count(16)->published()->create(['title' => 'Laravel news']);

    $this->get(route('search', ['q' => 'laravel']))
        ->assertOk()
        ->assertSee('q=laravel&amp;page=2', false);

    $this->get(route('search', ['q' => 'laravel', 'page' => 2]))
        ->assertOk()
        ->assertViewHas('articles', fn ($articles) => $articles->count() === 1);
});
