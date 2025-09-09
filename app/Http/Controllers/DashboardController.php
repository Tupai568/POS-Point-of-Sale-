<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Product;
use App\Helpers\FormatHelper;
use App\Models\PengeluaranBarang;
use Illuminate\Support\Facades\DB;
use App\Models\ItemPengeluaranBarang;

class DashboardController extends Controller
{
    public function index()
    {
        $bulanIni = Carbon::now()->month;
        $tahunIni = Carbon::now()->year;

        $totalUsers = User::count();
        $totalProducts = Product::count();

        $totalOrder = PengeluaranBarang::whereMonth('created_at', $bulanIni)
            ->whereYear('created_at', $tahunIni)
            ->count();

        $totalPendapatan = PengeluaranBarang::whereMonth('created_at', $bulanIni)
            ->whereYear('created_at', $tahunIni)
            ->sum('total_harga');

        $totalPendapatan = 'Rp.' . FormatHelper::rupiahSingkat($totalPendapatan);

        $latestOrder = PengeluaranBarang::latest()
            ->take(5)
            ->get()
            ->map(function ($item) {
                $item->tanggal_transaksi = Carbon::parse($item->created_at)->locale('id')->translatedFormat('l, d-m-Y');
                return $item;
            });

        $produkTerlaris = ItemPengeluaranBarang::select('nama_produk')
            ->selectRaw('SUM(qty) as total_terjual')
            ->whereMonth('created_at', $bulanIni)
            ->whereYear('created_at', $tahunIni)
            ->groupBy('nama_produk')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();

        $barangKeluarPerBulan = ItemPengeluaranBarang::select(
            DB::raw('MONTH(created_at) as bulan'),
            DB::raw('SUM(qty) as total_barang'),
        )
            ->whereYear('created_at', $tahunIni)
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        $chartLabels = $barangKeluarPerBulan->pluck('bulan')->map(fn($b) => date('F', mktime(0, 0, 0, $b)));
        $chartData = $barangKeluarPerBulan->pluck('total_barang');

        // label untuk chart (nama produk)
        $produkLabels = $produkTerlaris->pluck('nama_produk');

        // data untuk chart (jumlah terjual)
        $produkData = $produkTerlaris->pluck('total_terjual');

        return view(
            'dashboard.index',
            compact(
                'totalUsers',
                'totalProducts',
                'totalOrder',
                'totalPendapatan',
                'latestOrder',
                'produkTerlaris',
                'chartLabels',
                'chartData',
                'produkLabels',
                'produkData',
            ),
        );
    }
}
