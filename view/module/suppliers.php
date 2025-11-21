<?php $suppliers = ControllerGeneral::ctrRecord('all', 'suppliers' ); ?>
<div class="page">
    <div class="alert bg-color text-white p-1 mb-1 shadow-sm "><b class="text-capitalize">Referencias</b></div>
    <div class="card ">
        <div class="card-body pb-2">
            <div class="text-center">
                <button class="btn btn-corporate btn-sm me-auto mb-2" data-bs-toggle="modal" data-bs-target="#modalSupplier" id="openModSupplier">Proveedor nuevo</button>
            </div>
            <div class="table-responsive">
                <table class="table table-hover table-sm text-sm" id="tblSuppliers">
                    <thead>
                        <th>Proveedor</th> <th>Contacto</th> <th>Celular</th> <th>Direccion</th> <th>Correo</th> <th>Acciones</th>
                    </thead>
                    <tbody>
                        <?php foreach( $suppliers as $sup):?>
                            <?php $btn = '<button class="btn btn-outline-warning btn-sm editSupplier" idr="'.$sup['id'].'" sup="'.$sup['supplier'].'" con="'.$sup['contact'].'" pho="'.$sup['phone'].'" add="'.$sup['address'].'" ema="'.$sup['email'].'" data-bs-toggle="tooltip" data-bs-placement="left" title="Actualizar" > <i class="	fas fa-edit"></i> </button>' ; ?>
                            <tr> <td><?=$sup['supplier']?></td> <td><?=$sup['contact']?></td> <td><?=$sup['phone']?></td> <td><?=$sup['address']?></td> <td><?=$sup['email']?></td> <td><?=$btn?></td> </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>




<div class="modal fade" id="modalSupplier">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="titleModSupplier" ></h6>
                <button type="button" class="btn-close btn-xs" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formSupplier" method="post">
                    <input id="idrSupp" name="id" type="hidden" />
                    <?php (new ControllerAction())->supplier(); ?>
                    
                    <?= renderInputField(['name'=>'supplier','place'=>'Proveedor','icon'=>'fat fas fa-user-tag','reqClass'=>'rsupp']) ?>
                    <?= renderInputField(['name'=>'contact','place'=>'Persona contacto','icon'=>'thin fas fa-user-tie','reqClass'=>'rsupp']) ?>
                    <?= renderInputField(['name'=>'phone','place'=>'Celular','icon'=>'thin fas fa-mobile-alt','reqClass'=>'rsupp', 'mask'=>'999 999 9999']) ?>
                    <?= renderInputField(['name'=>'email','place'=>'Correo electrónico','icon'=>'fat fas fa-mail-bulk' ]) ?>
                    <?= renderTextareaField(['name'=>'address','place'=>'Dirección','icon'=>'fat fas fa-map-marked-alt', 'rows'=>2]) ?>

                    <div class="text-end p-2"> <button class="btn btn-corporate btn-sm" id="btnSaveSupplier" type="button">Guardar</button> </div>
                </form>
            </div>
        </div>
    </div>
</div>