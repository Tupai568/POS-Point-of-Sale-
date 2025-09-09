<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::all();
        confirmDelete('Hapus Data', 'Apakah yakin dihapus?', 'Hapus', 'Batal');
        return view('product.index', compact('products'));
    }

    public function store(Request $request)
    {
        $id = $request->id;

        $request->validate(
            [
                'nama_produk' => 'required|unique:products,nama_produk,' . $id,
                'kategori_id' => 'required|exists:kategoris,id',
                'harga_jual' => 'required|numeric|min:0',
                'harga_beli' => 'required|numeric|min:0',
                'stok' => 'required|numeric|min:0',
                'stok_minimal' => 'required|numeric|min:0',
            ],
            [
                'nama_produk.required' => 'Nama produk harus diisi',
                'nama_produk.unique' => 'Nama produk sudah digunakan',
                'kategori_id.required' => 'Kategori harus dipilih',
                'kategori_id.exists' => 'Kategori yang dipilih tidak valid',
                'harga_jual.required' => 'Harga jual harus diisi',
                'harga_jual.numeric' => 'Harga jual harus berupa angka',
                'harga_jual.min' => 'Harga jual minimal 0',
                'harga_beli.required' => 'Harga beli harus diisi',
                'harga_beli.numeric' => 'Harga beli harus berupa angka',
                'harga_beli.min' => 'Harga beli minimal 0',
                'stok.required' => 'Stok harus diisi',
                'stok.numeric' => 'Stok harus berupa angka',
                'stok.min' => 'Stok minimal 0',
                'stok_minimal.required' => 'Stok minimal harus diisi',
                'stok_minimal.numeric' => 'Stok minimal harus berupa angka',
                'stok_minimal.min' => 'Stok minimal minimal 0',
                'is_active.boolean' => 'Status produk tidak valid',
            ],
        );

        $nemRequest = [
            'id' => $id,
            'nama_produk' => $request->nama_produk,
            'kategori_id' => $request->kategori_id,
            'harga_jual' => $request->harga_jual,
            'harga_beli' => $request->harga_beli,
            'stock' => $request->stok ?? 0,
            'stock_minimal' => $request->stok_minimal ?? 0,
            'is_active' => $request->is_active ? true : false,
        ];

        if (!$id) {
            $nemRequest['sku'] = Product::nomerSku();
        }

        Product::updateOrCreate(
            ['id' => $id], // kondisi untuk update, kalau tidak ada maka create baru
            $nemRequest,
        );

        toast()->success('Data berhasil diubah');
        return redirect()->route('master-data.product.index');
    }

    public function destroy(string $id)
    {
        $delete = Product::findOrFail($id);
        $delete->delete();

        toast()->success('Data berhasil dihapus');
        return redirect()->route('master-data.product.index');
    }

    //json

    public function getData()
    {
        $search = request()->query('search');

        $query = Product::query();
        $product = $query->where('nama_produk', 'like', '%' . $search . '%%')->get();
        return response()->json($product);
    }
    public function cekStok()
    {
        $id = request()->query('id');
        $stok = Product::find($id)->stock;
        return response()->json($stok);
    }

    public function cekHarga()
    {
        $id = request()->query('id');
        $harga = Product::find($id)->harga_jual;
        return response()->json($harga);
    }
}
