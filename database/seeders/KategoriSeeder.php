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
            // Umum / Marketplace
            'Elektronik',
            'Handphone & Aksesoris',
            'Komputer & Laptop',
            'Fashion Pria',
            'Fashion Wanita',
            'Fashion Anak',
            'Sepatu',
            'Tas & Aksesoris',
            'Jam Tangan',
            'Kesehatan',
            'Kecantikan',
            'Perawatan Tubuh',
            'Peralatan Rumah Tangga',
            'Peralatan Dapur',
            'Furniture',
            'Alat Tulis & Kantor',
            'Otomotif',
            'Sparepart & Aksesoris Motor',
            'Sparepart & Aksesoris Mobil',
            'Makanan & Minuman',
            'Sembako',
            'Minuman Ringan',
            'Perlengkapan Bayi & Anak',
            'Mainan Anak',
            'Olahraga',
            'Outdoor & Camping',
            'Buku & Alat Tulis',
            'Musik & Instrumen',
            'Game & Konsol',
            'Hobi & Koleksi',
            'Fotografi & Videografi',
            'Peralatan Pertukangan',
            'Pertanian',
            'Perkebunan',
            'Perikanan',
            'Properti',
            'Jasa & Layanan',

            // Hewan & Ternak
            'Hewan Peliharaan',
            'Makanan Hewan',
            'Kucing',
            'Anjing',
            'Burung',
            'Ikan Hias',
            'Kura-kura',
            'Hamster',
            'Ayam',
            'Bebek',
            'Sapi',
            'Kambing',
            'Kuda',
            'Ular & Reptil',
            'Serangga Hias',

            // Tanaman & Alam
            'Tanaman Hias',
            'Benih & Bibit',
            'Alat Berkebun',

            // Digital / Modern
            'Produk Digital',
            'Pulsa & Paket Data',
            'Token Listrik',
            'Voucher Game',
            'Voucher Belanja',
            'E-Wallet & Top Up',
            'Streaming & Langganan',
            'Software & Aplikasi',
            'Domain & Hosting',
            'Jasa Desain Grafis',
            'Jasa Penulisan',
            'Kursus & Edukasi Online',

            // Lain-lain
            'Travel & Wisata',
            'Perhiasan',
            'Souvenir & Hadiah',
            'Dekorasi Rumah',
            'Kerajinan Tangan',
        ];

        foreach ($kategori as $item) {
            Kategori::create([
                'nama_kategori' => $item,
                'slug' => Str::slug($item),
                'deskripsi' => 'Kategori seputar ' . strtolower($item),
            ]);
        }
    }
}
