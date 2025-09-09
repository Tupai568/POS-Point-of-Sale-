<div>
    <button type="button" class="btn {{ $id ? 'btn-warning' : 'btn-primary' }} mb-2" data-toggle="modal"
        data-target="#formproduct{{ $id ?? '' }}">
        @if ($id)
            <i class="fas fa-edit "></i>
        @else
            Tambah Product
        @endif
    </button>

    <div class="modal fade" id="formproduct{{ $id ?? '' }}">
        <form action="{{ route('master-data.product.store') }}" method="post">
            @csrf
            <input type="hidden" name="id" value="{{ $id ?? '' }}">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">{{ $id ? 'Edit Product' : 'Tambah Product' }}</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group my-1">
                            <label for="">Nama Product</label>
                            <input type="text" name="nama_produk" id="nama_produk" class="form-control"
                                value="{{ $id ? $nama_product : old('nama_produk') }}">
                        </div>
                        <div class="form-group my-1">
                            <label for="">Kategori</label>
                            <select name="kategori_id" id="kategori_id" class="form-control">
                                <option value="">Pilih Kategori</option>
                                @foreach ($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}"
                                        {{ old('kategori_id', $kategori_id ?? '') == $kategori->id ? 'selected' : '' }}>
                                        {{ $kategori->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group my-1">
                            <label for="">Harga Jual</label>
                            <input type="number" name="harga_jual" id="harga_jual" class="form-control"
                                value="{{ $id ? $harga_jual : old('harga_jual') }}">
                        </div>
                        <div class="form-group my-1">
                            <label for="">Harga Beli Pokok</label>
                            <input type="number" name="harga_beli" id="harga_beli" class="form-control"
                                value="{{ $id ? $harga_beli : old('harga_beli') }}">
                        </div>
                        <div class="form-group my-1">
                            <label for="">Stok Tersedia</label>
                            <input type="number" name="stok" id="stok" class="form-control"
                                value="{{ $id ? $stok : old('stok') }}">
                        </div>
                        <div class="form-group my-1">
                            <label for="">Stok Minimal</label>
                            <input type="number" name="stok_minimal" id="stok_minimal" class="form-control"
                                value="{{ $id ? $stok_minimal : old('stok_minimal') }}">
                        </div>
                        <div class="form-group my-1">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" name="is_active" id="is_active"
                                    value="1" {{ old('is_active', $is_active ?? false) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">Produk Aktif</label>
                            </div>
                            <small>Jika Active Maka Product Akan Tampil Di Halaman Kasir</small>
                        </div>

                    </div>

                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
        </form>

        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->
</div>
