<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Run: php artisan db:seed
     */
    public function run(): void
    {
        // Hardcoded single admin user
        User::firstOrCreate(
            ['email' => 'admin@pasar.com'],
            [
                'name'     => 'Administrator',
                'password' => bcrypt('password123'),
            ]
        );

        $this->command->info('Admin user created: admin@pasar.com / password123');
    }
}
