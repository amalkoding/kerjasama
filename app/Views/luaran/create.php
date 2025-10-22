<?php

use CodeIgniter\I18n\Time;
?>
<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="page-content">
    <div class="page-header">
        <h1>Tambah Luaran</h1>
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
                    <h4 class="widget-title">Form Tambah Luaran</h4>
                </div>
                <div class="widget-body">
                    <div class="widget-main">
                        <form id="createLuaranForm" class="form-horizontal" enctype="multipart/form-data">
                            <?= csrf_field() ?>
                            <div class="form-group">
                                <label class="control-label col-xs-12 col-sm-3">Aktivitas</label>
                                <div class="col-xs-12 col-sm-9">
                                    <select name="id_aktivitas" class="form-control" required>
                                        <option value="">Pilih Aktivitas</option>
                                        <?php foreach ($aktivitas as $akt): ?>
                                            <option value="<?= esc($akt['id']) ?>"><?= esc($akt['nama_aktivitas']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <span class="text-danger" id="id_aktivitas-error"></span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-xs-12 col-sm-3">Jenis Luaran</label>
                                <div class="col-xs-12 col-sm-9">
                                    <input type="text" name="jenis_luaran" class="form-control" required>
                                    <span class="text-danger" id="jenis_luaran-error"></span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-xs-12 col-sm-3">Target</label>
                                <div class="col-xs-12 col-sm-9">
                                    <input type="number" name="target" class="form-control" required>
                                    <span class="text-danger" id="target-error"></span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-xs-12 col-sm-3">Realisasi</label>
                                <div class="col-xs-12 col-sm-9">
                                    <input type="number" name="realisasi" class="form-control">
                                    <small class="help-block">Kosongkan jika belum ada realisasi.</small>
                                    <span class="text-danger" id="realisasi-error"></span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-xs-12 col-sm-3">Dokumen</label>
                                <div class="col-xs-12 col-sm-9">
                                    <input type="file" name="dokumen" class="form-control">
                                    <small class="help-block">Upload dokumen (opsional).</small>
                                    <span class="text-danger" id="dokumen-error"></span>
                                </div>
                            </div>
                            <div class="form-actions center">
                                <button type="submit" class="btn btn-primary" id="submitButton">
                                    <i class="ace-icon fa fa-save"></i> Simpan
                                </button>
                                <a href="<?= base_url('luaran') ?>" class="btn btn-default">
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
        $('#createLuaranForm').on('submit', function(e) {
            e.preventDefault();

            // Clear previous error messages
            $('.text-danger').text('');
            $('#submitButton').prop('disabled', true).html('<i class="ace-icon fa fa-spinner fa-spin"></i> Menyimpan...');

            // Collect form data using FormData for file upload
            var formData = new FormData(this);

            $.ajax({
                url: '<?= base_url('api/luaran') ?>',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(response) {
                    alert(response.message || 'Luaran berhasil ditambahkan.');
                    if (response.csrf_hash) {
                        $('input[name="<?= csrf_token() ?>"]').val(response.csrf_hash);
                    }
                    window.location.href = '<?= base_url('luaran') ?>';
                },
                error: function(xhr) {
                    $('#submitButton').prop('disabled', false).html('<i class="ace-icon fa fa-save"></i> Simpan');
                    let message = 'Terjadi kesalahan saat menyimpan luaran.';
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        $.each(xhr.responseJSON.errors, function(field, error) {
                            $('#' + field + '-error').text(error);
                        });
                        message = 'Periksa kesalahan pada formulir.';
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }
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