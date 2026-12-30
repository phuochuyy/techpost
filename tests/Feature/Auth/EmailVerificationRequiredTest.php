<?php

use App\Models\Article;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Notification;

test('registering sends a verification email', function () {
    $this->seed(RolePermissionSeeder::class);
    Notification::fake();

    $this->post(route('register.store'), [
        'name' => 'New User',
        'email' => 'new@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    Notification::assertSentTo(User::firstWhere('email', 'new@example.com'), VerifyEmail::class);
});

test('unverified users must verify their email first', function () {
    $user = User::factory()->unverified()->create();
    $article = Article::factory()->published()->create();
    $this->actingAs($user);

    $this->get(route('dashboard'))->assertRedirect(route('verification.notice'));
    $this->get(route('user-password.edit'))->assertRedirect(route('verification.notice'));
    $this->post(route('comments.store', $article), ['content' => 'Hello there'])
        ->assertRedirect(route('verification.notice'));

    expect($article->comments()->count())->toBe(0);
});

test('unverified users can still edit their profile to fix their email', function () {
    $this->actingAs(User::factory()->unverified()->create())
        ->get(route('profile.edit'))
        ->assertOk();
});

test('changing the email address sends a new verification email', function () {
    Notification::fake();
    $user = User::factory()->create();

    $this->actingAs($user)
        ->patch(route('profile.update'), ['name' => $user->name, 'email' => 'changed@example.com'])
        ->assertSessionHasNoErrors();

    expect($user->refresh()->hasVerifiedEmail())->toBeFalse();
    Notification::assertSentTo($user, VerifyEmail::class);
});

test('saving the profile without changing the email keeps it verified', function () {
    Notification::fake();
    $user = User::factory()->create();

    $this->actingAs($user)->patch(route('profile.update'), ['name' => 'New Name', 'email' => $user->email]);

    expect($user->refresh()->hasVerifiedEmail())->toBeTrue();
    Notification::assertNothingSent();
});
