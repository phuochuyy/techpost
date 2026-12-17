<?php

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
    $this->actingAs(User::factory()->create()->assignRole('admin'));
});

test('empty article filters show every article', function () {
    Article::factory()->published()->create(['title' => 'A published article']);
    Article::factory()->draft()->create(['title' => 'A draft article']);

    $this->get(route('admin.articles.index').'?search=&status=&category_id=')
        ->assertSee('A published article')
        ->assertSee('A draft article');
});

test('empty category filters show every category', function () {
    Category::factory()->create(['name' => 'Active category', 'is_active' => true]);
    Category::factory()->create(['name' => 'Inactive category', 'is_active' => false]);

    $this->get(route('admin.categories.index').'?search=&is_active=')
        ->assertSee('Active category')
        ->assertSee('Inactive category');
});
