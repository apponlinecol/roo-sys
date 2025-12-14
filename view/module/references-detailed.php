<?php
$val = false;

if (isset($routes[2]) && is_numeric($routes[2])) {
    $product = ControllerGeneral::ctrRecord('single', 'references', ['id'=>$routes[2]]);
    $tags = ControllerGeneral::ctrRecord('all', 'tags', ['status'=>1]);
    $suppliers = ControllerGeneral::ctrRecord('all', 'suppliers', ['status'=>1]);
    $ecommerce = ControllerGeneral::ctrRecord('single', 'ecommerce', ['id'=>1]);

    if ($product) {
        $val = true;

        $relativePath = str_replace('../', '', $product['main_image'] ?? '');
        $mainImage = (file_exists($relativePath) && is_file($relativePath))
            ? $relativePath
            : 'assets/img/template/default.webp';

        $directory = 'assets/img/references/' . $routes[2] . '/';

        $secondaryImages = json_decode($product['secondary_images'] ?? '[]', true);
        $secondaryImages = is_array($secondaryImages) ? $secondaryImages : [];

        $validImages = getValidImages($secondaryImages, __DIR__);

        if ($relativePath !== '') { $validImages = array_values(array_filter($validImages, fn($img) => trim($img) !== trim($relativePath))); }

        function buildPreviewConfig(array $imagePaths, int $id, string $directory, string $site, string $set): array {
            $directory = rtrim($directory, '/') . '/';
            return array_map(function ($imgPath) use ($id, $directory, $site, $set) {
                $filename = basename($imgPath);
                return [
                    'caption'      => $filename,
                    'key'          => $filename,
                    'downloadUrl'  => false,
                    'showRemove'   => true,
                    'url'          => '',
                    'extra'        => [
                        'remove' => $id,
                        'route'  => $directory,
                        'site'   => $site,
                        'set'    => $set
                    ]
                ];
            }, $imagePaths);
        }

        $initialPreviewConfig = buildPreviewConfig($validImages, $routes[2], $directory, 'references', 'secondary_images');

        function e($value) { return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8'); }
        ob_start();
?>

<style>
    .form-floating > .form-control {
        height: 70px !important;
        padding-top: 2rem !important;
        padding-bottom: .75rem !important;
        line-height: 1.3 !important;
    }
    .form-floating > .form-control.text-center {
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
    }
</style>

        <div class="page">
            <div class="alert bg-color text-white p-1 mb-1 shadow-sm d-flex ">
                <b class="text-capitalize">Detalle producto</b>
                <span class="ms-auto"><a href="<?= $url ?>inventories/references" class="btn btn-outline-light btn-sm">Referencias</a></span>
            </div>

            <div class="card">
                <div class="row g-0 text-lg">
                    <div class="col-md-3">
                        <div class="image-upload m-1">
                            <label for="main-image-ref">
                                <img src="<?= $url . $mainImage ?>" class="img-thumbnail hand closeTooltip"
                                    data-bs-toggle="tooltip" data-bs-placement="bottom"
                                    title="Clic acá para cambiar imagen">
                            </label>
                            <input id="main-image-ref" class="main-image" idr="<?= e($product['id']) ?>" field="main_image" tbl="references" type="file" />
                        </div>
                    </div>

                    <div class="col-md-9">
                        <div class="card p-2 m-1">
                            <ul class="nav nav-pills">
                                <li class="nav-item"><button class="btn active" data-bs-toggle="tab" href="#dataStore">Punto de venta</button></li>
                                <li class="nav-item"><button class="btn " data-bs-toggle="tab" href="#ecommerceData">E-commerce</button></li>
                            </ul>

                            <form id="formStore" method="post"> <?php (new ControllerAction())->reference(); ?>
                                <div class="tab-content mt-4">
                                    <div class="tab-pane container active" id="dataStore">
                                        <input type="hidden" id="idr" name="id" value="<?= e($product['id']) ?>">
                                        <div class="row g-2">
                                            <div class="col-md-12">
                                                <div class="row g-2">
                                                    <?= renderInputFieldFloating(['name'=>'ref', 'rows'=>3, 'label'=>'Referencia', 'value'=>$product['ref'], 'reqClass'=>'store' ]) ?>
                                                    <?= renderInputFieldFloating(['name'=>'product', 'rows'=>5, 'label'=>'Producto', 'value'=>$product['product'], 'reqClass'=>'store' ]) ?>
                                                    <?= renderSelectFieldFloating(['name'=>'supplier_id', 'label'=>'Proveedor', 'rows'=>4, 'data'=>$suppliers, 'iconClass'=>'txtCategory', 'valueField'=>'id',  'textField'=>'supplier', 'selected'=>$product['supplier_id'] ]) ?>
                                                    <?= renderInputFieldFloating(['name'=>'price1', 'rows'=>4, 'label'=>'Precio', 'value'=>$product['price1'], 'reqClass'=>'store', 'class'=>'formatDecimal formatDecimalFromDB' ]) ?>
                                                    <?= renderInputFieldFloating(['name'=>'cost', 'rows'=>4, 'label'=>'Costo', 'value'=>$product['cost'], 'reqClass'=>'store', 'class'=>'formatDecimal formatDecimalFromDB' ]) ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12 mt-3">
                                                <div class="card" id="blqImages">
                                                    <a class="btn vertical-center boxIcon" data-bs-toggle="collapse" href="#bodyAvailable">
                                                        <span>Existencias</span> <i class="fas fa-angle-up ms-auto text-sm"></i>
                                                    </a>
                                                    <div class="collapse show pb-1 m-1" id="bodyAvailable">
                                                        <div class="card">
                                                            <div class="table-responsive p-1">
                                                                <table class="table table-sm text-sm mb-0" id="tblAvailability">
                                                                    <thead>
                                                                        <tr> <th>Cantidad</th> <th>Tamaño</th> <th>Color</th> <th>UPC</th> <th>Acciones</th> </tr>
                                                                    </thead>
                                                                    <tbody> </tbody>
                                                                    <tfoot>
                                                                        <tr>
                                                                            <td> <?=renderInputField([ 'name'=>'qty', 'place'=>'Cantidad', 'class'=>'formatWhole text-center', 'reqClass'=>'rAva' ])?> </td>
                                                                            <td> <?=renderSelectField([ 'name'=>'size', 'data'=>$tags, 'filterField'=>'type', 'filterValue'=>'size', 'valueField'=>'code', 'textField'=>'name', 'class'=>'text-center', 'reqClass'=>'rAva' ])?> </td>
                                                                            <td> <?=renderSelectField([ 'name'=>'color', 'data'=>$tags, 'filterField'=>'type', 'filterValue'=>'color', 'valueField'=>'code', 'textField'=>'name', 'class'=>'text-center', 'reqClass'=>'rAva' ])?> </td>
                                                                            <td> <button class="btn btn-corporate" id="btnAvailable" type="button" > <i class="far fa-check-square"></i> </button> </td> <td></td>
                                                                        </tr>
                                                                    </tfoot>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <div class="d-flex mt-2">
                                            <button type="button" class="btn btn-corporate btn-sm ms-auto" id="btnUpdateStore"> Guardar cambios </button>
                                        </div>
                                    </div>
                                    <div class="tab-pane container " id="ecommerceData">
                                        <div class="row g-2">
                                            <div class="col-md-12">
                                                <div class="row g-2">
                                                    <?= renderInputFieldFloating(['name'=>'name_product', 'rows'=>3, 'label'=>'Nombre web', 'value'=>$product['name_product'], 'reqClass'=>'ecommerce' ]) ?>
                                                    <?= renderTextareaFieldFloating('description', 6, e($product['description']), 1, 'Descripción', 'ecommerce') ?>
                                                    <?= renderSelectFieldFloating([ 'name'=>'category', 'label'=>'Categoria', 'rows'=>3,'data'=>$tags, 'icon'=>'fas fa-plus-circle', 'iconClass'=>'txtCategory', 'filterField'=>'type', 'filterValue'=>'category', 'valueField'=>'id', 'selected'=>$product['category'], 'requiredClass'=>'ecommerce' ]) ?>
                                                    <?= renderInputFieldFloating(['name'=>'price3', 'rows'=>4, 'label'=>'Precio web', 'value'=>$product['price3'], 'reqClass'=>'ecommerce', 'class'=>'formatDecimal formatDecimalFromDB' ]) ?>
                                                    <?= renderInputFieldFloating(['name'=>'discount_value', 'rows'=>4, 'label'=>'Valor dto', 'value'=>$product['discount_value'], 'reqClass'=>'ecommerce', 'class'=>'formatDecimal formatDecimalFromDB' ]) ?>
                                                    <?= renderInputFieldFloating(['name'=>'discount_percentage', 'rows'=>4, 'label'=>'Porcentaje dto', 'value'=>$product['discount_percentage'], 'reqClass'=>'ecommerce', 'class'=>'formatDecimal formatDecimalFromDB' ]) ?>
                                                </div>
                                            </div>
                                            <div class="col-md-12 mt-4">
                                                <div class="form-floating" id="keywordsBox"> </div>
                                            </div>
                                            <div class="col-md-12 mt-3">
                                                <div class="card" id="blqImages">
                                                    <a class="btn vertical-center boxIcon" data-bs-toggle="collapse" href="#bodyImages">
                                                        <span class="fw-bold">Imagenes secundarias</span> <i class="fas fa-angle-down ms-auto text-sm"></i>
                                                    </a>
                                                    <div class="collapse pb-1" id="bodyImages">
                                                        <div class="card p-2 m-2">
                                                            <div class="kv-main">
                                                                <div class="page-header">
                                                                    <form enctype="multipart/form-data">
                                                                        <div class="file-loading">
                                                                            <input id="images" name="images[]" type="file" multiple>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex mt-2">
                                            <button type="button" class="btn btn-corporate btn-sm ms-auto" id="btnUpdateEcommerce"> Guardar cambios </button>
                                        </div>
                                    </div>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
            </div>

            <script>
                const idr = <?= $routes[2] ?>;
                const product = <?= json_encode($product, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
                const available = JSON.parse(<?= json_encode($product['available'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?> || '[]');
                const images = <?= json_encode($validImages, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
                const previewConfig = <?= json_encode($initialPreviewConfig, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
                directory = "<?= $directory ?>";
            </script>

        <?php
        echo ob_get_clean();
    }
}

if (!$val):
    ?>
    <div class="page">
        <section id="404" class="p-5 m-5">
            <div class="container text-center">
                <h3><i class="fas fa-exclamation-triangle color"></i>Oops! El producto está mal seleccionado</h3>
                <p>Ocurrió un error al manipular la URL del producto. Puede <a href="#" class="color back">regresar</a> o elegirlo nuevamente de la lista de <a href="<?= $url ?>ecommerce/references" class="color">productos</a>.</p>
            </div>
        </section>
    </div>
<?php endif; ?>



<div class="modal fade" id="modalTags">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="d-flex justify-content-between p-3">
                <h6 id="titleTags"></h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formTags" method="post" >
                    <?php $new = new ControllerAction; $new->newTag() ?>
                    <input name="newTag" value="category" type="hidden" />
                    <?= renderInputField([ 'name'=>'name', 'place'=>'nombre...', 'icon'=>'thin fas fa-signature', 'tbl'=>'tags', 'field'=>'tag', 'reqClass'=>'newTag' ]) ?>
                    <div class="d-flex pt-2">
                        <button class="btn btn-corporate btn-sm ms-auto" type="button" id="btnSaveTag" >Guardar</button></div>
                    </div>
                </form>                                                        
            </div>
        </div>
    </div>
</div>
