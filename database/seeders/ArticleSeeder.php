<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get existing categories and users
        $categories = Category::all();
        $users = User::all();
        $tags = Tag::all();

        if ($categories->isEmpty() || $users->isEmpty()) {
            $this->command->warn('Please run CategorySeeder and create users first!');
            return;
        }

        // Create 50-100 articles
        $articleCount = rand(50, 100);
        $this->command->info("Creating {$articleCount} articles...");

        // Create articles with realistic distribution
        $articles = Article::factory($articleCount)->create([
            'category_id' => fn() => $categories->random(),
            'author_id' => fn() => $users->random(),
        ]);

        // Make 70% of articles published
        $publishedCount = (int) ($articleCount * 0.7);
        $publishedArticles = $articles->random($publishedCount);
        $publishedIds = $publishedArticles->pluck('id')->toArray();
        
        foreach ($publishedArticles as $article) {
            $article->update([
                'status' => 'published',
                'published_at' => fake()->dateTimeBetween('-6 months', 'now'),
                'views_count' => fake()->numberBetween(10, 10000),
                'likes_count' => fake()->numberBetween(0, 500),
            ]);
        }

        // Make 20% drafts
        $draftCount = (int) ($articleCount * 0.2);
        $nonPublishedArticles = $articles->whereNotIn('id', $publishedIds);
        $draftArticles = $nonPublishedArticles->random(min($draftCount, $nonPublishedArticles->count()));
        $draftIds = $draftArticles->pluck('id')->toArray();
        
        foreach ($draftArticles as $article) {
            $article->update([
                'status' => 'draft',
                'published_at' => null,
                'views_count' => 0,
                'likes_count' => 0,
            ]);
        }

        // Make remaining archived
        $archivedArticles = $articles->whereNotIn('id', array_merge($publishedIds, $draftIds));
        foreach ($archivedArticles as $article) {
            $article->update([
                'status' => 'archived',
                'published_at' => fake()->dateTimeBetween('-12 months', '-3 months'),
            ]);
        }

        // Attach tags to articles (each article gets 2-5 random tags)
        $this->command->info('Attaching tags to articles...');
        foreach ($articles as $article) {
            $articleTags = $tags->random(rand(2, 5));
            $article->tags()->attach($articleTags);
        }

        $this->command->info("Created {$articleCount} articles");
        $this->command->info("  - Published: {$publishedCount}");
        $this->command->info("  - Drafts: {$draftCount}");
        $this->command->info("  - Archived: " . ($articleCount - $publishedCount - $draftCount));
    }
}
