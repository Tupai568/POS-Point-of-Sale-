<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\PengeluaranBarang;
use Illuminate\Support\Facades\Auth;
use App\Models\ItemPengeluaranBarang;

class PengeluaranBarangController extends Controller
{
    public function index()
    {
        return view('pengeluaran-barang.index');
    }

    public function store(Request $request)
    {
        if (empty($request->produk)) {
            toast()->error('Tidak ada produk yang dipilih');
            return redirect()->back();
        }

        $request->validate(
            ['produk' => 'required|array|min:1', 'bayar' => 'required|numeric|min:1'],
            [
                'produk.required' => 'produk tidak boleh kosong',
                'bayar.required' => 'pembayaran harus diisi',
                'bayar.numeric' => 'bayar harus berupa angka',
                'bayar.min' => 'bayar min 1',
            ],
        );

        $produk = collect($request->produk);
        $bayar = $request->bayar;
        $total = $produk->sum('sub_total');
        $kembalian = intval($bayar) - intval($total);

        if ($bayar < $total) {
            toast()->error('Jumlah pembayaran anda kurang');
            return redirect()->back();
        }

        $data = PengeluaranBarang::create([
            'nomor_pengeluaran' => PengeluaranBarang::nomoPengeluaran(),
            'nama_petugas' => Auth::user()->name,
            'total_harga' => $total,
            'bayar' => $bayar,
            'kembalian' => $kembalian,
        ]);

        foreach ($produk as $key => $value) {
            ItemPengeluaranBarang::create([
                'nomor_pengeluaran' => $data->nomor_pengeluaran,
                'nama_produk' => $value['nama_produk'],
                'qty' => $value['qty'],
                'harga' => $value['harga_jual'],
                'sub_total' => $value['sub_total'],
            ]);

            Product::where('id', $value['produk_id'])->decrement('stock', $value['qty']);
        }

        toast()->success('Transaksi Disimpan');
        return redirect()->back();
    }

    public function laporan()
    {
        $data = PengeluaranBarang::orderBy('created_at', 'desc')
            ->get()
            ->map(function ($item) {
                $item->tanggal_transaksi = Carbon::parse($item->created_at)->locale('id')->translatedFormat('l, d F Y');
                return $item;
            });
        return view('pengeluaran.laporan', compact('data'));
    }

    public function detailLaporan(string $nomorPengeluaran)
    {
        $data = PengeluaranBarang::with('items')->where('nomor_pengeluaran', $nomorPengeluaran)->first();
        $data->tanggal_transaksi = Carbon::parse($data->created_at)->locale('id')->translatedFormat('l, d F Y');
        return view('pengeluaran-barang.detail', compact('data'));
    }

    public function printNota(string $nomorPengeluaran)
    {
        $data = PengeluaranBarang::with('items')->where('nomor_pengeluaran', $nomorPengeluaran)->first();
        $data->tanggal_transaksi = Carbon::parse($data->created_at)->locale('id')->translatedFormat('l, d F Y');
        return view('pengeluaran-barang.print', compact('data'));
    }
}
