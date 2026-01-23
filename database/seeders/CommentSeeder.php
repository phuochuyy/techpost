<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Database\Seeder;

class CommentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get existing articles and users
        $articles = Article::where('status', 'published')->get();
        $users = User::all();

        if ($articles->isEmpty() || $users->isEmpty()) {
            $this->command->warn('Please run ArticleSeeder and create users first!');
            return;
        }

        // Create 200-300 comments
        $commentCount = rand(200, 300);
        $this->command->info("Creating {$commentCount} comments...");

        $comments = [];
        $topLevelComments = 0;
        $replyComments = 0;

        // Create top-level comments (70% of total)
        $topLevelCount = (int) ($commentCount * 0.7);

        for ($i = 0; $i < $topLevelCount; $i++) {
            $article = $articles->random();
            $user = $users->random();

            $comment = Comment::factory()->create([
                'article_id' => $article->id,
                'user_id' => $user->id,
                'parent_id' => null,
                'is_approved' => fake()->boolean(80), // 80% approved
            ]);

            $comments[] = $comment;
            $topLevelComments++;
        }

        // Create reply comments (30% of total)
        $replyCount = $commentCount - $topLevelCount;

        for ($i = 0; $i < $replyCount && !empty($comments); $i++) {
            $parentComment = $comments[array_rand($comments)];
            $user = $users->random();

            $reply = Comment::factory()->create([
                'article_id' => $parentComment->article_id,
                'user_id' => $user->id,
                'parent_id' => $parentComment->id,
                'is_approved' => fake()->boolean(85), // 85% approved for replies
            ]);

            $comments[] = $reply;
            $replyComments++;
        }

        $this->command->info("Created {$commentCount} comments");
        $this->command->info("  - Top-level: {$topLevelComments}");
        $this->command->info("  - Replies: {$replyComments}");
        $this->command->info("  - Approved: " . Comment::where('is_approved', true)->count());
        $this->command->info("  - Pending: " . Comment::where('is_approved', false)->count());
    }
}
