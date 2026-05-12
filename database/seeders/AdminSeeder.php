<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $name = env('ADMIN_NAME', 'Sienative Admin');
        $email = env('ADMIN_EMAIL', 'super.access.sdi@gmail.com');
        $password = env('ADMIN_PASSWORD', 'Sienative123!');

        // Cek apakah user sudah ada berdasarkan email
        $user = User::where('email', $email)->first();

        if (!$user) {
            User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($password),
                'role' => 'admin',
            ]);
            $this->command->info("Admin user '{$email}' created successfully.");
        } else {
            // Update password jika sudah ada (opsional, untuk memastikan sinkron dengan .env)
            $user->update([
                'name' => $name,
                'password' => Hash::make($password),
                'role' => 'admin',
            ]);
            $this->command->info("Admin user '{$email}' updated successfully.");
        }
    }
}
