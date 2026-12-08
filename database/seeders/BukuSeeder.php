<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Rak;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        // pastikan kategori & rak sudah ada
        $kategori = Kategori::pluck('id', 'slug');
        $rak      = Rak::pluck('id', 'kode');

        $buku = [
            // ===== BUKU PILIHAN (FEATURED) =====
            [
                'is_featured'      => true,
                'category_slug'    => 'fiksi',
                'shelf_kode'       => 'A-01',
                'isbn'             => '9786020332953',
                'title'            => 'Laskar Pelangi',
                'author'           => 'Andrea Hirata',
                'publisher'        => 'Bentang Pustaka',
                'publication_year' => 2005,
                'description'      => 'Kisah sepuluh anak Belitung yang berjuang meraih pendidikan di tengah keterbatasan. Novel inspiratif tentang persahabatan, mimpi, dan kegigihan.',
                'cover'            => null,
                'language'         => 'Indonesia',
                'pages'            => 529,
                'stock'            => 5,
                'available_stock'  => 5,
                'status'           => 'available',
            ],

            // ===== BUKU LAINNYA =====
            [
                'category_slug'    => 'fiksi',
                'shelf_kode'       => 'A-01',
                'isbn'             => '9789793062792',
                'title'            => 'Bumi Manusia',
                'author'           => 'Pramoedya Ananta Toer',
                'publisher'        => 'Lentera Dipantara',
                'publication_year' => 1980,
                'description'      => 'Kisah Minke di akhir era kolonial Hindia Belanda, pergulatan identitas dan cinta.',
                'language'         => 'Indonesia',
                'pages'            => 535,
                'stock'            => 3,
                'available_stock'  => 3,
                'status'           => 'available',
            ],
            [
                'category_slug'    => 'sains-teknologi',
                'shelf_kode'       => 'B-01',
                'isbn'             => '9786020633173',
                'title'            => 'Sapiens: Riwayat Singkat Umat Manusia',
                'author'           => 'Yuval Noah Harari',
                'publisher'        => 'Kepustakaan Populer Gramedia',
                'publication_year' => 2017,
                'description'      => 'Perjalanan umat manusia dari zaman batu hingga era teknologi modern.',
                'language'         => 'Indonesia',
                'pages'            => 528,
                'stock'            => 4,
                'available_stock'  => 2,
                'status'           => 'available',
            ],
            [
                'category_slug'    => 'sejarah',
                'shelf_kode'       => 'B-02',
                'isbn'             => '9789799107428',
                'title'            => 'Sejarah Indonesia Modern',
                'author'           => 'M.C. Ricklefs',
                'publisher'        => 'Serambi',
                'publication_year' => 2008,
                'description'      => 'Rekonstruksi sejarah Indonesia dari abad ke-13 hingga reformasi.',
                'language'         => 'Indonesia',
                'pages'            => 720,
                'stock'            => 2,
                'available_stock'  => 0,
                'status'           => 'available',
            ],
            [
                'category_slug'    => 'anak-remaja',
                'shelf_kode'       => 'C-01',
                'isbn'             => '9786020324781',
                'title'            => 'Petualangan Si Kancil',
                'author'           => 'Tim Penulis',
                'publisher'        => 'Erlangga for Kids',
                'publication_year' => 2019,
                'description'      => 'Kumpulan cerita rakyat Nusantara untuk anak-anak.',
                'language'         => 'Indonesia',
                'pages'            => 120,
                'stock'            => 10,
                'available_stock'  => 8,
                'status'           => 'available',
            ],
            [
                'category_slug'    => 'komik-novel-grafis',
                'shelf_kode'       => 'C-02',
                'isbn'             => '9786230023456',
                'title'            => 'One Piece Vol. 1',
                'author'           => 'Eiichiro Oda',
                'publisher'        => 'Elex Media Komputindo',
                'publication_year' => 2020,
                'description'      => 'Awal petualangan Monkey D. Luffy mencari harta karun legendaris.',
                'language'         => 'Indonesia',
                'pages'            => 208,
                'stock'            => 6,
                'available_stock'  => 6,
                'status'           => 'available',
            ],
            [
                'category_slug'    => 'pengembangan-diri',
                'shelf_kode'       => 'D-01',
                'isbn'             => '9786020333999',
                'title'            => 'Atomic Habits',
                'author'           => 'James Clear',
                'publisher'        => 'Gramedia Pustaka Utama',
                'publication_year' => 2019,
                'description'      => 'Cara membangun kebiasaan baik dan menghilangkan kebiasaan buruk.',
                'language'         => 'Indonesia',
                'pages'            => 340,
                'stock'            => 7,
                'available_stock'  => 5,
                'status'           => 'available',
            ],
            [
                'category_slug'    => 'bisnis-ekonomi',
                'shelf_kode'       => 'D-01',
                'isbn'             => '9786020631254',
                'title'            => 'Rich Dad Poor Dad',
                'author'           => 'Robert T. Kiyosaki',
                'publisher'        => 'Gramedia Pustaka Utama',
                'publication_year' => 2020,
                'description'      => 'Pelajaran finansial dari dua sosok ayah dengan pola pikir berbeda.',
                'language'         => 'Indonesia',
                'pages'            => 256,
                'stock'            => 4,
                'available_stock'  => 3,
                'status'           => 'available',
            ],
            [
                'category_slug'    => 'pendidikan',
                'shelf_kode'       => 'D-02',
                'isbn'             => '9786024341234',
                'title'            => 'Filosofi Teras',
                'author'           => 'Henry Manampiring',
                'publisher'        => 'Kompas',
                'publication_year' => 2018,
                'description'      => 'Pengantar filsafat Stoa untuk kehidupan modern yang lebih tenang.',
                'language'         => 'Indonesia',
                'pages'            => 320,
                'stock'            => 5,
                'available_stock'  => 4,
                'status'           => 'available',
            ],
            [
                'category_slug'    => 'biografi',
                'shelf_kode'       => 'B-02',
                'isbn'             => '9786020633005',
                'title'            => 'Soekarno: Biografi Politik',
                'author'           => 'John D. Legge',
                'publisher'        => 'Sinar Harapan',
                'publication_year' => 2011,
                'description'      => 'Biografi politik sang proklamator Indonesia.',
                'language'         => 'Indonesia',
                'pages'            => 480,
                'stock'            => 2,
                'available_stock'  => 2,
                'status'           => 'available',
            ],
        ];

        foreach ($buku as $item) {
            $data = [
                'category_id'      => $kategori[$item['category_slug']] ?? Kategori::first()->id,
                'shelf_id'         => $rak[$item['shelf_kode']]        ?? Rak::first()->id,
                'isbn'             => $item['isbn'],
                'title'            => $item['title'],
                'slug'             => Str::slug($item['title']) . '-' . Str::random(5),
                'author'           => $item['author'],
                'publisher'        => $item['publisher'],
                'publication_year' => $item['publication_year'] ?? null,
                'description'      => $item['description'] ?? null,
                'cover'            => $item['cover'] ?? null,
                'language'         => $item['language'] ?? 'Indonesia',
                'pages'            => $item['pages'] ?? null,
                'stock'            => $item['stock'],
                'available_stock'  => $item['available_stock'],
                'status'           => $item['status'] ?? 'available',
                'is_featured'      => $item['is_featured'] ?? false,
            ];

            Buku::updateOrCreate(['isbn' => $item['isbn']], $data);
        }
    }
}
