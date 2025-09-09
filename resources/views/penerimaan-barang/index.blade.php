@extends('layouts.app')
@section('content_title', 'Penerimaan Barang')

@section('content')
    <div class="card shadow-sm mb-4">
        <form action="{{ route('penerimaan-barang.store') }}" method="post" id="form-penerimaan-barang">
            @csrf
            <div id="data-hidden"></div>

            <!-- Header -->
            <div class="card-header d-flex align-items-center justify-content-between">
                <h4 class="h6 mb-0">Form Penerimaan Barang</h4>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Simpan
                </button>
            </div>

            <!-- Body -->
            <div class="card-body">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="distributor" class="form-label">Distributor</label>
                        <input type="text" name="distributor" id="distributor"
                            class="form-control @error('distributor') is-invalid @enderror"
                            value="{{ old('distributor') }}">
                        @error('distributor')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="nomor_faktur" class="form-label">Nomor Faktur</label>
                        <input type="text" name="nomor_faktur" id="nomor_faktur"
                            class="form-control @error('nomor_faktur') is-invalid @enderror"
                            value="{{ old('nomor_faktur') }}">
                        @error('nomor_faktur')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Input Produk -->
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
                        <label for="qty" class="form-label">Qty</label>
                        <input type="number" id="qty" class="form-control" min="1">
                    </div>
                    <div class="col-md-3">
                        <label for="harga_beli" class="form-label">Harga Beli</label>
                        <input type="number" id="harga_beli" class="form-control" min="1">
                    </div>
                    <div class="col-md-1 d-grid">
                        <button type="button" class="btn btn-dark" id="btn-add">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Tabel Produk -->
    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="h6 mb-3">Daftar Produk</h5>
            <table class="table table-bordered table-striped table-hover align-middle" id="table-produk">
                <thead class="table-light">
                    <tr>
                        <th>Nama Produk</th>
                        <th class="text-center">Qty</th>
                        <th class="text-end">Harga Beli</th>
                        <th class="text-end">Sub Total</th>
                        <th class="text-center">Opsi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
@endsection

@push('script')
    <script>
        $(document).ready(function() {
            let selectedProduk = {};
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
                minimumInputLength: 3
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
            });

            $('#btn-add').on('click', function() {
                const selectedID = $('#select2').val();
                const produk = selectedProduk[selectedID];
                const qty = parseInt($('#qty').val()) || 0;
                const currentStok = parseInt($('#current_stok').val()) || 0;
                const hargaBeli = parseInt($('#harga_beli').val()) || 0;
                const subTotal = qty * hargaBeli;


                if (!selectedID || !qty) {
                    alert('harap pilih produk dan tentukan jumlahnya');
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
                    <td>${hargaBeli}</td>    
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
                $('#harga_beli').val(null);
                $('#current_stok').val(null);
            });

            $('#table-produk').on('click', '.btn-remove', function() {
                $(this).closest('tr').remove();
            });

            $('#form-penerimaan-barang').on('submit', function() {
                $('#data-hidden').html('');

                $('#table-produk tbody tr').each(function(index, row) {
                    const namaProduk = $(row).find('td:eq(0)').text();
                    const qty = $(row).find('td:eq(1)').text();
                    const produkId = $(row).data('id');
                    const hargaBeli = $(row).find('td:eq(2)').text();
                    const subTotal = $(row).find('td:eq(3)').text();


                    const inputProduk =
                        `<input type="hidden" name="produk[${index}][nama_produk]" value="${namaProduk}" />`;
                    const inputQty =
                        `<input type="hidden" name="produk[${index}][qty]" value="${qty}" />`;
                    const inputProdukId =
                        `<input type="hidden" name="produk[${index}][produk_id]" value="${produkId}" />`;
                    const inputHargaBeli =
                        `<input type="hidden" name="produk[${index}][harga_beli]" value="${hargaBeli}" />`;
                    const inputSubTotal =
                        `<input type="hidden" name="produk[${index}][sub_total]" value="${subTotal}" />`;

                    $('#data-hidden').append(inputProduk).append(inputQty).append(inputProdukId)
                        .append(inputHargaBeli).append(inputSubTotal);
                })
            });
        });
    </script>
@endpush
