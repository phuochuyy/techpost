<?php

use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
    $this->admin = User::factory()->create()->assignRole('admin');
});

test('admins can open the comment list', function () {
    $comment = Comment::factory()->pending()->create();

    $this->actingAs($this->admin)
        ->get(route('admin.comments.index'))
        ->assertOk()
        ->assertViewIs('admin.comments.index')
        ->assertSee($comment->content)
        ->assertSee($comment->article->title);
});

test('the comment list can be filtered by status', function (string $status, string $shown, string $hidden) {
    Comment::factory()->approved()->create(['content' => 'An approved comment']);
    Comment::factory()->pending()->create(['content' => 'A pending comment']);

    $this->actingAs($this->admin)
        ->get(route('admin.comments.index', ['status' => $status]))
        ->assertOk()
        ->assertSee($shown)
        ->assertDontSee($hidden);
})->with([
    'pending' => ['pending', 'A pending comment', 'An approved comment'],
    'approved' => ['approved', 'An approved comment', 'A pending comment'],
]);

test('an empty filter shows every comment', function () {
    Comment::factory()->approved()->create(['content' => 'An approved comment']);
    Comment::factory()->pending()->create(['content' => 'A pending comment']);

    $this->actingAs($this->admin)
        ->get(route('admin.comments.index').'?search=&status=')
        ->assertOk()
        ->assertSee('An approved comment')
        ->assertSee('A pending comment');
});

test('the comment list can be searched by content or author', function (string $search) {
    $author = User::factory()->create(['name' => 'Grace Hopper']);
    Comment::factory()->for($author)->create(['content' => 'Compilers are great']);
    Comment::factory()->create(['content' => 'Something unrelated']);

    $this->actingAs($this->admin)
        ->get(route('admin.comments.index', ['search' => $search]))
        ->assertSee('Compilers are great')
        ->assertDontSee('Something unrelated');
})->with(['compilers', 'hopper']);

test('the comment list can be limited to one article', function () {
    $comment = Comment::factory()->create(['content' => 'On this article']);
    Comment::factory()->create(['content' => 'On another article']);

    $this->actingAs($this->admin)
        ->get(route('admin.comments.index', ['article_id' => $comment->article_id]))
        ->assertSee('On this article')
        ->assertDontSee('On another article');
});

test('the filter is kept across pages', function () {
    Comment::factory()->count(21)->pending()->for(Article::factory())->for($this->admin)->create();

    $this->actingAs($this->admin)
        ->get(route('admin.comments.index', ['status' => 'pending']))
        ->assertSee('status=pending&amp;page=2', false);
});

test('comments on deleted articles do not break the list', function () {
    $comment = Comment::factory()->create();
    $comment->article->delete();

    $this->actingAs($this->admin)
        ->get(route('admin.comments.index'))
        ->assertOk()
        ->assertSee($comment->content);
});

test('admins can approve, unapprove and delete comments', function () {
    $comment = Comment::factory()->pending()->create();
    $this->actingAs($this->admin)->from(route('admin.comments.index'));

    $this->post(route('admin.comments.approve', $comment))->assertRedirect(route('admin.comments.index'));
    expect($comment->refresh()->is_approved)->toBeTrue();

    $this->post(route('admin.comments.reject', $comment))->assertRedirect(route('admin.comments.index'));
    expect($comment->refresh()->is_approved)->toBeFalse();

    $this->delete(route('admin.comments.destroy', $comment))->assertRedirect(route('admin.comments.index'));
    $this->assertSoftDeleted($comment);
});

test('regular users cannot moderate comments', function () {
    $comment = Comment::factory()->pending()->create();
    $this->actingAs(User::factory()->create()->assignRole('user'));

    $this->get(route('admin.comments.index'))->assertForbidden();
    $this->post(route('admin.comments.approve', $comment))->assertForbidden();
    $this->delete(route('admin.comments.destroy', $comment))->assertForbidden();
});
