@extends('layouts.app')
@section('content_title', 'Data Produk')
@section('content')
    <div class="card shadow-sm">
        <div class=" d-flex justify-content-between pr-4 pl-4 pt-4 border-bottom border-2">
            <h4 class="card-title mb-0">
                <i class="fas fa-box me-2 text-primary"></i> Data Produk
            </h4>
            <div>
                <x-product.form-product />
            </div>
        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <small>{{ $errors->first() }}</small>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle" id="table1">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" style="width:50px;">No</th>
                            <th>SKU</th>
                            <th>Nama Produk</th>
                            <th class="text-end">Harga Jual</th>
                            <th class="text-end">Harga Beli</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" style="width:120px;">Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $index => $product)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td><span class="badge bg-info text-dark">{{ $product->sku }}</span></td>
                                <td>{{ $product->nama_produk }}</td>
                                <td class="text-end fw-semibold">Rp {{ number_format($product->harga_jual, 0, ',', '.') }}
                                </td>
                                <td class="text-end">Rp {{ number_format($product->harga_beli, 0, ',', '.') }}</td>
                                <td class="text-center">{{ $product->stock }}</td>
                                <td class="text-center">
                                    <span class="badge {{ $product->is_active ? 'bg-success' : 'bg-danger' }}">
                                        {{ $product->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2 align-items-center">
                                        <x-product.form-product :id="$product->id" />
                                        <a href="{{ route('master-data.product.destroy', $product->id) }}"
                                            data-confirm-delete="true" class="btn btn-danger mb-2">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
