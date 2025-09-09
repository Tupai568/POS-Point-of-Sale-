<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kategori = Kategori::all();
        confirmDelete('Hapus Data', 'Apakah yakin dihapus?', 'Hapus', 'Batal');
        return view('kategori.index', compact('kategori'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $id = $request->id;
        $request->validate(
            [
                'nama_kategori' => 'required|unique:kategoris,nama_kategori,' . $id,
                'deskripsi' => 'required|min:10|max:100',
            ],
            [
                'nama_kategori.required' => 'Nama kategori harus diisi',
                'nama_kategori.unique' => 'Nama kategori sudah ada',
                'deskripsi.required' => 'Deskripsi harus diisi',
                'deskripsi.min' => 'Deskripsi minimal 10 karakter',
                'deskripsi.max' => 'Deskripsi maksimal 100 karakter',
            ],
        );

        Kategori::updateOrCreate(
            ['id' => $id],
            [
                'nama_kategori' => $request->nama_kategori,
                'slug' => Str::slug($request->nama_kategori),
                'deskripsi' => $request->deskripsi,
            ],
        );

        toast()->success('Data berhasil disimpan');
        return redirect()->route('master-data.kategori.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $delete = Kategori::findOrFail($id);
        $delete->delete();
        toast()->success('Data berhasil dihapus');
        return redirect()->route('master-data.kategori.index');
    }
}
