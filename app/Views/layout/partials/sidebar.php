<?php
$currentUrl = uri_string(); // Mendapatkan URL saat ini (misal: dashboard, user)
$role = session()->get('role'); // Mendapatkan role pengguna dari session

// Helper untuk mengecek apakah currentUrl termasuk dalam grup tertentu
$isKerjasamaActive = in_array($currentUrl, ['kerjasama', 'dokumen_kerjasama', 'penggiat_kerjasama']);
$isAktivitasActive = in_array($currentUrl, ['aktivitas_kerjasama', 'luaran']);
$isPengajuanActive = ($currentUrl === 'pengajuan_kerjasama');
?>

<div id="sidebar" class="sidebar responsive ace-save-state">
    <script type="text/javascript">
        try {
            ace.settings.loadState('sidebar');
        } catch (e) {}
    </script>
    <ul class="nav nav-list">
        <li class="<?= $currentUrl === 'dashboard' ? 'active' : '' ?>">
            <a href="<?= site_url('dashboard') ?>">
                <i class="menu-icon fa fa-home"></i>
                <span class="menu-text"> Dashboard </span>
            </a>
            <b class="arrow"></b>
        </li>

        <?php if ($role === 'admin'): ?>
            <!-- Admin: Mengelola seluruh data -->
            <li class="<?= $currentUrl === 'user' ? 'active' : '' ?>">
                <a href="<?= site_url('user') ?>">
                    <i class="menu-icon fa fa-user"></i>
                    <span class="menu-text"> Kelola Users </span>
                </a>
                <b class="arrow"></b>
            </li>
            <li class="<?= $currentUrl === 'instansi' ? 'active' : '' ?>">
                <a href="<?= site_url('instansi') ?>">
                    <i class="menu-icon fa fa-building"></i>
                    <span class="menu-text"> Kelola Instansi </span>
                </a>
                <b class="arrow"></b>
            </li>
            <li class="<?= $currentUrl === 'program' ? 'active' : '' ?>">
                <a href="<?= site_url('program') ?>">
                    <i class="menu-icon fa fa-tasks"></i>
                    <span class="menu-text"> Kelola Program </span>
                </a>
                <b class="arrow"></b>
            </li>
            <!-- Dropdown untuk Kerjasama -->
            <li class="<?= $isKerjasamaActive ? 'active open' : '' ?>">
                <a href="#" class="dropdown-toggle">
                    <i class="menu-icon fa fa-link"></i>
                    <span class="menu-text"> Kerjasama </span>
                    <b class="arrow fa fa-angle-down"></b>
                </a>
                <b class="arrow"></b>
                <ul class="submenu <?= $isKerjasamaActive ? '' : 'nav-hide' ?>">
                    <li class="<?= $currentUrl === 'kerjasama' ? 'active' : '' ?>">
                        <a href="<?= site_url('kerjasama') ?>">
                            <i class="menu-icon fa fa-caret-right"></i>
                            Kelola Kerjasama
                        </a>
                        <b class="arrow"></b>
                    </li>
                    <li class="<?= $currentUrl === 'dokumen_kerjasama' ? 'active' : '' ?>">
                        <a href="<?= site_url('dokumen_kerjasama') ?>">
                            <i class="menu-icon fa fa-caret-right"></i>
                            Kelola Dokumen
                        </a>
                        <b class="arrow"></b>
                    </li>
                    <li class="<?= $currentUrl === 'penggiat_kerjasama' ? 'active' : '' ?>">
                        <a href="<?= site_url('penggiat_kerjasama') ?>">
                            <i class="menu-icon fa fa-caret-right"></i>
                            Kelola Penggiat
                        </a>
                        <b class="arrow"></b>
                    </li>
                </ul>
            </li>
            <!-- Dropdown untuk Aktivitas -->
            <li class="<?= $isAktivitasActive ? 'active open' : '' ?>">
                <a href="#" class="dropdown-toggle">
                    <i class="menu-icon fa fa-calendar-check-o"></i>
                    <span class="menu-text"> Aktivitas </span>
                    <b class="arrow fa fa-angle-down"></b>
                </a>
                <b class="arrow"></b>
                <ul class="submenu <?= $isAktivitasActive ? '' : 'nav-hide' ?>">
                    <li class="<?= $currentUrl === 'aktivitas_kerjasama' ? 'active' : '' ?>">
                        <a href="<?= site_url('aktivitas_kerjasama') ?>">
                            <i class="menu-icon fa fa-caret-right"></i>
                            Kelola Aktivitas
                        </a>
                        <b class="arrow"></b>
                    </li>
                    <li class="<?= $currentUrl === 'luaran' ? 'active' : '' ?>">
                        <a href="<?= site_url('luaran') ?>">
                            <i class="menu-icon fa fa-caret-right"></i>
                            Kelola Luaran
                        </a>
                        <b class="arrow"></b>
                    </li>
                </ul>
            </li>
            <li class="<?= $isPengajuanActive ? 'active' : '' ?>">
                <a href="<?= site_url('pengajuan_kerjasama') ?>">
                    <i class="menu-icon fa fa-file-text"></i>
                    <span class="menu-text"> Kelola Pengajuan </span>
                </a>
                <b class="arrow"></b>
            </li>

        <?php elseif ($role === 'wakil_direktur'): ?>
            <!-- Wakil Direktur: Hanya melihat data -->
            <li class="<?= $currentUrl === 'instansi' ? 'active' : '' ?>">
                <a href="<?= site_url('instansi') ?>">
                    <i class="menu-icon fa fa-building"></i>
                    <span class="menu-text"> Lihat Instansi </span>
                </a>
                <b class="arrow"></b>
            </li>
            <li class="<?= $currentUrl === 'program' ? 'active' : '' ?>">
                <a href="<?= site_url('program') ?>">
                    <i class="menu-icon fa fa-tasks"></i>
                    <span class="menu-text"> Lihat Program </span>
                </a>
                <b class="arrow"></b>
            </li>
            <!-- Dropdown untuk Kerjasama -->
            <li class="<?= $isKerjasamaActive ? 'active open' : '' ?>">
                <a href="#" class="dropdown-toggle">
                    <i class="menu-icon fa fa-link"></i>
                    <span class="menu-text"> Lihat Kerjasama </span>
                    <b class="arrow fa fa-angle-down"></b>
                </a>
                <b class="arrow"></b>
                <ul class="submenu <?= $isKerjasamaActive ? '' : 'nav-hide' ?>">
                    <li class="<?= $currentUrl === 'kerjasama' ? 'active' : '' ?>">
                        <a href="<?= site_url('kerjasama') ?>">
                            <i class="menu-icon fa fa-caret-right"></i>
                            Lihat Kerjasama
                        </a>
                        <b class="arrow"></b>
                    </li>
                    <li class="<?= $currentUrl === 'dokumen_kerjasama' ? 'active' : '' ?>">
                        <a href="<?= site_url('dokumen_kerjasama') ?>">
                            <i class="menu-icon fa fa-caret-right"></i>
                            Lihat Dokumen
                        </a>
                        <b class="arrow"></b>
                    </li>
                    <li class="<?= $currentUrl === 'penggiat_kerjasama' ? 'active' : '' ?>">
                        <a href="<?= site_url('penggiat_kerjasama') ?>">
                            <i class="menu-icon fa fa-caret-right"></i>
                            Lihat Penggiat
                        </a>
                        <b class="arrow"></b>
                    </li>
                </ul>
            </li>
            <!-- Dropdown untuk Aktivitas -->
            <li class="<?= $isAktivitasActive ? 'active open' : '' ?>">
                <a href="#" class="dropdown-toggle">
                    <i class="menu-icon fa fa-calendar-check-o"></i>
                    <span class="menu-text"> Lihat Aktivitas </span>
                    <b class="arrow fa fa-angle-down"></b>
                </a>
                <b class="arrow"></b>
                <ul class="submenu <?= $isAktivitasActive ? '' : 'nav-hide' ?>">
                    <li class="<?= $currentUrl === 'aktivitas_kerjasama' ? 'active' : '' ?>">
                        <a href="<?= site_url('aktivitas_kerjasama') ?>">
                            <i class="menu-icon fa fa-caret-right"></i>
                            Lihat Aktivitas
                        </a>
                        <b class="arrow"></b>
                    </li>
                    <li class="<?= $currentUrl === 'luaran' ? 'active' : '' ?>">
                        <a href="<?= site_url('luaran') ?>">
                            <i class="menu-icon fa fa-caret-right"></i>
                            Lihat Luaran
                        </a>
                        <b class="arrow"></b>
                    </li>
                </ul>
            </li>
            <li class="<?= $isPengajuanActive ? 'active' : '' ?>">
                <a href="<?= site_url('pengajuan_kerjasama') ?>">
                    <i class="menu-icon fa fa-file-text"></i>
                    <span class="menu-text"> Lihat Pengajuan </span>
                </a>
                <b class="arrow"></b>
            </li>

        <?php elseif ($role === 'admin_jurusan'): ?>
            <!-- Admin Jurusan: Hanya mengelola kerjasama -->
            <li class="<?= $currentUrl === 'kerjasama' ? 'active' : '' ?>">
                <a href="<?= site_url('kerjasama') ?>">
                    <i class="menu-icon fa fa-link"></i>
                    <span class="menu-text"> Kelola Kerjasama </span>
                </a>
                <b class="arrow"></b>
            </li>
        <?php endif; ?>
    </ul>
    <div class="sidebar-toggle sidebar-collapse" id="sidebar-collapse">
        <i id="sidebar-toggle-icon" class="ace-icon fa fa-chevron-left ace-save-state" data-icon1="ace-icon fa fa-chevron-left" data-icon2="ace-icon fa fa-chevron-right"></i>
    </div>
</div>