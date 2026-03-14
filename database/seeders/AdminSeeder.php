<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $adminEmail = env('ADMIN_EMAIL', 'admin@sienative.co.id');
        $adminPassword = env('ADMIN_PASSWORD', 'password');

        // Delete existing admin to avoid conflicts
        DB::table('users')->where('email', $adminEmail)->delete();

        // Insert using raw DB query with password_hash to avoid model cast double-hashing
        DB::table('users')->insert([
            'name' => 'Admin Sienative',
            'email' => $adminEmail,
            'role' => 'admin',
            'password' => password_hash($adminPassword, PASSWORD_BCRYPT, ['cost' => 12]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
