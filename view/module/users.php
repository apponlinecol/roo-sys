<?php
$users = ControllerGeneral::ctrRecord('all','users');

$terminals = ControllerGeneral::ctrRecord('all','terminals',['status'=>1]);
$terminalMap = []; foreach ($terminals as $t) { $terminalMap[$t['id']] = $t['terminal_name']; };
$all = ""; if ($_SESSION["role"] != 1) { $all = 1; }

$tags = ControllerGeneral::ctrRecord('all', 'tags', ['status'=>1]);
$roleMap = []; foreach ($tags as $tag) { if ($tag['type'] === 'role') { $roleMap[$tag['code']] = $tag['name']; } }

?>

<style>
    
</style>

<div class="page">
    <div class="alert bg-color text-white p-1 mb-1 shadow-sm "><b class="text-capitalize"><?=$subV['name']?></b></div>
    <div class="card ">
        <div class="card-body pb-0">
            <div class="pb-3"><button class="btn btn-outline-success btn-sm float-end" id="btnModalNewUsers" > <i class="fas fa-user-plus"></i> Nuevo Usuario</button></div><br>
            
                <div class="row pb-4">
                    <?php foreach ($users as $row): ?>
                        <?php
                        $roleName = $roleMap[$row['role']] ?? 'Desconocido'; 
                        $terminalName = $terminalMap[$row['terminal']] ?? 'Sin terminal';
                        if ($row["id"] != $all): 

                        $staBtn = $row["status"] == 0
                        ? '<button class="btn btn-sm btn-outline-danger btnSta" data-toggle="tooltip" title="Activar" idr="'.$row['id'].'" tbl="users" sta="1"> <i class="fas fa-toggle-off"></i> </button>'
                        : '<button class="btn btn-sm btn-outline-success btnSta" data-toggle="tooltip" title="Desactivar" idr="'.$row['id'].'" tbl="users" sta="0"> <i class="fas fa-toggle-on"></i> </button>' ;

                        $created = substr($row["created"], 0, -8);
                        ?>
                        <div class="col-md-3">
                            <div class="card bg-white">
                            <div class="d-flex justify-content-between p-3">
                                <div><span><?= $roleName ?></span></div>
                                <div><?= $staBtn ?></div>
                            </div>
                            <div class="card-body pt-0">
                                <h2 class="lead"><b><?= $row["name"] ?></b></h2>
                                <ul class="ml-4 mb-0 fa-ul text-muted">
                                <li class="small"><span class="fa-li"><i class="fas fa-user"></i></span> Usuario: <?= $row["username"] ?></li>
                                <li class="small"><span class="fa-li"><i class="fas fa-network-wired"></i></span> Terminal: <?= htmlspecialchars($terminalName) ?></li>
                                <li class="small"><span class="fa-li"><i class="fas fa-envelope"></i></span> E-mail: <?= $row["email"] ?></li>
                                <li class="small"><span class="fa-li"><i class="fas fa-mobile-alt"></i></span> Celular #: <?= $row["phone"] ?></li>
                                <li class="small"><span class="fa-li"><i class="fas fa-door-open"></i></span> Último logeo: <?= $row["last_login"] ?></li>
                                </ul>
                            </div>
                            <div class="d-flex justify-content-between p-3">
                                <div><button class="btn btn-outline-warning btn-sm" id="btnRecover" idr="<?= $row['id'] ?>">Restablecer contraseña</button></div>
                                <div><button class="btn btn-outline-secondary btn-sm" id="btnUpdate" idr="<?= $row['id'] ?>">Actualizar</button></div>
                            </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>

        </div>
    </div>
</div>

<div class="modal fade" id="modalUsers" >
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="d-flex justify-content-between p-3">
                <h4 class="modal-title" id="usuTitle"></h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formUsers" method="post">
                <input name="id" value="0" type="hidden" >
                <div class="modal-body">
                    <div class="field mb-1">
                        <input class="form-control required" name="name" placeholder="Nombre" />
                        <i class="fat fas fa-signature" data-bs-toggle="tooltip" data-bs-placement="left" title="Nombre y apellido"></i>
                    </div>
                    <div class="field mb-1">
                        <input class="form-control required" name="username" placeholder="Usuario" />
                        <i class="fat fas fa-user-check" data-bs-toggle="tooltip" data-bs-placement="left" title="Usuario"></i>
                    </div>

                    <?= renderSelectField(['name'=>'terminal', 'data'=>$terminals, 'icon'=>'fat fas fa-network-wired', 'tooltip'=>'Asignación terminal', 'valueField'=>'id', 'textField'=>'terminal_name' ] )?>
                    
                    <div class="field mb-1">
                        <input class="form-control required" name="email" placeholder="Correo" />
                        <i class="fat fas fa-mail-bulk" data-bs-toggle="tooltip" data-bs-placement="left" title="Correo elctrónico"></i>
                    </div>
                    <div class="field mb-1">
                        <input class="form-control inputmask required" name="phone" placeholder="Celular" data-inputmask="'mask': ['999 9999 999']" />
                        <i class="thin fas fa-mobile-alt" data-bs-toggle="tooltip" data-bs-placement="left" title="Número de celular"></i>
                    </div>
                    <div class="field mb-1">
                        <select class="form-control required"id="role" name="role" placeholder="Role" data-width="100%"> <option></option>
                            <?php foreach ($roleMap as $code => $name): if ($code == 1) continue; ?>
                                <option value="<?= $code ?>"><?= $name ?></option>
                            <?php endforeach ?>
                        </select>
                        <i class="fat fas fa-house-user" data-bs-toggle="tooltip" data-bs-placement="left" title="Role"></i>
                    </div>
                    <button class="btn btn-outline-success btn-sm float-end mt-4 mb-3" id="btnSaveUser" type="button">Guardar</button>
                </div>
                <?php $updateInsertUser = new ControllerAction(); $updateInsertUser -> handleUserSave(); ?>
            </form>
        </div>
    </div>
</div>