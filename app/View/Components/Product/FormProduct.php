<?php

namespace App\View\Components\Product;

use Closure;
use App\Models\Kategori;
use App\Models\Product;
use Illuminate\View\Component;
use Illuminate\Contracts\View\View;

class FormProduct extends Component
{
    /**
     * Create a new component instance.
     */

    public $id,
        $sku,
        $nama_product,
        $harga_jual,
        $harga_beli,
        $stok,
        $stok_minimal,
        $is_active,
        $kategori_id,
        $kategoris;
    public function __construct($id = null)
    {
        $this->kategoris = Kategori::all();

        if ($id) {
            $product = Product::find($id);
            $this->id = $product->id;
            $this->sku = $product->sku;
            $this->nama_product = $product->nama_produk;
            $this->harga_jual = $product->harga_jual;
            $this->harga_beli = $product->harga_beli;
            $this->stok = $product->stok;
            $this->stok_minimal = $product->stok_minimal;
            $this->is_active = $product->is_active;
            $this->kategori_id = $product->kategori_id;
        }
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.product.form-product');
    }
}
