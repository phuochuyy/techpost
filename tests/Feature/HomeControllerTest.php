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
    $response->assertViewIs('home');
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
    $response->assertViewIs('home');
    $response->assertViewHas('featuredArticle', function ($article) use ($featuredArticle) {
        return $article && $article->id === $featuredArticle->id;
    });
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
    $response->assertViewIs('home');
    $response->assertViewHas('featuredArticle', function ($article) use ($oldArticle) {
        return $article && $article->id === $oldArticle->id;
    });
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
    $response->assertViewIs('home');
    $response->assertViewHas('latestArticles', function ($latestArticles) use ($articles) {
        return count($latestArticles) === 6 
            && $latestArticles[0]->id === $articles->sortByDesc('published_at')->first()->id;
    });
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
    $response->assertViewIs('home');
    $response->assertViewHas('popularArticles', function ($popularArticles) use ($popular1, $popular2, $featured) {
        $ids = $popularArticles->pluck('id')->toArray();
        return $ids[0] === $popular1->id 
            && $ids[1] === $popular2->id
            && !in_array($featured->id, $ids);
    });

    // Ensure featured article is not in popular articles
    $popularArticles = $response->viewData('popularArticles');
    $popularArticleIds = $popularArticles->pluck('id')->toArray();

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
    $response->assertViewIs('home');
    $response->assertViewHas('categories', function ($categories) {
        return count($categories) === 8 && $categories[0]->is_active === true;
    });

    // Ensure inactive category is not included
    $categories = $response->viewData('categories');
    $categoryIds = $categories->pluck('id')->toArray();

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
    $response->assertViewIs('home');
    $response->assertViewHas('popularCategories');

    $popularCategories = $response->viewData('popularCategories');
    $popularCategoryIds = $popularCategories->pluck('id')->toArray();

    expect($popularCategoryIds)->toContain($categoryWithArticles->id);
    expect($popularCategoryIds)->not->toContain($categoryWithoutArticles->id);
});

test('homepage handles empty data gracefully', function () {
    $response = $this->get(route('home'));

    $response->assertOk();
    $response->assertViewIs('home');
    $response->assertViewHas(['featuredArticle', 'latestArticles', 'popularArticles', 'categories', 'popularCategories']);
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
    $latestArticles = $response->viewData('latestArticles');
    $latestArticleIds = $latestArticles->pluck('id')->toArray();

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
    $response->assertViewIs('home');
    $latestArticles = $response->viewData('latestArticles');
    expect($latestArticles->first()->category)->not->toBeNull();
    expect($latestArticles->first()->author)->not->toBeNull();
    expect($latestArticles->first()->tags)->toHaveCount(3);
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
    $response->assertViewIs('home');
    $response->assertViewHas('latestArticles', function ($articles) {
        return count($articles) === 6;
    });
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
    $response->assertViewIs('home');
    $response->assertViewHas('popularArticles', function ($articles) {
        return count($articles) === 5;
    });
});

test('homepage limits categories to 8', function () {
    Category::factory()->count(15)->create([
        'is_active' => true,
        'parent_id' => null,
    ]);

    $response = $this->get(route('home'));

    $response->assertOk();
    $response->assertViewIs('home');
    $response->assertViewHas('categories', function ($categories) {
        return count($categories) === 8;
    });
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
    $response->assertViewIs('home');
    $response->assertViewHas('popularCategories', function ($categories) {
        return count($categories) === 6;
    });
});
