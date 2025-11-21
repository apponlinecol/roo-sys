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
    a.active{ font-weight: 700; }
</style>

<div class="page">

    <div class="alert bg-color text-white p-1 mb-1 shadow-sm "><b class="text-capitalize">Cambios / Devoluciones</b></div>

    <div class="card ">

        <div class="card-body pb-3">

            <div class="row g-0 vertical-center" id="boxSearchClient">
                <div class="col-md-4">
                    <div class="field mb-1" >
                        <select class="form-control" id="selClient"><option></option></select> <i class="thin fas fa-search"></i>
                    </div>
                </div>
            </div>


            <div class="hide" id="boxClient">

                <div class="row">
                    <div class="col-md-12"> <button class="btn btn-corporate btn-sm mb-3 float-end" id="btnSearch">Cambiar de cliente</button> </div>
                    <div class="col-md-5 p-1">
                        <div class="card bl-yellow pt-3 ps-3 pb-0 mb-2 field" >
                            <p class="list-unstyled" id="badgeClient"></p>
                        </div>
                        <div class="hide" id="blqChangesReturns">

                            <div class="card bl-danger p-2 mb-2">
                                <p class="text-center text-danger">Mercancia que devuelve del cliente</p>
                                <table class="table text-sm table-sm w-100" id="tblIn">
                                    <thead> <th>Producto</th> <th>Medida</th> <th>Cant</th> <th>Total</th> <th></th> </thead>
                                    <tfoot class="">
                                    <tr class="border-hide"><th class="text-end" colspan="3">Total:</th><th class="text-end subTotIn">0</th><th></th></tr>
                                    </tfoot>
                                </table>

                                <div>
                                    <select class="form-select selectProducts" id="selProIn"></select>
                                </div>
                            </div>

                            <div class="card bl-green p-2 mb-2">
                                <p class="text-center text-warning">Mercancia que lleva el cliente</p>
                                <table class="table text-sm table-sm w-100" id="tblOut">
                                    <thead> <th>Producto</th> <th>Medida</th> <th>Cant</th> <th>Total</th> <th></th> </thead>
                                    <tfoot class="">
                                    <tr class="border-hide"><th class="text-end" colspan="3">Total:</th><th class="text-end subTotOut">0</th><th></th></tr>
                                    </tfoot>
                                </table>

                                <div>
                                    <select class="form-select selectProducts" id="selProOut"></select>
                                </div>
                            </div>

                            <div class="card bl-grey p-2 mt-2">
                                <div class="input-group mb-2">
                                    <div class="form-floating mb-3 mt-3">
                                        <input class="form-control text-center bg-white subTotIn" readonly />
                                        <label for="subtotal">Entra:</label>
                                    </div>
                                    <div class="form-floating mb-3 mt-3">
                                        <input class="form-control text-center bg-white subTotOut" readonly />
                                        <label for="discount">Sale:</label>
                                    </div>
                                    <div class="form-floating mb-3 mt-3">
                                        <input class="form-control text-center bg-white" id="totDiff" readonly />
                                        <label for="total">Diferencia:</label>
                                    </div>
                                </div>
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
                                <h6 class="text-center text-corporate mb-2">Observaciones</h6>
                                <textarea class="form-control mb-2" id="observation" rows="2"></textarea>
                                <div class="d-flex">
                                    <button class="btn btn-corporate btn-sm ms-auto" type="button" id="btnchangesReturns">Crear cambio/devolución</button>
                                </div>
                            </div>        

                        </div>
                    </div>
                    <div class="col-md-7 p-1">

                        <div class="card bl-yellow p-2" id="blqSaleCli" >
                            <h6 class="text-center text-corporate mb-2">Ventas permitidas para hacer cambios y/o devolución</h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-hover text-sm w-100" id="tblSalesCustomer">
                                    <thead class="text-center">
                                        <th>Venta</th> <th>Fecha</th> <th>Tienda</th> <th>Total</th>
                                    </thead>
                                </table>
                            </div>
                        </div>

                        <div class="d-none d-sm-block">
                            <div class="card hide" id="blqReferences" >

                                <ul class="nav nav-tabs">
                                    <li class="nav-item"> <a class="nav-link active" data-bs-toggle="tab" href="#refIn">Productos disponibles para devolución</a> </li>
                                    <li class="nav-item"> <a class="nav-link" data-bs-toggle="tab" href="#refOut">Referencias disponibles para cambio</a> </li>
                                </ul>

                                <div class="tab-content">
                                    <div class="tab-pane container active p-3" id="refIn">
                                        <div class="table-responsive mb-3">
                                            <table class="table table-sm text-sm w-100" id="tblSelIn">
                                                <thead> <th></th> <th>Ref</th> <th>Producto</th> <th>Precio</th> <th>Talla</th> <th>Cant</th> </thead>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="tab-pane container fade p-3" id="refOut">
                                        <div class="table-responsive mb-3">
                                            <table class="table table-sm text-sm w-100" id="tblSelOut">
                                                <thead> <th></th> <th>Ref</th> <th>Producto</th> <th>Precio</th> <th>Talla</th> <th>Stock</th> </thead>
                                            </table>
                                        </div>        
                                    </div>
                                </div>
                                
                            </div>
                        </div>

                    </div>
                </div>

                <form id="formChangesReturns" method="post">
                    <?php (new ControllerAction) -> changes_returns(); ?>
                    <input name="client_id" type="hidden" /> <input name="client_name" type="hidden" />
                    <input name="sale_involved" value="0" type="hidden"> <input name="id" value="0" type="hidden">
                    <input name="products_in" type="hidden" /> <input name="value_in" type="hidden" />
                    <input name="products_out" type="hidden" /> <input name="value_out" type="hidden" /> <input name="difference" type="hidden" />
                    <input name="cash" type="hidden" /> <input name="card" type="hidden" /> <input name="other" type="hidden" />
                    <input name="observation" type="hidden" />
                    <input name="vendor_id" type="hidden" value="<?=$user['id']?>" /> <input name="vendor_name" type="hidden" value="<?=$user['name']?>" />
                    <input name="terminal_id" type="hidden" value="<?=$terminals['id']?>" /> <input name="terminal_name" type="hidden" value="<?=$terminals['terminal_name']?>" />
                </form>

        </div>

    </div>

</div>




<script> const idc=<?=$idc?>, measure=<?= json_encode($measure, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>; </script>