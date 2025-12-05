
<?php $policies = ControllerGeneral::ctrRecord('all', 'policies_conditions') ?>
<div class="page">
    <div class="alert bg-color text-white p-1 mb-1 shadow-sm">
        <b class="text-capitalize"><?= $subV['name'] ?></b>
    </div>

    <div class="card p-2">
        <div class="row g-3" id="accordionSettings">

            <?php if ($user['role'] == 1): ?>
                <div class="col-md-12">
                    <div class="card" id="generalWO">
                        <a class="btn vertical-center boxIcon" data-bs-toggle="collapse" href="#bodyWO">
                            <span class="fw-bold">Development</span>
                            <i class="fas fa-plus ms-auto text-sm"></i>
                        </a>
                        <div class="collapse pb-1" id="bodyWO" data-bs-parent="#accordionSettings">
                            <div class="card p-2 m-2">
                                <div class="row">
                                    <div class="col-md-4">
                                        <button class="btn btn-corporate btn-sm" id="btnStandatPass">Standard user passwords</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="col-md-4">
                <div class="card" id="generalCorporate">
                    <a class="btn vertical-center boxIcon" data-bs-toggle="collapse" href="#bodyCorporate">
                        <span class="fw-bold">Imagen corporativa</span>
                        <i class="fas fa-plus ms-auto text-sm"></i>
                    </a>
                    <div class="collapse pb-1" id="bodyCorporate" data-bs-parent="#accordionSettings">
                        <div class="card p-2 m-2">
                            <div class="card p-3">
                                <div class="row g-3 vertical-center">

                                    <div class="col-md-4 text-end"><b>Sistema:</b></div>
                                    <div class="col-md-8">
                                        <input class="form-control textUpdate" field="system_name" value="<?= $template['system_name'] ?>">
                                    </div>

                                    <div class="col-md-4 text-end"><b>Logo:</b></div>
                                    <div class="col-md-8 text-center">
                                        <div class="image-upload">
                                            <label for="main-image-logo">
                                                <img src="<?= $url . str_replace('../', '', $template['logo']) ?>" alt="logo"
                                                     class="rounded w-50 hand" data-bs-toggle="tooltip"
                                                     title="Clic acá para cambiar el logo">
                                            </label>
                                            <input id="main-image-logo" class="main-image" idr="1" field="logo" tbl="template" type="file" />
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-end"><b>Color corporativo:</b></div>
                                    <div class="col-md-8">
                                        <input class="form-control textUpdate" type="color" field="color" value="<?= $template['color'] ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card" id="generalPrintPos">
                    <a class="btn vertical-center boxIcon" data-bs-toggle="collapse" href="#printPOS">
                        <span class="fw-bold">Impresiones</span>
                        <i class="fas fa-plus ms-auto text-sm"></i>
                    </a>
                    <div class="collapse pb-1" id="printPOS" data-bs-parent="#accordionSettings">

                        <div class="row g-2">
                            <div class="col-md-6 text-center p-2">
                                <div class="card p-2">
                                    <span>Encabezado</span>
                                    <textarea class="form-control textUpdate" field="print_header" rows="5" name="" id=""><?=$template['print_header']?></textarea>
                                </div>
                            </div>
                            <div class="col-md-6 text-center p-2">
                                <div class="card p-2">
                                    <span>Pie de página</span>
                                    <textarea class="form-control textUpdate" field="print_footer" rows="5" name="" id=""><?=$template['print_footer']?></textarea>
                                </div>
                            </div>
                            <div class="col-md-6 text-center p-2">
                                <div class="card p-2">
                                    <span>Encabezado FE</span>
                                    <textarea class="form-control textUpdate" field="print_header_fe" rows="5" name="" id=""><?=$template['print_header_fe']?></textarea>
                                </div>
                            </div>
                            <div class="col-md-6 text-center p-2">
                                <div class="card p-2">
                                    <span>Pie de página FE</span>
                                    <textarea class="form-control textUpdate" field="print_footer_fe" rows="5" name="" id=""><?=$template['print_footer_fe']?></textarea>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>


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

<script> const role = '<?= $user['role'] ?>'; directory = "assets/img/template/"; </script>
