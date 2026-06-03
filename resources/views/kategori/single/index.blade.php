@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="mb-3 d-flex justify-content-between align-items-center">
            <a href="{{ url('kategori') }}" class="btn btn-secondary">Kembali ke Daftar Kategori</a>
            <a href="{{ url('kategori/pdf/' . $kategori->id) }}" class="btn btn-danger">Download PDF</a>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-primary text-white">Detail Kategori</div>
            <div class="card-body">
                <table class="table table-borderless w-50">
                    <tr>
                        <th width="30%">Kode Kategori</th>
                        <td width="5%">:</td>
                        <td><strong>{{ $kategori->kode }}</strong></td>
                    </tr>
                    <tr>
                        <th>Nama Kategori</th>
                        <td>:</td>
                        <td><strong>{{ $kategori->nama }}</strong></td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-info text-white">List Master Item (Kategori: {{ $kategori->nama }})</div>
            <div class="card-body">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Jenis</th>
                            <th>Supplier</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kategori->masterItems as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->kode }}</td>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->jenis }}</td>
                                <td>{{ $item->supplier }}</td>
                                <td>
                                    <a href="{{ url('master-items/view/' . $item->kode) }}"
                                        class="btn btn-sm btn-outline-primary">Lihat Item</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Belum ada item yang terdaftar di kategori
                                    ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
