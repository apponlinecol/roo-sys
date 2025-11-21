<?php

$references = ControllerGeneral::ctrRecord('all','references');

$process = ControllerGeneral::ctrRecord('all','transfers',['status'=>'1', 'sending_terminal'=>$user['terminal'] ?? 0]) ?? [];
$accepts = ControllerGeneral::ctrRecord('all','transfers',['status'=>'1', 'receiving_terminal'=>$user['terminal'] ?? 0]) ?? [];

$terminal = ControllerGeneral::ctrRecord('single','terminals',['id'=>$user['terminal']]);

$terminals = ControllerGeneral::ctrRecord('all','terminals', ['status'=>1, 'id'=>['op'=>'!=', 'val'=>$user['terminal'] ]]);
$terminalsSafe = array_map(function($row) { return [ 'id' => $row['id'], 'terminal_name' => ucfirst($row['terminal_name']), ]; }, $terminals);

$referencesMap = []; foreach ($references as $ref) { $referencesMap[$ref['id']] = $ref['price1']; }

$available = ControllerGeneral::ctrRecord('all','storages', ['status'=>1, 'terminal_id'=>$user['terminal']]);
$exclude = ['supplier','price2','price3','cost'];
$availableSafe = array_map(function($row) use ($exclude) { foreach ($exclude as $key) { unset($row[$key]); } return $row; }, $available);

$size = ControllerGeneral::ctrRecord('all','tags',['type'=>'size']);
$sizeMap = []; foreach ($size as $s) { $sizeMap[$s['code']] = $s['name']; }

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

    <div class="alert bg-color text-white p-1 mb-1 shadow-sm "><b class="text-capitalize">Control bodegas</b></div>

    <div class="row g-2">

        <div class="col-md-4">

            <div class="card bl-grey mb-2" id="transfers">
                <a class="btn vertical-center boxIcon" data-bs-toggle="collapse" href="#bodyTransfer">
                    <span class="fw-bold">Transferir</span> <i class="fas fa-plus ms-auto text-sm"></i>
                </a>
                <div class="collapse show p-2" id="bodyTransfer" data-bs-parent="#accordionSettings">
                    <?= renderSelectField(['name'=>'terminal', 'data'=>$terminalsSafe, 'icon'=>'fat fas fa-store', 'valueField'=>'id', 'textField'=>'terminal_name', 'tooltip'=>'Punto de venta']) ?>
                    <input id="valTransfer" value="0" type="hidden" />
                    <div class="table-responsive hide pt-3" id="blqTblTransfer" >
                        <table class="table table-sm text-sm w-100" id="tblTransfer">
                            <thead> <th>Ref</th> <th>Producto</th> <th>Talla</th> <th>Cant</th> <th></th> </thead>
                        </table>
                        <div class="p-2">
                        <?= renderTextareaField(['name'=>'observation', 'place'=>'Observaciones', 'icon'=>'fat far fa-comment-dots' , 'rows'=>'2'])?>
                        </div>
                        <div class="d-flex p-2">
                            <button class="btn btn-corporate btn-sm ms-auto" id="btnTransfer" >Enviar</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card bl-yellow mb-2" id="process">
                <a class="btn vertical-center boxIcon" data-bs-toggle="collapse" href="#bodyProcess">
                    <span class="fw-bold">En proceso</span> <i class="fas fa-minus ms-auto text-sm"></i>
                </a>
                <div class="collapse show p-1" id="bodyProcess" data-bs-parent="#accordionSettings">
                    <?php foreach($process as $row): ?>
                        <div class="card bl-grey mb-2" id="transfers">
                            <a class="btn vertical-center boxIcon" data-bs-toggle="collapse" href="#bodyProcess<?=$row['id']?>">
                                <span class="fw-bold"><?=$row['receiving_terminal_name'].' <small>('.$row['created'].')</small>'?></span> <i class="fas fa-plus ms-auto text-sm"></i>
                            </a>
                            <div class="collapse p-2" id="bodyProcess<?=$row['id']?>" data-bs-parent="#accordionSettings">
                                <?php $products= json_decode($row['products'], true) ?>
                                <div class="table-responsive">
                                    <table class="table text-sm table-sm">
                                        <thead>
                                            <th>ref</th> <th>Producto</th> <th>Talla</th> <th>Cant</th>
                                        </thead>
                                        <tbody>
                                            <?php foreach($products as $item):?>
                                                <tr> <td><?=$item['ref']?></td> <td><?=$item['pro']?></td> <td><?=$item['siz']?></td> <td><?=$item['qty']?></td> </tr> 
                                            <?php endforeach ?>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="d-flex">
                                    <button class="btn btn-corporate btn-sm ms-auto btnSta" idr="<?=$row['id']?>" sta="0" tbl="transfers" >Anular</button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach ?>
                </div>
            </div>

            <div class="card bl-danger mb-2" id="accept">
                <a class="btn vertical-center boxIcon" data-bs-toggle="collapse" href="#bodyAccept">
                    <span class="fw-bold">Por aceptar</span> <i class="fas fa-minus ms-auto text-sm"></i>
                </a>
                <div class="collapse show p-2" id="bodyAccept" data-bs-parent="#accordionSettings">
                    <?php foreach($accepts as $row): ?>
                        <div class="card bl-grey mb-2" id="transfers">
                            <a class="btn vertical-center boxIcon" data-bs-toggle="collapse" href="#bodyProcess<?=$row['id']?>">
                                <span class="fw-bold"><?=$row['sending_terminal_name'].' <small>('.$row['created'].')</small>'?></span> <i class="fas fa-plus ms-auto text-sm"></i>
                            </a>
                            <div class="collapse p-2" id="bodyProcess<?=$row['id']?>" data-bs-parent="#accordionSettings">
                                <?php $products= json_decode($row['products'], true) ?>
                                <div class="table-responsive">
                                    <table class="table text-sm table-sm">
                                        <thead>
                                            <th>ref</th> <th>Producto</th> <th>Talla</th> <th>Cant</th>
                                        </thead>
                                        <tbody>
                                            <?php foreach($products as $item):?>
                                                <tr> <td><?=$item['ref']?></td> <td><?=$item['pro']?></td> <td><?=$item['siz']?></td> <td><?=$item['qty']?></td> </tr> 
                                            <?php endforeach ?>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="d-flex">
                                    <button class="btn btn-corporate btn-sm ms-auto btnAccept" data-idr="<?=$row['id']?>" >Aceptar</button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach ?>
                </div>
            </div>

        </div>

        <div class="col-md-8">
            <div class="card bl-green p-1" id="blqAvailable" >
                <h6 class="text-center color mb-2">Disponible</h6>
                <div class="table-responsive">
                    <table class="table table-sm text-sm w-100" id="tblAvailable">
                        <thead> <th></th> <th>Ref</th> <th>Producto</th> <th>Talla</th> <th>Stock</th> </thead>
                        <tbody>
                            <?php foreach($availableSafe as $ref):
                                $btn = '<div class="btn-group btn-group-sm"> <button class="btn btn-outline-success btn-sm btnSelect" data-idr="'.$ref['id'].'" data-ref="'.$ref['ref'].'" data-pro="'.$ref['product'].'" data-siz="'.$ref['size'].'" data-sto="'.$ref['quantity'].'" > <i class="far fa-check-square"></i> </button> </div>';
                                $sizeName = $sizeMap[$ref['size']] ?? $ref['size']; ?>
                                <tr> <td><?=$btn?></td> <td><?=$ref['ref']?></td> <td><?=$ref['product']?></td> <td><?=$sizeName?></td> <td><?=$ref['quantity']?></td> </tr>
                            <?php endforeach?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <form id="formTransfers" method="post">
        <?php (new ControllerAction) -> transfers(); ?>
        <input name="sending_terminal" type="hidden" value="<?=$terminal['id'] ?? '0'?>" /> <input name="sending_terminal_name" type="hidden" value="<?=$terminal['terminal_name'] ?? 'Bodega'?>" />
        <input name="products" type="hidden" /> <input name="observation" type="hidden" /> <input name="id" value="0" type="hidden">
        <input name="receiving_terminal" type="hidden" /> <input name="receiving_terminal_name" type="hidden" />
    </form>

</div>




<script> const available=<?= json_encode($availableSafe, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>; </script>