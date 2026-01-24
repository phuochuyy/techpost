<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('Seeding database...');
        $this->command->newLine();

        // Seed roles and permissions first
        $this->command->info('Seeding roles and permissions...');
        $this->call(RolePermissionSeeder::class);
        $this->command->newLine();

        // Create admin user
        $this->command->info('Creating admin user...');
        $admin = User::firstOrCreate(
            ['email' => 'admin@techpost.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $admin->assignRole('admin');
        $this->command->info("Admin user created: {$admin->email} / password");

        // Create test user
        $this->command->info('Creating test user...');
        $testUser = User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $testUser->assignRole('user');
        $this->command->info("Test user created: {$testUser->email} / password");

        // Create additional users (authors)
        $this->command->info('Creating author users...');
        $authors = User::factory(8)->create();
        foreach ($authors as $author) {
            $author->assignRole('author');
        }
        $this->command->info("Created {$authors->count()} author users");
        $this->command->newLine();

        // Seed categories
        $this->command->info('Seeding categories...');
        $this->call(CategorySeeder::class);
        $this->command->newLine();

        // Seed tags
        $this->command->info('Seeding tags...');
        $this->call(TagSeeder::class);
        $this->command->newLine();

        // Seed articles
        $this->command->info('Seeding articles...');
        $this->call(ArticleSeeder::class);
        $this->command->newLine();

        // Seed comments
        $this->command->info('Seeding comments...');
        $this->call(CommentSeeder::class);
        $this->command->newLine();

        $this->command->info('Database seeding completed!');
        $this->command->newLine();
        $this->command->info('Login credentials:');
        $this->command->info('  Admin: admin@techpost.com / password');
        $this->command->info('  Test:  test@example.com / password');
    }
}
