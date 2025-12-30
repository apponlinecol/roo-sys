<?php
$period = (new DateTime('now'))->modify('-8 days')->format('Y-m-d');
$filter = $user['role'] == 3 ? [ 'created'=>['op'=>'>=','val'=>$period] ] : [ 'user_id'=>$user['id'], 'created'=>['op'=>'>','val'=>$period] ] ;
$expenses = ControllerGeneral::ctrRecord( 'all','expenses', $filter );
$tags = ControllerGeneral::ctrRecord( 'all', 'tags', ['status'=>1]);
?>

<style>
    .btn-link{ color: gray !important; }
    .btn-link:hover{ color: black !important; }
</style>

<div class="page">

    <div class="offcanvas offcanvas-end shadow-corporate" id="itemList">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" >Lista de items</h5> <button type="button" class="btn-close text-sm" id="closeOffCan"></button>
        </div>
        <div class="offcanvas-body mb-3">
            <table class="table table-sm text-sm w-100" id="tblItemList">
                <thead>
                    <th>Item</th> <th>Tipo</th>
                </thead>
                <tbody>
                    <?php foreach ($tags as $tag): if ($tag['type'] != 'expenses') continue; ?>
                        <tr>
                            <td><?= $tag['name'] ?></td>
                            <td><?= $tag['other'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="card p-1">
                <div class="text-center mb-2"> Item nuevo</div>
                <form id="formItem" method="post">
                    <input name="newTag" value="expenses" type="hidden" />
                    <?php (new ControllerAction())->newTag(); ?>
                    <input name="other" id="other" type="hidden" />
                    <?= renderSelectField(['name'=>'other_id', 'data'=>$tags,'icon'=>'fat fas fa-list-ul', 'filterField'=>'type', 'filterValue'=>'typex', 'valueField'=>'id', 'textField'=>'name', 'reqClass'=>'rIte' ])?>
                    <?= renderInputField(['name'=>'name','place'=>'Item', 'icon'=>'fat fas fa-money-bill-alt', 'reqClass'=>'rIte']) ?>
                    <div class="text-end p-2"> <button class="btn btn-corporate btn-sm" id="btnSaveItem" type="button">Nuevo item</button> </div>
                </form>
            </div>
            
        </div>
    </div>

    <div class="alert bg-color text-white p-1 mb-1 shadow-sm "><b class="text-capitalize">Ventas POS</b></div>

    <div class="card ">

        <div class="card-body pb-3">

            <div class="" id="boxExpenses" >

                <div class="row">
                    
                    <div class="col-md-4 p-1">
                        <div class="card bl-yellow p-2" id="blqExpenses">
                            <div class="text-center mb-2" id="titleExpenses">Ingresar gastos/costos</div>
                            <div class="d-flex mb-2" id="blqBtnExpenses" >
                                <button class="btn btn-link btn-sm ms-auto" id="btnNewClient" type="button" data-bs-toggle="tooltip" title="Lista de items">Estandar items</button>
                            </div>
                            <form id="formExpenses" method="post">
                                <input id="id" name="id" value="0" type="hidden" /> <input name="expense" value="1" type="hidden" />
                                <?php (new ControllerAction())->expenses(); ?>
                                <input name="expenses_name" id="expenses_name" type="hidden" />
                                <?= renderSelectField(['name'=>'expenses_id', 'data'=>$tags,'icon'=>'fat fas fa-list-ul', 'filterField'=>'type', 'filterValue'=>'expenses', 'valueField'=>'id', 'textField'=>'name', 'reqClass'=>'rExp' ])?>
                                <?= renderInputField(['name'=>'value','place'=>'Valor', 'icon'=>'fat fas fa-money-bill-alt', 'class'=>'formatWhole', 'reqClass'=>'rExp']) ?>
                                <?= renderTextareaField(['name'=>'description', 'place'=>'Descripción', 'icon'=>'thin far fa-comment-alt', 'rows'=>'2', 'reqClass'=>'rExp' ])?>
                                <div class="text-end pt-2"> <button class="btn btn-corporate btn-sm" id="btnSaveExpenses" type="button">Guardar gasto</button> </div>
                                <input name="user_id" value="<?= $user['id'] ?>" type="hidden" /> <input name="user_name" value="<?= $user['name'] ?>" type="hidden" />
                            </form>
                        </div>        
                    </div>

                    <div class="col-md-8 p-1">
                        <div class="card bl-green p-2" id="blqExpensesList">
                            <div class="text-center mb-2">Gastos/costos cargados</div>
                            <table class="table table-hover table-sm text-sm" id="tblExpenses">
                                <thead>
                                    <th>Fecha</th> <th>Item</th> <th>Descripción</th> <th>Valor</th> <th>Responsable</th> <th>Acciones</th>
                                </thead>
                                <tbody>
                                    <?php foreach ($expenses as $exp): ?>
                                        <tr>
                                            <td><?= (new DateTime($exp['created']))->format('Y-m-d') ?></td>
                                            <td><?= $exp['expenses_name'] ?></td>
                                            <td><?= $exp['description'] ?></td>
                                            <td><?= number_format($exp['value'],0) ?></td>
                                            <td><?= $exp['user_name'] ?></td>
                                            <td style="width:100px;">
                                                <button class="btn btn-link btn-sm p-0 btnEdit" data-id="<?= $exp['id'] ?>" data-expenses_name="<?= $exp['expenses_name'] ?>" data-expenses_id="<?= $exp['expenses_id'] ?>" data-description="<?= $exp['description'] ?>" data-value="<?= $exp['value'] ?>" data-bs-toggle="tooltip" title="Editar gasto"><i class="fas fa-edit text-warning"></i></button>
                                                <button class="btn btn-link btn-sm p-0 btnDelete" data-id="<?= $exp['id'] ?>" data-bs-toggle="tooltip" title="Eliminar gasto"><i class="fas fa-trash-alt text-danger"></i></button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>