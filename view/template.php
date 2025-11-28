<?php session_start(); 

$version = $_SERVER['HTTP_HOST'] === $_ENV['DB_HTTP_HOST'] ? time() : $_ENV['ASSETS_VERSION'] ;

$url = Rout::ctrRout();
$template = ControllerGeneral::ctrRecord( 'single', 'template', ['id'=>1] );
$company = ControllerGeneral::ctrRecord( 'single', 'company', ['id'=>1] );
$days = ['Lunes','Martes','Miercoles','Jueves','Viernes','Sabado','Domingo'];
$color = $template['color'];
?>

<!DOCTYPE html>

<html lang="es">

<head>

    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="#389A1F" name="theme-color">
    <meta name="title" content="system">
    <link href="<?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?>favicon.ico" rel="icon">
    <meta name="description" content="this is a system">

    <title>system</title>
    
    <link href="<?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?>assets/node_modules/@fortawesome/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="<?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?>assets/node_modules/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?>assets/plugins/DataTables/datatables.min.css" rel="stylesheet">
    <link href="<?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?>assets/node_modules/select2/dist/css/select2.min.css" rel="stylesheet">
    <link href="<?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?>assets/node_modules/select2-bootstrap-5-theme/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">
    <link href="<?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?>assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
    <link href="<?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?>assets/node_modules/bootstrap-icons/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?>assets/node_modules/bootstrap-tagsinput-2021/dist/bootstrap-tagsinput.css" rel="stylesheet">
    <link href="<?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?>assets/node_modules/bootstrap-fileinput/css/fileinput.min.css" rel="stylesheet">
    <link href="<?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?>assets/node_modules/toastr/build/toastr.min.css" rel="stylesheet">
    <link href="<?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?>assets/node_modules/daterangepicker/daterangepicker.css" rel="stylesheet">
    <link href="<?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?>assets/node_modules/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css" rel="stylesheet">
    <link href="<?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?>assets/node_modules/summernote/dist/summernote-lite.min.css" rel="stylesheet">
    <link href="<?= asset('assets/css/styles.min.css') ?>" rel="stylesheet">


    <script src="<?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?>assets/node_modules/jquery/dist/jquery.min.js"></script>
    <script src="<?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?>assets/node_modules/@popperjs/core/dist/umd/popper.min.js"></script>
    <script src="<?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?>assets/node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?>assets/plugins/DataTables/datatables.min.js"></script>
    <script src="<?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?>assets/node_modules/select2/dist/js/select2.full.min.js"></script>
    <script src="<?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?>assets/node_modules/sweetalert2/dist/sweetalert2.min.js"></script>
    <script src="<?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?>assets/node_modules/bootstrap-tagsinput-2021/dist/bootstrap-tagsinput.min.js"></script>
    <script src="<?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?>assets/node_modules/toastr/build/toastr.min.js"></script>
    <script src="<?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?>assets/node_modules/inputmask/dist/jquery.inputmask.min.js"></script>
    <script src="<?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?>assets/plugins/moment/moment.min.js"></script>
    <script src="<?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?>assets/node_modules/daterangepicker/daterangepicker.js"></script>
    <script src="<?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?>assets/node_modules/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>
    <script src="<?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?>assets/node_modules/bootstrap-fileinput/js/fileinput.min.js"></script>
    <script src="<?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?>assets/node_modules/bootstrap-fileinput/themes/fa5/theme.min.js"></script>
    <script src="<?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?>assets/node_modules/bootstrap-fileinput/js/locales/es.js"></script>
    <script src="<?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?>assets/node_modules/sortablejs/Sortable.min.js"></script>
    <script src="<?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?>assets/node_modules/jquery-sortablejs/jquery-sortable.js"></script>
    <script src="<?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?>assets/node_modules/summernote/dist/summernote-lite.min.js"></script>
    <script src="<?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?>assets/node_modules/summernote/src/lang/summernote-es-ES.min.js"></script>
    <script src="<?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?>assets/node_modules/chart.js/dist/chart.umd.js"></script>
    <script src="<?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?>assets/node_modules/html2canvas/dist/html2canvas.min.js"></script>
    <script src="<?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?>assets/node_modules/@fingerprintjs/fingerprintjs/dist/fp.min.js"></script>
    <script src="<?=htmlspecialchars($url, ENT_QUOTES, 'UTF-8')?>assets/js/helpers/terminal-helper.min.js?v=<?=$version?>"></script>
    <script src="<?= asset('assets/js/chart-colors.min.js') ?>"></script>

    <style>
        .color, .field > i.thin, .field > i.fat { color: <?= htmlspecialchars($color, ENT_QUOTES, 'UTF-8') ?>; }
        .btn-corporate { border: 1px solid <?= htmlspecialchars($color, ENT_QUOTES, 'UTF-8') ?>; background-color: #fff; color: <?= htmlspecialchars($color, ENT_QUOTES, 'UTF-8') ?>; }
        .btn-corporate:hover { background-color: <?= htmlspecialchars($color, ENT_QUOTES, 'UTF-8') ?>; color: #fff; }
        #menu_vertical, .bg-color { background: <?= htmlspecialchars($color, ENT_QUOTES, 'UTF-8') ?>; }
        input.form-control:focus, textarea.form-control:focus, select.form-control:focus, select.form-select:focus { border-color: <?= htmlspecialchars($color, ENT_QUOTES, 'UTF-8') ?>; box-shadow: 0 0 5px <?= htmlspecialchars($color, ENT_QUOTES, 'UTF-8') ?>; }
        .select2-container--bootstrap-5.select2-container--focus .select2-selection,
        .select2-container--bootstrap-5.select2-container--open .select2-selection { border-color: <?= htmlspecialchars($color, ENT_QUOTES, 'UTF-8') ?>; box-shadow: 0 0 5px <?= htmlspecialchars($color, ENT_QUOTES, 'UTF-8') ?>; }
        .select2-container--bootstrap-5 .select2-dropdown { background-color: #fff; border-color: <?= htmlspecialchars($color, ENT_QUOTES, 'UTF-8') ?>; }
        .select2-container--bootstrap-5 .select2-dropdown .select2-search .select2-search__field:focus { border-color: <?= htmlspecialchars($color, ENT_QUOTES, 'UTF-8') ?>; box-shadow: 0 0 5px <?= htmlspecialchars($color, ENT_QUOTES, 'UTF-8') ?>; }
        .shadow-corporate { box-shadow: 0 0 10px .01em <?= htmlspecialchars($color, ENT_QUOTES, 'UTF-8') ?>; }
    </style>

</head>

<body>  
<div id="blocking" class="hide"></div>
<div class="spinner-wrapper"> <div class="spinner"> <div class="bounce1"></div> <div class="bounce1"></div> <div class="bounce1"></div> </div> </div>

<?php $sessionActive = isset($_SESSION['start_session']) && $_SESSION['start_session'] === 'ok';

if ( $sessionActive ) {
    if( isset( $_GET['route'] ) ) { $routes = explode('/', $_GET['route']); }
    
    $user = ControllerGeneral::ctrRecord('single', 'users', ['id'=>$_SESSION['id']]);

    if (!isset($routes)) { include 'module/404.php'; }
    else {
        $mainRoute = $routes[0];
        $publicRoutes = ['registry', 'account-activation', 'recover', 'exit'];

        $menuV = ControllerGeneral::ctrRecord('single', 'menu', [ 'status'=>1, 'href'=>$mainRoute ]);
        $hasAccess = $menuV && strstr($menuV['role'], $user['role']);

        if ( $hasAccess ) {
            $subMenus = ControllerGeneral::ctrRecord('all', 'menu_sub', ['menu'=>$menuV['id']]);

            if ( empty($subMenus) ) { include 'module/menu.php'; include "module/{$mainRoute}.php"; }
            else {

                $subRoute = $routes[1] ?? null;
                if ($subRoute) {

                    if (in_array($subRoute, ['blog', 'references'], true)) {
                        include 'module/menu.php';
                        $subDetailed = $routes[2] ?? null;
                        $file = $subDetailed ? "module/{$subRoute}-detailed.php" : "module/{$subRoute}.php";
                        include $file;
                    }
                    else {
                        $subV = ControllerGeneral::ctrRecord('single', 'menu_sub', [ 'status'=>1, 'menu'=>$menuV['id'], 'href'=>$subRoute ]);
                        $hasSubAccess = $subV && str_contains($subV['role'], $user['role']);

                        if ($hasSubAccess) { include 'module/menu.php'; include "module/{$subRoute}.php"; }
                        else {
                            $allowedFallbacks = ['customers', 'product', 'quote', 'sell', 'change'];
                            if (in_array($subRoute, $allowedFallbacks, true)) { include 'module/menu.php'; include "module/{$subRoute}.php"; }
                            elseif ($subRoute === 'print' || $subRoute === 'print-laptop') { include 'module/'.$subRoute.'.php'; }
                            else { include 'module/404.php'; }
                        }
                    }

                }
                else { include 'module/404.php'; }

            }
        }
        elseif ( in_array($mainRoute, $publicRoutes) ) { include 'module/menu.php'; include "module/{$mainRoute}.php"; }
        else { include 'module/404.php'; }
    }
}
else { include 'module/login.php'; }

echo '<script>let url </script>';

if ( $sessionActive && isset($routes[0]) ) {
    echo '<script>url="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '", idu=' . $user['id'] . ', rol=' . $user['role'] . ';</script>';
}
?>

<script src="<?= asset('assets/js/scripts.min.js') ?>"></script>

<?php
if (!isset($routes[1])) return;

$jsBase = htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . 'assets/js/';
$route0 = $routes[0]; $route1 = $routes[1];

if (in_array($route0, ['reports', 'dashboard'], true)) { echo '<script src="' . asset("assets/js/{$route0}.min.js") . '"></script>'; }
elseif (strtotime($route1) === false) { echo '<script src="' . asset("assets/js/{$route1}.min.js") . '"></script>'; }
?>

</body>
