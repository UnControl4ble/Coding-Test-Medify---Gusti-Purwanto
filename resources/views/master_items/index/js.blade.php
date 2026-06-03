<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>

<script>
    var start_date = '';
    var end_date = '';
    var data_per_fetch = 500;
    var data_fetched = 0;

    $(document).ready(function() {
        var t = $('#table').DataTable({
            searching: false,
            order: [
                [1, 'desc']
            ], // Diubah ke indeks 1 (Kode) karena indeks 0 sekarang adalah No
            columnDefs: [{
                searchable: false,
                orderable: false,
                targets: 0, // Kolom No tidak bisa di-sort atau di-search
            }],
        });

        // Logika DataTables untuk mengisi nomor urut otomatis secara dinamis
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
    });

    $('.btn-get-data').click(function() {
        getData();
    });

    function getData() {
        $('#loading-filter').show();
        var dataTableObj = $('#table').DataTable();
        var filter_kode = $('#filter-kode').val();
        var filter_nama = $('#filter-nama').val();
        var filter_harga_min = $('#filter-harga-min').val();
        var filter_harga_max = $('#filter-harga-max').val();

        dataTableObj.clear().draw();

        $.ajax({
            url: '{{ url('master-items/search') }}',
            dataType: 'json',
            tryCount: 0,
            retryLimit: 3,
            data: 'kode=' + filter_kode + '&nama=' + filter_nama + '&hargamin=' + filter_harga_min +
                '&hargamax=' + filter_harga_max,
            success: function(results) {
                var data = results.data;

                $.each(data, function(index, item) {
                    var array_temp = [];

                    var harga_jual = item.harga_beli + (item.harga_beli * item.laba / 100);
                    harga_jual = Math.round(harga_jual);

                    var html_aksi = `<a href="{{ url('master-items/view/') }}/` + item.kode +
                        `" class="btn btn-primary btn-sm">View</a>`;

                    // var html_foto = 'Tidak ada foto';
                    // if (item.foto) {
                    //     var url_gambar = "{{ asset('storage') }}/" + item.foto;
                    //     html_foto = '<img src="' + url_gambar +
                    //         '" width="50" style="object-fit:cover; border-radius:5px;">';
                    // }

                    var html_kategori = '-';
                    if (item.kategoris && item.kategoris.length > 0) {
                        var nama_kategori = item.kategoris.map(function(kat) {
                            return kat.nama;
                        });
                        html_kategori = nama_kategori.join(', ');
                    }

                    // Isi data pertama kosong ('') karena kolom No akan otomatis diisi oleh script DataTables di atas
                    array_temp.push('');
                    array_temp.push(item.kode);
                    array_temp.push(item.nama);
                    array_temp.push(item.jenis);
                    array_temp.push(html_kategori);
                    array_temp.push(item.harga_beli);
                    array_temp.push(harga_jual);
                    array_temp.push(item.supplier);
                    // array_temp.push(html_foto);
                    array_temp.push(html_aksi);

                    dataTableObj.row.add(array_temp);
                });

                dataTableObj.draw(
                    false
                ); // Menggunakan false agar posisi halaman pagination saat itu tidak ter-reset kembali ke halaman 1
                $('#loading-filter').hide();
            },
            error: function(xhr, textStatus, errorThrown) {
                this.tryCount++;
                if (this.tryCount <= this.retryLimit) {
                    $.ajax(this);
                    return;
                }
                alert('Terjadi kesalahan server, tidak dapat mengambil data');
                $('#loading-filter').hide();
                return;
            }
        });
    }
</script>
