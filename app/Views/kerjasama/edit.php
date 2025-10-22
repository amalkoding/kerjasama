<?php

use CodeIgniter\I18n\Time;
?>
<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="page-content">
    <div class="page-header">
        <h1>Edit Kerjasama</h1>
    </div>
    <div class="row">
        <div class="col-xs-12">
            <?php if (session()->has('error')): ?>
                <div class="alert alert-danger"><?= esc(session('error')) ?></div>
            <?php endif; ?>
            <?php if (session()->has('success')): ?>
                <div class="alert alert-success"><?= esc(session('success')) ?></div>
            <?php endif; ?>
            <form id="editCombinedForm" class="form-horizontal" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= esc($kerjasama['id']) ?>">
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
                                            <input type="text" name="kode_dokumen" value="<?= esc($kerjasama['kode_dokumen']) ?>" class="form-control" required>
                                            <span class="text-danger" id="kode_dokumen-error"></span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-xs-12 col-sm-3">Judul Kerjasama</label>
                                        <div class="col-xs-12 col-sm-9">
                                            <input type="text" name="judul_kerjasama" value="<?= esc($kerjasama['judul_kerjasama']) ?>" class="form-control" required>
                                            <span class="text-danger" id="judul_kerjasama-error"></span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-xs-12 col-sm-3">Jenis Dokumen</label>
                                        <div class="col-xs-12 col-sm-9">
                                            <select name="jenis_dokumen" class="form-control" required>
                                                <option value="MoU" <?= $kerjasama['jenis_dokumen'] === 'MoU' ? 'selected' : '' ?>>MoU</option>
                                                <option value="PKS" <?= $kerjasama['jenis_dokumen'] === 'PKS' ? 'selected' : '' ?>>PKS</option>
                                                <option value="IA" <?= $kerjasama['jenis_dokumen'] === 'IA' ? 'selected' : '' ?>>IA</option>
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
                                                    <option value="<?= esc($inst['id']) ?>" <?= $kerjasama['id_instansi'] == $inst['id'] ? 'selected' : '' ?>>
                                                        <?= esc($inst['nama_instansi']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <span class="text-danger" id="id_instansi-error"></span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-xs-12 col-sm-3">Status Kerjasama</label>
                                        <div class="col-xs-12 col-sm-9">
                                            <select name="status_kerjasama" class="form-control" required>
                                                <option value="Berlaku" <?= $kerjasama['status_kerjasama'] === 'Berlaku' ? 'selected' : '' ?>>Berlaku</option>
                                                <option value="Kadaluarsa" <?= $kerjasama['status_kerjasama'] === 'Kadaluarsa' ? 'selected' : '' ?>>Kadaluarsa</option>
                                            </select>
                                            <span class="text-danger" id="status_kerjasama-error"></span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-xs-12 col-sm-3">Tanggal Mulai</label>
                                        <div class="col-xs-12 col-sm-9">
                                            <input type="date" name="tanggal_mulai" value="<?= esc($kerjasama['tanggal_mulai']) ?>" class="form-control" required>
                                            <span class="text-danger" id="tanggal_mulai-error"></span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-xs-12 col-sm-3">Tanggal Selesai</label>
                                        <div class="col-xs-12 col-sm-9">
                                            <input type="date" name="tanggal_selesai" value="<?= esc($kerjasama['tanggal_selesai']) ?>" class="form-control" required>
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
                                        <?php foreach ($dokumen as $index => $doc): ?>
                                            <div class="dokumen-entry">
                                                <input type="hidden" name="dokumen[<?= $index ?>][id]" value="<?= esc($doc['id']) ?>">
                                                <div class="form-group">
                                                    <label class="control-label col-xs-12 col-sm-3">Nama File</label>
                                                    <div class="col-xs-12 col-sm-9">
                                                        <input type="text" name="dokumen[<?= $index ?>][nama_file]" value="<?= esc($doc['nama_file']) ?>" class="form-control">
                                                        <span class="text-danger" id="dokumen-<?= $index ?>-nama_file-error"></span>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label col-xs-12 col-sm-3">File Dokumen</label>
                                                    <div class="col-xs-12 col-sm-9">
                                                        <input type="file" name="dokumen[<?= $index ?>][file]" class="form-control" accept=".pdf,.doc,.docx">
                                                        <?php if (!empty($doc['path_file'])): ?>
                                                            <span>Current: <a href="<?= base_url($doc['path_file']) ?>" target="_blank"><?= esc($doc['nama_file']) ?></a></span>
                                                        <?php endif; ?>
                                                        <span class="text-danger" id="dokumen-<?= $index ?>-file-error"></span>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <div class="col-xs-12 col-sm-9 col-sm-offset-3">
                                                        <button type="button" class="btn btn-danger btn-sm remove-dokumen" <?= $index === 0 ? 'disabled' : '' ?>>Hapus Dokumen</button>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                        <?php if (empty($dokumen)): ?>
                                            <div class="dokumen-entry">
                                                <input type="hidden" name="dokumen[0][id]" value="">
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
                                        <?php endif; ?>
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
                                        <?php foreach ($aktivitas as $index => $act): ?>
                                            <div class="aktivitas-entry">
                                                <input type="hidden" name="aktivitas[<?= $index ?>][id]" value="<?= esc($act['id']) ?>">
                                                <div class="form-group">
                                                    <label class="control-label col-xs-12 col-sm-3">Nama Aktivitas</label>
                                                    <div class="col-xs-12 col-sm-9">
                                                        <input type="text" name="aktivitas[<?= $index ?>][nama_aktivitas]" value="<?= esc($act['nama_aktivitas']) ?>" class="form-control">
                                                        <span class="text-danger" id="aktivitas-<?= $index ?>-nama_aktivitas-error"></span>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label col-xs-12 col-sm-3">Tanggal Mulai</label>
                                                    <div class="col-xs-12 col-sm-9">
                                                        <input type="date" name="aktivitas[<?= $index ?>][tanggal_mulai]" value="<?= esc($act['tanggal_mulai']) ?>" class="form-control">
                                                        <span class="text-danger" id="aktivitas-<?= $index ?>-tanggal_mulai-error"></span>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label col-xs-12 col-sm-3">Tanggal Selesai</label>
                                                    <div class="col-xs-12 col-sm-9">
                                                        <input type="date" name="aktivitas[<?= $index ?>][tanggal_selesai]" value="<?= esc($act['tanggal_selesai']) ?>" class="form-control">
                                                        <span class="text-danger" id="aktivitas-<?= $index ?>-tanggal_selesai-error"></span>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <div class="col-xs-12 col-sm-9 col-sm-offset-3">
                                                        <button type="button" class="btn btn-danger btn-sm remove-aktivitas" <?= $index === 0 ? 'disabled' : '' ?>>Hapus Aktivitas</button>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                        <?php if (empty($aktivitas)): ?>
                                            <div class="aktivitas-entry">
                                                <input type="hidden" name="aktivitas[0][id]" value="">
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
                                        <?php endif; ?>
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
                                        <?php foreach ($penggiat as $index => $peng): ?>
                                            <div class="penggiat-entry">
                                                <input type="hidden" name="penggiat[<?= $index ?>][id]" value="<?= esc($peng['id']) ?>">
                                                <div class="form-group">
                                                    <label class="control-label col-xs-12 col-sm-3">Nama Instansi</label>
                                                    <div class="col-xs-12 col-sm-9">
                                                        <input type="text" name="penggiat[<?= $index ?>][nama_instansi]" value="<?= esc($peng['nama_instansi']) ?>" class="form-control">
                                                        <span class="text-danger" id="penggiat-<?= $index ?>-nama_instansi-error"></span>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label col-xs-12 col-sm-3">Alamat</label>
                                                    <div class="col-xs-12 col-sm-9">
                                                        <textarea name="penggiat[<?= $index ?>][alamat]" class="form-control"><?= esc($peng['alamat']) ?></textarea>
                                                        <span class="text-danger" id="penggiat-<?= $index ?>-alamat-error"></span>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label col-xs-12 col-sm-3">Nama</label>
                                                    <div class="col-xs-12 col-sm-9">
                                                        <input type="text" name="penggiat[<?= $index ?>][nama]" value="<?= esc($peng['nama']) ?>" class="form-control">
                                                        <span class="text-danger" id="penggiat-<?= $index ?>-nama-error"></span>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label col-xs-12 col-sm-3">Jabatan</label>
                                                    <div class="col-xs-12 col-sm-9">
                                                        <input type="text" name="penggiat[<?= $index ?>][jabatan]" value="<?= esc($peng['jabatan']) ?>" class="form-control">
                                                        <span class="text-danger" id="penggiat-<?= $index ?>-jabatan-error"></span>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <div class="col-xs-12 col-sm-9 col-sm-offset-3">
                                                        <button type="button" class="btn btn-danger btn-sm remove-penggiat" <?= $index === 0 ? 'disabled' : '' ?>>Hapus Penggiat</button>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                        <?php if (empty($penggiat)): ?>
                                            <div class="penggiat-entry">
                                                <input type="hidden" name="penggiat[0][id]" value="">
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
                                        <?php endif; ?>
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
        // Dynamic Dokumen Kerjasama
        let dokumenIndex = <?= count($dokumen) ?: 1 ?>;
        $('#add-dokumen').on('click', function() {
            const dokumenHtml = `
                <div class="dokumen-entry">
                    <input type="hidden" name="dokumen[${dokumenIndex}][id]" value="">
                    <div class="form-group">
                        <label class="control-label col-xs-12 col-sm-3">Nama File</label>
                        <div class="col-xs-12 col-sm-9">
                            <input type="text" name="dokumen[${dokumenIndex}][nama_file]" class="form-control">
                            <span class="text-danger" id="dokumen-${dokumenIndex}-nama_file-error"></span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-xs-12 col-sm-3">File Dokumen</label>
                        <div class="col-xs-12 col-sm-9">
                            <input type="file" name="dokumen[${dokumenIndex}][file]" class="form-control" accept=".pdf,.doc,.docx">
                            <span class="text-danger" id="dokumen-${dokumenIndex}-file-error"></span>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-xs-12 col-sm-9 col-sm-offset-3">
                            <button type="button" class="btn btn-danger btn-sm remove-dokumen">Hapus Dokumen</button>
                        </div>
                    </div>
                </div>`;
            $('#dokumen-container').append(dokumenHtml);
            dokumenIndex++;
        });

        $(document).on('click', '.remove-dokumen', function() {
            if ($('.dokumen-entry').length > 1) {
                $(this).closest('.dokumen-entry').remove();
            }
        });

        // Dynamic Aktivitas Kerjasama
        let aktivitasIndex = <?= count($aktivitas) ?: 1 ?>;
        $('#add-aktivitas').on('click', function() {
            const aktivitasHtml = `
                <div class="aktivitas-entry">
                    <input type="hidden" name="aktivitas[${aktivitasIndex}][id]" value="">
                    <div class="form-group">
                        <label class="control-label col-xs-12 col-sm-3">Nama Aktivitas</label>
                        <div class="col-xs-12 col-sm-9">
                            <input type="text" name="aktivitas[${aktivitasIndex}][nama_aktivitas]" class="form-control">
                            <span class="text-danger" id="aktivitas-${aktivitasIndex}-nama_aktivitas-error"></span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-xs-12 col-sm-3">Tanggal Mulai</label>
                        <div class="col-xs-12 col-sm-9">
                            <input type="date" name="aktivitas[${aktivitasIndex}][tanggal_mulai]" class="form-control">
                            <span class="text-danger" id="aktivitas-${aktivitasIndex}-tanggal_mulai-error"></span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-xs-12 col-sm-3">Tanggal Selesai</label>
                        <div class="col-xs-12 col-sm-9">
                            <input type="date" name="aktivitas[${aktivitasIndex}][tanggal_selesai]" class="form-control">
                            <span class="text-danger" id="aktivitas-${aktivitasIndex}-tanggal_selesai-error"></span>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-xs-12 col-sm-9 col-sm-offset-3">
                            <button type="button" class="btn btn-danger btn-sm remove-aktivitas">Hapus Aktivitas</button>
                        </div>
                    </div>
                </div>`;
            $('#aktivitas-container').append(aktivitasHtml);
            aktivitasIndex++;
        });

        $(document).on('click', '.remove-aktivitas', function() {
            if ($('.aktivitas-entry').length > 1) {
                $(this).closest('.aktivitas-entry').remove();
            }
        });

        // Dynamic Penggiat Kerjasama
        let penggiatIndex = <?= count($penggiat) ?: 1 ?>;
        $('#add-penggiat').on('click', function() {
            const penggiatHtml = `
                <div class="penggiat-entry">
                    <input type="hidden" name="penggiat[${penggiatIndex}][id]" value="">
                    <div class="form-group">
                        <label class="control-label col-xs-12 col-sm-3">Nama Instansi</label>
                        <div class="col-xs-12 col-sm-9">
                            <input type="text" name="penggiat[${penggiatIndex}][nama_instansi]" class="form-control">
                            <span class="text-danger" id="penggiat-${penggiatIndex}-nama_instansi-error"></span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-xs-12 col-sm-3">Alamat</label>
                        <div class="col-xs-12 col-sm-9">
                            <textarea name="penggiat[${penggiatIndex}][alamat]" class="form-control"></textarea>
                            <span class="text-danger" id="penggiat-${penggiatIndex}-alamat-error"></span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-xs-12 col-sm-3">Nama</label>
                        <div class="col-xs-12 col-sm-9">
                            <input type="text" name="penggiat[${penggiatIndex}][nama]" class="form-control">
                            <span class="text-danger" id="penggiat-${penggiatIndex}-nama-error"></span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-xs-12 col-sm-3">Jabatan</label>
                        <div class="col-xs-12 col-sm-9">
                            <input type="text" name="penggiat[${penggiatIndex}][jabatan]" class="form-control">
                            <span class="text-danger" id="penggiat-${penggiatIndex}-jabatan-error"></span>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-xs-12 col-sm-9 col-sm-offset-3">
                            <button type="button" class="btn btn-danger btn-sm remove-penggiat">Hapus Penggiat</button>
                        </div>
                    </div>
                </div>`;
            $('#penggiat-container').append(penggiatHtml);
            penggiatIndex++;
        });

        $(document).on('click', '.remove-penggiat', function() {
            if ($('.penggiat-entry').length > 1) {
                $(this).closest('.penggiat-entry').remove();
            }
        });

        // Form Submission with Client-Side Validation
        $('#editCombinedForm').on('submit', function(e) {
            e.preventDefault();
            $('.text-danger').text('');
            let valid = true;

            // Validate Dokumen Kerjasama
            $('.dokumen-entry').each(function(index) {
                const namaFile = $(this).find(`input[name="dokumen[${index}][nama_file]"]`).val().trim();
                const fileInput = $(this).find(`input[name="dokumen[${index}][file]"]`)[0];
                const dokumenId = $(this).find(`input[name="dokumen[${index}][id]"]`).val();

                // Skip jika semuanya kosong (untuk new entry)
                if (!namaFile && (!fileInput.files || fileInput.files.length === 0) && !dokumenId) {
                    return;
                }

                // Require file untuk new doc jika nama_file diisi
                if (!dokumenId && namaFile && (!fileInput.files || fileInput.files.length === 0)) {
                    $(`#dokumen-${index}-file-error`).text('File diperlukan jika nama file diisi untuk dokumen baru.');
                    valid = false;
                }

                // Jika file diunggah (untuk new atau existing), check type dan size
                if (fileInput.files && fileInput.files.length > 0) {
                    const file = fileInput.files[0];
                    const allowedTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
                    if (!allowedTypes.includes(file.type)) {
                        $(`#dokumen-${index}-file-error`).text('File harus berupa PDF, DOC, atau DOCX.');
                        valid = false;
                    }
                    if (file.size > 5 * 1024 * 1024) {
                        $(`#dokumen-${index}-file-error`).text('Ukuran file maksimum adalah 5MB.');
                        valid = false;
                    }
                }
            });

            // Validate Aktivitas Kerjasama (simplified)
            $('.aktivitas-entry').each(function(index) {
                const namaAktivitas = $(this).find(`input[name="aktivitas[${index}][nama_aktivitas]"]`).val().trim();
                if (namaAktivitas) {
                    const tanggalMulai = $(this).find(`input[name="aktivitas[${index}][tanggal_mulai]"]`).val();
                    const tanggalSelesai = $(this).find(`input[name="aktivitas[${index}][tanggal_selesai]"]`).val();
                    if (!tanggalMulai || !tanggalSelesai) {
                        $(`#aktivitas-${index}-tanggal_mulai-error`).text('Tanggal Mulai dan Selesai diperlukan jika ada Nama Aktivitas.');
                        valid = false;
                    }
                }
            });

            // Validate Penggiat Kerjasama (simplified)
            $('.penggiat-entry').each(function(index) {
                const namaInstansi = $(this).find(`input[name="penggiat[${index}][nama_instansi]"]`).val().trim();
                if (namaInstansi) {
                    const nama = $(this).find(`input[name="penggiat[${index}][nama]"]`).val().trim();
                    if (!nama) {
                        $(`#penggiat-${index}-nama-error`).text('Nama diperlukan jika ada Nama Instansi.');
                        valid = false;
                    }
                }
            });

            if (!valid) {
                $('#submitButton').prop('disabled', false).html('<i class="ace-icon fa fa-save"></i> Simpan Semua');
                alert('Periksa kesalahan pada formulir.');
                return;
            }

            $('#submitButton').prop('disabled', true).html('<i class="ace-icon fa fa-spinner fa-spin"></i> Menyimpan...');
            const formData = new FormData(this);

            // Tambahkan informasi path_file yang ada untuk dokumen yang sudah ada
            $('.dokumen-entry').each(function(index) {
                const dokumenId = $(this).find(`input[name="dokumen[${index}][id]"]`).val();
                const currentPath = $(this).find('span:contains("Current:")').next('a').attr('href');
                if (dokumenId && currentPath) {
                    formData.append(`dokumen[${index}][path_file]`, currentPath.replace(<?= json_encode(base_url()) ?>, ''));
                }
            });

            $.ajax({
                url: '<?= base_url('api/kerjasama/combined_edit/') ?>' + $('input[name="id"]').val(),
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                dataType: 'json',
                success: function(response) {
                    alert(response.message || 'Kerjasama dan data terkait berhasil diperbarui.');
                    if (response.csrf_hash) {
                        $('input[name="<?= csrf_token() ?>"]').val(response.csrf_hash);
                    }
                    window.location.href = '<?= base_url('kerjasama') ?>';
                },
                error: function(xhr) {
                    $('#submitButton').prop('disabled', false).html('<i class="ace-icon fa fa-save"></i> Simpan Semua');
                    let message = 'Terjadi kesalahan saat memperbarui data.';
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        $.each(xhr.responseJSON.errors, function(field, error) {
                            if (field.includes('.')) {
                                const [section, index, subfield] = field.split('.');
                                $(`#${section}-${index}-${subfield}-error`).text(error);
                            } else {
                                $(`#${field}-error`).text(error);
                            }
                        });
                        message = 'Periksa kesalahan pada formulir.';
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }
                    console.log('Error response:', xhr.responseJSON); // Tambahkan log untuk debug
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