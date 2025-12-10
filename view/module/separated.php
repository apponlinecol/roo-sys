<?php
$terminals = ControllerGeneral::ctrRecord('single','terminals',['id'=>$user['terminal']]);
$tags = ControllerGeneral::ctrRecord('all','tags',['status'=>1]);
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
    #tblPayments thead th:nth-child(1), #tblPayments tfoot th:nth-child(1) { width: 60% !important; }
    #tblPayments thead th:nth-child(2), #tblPayments tfoot th:nth-child(2) { width: 35% !important; }
    #tblPayments thead th:nth-child(3), #tblPayments tfoot th:nth-child(3) { width: 5% !important; text-align: center; }
</style>

<div class="page">

    <div class="alert bg-color text-white p-1 mb-1 shadow-sm "><b class="text-capitalize">Apartados</b></div>

    <div class="card ">

        <div class="card-body pb-3">

            <div class="row vertical-center" id="boxSearchClient">
                <div class="col-md-4">
                    <div class="field mb-1" >
                        <i class="thin fas fa-search"></i>
                        <select class="form-control" id="selClient"><option></option></select>
                    </div>
                </div>
            </div>

            <div class="hide" id="boxClient">

                <div class="row">
                    <div class="col-md-12"> <button class="btn btn-corporate btn-sm mb-3 float-end" id="btnSearch">Cambiar de cliente</button> </div>
                    <div class="col-md-5 p-1">
                        <div class="card bl-green p-2 mb-2 field" >
                            <p id="badgeClient"></p>
                        </div>
                        <div class="hide" id="blqSale" >
                            <div class="card bl-green p-2 " >
                                <div class="table-responsive">
                                    <table class="table text-sm table-sm w-100" id="tblSelection">
                                        <thead> <th>producto</th> <th>medida</th> <th>color</th> <th>cant</th> <th>costo</th> <th>total</th> </thead>
                                    </table>
                                </div>

                                <div class="input-group mt-3">
                                    <div class="form-floating ">
                                        <input class="form-control text-center bg-white" id="subTotal" readonly />
                                        <label for="subtotal">Subtotal:</label>
                                    </div>
                                    <div class="form-floating ">
                                        <input class="form-control text-center bg-white" id="discount" readonly />
                                        <label for="discount">Valor descuento:</label>
                                    </div>
                                    <div class="form-floating ">
                                        <input class="form-control text-center bg-white" id="total" readonly />
                                        <label for="total">Total:</label>
                                    </div>
                                </div>

                                <div class="input-group mb-2">
                                    <div class="form-floating ">
                                        <input class="form-control text-center bg-white" id="payment" readonly />
                                        <label for="subtotal">Pagos:</label>
                                    </div>
                                    <div class="form-floating ">
                                        <input class="form-control text-center bg-white" id="balance" readonly />
                                        <label for="total">Saldo:</label>
                                    </div>
                                </div>

                            </div>
                            <div class="card bl-green p-2 mt-2">
                                <h6 class="text-center text-corporate mb-2">Observaciones</h6>
                                <textarea class="form-control" id="observation" rows="2" readonly></textarea>
                            </div>
                            <div class="card bl-green p-2 mt-2" id="blqPayment">
                            <h6 class="text-center text-corporate mb-2">Forma de pago</h6>
                            <div class="table-responsive">
                                <table class="table table-sm text-sm w-100" id="tblPayments">
                                    <thead>
                                        <th>forma de pago</th> <th>Valor</th> <th></th>
                                    </thead>
                                    <tbody> </tbody>
                                    <tfoot>
                                        <tr></tr>
                                        <tr>
                                            <td> <?=renderSelectField([ 'name'=>'formPay', 'data'=>$tags, 'filterField'=>'type', 'filterValue'=>'payment', 'valueField'=>'code', 'textField'=>'name', 'class'=>'text-center', 'reqClass'=>'rPay' ])?> </td>
                                            <td> <?=renderInputField([ 'name'=>'valPay', 'place'=>'valor', 'class'=>'text-center formatDecimal', 'reqClass'=>'rPay' ])?> </td>
                                            <td> <button class="btn btn-corporate" id="btnPay" type="button" > <i class="far fa-check-square"></i> </button> </td>
                                        </tr>
                                    </tfoot>
                                </table>
                                <div class="d-flex mt-3">
                                    <button class="btn btn-corporate btn-sm ms-auto" type="button" id="btnPayment">Crear pago</button>
                                </div>
                            </div>
                        </div>
                        </div>

                    </div>

                    <div class="col-md-7 p-1">
                        <div class="card p-2">
                            <h6 class="text-center text-corporate mb-2">Apartados</h6>
                            <div class="table-responsive mb-3">
                                <table class="table table-sm table-hover text-sm w-100" id="tblSeparated">
                                    <thead> <th>Apartado</th> <th>Total</th> <th>Pago</th>  <th>Saldo</th> </thead>
                                </table>
                            </div>
                        </div>
                        <div class="hide">
                            <div class="card p-2">
                                <h6 class="text-center text-corporate mb-2">Referencias asociadas al proveedor</h6>
                                <div class="table-responsive mb-3">
                                    <table class="table table-sm text-sm w-100" id="tblProducts">
                                        <thead> <th></th> <th>Ref</th> <th>Producto</th> <th>Costo</th> </thead>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>

                <form id="formPayment" method="post">
                    <?php (new ControllerAction ) -> payment(); ?>
                    <input name="separated" value="0" type="hidden"> <input name="id" type="hidden" value="0" />
                    <input name="sales_id" type="hidden" /> <input name="terminal" type="hidden" />
                    <input name="client_id" type="hidden" /> <input name="client_name" type="hidden" />  
                    <input name="value" type="hidden" /> <input name="payments" type="hidden" />
                    <input name="cashier_id" type="hidden" value="<?=$user['id']?>" /> <input name="cashier_name" type="hidden" value="<?=$user['name']?>" />
                    <input name="terminal_id" type="hidden" value="<?=$terminals['id']?>" /> <input name="terminal_name" type="hidden" value="<?=$terminals['terminal_name']?>" />
                </form>

            </div>

        </div>

    </div>

</div>