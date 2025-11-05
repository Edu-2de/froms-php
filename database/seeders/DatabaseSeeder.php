<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Admin;
use App\Models\NotificationEmail;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Create a simple admin (credentials from env or defaults)
        Admin::firstOrCreate(
            ['username' => env('ADMIN_USER', 'admin')],
            ['password' => Hash::make(env('ADMIN_PASS', 'changeme'))]
        );

        NotificationEmail::firstOrCreate(['email' => env('NOTIFY_EMAIL', 'exemplo@sehab.rs.gov.br')], ['name' => 'SEHAB']);
    }
}
