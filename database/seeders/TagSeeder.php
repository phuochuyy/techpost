<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Predefined popular tags for tech magazine
        $tags = [
            'Laravel', 'React', 'Vue.js', 'Angular', 'Node.js',
            'Python', 'JavaScript', 'TypeScript', 'PHP', 'Java',
            'Docker', 'Kubernetes', 'AWS', 'Azure', 'GCP',
            'AI', 'Machine Learning', 'Deep Learning', 'Neural Networks',
            'Blockchain', 'Bitcoin', 'Ethereum', 'Cryptocurrency',
            'Mobile App', 'iOS', 'Android', 'Flutter', 'React Native',
            'Web Design', 'UI/UX', 'Frontend', 'Backend', 'Full Stack',
            'DevOps', 'CI/CD', 'Git', 'GitHub', 'GitLab',
            'Security', 'Cybersecurity', 'Encryption', 'Authentication',
            'Database', 'MySQL', 'PostgreSQL', 'MongoDB', 'Redis',
            'API', 'REST', 'GraphQL', 'Microservices',
            'Cloud', 'Serverless', 'Edge Computing',
            'Startup', 'Innovation', 'Tech News', 'Tutorial',
        ];

        // Create predefined tags
        foreach ($tags as $tagName) {
            Tag::firstOrCreate(
                ['slug' => Str::slug($tagName)],
                ['name' => $tagName]
            );
        }

        // Create additional random tags to reach 20-30 total
        $currentCount = Tag::count();
        $targetCount = rand(20, 30);
        $remaining = max(0, $targetCount - $currentCount);

        if ($remaining > 0) {
            Tag::factory($remaining)->create();
        }
    }
}
