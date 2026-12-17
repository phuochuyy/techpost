<?php

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

dataset('admin pages', [
    'dashboard' => ['admin.dashboard', 'admin.dashboard'],
    'article list' => ['admin.articles.index', 'admin.articles.index'],
    'article create form' => ['admin.articles.create', 'admin.articles.create'],
    'category list' => ['admin.categories.index', 'admin.categories.index'],
    'category create form' => ['admin.categories.create', 'admin.categories.create'],
]);

test('admins can open admin pages', function (string $route, string $view) {
    $admin = User::factory()->create()->assignRole('admin');

    $this->actingAs($admin)
        ->get(route($route))
        ->assertOk()
        ->assertViewIs($view);
})->with('admin pages');

test('regular users are forbidden from admin pages', function (string $route) {
    $user = User::factory()->create()->assignRole('user');

    $this->actingAs($user)
        ->get(route($route))
        ->assertForbidden();
})->with('admin pages');

test('guests are redirected from admin pages to login', function (string $route) {
    $this->get(route($route))->assertRedirect(route('login'));
})->with('admin pages');

test('admins can create a category', function () {
    $admin = User::factory()->create()->assignRole('admin');

    $this->actingAs($admin)
        ->post(route('admin.categories.store'), ['name' => 'Upgrade Notes'])
        ->assertSessionHasNoErrors();

    $this->assertDatabaseHas('categories', ['name' => 'Upgrade Notes', 'slug' => 'upgrade-notes']);
});
