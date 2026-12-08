<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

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
            'name' => 'admin',
            'password' => bcrypt('admin123'),
            'email' => 'admin@gmail.com',
            'role' => 'admin',
        ]);

         $this->call([
            KategoriSeeder::class,   // 1. kategori dulu
            RakSeeder::class,        // 2. rak
            BukuSeeder::class,       // 3. buku (butuh kategori + rak)
        ]);
    }
}
