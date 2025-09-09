@extends('layouts.app')
@section('content_title', 'Laporan Penerimaan Barang')
@section('content')
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">
                <i class="fas fa-truck-loading me-2 text-primary"></i>
                Laporan Penerimaan Barang
            </h4>

        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle" id="table1">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" style="width: 50px;">No</th>
                            <th>Nomor Penerimaan</th>
                            <th>Nomor Faktur</th>
                            <th>Distributor</th>
                            <th>Tanggal Masuk</th>
                            <th>Petugas Penerima</th>
                            <th class="text-center" style="width: 90px;">Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($penerimaanBarang as $index => $item)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td><span class="badge bg-primary">{{ $item->nomor_penerimaan }}</span></td>
                                <td><span class="badge bg-info text-dark">{{ $item->nomor_faktur }}</span></td>
                                <td>{{ ucwords($item->distributor) }}</td>
                                <td>{{ $item->tanggal_penerimaan }}</td>
                                <td>{{ ucwords($item->petugas_penerima) }}</td>
                                <td class="text-center">
                                    <a href="{{ route('laporan.penerimaan-barang.detail-laporan', $item->nomor_penerimaan) }}"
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
