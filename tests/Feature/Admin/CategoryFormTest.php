<?php

use App\Models\Category;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
    $this->admin = User::factory()->create()->assignRole('admin');
});

test('a category cannot be its own parent', function () {
    $category = Category::factory()->create();

    $this->actingAs($this->admin)
        ->put(route('admin.categories.update', $category), ['name' => $category->name, 'parent_id' => $category->id])
        ->assertSessionHasErrors(['parent_id' => 'A category cannot be its own parent.']);
});

test('a category cannot be moved under one of its descendants', function () {
    $root = Category::factory()->create();
    $child = Category::factory()->create(['parent_id' => $root->id]);
    $grandchild = Category::factory()->create(['parent_id' => $child->id]);

    $this->actingAs($this->admin)
        ->put(route('admin.categories.update', $root), ['name' => $root->name, 'parent_id' => $grandchild->id])
        ->assertSessionHasErrors('parent_id');

    expect($root->refresh()->parent_id)->toBeNull();
});

test('a category can be moved under an unrelated category', function () {
    $category = Category::factory()->create();
    $other = Category::factory()->create();

    $this->actingAs($this->admin)
        ->put(route('admin.categories.update', $category), ['name' => $category->name, 'parent_id' => $other->id])
        ->assertSessionHasNoErrors();

    expect($category->refresh()->parent_id)->toBe($other->id);
});

test('a slug is generated without clashing with other categories', function () {
    Category::factory()->create(['slug' => 'web']);

    $this->actingAs($this->admin)
        ->post(route('admin.categories.store'), ['name' => 'Web'])
        ->assertSessionHasNoErrors();

    expect(Category::where('name', 'Web')->latest('id')->first()->slug)->toBe('web-1');
});
