@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="form-group mb-2">
                    <a href="{{ url('master-items') }}" class="btn btn-secondary">Kembali ke Daftar Item</a>
                </div>
                <div class="card">
                    <div class="card-header">Detail Master Item</div>

                    <div class="card-body">
                        <table class="table table-borderless table-sm">
                            <tr>
                                <th width="30%">Nama</th>
                                <td width="5%">:</td>
                                <td>{{ $data->nama }}</td>
                            </tr>
                            <tr>
                                <th>Kode</th>
                                <td>:</td>
                                <td>{{ $data->kode }}</td>
                            </tr>
                            <tr>
                                <th>Harga Beli</th>
                                <td>:</td>
                                <td>Rp {{ number_format($data->harga_beli, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th>Laba</th>
                                <td>:</td>
                                <td>{{ $data->laba }}%</td>
                            </tr>
                            <tr>
                                <th>Harga Jual</th>
                                <td>:</td>
                                <td>Rp
                                    {{ number_format($data->harga_beli + ($data->harga_beli * $data->laba) / 100, 0, ',', '.') }}
                                </td>
                            </tr>
                            <tr>
                                <th>Supplier</th>
                                <td>:</td>
                                <td>{{ $data->supplier }}</td>
                            </tr>
                            <tr>
                                <th>Jenis</th>
                                <td>:</td>
                                <td>{{ $data->jenis }}</td>
                            </tr>
                            <tr>
                                <th>Kategori</th>
                                <td>:</td>
                                <td>
                                    @if ($data->kategoris && $data->kategoris->count() > 0)
                                        {{ $data->kategoris->pluck('nama')->implode(', ') }}
                                    @else
                                        <span class="text-muted">Tidak ada kategori</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Foto</th>
                                <td>:</td>
                                <td>
                                    @if ($data->foto)
                                        <img src="{{ asset('storage/' . $data->foto) }}" alt="Foto {{ $data->nama }}"
                                            width="100"
                                            style="cursor: pointer; object-fit: cover; border-radius: 5px; border: 1px solid #ddd;"
                                            data-bs-toggle="modal" data-bs-target="#modalFoto">
                                        <br><small class="text-muted">Klik gambar untuk memperbesar</small>
                                    @else
                                        <span class="text-muted">Tidak ada foto</span>
                                    @endif
                                </td>
                            </tr>
                        </table>

                        <div class="mt-4">
                            <a class="btn btn-info"
                                href="{{ url('master-items/form/edit') }}/{{ $data->id }}">Edit</a>
                            <a class="btn btn-danger" href="{{ url('master-items/delete') }}/{{ $data->id }}"
                                onclick="return confirm('Are you sure you want to delete this item?');">Delete</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if ($data->foto)
        <div class="modal fade" id="modalFoto" tabindex="-1" aria-labelledby="modalFotoLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalFotoLabel">Foto: {{ $data->nama }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center">
                        <img src="{{ asset('storage/' . $data->foto) }}" class="img-fluid" alt="Foto {{ $data->nama }}"
                            style="max-height: 80vh;">
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

@section('js')
@endsection
