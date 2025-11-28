<?php
$menus = ControllerGeneral::ctrRecord('all', 'menu', ['status' => 1]);
usort($menus, fn($a, $b) => $a['sort'] <=> $b['sort']);

$user['role'] != 3 ? $home = $url . 'dashboard/' . current_date('date') : $home = $url . 'commercial/customers';
?>

<div id="menu_vertical" class="d-none d-sm-block">
    <div id="logo">
        <a href="<?= $home ?>"><img src="<?= $url . str_replace('../', '', $template['logo']) ?>" alt="logo"> <span class="nav-text"><?= $template['system_name'] ?></span> </a>
        <i class="fa fa-close text-black hide" id="close-menu"></i>
    </div>
    <div id="menu_nav">
        <?php
        if (!empty($menus)) {
            foreach ($menus as $row) {
                if ($row['href'] != 'reports') {
                    if (strstr($row['role'], $user['role'])) {
                        $filter = match ($row['filter']) { 1 => '', 2 => '/' . current_date('date'), default => '', };

                        $menus_sub = ControllerGeneral::ctrRecord('all', 'menu_sub', ['menu' => $row['id'], 'status' => 1 ]);
                        usort($menus_sub, fn($a, $b) => $a['sort'] <=> $b['sort']);

                        $name = str_replace(' ', '-', $row['href']);
                        $act = $routes[0] == $name ? 'active' : '';
                        $href = !empty($menus_sub) ? 'data-bs-toggle="collapse" data-bs-target="#' . $name . '"' : 'href="' . $url . $name . $filter . '"';

                        echo '
        <a ' . $href . ' class="' . $act . ' hand"> <i class="' . $row['icon'] . '"></i> <span class="nav-text text-capitalize">' . $row['name'] . '</span> </a>
        <div id="' . $name . '" class="collapse sub_meu_nav">';

                        foreach ($menus_sub as $item) {
                            if (strstr($item['role'], $user['role'])) {
                                $name_sub = str_replace(' ', '-', $item['href']);
                                $act = (isset($routes[1]) && $routes[1] == $name_sub) ? 'active' : '';
                                $usDC = ($user['role'] == 1 || $user['role'] == 2) ? 0 : $user['id'] ;
                                $filter = match ($item['filter']) {
                                    1 => '',
                                    2 => '/' . current_date('date'),
                                    3 => '/' . current_date('date') . '/' . $user['site'],
                                    4 => '/' . $usDC . '/' . current_date('date'),
                                    5 => '/' . $user['id'],
                                    6 => '/0',
                                    default => ''
                                };

                                echo '
        <a href="' . $url . $name . '/' . $name_sub . $filter . '" class="' . $act . ' loading hand"> <i class="' . $item['icon'] . '"></i> <span class="nav-text text-capitalize">' . str_replace('-', ' ', $item['name']) . '</span> </a>';
                            }
                        }

                        echo '</div>';
                    }
                } else {
                    if (strstr($row['role'], $user['role'])) {
                        if ($row['href'] == 'reports') {
                            $menus_sub = ControllerGeneral::ctrRecord('all', 'reports', ['status' => 1]);
                            usort($menus_sub, fn($a, $b) => $a['sort'] <=> $b['sort']);

                            $act = $routes[0] == 'reports' ? 'active' : '';
                            echo ' <a data-bs-toggle="collapse" data-bs-target="#reports" class="' . $act . ' hand"> <i class="' . $row['icon'] . '"></i> <span class="nav-text text-capitalize">' . $row['name'] . '</span> </a>
            <div id="reports" class="collapse sub_meu_nav">';

                            foreach ($menus_sub as $item) {
                                if (strstr($item['role'], $user['role'])) {
                                    $filter = match ($item['filter']) {
                                        1 => '',
                                        2 => '/' . date('Y-m-d', strtotime('-15 days')) . '/' . current_date('date'),
                                        default => ''
                                    };

                                    $act = (isset($routes[1]) && $routes[1] == $item['name']) ? 'active' : '';
                                    echo '
                <a href="' . $url . 'reports/' . $item['name'] . $filter . '" class="' . $act . ' loading hand"> <i class="fas fa-caret-right"></i> <span class="nav-text text-capitalize">' . str_replace('-', ' ', $item['name']) . '</span> </a>';
                                }
                            }

                            echo '</div>';
                        }
                    }
                }
            }
        }
        ?>
    </div>
</div>

<div id="menu_horizontal" >
    <i class="fas fa-bars text d-block d-sm-none text-xl fw-bold ps-3" id="menuBar"></i>
    <div class="ms-auto vertical-center">

        <ul class="nav ms-auto align-items-center pe-3">

            <li class="nav-item dropdown me-2">
                <a class="nav-link dropdown-toggle text-capitalize" data-bs-toggle="dropdown" href="#">
                    <?= strtolower($user['name']) ?>
                </a>
                <div class="dropdown-menu">
                    <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#updatePass">
                        Cambiar la contraseña
                    </a>
                </div>
            </li>

            <li class="nav-item me-4">
                <a href="<?= $url.'commercial/sales/0' ?>" class="text-decoration-none" data-bs-toggle="tooltip" data-bs-placement="left" title="Ventas por gestionar" >
                    <div class="position-relative hand">
                        <i class="far fa-bell fs-6 text-dark"></i>
                        <span id="salesNotification" class="badge bg-warning text-dark rounded-pill position-absolute d-flex align-items-center justify-content-center notification"></span>
                    </div>
                </a>
            </li>

            <!-- <li class="nav-item me-4">
                <a href="<?= $url.'commercial/orders/0' ?>" class="text-decoration-none" data-bs-toggle="tooltip" data-bs-placement="left" title="Pedidos por gestionar" >
                    <div class="position-relative hand">
                        <i class="far fa-list-alt fs-6 text-dark"></i>
                        <span id="ordersNotification" class="badge bg-success text-dark rounded-pill position-absolute d-flex align-items-center justify-content-center notification"></span>
                    </div>
                </a>
            </li> -->

            <li class="nav-item ms-1">
                <a href="<?= $url . 'exit' ?>" class="btn btn-corporate btn-sm p-1" data-bs-toggle="tooltip" data-bs-placement="left" title="Cerrar sesión">
                    <i class="fas fa-door-open"></i>
                </a>
            </li>

        </ul>

    </div>
</div>




<div class="modal fade" id="updatePass" data-bs-keyboard="false" data-bs-backdrop="static">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title">Cambiar contraseña</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body login-card-body p-0">
                <form id="formPassUpdate" method="post">
                    <?php $passUpdate = new ControllerUsers(); $passUpdate->updatePass(); ?>
                    <input name="idUser" value="<?= $_SESSION['id'] ?>" type="hidden" />
                    <div class="input-icon m-2">
                        <input class="form-control" type="password" id="passwordOld" name="passwordOld" placeholder="Contraseña actual" val="input" />
                        <i class="thin fas fa-eye color pass" data-bs-toggle="tooltip" data-bs-placement="left" title="Contraseña actual"></i>
                    </div>
                    <div class="input-icon m-2">
                        <input class="form-control" type="password" id="passwordNew" name="password1" placeholder="Nueva contraseña" />
                        <i class="thin fas fa-eye color pass" data-bs-toggle="tooltip" data-bs-placement="left" title="Nueva contraseña"></i>
                    </div>
                    <div class="input-icon m-2">
                        <input class="form-control" type="password" id="passwordRep" name="password2" placeholder="Repetir contraseña" />
                        <i class="thin fas fa-eye color pass" data-bs-toggle="tooltip" data-bs-placement="left" title="Repetir contraseña"></i>
                    </div>
                    <div class="clearfix m-2 mt-3">
                        <button class="btn btn-corporate btn-sm float-end">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>