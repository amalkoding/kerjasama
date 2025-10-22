<?php

use CodeIgniter\I18n\Time;
?>
<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="page-content">
    <div class="page-header">
        <h1>Edit Pengajuan Kerjasama</h1>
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
                    <h4 class="widget-title">Form Edit Pengajuan Kerjasama</h4>
                </div>
                <div class="widget-body">
                    <div class="widget-main">
                        <form id="editPengajuanForm" class="form-horizontal">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= esc($pengajuan['id']) ?>">
                            <div class="form-group">
                                <label class="control-label col-xs-12 col-sm-3">Nama</label>
                                <div class="col-xs-12 col-sm-9">
                                    <input type="text" name="nama" value="<?= esc($pengajuan['nama']) ?>" class="form-control" required>
                                    <span class="text-danger" id="nama-error"></span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-xs-12 col-sm-3">Email</label>
                                <div class="col-xs-12 col-sm-9">
                                    <input type="email" name="email" value="<?= esc($pengajuan['email']) ?>" class="form-control" required>
                                    <span class="text-danger" id="email-error"></span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-xs-12 col-sm-3">Instansi</label>
                                <div class="col-xs-12 col-sm-9">
                                    <input type="text" name="instansi" value="<?= esc($pengajuan['instansi']) ?>" class="form-control" required>
                                    <span class="text-danger" id="instansi-error"></span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-xs-12 col-sm-3">Deskripsi</label>
                                <div class="col-xs-12 col-sm-9">
                                    <textarea name="deskripsi" class="form-control" required><?= esc($pengajuan['deskripsi']) ?></textarea>
                                    <span class="text-danger" id="deskripsi-error"></span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-xs-12 col-sm-3">Status</label>
                                <div class="col-xs-12 col-sm-9">
                                    <select name="status" class="form-control" required>
                                        <option value="">Pilih Status</option>
                                        <option value="pending" <?= $pengajuan['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="approved" <?= $pengajuan['status'] == 'approved' ? 'selected' : '' ?>>Approved</option>
                                        <option value="rejected" <?= $pengajuan['status'] == 'rejected' ? 'selected' : '' ?>>Rejected</option>
                                    </select>
                                    <span class="text-danger" id="status-error"></span>
                                </div>
                            </div>
                            <div class="form-actions center">
                                <button type="submit" class="btn btn-primary" id="submitButton">
                                    <i class="ace-icon fa fa-save"></i> Simpan
                                </button>
                                <a href="<?= base_url('pengajuan_kerjasama') ?>" class="btn btn-default">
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
        $('#editPengajuanForm').on('submit', function(e) {
            e.preventDefault();

            // Clear previous error messages
            $('.text-danger').text('');
            $('#submitButton').prop('disabled', true).html('<i class="ace-icon fa fa-spinner fa-spin"></i> Menyimpan...');

            // Collect form data
            var formData = {
                id: $('input[name="id"]').val(),
                nama: $('input[name="nama"]').val(),
                email: $('input[name="email"]').val(),
                instansi: $('input[name="instansi"]').val(),
                deskripsi: $('textarea[name="deskripsi"]').val(),
                status: $('select[name="status"]').val(),
                '<?= csrf_token() ?>': $('input[name="<?= csrf_token() ?>"]').val()
            };

            $.ajax({
                url: '<?= base_url('api/pengajuan_kerjasama/') ?>' + formData.id,
                type: 'PUT',
                data: JSON.stringify(formData),
                contentType: 'application/json',
                dataType: 'json',
                success: function(response) {
                    alert(response.message || 'Pengajuan Kerjasama berhasil diperbarui.');
                    if (response.csrf_hash) {
                        $('input[name="<?= csrf_token() ?>"]').val(response.csrf_hash);
                    }
                    window.location.href = '<?= base_url('pengajuan_kerjasama') ?>';
                },
                error: function(xhr) {
                    $('#submitButton').prop('disabled', false).html('<i class="ace-icon fa fa-save"></i> Simpan');
                    let message = 'Terjadi kesalahan saat memperbarui pengajuan kerjasama.';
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