<style>
    #tblSales thead th { text-align: center; vertical-align: middle; }
    .select2-container--bootstrap-5 .select2-selection { text-align: left !important; }
    .select2-container--bootstrap-5 .select2-selection__placeholder { text-align: left !important; }
    .select2-container--bootstrap-5 .select2-selection__rendered { text-align: left !important; }
</style>

<?php
$tags = ControllerGeneral::ctrRecord('all', 'tags', ['status' => 1]);
?>
<div class="page">
    <div class="alert bg-color text-white p-1 mb-1 shadow-sm "><b class="text-capitalize">Ventas web</b></div>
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
                <table class="table table-hover table-sm text-sm" id="tblSales">
                    <thead>
                        <th>Id</th> <th>Venta</th> <th>Cliente</th> <th>Productos</th> <th>Estado</th> <th>Observación</th> <th>Entrega</th> <th>Ciudad</th> <th>Celular</th> <th>Fecha</th> <th>Soporte</th> <th>Mensajeria</th> <th># Guia</th> <th>Acciones</th>
                    </thead>
                </div>
            </div>
        </div>
    </div>
</div>




<script> const tags=<?= json_encode($tags, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;  </script>