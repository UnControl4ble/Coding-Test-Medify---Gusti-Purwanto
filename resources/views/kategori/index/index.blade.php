@extends('layouts.app')

@section('content')
    <div class="container">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Filter Kategori</span>
                <button type="button" class="btn btn-success btn-sm btn-add">
                    + Tambah Kategori
                </button>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-5">
                        <div class="form-group">
                            <label>Kode Kategori</label>
                            <input type="text" class="form-control" id="filter-kode">
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="form-group">
                            <label>Nama Kategori</label>
                            <input type="text" class="form-control" id="filter-nama">
                        </div>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button class="btn btn-primary w-100 btn-get-data">Filter</button>
                    </div>
                </div>
                <span id="loading-filter" style="display: none;" class="mt-2 text-primary">Loading...</span>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Data Kategori</div>
            <div class="card-body">
                <table id="table" class="table table-striped" style="width:100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Kategori</th>
                            <th>Nama Kategori</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalForm" tabindex="-1" aria-labelledby="modalFormLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="form-kategori" method="POST" action="">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalFormLabel">Form Kategori</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group mb-3">
                            <label>Kode Kategori</label>
                            <input type="text" class="form-control" name="kode" id="kategori-kode" required>
                        </div>
                        <div class="form-group mb-3">
                            <label>Nama Kategori</label>
                            <input type="text" class="form-control" name="nama" id="kategori-nama" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            var t = $('#table').DataTable({
                searching: false,
                order: [
                    [1, 'desc']
                ],
                columnDefs: [{
                    searchable: false,
                    orderable: false,
                    targets: 0
                }],
            });

            t.on('order.dt search.dt', function() {
                let i = 1;
                t.cells(null, 0, {
                    search: 'applied',
                    order: 'applied'
                }).every(function(cell) {
                    this.data(i++);
                });
            }).draw();

            getData();

            $('.btn-add').click(function() {
                $('#form-kategori').attr('action', '{{ url('kategori/submit/new') }}');
                $('#kategori-kode').val('');
                $('#kategori-nama').val('');
                $('#modalFormLabel').text('Tambah Kategori Baru');
                $('#modalForm').modal('show');
            });

            $('#table').on('click', '.btn-edit', function() {
                var id = $(this).data('id');
                var kode = $(this).data('kode');
                var nama = $(this).data('nama');

                $('#form-kategori').attr('action', '{{ url('kategori/submit/edit') }}/' + id);
                $('#kategori-kode').val(kode);
                $('#kategori-nama').val(nama);
                $('#modalFormLabel').text('Edit Kategori');
                $('#modalForm').modal('show');
            });
        });

        $('.btn-get-data').click(function() {
            getData();
        });

        function getData() {
            $('#loading-filter').show();
            var dataTableObj = $('#table').DataTable();
            var filter_kode = $('#filter-kode').val();
            var filter_nama = $('#filter-nama').val();

            dataTableObj.clear().draw();

            $.ajax({
                url: '{{ url('kategori/search') }}',
                data: {
                    kode: filter_kode,
                    nama: filter_nama
                },
                success: function(results) {
                    var data = results.data;
                    $.each(data, function(index, item) {
                        var array_temp = [];

                        var html_aksi = `<a href="{{ url('kategori/view') }}/` + item.id +
                            `" class="btn btn-info btn-sm text-white mb-1">View</a> `;
                        html_aksi += `<button class="btn btn-warning btn-sm btn-edit mb-1" data-id="` +
                            item.id + `" data-kode="` + item.kode + `" data-nama="` + item.nama +
                            `">Edit</button> `;
                        html_aksi += `<a href="{{ url('kategori/delete') }}/` + item.id +
                            `" class="btn btn-danger btn-sm mb-1" onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">Delete</a>`;

                        array_temp.push('');
                        array_temp.push(item.kode);
                        array_temp.push(item.nama);
                        array_temp.push(html_aksi);

                        dataTableObj.row.add(array_temp);
                    });

                    dataTableObj.draw(false);
                    $('#loading-filter').hide();
                },
                error: function() {
                    alert('Terjadi kesalahan saat mengambil data');
                    $('#loading-filter').hide();
                }
            });
        }
    </script>
@endsection
