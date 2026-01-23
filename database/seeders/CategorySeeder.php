<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Predefined categories for tech magazine
        $categories = [
            [
                'name' => 'Technology',
                'slug' => 'technology',
                'description' => 'Latest technology news and trends',
                'order' => 1,
            ],
            [
                'name' => 'Software',
                'slug' => 'software',
                'description' => 'Applications, software and development tools',
                'order' => 2,
            ],
            [
                'name' => 'Programming',
                'slug' => 'programming',
                'description' => 'Programming tutorials and knowledge',
                'order' => 3,
            ],
            [
                'name' => 'AI & Machine Learning',
                'slug' => 'ai-machine-learning',
                'description' => 'Artificial intelligence and machine learning',
                'order' => 4,
            ],
            [
                'name' => 'Mobile',
                'slug' => 'mobile',
                'description' => 'Smartphones and mobile applications',
                'order' => 5,
            ],
            [
                'name' => 'Web Development',
                'slug' => 'web-development',
                'description' => 'Web development and frontend/backend',
                'order' => 6,
            ],
            [
                'name' => 'Security',
                'slug' => 'security',
                'description' => 'Information security and cybersecurity',
                'order' => 7,
            ],
            [
                'name' => 'Cloud Computing',
                'slug' => 'cloud-computing',
                'description' => 'Cloud computing and infrastructure',
                'order' => 8,
            ],
            [
                'name' => 'DevOps',
                'slug' => 'devops',
                'description' => 'DevOps, CI/CD and automation',
                'order' => 9,
            ],
            [
                'name' => 'Gadgets',
                'slug' => 'gadgets',
                'description' => 'Electronic devices and new technology',
                'order' => 10,
            ],
            [
                'name' => 'Startup',
                'slug' => 'startup',
                'description' => 'Startups and startup technology',
                'order' => 11,
            ],
            [
                'name' => 'Blockchain',
                'slug' => 'blockchain',
                'description' => 'Blockchain, cryptocurrency and Web3',
                'order' => 12,
            ],
        ];

        // Create main categories
        $createdCategories = [];
        foreach ($categories as $categoryData) {
            $category = Category::firstOrCreate(
                ['slug' => $categoryData['slug']],
                $categoryData
            );
            $createdCategories[] = $category;
        }

        // Create some subcategories (child categories)
        $subcategories = [
            ['parent' => 'Programming', 'name' => 'JavaScript', 'slug' => 'javascript'],
            ['parent' => 'Programming', 'name' => 'Python', 'slug' => 'python'],
            ['parent' => 'Programming', 'name' => 'PHP', 'slug' => 'php'],
            ['parent' => 'Web Development', 'name' => 'React', 'slug' => 'react'],
            ['parent' => 'Web Development', 'name' => 'Vue.js', 'slug' => 'vuejs'],
            ['parent' => 'Mobile', 'name' => 'iOS', 'slug' => 'ios'],
            ['parent' => 'Mobile', 'name' => 'Android', 'slug' => 'android'],
        ];

        foreach ($subcategories as $subData) {
            $parent = collect($createdCategories)->firstWhere('name', $subData['parent']);
            if ($parent) {
                Category::firstOrCreate(
                    ['slug' => $subData['slug']],
                    [
                        'name' => $subData['name'],
                        'description' => fake()->optional(0.7)->sentence(),
                        'parent_id' => $parent->id,
                        'order' => 0,
                        'is_active' => true,
                    ]
                );
            }
        }

        // Create additional random categories if needed
        $remaining = 15 - count($createdCategories) - count($subcategories);
        if ($remaining > 0) {
            Category::factory($remaining)->create();
        }
    }
}
