<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PengeluaranBarang;
use App\Models\ItemPengeluaranBarang;
use App\Models\Product;
use App\Models\User;

class PengeluaranBarangSeeder extends Seeder
{
    public function run(): void
    {
        $petugas =
            User::first() ??
            User::factory()->create([
                'name' => 'Petugas Dummy',
                'email' => 'petugas@example.com',
                'password' => bcrypt('password'),
            ]);

        // Buat 10 transaksi dummy
        for ($i = 0; $i < 10; $i++) {
            $produkDipilih = Product::inRandomOrder()->take(rand(2, 5))->get();

            if ($produkDipilih->isEmpty()) {
                continue;
            }

            $items = [];
            $total = 0;

            foreach ($produkDipilih as $produk) {
                $qty = rand(1, 3);
                $subTotal = $produk->harga_jual * $qty;

                $items[] = [
                    'produk_id' => $produk->id,
                    'nama_produk' => $produk->nama_produk,
                    'qty' => $qty,
                    'harga' => $produk->harga_jual,
                    'sub_total' => $subTotal,
                ];

                $total += $subTotal;
            }

            $bayar = $total + rand(0, 50000);
            $kembalian = $bayar - $total;

            $pengeluaran = PengeluaranBarang::create([
                'nomor_pengeluaran' => PengeluaranBarang::nomoPengeluaran(),
                'nama_petugas' => $petugas->name,
                'total_harga' => $total,
                'bayar' => $bayar,
                'kembalian' => $kembalian,
            ]);

            foreach ($items as $item) {
                ItemPengeluaranBarang::create([
                    'nomor_pengeluaran' => $pengeluaran->nomor_pengeluaran,
                    'nama_produk' => $item['nama_produk'],
                    'qty' => $item['qty'],
                    'harga' => $item['harga'],
                    'sub_total' => $item['sub_total'],
                ]);

                Product::where('id', $item['produk_id'])->decrement('stock', $item['qty']);
            }
        }
    }
}
