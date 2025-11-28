<?php
    $policies = ControllerGeneral::ctrRecord('all', 'policies_conditions');
    $ecommerce = ControllerGeneral::ctrRecord('single', 'ecommerce', ['id' => 1]);
    $sliders = ControllerGeneral::ctrRecord('all', 'sliders');
    $shops = ControllerGeneral::ctrRecord('all', 'shops');
    $tags = ControllerGeneral::ctrRecord('all', 'tags');
    $emails = ControllerGeneral::ctrRecord('all', 'emails_sending');

    $dirImgClothing = 'assets/img/ecommerce/images-category/clothing/';
    $imagesClothing = json_decode($ecommerce['images_menu_clothing'] ?? '[]', true);
    $imagesClothing = is_array($imagesClothing) ? $imagesClothing : [];
    $validImagesClothing = getValidImages($imagesClothing, __DIR__);
    $initialPreviewConfigClothing = buildPreviewConfig($validImagesClothing, 1, $dirImgClothing, 'ecommerce', 'images_menu_clothing');

    $dirImgAccessories = 'assets/img/ecommerce/images-category/accessories/';
    $imagesAccessories = json_decode($ecommerce['images_menu_accessories'] ?? '[]', true);
    $imagesAccessories = is_array($imagesAccessories) ? $imagesAccessories : [];
    $validImagesAccessories = getValidImages($imagesAccessories, __DIR__);
    $initialPreviewConfigAccessories = buildPreviewConfig($validImagesAccessories, 1, $dirImgAccessories, 'ecommerce', 'images_menu_accessories');
?>

<style>
    .container { font-family: Arial, Helvetica, sans-serif; max-width:600px; margin:20px auto; background:#DEDAD2;; overflow:hidden; box-shadow:0 2px 6px rgba(0,0,0,0.1); }
    .header {text-align:center; padding:20px; }
    .header img { max-width: 300px; }
    .body { padding:20px; font-size:15px; color:#333; }
    .body h2 { color:#004080; }
    .link{ padding-top: 20px; font-size: 50px; font-weight: 700; text-align: center; color: #004080}
    .footer { background:#f0f0f0; padding:10px; margin:20px; text-align:center; font-size:12px; color:#777; }
</style>

<div class="page">
    <div class="alert bg-color text-white p-1 mb-1 shadow-sm">
        <b class="text-capitalize"><?= $subV['name'] ?></b>
    </div>

    <div class="card p-2">
        <div class="row g-2" id="accordionSettings">

            <div class="col-md-12">
                <div class="card p-1">
                    <div class="d-flex">
                        <?php $btnSta = $ecommerce['status'] == '1' ? '<button class="btn btn-sm btn-outline-success btnStaEco" data-toggle="tooltip" title="Inactivar" data-sta="0"> <i class="fas fa-toggle-off"></i> </button>' : '<button class="btn btn-sm btn-outline-danger btnStaEco" data-toggle="tooltip" title="Activar" data-sta="1"> <i class="fas fa-toggle-on"></i> </button>' ; ?>
                        <div class="ms-auto small"><b>Estado tienda web <span class="ms-3" > <?=$btnSta?> </span></b></div>
                    </div>
                </div>
            </div>

            <div class="col-md-5">

                <div class="card mb-2" id="imagesGeneral">
                    <a class="btn vertical-center boxIcon" data-bs-toggle="collapse" href="#bodyImgGeneral">
                        <span class="fw-bold">Imagenes generales</span>
                        <i class="fas fa-plus ms-auto text-sm"></i>
                    </a>
                    <div class="collapse pb-1" id="bodyImgGeneral" data-bs-parent="#accordionSettings">
                        <div class="card p-2 m-2">
                            <div class="card p-3">
                                <div class="row g-3 vertical-center">

                                    <div class="col-md-3 text-end"><b>fondo page:</b></div>
                                    <div class="col-md-9 text-center">
                                        <div class="image-upload">
                                            <label for="main-image-background">
                                                <img src="<?= $url . str_replace('../', '', $ecommerce['background_page']) ?>" alt="background"
                                                    class="rounded w-50 hand" data-bs-toggle="tooltip"
                                                    title="Clic acá para cambiar el fondo de pagina">
                                            </label>
                                            <input id="main-image-background" class="main-image" idr="1" field="background_page" tbl="ecommerce" folder="resources" type="file" />
                                        </div>
                                    </div>

                                    <div class="col-md-3 text-end"><b>Logo header:</b></div>
                                    <div class="col-md-9 text-center">
                                        <div class="image-upload">
                                            <label for="main-image-log-header">
                                                <img src="<?= $url . str_replace('../', '', $ecommerce['logo_header']) ?>" alt="logo"
                                                    class="rounded w-50 hand" data-bs-toggle="tooltip"
                                                    title="Clic acá para cambiar el logo del header">
                                            </label>
                                            <input id="main-image-log-header" class="main-image" idr="1" field="logo_header" tbl="ecommerce" folder="resources" type="file" />
                                        </div>
                                    </div>

                                    <div class="col-md-3 text-end"><b>Categorias:</b></div>
                                    <div class="col-md-9 text-center">
                                        <div class="image-upload">
                                            <label for="main-image-cat_backgroung">
                                                <img src="<?= $url . str_replace('../', '', $ecommerce['category_background']) ?>" alt="logo"
                                                    class="rounded w-50 hand" data-bs-toggle="tooltip"
                                                    title="Clic acá para cambiar categorias">
                                            </label>
                                            <input id="main-image-cat_backgroung" class="main-image" idr="1" field="category_background" tbl="ecommerce" folder="resources" type="file" />
                                        </div>
                                    </div>

                                    <div class="col-md-3 text-end"><b>Banner blog:</b></div>
                                    <div class="col-md-9 text-center">
                                        <div class="image-upload">
                                            <label for="main-image-blo-image">
                                                <img src="<?= $url . str_replace('../', '', $ecommerce['blog_image']) ?>" alt="logo"
                                                    class="rounded w-50 hand" data-bs-toggle="tooltip"
                                                    title="Clic acá para cambiar el banner del blog">
                                            </label>
                                            <input id="main-image-blo-image" class="main-image" idr="1" field="blog_image" tbl="ecommerce" folder="resources" type="file" />
                                        </div>
                                    </div>

                                    <div class="col-md-3 text-end"><b>Banner tiendas:</b></div>
                                    <div class="col-md-9 text-center">
                                        <div class="image-upload">
                                            <label for="main-image-logo-sto-image">
                                                <img src="<?= $url . str_replace('../', '', $ecommerce['store_image']) ?>" alt="logo"
                                                    class="rounded w-50 hand" data-bs-toggle="tooltip"
                                                    title="Clic acá para cambiar el banner de tiendas">
                                            </label>
                                            <input id="main-image-logo-sto-image" class="main-image" idr="1" field="store_image" tbl="ecommerce" folder="resources" type="file" />
                                        </div>
                                    </div>

                                    <div class="col-md-3 text-end"><b>Logo footer:</b></div>
                                    <div class="col-md-9 text-center">
                                        <div class="image-upload">
                                            <label for="main-image-log-footer">
                                                <img src="<?= $url . str_replace('../', '', $ecommerce['logo_footer']) ?>" alt="logo"
                                                    class="rounded w-50 hand" data-bs-toggle="tooltip"
                                                    title="Clic acá para cambiar el logo del footer">
                                            </label>
                                            <input id="main-image-log-footer" class="main-image" idr="1" field="logo_footer" tbl="ecommerce" folder="resources" type="file" />
                                        </div>
                                    </div>

                                    <div class="col-md-3 text-end"><b>Izquierdo-Derecho:</b></div>
                                    <div class="col-md-9 text-center">
                                        <div class="image-upload">
                                            <label for="main-image-left-right">
                                                <img src="<?= $url . str_replace('../', '', $ecommerce['left_right_footer']) ?>" alt="logo"
                                                    class="rounded w-25 hand" data-bs-toggle="tooltip"
                                                    title="Clic acá para cambiar footer izquierdo">
                                            </label>
                                            <input id="main-image-left-right" class="main-image" idr="1" field="left_right_footer" tbl="ecommerce" folder="resources" type="file" />
                                        </div>
                                    </div>

                                    <div class="col-md-3 text-end"><b>Edición ltda:</b></div>
                                    <div class="col-md-9 text-center">
                                        <div class="image-upload">
                                            <label for="main-image-limited">
                                                <img src="<?= $url . str_replace('../', '', $ecommerce['limited']) ?>" alt="logo"
                                                    class="rounded w-50 hand" data-bs-toggle="tooltip"
                                                    title="Clic acá para cambiar etiqueta edición limitada">
                                            </label>
                                            <input id="main-image-limited" class="main-image" idr="1" field="limited" tbl="ecommerce" folder="resources" type="file" />
                                        </div>
                                    </div>

                                    <div class="col-md-3 text-end"><b>Like:</b></div>
                                    <div class="col-md-9 text-center">
                                        <div class="image-upload">
                                            <label for="main-image-like">
                                                <img src="<?= $url . str_replace('../', '', $ecommerce['likes']) ?>" alt="logo"
                                                    class="rounded w-50 hand" data-bs-toggle="tooltip"
                                                    title="Clic acá para cambiar la etiqueta de likes">
                                            </label>
                                            <input id="main-image-like" class="main-image" idr="1" field="likes" tbl="ecommerce" folder="resources" type="file" />
                                        </div>
                                    </div>

                                    <div class="col-md-3 text-end"><b>gif loading:</b></div>
                                    <div class="col-md-9 text-center">
                                        <div class="image-upload">
                                            <label for="main-image-gif">
                                                <img src="<?= $url . str_replace('../', '', $ecommerce['gif_loading']) ?>" alt="gif"
                                                    class="rounded w-50 hand" data-bs-toggle="tooltip"
                                                    title="Clic acá para cambiar la etiqueta de likes">
                                            </label>
                                            <input id="main-image-gif" class="main-image" idr="1" field="gif_loading" tbl="ecommerce" folder="resources" type="file" />
                                        </div>
                                    </div>

                                    <div class="col-md-3 text-end"><b>Bloqueo web:</b></div>
                                    <div class="col-md-9 text-center">
                                        <div class="image-upload">
                                            <label for="main-image-500">
                                                <img src="<?= $url . str_replace('../', '', $ecommerce['image_500']) ?>" alt="image_500"
                                                    class="rounded w-50 hand" data-bs-toggle="tooltip"
                                                    title="Clic acá para cambiar bloqueo web">
                                            </label>
                                            <input id="main-image-500" class="main-image" idr="1" field="image_500" tbl="ecommerce" folder="resources" type="file" />
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-2" id="textsGeneral">
                    <a class="btn vertical-center boxIcon" data-bs-toggle="collapse" href="#bodyTxtGeneral">
                        <span class="fw-bold">Textos generales</span>
                        <i class="fas fa-plus ms-auto text-sm"></i>
                    </a>
                    <div class="collapse pb-1" id="bodyTxtGeneral" data-bs-parent="#accordionSettings">
                        <div class="card p-2 m-2">
                            <div class="card p-3">
                                <div class="row g-3 vertical-center">

                                    <div class="col-md-3 text-end"><b>Primer marquesina:</b></div>
                                    <div class="col-md-9">
                                        <input class="form-control textUpdate" idr="1" type="text" tbl="ecommerce" field="marquezine_first" value="<?= $ecommerce['marquezine_first'] ?>">
                                    </div>

                                    <div class="col-md-3 text-end"><b>Segunda marquesina:</b></div>
                                    <div class="col-md-9">
                                        <input class="form-control textUpdate" idr="1" type="text" tbl="ecommerce" field="marquezine_second" value="<?= $ecommerce['marquezine_second'] ?>">
                                    </div>

                                    <div class="col-md-3 text-end"><b>Whatsapp:</b></div>
                                    <div class="col-md-9">
                                        <input class="form-control textUpdate" idr="1" type="text" tbl="ecommerce" field="whatsapp" value="<?= $ecommerce['whatsapp'] ?>">
                                    </div>

                                    <div class="col-md-3 text-end"><b>Instagram:</b></div>
                                    <div class="col-md-9">
                                        <input class="form-control textUpdate" idr="1" type="text" tbl="ecommerce" field="instagram" value="<?= $ecommerce['instagram'] ?>">
                                    </div>

                                    <div class="col-md-3 text-end"><b>Facebook:</b></div>
                                    <div class="col-md-9">
                                        <input class="form-control textUpdate" idr="1" type="text" tbl="ecommerce" field="facebook" value="<?= $ecommerce['facebook'] ?>">
                                    </div>

                                    <div class="col-md-3 text-end"><b>Tiktok:</b></div>
                                    <div class="col-md-9">
                                        <input class="form-control textUpdate" idr="1" type="text" tbl="ecommerce" field="tiktok" value="<?= $ecommerce['tiktok'] ?>">
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-2" id="imagesCare">
                    <a class="btn vertical-center boxIcon" data-bs-toggle="collapse" href="#bodyImgCare">
                        <span class="fw-bold">Imagenes cuidados y limpieza</span>
                        <i class="fas fa-plus ms-auto text-sm"></i>
                    </a>
                    <div class="collapse pb-1" id="bodyImgCare" data-bs-parent="#accordionSettings">
                        <div class="card p-2 m-2">
                            <div class="card p-3">
                                <div class="row align-items-center g-2">
                                    <div class="col-md-9">
                                        <?= renderInputField(['name'=>'txtCare', 'place'=>'Nombre imagen', 'icon'=>'fat fas fa-signature', 'reqClass'=>'rCare' ])?>
                                    </div>
                                    <div class="col-md-3 text-center">
                                        <div class="image-upload">
                                            <label for="careImage">
                                                <img src="<?= $url . 'assets/img/template/default.webp' ?>" alt="careImg"  class="rounded w-50 hand"  data-bs-toggle="tooltip"  title="Clic acá para cargar nueva imagen">
                                            </label>
                                            <input id="careImage" type="file" />
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                
                                <?php $imgCare = json_decode($ecommerce['images_care'] ?? '[]', true) ?: []; 
                                foreach ($imgCare as $row):  $inputId = "careImageUp{$row['id']}"; ?>
                                <div class="row g-3 align-items-center mb-3">
                                    <div class="col-md-7">
                                        <div class="image-upload text-center">
                                            <label for="<?= $inputId ?>">
                                                <img src="<?= $url.htmlspecialchars($row['img']) ?>" alt="careImg<?= $row['id'] ?>" class="rounded w-100 hand" data-bs-toggle="tooltip" title="Clic acá para cambiar la imagen" >
                                            </label>
                                            <input id="<?= $inputId ?>" class="imgUpdateCare" data-idr="<?= $row['id'] ?>" type="file" />
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <input class="form-control textUpdate" idr="<?=$row['id']?>" tbl="ecommerce" field="images_care" value="<?= htmlspecialchars($row['name']) ?>" type="text" />
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-2" id="textsFinal">
                    <a class="btn vertical-center boxIcon" data-bs-toggle="collapse" href="#bodyTxtFinal">
                        <span class="fw-bold">Textos del final</span>
                        <i class="fas fa-plus ms-auto text-sm"></i>
                    </a>
                    <div class="collapse pb-1" id="bodyTxtFinal" data-bs-parent="#accordionSettings">
                        <div class="card p-2 m-2">
                            <div class="card p-3">
                                <div class="row g-3 vertical-center">

                                    <label for="text_home">Texto del home:</label>
                                    <div class="field mb-1">
                                        <textarea id="text_home" class="form-control" data-widt="100%" ></textarea>
                                        <i class="thin fas fa-file-alt" data-bs-toggle="tooltip" data-bs-placement="left" title="Texto home"></i>
                                        <i class="save fas fa-save txtSave" data-bs-toggle="tooltip" data-bs-placement="left" title="Guardar texto" idr="1" tbl="ecommerce" field="text_home"></i>
                                    </div>

                                    <label for="text_clothing">Texto de la ropa:</label>
                                    <div class="field mb-1">
                                        <textarea id="text_clothing" class="form-control" data-widt="100%" ></textarea>
                                        <i class="thin fas fa-file-alt" data-bs-toggle="tooltip" data-bs-placement="left" title="Texto ropa"></i>
                                        <i class="save fas fa-save txtSave" data-bs-toggle="tooltip" data-bs-placement="left" title="Guardar texto" idr="1" tbl="ecommerce" field="text_clothing" ></i>
                                    </div>

                                    <label for="text_accessories">Texto del home:</label>
                                    <div class="field mb-1">
                                        <textarea id="text_accessories" class="form-control" data-widt="100%" ></textarea>
                                        <i class="thin fas fa-file-alt" data-bs-toggle="tooltip" data-bs-placement="left" title="Texto accesorios"></i>
                                        <i class="save fas fa-save txtSave" data-bs-toggle="tooltip" data-bs-placement="left" title="Guardar texto" idr="1" tbl="ecommerce" field="text_accessories"></i>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-2" id="blqEmails">
                    <a class="btn vertical-center boxIcon" data-bs-toggle="collapse" href="#bodyEmails">
                        <span class="fw-bold">Correos electrónicos</span>
                        <i class="fas fa-plus ms-auto text-sm"></i>
                    </a>
                    <div class="collapse pb-1" id="bodyEmails">
                        <div class="card-body">
                            <div class="accordion" id="accordionEmails">
                                <?php foreach ($emails as $email): 
                                    $mainImage = preg_replace('#^\.\./#', '', $email['main_image'] ?? '');
                                ?>
                                <div class="accordion-item">
                                    <h2 class="accordion-header p-0 m-0" id="heading<?=$email['id']?>">
                                        <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#bodyEmail<?=$email['id']?>"  aria-expanded="false" aria-controls="bodyEmail<?=$email['id']?>"> <?=$email['name']?> </button>
                                    </h2>
                                    <div id="bodyEmail<?=$email['id']?>" class="accordion-collapse collapse" data-bs-parent="#accordionEmails">
                                        <div class="accordion-body text-center">
                                            
                                            <div class="d-flex">
                                                <i class="fas fa-file-image ms-auto text-xl color previsual hand" data-idr="<?=$email['id']?>" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Previsual"></i>
                                            </div>
                                            
                                            <div class="image-upload d-inline-block mb-3">
                                                <label for="main-image-ref-<?= $email['id'] ?>">
                                                    <img src="<?= htmlspecialchars($url . $mainImage) ?>" class="img-thumbnail hand closeTooltip w-25 mx-auto" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Clic acá para cambiar imagen">
                                                </label>
                                                <input id="main-image-ref-<?= $email['id'] ?>" class="main-image d-none" idr="<?=$email['id']?>" field="main_image" tbl="emails_sending" folder="resources" type="file" />
                                            </div>

                                            <label>Asunto:</label>
                                            <textarea class="form-control textUpdate mb-2" idr="<?=$email['id']?>" field="subject" tbl="emails_sending"><?=$email['subject']?></textarea>

                                            <label>Título:</label>
                                            <textarea class="form-control textUpdate mb-2" idr="<?=$email['id']?>" field="title" tbl="emails_sending"><?=$email['title']?></textarea>

                                            <label>Mensaje:</label>
                                            <textarea class="form-control textUpdate mb-2" idr="<?=$email['id']?>" field="message" tbl="emails_sending"><?=$email['message']?></textarea>

                                            <label>Pie de página:</label>
                                            <textarea class="form-control textUpdate mb-2" idr="<?=$email['id']?>" field="footer" tbl="emails_sending"><?=$email['footer']?></textarea>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>


            </div>


            <div class="col-md-7">

                <div class="card mb-2" id="blqSliders">
                    <a class="btn vertical-center boxIcon" data-bs-toggle="collapse" href="#sliders">
                        <span class="fw-bold">Carrusel</span>
                        <i class="fas fa-plus ms-auto text-sm"></i>
                    </a>
                    <div class="collapse pb-1" id="sliders" data-bs-parent="#accordionSettings">
                        <div class="card m-2">
                            <div class="table-responsive">
                                <table class="table table-sm text-sm align-middle w-100" id="tblSliders">
                                    <thead class="text-center">
                                        <tr>
                                            <th></th>
                                            <th>Imagen</th>
                                            <th>Url btn</th>
                                            <th>Texto btn</th>
                                            <th>Boton</th>
                                            <th>Acciones</th>
                                            <th>sort</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($sliders as $row): $id = (int)$row['id'];
                                            $sta = $row['status'] != 1
                                                ? '<button class="btn btn-sm btn-outline-danger btnSta" data-toggle="tooltip" title="Activar" idr="' . $id . '" tbl="sliders" sta="1"> <i class="fas fa-toggle-off"></i> </button>'
                                                : '<button class="btn btn-sm btn-outline-success btnSta" data-toggle="tooltip" title="Desactivar" idr="' . $id . '" tbl="sliders" sta="0"> <i class="fas fa-toggle-on"></i> </button>';
                                        ?>
                                            <tr data-id="<?=$id?>">
                                                <td class="move text-center">::</td>
                                                <td width="20%">
                                                    <div class="image-upload">
                                                        <label for="main-image-slider<?=$id?>">
                                                            <img src="<?= $url . $row['main_image'] ?>" alt="slider<?=$id?>"
                                                                class="img-fluid hand" data-bs-toggle="tooltip"
                                                                title="Clic acá para cambiar imagen del slider">
                                                        </label>
                                                        <input id="main-image-slider<?=$id?>" class="main-image" idr="<?=$id?>" field="main_image" tbl="sliders" folder="slider" type="file" />
                                                    </div>
                                                </td>
                                                <td> <input class="form-control textUpdate" idr="<?=$id?>" tbl="sliders" type="text" field="url_button" value="<?= $row['url_button'] ?>" /> </td>
                                                <td> <input class="form-control textUpdate" idr="<?=$id?>" tbl="sliders" type="text" field="text_button" value="<?= $row['text_button'] ?>" /> </td>
                                                <td width="15%">
                                                    <select class="form-control textUpdate" idr="<?=$id?>" tbl="sliders" type="text" field="color_button">
                                                        <option></option>
                                                        <?php foreach ($tags as $sel): ?>
                                                            <?php if ($sel['type'] == 'select'): ?>
                                                                <option value="<?= $sel['name'] ?>" <?= ($row['color_button'] === $sel['name']) ? 'selected' : '' ?>><?= $sel['name'] ?></option>
                                                            <?php endif ?>
                                                        <?php endforeach ?>
                                                    </select>
                                                </td>
                                                <td><?= $sta ?></td>
                                                <td><?= $row['sort'] ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-2" id="blqImagesMenu">
                    <a class="btn vertical-center boxIcon" data-bs-toggle="collapse" href="#imagesMenu">
                        <span class="fw-bold">Imagenes menu</span>
                        <i class="fas fa-plus ms-auto text-sm"></i>
                    </a>
                    <div class="collapse pb-1" id="imagesMenu" data-bs-parent="#accordionSettings">
                        <div class="card m-2">

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card m-2" id="blqImagesClothing">
                                        <a class="btn vertical-center boxIcon" data-bs-toggle="collapse" href="#bodyImagesClothing">
                                            <span class="fw-bold">Ropa</span> <i class="fas fa-angle-down ms-auto text-sm"></i>
                                        </a>
                                        <div class="collapse pb-1" id="bodyImagesClothing">
                                            <div class="card p-2 m-2">
                                                <div class="kv-main">
                                                    <div class="page-header">
                                                        <form enctype="multipart/form-data">
                                                            <div class="file-loading">
                                                                <input id="imagesClothing" name="images[]" type="file" multiple>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="card m-2" id="blqImagesClothing">
                                        <a class="btn vertical-center boxIcon" data-bs-toggle="collapse" href="#bodyImagesAccessories">
                                            <span class="fw-bold">Accesorios</span> <i class="fas fa-angle-down ms-auto text-sm"></i>
                                        </a>
                                        <div class="collapse pb-1" id="bodyImagesAccessories">
                                            <div class="card p-2 m-2">
                                                <div class="kv-main">
                                                    <div class="page-header">
                                                        <form enctype="multipart/form-data">
                                                            <div class="file-loading">
                                                                <input id="imagesAccessories" name="images[]" type="file" multiple>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div>

                <div class="card mb-2" id="blqShops">
                    <a class="btn vertical-center boxIcon" data-bs-toggle="collapse" href="#shops">
                        <span class="fw-bold">Tiendas</span>
                        <i class="fas fa-plus ms-auto text-sm"></i>
                    </a>
                    <div class="collapse pb-1" id="shops" data-bs-parent="#accordionSettings">
                        <div class="card p-2 m-2">
                            <div class="row">
                                <?php foreach($shops as $row): $id = (int)$row['id'];?>
                                <div class="col-md-6">
                                    <div class="card p-1">
                                        <div class="image-upload mb-2">
                                            <label for="main-image-slider<?=$id?>">
                                                <img src="<?= $url . $row['main_image'] ?>" alt="slider<?=$id?>"
                                                    class="img-fluid hand" data-bs-toggle="tooltip"
                                                    title="Clic acá para cambiar imagen del slider">
                                            </label>
                                            <input id="main-image-slider<?=$id?>" class="main-image" idr="<?=$id?>" field="main_image" tbl="shops" folder="store" type="file" />
                                        </div>
                                        <?=renderInputField(['name'=>'name','icon'=>'thin fas fa-signature','place'=>'Nombre tienda','value'=>$row['name'],'idr'=>$id,'tbl'=>'shops','class'=>'textUpdate','field'=>'name'])?>
                                        <?=renderInputField(['name'=>'address','icon'=>'thin fas fa-map-pin','place'=>'Dirección','value'=>$row['address'],'idr'=>$id,'tbl'=>'shops','class'=>'textUpdate','field'=>'address'])?>
                                        <?=renderInputField(['name'=>'maps','icon'=>'fat fas fa-map-marked-alt','place'=>'Mapa','value'=>$row['maps'],'idr'=>$id,'tbl'=>'shops','class'=>'textUpdate','field'=>'maps'])?>
                                        <?=renderInputField(['name'=>'phone','icon'=>'thin fas fa-mobile-alt','place'=>'Celular','value'=>$row['phone'],'idr'=>$id,'tbl'=>'shops','class'=>'textUpdate','field'=>'phone'])?>
                                        <?=renderInputField(['name'=>'administrator','icon'=>'fat fas fa-user-check','place'=>'Administrador','value'=>$row['administrator'],'idr'=>$id,'tbl'=>'shops','class'=>'textUpdate','field'=>'administrator'])?>
                                        <?=renderInputField(['name'=>'schedule','icon'=>'fat fas fa-calendar-check','place'=>'Horario','value'=>htmlspecialchars($row['schedule']),'idr'=>$id,'tbl'=>'shops','class'=>'textUpdate','field'=>'schedule'])?>
                                        <?=renderTextareaField(['name'=>'comment','icon'=>'fat far fa-comment-alt','place'=>'Comentario','value'=>$row['comment'],'idr'=>$id,'tbl'=>'shops','class'=>'textUpdate','field'=>'comment'])?>
                                    </div>
                                </div>
                                <?php endforeach?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-2" id="blqPoliciesCondition">
                    <a class="btn vertical-center boxIcon" data-bs-toggle="collapse" href="#policiesConditions">
                        <span class="fw-bold">Políticas y condiciones</span>
                        <i class="fas fa-plus ms-auto text-sm"></i>
                    </a>
                    <div class="collapse pb-1" id="policiesConditions" data-bs-parent="#accordionSettings">

                        <div class="card p-2 m-2">
                            <div class="card p-3">
                                <div class="row g-3 vertical-center">

                                    <label for="policy1">Política de reembolso:</label>
                                    <div class="field mb-1">
                                        <textarea id="policy1" class="form-control" data-widt="100%" ></textarea>
                                        <i class="thin fas fa-file-alt" data-bs-toggle="tooltip" data-bs-placement="left" title="Política de reembolso"></i>
                                        <i class="save fas fa-save txtSavePolicy" data-bs-toggle="tooltip" data-bs-placement="left" title="Guardar texto" idr="1" tbl="policies_conditions" field="response"></i>
                                    </div>

                                    <label for="policy2">Política de envío:</label>
                                    <div class="field mb-1">
                                        <textarea id="policy2" class="form-control" data-widt="100%" ></textarea>
                                        <i class="thin fas fa-file-alt" data-bs-toggle="tooltip" data-bs-placement="left" title="Política de envío"></i>
                                        <i class="save fas fa-save txtSavePolicy" data-bs-toggle="tooltip" data-bs-placement="left" title="Guardar texto" idr="2" tbl="policies_conditions" field="response"></i>
                                    </div>

                                    <label for="policy3">Política de privacidad:</label>
                                    <div class="field mb-1">
                                        <textarea id="policy3" class="form-control" data-widt="100%" ></textarea>
                                        <i class="thin fas fa-file-alt" data-bs-toggle="tooltip" data-bs-placement="left" title="Política de privacidad"></i>
                                        <i class="save fas fa-save txtSavePolicy" data-bs-toggle="tooltip" data-bs-placement="left" title="Guardar texto" idr="3" tbl="policies_conditions" field="response"></i>
                                    </div>

                                    <label for="policy4">Términos del servicio:</label>
                                    <div class="field mb-1">
                                        <textarea id="policy4" class="form-control" data-widt="100%" ></textarea>
                                        <i class="thin fas fa-file-alt" data-bs-toggle="tooltip" data-bs-placement="left" title="Términos del servicio"></i>
                                        <i class="save fas fa-save txtSavePolicy" data-bs-toggle="tooltip" data-bs-placement="left" title="Guardar texto" idr="4" tbl="policies_conditions" field="response"></i>
                                    </div>

                                    <label for="policy4">Política de Cambios y Devoluciónes:</label>
                                    <div class="field mb-1">
                                        <textarea id="policy4" class="form-control" data-widt="100%" ></textarea>
                                        <i class="thin fas fa-file-alt" data-bs-toggle="tooltip" data-bs-placement="left" title="Política de Cambios y Devoluciónes"></i>
                                        <i class="save fas fa-save txtSavePolicy" data-bs-toggle="tooltip" data-bs-placement="left" title="Guardar texto" idr="5" tbl="policies_conditions" field="response"></i>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-2" id="blqQuestions">
                    <a class="btn vertical-center boxIcon" data-bs-toggle="collapse" href="#questions">
                        <span class="fw-bold">Preguntas y respuestas</span>
                        <i class="fas fa-plus ms-auto text-sm"></i>
                    </a>
                    <div class="collapse pb-1" id="questions" data-bs-parent="#accordionSettings">
                                                            
                        <div class="card m-2" id="blqPoliciesConditions">
                            <div class="table-responsive">
                                <table class="table table-sm text-sm align-middle w-100" id="tblPolicies">
                                    <thead class="text-center">
                                        <tr>
                                            <th></th>
                                            <th>Pregunta</th>
                                            <th>Respuesta</th>
                                            <th>Acciones</th>
                                            <th>Sort</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($policies as $row):
                                            if($row['type'] == 2):
                                            $id = (int)$row['id'];
                                            $question = $row['question'];
                                            $response = $row['response'];
                                            $sort = (int)$row['sort'];
                                            $status = (int)$row['status'];
                                        ?>
                                            <tr data-id="<?=$id?>">
                                                <td class="move text-center">::</td>
                                                <td><?= $row['question'] ?></td>
                                                <td><?= $row['response'] ?></td>
                                                <td>
                                                    <div class="btn-group btn-group-sm">
                                                        <button class="btn btn-outline-warning btnEditPoli" title="Editar" idr="<?=$id?>" que="<?= htmlspecialchars($question, ENT_QUOTES, 'UTF-8') ?>"  res="<?= htmlspecialchars($response, ENT_QUOTES, 'UTF-8') ?>"> <i class="fas fa-edit"></i> </button>
                                                        <button class="btn btn-outline-<?= $status ? 'success' : 'danger' ?> btnSta"
                                                            title="<?= $status ? 'Desactivar' : 'Activar' ?>"
                                                            idr="<?=$id?>" tbl="policies_conditions" sta="<?= $status ? 0 : 1 ?>">
                                                            <i class="fas fa-toggle-<?= $status ? 'on' : 'off' ?>"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                                <td class="text-center"><?= $sort ?></td>
                                            </tr>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="text-center">
                            <button class="btn btn-corporate btn-sm" type="button" id="btnShowModalEditor">Nueva</button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
</div>

    
<script>
    const role = '<?= $user['role'] ?>' ;
    const imagesClothing = <?= json_encode($validImagesClothing, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
    const previewConfigClothing = <?= json_encode($initialPreviewConfigClothing, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
    const dirImgClothing = "<?= $dirImgClothing ?>";

    const imagesAccessories = <?= json_encode($validImagesAccessories, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
    const previewConfigAccessories = <?= json_encode($initialPreviewConfigAccessories, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
    const dirImgAccessories = "<?= $dirImgAccessories ?>";

    let txtHome = <?= json_encode($ecommerce['text_home']) ?>,
        txtClothing = <?= json_encode($ecommerce['text_clothing']) ?>,
        txtAccessories = <?= json_encode($ecommerce['text_accessories']) ?>,
        textRefundPolicy = <?= json_encode($policies[0]['response']) ?>,
        textShippingPolicy = <?= json_encode($policies[1]['response']) ?>,
        textPrivacyPolicy = <?= json_encode($policies[2]['response']) ?>,
        textTermsService = <?= json_encode($policies[3]['response']) ?>
        ;
        directory = "assets/img/ecommerce/";
</script>


<div class="modal fade" id="modalEditor" tabindex="-1" aria-labelledby="modalEditorLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalEditorLabel">Editor de contenido</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <form id="formPolicies" method="post">
                    <?php (new ControllerAction())->policies(); ?>
                    <input id="idr" name="id" type="hidden" />
                    <?= renderTextareaField([
                        'name' => 'question',
                        'place' => 'Pregunta...',
                        'icon' => 'thin fas fa-question-circle',
                        'idr' => '0',
                        'tbl' => 'policies_conditions',
                        'field' => 'question',
                        'reqClass' => 'poli'
                    ]) ?>
                    <div class="field mb-1">
                        <i class="fas fa-asterisk me-1 text-danger"></i>
                        <textarea id="summernoteModal" class="form-control poli" data-widt="100%" name="response"></textarea>
                        <i class="thin fas fa-file-alt" data-bs-toggle="tooltip" data-bs-placement="left" title="Acá la respuesta"></i>
                    </div>
                    <div class="d-flex pt-2">
                        <button class="btn btn-corporate btn-sm ms-auto" type="button" id="btnSavePolicies">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEmail" tabindex="-1" aria-labelledby="modalEditorLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalEmailTitle"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="container">
                    <div class="body">
                        <div class="header" id="headerEmail"> </div>
                        <h2 id="titleEmail" class="text-center"></h2>
                        <p id="messageEmail"></p><br>
                    <div id="linkEmail" class="link"> </div>    
                    </div>
                    <div id="footerEmail" class="footer"> </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
    function buildPreviewConfig(array $imagePaths, int $id, string $directory, string $site, string $set): array {
        $directory = rtrim($directory, '/') . '/';
        return array_map(function ($imgPath) use ($id, $directory, $site, $set) {
            $filename = basename($imgPath);
            return [ 'caption' => $filename, 'key' => $filename, 'downloadUrl' => false, 'showRemove' => true, 'url' => '',
                    'extra' => [ 'remove' => $id, 'route' => $directory, 'site' => $site, 'set' => $set ] ];
        }, $imagePaths);
    }
?>