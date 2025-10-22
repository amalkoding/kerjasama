<?php

use CodeIgniter\I18n\Time;
?>
<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="page-content">
    <div class="page-header">
        <h1>Edit Dokumen Kerjasama</h1>
    </div>
    <div class="row">
        <div class="col-xs-12">
            <?php if (session()->has('error')): ?>
                <div class="alert alert-danger"><?= esc(session('error')) ?></div>
            <?php endif; ?>
            <?php if (session()->has('success')): ?>
                <div class="alert alert-success"><?= esc(session('success')) ?></div>
            <?php endif; ?>
            <div class="widget-box">
                <div class="widget-header">
                    <h4 class="widget-title">Form Edit Dokumen Kerjasama</h4>
                </div>
                <div class="widget-body">
                    <div class="widget-main">
                        <form id="editDokumenForm" class="form-horizontal" enctype="multipart/form-data">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= esc($dokumen['id']) ?>">
                            <div class="form-group">
                                <label class="control-label col-xs-12 col-sm-3">Kerjasama</label>
                                <div class="col-xs-12 col-sm-9">
                                    <select name="id_kerjasama" class="form-control" required>
                                        <option value="">Pilih Kerjasama</option>
                                        <?php foreach ($kerjasama as $k): ?>
                                            <option value="<?= esc($k['id']) ?>" <?= $k['id'] == $dokumen['id_kerjasama'] ? 'selected' : '' ?>>
                                                <?= esc($k['judul_kerjasama'] ?? $k['id']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <span class="text-danger" id="id_kerjasama-error"></span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-xs-12 col-sm-3">Nama File</label>
                                <div class="col-xs-12 col-sm-9">
                                    <input type="text" name="nama_file" value="<?= esc($dokumen['nama_file']) ?>" class="form-control" required>
                                    <span class="text-danger" id="nama_file-error"></span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-xs-12 col-sm-3">File Dokumen</label>
                                <div class="col-xs-12 col-sm-9">
                                    <input type="file" name="file" class="form-control" accept=".pdf,.doc,.docx">
                                    <small>Aktual: <?= esc(basename($dokumen['path_file'])) ?> (kosongkan jika tidak ingin mengganti)</small>
                                    <span class="text-danger" id="file-error"></span>
                                </div>
                            </div>
                            <div class="form-actions center">
                                <button type="submit" class="btn btn-primary" id="submitButton">
                                    <i class="ace-icon fa fa-save"></i> Simpan
                                </button>
                                <a href="<?= base_url('dokumen_kerjasama') ?>" class="btn btn-default">
                                    <i class="ace-icon fa fa-times"></i> Batal
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="text/javascript">
    jQuery(function($) {
        $('#editDokumenForm').on('submit', function(e) {
            e.preventDefault();

            // Clear previous error messages
            $('.text-danger').text('');
            $('#submitButton').prop('disabled', true).html('<i class="ace-icon fa fa-spinner fa-spin"></i> Menyimpan...');

            // Collect form data with FormData for file upload
            var formData = new FormData(this);
            formData.append('_method', 'PUT'); // Add this for method override in CI4

            $.ajax({
                url: '<?= base_url('api/dokumen_kerjasama/') ?>' + $('input[name="id"]').val(),
                type: 'POST', // Keep POST, but with _method=PUT
                data: formData,
                contentType: false,
                processData: false,
                dataType: 'json',
                success: function(response) {
                    alert(response.message || 'Dokumen Kerjasama berhasil diperbarui.');
                    if (response.csrf_hash) {
                        $('input[name="<?= csrf_token() ?>"]').val(response.csrf_hash);
                    }
                    window.location.href = '<?= base_url('dokumen_kerjasama') ?>';
                },
                error: function(xhr) {
                    $('#submitButton').prop('disabled', false).html('<i class="ace-icon fa fa-save"></i> Simpan');
                    let message = 'Terjadi kesalahan saat memperbarui dokumen kerjasama.';
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        $.each(xhr.responseJSON.errors, function(field, error) {
                            $('#' + field + '-error').text(error);
                        });
                        message = 'Periksa kesalahan pada formulir.';
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }
                    console.log('Error details:', xhr.responseJSON); // Log for debug
                    alert(message);
                    if (xhr.responseJSON && xhr.responseJSON.csrf_hash) {
                        $('input[name="<?= csrf_token() ?>"]').val(xhr.responseJSON.csrf_hash);
                    }
                }
            });
        });
    });
</script>
<?= $this->endSection() ?>