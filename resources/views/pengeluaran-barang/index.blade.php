@extends('layouts.app')
@section('content_title', 'Pengeluaran Barang / Transaksi')

@section('content')
    <div class="card shadow-sm mb-4">
        <!-- Error Handling -->
        @if ($errors->any())
            <div class="alert alert-danger m-3">
                <small>{{ $errors->first() }}</small>
            </div>
        @endif

        <form action="{{ route('pengeluaran-barang.store') }}" method="post" id="form-pengeluaran-barang">
            @csrf
            <div id="data-hidden"></div>

            <!-- Header -->
            <div class="card-header d-flex align-items-center justify-content-between">
                <h4 class="h6 mb-0">Barang Keluar</h4>
            </div>

            <!-- Input Produk -->
            <div class="card-body">
                <div class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label for="select2" class="form-label">Produk</label>
                        <select name="select2" id="select2" class="form-control"></select>
                    </div>
                    <div class="col-md-2">
                        <label for="current_stok" class="form-label">Stok Tersedia</label>
                        <input type="number" id="current_stok" class="form-control" readonly>
                    </div>
                    <div class="col-md-2">
                        <label for="harga_jual" class="form-label">Harga Jual</label>
                        <input type="number" id="harga_jual" class="form-control" readonly>
                    </div>
                    <div class="col-md-2">
                        <label for="qty" class="form-label">Qty</label>
                        <input type="number" id="qty" class="form-control" min="1">
                    </div>
                    <div class="col-md-2 d-grid">
                        <button type="button" class="btn btn-dark" id="btn-add">
                            <i class="fas fa-plus me-1"></i> Tambah
                        </button>
                    </div>
                </div>
            </div>
    </div>

    <!-- Layout Transaksi -->
    <div class="row">
        <!-- Tabel Produk -->
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="mb-3">Daftar Produk</h6>
                    <table class="table table-bordered table-striped table-hover align-middle" id="table-produk">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Barang</th>
                                <th>Banyaknya</th>
                                <th>Harga Satuan</th>
                                <th>Total Harga</th>
                                <th>Opsi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Ringkasan Pembayaran -->
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="mb-3">Ringkasan Transaksi</h6>
                    <div class="mb-2">
                        <label for="total" class="form-label">Total</label>
                        <input type="number" id="total" class="form-control" readonly>
                    </div>
                    <div class="mb-2">
                        <label for="bayar" class="form-label">Jumlah Bayar</label>
                        <input type="number" name="bayar" id="bayar" class="form-control">
                    </div>
                    <div class="mb-2">
                        <label for="kembalian" class="form-label">Kembalian</label>
                        <input type="number" id="kembalian" class="form-control" readonly>
                    </div>
                    <div class="d-grid mt-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Simpan Transaksi
                        </button>
                    </div>
                </div>
            </div>
        </div>
        </form>
    </div>
@endsection

@push('script')
    <script>
        $(document).ready(function() {
            let selectedProduk = {};

            function hitungTotal() {
                let total = 0;
                $('#table-produk tbody tr').each(function() {
                    const subTotal = parseInt($(this).find('td:eq(3)').text()) || 0

                    total += subTotal;
                });

                $('#total').val(total);
            }

            $('#select2').select2({
                theme: 'bootstrap',
                placeholder: 'Cari Produk...',
                ajax: {
                    url: "{{ route('get-data.produk') }}",
                    dataType: 'json',
                    delay: 250,
                    data: (params) => {
                        return {
                            search: params.term
                        }
                    },
                    processResults: (data) => {
                        data.forEach(item => {
                            selectedProduk[item.id] = item;
                        })

                        return {
                            results: data.map((item) => {
                                return {
                                    id: item.id,
                                    text: item.nama_produk
                                }
                            })
                        }
                    },
                    cache: true
                },
                minimumInputLength: 2
            });

            $('#select2').on("change", function(e) {
                let id = $(this).val();
                $.ajax({
                    type: "GET",
                    url: "{{ route('get-data.cek-stok') }}",
                    data: {
                        id: id
                    },
                    dataType: "json",
                    success: function(response) {
                        $("#current_stok").val(response);
                    }
                });
                $.ajax({
                    type: "GET",
                    url: "{{ route('get-data.cek-harga') }}",
                    data: {
                        id: id
                    },
                    dataType: "json",
                    success: function(response) {
                        $("#harga_jual").val(response);
                    }
                });
            });

            $('#btn-add').on('click', function() {
                const selectedID = $('#select2').val();
                const produk = selectedProduk[selectedID];
                const qty = parseInt($('#qty').val()) || 0;
                const hargaJual = parseInt($('#harga_jual').val()) || 0;
                const currentStok = parseInt($('#current_stok').val()) || 0;
                const subTotal = hargaJual * qty;


                if (!selectedID || !qty) {
                    alert('harap pilih produk dan tentukan jumlahnya');
                    return;
                }

                if (qty > currentStok) {
                    alert('Jumlah barang tidak tersedia');
                    return;
                }

                let exist = false;
                $('#table-produk tbody tr').each(function() {
                    const rowProduk = $(this).find('td:first').text();

                    if (rowProduk === produk.nama_produk) {
                        let currentQty = parseInt($(this).find('td:eq(1)').text());
                        let newQty = currentQty + parseInt(qty);

                        $(this).find('td:eq(1)').text(newQty);
                        exist = true;
                        return false;
                    }
                })


                if (!exist) {
                    const row = `
                <tr data-id="${produk.id}"> 
                    <td>${produk.nama_produk}</td>    
                    <td>${qty}</td>
                    <td>${hargaJual}</td>     
                    <td>${subTotal}</td>    
                    <td>
                        <button class='btn btn-danger btn-sm btn-remove'>
                            <i class='fas fa-trash'></i>    
                        </button>
                    </td>    
                </tr>`

                    $('#table-produk tbody').append(row);
                }

                $('#select2').val(null).trigger('change');
                $('#qty').val(null);
                $('#current_stok').val(null);
                $('#harga_jual').val(null);

                hitungTotal()
            });

            $('#table-produk').on('click', '.btn-remove', function() {
                $(this).closest('tr').remove();
                hitungTotal()
            });

            $('#form-pengeluaran-barang').on('submit', function() {
                $('#data-hidden').html('');

                $('#table-produk tbody tr').each(function(index, row) {
                    const namaProduk = $(row).find('td:eq(0)').text();
                    const qty = $(row).find('td:eq(1)').text();
                    const produkId = $(row).data('id');
                    const hargaJual = $(row).find('td:eq(2)').text();
                    const subTotal = $(row).find('td:eq(3)').text();


                    const inputProduk =
                        `<input type="hidden" name="produk[${index}][nama_produk]" value="${namaProduk}" />`;
                    const inputQty =
                        `<input type="hidden" name="produk[${index}][qty]" value="${qty}" />`;
                    const inputProdukId =
                        `<input type="hidden" name="produk[${index}][produk_id]" value="${produkId}" />`;
                    const inputHargaJual =
                        `<input type="hidden" name="produk[${index}][harga_jual]" value="${hargaJual}" />`;
                    const inputSubTotal =
                        `<input type="hidden" name="produk[${index}][sub_total]" value="${subTotal}" />`;

                    $('#data-hidden').append(inputProduk).append(inputQty).append(inputProdukId)
                        .append(inputSubTotal).append(inputHargaJual);
                })
            });

            $('#bayar').on('input', function() {
                const total = parseInt($('#total').val()) || 0
                const bayar = parseInt($(this).val()) || 0
                const kembalian = bayar - total

                $('#kembalian').val(kembalian);

            });
        });
    </script>
@endpush
