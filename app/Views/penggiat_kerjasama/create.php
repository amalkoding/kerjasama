<?php

use CodeIgniter\I18n\Time;
?>
<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="page-content">
    <div class="page-header">
        <h1>Tambah Penggiat Kerjasama</h1>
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
                    <h4 class="widget-title">Form Tambah Penggiat Kerjasama</h4>
                </div>
                <div class="widget-body">
                    <div class="widget-main">
                        <form id="createPenggiatForm" class="form-horizontal">
                            <?= csrf_field() ?>
                            <div class="form-group">
                                <label class="control-label col-xs-12 col-sm-3">Kerjasama</label>
                                <div class="col-xs-12 col-sm-9">
                                    <select name="id_kerjasama" class="form-control" required>
                                        <option value="">Pilih Kerjasama</option>
                                        <?php foreach ($kerjasama as $k): ?>
                                            <option value="<?= esc($k['id']) ?>"><?= esc($k['judul_kerjasama'] ?? $k['id']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <span class="text-danger" id="id_kerjasama-error"></span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-xs-12 col-sm-3">Nama Instansi</label>
                                <div class="col-xs-12 col-sm-9">
                                    <input type="text" name="nama_instansi" class="form-control" required>
                                    <span class="text-danger" id="nama_instansi-error"></span>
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
                                <label class="control-label col-xs-12 col-sm-3">Nama</label>
                                <div class="col-xs-12 col-sm-9">
                                    <input type="text" name="nama" class="form-control" required>
                                    <span class="text-danger" id="nama-error"></span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-xs-12 col-sm-3">Jabatan</label>
                                <div class="col-xs-12 col-sm-9">
                                    <input type="text" name="jabatan" class="form-control" required>
                                    <span class="text-danger" id="jabatan-error"></span>
                                </div>
                            </div>
                            <div class="form-actions center">
                                <button type="submit" class="btn btn-primary" id="submitButton">
                                    <i class="ace-icon fa fa-save"></i> Simpan
                                </button>
                                <a href="<?= base_url('penggiat_kerjasama') ?>" class="btn btn-default">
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
        $('#createPenggiatForm').on('submit', function(e) {
            e.preventDefault();

            // Clear previous error messages
            $('.text-danger').text('');
            $('#submitButton').prop('disabled', true).html('<i class="ace-icon fa fa-spinner fa-spin"></i> Menyimpan...');

            // Collect form data
            var formData = {
                id_kerjasama: $('select[name="id_kerjasama"]').val(),
                nama_instansi: $('input[name="nama_instansi"]').val(),
                alamat: $('textarea[name="alamat"]').val(),
                nama: $('input[name="nama"]').val(),
                jabatan: $('input[name="jabatan"]').val(),
                '<?= csrf_token() ?>': $('input[name="<?= csrf_token() ?>"]').val()
            };

            $.ajax({
                url: '<?= base_url('api/penggiat_kerjasama') ?>',
                type: 'POST',
                data: JSON.stringify(formData),
                contentType: 'application/json',
                dataType: 'json',
                success: function(response) {
                    alert(response.message || 'Penggiat Kerjasama berhasil ditambahkan.');
                    if (response.csrf_hash) {
                        $('input[name="<?= csrf_token() ?>"]').val(response.csrf_hash);
                    }
                    window.location.href = '<?= base_url('penggiat_kerjasama') ?>';
                },
                error: function(xhr) {
                    $('#submitButton').prop('disabled', false).html('<i class="ace-icon fa fa-save"></i> Simpan');
                    let message = 'Terjadi kesalahan saat menyimpan penggiat kerjasama.';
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