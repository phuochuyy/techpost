<?php

use App\Models\Comment;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

test('users cannot edit or delete comments of other people', function (string $role) {
    $comment = Comment::factory()->approved()->create(['content' => 'Original text']);
    $this->actingAs(User::factory()->create()->assignRole($role));

    $this->patch(route('comments.update', [$comment->article, $comment]), ['content' => 'Changed text'])
        ->assertForbidden();
    $this->delete(route('comments.destroy', [$comment->article, $comment]))
        ->assertForbidden();

    expect($comment->refresh()->content)->toBe('Original text');
    $this->assertNotSoftDeleted($comment);
})->with(['user', 'author']);

test('users can edit and delete their own comments', function (string $role) {
    $user = User::factory()->create()->assignRole($role);
    $comment = Comment::factory()->approved()->for($user)->create();
    $this->actingAs($user);

    $this->patch(route('comments.update', [$comment->article, $comment]), ['content' => 'Changed text'])
        ->assertRedirect();
    expect($comment->refresh()->content)->toBe('Changed text');

    $this->delete(route('comments.destroy', [$comment->article, $comment]))->assertRedirect();
    $this->assertSoftDeleted($comment);
})->with(['user', 'author']);

test('editors can edit and delete any comment', function () {
    $comment = Comment::factory()->approved()->create();
    $this->actingAs(User::factory()->create()->assignRole('editor'));

    $this->patch(route('comments.update', [$comment->article, $comment]), ['content' => 'Changed text'])
        ->assertRedirect();
    $this->delete(route('comments.destroy', [$comment->article, $comment]))->assertRedirect();

    $this->assertSoftDeleted($comment);
});
