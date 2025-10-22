<?php

use App\Models\PengajuanKerjasamaModel;

$model = new PengajuanKerjasamaModel();
$oneDayAgo = date('Y-m-d H:i:s', strtotime('-1 day'));
$newCount = $model->where('created_at >=', $oneDayAgo)->countAllResults();
$hasNew = $newCount > 0;
$badgeCount = $hasNew ? 1 : 0;
?>
<div class="navbar navbar-default" id="navbar">
    <script type="text/javascript">
        try {
            ace.settings.check('navbar', 'fixed')
        } catch (e) {}
    </script>
    <div class="navbar-container" id="navbar-container">
        <button type="button" class="navbar-toggle menu-toggler pull-left" id="menu-toggler" data-target="#sidebar">
            <span class="sr-only">Toggle sidebar</span>

            <span class="icon-bar"></span>

            <span class="icon-bar"></span>

            <span class="icon-bar"></span>
        </button>
        <div class="navbar-header pull-left">
            <a href="<?= site_url('dashboard') ?>" class="navbar-brand">
                <small><i class="fa fa-leaf"></i> Digital MoU</small>
            </a>
        </div>
        <div class="navbar-buttons navbar-header pull-right" role="navigation">
            <ul class="nav ace-nav">
                <li class="purple dropdown-modal">
                    <a data-toggle="dropdown" class="dropdown-toggle" href="#" aria-expanded="true">
                        <i class="ace-icon fa fa-bell"></i>
                        <?php if ($hasNew): ?>
                            <span class="badge badge-important"><?= $badgeCount ?></span>
                        <?php endif; ?>
                    </a>

                    <ul class="dropdown-menu-right dropdown-navbar navbar-pink dropdown-menu dropdown-caret dropdown-close">
                        <?php if ($hasNew): ?>
                            <li class="dropdown-header">
                                <i class="ace-icon fa fa-exclamation-triangle"></i>
                                <?= $badgeCount ?> Notification
                            </li>

                            <li class="dropdown-content ace-scroll" style="position: relative;">
                                <div class="scroll-track" style="display: none;">
                                    <div class="scroll-bar"></div>
                                </div>
                                <div class="scroll-content" style="">
                                    <ul class="dropdown-menu dropdown-navbar navbar-pink">
                                        <li>
                                            <a href="<?= site_url('pengajuan_kerjasama') ?>">
                                                <div class="clearfix">
                                                    <span class="pull-left">
                                                        <i class="btn btn-xs no-hover btn-pink fa fa-file-text"></i>
                                                        Pengajuan Kerjasama Baru
                                                    </span>
                                                    <span class="pull-right badge badge-info">+<?= $newCount ?></span>
                                                </div>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>

                            <li class="dropdown-footer">
                                <a href="<?= site_url('pengajuan_kerjasama') ?>">
                                    Lihat semua pengajuan
                                    <i class="ace-icon fa fa-arrow-right"></i>
                                </a>
                            </li>
                        <?php else: ?>
                            <li class="dropdown-header">
                                <i class="ace-icon fa fa-info-circle"></i>
                                Tidak ada notifikasi baru
                            </li>
                        <?php endif; ?>
                    </ul>
                </li>
                <li class="light-blue">
                    <a data-toggle="dropdown" href="#" class="dropdown-toggle">
                        <span class="user-info"><small>Welcome,</small> <?= session()->get('username') ?></span>
                        <i class="ace-icon fa fa-caret-down"></i>
                    </a>
                    <ul class="user-menu dropdown-menu-right dropdown-menu">
                        <li><a href="<?= site_url('auth/logout') ?>"><i class="ace-icon fa fa-power-off"></i> Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</div>