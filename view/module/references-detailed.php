<?php
$val = false;

if (isset($routes[2]) && is_numeric($routes[2])) {
    $product = ControllerGeneral::ctrRecord('single', 'references', ['id'=>$routes[2]]);
    $tags = ControllerGeneral::ctrRecord('all', 'tags', ['status'=>1]);
    $suppliers = ControllerGeneral::ctrRecord('all', 'suppliers', ['status'=>1]);
    $ecommerce = ControllerGeneral::ctrRecord('single', 'ecommerce', ['id'=>1]);

    $care = json_decode( $ecommerce['images_care'], true );

    if ($product) {
        $val = true;

        $available = $product['characteristics'] ?: "";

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
        <div class="page">
            <div class="alert bg-color text-white p-1 mb-1 shadow-sm d-flex ">
                <b class="text-capitalize">Detalle producto</b>
                <span class="ms-auto"><a href="<?= $url ?>ecommerce/references" class="btn btn-outline-light btn-sm">Referencias</a></span>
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

                            <div class="tab-content mt-4">
                                <div class="tab-pane container active" id="dataStore">
                                    <form id="formStore" method="post">
                                        <?php (new ControllerAction())->reference(); ?>
                                        <input type="hidden" id="idr" name="id" value="<?= e($product['id']) ?>">
                                        <div class="row g-1">
                                            <div class="col-md-12">
                                                <div class="row g-1">
                                                    <?= renderInputFieldFloating('ref', 3, e($product['ref']), 'Referencia', 'store') ?>
                                                    <?= renderInputFieldFloating('product', 5, e($product['product']), 'Producto', 'store') ?>
                                                    <?= renderSelectFieldFloating(['name'=>'supplier', 'label'=>'Proveedor', 'rows'=>4, 'data'=>$suppliers, 'iconClass'=>'txtCategory', 'valueField'=>'id',  'textField'=>'supplier', 'selected'=>$product['supplier'] ]) ?>
                                                    <?= renderInputFieldFloating('price1', 4, e($product['price1']), 'Precio', 'store') ?>
                                                    <?= renderInputFieldFloating('cost', 4, e($product['cost']), 'Costo', 'store') ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex mt-2">
                                            <button type="button" class="btn btn-corporate btn-sm ms-auto" id="btnUpdateStore"> Guardar cambios </button>
                                        </div>
                                </div>
                                <div class="tab-pane container " id="ecommerceData">
                                        <div class="row g-1">
                                            <div class="col-md-12">
                                                <div class="row g-1">
                                                    <?= renderInputFieldFloating('name_product', 4, e($product['name_product']), 'Nombre web', 'ecommerce') ?>
                                                    <?= renderTextareaFieldFloating('description', 8, e($product['description']), 1, 'Descripción', 'ecommerce') ?>
                                                    <?= renderSelectFieldFloating([ 'name'=>'category', 'label'=>'Categoria', 'rows'=>4,'data'=>$tags, 'icon'=>'fas fa-plus-circle', 'iconClass'=>'txtCategory', 'filterField'=>'type', 'filterValue'=>'category', 'valueField'=>'id', 'selected'=>$product['category'], 'requiredClass'=>'ecommerce' ]) ?>
                                                    <?= renderSelectFieldFloating([ 'name'=>'type', 'label'=>'Tipo', 'rows'=>4,'data'=>$tags, 'filterField'=>'type', 'filterValue'=>'edition', 'valueField'=>'code', 'selected'=>$product['type'], 'requiredClass'=>'ecommerce' ]) ?>
                                                    <?= renderSelectFieldFloating([ 'name'=>'care', 'label'=>'Cuidados', 'rows'=>4,'data'=>$care, 'valueField'=>'id', 'textField'=>'name', 'selected'=>$product['care'] ]) ?>
                                                    <?= renderInputFieldFloating('price3', 4, e($product['price3']), 'Precio web', 'ecommerce') ?>
                                                    <?= renderInputFieldFloating('discount_value', 4, e($product['discount_value']), 'Valor dto', 'ecommerce') ?>
                                                    <?= renderInputFieldFloating('discount_percentage', 4, e($product['discount_percentage']), 'Porcentaje dto', 'ecommerce') ?>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="row g-1">
                                                    <div class="col-md-12">
                                                        <div class="form-floating" id="keywordsBox"> </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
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
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>

            <script>
                const idr = <?= $routes[2] ?>;
                const product = <?= json_encode($product, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
                const available = "<?= $available ?>";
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




<div class="modal" id="modalAvailability">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="d-flex justify-content-between p-3">
                <h6>Carga inventario</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="field mb-1">
                    <input class="form-control required available" id="cant" placeholder="Cantidad" />
                    <i class="fat fas fa-hashtag" data-bs-toggle="tooltip" data-bs-placement="left" title="Cantidad"></i>
                </div>
                <div class="field mb-1">
                    <select class="form-control required available" id="size">
                        <option value="">Tamaño</option><?php foreach ($tags as $row) {
                                                            if ($row['type'] == 'size') {
                                                                echo '<option value="' . $row['id'] . '">' . $row['name'] . '</option>';
                                                            }
                                                        } ?>
                    </select>
                    <i class="fat fas fa-ruler-combined" data-bs-toggle="tooltip" data-bs-placement="left" title="Tamaño"></i>
                </div>
                <div class="field mb-1">
                    <select class="form-control required available" id="color">
                        <option value="">Color</option><?php foreach ($tags as $row) {
                                                            if ($row['type'] == 'color') {
                                                                echo '<option value="' . $row['id'] . '" cod="' . $row['other'] . '">' . $row['name'] . '</option>';
                                                            }
                                                        } ?>
                    </select>
                    <i class="fat fas fa-palette" data-bs-toggle="tooltip" data-bs-placement="left" title="Color"></i>
                </div>
                <div class="field mb-1">
                    <select class="form-control required " id="fit">
                        <option value="">Fit</option><?php foreach ($tags as $row) {
                                                            if ($row['type'] == 'fit') {
                                                                echo '<option value="' . $row['id'] . '" >' . $row['name'] . '</option>';
                                                            }
                                                        } ?>
                    </select>
                    <i class="fat fas fa-tshirt" data-bs-toggle="tooltip" data-bs-placement="left" title="Fit"></i>
                </div>
                <div class="d-flex mt-3">
                    <button class="btn btn-secondary btn-sm ms-auto" type="button" id="btnSaveAvailability">Guardar</button>
                </div>
            </div>
        </div>
    </div>
</div>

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