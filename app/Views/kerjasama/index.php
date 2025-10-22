<?php

use CodeIgniter\I18n\Time;
?>
<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="page-header">
    <h1>Kelola Kerjasama</h1>
</div>
<div class="row">
    <div class="col-xs-12">
        <?php if (session()->has('success')): ?>
            <div class="alert alert-success"><?= esc(session('success')) ?></div>
        <?php endif; ?>
        <?php if (session()->has('error')): ?>
            <div class="alert alert-danger"><?= esc(session('error')) ?></div>
        <?php endif; ?>
        <div class="table-header">
            Daftar Kerjasama
            <a href="<?= base_url('kerjasama/create') ?>" class="btn btn-sm btn-success pull-right">
                <i class="ace-icon fa fa-plus"></i> Tambah Kerjasama
            </a>
        </div>
        <div class="clearfix">
            <div class="pull-right tableTools-container"></div>
        </div>
        <div>
            <table id="kerjasama-table" class="table table-striped table-bordered table-hover">
                <thead>
                    <tr>
                        <th><input type="checkbox" id="select-all"></th>
                        <th>No</th>
                        <th>Kode Dokumen</th>
                        <th>Judul Kerjasama</th>
                        <th>Jenis Dokumen</th>
                        <th>Nama Instansi</th>
                        <th>Status Kerjasama</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Selesai</th>
                        <th>Created At</th>
                        <th>Updated At</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Delete Selected Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="deleteModalLabel">Konfirmasi Hapus yang Dipilih</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <span id="delete-message">Apakah Anda yakin ingin menghapus kerjasama yang dipilih?</span>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">Hapus</button>
            </div>
        </div>
    </div>
</div>

<?= csrf_field() ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="text/javascript">
    jQuery(function($) {
        var myTable = $('#kerjasama-table').DataTable({
            bAutoWidth: false,
            aaSorting: [],
            processing: true,
            serverSide: true,
            ajax: {
                url: '<?= base_url('api/kerjasama/data') ?>',
                type: 'POST',
                data: function(d) {
                    d['<?= csrf_token() ?>'] = $('input[name="<?= csrf_token() ?>"]').val();
                    return d;
                },
                complete: function(xhr) {
                    var response = xhr.responseJSON;
                    if (response && response.csrf_hash) {
                        $('input[name="<?= csrf_token() ?>"]').val(response.csrf_hash);
                    }
                },
                error: function(xhr, error, thrown) {
                    console.error('AJAX Error:', xhr.status, error, thrown);
                    alert('Terjadi kesalahan saat memuat data: ' + (xhr.responseJSON?.message || xhr.responseText));
                }
            },
            columnDefs: [{
                orderable: false,
                searchable: false,
                targets: [0, 11]
            }],
            columns: [{
                    data: null,
                    defaultContent: '<input type="checkbox" class="select-row">',
                    orderable: false,
                    searchable: false
                },
                {
                    data: null,
                    render: function(data, type, row, meta) {
                        return meta.row + 1 + meta.settings._iDisplayStart;
                    },
                    searchable: false,
                    orderable: false
                },
                {
                    data: 'kode_dokumen',
                    defaultContent: ''
                },
                {
                    data: 'judul_kerjasama',
                    defaultContent: ''
                },
                {
                    data: 'jenis_dokumen',
                    defaultContent: ''
                },
                {
                    data: 'nama_instansi',
                    defaultContent: '',
                },
                {
                    data: 'status_kerjasama',
                    defaultContent: ''
                },
                {
                    data: 'tanggal_mulai',
                    defaultContent: 'N/A',
                    render: function(data) {
                        return data ? new Date(data).toLocaleDateString('id-ID', {
                            day: '2-digit',
                            month: '2-digit',
                            year: 'numeric'
                        }) : 'N/A';
                    }
                },
                {
                    data: 'tanggal_selesai',
                    defaultContent: 'N/A',
                    render: function(data) {
                        return data ? new Date(data).toLocaleDateString('id-ID', {
                            day: '2-digit',
                            month: '2-digit',
                            year: 'numeric'
                        }) : 'N/A';
                    }
                },
                {
                    data: 'created_at',
                    defaultContent: 'N/A',
                    render: function(data) {
                        return data ? new Date(data).toLocaleString('id-ID', {
                            day: '2-digit',
                            month: '2-digit',
                            year: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit'
                        }) : 'N/A';
                    }
                },
                {
                    data: 'updated_at',
                    defaultContent: 'N/A',
                    render: function(data) {
                        return data ? new Date(data).toLocaleString('id-ID', {
                            day: '2-digit',
                            month: '2-digit',
                            year: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit'
                        }) : 'N/A';
                    }
                },
                {
                    orderable: false,
                    defaultContent: '',
                    render: function(data, type, row) {
                        if (!row || !row.id) return '';
                        return '<div class="hidden-sm hidden-xs action-buttons">' +
                            '<a class="green" href="<?= base_url('kerjasama/edit/') ?>' + row.id + '">' +
                            '<i class="ace-icon fa fa-pencil bigger-130"></i>' +
                            '</a> ' +
                            '<a class="red delete-kerjasama" data-id="' + row.id + '" href="javascript:void(0)" title="Delete">' +
                            '<i class="ace-icon fa fa-trash-o bigger-130"></i>' +
                            '</a>' +
                            '</div>' +
                            '<div class="hidden-md hidden-lg">' +
                            '<div class="inline pos-rel">' +
                            '<button class="btn btn-minier btn-yellow dropdown-toggle" data-toggle="dropdown">' +
                            '<i class="ace-icon fa fa-caret-down icon-only bigger-120"></i>' +
                            '</button>' +
                            '<ul class="dropdown-menu dropdown-yellow dropdown-menu-right dropdown-caret dropdown-close">' +
                            '<li><a href="<?= base_url('kerjasama/edit/') ?>' + row.id + '" title="Edit"><i class="ace-icon fa fa-pencil-square-o bigger-120 green"></i></a></li>' +
                            '<li><a class="delete-kerjasama" data-id="' + row.id + '" href="javascript:void(0)" title="Delete"><i class="ace-icon fa fa-trash-o bigger-120 red"></i></a></li>' +
                            '</ul>' +
                            '</div>' +
                            '</div>';
                    }
                }
            ],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ entri",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
                infoEmpty: "Menampilkan 0 sampai 0 dari 0 entri",
                processing: "Memproses...",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Selanjutnya",
                    previous: "Sebelumnya"
                }
            }
        });

        $.fn.dataTable.Buttons.defaults.dom.container.className = 'dt-buttons btn-overlap btn-group btn-overlap';
        new $.fn.dataTable.Buttons(myTable, {
            buttons: [{
                    extend: 'colvis',
                    text: '<i class="fa fa-search bigger-110 blue"></i> <span class="hidden">Show/hide columns</span>',
                    className: 'btn btn-white btn-primary btn-bold',
                    columns: ':not(:first):not(:last)'
                },
                {
                    extend: 'copy',
                    text: '<i class="fa fa-copy bigger-110 pink"></i> <span class="hidden">Copy to clipboard</span>',
                    className: 'btn btn-white btn-primary btn-bold'
                },
                {
                    extend: 'csv',
                    text: '<i class="fa fa-database bigger-110 orange"></i> <span class="hidden">Export to CSV</span>',
                    className: 'btn btn-white btn-primary btn-bold'
                },
                {
                    extend: 'print',
                    text: '<i class="fa fa-print bigger-110 grey"></i> <span class="hidden">Print</span>',
                    className: 'btn btn-white btn-primary btn-bold',
                    autoPrint: false,
                    message: 'This print was produced using the Print button for DataTables'
                }
            ]
        });
        myTable.buttons().container().appendTo($('.tableTools-container'));

        var deleteBtn = $('<a class="dt-button buttons-delete btn btn-white btn-danger btn-bold" tabindex="0"><span><i class="fa fa-trash-o bigger-110 red"></i> <span>Hapus yang Dipilih</span></span></a>');
        deleteBtn.appendTo($('.tableTools-container .dt-buttons'));

        var defaultCopyAction = myTable.button(1).action();
        myTable.button(1).action(function(e, dt, button, config) {
            defaultCopyAction(e, dt, button, config);
            $('.dt-button-info').addClass('gritter-item-wrapper gritter-info gritter-center white');
        });

        var defaultColvisAction = myTable.button(0).action();
        myTable.button(0).action(function(e, dt, button, config) {
            defaultColvisAction(e, dt, button, config);
            if ($('.dt-button-collection > .dropdown-menu').length == 0) {
                $('.dt-button-collection')
                    .wrapInner('<ul class="dropdown-menu dropdown-light dropdown-caret dropdown-caret" />')
                    .find('a').attr('href', '#').wrap("<li />");
            }
            $('.dt-button-collection').appendTo('.tableTools-container .dt-buttons');
        });

        setTimeout(function() {
            $('.tableTools-container').find('a.dt-button').each(function() {
                var div = $(this).find(' > div').first();
                if (div.length == 1) div.tooltip({
                    container: 'body',
                    title: div.parent().text()
                });
                else $(this).tooltip({
                    container: 'body',
                    title: $(this).text()
                });
            });
        }, 500);

        $('#select-all').on('click', function() {
            $('.select-row').prop('checked', this.checked);
        });

        deleteBtn.on('click', function() {
            var selectedIds = $('.select-row:checked').map(function() {
                return myTable.row($(this).closest('tr')).data().id;
            }).get();

            if (selectedIds.length === 0) {
                alert('Pilih setidaknya satu kerjasama untuk dihapus.');
                return;
            }

            $('#delete-message').text('Apakah Anda yakin ingin menghapus ' + selectedIds.length + ' kerjasama yang dipilih?');
            $('#deleteModal').modal('show');
            $('#confirmDelete').data('ids', selectedIds);
        });

        $('#confirmDelete').on('click', function() {
            var selectedIds = $(this).data('ids');
            if (!selectedIds || selectedIds.length === 0) {
                alert('Tidak ada kerjasama yang dipilih.');
                $('#deleteModal').modal('hide');
                return;
            }

            $.ajax({
                url: '<?= base_url('api/kerjasama/delete-all') ?>',
                type: 'POST',
                data: {
                    ids: selectedIds,
                    '<?= csrf_token() ?>': $('input[name="<?= csrf_token() ?>"]').val()
                },
                dataType: 'json',
                success: function(response) {
                    $('#deleteModal').modal('hide');
                    myTable.ajax.reload();
                    alert(response.message || 'Kerjasama berhasil dihapus.');
                    if (response.csrf_hash) {
                        $('input[name="<?= csrf_token() ?>"]').val(response.csrf_hash);
                    }
                },
                error: function(xhr) {
                    console.error('AJAX Error:', xhr.status, xhr.responseText);
                    alert('Terjadi kesalahan saat menghapus kerjasama: ' + (xhr.responseJSON?.message || xhr.responseText));
                }
            });
        });

        $(document).on('click', '.delete-kerjasama', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            if (confirm('Apakah Anda yakin ingin menghapus kerjasama ini?')) {
                $.ajax({
                    url: '<?= base_url('api/kerjasama/') ?>' + id,
                    type: 'DELETE',
                    data: {
                        '<?= csrf_token() ?>': $('input[name="<?= csrf_token() ?>"]').val()
                    },
                    dataType: 'json',
                    success: function(response) {
                        myTable.ajax.reload();
                        alert(response.message || 'Kerjasama berhasil dihapus.');
                        if (response.csrf_hash) {
                            $('input[name="<?= csrf_token() ?>"]').val(response.csrf_hash);
                        }
                    },
                    error: function(xhr) {
                        console.error('AJAX Error:', xhr.status, xhr.responseText);
                        alert('Terjadi kesalahan saat menghapus kerjasama: ' + (xhr.responseJSON?.message || xhr.responseText));
                    }
                });
            }
        });

        $('[data-rel="tooltip"]').tooltip();
    });
</script>
<?= $this->endSection() ?>