<?php

namespace Database\Seeders;

use App\Models\Rak;
use Illuminate\Database\Seeder;

class RakSeeder extends Seeder
{
    public function run(): void
    {
        $rak = [
            ['kode' => 'A-01', 'nama' => 'Rak Fiksi Lantai 1',             'lokasi' => 'Lantai 1 - Sayap Kiri'],
            ['kode' => 'A-02', 'nama' => 'Rak Non-Fiksi Lantai 1',         'lokasi' => 'Lantai 1 - Sayap Kanan'],
            ['kode' => 'B-01', 'nama' => 'Rak Sains & Teknologi',          'lokasi' => 'Lantai 2 - Sayap Kiri'],
            ['kode' => 'B-02', 'nama' => 'Rak Sejarah & Biografi',         'lokasi' => 'Lantai 2 - Sayap Kanan'],
            ['kode' => 'C-01', 'nama' => 'Rak Anak & Remaja',              'lokasi' => 'Lantai 3 - Area Anak'],
            ['kode' => 'C-02', 'nama' => 'Rak Komik & Novel Grafis',       'lokasi' => 'Lantai 3 - Sayap Kanan'],
            ['kode' => 'D-01', 'nama' => 'Rak Pengembangan Diri & Bisnis', 'lokasi' => 'Lantai 4'],
            ['kode' => 'D-02', 'nama' => 'Rak Pendidikan & Referensi',     'lokasi' => 'Lantai 4 - Sayap Kanan'],
        ];

        foreach ($rak as $r) {
            Rak::updateOrCreate(['kode' => $r['kode']], $r);
        }
    }
}
