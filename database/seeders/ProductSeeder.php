<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Kategori;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Daftar produk nyata per kategori
        $produkPerKategori = [
            'Elektronik' => [
                'Samsung Galaxy A14',
                'iPhone 13 Pro Max',
                'Xiaomi Redmi Note 12',
                'Oppo Reno 8',
                'Vivo V27',
                'Asus ROG Zephyrus G14',
                'Macbook Pro M1',
                'Lenovo Thinkpad X1',
                'Smart TV LG 55 Inch',
                'Xiaomi Mi TV Stick',
                'Canon EOS 90D',
                'Sony Alpha A6400',
                'JBL Bluetooth Speaker',
                'Sony WH-1000XM4 Headphone',
                'Powerbank Anker 20000mAh',
                'SSD Samsung 1TB',
                'Harddisk Seagate 2TB',
                'Keyboard Logitech G Pro',
                'Mouse Razer DeathAdder',
                'Smartwatch Apple Watch SE',
            ],
            'Fashion Pria' => [
                'Kemeja Batik Modern',
                'Kaos Polos Cotton',
                'Jaket Denim Levis',
                'Sepatu Sneakers Nike',
                'Celana Jeans Slim Fit',
                'Kemeja Flanel Lengan Panjang',
                'Sweater Hoodie Champion',
                'Kaos Polo Lacoste',
                'Sepatu Pantofel Kickers',
                'Topi Baseball Adidas',
                'Sandal Gunung Eiger',
                'Jaket Bomber Alpha Industries',
                'Celana Chino Uniqlo',
                'Rompi Outdoor Consina',
                'Kaos Distro Erigo',
                'Kacamata Ray-Ban Aviator',
                'Sabuk Kulit Fossil',
                'Tas Ransel Bodypack',
                'Jaket Kulit Original',
                'Sepatu Converse All Star',
            ],
            'Fashion Wanita' => [
                'Gaun Pesta Elegan',
                'Blouse Muslimah',
                'Hijab Pashmina',
                'Tas Tangan Guess',
                'Sepatu High Heels',
                'Kebaya Modern',
                'Cardigan Rajut',
                'Rok Plisket',
                'Kaos Crop Top',
                'Sepatu Flat Shoes',
                'Sandal Wanita Yongki Komaladi',
                'Tas Ransel Elizabeth',
                'Outerwear Zara',
                'Dress Casual Uniqlo',
                'Jilbab Instan Zoya',
                'Dompet Charles & Keith',
                'Kalung Emas 24K',
                'Anting Berlian Asli',
                'Makeup Set Wardah',
                'Jam Tangan Fossil Wanita',
            ],
            'Makanan & Minuman' => [
                'Indomie Goreng',
                'Beras Premium 5Kg',
                'Kopi Kapal Api',
                'Teh Botol Sosro',
                'Air Mineral Aqua',
                'Susu Ultra Milk 1L',
                'Coca-Cola 1,5L',
                'Oreo Original 133g',
                'Chitato BBQ',
                'Roti Aoka',
                'SilverQueen Almond',
                'Good Day Cappuccino',
                'Sprite Botol',
                'Mie Sedaap Goreng',
                'Ayam Fillet Segar',
                'Daging Sapi Premium',
                'Telur Ayam Kampung',
                'Minyak Goreng Bimoli',
                'Kecap Manis ABC',
                'Sambal Indofood',
            ],
            'Hewan Peliharaan' => [
                'Kucing Persia',
                'Anjing Golden Retriever',
                'Burung Lovebird',
                'Ikan Cupang Halfmoon',
                'Hamster Syrian',
                'Kucing Anggora',
                'Anjing Siberian Husky',
                'Burung Kenari',
                'Burung Murai Batu',
                'Ikan Koi Jumbo',
                'Kura-kura Brazil',
                'Kucing British Shorthair',
                'Anjing Chihuahua',
                'Burung Jalak Suren',
                'Ikan Guppy Fancy',
                'Hamster Roborovski',
                'Ayam Bangkok',
                'Bebek Peking',
                'Sapi Limousin',
                'Kambing Etawa',
            ],
            'Tanaman Hias' => [
                'Monstera Deliciosa',
                'Anggrek Bulan',
                'Kaktus Mini',
                'Bonsai Beringin',
                'Aglonema Red',
                'Janda Bolong',
                'Lidah Mertua (Sansevieria)',
                'Philodendron',
                'Sirih Gading',
                'Keladi Tikus',
                'Peace Lily',
                'Kamboja Adenium',
                'Pohon Cemara Mini',
                'Bunga Mawar Merah',
                'Bunga Melati Putih',
                'Bunga Anggrek Hitam',
                'Pohon Bonsai Serut',
                'Pohon Bougenville',
                'Pohon Sakura Mini',
                'Pohon Bonsai Beringin Kimeng',
            ],
            'Otomotif' => [
                'Ban Mobil Bridgestone',
                'Helm Full Face KYT',
                'Oli Mesin Pertamina',
                'Knalpot Racing Akrapovic',
                'Aki Mobil GS Astra',
                'Jok Motor Custom',
                'Lampu LED Mobil Philips',
                'Spion Motor Ninja',
                'Shockbreaker YSS',
                'Velg Mobil HSR',
                'Cover Jok Motor MBtech',
                'Rantai Motor DID',
                'Filter Oli Toyota',
                'Wiper Mobil Bosch',
                'Radiator Honda Jazz',
                'Velg Motor Rossi',
                'Kampas Rem Mobil',
                'Knalpot Racing Motor',
                'Sarung Jok Mobil Avanza',
                'Alarm Motor Remote',
            ],
        ];

        foreach ($produkPerKategori as $namaKategori => $produks) {
            $kategori = Kategori::where('nama_kategori', $namaKategori)->first();

            if (!$kategori) {
                continue;
            }

            foreach ($produks as $namaProduk) {
                Product::create([
                    'kategori_id' => $kategori->id,
                    'nama_produk' => $namaProduk,
                    'sku' => Product::nomerSku(),
                    'harga_beli' => rand(50000, 2000000),
                    'harga_jual' => rand(100000, 5000000),
                    'stock' => rand(1, 100),
                    'stock_minimal' => rand(1, 10),
                    'is_active' => true,
                ]);
            }
        }
    }
}
