@extends('layouts.app')
@section('content_title', 'Dashboard')

@section('content')
    <div class="row g-3 mb-4">
        <x-dashboard-card type="bg-info" icon="fas fa-users" label="Total Users" value="{{ $totalUsers }}" />
        <x-dashboard-card type="bg-warning" icon="fas fa-suitcase" label="Total Produk" value="{{ $totalProducts }}" />
        <x-dashboard-card type="bg-success" icon="fas fa-shopping-bag" label="Total Order" value="{{ $totalOrder }}" />
        <x-dashboard-card type="bg-teal" icon="fas fa-dollar-sign" label="Total Pendapatan"
            value="{{ $totalPendapatan }}" />
    </div>

    <div class="row g-3 mb-4">
        <!-- Transaksi Terakhir -->
        <div class="col-lg-8">
            <div class="card shadow-sm h-100">
                <div class="card-header">
                    <h6 class="mb-0 fw-bold">Transaksi Terakhir</h6>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm table-hover table-striped table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Nomor Transaksi</th>
                                <th class="text-center">Jumlah Item</th>
                                <th class="text-end">Total Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($latestOrder as $item)
                                <tr>
                                    <td>{{ $item->tanggal_transaksi }}</td>
                                    <td>{{ $item->nomor_pengeluaran }}</td>
                                    <td class="text-center">{{ $item->items->count() }} <small>Item</small></td>
                                    <td class="text-end">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer text-muted small">
                    Menampilkan 5 data terakhir
                </div>
            </div>
        </div>

        <!-- Produk Terlaris -->
        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header">
                    <h6 class="mb-0 fw-bold">Produk Terlaris</h6>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm table-hover table-striped table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center">No</th>
                                <th>Nama Produk</th>
                                <th class="text-center">Terjual</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($produkTerlaris as $index => $item)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td>{{ $item->nama_produk }}</td>
                                    <td class="text-center">{{ $item->total_terjual }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer text-muted small">
                    Menampilkan 5 produk teratas
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <!-- Line Chart -->
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h6 class="mb-0 fw-bold">Penjualan Per Bulan</h6>
                </div>
                <div class="card-body">
                    <div style="height:300px">
                        <canvas id="lineChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pie Chart -->
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h6 class="mb-0 fw-bold">Penjualan Per Produk</h6>
                </div>
                <div class="card-body">
                    <div style="height:300px">
                        <canvas id="pieChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        // ===== LINE CHART =====
        const ctxLine = document.getElementById('lineChart').getContext('2d');
        const lineChart = new Chart(ctxLine, {
            type: 'line',
            data: {
                labels: {!! json_encode($chartLabels) !!}, // sumbu X
                datasets: [{
                    label: 'Penjualan',
                    data: {!! json_encode($chartData) !!}, // sumbu Y
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 2,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });



        // ===== PIE CHART =====
        const ctxPie = document.getElementById('pieChart').getContext('2d');
        const pieChart = new Chart(ctxPie, {
            type: 'pie',
            data: {
                labels: {!! json_encode($produkLabels) !!}, // kategori
                datasets: [{
                    data: {!! json_encode($produkData) !!}, // jumlah per produk
                    backgroundColor: [
                        'rgb(0, 250, 104, 0.6)',
                        'rgba(54, 162, 235, 0.6)',
                        'rgba(255, 99, 132, 0.6)',
                        'rgba(255, 206, 86, 0.6)',
                        'rgb(96, 0, 250, 0.6)'
                    ],
                    borderColor: [
                        'rgb(0, 250, 104, 1)',
                        'rgba(54, 162, 235, 1)',
                        'rgba(255, 99, 132, 1)',
                        'rgba(255, 206, 86, 1)',
                        'rgb(96, 0, 250, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    </script>
@endpush
