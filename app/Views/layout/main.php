<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <meta charset="utf-8" />
    <title><?= esc($title ?? 'Digital MoU') ?></title>
    <meta name="description" content="Static & Dynamic Tables" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />

    <!-- Bootstrap & FontAwesome -->
    <link rel="stylesheet" href="<?= base_url('assets/ace/css/bootstrap.min.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/ace/font-awesome/4.5.0/css/font-awesome.min.css') ?>" />

    <!-- Text Fonts -->
    <link rel="stylesheet" href="<?= base_url('assets/ace/css/fonts.googleapis.com.css') ?>" />

    <!-- Ace Styles -->
    <link rel="stylesheet" href="<?= base_url('assets/ace/css/ace.min.css') ?>" class="ace-main-stylesheet" id="main-ace-style" />
    <!--[if lte IE 9]>
    <link rel="stylesheet" href="<?= base_url('assets/ace/css/ace-part2.min.css') ?>" class="ace-main-stylesheet" />
    <![endif]-->
    <link rel="stylesheet" href="<?= base_url('assets/ace/css/ace-skins.min.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/ace/css/ace-rtl.min.css') ?>" />
    <!--[if lte IE 9]>
    <link rel="stylesheet" href="<?= base_url('assets/ace/css/ace-ie.min.css') ?>" />
    <![endif]-->

    <!-- DataTables Buttons CSS (lokal) -->
    <link rel="stylesheet" href="<?= base_url('assets/ace/css/buttons.dataTables.min.css') ?>" />

    <!-- Ace Settings Handler -->
    <script src="<?= base_url('assets/ace/js/ace-extra.min.js') ?>"></script>

    <!-- HTML5shiv & Respond.js for IE8 -->
    <!--[if lte IE 8]>
    <script src="<?= base_url('assets/ace/js/html5shiv.min.js') ?>"></script>
    <script src="<?= base_url('assets/ace/js/respond.min.js') ?>"></script>
    <![endif]-->

    <!-- Ace Fix for DataTables Double Header -->
    <style>
        div.dataTables_scrollHead .dataTable th[class*="sort"]::after {
            display: none;
        }
    </style>

    <meta name="csrf-name" content="<?= csrf_token() ?>" id="csrf-token-name" />
    <meta name="csrf-hash" content="<?= csrf_hash() ?>" id="csrf-hash" />
</head>

<body class="no-skin">
    <?= $this->include('layout/partials/header') ?>

    <div class="main-container ace-save-state" id="main-container">
        <script type="text/javascript">
            try {
                ace.settings.loadState('main-container');
            } catch (e) {}
        </script>

        <?= $this->include('layout/partials/sidebar') ?>

        <div class="main-content">
            <div class="main-content-inner">
                <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                    <ul class="breadcrumb">
                        <li>
                            <i class="ace-icon fa fa-home home-icon"></i>
                            <a href="<?= base_url('dashboard') ?>">Home</a>
                        </li>
                        <li class="active"><?= esc($title ?? '') ?></li>
                    </ul>
                </div>

                <div class="page-content">
                    <?= $this->renderSection('content') ?>
                </div>
            </div>
        </div>

        <?= $this->include('layout/partials/footer') ?>

        <a href="#" id="btn-scroll-up" class="btn-scroll-up btn btn-sm btn-inverse">
            <i class="ace-icon fa fa-angle-double-up icon-only bigger-110"></i>
        </a>
    </div>

    <!-- Basic Scripts -->
    <!--[if !IE]> -->
    <script src="<?= base_url('assets/ace/js/jquery-2.1.4.min.js') ?>"></script>
    <!--<![endif]-->
    <!--[if IE]>
    <script src="<?= base_url('assets/ace/js/jquery-1.11.3.min.js') ?>"></script>
    <![endif]-->
    <script type="text/javascript">
        if ('ontouchstart' in document.documentElement) document.write("<script src='<?= base_url('assets/ace/js/jquery.mobile.custom.min.js') ?>'></" + "script>");
    </script>
    <script src="<?= base_url('assets/ace/js/bootstrap.min.js') ?>"></script>

    <!-- DataTables Core Scripts (lokal) -->
    <script src="<?= base_url('assets/ace/js/jquery.dataTables.min.js') ?>"></script>
    <script src="<?= base_url('assets/ace/js/jquery.dataTables.bootstrap.min.js') ?>"></script>

    <!-- DataTables Select Extension (lokal) -->
    <script src="<?= base_url('assets/ace/js/select.dataTables.min.js') ?>"></script>

    <!-- DataTables Buttons Scripts (lokal) -->
    <script src="<?= base_url('assets/ace/js/dataTables.buttons.min.js') ?>"></script>
    <script src="<?= base_url('assets/ace/js/buttons.html5.min.js') ?>"></script>
    <script src="<?= base_url('assets/ace/js/buttons.print.min.js') ?>"></script>
    <script src="<?= base_url('assets/ace/js/buttons.colVis.min.js') ?>"></script>

    <!-- Ace Scripts -->
    <script src="<?= base_url('assets/ace/js/ace-elements.min.js') ?>"></script>
    <script src="<?= base_url('assets/ace/js/ace.min.js') ?>"></script>

    <!-- Debug Console -->
    <script>
        console.log('jQuery loaded:', typeof $ !== 'undefined');
        console.log('DataTables loaded:', typeof $.fn.DataTable !== 'undefined');
        console.log('Select loaded:', typeof $.fn.dataTable.select !== 'undefined');
        console.log('Buttons loaded:', typeof $.fn.dataTable.Buttons !== 'undefined');
    </script>

    <?= $this->renderSection('scripts') ?>
</body>

</html>