@extends('layouts.app')
@section('content_title', 'Detail Pengeluaran Barang ')
@section('content')
    <div class="card">
        <div class="card-header bg-primary text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">
                    Detail Pengeluaran Barang <small class="fw-light">({{ $data->nomor_pengeluaran }})</small>
                </h4>
                <span class="badge bg-light text-dark">
                    {{ $data->tanggal_transaksi }}
                </span>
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
                                    <span class="fw-bold"><strong>Nama Petugas:</strong></span>
                                    <span>{{ $data->nama_petugas }}</span>
                                </li>
                                <li class="list-group-item">
                                    <div class="d-flex justify-content-between">
                                        <span class="fw-bold"><strong>Jumlah Bayar:</strong></span>
                                        <span>Rp {{ number_format($data->bayar, 0, ',', '.') }}</span>

                                    </div>

                                    <div class="d-flex justify-content-between">
                                        <span class="fw-bold"><strong>Jumlah Kembalian:</strong></span>
                                        <span>Rp {{ number_format($data->kembalian, 0, ',', '.') }}</span>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <a href="{{ route('laporan.pengeluaran-barang.pengeluaran-print', $data->nomor_pengeluaran) }}"
                            target="_blank" class="btn btn-success">
                            🖨️ Cetak Nota
                        </a>
                    </div>

                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-striped table-hover table-bordered align-middle">
                    <thead class="table-primary text-center">
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Produk</th>
                            <th style="width: 80px;">Qty</th>
                            <th style="width: 120px;">Harga</th>
                            <th style="width: 150px;">Sub Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data->items as $index => $item)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td>{{ $item->nama_produk }}</td>
                                <td class="text-center">{{ number_format($item->qty, 0, ',', '.') }} pcs</td>
                                <td class="text-end">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                <td class="text-end">Rp {{ number_format($item->sub_total, 0, ',', '.') }}</td>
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
