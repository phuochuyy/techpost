<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // Article permissions
            'view articles',
            'create articles',
            'edit articles',
            'delete articles',
            'publish articles',
            'unpublish articles',

            // Category permissions
            'view categories',
            'create categories',
            'edit categories',
            'delete categories',

            // Tag permissions
            'view tags',
            'create tags',
            'edit tags',
            'delete tags',

            // Comment permissions
            'view comments',
            'create comments',
            'edit comments',
            'delete comments',
            'approve comments',
            'reject comments',

            // User management permissions
            'view users',
            'create users',
            'edit users',
            'delete users',
            'assign roles',

            // Admin permissions
            'access admin panel',
            'manage settings',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $editorRole = Role::firstOrCreate(['name' => 'editor']);
        $authorRole = Role::firstOrCreate(['name' => 'author']);
        $userRole = Role::firstOrCreate(['name' => 'user']);

        // Assign permissions to roles. The "edit comments" and "delete comments"
        // permissions apply to every comment, so only admins and editors get them.
        // Other users can manage their own comments through CommentPolicy.

        // Admin: All permissions
        $adminRole->syncPermissions(Permission::all());

        // Editor: Manage articles, categories, tags, comments
        $editorRole->syncPermissions([
            'view articles',
            'create articles',
            'edit articles',
            'delete articles',
            'publish articles',
            'unpublish articles',
            'view categories',
            'create categories',
            'edit categories',
            'delete categories',
            'view tags',
            'create tags',
            'edit tags',
            'delete tags',
            'view comments',
            'edit comments',
            'delete comments',
            'approve comments',
            'reject comments',
            'access admin panel',
        ]);

        // Author: Create and edit own articles, create comments
        $authorRole->syncPermissions([
            'view articles',
            'create articles',
            'edit articles',
            'view categories',
            'view tags',
            'create tags',
            'view comments',
            'create comments',
        ]);

        // User: View articles, create comments
        $userRole->syncPermissions([
            'view articles',
            'view categories',
            'view tags',
            'view comments',
            'create comments',
        ]);

        $this->command->info('Roles and permissions created successfully!');
        $this->command->info('Roles: admin, editor, author, user');
    }
}
