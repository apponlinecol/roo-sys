<?php $tags = ControllerGeneral::ctrRecord('all', 'tags', ['status' => 1]);?>
<div class="page">
    <div class="alert bg-color text-white p-1 mb-1 shadow-sm "><b class="text-capitalize">Referencias</b></div>
    <div class="card ">
        <div class="card-body pb-2">
            <div class="text-center">
                <button class="btn btn-corporate btn-sm me-auto mb-2" data-bs-toggle="modal" data-bs-target="#modalReference" id="">Producto nuevo</button>
            </div>
            <div class="table-responsive">
                <table class="table table-hover table-sm text-sm" id="tblReferences">
                    <thead>
                        <th>Imagen</th> <th>Ref</th> <th>Producto</th> <th>Categoria</th> <th>Precio1</th> <th>Stock</th> <th>Acciones</th>
                    </thead>
                </div>
            </div>
        </div>
    </div>
</div>


<script> const images=[], idr=null, tags=<?= json_encode($tags, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;  </script>




<div class="modal fade" id="modalReference">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title">Nuevo producto</h6>
                <button type="button" class="btn-close btn-sm " data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formNewReference" method="post">
                    <input name="id" type="hidden" value="0" />
                    <?php $newReference = new ControllerAction(); $newReference -> reference() ?>
                    <div class="field mb-1">
                        <input class="form-control reqNameRef" id="product" name="product" placeholder="Nombre del producto" />
                        <i class="fat fas fa-signature" data-bs-toggle="tooltip" data-bs-placement="left" title="Nombre unico"></i>
                    </div>
                    <div class="text-end p-2"> <button class="btn btn-outline-success btn-sm" id="btnNewProduct" type="button">Crear</button> </div>
                </form>
            </div>
        </div>
    </div>
</div>