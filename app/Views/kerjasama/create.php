<?php

use CodeIgniter\I18n\Time;

$role = session()->get('role'); // Mendapatkan role pengguna dari session
?>
<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="page-content">
    <div class="page-header">
        <h1>Tambah Kerjasama</h1>
    </div>
    <div class="row">
        <div class="col-xs-12">
            <?php if (session()->has('error')): ?>
                <div class="alert alert-danger"><?= esc(session('error')) ?></div>
            <?php endif; ?>
            <?php if (session()->has('success')): ?>
                <div class="alert alert-success"><?= esc(session('success')) ?></div>
            <?php endif; ?>
            <form id="createCombinedForm" class="form-horizontal" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="row">
                    <!-- Left Column: Kerjasama and Dokumen Kerjasama -->
                    <div class="col-md-6 col-xs-12">
                        <!-- Kerjasama Widget -->
                        <div class="widget-box">
                            <div class="widget-header header-color-blue">
                                <h4 class="widget-title lighter">Data Kerjasama</h4>
                            </div>
                            <div class="widget-body">
                                <div class="widget-main">
                                    <div class="form-group">
                                        <label class="control-label col-xs-12 col-sm-3">Kode Dokumen</label>
                                        <div class="col-xs-12 col-sm-9">
                                            <input type="text" name="kode_dokumen" class="form-control" required>
                                            <span class="text-danger" id="kode_dokumen-error"></span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-xs-12 col-sm-3">Judul Kerjasama</label>
                                        <div class="col-xs-12 col-sm-9">
                                            <input type="text" name="judul_kerjasama" class="form-control" required>
                                            <span class="text-danger" id="judul_kerjasama-error"></span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-xs-12 col-sm-3">Jenis Dokumen</label>
                                        <div class="col-xs-12 col-sm-9">
                                            <select name="jenis_dokumen" class="form-control" required>
                                                <?php if ($role != "admin_jurusan"): ?>
                                                    <option value="MoU">MoU</option>
                                                    <option value="IA">IA</option>
                                                <?php endif; ?>
                                                <option value="PKS">PKS</option>
                                            </select>
                                            <span class="text-danger" id="jenis_dokumen-error"></span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-xs-12 col-sm-3">Instansi</label>
                                        <div class="col-xs-12 col-sm-9">
                                            <select name="id_instansi" class="form-control" required>
                                                <option value="">Pilih Instansi</option>
                                                <?php foreach ($instansi as $inst): ?>
                                                    <option value="<?= esc($inst['id']) ?>"><?= esc($inst['nama_instansi']) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <span class="text-danger" id="id_instansi-error"></span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-xs-12 col-sm-3">Status Kerjasama</label>
                                        <div class="col-xs-12 col-sm-9">
                                            <select name="status_kerjasama" class="form-control" required>
                                                <option value="Berlaku">Berlaku</option>
                                                <option value="Kadaluarsa">Kadaluarsa</option>
                                            </select>
                                            <span class="text-danger" id="status_kerjasama-error"></span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-xs-12 col-sm-3">Tanggal Mulai</label>
                                        <div class="col-xs-12 col-sm-9">
                                            <input type="date" name="tanggal_mulai" class="form-control" required>
                                            <span class="text-danger" id="tanggal_mulai-error"></span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-xs-12 col-sm-3">Tanggal Selesai</label>
                                        <div class="col-xs-12 col-sm-9">
                                            <input type="date" name="tanggal_selesai" class="form-control" required>
                                            <span class="text-danger" id="tanggal_selesai-error"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Dokumen Kerjasama Widget -->
                        <div class="widget-box">
                            <div class="widget-header header-color-blue">
                                <h4 class="widget-title lighter">Dokumen Kerjasama</h4>
                            </div>
                            <div class="widget-body">
                                <div class="widget-main">
                                    <div id="dokumen-container">
                                        <div class="dokumen-entry">
                                            <div class="form-group">
                                                <label class="control-label col-xs-12 col-sm-3">Nama File</label>
                                                <div class="col-xs-12 col-sm-9">
                                                    <input type="text" name="dokumen[0][nama_file]" class="form-control">
                                                    <span class="text-danger" id="dokumen-0-nama_file-error"></span>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label col-xs-12 col-sm-3">File Dokumen</label>
                                                <div class="col-xs-12 col-sm-9">
                                                    <input type="file" name="dokumen[0][file]" class="form-control" accept=".pdf,.doc,.docx">
                                                    <span class="text-danger" id="dokumen-0-file-error"></span>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-xs-12 col-sm-9 col-sm-offset-3">
                                                    <button type="button" class="btn btn-danger btn-sm remove-dokumen" disabled>Hapus Dokumen</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="col-xs-12 col-sm-9 col-sm-offset-3">
                                            <button type="button" class="btn btn-success btn-sm" id="add-dokumen">
                                                <i class="ace-icon fa fa-plus"></i> Tambah Dokumen
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Aktivitas Kerjasama and Penggiat Kerjasama -->
                    <div class="col-md-6 col-xs-12">
                        <!-- Aktivitas Kerjasama Widget -->
                        <div class="widget-box">
                            <div class="widget-header header-color-blue">
                                <h4 class="widget-title lighter">Aktivitas Kerjasama</h4>
                            </div>
                            <div class="widget-body">
                                <div class="widget-main">
                                    <div id="aktivitas-container">
                                        <div class="aktivitas-entry">
                                            <div class="form-group">
                                                <label class="control-label col-xs-12 col-sm-3">Nama Aktivitas</label>
                                                <div class="col-xs-12 col-sm-9">
                                                    <input type="text" name="aktivitas[0][nama_aktivitas]" class="form-control">
                                                    <span class="text-danger" id="aktivitas-0-nama_aktivitas-error"></span>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label col-xs-12 col-sm-3">Tanggal Mulai</label>
                                                <div class="col-xs-12 col-sm-9">
                                                    <input type="date" name="aktivitas[0][tanggal_mulai]" class="form-control">
                                                    <span class="text-danger" id="aktivitas-0-tanggal_mulai-error"></span>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label col-xs-12 col-sm-3">Tanggal Selesai</label>
                                                <div class="col-xs-12 col-sm-9">
                                                    <input type="date" name="aktivitas[0][tanggal_selesai]" class="form-control">
                                                    <span class="text-danger" id="aktivitas-0-tanggal_selesai-error"></span>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-xs-12 col-sm-9 col-sm-offset-3">
                                                    <button type="button" class="btn btn-danger btn-sm remove-aktivitas" disabled>Hapus Aktivitas</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="col-xs-12 col-sm-9 col-sm-offset-3">
                                            <button type="button" class="btn btn-success btn-sm" id="add-aktivitas">
                                                <i class="ace-icon fa fa-plus"></i> Tambah Aktivitas
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Penggiat Kerjasama Widget -->
                        <div class="widget-box">
                            <div class="widget-header header-color-blue">
                                <h4 class="widget-title lighter">Penggiat Kerjasama</h4>
                            </div>
                            <div class="widget-body">
                                <div class="widget-main">
                                    <div id="penggiat-container">
                                        <div class="penggiat-entry">
                                            <div class="form-group">
                                                <label class="control-label col-xs-12 col-sm-3">Nama Instansi</label>
                                                <div class="col-xs-12 col-sm-9">
                                                    <input type="text" name="penggiat[0][nama_instansi]" class="form-control">
                                                    <span class="text-danger" id="penggiat-0-nama_instansi-error"></span>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label col-xs-12 col-sm-3">Alamat</label>
                                                <div class="col-xs-12 col-sm-9">
                                                    <textarea name="penggiat[0][alamat]" class="form-control"></textarea>
                                                    <span class="text-danger" id="penggiat-0-alamat-error"></span>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label col-xs-12 col-sm-3">Nama</label>
                                                <div class="col-xs-12 col-sm-9">
                                                    <input type="text" name="penggiat[0][nama]" class="form-control">
                                                    <span class="text-danger" id="penggiat-0-nama-error"></span>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label col-xs-12 col-sm-3">Jabatan</label>
                                                <div class="col-xs-12 col-sm-9">
                                                    <input type="text" name="penggiat[0][jabatan]" class="form-control">
                                                    <span class="text-danger" id="penggiat-0-jabatan-error"></span>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="col-xs-12 col-sm-9 col-sm-offset-3">
                                                    <button type="button" class="btn btn-danger btn-sm remove-penggiat" disabled>Hapus Penggiat</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="col-xs-12 col-sm-9 col-sm-offset-3">
                                            <button type="button" class="btn btn-success btn-sm" id="add-penggiat">
                                                <i class="ace-icon fa fa-plus"></i> Tambah Penggiat
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Single Submit Button -->
                <div class="form-actions center">
                    <button type="submit" class="btn btn-primary" id="submitButton">
                        <i class="ace-icon fa fa-save"></i> Simpan Semua
                    </button>
                    <a href="<?= base_url('kerjasama') ?>" class="btn btn-default">
                        <i class="ace-icon fa fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="text/javascript">
    jQuery(function($) {
        // Dynamic field counters
        let dokumenCount = 1;
        let aktivitasCount = 1;
        let penggiatCount = 1;

        // Add Dokumen
        $('#add-dokumen').click(function() {
            const dokumenHtml = `
                <div class="dokumen-entry">
                    <div class="form-group">
                        <label class="control-label col-xs-12 col-sm-3">Nama File</label>
                        <div class="col-xs-12 col-sm-9">
                            <input type="text" name="dokumen[${dokumenCount}][nama_file]" class="form-control">
                            <span class="text-danger" id="dokumen-${dokumenCount}-nama_file-error"></span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-xs-12 col-sm-3">File Dokumen</label>
                        <div class="col-xs-12 col-sm-9">
                            <input type="file" name="dokumen[${dokumenCount}][file]" class="form-control" accept=".pdf,.doc,.docx">
                            <span class="text-danger" id="dokumen-${dokumenCount}-file-error"></span>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-xs-12 col-sm-9 col-sm-offset-3">
                            <button type="button" class="btn btn-danger btn-sm remove-dokumen">Hapus Dokumen</button>
                        </div>
                    </div>
                </div>`;
            $('#dokumen-container').append(dokumenHtml);
            updateRemoveButtons('.dokumen-entry', '.remove-dokumen');
            dokumenCount++;
        });

        // Add Aktivitas
        $('#add-aktivitas').click(function() {
            const aktivitasHtml = `
                <div class="aktivitas-entry">
                    <div class="form-group">
                        <label class="control-label col-xs-12 col-sm-3">Nama Aktivitas</label>
                        <div class="col-xs-12 col-sm-9">
                            <input type="text" name="aktivitas[${aktivitasCount}][nama_aktivitas]" class="form-control">
                            <span class="text-danger" id="aktivitas-${aktivitasCount}-nama_aktivitas-error"></span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-xs-12 col-sm-3">Tanggal Mulai</label>
                        <div class="col-xs-12 col-sm-9">
                            <input type="date" name="aktivitas[${aktivitasCount}][tanggal_mulai]" class="form-control">
                            <span class="text-danger" id="aktivitas-${aktivitasCount}-tanggal_mulai-error"></span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-xs-12 col-sm-3">Tanggal Selesai</label>
                        <div class="col-xs-12 col-sm-9">
                            <input type="date" name="aktivitas[${aktivitasCount}][tanggal_selesai]" class="form-control">
                            <span class="text-danger" id="aktivitas-${aktivitasCount}-tanggal_selesai-error"></span>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-xs-12 col-sm-9 col-sm-offset-3">
                            <button type="button" class="btn btn-danger btn-sm remove-aktivitas">Hapus Aktivitas</button>
                        </div>
                    </div>
                </div>`;
            $('#aktivitas-container').append(aktivitasHtml);
            updateRemoveButtons('.aktivitas-entry', '.remove-aktivitas');
            aktivitasCount++;
        });

        // Add Penggiat
        $('#add-penggiat').click(function() {
            const penggiatHtml = `
                <div class="penggiat-entry">
                    <div class="form-group">
                        <label class="control-label col-xs-12 col-sm-3">Nama Instansi</label>
                        <div class="col-xs-12 col-sm-9">
                            <input type="text" name="penggiat[${penggiatCount}][nama_instansi]" class="form-control">
                            <span class="text-danger" id="penggiat-${penggiatCount}-nama_instansi-error"></span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-xs-12 col-sm-3">Alamat</label>
                        <div class="col-xs-12 col-sm-9">
                            <textarea name="penggiat[${penggiatCount}][alamat]" class="form-control"></textarea>
                            <span class="text-danger" id="penggiat-${penggiatCount}-alamat-error"></span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-xs-12 col-sm-3">Nama</label>
                        <div class="col-xs-12 col-sm-9">
                            <input type="text" name="penggiat[${penggiatCount}][nama]" class="form-control">
                            <span class="text-danger" id="penggiat-${penggiatCount}-nama-error"></span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-xs-12 col-sm-3">Jabatan</label>
                        <div class="col-xs-12 col-sm-9">
                            <input type="text" name="penggiat[${penggiatCount}][jabatan]" class="form-control">
                            <span class="text-danger" id="penggiat-${penggiatCount}-jabatan-error"></span>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-xs-12 col-sm-9 col-sm-offset-3">
                            <button type="button" class="btn btn-danger btn-sm remove-penggiat">Hapus Penggiat</button>
                        </div>
                    </div>
                </div>`;
            $('#penggiat-container').append(penggiatHtml);
            updateRemoveButtons('.penggiat-entry', '.remove-penggiat');
            penggiatCount++;
        });

        // Update Remove Buttons
        function updateRemoveButtons(entrySelector, buttonSelector) {
            const entries = $(entrySelector);
            entries.each(function(index) {
                $(this).find(buttonSelector).prop('disabled', entries.length === 1);
            });
        }

        // Remove Dokumen
        $(document).on('click', '.remove-dokumen', function() {
            $(this).closest('.dokumen-entry').remove();
            updateRemoveButtons('.dokumen-entry', '.remove-dokumen');
        });

        // Remove Aktivitas
        $(document).on('click', '.remove-aktivitas', function() {
            $(this).closest('.aktivitas-entry').remove();
            updateRemoveButtons('.aktivitas-entry', '.remove-aktivitas');
        });

        // Remove Penggiat
        $(document).on('click', '.remove-penggiat', function() {
            $(this).closest('.penggiat-entry').remove();
            updateRemoveButtons('.penggiat-entry', '.remove-penggiat');
        });

        // Initialize remove buttons
        updateRemoveButtons('.dokumen-entry', '.remove-dokumen');
        updateRemoveButtons('.aktivitas-entry', '.remove-aktivitas');
        updateRemoveButtons('.penggiat-entry', '.remove-penggiat');

        // Form Submission
        $('#createCombinedForm').on('submit', function(e) {
            e.preventDefault();

            $('.text-danger').text('');
            $('#submitButton').prop('disabled', true).html('<i class="ace-icon fa fa-spinner fa-spin"></i> Menyimpan...');

            const formData = new FormData(this);

            $.ajax({
                url: '<?= base_url('api/kerjasama/combined') ?>',
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                dataType: 'json',
                success: function(response) {
                    alert(response.message || 'Kerjasama dan data terkait berhasil ditambahkan.');
                    if (response.csrf_hash) {
                        $('input[name="<?= csrf_token() ?>"]').val(response.csrf_hash);
                    }
                    window.location.href = '<?= base_url('kerjasama') ?>';
                },
                error: function(xhr) {
                    $('#submitButton').prop('disabled', false).html('<i class="ace-icon fa fa-save"></i> Simpan Semua');
                    let message = 'Terjadi kesalahan saat menyimpan data.';
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        $.each(xhr.responseJSON.errors, function(field, error) {
                            const fieldParts = field.split('.');
                            if (fieldParts.length > 1) {
                                const [entity, index, subfield] = fieldParts;
                                $(`#${entity}-${index}-${subfield}-error`).text(error);
                            } else {
                                $(`#${field}-error`).text(error);
                            }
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