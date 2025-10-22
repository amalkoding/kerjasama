<?php

use CodeIgniter\I18n\Time;
?>
<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="page-content">
    <div class="page-header">
        <h1>Tambah Instansi</h1>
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
                    <h4 class="widget-title">Form Tambah Instansi</h4>
                </div>
                <div class="widget-body">
                    <div class="widget-main">
                        <form id="createInstansiForm" class="form-horizontal">
                            <?= csrf_field() ?>
                            <div class="form-group">
                                <label class="control-label col-xs-12 col-sm-3">Nama Instansi</label>
                                <div class="col-xs-12 col-sm-9">
                                    <input type="text" name="nama_instansi" class="form-control" required>
                                    <span class="text-danger" id="nama_instansi-error"></span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-xs-12 col-sm-3">Jenis Instansi</label>
                                <div class="col-xs-12 col-sm-9">
                                    <select name="jenis_instansi" class="form-control" required>
                                        <option value="Perguruan Tinggi">Perguruan Tinggi</option>
                                        <option value="Industri/Perusahaan">Industri/Perusahaan</option>
                                        <option value="Kementerian/Lembaga">Kementerian/Lembaga</option>
                                        <option value="Organisasi Non-Profit">Organisasi Non-Profit</option>
                                        <option value="Internasional">Internasional</option>
                                    </select>
                                    <span class="text-danger" id="jenis_instansi-error"></span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-xs-12 col-sm-3">Alamat</label>
                                <div class="col-xs-12 col-sm-9">
                                    <textarea name="alamat" class="form-control" required></textarea>
                                    <span class="text-danger" id="alamat-error"></span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-xs-12 col-sm-3">Kontak Person</label>
                                <div class="col-xs-12 col-sm-9">
                                    <input type="text" name="kontak_person" class="form-control" required>
                                    <span class="text-danger" id="kontak_person-error"></span>
                                </div>
                            </div>
                            <div class="form-actions center">
                                <button type="submit" class="btn btn-primary" id="submitButton">
                                    <i class="ace-icon fa fa-save"></i> Simpan
                                </button>
                                <a href="<?= base_url('instansi') ?>" class="btn btn-default">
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
        $('#createInstansiForm').on('submit', function(e) {
            e.preventDefault();

            // Clear previous error messages
            $('.text-danger').text('');
            $('#submitButton').prop('disabled', true).html('<i class="ace-icon fa fa-spinner fa-spin"></i> Menyimpan...');

            // Collect form data
            var formData = {
                nama_instansi: $('input[name="nama_instansi"]').val(),
                jenis_instansi: $('select[name="jenis_instansi"]').val(),
                alamat: $('textarea[name="alamat"]').val(),
                kontak_person: $('input[name="kontak_person"]').val(),
                '<?= csrf_token() ?>': $('input[name="<?= csrf_token() ?>"]').val()
            };

            $.ajax({
                url: '<?= base_url('api/instansi') ?>',
                type: 'POST',
                data: JSON.stringify(formData),
                contentType: 'application/json',
                dataType: 'json',
                success: function(response) {
                    alert(response.message || 'Instansi berhasil ditambahkan.');
                    if (response.csrf_hash) {
                        $('input[name="<?= csrf_token() ?>"]').val(response.csrf_hash);
                    }
                    window.location.href = '<?= base_url('instansi') ?>';
                },
                error: function(xhr) {
                    $('#submitButton').prop('disabled', false).html('<i class="ace-icon fa fa-save"></i> Simpan');
                    let message = 'Terjadi kesalahan saat menyimpan instansi.';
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