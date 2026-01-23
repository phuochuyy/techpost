<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(rand(4, 8));
        $slug = Str::slug($title);
        $excerpt = fake()->optional(0.9)->paragraph(rand(2, 4));
        $content = $this->generateArticleContent();
        $status = fake()->randomElement(['draft', 'published', 'archived']);
        $publishedAt = $status === 'published' 
            ? fake()->dateTimeBetween('-6 months', 'now')
            : null;

        return [
            'title' => $title,
            'slug' => $slug,
            'excerpt' => $excerpt,
            'content' => $content,
            'featured_image' => fake()->optional(0.7)->imageUrl(1200, 675, 'technology'),
            'category_id' => Category::factory(),
            'author_id' => User::factory(),
            'status' => $status,
            'published_at' => $publishedAt,
            'views_count' => $status === 'published' ? fake()->numberBetween(0, 10000) : 0,
            'likes_count' => $status === 'published' ? fake()->numberBetween(0, 500) : 0,
            'meta_title' => fake()->optional(0.6)->sentence(),
            'meta_description' => fake()->optional(0.6)->paragraph(),
        ];
    }

    /**
     * Generate realistic article content.
     */
    protected function generateArticleContent(): string
    {
        $paragraphs = [];
        $numParagraphs = rand(5, 12);

        for ($i = 0; $i < $numParagraphs; $i++) {
            $paragraphs[] = '<p>' . fake()->paragraph(rand(3, 8)) . '</p>';
        }

        // Add some headings
        if (rand(0, 1)) {
            $paragraphs[rand(1, count($paragraphs) - 1)] = '<h2>' . fake()->sentence(rand(3, 6)) . '</h2>';
        }

        return implode("\n\n", $paragraphs);
    }

    /**
     * Indicate that the article should be published.
     */
    public function published(): static
    {
        return $this->state(function (array $attributes) {
            $publishedAt = fake()->dateTimeBetween('-6 months', 'now');
            
            return [
                'status' => 'published',
                'published_at' => $publishedAt,
                'views_count' => fake()->numberBetween(10, 10000),
                'likes_count' => fake()->numberBetween(0, 500),
            ];
        });
    }

    /**
     * Indicate that the article should be a draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'draft',
            'published_at' => null,
            'views_count' => 0,
            'likes_count' => 0,
        ]);
    }

    /**
     * Indicate that the article should be archived.
     */
    public function archived(): static
    {
        return $this->state(function (array $attributes) {
            $publishedAt = fake()->dateTimeBetween('-12 months', '-3 months');
            
            return [
                'status' => 'archived',
                'published_at' => $publishedAt,
            ];
        });
    }
}
