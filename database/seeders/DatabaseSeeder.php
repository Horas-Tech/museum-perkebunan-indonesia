<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Owner account — the password is auto-hashed by the User model's cast.
        // Use firstOrCreate so re-running the seeder never resets an existing owner's password.
        $defaultUsername = env('ADMIN_DEFAULT_USERNAME', 'admin');
        $defaultPassword = env('ADMIN_DEFAULT_PASSWORD', 'changeme123');

        if (app()->isProduction() && ($defaultPassword === '' || $defaultPassword === 'changeme123')) {
            throw new \RuntimeException('ADMIN_DEFAULT_PASSWORD wajib diubah dari nilai default sebelum menjalankan seeder di production.');
        }

        User::firstOrCreate(['username' => $defaultUsername], [
            'full_name' => 'Staff IT',
            'username' => $defaultUsername,
            'password' => $defaultPassword,
            'role' => 'owner',
        ]);
    }
}
