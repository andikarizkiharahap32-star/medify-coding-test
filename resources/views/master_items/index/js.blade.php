<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>

<script>
    var start_date = '';
    var end_date = '';
    var data_per_fetch = 500;
    var data_fetched = 0;

    function escapeHtml(str) {
        return String(str == null ? '' : str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function formatRupiah(num) {
        return 'Rp ' + (Number(num) || 0).toLocaleString('id-ID');
    }

    $(document).ready(function() {
        $('#table').DataTable({
            searching: false,
            order: [[0, 'desc']],
            language: {
                emptyTable: 'Belum ada data Master Items yang sesuai filter.'
            }
        });
        getData();
    });

    $('.btn-get-data').click(function() {
        getData();
    });

    $('.btn-reset-filter').click(function() {
        $('#filter-kode').val('');
        $('#filter-nama').val('');
        $('#filter-kategori').val('');
        $('#filter-harga-min').val('');
        $('#filter-harga-max').val('');
        $('#filter-error').hide().text('');
        getData();
    });

    $('#filter-kategori').change(function() {
        getData();
    });

    $('.filter-input').on('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            getData();
        }
    });

    function getData() {
        var filter_kode = $('#filter-kode').val().trim();
        var filter_nama = $('#filter-nama').val().trim();
        var filter_kategori = $('#filter-kategori').val();
        var filter_harga_min = $('#filter-harga-min').val().trim();
        var filter_harga_max = $('#filter-harga-max').val().trim();

        if (filter_harga_min !== '' && filter_harga_max !== '' && Number(filter_harga_min) > Number(filter_harga_max)) {
            $('#filter-error').text('Harga Min tidak boleh lebih besar dari Harga Max.').show();
            return;
        }
        $('#filter-error').hide().text('');
        $('#loading-filter').show();

        var dataTableObj = $('#table').DataTable();
        dataTableObj.clear();

        $.ajax({
            url: '{{url("master-items/search")}}',
            dataType: 'json',
            tryCount: 0,
            retryLimit: 3,
            data: {
                kode: filter_kode,
                nama: filter_nama,
                kategori_id: filter_kategori,
                hargamin: filter_harga_min,
                hargamax: filter_harga_max
            },
            success: function(results) {
                var data = results.data || [];

                $.each(data, function(index, item) {
                    var harga_jual = Math.round(item.harga_beli + item.harga_beli * item.laba / 100);
                    var kode = encodeURIComponent(item.kode);
                    var fotoHtml = item.foto_url
                        ? `<img src="` + escapeHtml(item.foto_url) + `" alt="foto" style="width:48px;height:48px;object-fit:cover;border-radius:4px;">`
                        : `<span class="text-muted">-</span>`;
                    var kategoriText = item.kategori ? escapeHtml(item.kategori) : '<span class="text-muted">-</span>';
                    var html = `<a href="{{url('master-items/view/')}}/` + kode + `" class="btn btn-primary btn-sm">View</a>`;

                    dataTableObj.row.add([
                        escapeHtml(item.kode),
                        fotoHtml,
                        escapeHtml(item.nama),
                        escapeHtml(item.jenis),
                        kategoriText,
                        formatRupiah(item.harga_beli),
                        formatRupiah(harga_jual),
                        escapeHtml(item.supplier),
                        html
                    ]);
                });
                dataTableObj.draw();
                $('#loading-filter').hide();
            },
            error: function() {
                this.tryCount++;
                if (this.tryCount <= this.retryLimit) {
                    $.ajax(this);
                    return;
                }
                $('#filter-error').text('Terjadi kesalahan server, tidak dapat mengambil data.').show();
                $('#loading-filter').hide();
            }
        });
    }
</script>
