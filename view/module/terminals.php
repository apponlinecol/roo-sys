    <?php
    $terminals = ControllerGeneral::ctrRecord('all','terminals');
    $tags = ControllerGeneral::ctrRecord('all','tags');
    $tagMap = [];
    foreach ($tags as $tag) { if ($tag['type'] === 'terminal') { $tagMap[$tag['code']] = $tag['name']; } }
    ?>

    <style>
        
    </style>

    <div class="page">
        <div class="alert bg-color text-white p-1 mb-1 shadow-sm "><b class="text-capitalize"><?=$subV['name']?></b></div>
        <div class="card ">
            <div class="card-body pb-0">
                <div class="pb-3"><button class="btn btn-outline-success btn-sm float-end" id="btnModalNewTerminal" > <i class="fas fa-folder-plus"></i> Nueva Terminal</button></div><br>
                <div class="row g-2 pb-4">
                    <?php foreach($terminals as $row):
                    $staBtn = $row["status"] == 0
                            ? '<button class="btn btn-sm btn-outline-danger btnSta" data-toggle="tooltip" title="Activar" idr="'.$row['id'].'" tbl="terminals" sta="1"> <i class="fas fa-toggle-off"></i> </button>'
                            : '<button class="btn btn-sm btn-outline-success btnSta" data-toggle="tooltip" title="Desactivar" idr="'.$row['id'].'" tbl="terminals" sta="0"> <i class="fas fa-toggle-on"></i> </button>' ;
                    $typeName = isset($tagMap[$row['type']]) ? $tagMap[$row['type']] : $row['type'];
                    ?>
                        <div class="col-md-3">
                            <div class="card">
                                <div class="d-flex justify-content-between p-3"> <div><span><?=$row['terminal_name']?></span></div> <div><?=$staBtn?></div> </div>
                                <div class="card-body p-0">
                                    <ul class="ml-4 mb-0 fa-ul text-muted">
                                        <li class="small"><span class="fa-li"><i class="fas fa-laptop"></i></span> terminal: <b><?=$row['board']?></b></li>
                                        <li class="small"><span class="fa-li"><i class="fas fa-house-user"></i></span> responsable: <b><?=$row['responsible_name']?></b></li>
                                        <li class="small"><span class="fa-li"><i class="fas fa-location-arrow"></i></span> tipo: <b><?=$typeName?></b></li>
                                        <li class="small"><span class="fa-li"><i class="fab fa-autoprefixer"></i></span> prefijo: <b><?=$row['sale_code']?></b></li>
                                        <li class="small"><span class="fa-li"><i class="fas fa-signature"></i></span> Resolución: <b><?=$row['resolution']?></b></li>
                                        <li class="small"><span class="fa-li"><i class="fas fa-calendar-times"></i></span> Vencimiento: <b><?=$row['d_end']?></b></li>
                                        <li class="small"><span class="fa-li"><i class="fas fa-hashtag"></i></span> # inicia: <b><?=$row['n_initial']?></b></li>
                                        <li class="small"><span class="fa-li"><i class="fab fa-slack-hash"></i></span> # finaliza: <b><?=$row['n_end']?></b></li>
                                    </ul>
                                    <div class="d-flex justify-content-between p-3"> 
                                        <div><button class="btn btn-outline-secondary btn-sm btnToken" data-idr="<?=$row['id']?>" >token de acceso</button></div>
                                        <div><button class="btn btn-outline-warning btn-sm btnEdit" data-idr="<?=$row['id']?>" data-ter="<?=$row['terminal_name']?>" data-boa="<?=$row['board']?>" data-res="<?=$row['responsible_name']?>" data-typ="<?=$row['type']?>" data-cod="<?=$row['sale_code']?>" data-ret="<?=$row['resolution']?>" data-den="<?=$row['d_end']?>" data-nin="<?=$row['n_initial']?>" data-nen="<?=$row['n_end']?>" >Actualizar</button></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach ?>
                </div>
            </div>
        </div>
    </div>




    <div class="modal fade" id="modalTerminal" >
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="d-flex justify-content-between p-3">
                    <h4 class="modal-title" id="terminalTitle"></h4> <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formTerminal" method="post">
                    <input name="id" value="0" type="hidden" >
                    <div class="modal-body">
                        <input type="hidden" name="id" value="0" />

                        <?= renderInputField( ['name'=>'terminal_name', 'icon'=>'fat fas fa-signature', 'reqClass'=>'required', 'place'=>'Nombre terminal y/o ubicación' ])?>
                        <?= renderInputField( ['name'=>'board', 'icon'=>'fat far fa-credit-card', 'reqClass'=>'required', 'place'=>'Placa terminal' ])?>
                        <?= renderInputField( ['name'=>'responsible_name', 'icon'=>'fat fas fa-user-tie', 'reqClass'=>'required', 'place'=>'Nombre del responsable' ])?>
                        <?= renderSelectField( ['name'=>'type', 'data'=>$tags, 'filterField'=>'type', 'filterValue'=>'terminal', 'valueField'=>'code', 'textField'=>'name', 'icon'=>'thin fas fa-list', 'reqClass'=>'required', 'tooltip'=>'Tipo de terminal' ])?>
                        <?= renderInputField( ['name'=>'sale_code', 'icon'=>'thin fas fa-qrcode', 'reqClass'=>'required', 'place'=>'Prefijo' ])?>
                        <?= renderInputField( ['name'=>'resolution', 'icon'=>'thin fas fa-signature', 'reqClass'=>'required', 'place'=>'Resolución' ])?>
                        <?= renderInputField( ['name'=>'d_end', 'icon'=>'thin fas fa-calendar-times', 'reqClass'=>'required', 'place'=>'Vencimiento' ])?>
                        <?= renderInputField( ['name'=>'n_initial', 'icon'=>'thin fas fa-hashtag', 'reqClass'=>'required', 'place'=>'Numeración inicial' ])?>
                        <?= renderInputField( ['name'=>'n_end', 'icon'=>'thin fab fa-slack-hash', 'reqClass'=>'required', 'place'=>'Numeración final' ])?>
                        
                        <button class="btn btn-corporate btn-sm float-end mt-4 mb-3" id="btnSaveTerminal" type="button">Guardar</button>
                    </div>
                    <?php (new ControllerAction())->terminals(); ?>
                </form>
            </div>
        </div>
    </div>