<?php

/**
 * HomeController Test Suite
 *
 * Tests for the homepage functionality including:
 * - Featured articles
 * - Latest articles
 * - Popular articles
 * - Categories display
 * - Data filtering and limits
 *
 * Note: Requires SQLite PDO driver for testing.
 * Install with: sudo apt-get install php-sqlite3 (Ubuntu/Debian)
 * or: sudo yum install php-pdo-sqlite (CentOS/RHEL)
 */

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;

test('homepage can be rendered', function () {
    $response = $this->get(route('home'));

    $response->assertOk();
    $response->assertInertia(fn ($page) => $page->component('home'));
});

test('homepage displays featured article when available', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();

    $featuredArticle = Article::factory()->published()->create([
        'category_id' => $category->id,
        'author_id' => $user->id,
        'published_at' => now()->subDays(10),
        'views_count' => 1000,
    ]);

    Article::factory()->published()->create([
        'category_id' => $category->id,
        'author_id' => $user->id,
        'published_at' => now()->subDays(5),
        'views_count' => 500,
    ]);

    $response = $this->get(route('home'));

    $response->assertOk();
    $response->assertInertia(fn ($page) => $page
        ->component('home')
        ->has('featuredArticle')
        ->where('featuredArticle.id', $featuredArticle->id)
    );
});

test('homepage displays most viewed article as featured when no recent articles', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();

    $oldArticle = Article::factory()->published()->create([
        'category_id' => $category->id,
        'author_id' => $user->id,
        'published_at' => now()->subDays(60),
        'views_count' => 2000,
    ]);

    $response = $this->get(route('home'));

    $response->assertOk();
    $response->assertInertia(fn ($page) => $page
        ->component('home')
        ->has('featuredArticle')
        ->where('featuredArticle.id', $oldArticle->id)
    );
});

test('homepage displays latest articles', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();

    $articles = Article::factory()->count(8)->published()->create([
        'category_id' => $category->id,
        'author_id' => $user->id,
    ]);

    $response = $this->get(route('home'));

    $response->assertOk();
    $response->assertInertia(fn ($page) => $page
        ->component('home')
        ->has('latestArticles', 6)
        ->where('latestArticles.0.id', $articles->sortByDesc('published_at')->first()->id)
    );
});

test('homepage displays popular articles excluding featured', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();

    $featured = Article::factory()->published()->create([
        'category_id' => $category->id,
        'author_id' => $user->id,
        'published_at' => now()->subDays(10),
        'views_count' => 1000,
    ]);

    $popular1 = Article::factory()->published()->create([
        'category_id' => $category->id,
        'author_id' => $user->id,
        'views_count' => 800,
    ]);

    $popular2 = Article::factory()->published()->create([
        'category_id' => $category->id,
        'author_id' => $user->id,
        'views_count' => 600,
    ]);

    $response = $this->get(route('home'));

    $response->assertOk();
    $response->assertInertia(fn ($page) => $page
        ->component('home')
        ->has('popularArticles')
        ->where('popularArticles.0.id', $popular1->id)
        ->where('popularArticles.1.id', $popular2->id)
    );

    // Ensure featured article is not in popular articles
    $popularArticles = $response->viewData('page')['props']['popularArticles'];
    $popularArticleIds = array_column($popularArticles, 'id');

    expect($popularArticleIds)->not->toContain($featured->id);
});

test('homepage displays categories', function () {
    $categories = Category::factory()->count(10)->create([
        'is_active' => true,
        'parent_id' => null,
    ]);

    $inactiveCategory = Category::factory()->create([
        'is_active' => false,
        'parent_id' => null,
    ]);

    $response = $this->get(route('home'));

    $response->assertOk();
    $response->assertInertia(fn ($page) => $page
        ->component('home')
        ->has('categories', 8) // Limited to 8
        ->where('categories.0.is_active', true)
    );

    // Ensure inactive category is not included
    $categories = $response->viewData('page')['props']['categories'];
    $categoryIds = array_column($categories, 'id');

    expect($categoryIds)->not->toContain($inactiveCategory->id);
});

test('homepage displays popular categories with articles', function () {
    $user = User::factory()->create();

    $categoryWithArticles = Category::factory()->create([
        'is_active' => true,
        'parent_id' => null,
    ]);

    $categoryWithoutArticles = Category::factory()->create([
        'is_active' => true,
        'parent_id' => null,
    ]);

    Article::factory()->count(5)->published()->create([
        'category_id' => $categoryWithArticles->id,
        'author_id' => $user->id,
    ]);

    $response = $this->get(route('home'));

    $response->assertOk();
    $response->assertInertia(fn ($page) => $page
        ->component('home')
        ->has('popularCategories')
    );

    $popularCategories = $response->viewData('page')['props']['popularCategories'];
    $popularCategoryIds = array_column($popularCategories, 'id');

    expect($popularCategoryIds)->toContain($categoryWithArticles->id);
    expect($popularCategoryIds)->not->toContain($categoryWithoutArticles->id);
});

test('homepage handles empty data gracefully', function () {
    $response = $this->get(route('home'));

    $response->assertOk();
    $response->assertInertia(fn ($page) => $page
        ->component('home')
        ->has('featuredArticle')
        ->has('latestArticles')
        ->has('popularArticles')
        ->has('categories')
        ->has('popularCategories')
    );
});

test('homepage only shows published articles', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();

    $publishedArticle = Article::factory()->published()->create([
        'category_id' => $category->id,
        'author_id' => $user->id,
    ]);

    $draftArticle = Article::factory()->draft()->create([
        'category_id' => $category->id,
        'author_id' => $user->id,
    ]);

    $archivedArticle = Article::factory()->archived()->create([
        'category_id' => $category->id,
        'author_id' => $user->id,
    ]);

    $response = $this->get(route('home'));

    $response->assertOk();

    // Check latest articles
    $latestArticles = $response->viewData('page')['props']['latestArticles'];
    $latestArticleIds = array_column($latestArticles, 'id');

    expect($latestArticleIds)->toContain($publishedArticle->id);
    expect($latestArticleIds)->not->toContain($draftArticle->id);
    expect($latestArticleIds)->not->toContain($archivedArticle->id);
});

test('homepage loads article relationships correctly', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();
    $tags = Tag::factory()->count(3)->create();

    $article = Article::factory()->published()->create([
        'category_id' => $category->id,
        'author_id' => $user->id,
    ]);

    $article->tags()->attach($tags);

    $response = $this->get(route('home'));

    $response->assertOk();
    $response->assertInertia(fn ($page) => $page
        ->component('home')
        ->has('latestArticles.0.category')
        ->has('latestArticles.0.author')
        ->has('latestArticles.0.tags', 3)
    );
});

test('homepage limits latest articles to 6', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();

    Article::factory()->count(10)->published()->create([
        'category_id' => $category->id,
        'author_id' => $user->id,
    ]);

    $response = $this->get(route('home'));

    $response->assertOk();
    $response->assertInertia(fn ($page) => $page
        ->component('home')
        ->has('latestArticles', 6)
    );
});

test('homepage limits popular articles to 5', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();

    Article::factory()->count(10)->published()->create([
        'category_id' => $category->id,
        'author_id' => $user->id,
        'views_count' => 100,
    ]);

    $response = $this->get(route('home'));

    $response->assertOk();
    $response->assertInertia(fn ($page) => $page
        ->component('home')
        ->has('popularArticles', 5)
    );
});

test('homepage limits categories to 8', function () {
    Category::factory()->count(15)->create([
        'is_active' => true,
        'parent_id' => null,
    ]);

    $response = $this->get(route('home'));

    $response->assertOk();
    $response->assertInertia(fn ($page) => $page
        ->component('home')
        ->has('categories', 8)
    );
});

test('homepage limits popular categories to 6', function () {
    $user = User::factory()->create();

    $categories = Category::factory()->count(10)->create([
        'is_active' => true,
        'parent_id' => null,
    ]);

    foreach ($categories as $category) {
        Article::factory()->count(2)->published()->create([
            'category_id' => $category->id,
            'author_id' => $user->id,
        ]);
    }

    $response = $this->get(route('home'));

    $response->assertOk();
    $response->assertInertia(fn ($page) => $page
        ->component('home')
        ->has('popularCategories', 6)
    );
});
