<?php
$clients = ControllerGeneral::ctrRecord('all','customers');
?>
<style>
    input::placeholder, textarea { color: #656F77 !important; font-size: 16px !important; }
    input[type="text"], textarea[type="text"] { padding-left: 15px;  }
    #tblCustomers th { text-align: center; }
    input.form-control { color:#34373B;  padding-left: 11px }
    .actions{ width: 80px;}
</style>
<div class="page">

    <div class="alert bg-color text-white p-1 mb-1 shadow-sm "><b class="text-capitalize"><?=$subV['name']?></b></div>
    
    <div class="offcanvas offcanvas-end shadow-corporate" id="clientData">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="titleClient"></h5> <button type="button" class="btn-close text-sm" id="closeOffCan"></button>
        </div>
        <div class="offcanvas-body mb-3">
            <form id="formClient" method="post">
                <input name="client" value="1" type="hidden" />
                <?php (new ControllerAction())->client(); ?>
                <input type="hidden" name="id" id="">
                <?= renderInputField(['name'=>'client_name','place'=>'Cliente','icon'=>'fat fas fa-user-alt','reqClass'=>'rCli']) ?>
                <?= renderInputField(['name'=>'document','place'=>'# documento','icon'=>'fat fas fa-address-card', 'class'=>'formatWhole', 'reqClass'=>'rCli']) ?>
                <?= renderInputField(['name'=>'phone','place'=>'Celular','icon'=>'thin fas fa-mobile-alt','reqClass'=>'rCli', 'mask'=>'999 999 9999']) ?>
                <?= renderInputField(['name'=>'email','place'=>'Correo electrónico','icon'=>'fat fas fa-mail-bulk', 'reqClass'=>'rCli' ]) ?>
                <input name="id" value="0" type="hidden" />
                <div class="d-flex mt-3">
                    <button class="btn btn-warning btn-sm" id="btnRecovery" type="button">Recuperar contraseña</button>
                    <button class="btn btn-corporate btn-sm ms-auto" id="btnSaveClient" type="button">Guardar</button>
                </div>
            </form>
            <form id="formRegistration" method="post">
                <input name="action" value="registration" type="hidden" />
                <input type="hidden" name="id" id="">
                <input class="input-ismo ismReg" id="emailReg" name="email" />
            </form>
        </div>
    </div>

    <div class="card p-3">
        <div class="table-responsive">
            <table class="table table-sm text-sm" id="tblCustomers">
                <thead>
                    <tr>
                        <th>Cliente</th> <th>Documento</th> <th>Celular</th> <th>Correo electrónico</th> <th>Ciudad</th> <th>Dirección</th> <th>Tipo</th> <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($clients as $i => $c):
                        $type = $c['client'] == 1 ? 'Punto de venta' : 'Tienda virtual';
                        $staBtn = $c['status'] == 0
                            ? '<button class="btn btn-sm btn-outline-danger btnSta" data-toggle="tooltip" title="Activar" idr="'.$c['id'].'" tbl="customers" sta="1"> <i class="fas fa-toggle-off"></i> </button>'
                            : '<button class="btn btn-sm btn-outline-success btnSta" data-toggle="tooltip" title="Desactivar" idr="'.$c['id'].'" tbl="customers" sta="0"> <i class="fas fa-toggle-on"></i> </button>' ;
                        $btnEdit = '<button class="btn btn-warning btn-sm editClient" data-id="'.$c['id'].'" data-bs-toggle="tooltip" data-bs-placement="left" title="Actualizar cliente"><i class="fas fa-edit"></i></button>' ;
                    ?>
                    <tr>
                        <td><?=$c['client_name']?></td> <td><?=$c['document']?></td> <td><?=$c['phone']?></td> <td><?=$c['email']?></td> <td><?=$c['city_name']?></td>
                        <td><?=$c['address']?></td> <td><?=$type?></td>
                        <td class="actions text-center"><div class="btn-group btn-group-sm"><?=$btnEdit.$staBtn?></div></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>

            </table>
        </div>
    </div>

</div>