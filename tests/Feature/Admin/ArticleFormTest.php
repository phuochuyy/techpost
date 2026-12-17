<?php

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
    $this->admin = User::factory()->create()->assignRole('admin');
    $this->category = Category::factory()->create();
});

function articleInput(array $overrides = []): array
{
    return [
        'title' => 'Hello World',
        'content' => '<p>Body</p>',
        'category_id' => test()->category->id,
        'status' => 'draft',
        ...$overrides,
    ];
}

test('a slug is generated from the title', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.articles.store'), articleInput())
        ->assertRedirect(route('admin.articles.index'));

    expect(Article::firstWhere('title', 'Hello World')->slug)->toBe('hello-world');
});

test('a generated slug skips slugs used by deleted articles', function () {
    Article::factory()->create(['slug' => 'hello-world'])->delete();

    $this->actingAs($this->admin)
        ->post(route('admin.articles.store'), articleInput())
        ->assertSessionHasNoErrors();

    expect(Article::firstWhere('title', 'Hello World')->slug)->toBe('hello-world-1');
});

test('an article can be saved again with its own slug', function () {
    $article = Article::factory()->create(['slug' => 'kept-slug', 'category_id' => $this->category->id]);

    $this->actingAs($this->admin)
        ->put(route('admin.articles.update', $article), articleInput(['slug' => 'kept-slug']))
        ->assertSessionHasNoErrors();

    expect($article->refresh()->slug)->toBe('kept-slug');
});

test('a slug used by another article is rejected', function () {
    Article::factory()->create(['slug' => 'taken']);

    $this->actingAs($this->admin)
        ->post(route('admin.articles.store'), articleInput(['slug' => 'taken']))
        ->assertSessionHasErrors('slug');
});

test('invalid article input is rejected', function (array $input, string $field) {
    $this->actingAs($this->admin)
        ->post(route('admin.articles.store'), articleInput($input))
        ->assertSessionHasErrors($field);
})->with([
    'missing title' => [['title' => ''], 'title'],
    'missing content' => [['content' => ''], 'content'],
    'unknown status' => [['status' => 'deleted'], 'status'],
    'unknown category' => [['category_id' => 999999], 'category_id'],
    'unknown tag' => [['tags' => [999999]], 'tags.0'],
]);
