<?php

use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

test('the admin dashboard shows counts and pending comments', function () {
    $this->seed(RolePermissionSeeder::class);
    $article = Article::factory()->published()->create();
    Article::factory()->published()->create();
    Article::factory()->create(['status' => 'draft']);
    Comment::factory()->approved()->for($article)->create();
    $pending = Comment::factory()->pending()->for($article)->create(['content' => 'Waiting for a moderator']);

    $this->actingAs(User::factory()->create()->assignRole('admin'))
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertViewHas('stats', [
            'articles' => 3,
            'published' => 2,
            'comments' => 2,
            'pending' => 1,
        ])
        ->assertSee($pending->content);
});
