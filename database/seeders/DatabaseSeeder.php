<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin; // use Admin model
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create default admin user
        Admin::create([
            'email' => 'admin@example.com',
            'password' => Hash::make('admin123'), // default password
        ]);
    }
}
