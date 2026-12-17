<?php

use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
    $this->user = User::factory()->create()->assignRole('user');
});

test('a reply must belong to the same article', function () {
    $article = Article::factory()->published()->create();
    $otherComment = Comment::factory()->create();

    $this->actingAs($this->user)
        ->post(route('comments.store', $article), ['content' => 'A reply', 'parent_id' => $otherComment->id])
        ->assertSessionHasErrors(['parent_id' => 'The parent comment does not belong to this article.']);
});

test('a reply to a comment on the same article is saved', function () {
    $parent = Comment::factory()->approved()->create();

    $this->actingAs($this->user)
        ->post(route('comments.store', $parent->article), ['content' => 'A reply', 'parent_id' => $parent->id])
        ->assertSessionHasNoErrors();

    expect($parent->replies()->count())->toBe(1);
});

test('a comment cannot be edited through another article', function () {
    $comment = Comment::factory()->create(['user_id' => $this->user->id]);
    $otherArticle = Article::factory()->published()->create();

    $this->actingAs($this->user)
        ->patch(route('comments.update', [$otherArticle, $comment]), ['content' => 'Changed'])
        ->assertNotFound();
});

test('users can edit their own replies', function () {
    $reply = Comment::factory()->create([
        'user_id' => $this->user->id,
        'parent_id' => Comment::factory(),
    ]);
    $reply->update(['article_id' => $reply->parent->article_id]);

    $this->actingAs($this->user)
        ->patch(route('comments.update', [$reply->article, $reply]), ['content' => 'Changed reply'])
        ->assertSessionHasNoErrors();

    expect($reply->refresh()->content)->toBe('Changed reply');
});
