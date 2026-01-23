<?php
$products = ControllerGeneral::ctrRecord('all','references', ['status'=>1]);
$tags = ControllerGeneral::ctrRecord('all', 'tags', ['status'=>1]);

$sizes  = array_values(
    array_filter($tags, function($row) {
        return isset($row['type']) && $row['type'] === 'size';
    })
);

$colors = array_values(
    array_filter($tags, function($row) {
        return isset($row['type']) && $row['type'] === 'color';
    })
);
?>

<style>
    .nav-pills.nav-justified .nav-item .nav-link { padding: 0 !important; border-radius: 0; }
    .nav-pills .nav-link {
        border: 1px solid <?= htmlspecialchars($color, ENT_QUOTES, 'UTF-8') ?>; background-color: #fff; color: <?= htmlspecialchars($color, ENT_QUOTES, 'UTF-8') ?>; transition: all 0.3s ease;
    }
    .nav-pills .nav-link.active, .nav-pills .nav-link:hover {
        background-color: <?= htmlspecialchars($color, ENT_QUOTES, 'UTF-8') ?>; color: #fff !important; 
    }

    .input-mini:focus {
        border-color: <?= htmlspecialchars($color, ENT_QUOTES, 'UTF-8') ?>;
        box-shadow: 0 0 0 0.02rem <?= htmlspecialchars($color, ENT_QUOTES, 'UTF-8') ?>;
    }
</style>

<div class="page">

    <div class="offcanvas offcanvas-end shadow-corporate" id="supplierData">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="titleSupplier"></h5> <button type="button" class="btn-close text-sm" id="closeOffCan"></button>
        </div>
        <div class="offcanvas-body mb-3">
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

    <div class="alert bg-color text-white p-1 mb-1 shadow-sm "><b class="text-capitalize">Compras</b></div>

    <div class="card ">

        <div class="card-body pb-3">

            <div class="row vertical-center" id="boxSearchSupplier">
                <div class="col-md-4">
                    <div class="field mb-1" >
                        <i class="thin fas fa-search"></i>
                        <select class="form-control" id="selSupplier"><option></option></select>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="d-flex flex-row-reverse p-3">
                        <button class="btn btn-corporate btn-sm" id="btnNewSupplier" type="button" data-bs-toggle="tooltip" data-bs-placement="left" title="Acá crea un nuevo proveedor">Nuevo Proveedor <i class="far fa-plus-square"></i></button>
                    </div>
                </div>
            </div>


            <div class="hide" id="boxSupplier">

                <div class="row">
                    <div class="col-md-12"> <button class="btn btn-corporate btn-sm mb-3 float-end" id="btnSearch">Cambiar de proveedor</button> </div>
                    <div class="col-md-6 p-1">
                        <div class="card bl-green p-2 mb-2 field" >
                            <i class="fat fas fa-edit text-warning text-xl hand" data-bs-toggle="tooltip" data-bs-placement="left" title="Actualizar cliente" id="editSupplier" ></i>
                            <p id="badgeSupplier"></p>
                        </div>
                        <div class="card bl-green p-2 " >
                            <table class="table text-sm table-sm w-100" id="tblPurchase">
                                <thead> <th>producto</th> <th>medida</th> <th>color</th> <th>cant</th> <th>costo</th> <th>total</th> <th></th> </thead>
                                <tfoot class="">
                                <tr class="border-hide"><th class="text-end" colspan="5">Total:</th><th class="text-end subTot">0</th><th></th></tr>
                                </tfoot>
                            </table>

                            <div class="input-group mb-2">
                                <div class="form-floating mb-3 mt-3">
                                    <input class="form-control text-center bg-white" id="subTotal" readonly />
                                    <label for="subtotal">Subtotal:</label>
                                </div>
                                <div class="form-floating mb-3 mt-3">
                                    <input class="form-control text-center inputmask" id="discount" placeholder="" onkeyup="formatDecimal(this)" onchange="formatDecimal(this)" />
                                    <label for="discount">Valor descuento:</label>
                                </div>
                                <div class="form-floating mb-3 mt-3">
                                    <input class="form-control text-center bg-white" id="total" readonly />
                                    <label for="total">Total:</label>
                                </div>
                            </div>

                        </div>
                        <div class="card bl-green p-2 mt-2">
                            <h6 class="text-center text-corporate mb-2">Observaciones</h6>
                            <textarea class="form-control" id="observation" rows="2"></textarea>
                        </div>
                        <div class="card bl-green p-2 mt-2">
                            <h6 class="text-center text-corporate mb-2">Forma de pago</h6>
                            <div class="input-group">
                                <div class="form-floating mb-3 mt-3">
                                    <input class="form-control text-center pay inputmask" id="cash" placeholder="" onkeyup="formatDecimal(this)" onchange="formatDecimal(this)" />
                                    <label for="cash" >Efectivo:</label>
                                </div>
                                <div class="form-floating mb-3 mt-3">
                                    <input class="form-control text-center pay inputmask" id="card" placeholder="" onkeyup="formatDecimal(this)" onchange="formatDecimal(this)" />
                                    <label for="card">Tarjeta:</label>
                                </div>
                                <div class="form-floating mb-3 mt-3">
                                    <input class="form-control text-center pay inputmask" id="other" placeholder="" onkeyup="formatDecimal(this)" onchange="formatDecimal(this)" />
                                    <label for="other">Otros:</label>
                                </div>
                            </div>
                            <div class="d-flex">
                                <button class="btn btn-corporate btn-sm ms-auto" type="button" id="btnPurchase">Crear compra</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 d-none d-sm-block p-1">
                        <div class="card p-2">
                            <h6 class="text-center text-corporate mb-2">Referencias asociadas al proveedor</h6>
                            <div class="table-responsive mb-3">
                                <table class="table table-sm text-sm w-100" id="tblProducts">
                                    <thead> <th></th> <th>Ref</th> <th>Producto</th> <th>Costo</th> <th>Existencias</th> </thead>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <form id="formPurchase" method="post">
                    <?php (new ControllerAction ) -> purchase(); ?>
                    <input name="purchase" value="0" type="hidden">
                    <input name="id" value="0" type="hidden">
                    <input name="supplier_id" type="hidden" /> <input name="supplier_name" type="hidden" />  
                    <input name="products" type="hidden" />
                    <input name="subtotal" type="hidden" /> <input name="discount" type="hidden" /> <input name="total" type="hidden" />
                    <input name="cash" type="hidden" /> <input name="card" type="hidden" /> <input name="other" type="hidden" />
                    <input name="balance" type="hidden" />
                    <input name="observation" type="hidden" />
                    <input name="user_id" type="hidden" value="<?=$user['id']?>" /> <input name="user_name" type="hidden" value="<?=$user['name']?>" />
                </form>

            </div>

        </div>

    </div>

</div>




<script> const sizes=<?= json_encode($sizes, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>, colors=<?= json_encode($colors, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>; </script>