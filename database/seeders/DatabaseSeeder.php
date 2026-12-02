<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    private const INSECURE_PASSWORDS = ['', 'changeme123', 'password', 'admin', 'admin123'];

    public function run(): void
    {
        // Owner account — the password is auto-hashed by the User model's cast.
        // Read through config() so the values survive `php artisan config:cache`,
        // which stops Laravel from loading .env and makes env() return null.
        $defaultUsername = (string) (config('app.admin_default.username') ?: 'admin');
        $defaultPassword = config('app.admin_default.password');

        $isDevelopment = app()->environment('local', 'testing');

        if (!$isDevelopment && (!is_string($defaultPassword) || in_array($defaultPassword, self::INSECURE_PASSWORDS, true) || mb_strlen($defaultPassword) < 12)) {
            throw new \RuntimeException(
                'ADMIN_DEFAULT_PASSWORD wajib diisi dengan password kuat (minimal 12 karakter) sebelum menjalankan seeder di luar lingkungan local/testing. '
                . 'Jika config sudah di-cache, jalankan `php artisan config:clear` atau `php artisan config:cache` ulang setelah mengubah .env.'
            );
        }

        // Use firstOrCreate so re-running the seeder never resets an existing owner's password.
        User::firstOrCreate(['username' => $defaultUsername], [
            'full_name' => 'Staff IT',
            'username' => $defaultUsername,
            'password' => $isDevelopment && !$defaultPassword ? 'changeme123' : $defaultPassword,
            'role' => 'owner',
        ]);
    }
}
