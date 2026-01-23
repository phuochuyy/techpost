<?php

namespace App\Console\Commands;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GenerateFakeImages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'images:generate 
                            {--articles : Generate images for articles}
                            {--categories : Generate images for categories}
                            {--all : Generate images for both articles and categories}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Download and assign fake images to articles and categories';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $generateArticles = $this->option('articles') || $this->option('all');
        $generateCategories = $this->option('categories') || $this->option('all');

        if (!$generateArticles && !$generateCategories) {
            $this->error('Please specify --articles, --categories, or --all');
            return Command::FAILURE;
        }

        // Create directories
        $this->createDirectories();

        if ($generateArticles) {
            $this->generateArticleImages();
        }

        if ($generateCategories) {
            $this->generateCategoryImages();
        }

        $this->info('Fake images generated successfully!');
        return Command::SUCCESS;
    }

    /**
     * Create necessary directories.
     */
    protected function createDirectories(): void
    {
        $directories = ['images/articles', 'images/categories'];

        foreach ($directories as $directory) {
            $path = storage_path("app/public/{$directory}");
            if (!is_dir($path)) {
                mkdir($path, 0755, true);
                $this->info("Created directory: {$directory}");
            }
        }
    }

    /**
     * Generate images for articles.
     */
    protected function generateArticleImages(): void
    {
        $this->info('Generating images for articles...');

        // Get articles without images or with placeholder URLs
        $articles = Article::where(function ($query) {
            $query->whereNull('featured_image')
                ->orWhere('featured_image', '')
                ->orWhere('featured_image', 'like', 'https://via.placeholder.com%')
                ->orWhere('featured_image', 'like', 'https://picsum.photos%');
        })->get();

        if ($articles->isEmpty()) {
            $this->warn('No articles without images found.');
            return;
        }

        $bar = $this->output->createProgressBar($articles->count());
        $bar->start();

        foreach ($articles as $article) {
            $imagePath = $this->downloadImage(
                width: 1200,
                height: 675,
                directory: 'images/articles',
                filename: "article-{$article->id}.jpg"
            );

            if ($imagePath) {
                $article->update([
                    'featured_image' => $imagePath,
                ]);
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info("Generated {$articles->count()} article images.");
    }

    /**
     * Generate images for categories.
     */
    protected function generateCategoryImages(): void
    {
        $this->info('Generating images for categories...');

        // Get categories without images or with placeholder URLs
        $categories = Category::where(function ($query) {
            $query->whereNull('image')
                ->orWhere('image', '')
                ->orWhere('image', 'like', 'https://via.placeholder.com%')
                ->orWhere('image', 'like', 'https://picsum.photos%');
        })->get();

        if ($categories->isEmpty()) {
            $this->warn('No categories without images found.');
            return;
        }

        $bar = $this->output->createProgressBar($categories->count());
        $bar->start();

        foreach ($categories as $category) {
            $imagePath = $this->downloadImage(
                width: 800,
                height: 600,
                directory: 'images/categories',
                filename: "category-{$category->id}.jpg"
            );

            if ($imagePath) {
                $category->update([
                    'image' => $imagePath,
                ]);
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info("Generated {$categories->count()} category images.");
    }

    /**
     * Download image from Picsum Photos.
     *
     * @param int $width
     * @param int $height
     * @param string $directory
     * @param string $filename
     * @return string|null
     */
    protected function downloadImage(int $width, int $height, string $directory, string $filename): ?string
    {
        $maxRetries = 3;
        $retry = 0;

        while ($retry < $maxRetries) {
            try {
                // Use Picsum Photos for placeholder images
                // Add random seed for variety
                $seed = rand(1, 10000);
                $url = "https://picsum.photos/seed/{$seed}/{$width}/{$height}";

                // Create context with timeout
                $context = stream_context_create([
                    'http' => [
                        'timeout' => 10,
                        'user_agent' => 'Mozilla/5.0 (compatible; TechPost/1.0)',
                    ],
                ]);

                // Download image
                $imageContent = @file_get_contents($url, false, $context);

                if ($imageContent === false || strlen($imageContent) < 1000) {
                    $retry++;
                    if ($retry < $maxRetries) {
                        usleep(500000); // Wait 0.5 seconds before retry
                        continue;
                    }
                    $this->warn("Failed to download image after {$maxRetries} attempts: {$filename}");
                    return null;
                }

                // Save to storage
                $path = "{$directory}/{$filename}";
                Storage::disk('public')->put($path, $imageContent);

                // Return the public URL path
                return "storage/{$path}";
            } catch (\Exception $e) {
                $retry++;
                if ($retry >= $maxRetries) {
                    $this->warn("Error downloading image {$filename}: {$e->getMessage()}");
                    return null;
                }
                usleep(500000); // Wait 0.5 seconds before retry
            }
        }

        return null;
    }
}
