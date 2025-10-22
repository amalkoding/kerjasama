<?php

use CodeIgniter\I18n\Time;
?>
<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="page-content">
    <div class="page-header">
        <h1>Edit Penggiat Kerjasama</h1>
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
                    <h4 class="widget-title">Form Edit Penggiat Kerjasama</h4>
                </div>
                <div class="widget-body">
                    <div class="widget-main">
                        <form id="editPenggiatForm" class="form-horizontal">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= esc($penggiat['id']) ?>">
                            <div class="form-group">
                                <label class="control-label col-xs-12 col-sm-3">Kerjasama</label>
                                <div class="col-xs-12 col-sm-9">
                                    <select name="id_kerjasama" class="form-control" required>
                                        <option value="">Pilih Kerjasama</option>
                                        <?php foreach ($kerjasama as $k): ?>
                                            <option value="<?= esc($k['id']) ?>" <?= $k['id'] == $penggiat['id_kerjasama'] ? 'selected' : '' ?>>
                                                <?= esc($k['judul_kerjasama'] ?? $k['id']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <span class="text-danger" id="id_kerjasama-error"></span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-xs-12 col-sm-3">Nama Instansi</label>
                                <div class="col-xs-12 col-sm-9">
                                    <input type="text" name="nama_instansi" value="<?= esc($penggiat['nama_instansi']) ?>" class="form-control" required>
                                    <span class="text-danger" id="nama_instansi-error"></span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-xs-12 col-sm-3">Alamat</label>
                                <div class="col-xs-12 col-sm-9">
                                    <textarea name="alamat" class="form-control" required><?= esc($penggiat['alamat']) ?></textarea>
                                    <span class="text-danger" id="alamat-error"></span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-xs-12 col-sm-3">Nama</label>
                                <div class="col-xs-12 col-sm-9">
                                    <input type="text" name="nama" value="<?= esc($penggiat['nama']) ?>" class="form-control" required>
                                    <span class="text-danger" id="nama-error"></span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-xs-12 col-sm-3">Jabatan</label>
                                <div class="col-xs-12 col-sm-9">
                                    <input type="text" name="jabatan" value="<?= esc($penggiat['jabatan']) ?>" class="form-control" required>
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
        $('#editPenggiatForm').on('submit', function(e) {
            e.preventDefault();

            // Clear previous error messages
            $('.text-danger').text('');
            $('#submitButton').prop('disabled', true).html('<i class="ace-icon fa fa-spinner fa-spin"></i> Menyimpan...');

            // Collect form data
            var formData = {
                id: $('input[name="id"]').val(),
                id_kerjasama: $('select[name="id_kerjasama"]').val(),
                nama_instansi: $('input[name="nama_instansi"]').val(),
                alamat: $('textarea[name="alamat"]').val(),
                nama: $('input[name="nama"]').val(),
                jabatan: $('input[name="jabatan"]').val(),
                '<?= csrf_token() ?>': $('input[name="<?= csrf_token() ?>"]').val()
            };

            $.ajax({
                url: '<?= base_url('api/penggiat_kerjasama/') ?>' + formData.id,
                type: 'PUT',
                data: JSON.stringify(formData),
                contentType: 'application/json',
                dataType: 'json',
                success: function(response) {
                    alert(response.message || 'Penggiat Kerjasama berhasil diperbarui.');
                    if (response.csrf_hash) {
                        $('input[name="<?= csrf_token() ?>"]').val(response.csrf_hash);
                    }
                    window.location.href = '<?= base_url('penggiat_kerjasama') ?>';
                },
                error: function(xhr) {
                    $('#submitButton').prop('disabled', false).html('<i class="ace-icon fa fa-save"></i> Simpan');
                    let message = 'Terjadi kesalahan saat memperbarui penggiat kerjasama.';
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