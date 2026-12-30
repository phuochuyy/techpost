<?php

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

function runUserRoleMigration(): void
{
    (require database_path('migrations/2026_12_30_084500_assign_user_role_to_users_without_roles.php'))->up();
}

test('accounts without a role get the user role and can comment', function () {
    $this->seed(RolePermissionSeeder::class);
    $users = User::factory(2)->create();

    expect($users->first()->can('create comments'))->toBeFalse();

    runUserRoleMigration();

    foreach ($users as $user) {
        expect($user->fresh()->getRoleNames()->all())->toBe(['user'])
            ->and($user->fresh()->can('create comments'))->toBeTrue();
    }
});

test('accounts that already have a role are left alone', function (string $role) {
    $this->seed(RolePermissionSeeder::class);
    $user = User::factory()->create()->assignRole($role);
    User::factory()->create();

    runUserRoleMigration();

    expect($user->fresh()->getRoleNames()->all())->toBe([$role]);
})->with(['admin', 'editor', 'author', 'user']);

test('running it twice changes nothing', function () {
    $this->seed(RolePermissionSeeder::class);
    $user = User::factory()->create();

    runUserRoleMigration();
    runUserRoleMigration();

    expect($user->fresh()->getRoleNames()->all())->toBe(['user']);
});

test('it does nothing when there are no accounts', function () {
    runUserRoleMigration();

    $this->assertDatabaseEmpty('model_has_roles');
});

test('it fails when accounts need the role but it does not exist', function () {
    User::factory()->create();

    runUserRoleMigration();
})->throws(RuntimeException::class, 'RolePermissionSeeder');
