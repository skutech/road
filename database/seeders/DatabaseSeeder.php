<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            CategorySeeder::class,
        ]);

        // Create default admin user
        $admin = \App\Models\User::create([
            'name' => 'Admin User',
            'email' => 'admin@roadreport.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role_id' => 1, // Admin role
            'phone' => '1234567890',
        ]);

        // Create default staff user
        \App\Models\User::create([
            'name' => 'Staff User',
            'email' => 'staff@roadreport.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role_id' => 2, // Staff role
            'phone' => '0987654321',
        ]);

        $this->call([
            ReportSeeder::class,
        ]);
    }
}
