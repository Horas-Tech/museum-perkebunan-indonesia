<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\CollectionCategory;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Owner account — password auto-hashed by User model's 'hashed' cast
        User::create([
            'full_name' => 'Staff IT',
            'username' => env('ADMIN_DEFAULT_USERNAME', 'admin'),
            'password' => env('ADMIN_DEFAULT_PASSWORD', 'changeme123'),
            'role' => 'owner',
        ]);

        // Default collection categories
        $categories = [
            'Peralatan Dapur',
            'Peralatan Pertanian',
            'Peralatan Kantor',
            'Peralatan Rumah Tangga',
            'Dokumen Sejarah',
            'Foto Sejarah',
        ];

        foreach ($categories as $cat) {
            CollectionCategory::create(['name' => $cat]);
        }
    }
}
