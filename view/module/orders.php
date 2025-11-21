<style>
    #tblSales thead th { text-align: center; vertical-align: middle; }
    .select2-container--bootstrap-5 .select2-selection { text-align: left !important; }
    .select2-container--bootstrap-5 .select2-selection__placeholder { text-align: left !important; }
    .select2-container--bootstrap-5 .select2-selection__rendered { text-align: left !important; }
    .input-qty { width: 50px; margin: 0 auto; font-size: 11px; }
</style>

<?php   
$tags = ControllerGeneral::ctrRecord('all', 'tags', ['status' => 1]);
$references = ControllerGeneral::ctrRecord('all', 'references', ['status' => 1]);
?>
<div class="page">

    <div class="modal fade" id="modalSale">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">

                <div class="modal-header">
                    <h4 class="modal-title">Concretar venta</h4> <button type="button" class="btn-close small" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="row g-2">

                        <div class="col-md-5">
                            <div class="card bl-yellow pt-2 pb-0 mb-2"> <div class="text-center">Cliente</div> <div id="clientData"> </div> </div>
                            <div class="card bl-blue mb-2"> <div class="text-center">Pedido</div> <div id="tblSelected"> </div> </div>
                        </div>
                        
                        <div class="col-md-7">
                            <div class="card bl-green pt-2 pb-0 mb-2">
                                <div class="card-body px-2 pb-2">
                                    <div class="table-responsive">
                                        <div class="text-center">Disponible</div>
                                        <table class="table table-hover table-sm text-sm w-100" id="tblReferences">
                                            <thead class="text-center align-middle">
                                                <tr>
                                                    <th></th> <th>Ref</th> <th>Producto</th> <th>Precio</th> <th>Cant</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($references as $row): ?>
                                                    <tr>
                                                        <td> <button class="btn btn-corporate btn-sm" type="button"> <i class="fas fa-check-circle"></i> </button> </td>
                                                        <td><?= $row['ref'] ?></td> <td><?= $row['product'] ?></td> <td><?= $row['price'] ?></td> <td><?= $row['stock'] ?></td>
                                                    </tr>
                                                <?php endforeach ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

            </div>
        </div>
    </div>

    <div class="alert bg-color text-white p-1 mb-1 shadow-sm "><b class="text-capitalize">Pedidos</b></div>
    <div class="card ">
        <div class="card-body pb-2">
            <div class="container my-3">
                <div class="row justify-content-center">
                    <div class="col-12 col-md-2">
                        <?= renderSelectField([ 'name'=>'status','data'=>$tags,'icon'=>'thin fas fa-filter','filterField'=>'type','filterValue'=>'status','selected'=>$routes[2], 'requiredClass'=>'statusFilter', 'tooltip'=>'Filtro por estados' ]) ?>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-sm text-sm w-100" id="tblSales">
                    <thead>
                        <th>Fecha</th> <th>Orden</th> <th>Cliente</th> <th>Productos</th> <th>Observación</th> <th>Acciones</th>
                    </thead>
                </div>
            </div>
        </div>
    </div>
    
</div>




<script> const tags=<?= json_encode($tags, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;  </script>