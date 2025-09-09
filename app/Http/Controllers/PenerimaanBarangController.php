<?php

namespace App\Http\Controllers;

use App\Models\ItemPenerimaanBarang;
use Illuminate\Http\Request;
use App\Models\PenerimaanBarang;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class PenerimaanBarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('penerimaan-barang.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(
            [
                'distributor' => 'required',
                'nomor_faktur' => 'required',
                'produk' => 'required',
            ],
            [
                'distributor.required' => 'distributor harus diisi',
                'nomor_faktur.required' => 'nomor faktur harus diisi',
                'produk.required' => 'produk harus diisi',
            ],
        );

        $newData = PenerimaanBarang::create([
            'nomor_penerimaan' => PenerimaanBarang::nomorPenerimaan(),
            'distributor' => $request->distributor,
            'nomor_faktur' => $request->nomor_faktur,
            'petugas_penerima' => Auth::user()->name,
        ]);

        $produk = $request->produk;
        foreach ($produk as $item) {
            ItemPenerimaanBarang::create([
                'nomor_penerimaan' => $newData->nomor_penerimaan,
                'nama_produk' => $item['nama_produk'],
                'qty' => $item['qty'],
                'harga_beli' => $item['harga_beli'],
                'sub_total' => $item['sub_total'],
            ]);

            Product::where('id', $item['produk_id'])->increment('stock', $item['qty']);
        }

        toast()->success('Data berhasil ditambahkan');
        return redirect()->back();
    }

    public function laporan()
    {
        $penerimaanBarang = PenerimaanBarang::orderBy('created_at', 'desc')
            ->get()
            ->map(function ($item) {
                $item->tanggal_penerimaan = Carbon::parse($item->created_at)
                    ->locale('id')
                    ->translatedFormat('l, d F Y');
                return $item;
            });
        return view('laporan.penerimaan-barang.laporan', compact('penerimaanBarang'));
    }

    public function detailLaporan(string $nomor_penerimaan)
    {
        $data = PenerimaanBarang::with('items')->where('nomor_penerimaan', $nomor_penerimaan)->first();
        $data->tanggal_penerimaan = Carbon::parse($data->created_at)->locale('id')->translatedFormat('l, d F Y');
        return view('laporan.penerimaan-barang.detail', compact('data'));
    }
}
