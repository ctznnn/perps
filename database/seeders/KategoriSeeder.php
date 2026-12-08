<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = [
            'Fiksi',
            'Non-Fiksi',
            'Sains & Teknologi',
            'Sejarah',
            'Biografi',
            'Anak & Remaja',
            'Komik & Novel Grafis',
            'Pengembangan Diri',
            'Bisnis & Ekonomi',
            'Pendidikan',
        ];

        foreach ($kategori as $nama) {
            Kategori::updateOrCreate(
                ['slug' => Str::slug($nama)],
                ['nama' => $nama]
            );
        }
    }
}
