<?php

use CodeIgniter\I18n\Time;
?>
<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="page-content">
    <div class="ace-settings-container" id="ace-settings-container">
        <div class="btn btn-app btn-xs btn-warning ace-settings-btn" id="ace-settings-btn">
            <i class="ace-icon fa fa-cog bigger-130"></i>
        </div>
        <div class="ace-settings-box clearfix" id="ace-settings-box">
            <div class="pull-left width-50">
                <div class="ace-settings-item">
                    <div class="pull-left">
                        <select id="skin-colorpicker" class="hide">
                            <option data-skin="no-skin" value="#438EB9">#438EB9</option>
                            <option data-skin="skin-1" value="#222A2D">#222A2D</option>
                            <option data-skin="skin-2" value="#C6487E">#C6487E</option>
                            <option data-skin="skin-3" value="#D0D0D0">#D0D0D0</option>
                        </select>
                    </div>
                    <span>&nbsp; Choose Skin</span>
                </div>
                <div class="ace-settings-item">
                    <input type="checkbox" class="ace ace-checkbox-2 ace-save-state" id="ace-settings-navbar" autocomplete="off" />
                    <label class="lbl" for="ace-settings-navbar"> Fixed Navbar</label>
                </div>
                <div class="ace-settings-item">
                    <input type="checkbox" class="ace ace-checkbox-2 ace-save-state" id="ace-settings-sidebar" autocomplete="off" />
                    <label class="lbl" for="ace-settings-sidebar"> Fixed Sidebar</label>
                </div>
                <div class="ace-settings-item">
                    <input type="checkbox" class="ace ace-checkbox-2 ace-save-state" id="ace-settings-breadcrumbs" autocomplete="off" />
                    <label class="lbl" for="ace-settings-breadcrumbs"> Fixed Breadcrumbs</label>
                </div>
                <div class="ace-settings-item">
                    <input type="checkbox" class="ace ace-checkbox-2" id="ace-settings-rtl" autocomplete="off" />
                    <label class="lbl" for="ace-settings-rtl"> Right To Left (rtl)</label>
                </div>
                <div class="ace-settings-item">
                    <input type="checkbox" class="ace ace-checkbox-2 ace-save-state" id="ace-settings-add-container" autocomplete="off" />
                    <label class="lbl" for="ace-settings-add-container">
                        Inside
                        <b>.container</b>
                    </label>
                </div>
            </div><!-- /.pull-left -->
            <div class="pull-left width-50">
                <div class="ace-settings-item">
                    <input type="checkbox" class="ace ace-checkbox-2" id="ace-settings-hover" autocomplete="off" />
                    <label class="lbl" for="ace-settings-hover"> Submenu on Hover</label>
                </div>
                <div class="ace-settings-item">
                    <input type="checkbox" class="ace ace-checkbox-2" id="ace-settings-compact" autocomplete="off" />
                    <label class="lbl" for="ace-settings-compact"> Compact Sidebar</label>
                </div>
                <div class="ace-settings-item">
                    <input type="checkbox" class="ace ace-checkbox-2" id="ace-settings-highlight" autocomplete="off" />
                    <label class="lbl" for="ace-settings-highlight"> Alt. Active Item</label>
                </div>
            </div><!-- /.pull-left -->
        </div><!-- /.ace-settings-box -->
    </div><!-- /.ace-settings-container -->
    <div class="page-header">
        <h1>
            Dashboard
            <small>
                <i class="ace-icon fa fa-angle-double-right"></i>
                overview &amp; stats
            </small>
        </h1>
    </div><!-- /.page-header -->
    <div class="row">
        <div class="col-xs-12">
            <!-- PAGE CONTENT BEGINS -->
            <?php if (session()->has('success')): ?>
                <div class="alert alert-block alert-success">
                    <button type="button" class="close" data-dismiss="alert">
                        <i class="ace-icon fa fa-times"></i>
                    </button>
                    <i class="ace-icon fa fa-check green"></i>
                    <?= esc(session('success')) ?>
                </div>
            <?php endif; ?>
            <?php if (session()->has('error')): ?>
                <div class="alert alert-block alert-danger">
                    <button type="button" class="close" data-dismiss="alert">
                        <i class="ace-icon fa fa-times"></i>
                    </button>
                    <i class="ace-icon fa fa-exclamation-triangle red"></i>
                    <?= esc(session('error')) ?>
                </div>
            <?php endif; ?>
            <div class="row">
                <!-- Left Column (60%) -->
                <div class="col-sm-7">
                    <div class="infobox-container">
                        <div class="infobox infobox-green">
                            <div class="infobox-icon">
                                <i class="ace-icon fa fa-link"></i>
                            </div>
                            <div class="infobox-data">
                                <span class="infobox-data-number"><?= esc($stats['mou']) ?></span>
                                <div class="infobox-content">Total MoU</div>
                            </div>
                        </div>
                        <div class="infobox infobox-blue">
                            <div class="infobox-icon">
                                <i class="ace-icon fa fa-link"></i>
                            </div>
                            <div class="infobox-data">
                                <span class="infobox-data-number"><?= esc($stats['pks']) ?></span>
                                <div class="infobox-content">Total PKS</div>
                            </div>
                        </div>
                        <div class="infobox infobox-orange">
                            <div class="infobox-icon">
                                <i class="ace-icon fa fa-link"></i>
                            </div>
                            <div class="infobox-data">
                                <span class="infobox-data-number"><?= esc($stats['ia']) ?></span>
                                <div class="infobox-content">Total IA</div>
                            </div>
                        </div>
                        <div class="infobox infobox-red">
                            <div class="infobox-icon">
                                <i class="ace-icon fa fa-tasks"></i>
                            </div>
                            <div class="infobox-data">
                                <span class="infobox-data-number"><?= esc($stats['totalProgram']) ?></span>
                                <div class="infobox-content">Total Program</div>
                            </div>
                        </div>
                        <div class="infobox infobox-green">
                            <div class="infobox-icon">
                                <i class="ace-icon fa fa-upload"></i>
                            </div>
                            <div class="infobox-data">
                                <span class="infobox-data-number"><?= esc($stats['totalDokumen']) ?></span>
                                <div class="infobox-content">Total Dokumen</div>
                            </div>
                        </div>
                        <div class="infobox infobox-blue">
                            <div class="infobox-icon">
                                <i class="ace-icon fa fa-calendar-check-o"></i>
                            </div>
                            <div class="infobox-data">
                                <span class="infobox-data-number"><?= esc($stats['totalAktivitas']) ?></span>
                                <div class="infobox-content">Total Aktivitas</div>
                            </div>
                        </div>
                    </div>
                    <div class="space-6"></div>
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-signal"></i>
                                Kerjasama Distribution
                            </h5>
                            <div class="widget-toolbar no-border">
                                <div class="inline dropdown-hover">
                                    <button class="btn btn-minierಸ
minier btn-primary">
                                        <?= ucfirst($kerjasamaGraph['filter']) ?>
                                        <i class="ace-icon fa fa-angle-down icon-on-right bigger-110"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-125 dropdown-lighter dropdown-close dropdown-caret dropdown-menu-right">
                                        <li class="<?= $kerjasamaGraph['filter'] === 'harian' ? 'active' : '' ?>">
                                            <a href="<?= site_url('dashboard?filter=harian') ?>" class="blue">
                                                <i class="ace-icon fa fa-caret-right bigger-110">&nbsp;</i>
                                                Harian
                                            </a>
                                        </li>
                                        <li class="<?= $kerjasamaGraph['filter'] === 'mingguan' ? 'active' : '' ?>">
                                            <a href="<?= site_url('dashboard?filter=mingguan') ?>" class="blue">
                                                <i class="ace-icon fa fa-caret-right bigger-110 <?= $kerjasamaGraph['filter'] === 'mingguan' ? '' : 'invisible' ?>">&nbsp;</i>
                                                Mingguan
                                            </a>
                                        </li>
                                        <li class="<?= $kerjasamaGraph['filter'] === 'bulanan' ? 'active' : '' ?>">
                                            <a href="<?= site_url('dashboard?filter=bulanan') ?>" class="blue">
                                                <i class="ace-icon fa fa-caret-right bigger-110 <?= $kerjasamaGraph['filter'] === 'bulanan' ? '' : 'invisible' ?>">&nbsp;</i>
                                                Bulanan
                                            </a>
                                        </li>
                                        <li class="<?= $kerjasamaGraph['filter'] === 'tahunan' ? 'active' : '' ?>">
                                            <a href="<?= site_url('dashboard?filter=tahunan') ?>" class="blue">
                                                <i class="ace-icon fa fa-caret-right bigger-110 <?= $kerjasamaGraph['filter'] === 'tahunan' ? '' : 'invisible' ?>">&nbsp;</i>
                                                Tahunan
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main">
                                <canvas id="kerjasamaChart" height="150"></canvas>
                            </div><!-- /.widget-main -->
                        </div><!-- /.widget-body -->
                    </div><!-- /.widget-box -->
                </div><!-- /.col-sm-7 -->
                <!-- Right Column (40%) -->
                <div class="col-sm-5">
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-file-text"></i>
                                Dokumen Distribution (PDF vs DOC)
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main">
                                <div class="row">
                                    <div class="col-sm-2">
                                        <span class="label label-success">PDF</span>
                                    </div>
                                    <div class="col-sm-10">
                                        <div class="progress" data-percent="PDF">
                                            <div class="progress-bar progress-bar-success" style="width: <?= esc($pdfPercent) ?>%">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-2">
                                        <span class="label label-info">DOC</span>
                                    </div>
                                    <div class="col-sm-10">
                                        <div class="progress" data-percent="DOC">
                                            <div class="progress-bar progress-bar-info" style="width: <?= esc($docPercent) ?>%">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div><!-- /.widget-main -->
                        </div><!-- /.widget-body -->
                    </div><!-- /.widget-box -->
                    <div class="space-6"></div>
                    <div class="widget-box">
                        <div class="widget-header widget-header-flat widget-header-small">
                            <h5 class="widget-title">
                                <i class="ace-icon fa fa-clock-o"></i>
                                Upcoming Deadlines
                            </h5>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Judul Kerjasama</th>
                                            <th>Deadline</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($upcomingDeadlines)): ?>
                                            <tr>
                                                <td colspan="2" class="center">No upcoming deadlines</td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($upcomingDeadlines as $deadline): ?>
                                                <tr>
                                                    <td><?= esc($deadline['judul_kerjasama']) ?></td>
                                                    <td><?= esc(date('d M Y', strtotime($deadline['tanggal_selesai']))) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div><!-- /.widget-main -->
                        </div><!-- /.widget-body -->
                    </div><!-- /.widget-box -->
                </div><!-- /.col-sm-5 -->
            </div><!-- /.row -->
            <!-- PAGE CONTENT ENDS -->
        </div><!-- /.col-xs-12 -->
    </div><!-- /.row -->
</div><!-- /.page-content -->
<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var kerjasamaCtx = document.getElementById('kerjasamaChart').getContext('2d');
        var kerjasamaChart = new Chart(kerjasamaCtx, {
            type: 'line',
            data: {
                labels: <?= json_encode($kerjasamaGraph['labels']) ?>,
                datasets: [{
                    label: 'Kerjasama Count',
                    data: <?= json_encode($kerjasamaGraph['data']) ?>,
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Number of Kerjasama'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Date'
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    });
</script>
<?= $this->endSection() ?>
<?= $this->endSection() ?>