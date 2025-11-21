<?php
$products = ControllerGeneral::ctrRecord('all','references', ['status'=>1]);
$measure = ControllerGeneral::ctrRecord('all','measure', ['status'=>1]);
$idc = isset($_SESSION['client_id']) ? $_SESSION['client_id'] : 0 ;
unset($_SESSION['client_id']);
$terminals = ControllerGeneral::ctrRecord('single','terminals',['id'=>$user['terminal']]);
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

    <div class="offcanvas offcanvas-end shadow-corporate" id="clientData">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="titleClient"></h5> <button type="button" class="btn-close text-sm" id="closeOffCan"></button>
        </div>
        <div class="offcanvas-body mb-3">
            <form id="formClient" method="post">
                <input name="client" value="1" type="hidden" />
                <?php (new ControllerAction())->client(); ?>
                <input type="hidden" name="" id="">
                <?= renderInputField(['name'=>'client_name','place'=>'Cliente','icon'=>'fat fas fa-user-alt','reqClass'=>'rCli']) ?>
                <?= renderInputField(['name'=>'document','place'=>'# documento','icon'=>'fat fas fa-address-card', 'class'=>'formatWhole', 'reqClass'=>'rCli']) ?>
                <?= renderInputField(['name'=>'phone','place'=>'Celular','icon'=>'thin fas fa-mobile-alt','reqClass'=>'rCli', 'mask'=>'999 999 9999']) ?>
                <?= renderInputField(['name'=>'email','place'=>'Correo electrónico','icon'=>'fat fas fa-mail-bulk', 'reqClass'=>'rCli' ]) ?>
                <input name="id" value="0" type="hidden" />
                <div class="text-end p-2"> <button class="btn btn-corporate btn-sm" id="btnSaveClient" type="button">Guardar</button> </div>
            </form>
        </div>
    </div>

    <div class="alert bg-color text-white p-1 mb-1 shadow-sm "><b class="text-capitalize">Ventas POS</b></div>

    <div class="card ">

        <div class="card-body pb-3">

            <div class="row g-0 vertical-center" id="boxSearchClient">
                <?php if($terminals != false):?>
                <div class="col-md-4">
                    <div class="field mb-1" >
                        <select class="form-control" id="selClient"><option></option></select> <i class="thin fas fa-search"></i>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="d-flex justify-content-between p-3">
                        <button class="btn btn-corporate btn-sm" id="btnDefault" type="button" data-bs-toggle="tooltip" title="Venta generica">Venta sin personalizar</button>
                        <button class="btn btn-corporate btn-sm" id="btnNewClient" type="button" data-bs-toggle="tooltip" title="Acá crea un nuevo cliente">Cliente nuevo <i class="far fa-plus-square"></i></button>
                    </div>
                </div>
                <?php else:?>
                    <div class="alert alert-warning text-center">No esta asignada una terminal, solicítelo con su jefe directo.</div>
                <?php endif?>
            </div>


            <div class="hide" id="boxClient">

                <div class="row">
                    <div class="col-md-12"> <button class="btn btn-corporate btn-sm mb-3 float-end" id="btnSearch">Cambiar de cliente</button> </div>
                    <div class="col-md-5 p-1">
                        <div class="card bl-green p-2 mb-2 field" >
                            <i class="fat fas fa-edit text-warning text-xl hand" data-bs-toggle="tooltip" data-bs-placement="left" title="Actualizar cliente" id="editClient" ></i>
                            <p class="list-unstyled" id="badgeClient"></p>
                        </div>
                        <div class="card bl-green p-2 " >
                            <table class="table text-sm table-sm w-100" id="tblSell">
                                <thead> <th>Producto</th> <th>Medida</th> <th>Cant</th> <th>Total</th> <th></th> </thead>
                                <tfoot class="">
                                <tr class="border-hide"><th class="text-end" colspan="3">Total:</th><th class="text-end subTot">0</th><th></th></tr>
                                </tfoot>
                            </table>

                            <div class="d-md-none d-block">
                                <select class="form-select" id="selProducts"></select>
                            </div>

                            <div class="input-group mb-2">
                                <div class="form-floating mb-3 mt-3">
                                    <input class="form-control text-center bg-white" id="subTotal" readonly />
                                    <label for="subtotal">Subtotal:</label>
                                </div>
                                <div class="form-floating mb-3 mt-3">
                                    <input class="form-control text-center " id="discount" readonly />
                                    <label for="discount">Descuento:</label>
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
                                <div class="form-floating mt-3">
                                    <input class="form-control text-center inpPay inputmask" data-typ="cash" placeholder="" onkeyup="formatDecimal(this)" onchange="formatDecimal(this)" />
                                    <label for="cash" >Efectivo:</label>
                                </div>
                                <div class="form-floating mt-3">
                                    <input class="form-control text-center inpPay inputmask" data-typ="card" placeholder="" onkeyup="formatDecimal(this)" onchange="formatDecimal(this)" />
                                    <label for="card">Tarjeta:</label>
                                </div>
                            </div>
                            <div class="input-group">
                                <div class="form-floating mb-3">
                                    <input class="form-control text-center inpPay inputmask" data-typ="nequi" placeholder="" onkeyup="formatDecimal(this)" onchange="formatDecimal(this)" />
                                    <label for="other">Nequi:</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input class="form-control text-center inpPay inputmask" data-typ="daviplata" placeholder="" onkeyup="formatDecimal(this)" onchange="formatDecimal(this)" />
                                    <label for="other">Daviplata:</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input class="form-control text-center inpPay inputmask" data-typ="bancolombia" placeholder="" onkeyup="formatDecimal(this)" onchange="formatDecimal(this)" />
                                    <label for="other">Bancolombia:</label>
                                </div>
                            </div>
                            <div class="d-flex">
                                <button class="btn btn-corporate btn-sm ms-auto" type="button" id="btnSell">Crear compra</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-7 d-none d-sm-block p-1">
                        <div class="card p-2">
                            <h6 class="text-center text-corporate mb-2">Disponible</h6>
                            <div class="table-responsive mb-3">
                                <table class="table table-sm text-sm w-100" id="tblProducts">
                                    <thead> <th></th> <th>Ref</th> <th>Producto</th> <th>Precio</th> <th>Talla</th> <th>Stock</th> </thead>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <form id="formSell" method="post">
                    <?php $sell = new ControllerAction; $sell->sell(); ?>
                    <input name="sell" type="hidden"> <input name="id" value="0" type="hidden">
                    <input name="client_id" type="hidden" /> <input name="client_name" type="hidden" /> <input name="document" type="hidden" />  
                    <input name="products" type="hidden" />
                    <input name="sub_total" type="hidden" /> <input name="discount" type="hidden" /> <input name="total" type="hidden" />
                    <input name="cash" type="hidden" /> <input name="card" type="hidden" />
                    <input name="nequi" type="hidden" /> <input name="daviplata" type="hidden" /> <input name="bancolombia" type="hidden" />
                    <input name="balance" type="hidden" />
                    <input name="observation" type="hidden" /> <input name="status" value=1 type="hidden" />
                    <input name="vendor_id" type="hidden" value="<?=$user['id']?>" /> <input name="vendor_name" type="hidden" value="<?=$user['name']?>" />
                    <input name="terminal_id" type="hidden" value="<?=$terminals['id']?>" /> <input name="terminal_name" type="hidden" value="<?=$terminals['terminal_name']?>" />
                </form>

            </div>

        </div>

    </div>

</div>




<script> const idc=<?=$idc?>, measure=<?= json_encode($measure, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>; </script>