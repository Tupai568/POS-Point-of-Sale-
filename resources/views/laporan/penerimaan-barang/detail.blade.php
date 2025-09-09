@extends('layouts.app')
@section('content_title', 'Detail Penerimaan Barang')
@section('content')
    <div class="card">
        <div class="d-flex justify-content-between align-items-center p-3">
            <div>
                <h3>PT. Tupai Anggora</h3>
                <h6>Laporan Penerimaan Barang</h6>
            </div>
            <div>
                <small>{{ $data->tanggal_penerimaan }}</small>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <!-- Kolom 1 -->
                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm h-100">
                        <div class="card-body p-0">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between">
                                    <span class="fw-bold"><strong>Distributor:</strong></span>
                                    <span>{{ $data->distributor }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span class="fw-bold"><strong>Nomor Faktur:</strong></span>
                                    <span>{{ $data->nomor_faktur }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Kolom 2 -->
                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm h-100">
                        <div class="card-body p-0">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between">
                                    <span class="fw-bold"><strong>Petugas Penerima:</strong></span>
                                    <span>{{ $data->petugas_penerima }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered  align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Produk</th>
                            <th>Qty</th>
                            <th>Harga Beli</th>
                            <th>Sub Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data->items as $index => $produk)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $produk->nama_produk }}</td>
                                <td>{{ $produk->qty }}</td>
                                <td>Rp {{ number_format($produk->harga_beli, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($produk->sub_total, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light">
                        <tr class="table-success">
                            <th colspan="4" class="text-end">Grand Total</th>
                            <th class="text-end fw-bold">
                                Rp {{ number_format($data->items->sum('sub_total'), 0, ',', '.') }}
                            </th>
                        </tr>
                    </tfoot>

                </table>
            </div>

        </div>
    </div>
@endsection
