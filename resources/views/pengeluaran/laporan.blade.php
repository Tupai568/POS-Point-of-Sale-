@extends('layouts.app')
@section('content_title', 'Laporan Pengeluaran Barang')
@section('content')
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">
                <i class="fas fa-file-alt me-2 text-primary"></i>
                Laporan Pengeluaran Barang (Transaksi)
            </h4>

        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle" id="table1">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" style="width: 50px;">No</th>
                            <th>Nomor Pengeluaran</th>
                            <th>Tanggal Transaksi</th>
                            <th>Total Harga</th>
                            <th>Total Bayar</th>
                            <th>Kembalian</th>
                            <th>Nama Petugas</th>
                            <th class="text-center" style="width: 90px;">Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $index => $item)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td><span class="badge bg-primary">{{ $item->nomor_pengeluaran }}</span></td>
                                <td>{{ $item->tanggal_transaksi }}</td>
                                <td class="text-end fw-semibold">Rp {{ number_format($item->total_harga, 0, ',', '.') }}
                                </td>
                                <td class="text-end text-success fw-semibold">Rp
                                    {{ number_format($item->bayar, 0, ',', '.') }}</td>
                                <td class="text-end text-danger fw-semibold">Rp
                                    {{ number_format($item->kembalian, 0, ',', '.') }}</td>
                                <td>{{ ucwords($item->nama_petugas) }}</td>
                                <td class="text-center">
                                    <a href="{{ route('laporan.pengeluaran-barang.detail-laporan', $item->nomor_pengeluaran) }}"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
