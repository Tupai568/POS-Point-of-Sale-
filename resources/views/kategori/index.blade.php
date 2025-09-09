{{-- @extends('layouts.app')
@section('content_title', 'Data Kategori')
@section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Data Kategori</h4>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <small class="text-white my-1">{{ $errors->first() }}</small>
                </div>
            @endif
            <div class="d-flex justify-content-end">
                <x-kategori.form-kategori />
            </div>
            <table class="table table-sm" id="table1">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th width='60%'>Deskripsi</th>
                        <th width='10%'>Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kategori as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->nama_kategori }}</td>
                            <td>{{ $item->deskripsi }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <x-kategori.form-kategori :id="$item->id" />
                                    <a href="{{ route('master-data.kategori.destroy', $item->id) }}"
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
@endsection --}}


@extends('layouts.app')
@section('content_title', 'Data Kategori')
@section('content')
    <div class="card shadow-sm">
        <!-- Header dengan judul & tombol tambah -->
        <div class=" d-flex justify-content-between pr-4 pl-4 pt-4 border-bottom border-2">
            <h4 class="card-title mb-0">
                <i class="fas fa-tags me-2 text-primary"></i> Data Kategori
            </h4>
            <div>
                <x-kategori.form-kategori />
            </div>
        </div>

        <div class="card-body">
            <!-- Alert Error -->
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    {{ $errors->first() }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Tabel Data -->
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle" id="table1">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th width="60%">Deskripsi</th>
                            <th width="10%" class="text-center">Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($kategori as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->nama_kategori }}</td>
                                <td>{{ $item->deskripsi }}</td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <x-kategori.form-kategori :id="$item->id" />
                                        <a href="{{ route('master-data.kategori.destroy', $item->id) }}"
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
