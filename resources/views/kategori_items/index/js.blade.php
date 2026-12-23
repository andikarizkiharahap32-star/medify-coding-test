<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>

<script>
    function escapeHtml(str) {
        return String(str == null ? '' : str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    $(document).ready(function() {
        $('#table').DataTable({
            searching: false,
            order: [[0, 'asc']],
            language: {
                emptyTable: 'Belum ada data Kategori Items yang sesuai filter.'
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
        $('#filter-error').hide().text('');
        getData();
    });

    $('.filter-input').on('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            getData();
        }
    });

    function getData() {
        $('#filter-error').hide().text('');
        $('#loading-filter').show();
        var dataTableObj = $('#table').DataTable();
        var filter_kode = $('#filter-kode').val().trim();
        var filter_nama = $('#filter-nama').val().trim();
        dataTableObj.clear();

        $.ajax({
            url: '{{url("kategori-items/search")}}',
            dataType: 'json',
            tryCount: 0,
            retryLimit: 3,
            data: {
                kode: filter_kode,
                nama: filter_nama
            },
            success: function(results) {
                var data = results.data || [];

                $.each(data, function(index, item) {
                    var html = `<a href="{{url('kategori-items/view/')}}/` + encodeURIComponent(item.id) + `" class="btn btn-primary btn-sm">View</a>`;
                    dataTableObj.row.add([escapeHtml(item.kode), escapeHtml(item.nama), html]);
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
