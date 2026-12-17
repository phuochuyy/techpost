<?php

use App\Models\Article;
use App\Models\Category;

test('the about page can be opened', function () {
    $this->get(route('about'))
        ->assertOk()
        ->assertSee('About '.config('app.name'));
});

test('the categories page lists active categories and their subcategories', function () {
    $parent = Category::factory()->create(['name' => 'Programming']);
    Category::factory()->create(['name' => 'Laravel Tips', 'parent_id' => $parent->id]);
    Category::factory()->inactive()->create(['name' => 'Hidden Topic']);
    Article::factory()->published()->create(['category_id' => $parent->id]);

    $this->get(route('categories.index'))
        ->assertOk()
        ->assertSeeInOrder(['Programming', '1 article', 'Laravel Tips'])
        ->assertDontSee('Hidden Topic');
});

test('the layout has no placeholder links and lists categories in the menu', function () {
    $category = Category::factory()->create(['name' => 'Security']);

    $this->get(route('about'))
        ->assertDontSee('href="#"', false)
        ->assertSee(route('categories.show', $category->slug));
});
