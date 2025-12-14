<?php
$today = current_date('date');
$base = $url . 'commercial/daily-closing/';
$isAdmin = in_array($user['role'], [1, 2]);

$u = $routes[2] ?? $user['id'];
$d = $routes[3] ?? $today;

if (!is_numeric($u)) { $redir = $isAdmin ? 0 : $user['id']; echo "<script>location.href='{$base}{$redir}/{$today}';</script>"; exit; }
if (!$isAdmin && $user['id'] != $u) { echo "<script>location.href='{$base}{$user['id']}/{$today}';</script>"; exit; }
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $d)) { echo "<script>location.href='{$base}{$user['id']}/{$today}';</script>"; exit; }

$sel = $u;
$date = $d;

$terminals = ControllerGeneral::ctrRecord('all', 'terminals', ['status' => 1]);
$terminalMap = array_column($terminals, 'sale_code', 'id');
$users = ControllerGeneral::ctrRecord('all', 'users', ['status' => 1]);

$isSupervisor = $isAdmin && $sel == 0;

$opt = [ 'customWhere' => 'WHERE DATE(created) = :fecha' . ($isSupervisor ? '' : ' AND cashier_id = :c'), 'params'=> $isSupervisor ? [':fecha' => $date] : [':fecha' => $date, ':c' => $sel] ];

$sales = ControllerGeneral::ctrRecord('all', 'sales', [], $opt);
$changes = ControllerGeneral::ctrRecord('all', 'changes_returns', [], $opt);
$payments = ControllerGeneral::ctrRecord('all', 'payments', [], $opt);

$sumPayment = [];
?>

<style>
    
</style>


<div class="page">
    <div class="alert bg-color text-white p-1 mb-1 shadow-sm "><b class="text-capitalize"><?=$subV['name']?></b></div>
    <div class="card p-3">
        <div class="row g-2">

            <div class="col-md-12">
                <div class="card">
                    <div class="row">
                        <div class="col-md"></div>
                        <div class="col-md"></div>
                        <div class="col-md">
                            <div class="d-flex">
                                <?php if ($user['role'] == 1 || $user['role'] == 2): ?>
                                    <div class="field m-2 w-100">
                                        <select class="form-control" id="selUsers">
                                            <option value="0">Todos</option>
                                            <?php foreach ($users as $row): ?>
                                                <?php if ($row['role'] == 3): ?>
                                                    <option value="<?= $row['id'] ?>" <?= $row['id'] == $sel ? 'selected="selected"' : '' ?>>
                                                        <?= htmlspecialchars($row['name']) ?>
                                                    </option>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        </select>
                                        <i class="fat fas fa-user" data-bs-toggle="tooltip" data-bs-placement="left" title="Usuario"></i>
                                    </div>
                                <?php endif; ?>

                                <div class="field ms-auto m-2 w-100">
                                    <input class="form-control" id="filterDate" type="text" value="<?= $routes[3] ?>" />
                                    <i class="fat fas fa-calendar-alt" data-bs-toggle="tooltip" data-bs-placement="left" title="Fecha entrega"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                
                <div class="card bl-green mb-1" id="blqSale">
                    <div class="card-header bg-white hand boxIcon" data-bs-toggle="collapse" href="#bqlSaleDetailed">
                        <div class="fw-bold">Ventas</div><i class="fas fa-angle-up"></i>
                    </div>
                    <div id="bqlSaleDetailed" class="collapse show">
                        <div class="card-body p-1">
                            <div class="table-responsive">
                                <table class="table table-sm text-sm" id="tblSales">
                                    <thead class="text-center">
                                        <th>Venta</th> <th>Cliente</th> <th>Subtotal</th> <th>Dto</th> <th>Total</th> <th>Pagos</th> <th>Acciones</th> <th><small>Creación</small></th>
                                    </thead>
                                    <tbody>
                                    <?php 
                                        $totSal = 0; $tbl = 'sales';
                                        foreach ($sales as $row): if($row['pay_type']==1):

                                            $ids = isset($terminalMap[$row['terminal_id']]) ? $terminalMap[$row['terminal_id']] . $row['sale'] : $row['sale'];
                                            
                                            $btnPrint = '<button class="btn btn-outline-primary btn-xs btnPrint" idr="'.$row['id'].'" tbl="'.$tbl.'" data-bs-toggle="tooltip" title="Documento"><i class="fas fa-print"></i></button>';
                                            $btnDetailed = '<button class="btn btn-outline-secondary btn-xs btnDetailed" idr="'.$row['id'].'" tbl="'.$tbl.'" ids="'.$ids.'" typ="sal" data-bs-toggle="tooltip" title="Detalle"><i class="far fa-folder-open"></i></button>';
                                            $btnRemove = '<button class="btn btn-outline-danger btn-xs btnRemove" idr="'.$row['id'].'" tbl="'.$tbl.'" data-bs-toggle="tooltip" title="Anular"><i class="far fa-trash-alt"></i></button>';
                                            $msgDelete = '<span class="badge bg-secondary ms-2">Eliminada</span>';

                                            $btns = $row['status'] == 0 
                                                ? $msgDelete . $btnDetailed 
                                                : ( ($user['role'] == 2 || $user['role'] == 3) 
                                                    ? $btnPrint . $btnDetailed . $btnRemove
                                                    : $btnPrint . $btnDetailed  );
                                            $totSal += $row['total'] ;
                                    ?>
                                        <tr>
                                            <td> <?= $ids ?> </td>
                                            <td><?= htmlspecialchars($row['client_name']) ?></td>
                                            <td><?= number_format($row['sub_total']) ?></td>
                                            <td><?= number_format($row['discount']) ?></td>
                                            <td><?= number_format($row['total']) ?></td>
                                            <td>
                                                <div class="row pb-3">
                                                    <div class="col-8 text-end text-sm">
                                                        <?php $payment = json_decode( $row['payment'], true ); foreach($payment as $pay) :
                                                            $form  = $pay['form'];
                                                            $value = (int) str_replace(['.', ','], '', $pay['value']);

                                                            if (!isset($sumPayment[$form])) { $sumPayment[$form] = 0; }

                                                            $sumPayment[$form] += $value;
                                                            ?>
                                                        <li><?=$pay['form']?>:</li>
                                                        <?php endforeach ?>
                                                    </div>
                                                    <div class="col-4 text-end text-sm">
                                                        <?php foreach($payment as $pay) :?>
                                                        <li><?=$pay['value']?></li>
                                                        <?php endforeach ?>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><div class="btn-group btn-group-sm"><?=$btns?></div></td>
                                            <td><small><?= date("H:i:s", strtotime($row['created'])) ?></small></td>
                                        </tr>
                                        <?php endif; ?>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card bl-yellow mb-1" id="blqSeparate">
                    <div class="card-header bg-white hand boxIcon" data-bs-toggle="collapse" href="#bqlSeparateDetailed">
                        <div class="fw-bold">Apartados</div><i class="fas fa-angle-up"></i>
                    </div>
                    <div id="bqlSeparateDetailed" class="collapse">
                        <div class="card-body p-1">
                            <div class="table-responsive">
                                <table class="table table-sm text-sm" id="tblSeparate">
                                    <thead class="text-center">
                                        <th>Venta</th> <th>Cliente</th> <th>Subtotal</th> <th>Dto</th> <th>Total</th> <th>Abonos</th> <th>Pagos</th> <th>Acciones</th> <th><small>Creación</small></th>
                                    </thead>
                                    <tbody>
                                    <?php 
                                        $totSal = 0; $tbl = 'sales';
                                        foreach ($sales as $row): if($row['pay_type']==2):

                                            $ids = isset($terminalMap[$row['terminal_id']]) ? $terminalMap[$row['terminal_id']] . $row['sale'] : $row['sale'];
                                            
                                            $btnPrint = '<button class="btn btn-outline-primary btn-xs btnPrint" idr="'.$row['id'].'" tbl="'.$tbl.'" data-bs-toggle="tooltip" title="Documento"><i class="fas fa-print"></i></button>';
                                            $btnDetailed = '<button class="btn btn-outline-secondary btn-xs btnDetailed" idr="'.$row['id'].'" tbl="'.$tbl.'" ids="'.$ids.'" typ="sal" data-bs-toggle="tooltip" title="Detalle"><i class="far fa-folder-open"></i></button>';
                                            $btnRemove = '<button class="btn btn-outline-danger btn-xs btnRemove" idr="'.$row['id'].'" tbl="'.$tbl.'" data-bs-toggle="tooltip" title="Anular"><i class="far fa-trash-alt"></i></button>';
                                            $msgDelete = '<span class="badge bg-secondary ms-2">Eliminada</span>';

                                            $btns = $row['status'] == 0 
                                                ? $msgDelete . $btnDetailed 
                                                : ( ($user['role'] == 2 || $user['role'] == 3) 
                                                    ? $btnPrint . $btnDetailed . $btnRemove
                                                    : $btnPrint . $btnDetailed  );
                                            $totSal += $row['total'] ;
                                    ?>
                                        <tr>
                                            <td> <?= $ids ?> </td>
                                            <td><?= htmlspecialchars($row['client_name']) ?></td>
                                            <td><?= number_format($row['sub_total']) ?></td>
                                            <td><?= number_format($row['discount']) ?></td>
                                            <td><?= number_format($row['total']) ?></td>
                                            <td><?= number_format($row['pay']) ?></td>
                                            <td>
                                                <div class="row pb-3">
                                                    <div class="col-8 text-end text-sm">
                                                        <?php $payment = json_decode( $row['payment'], true ); foreach($payment as $pay) :
                                                            $form  = $pay['form'];
                                                            $value = (int) str_replace(['.', ','], '', $pay['value']);

                                                            if (!isset($sumPayment[$form])) { $sumPayment[$form] = 0; }

                                                            $sumPayment[$form] += $value;
                                                            ?>
                                                        <li><?=$pay['form']?>:</li>
                                                        <?php endforeach ?>
                                                    </div>
                                                    <div class="col-4 text-end text-sm">
                                                        <?php foreach($payment as $pay) :?>
                                                        <li><?=$pay['value']?></li>
                                                        <?php endforeach ?>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><div class="btn-group btn-group-sm"><?=$btns?></div></td>
                                            <td><small><?= date("H:i:s", strtotime($row['created'])) ?></small></td>
                                        </tr>
                                        <?php endif; ?>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card bl-danger mb-1" id="blqPayments">
                    <div class="card-header bg-white hand boxIcon" data-bs-toggle="collapse" href="#bqlPaymentsDetailed">
                        <div class="fw-bold">Pagos apartados</div><i class="fas fa-angle-down"></i>
                    </div>
                    <div id="bqlPaymentsDetailed" class="collapse ">
                        <div class="card-body p-1">
                            <div class="table-responsive">
                                <table class="table table-sm text-sm" id="tblPayments">
                                    <thead class="text-center">
                                        <th>RC</th> <th>Cliente</th> <th>Venta</th> <th>Total</th> <th>Saldo</th> <th>Pago</th> <th>Relación pagos</th> <th>Acciones</th> <th><small>Creación</small></th>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $cashC = $cardC = $otherC = 0; $tbl = 'payments';
                                        foreach ($payments as $row):

                                            $sal = ControllerGeneral::ctrRecord( 'single', 'sales', ['id'=>$row['sales_id']] );

                                            $btnPrint = '<button class="btn btn-outline-primary btn-xs btnPrint" idr="'.$row['id'].'" tbl="'.$tbl.'" data-bs-toggle="tooltip" title="Documento"><i class="fas fa-print"></i></button>';
                                            $btnDetailed = '<button class="btn btn-outline-secondary btn-xs btnDetailed" idr="'.$row['id'].'" tbl="'.$tbl.'" ids="'.$row['id'].'" typ="cha" data-bs-toggle="tooltip" title="Detalle"><i class="far fa-folder-open"></i></button>';
                                            $btnRemove = '<button class="btn btn-outline-danger btn-xs btnRemove" idr="'.$row['id'].'" tbl="'.$tbl.'" data-bs-toggle="tooltip" title="Anular"><i class="far fa-trash-alt"></i></button>';
                                            $msgDelete = '<span class="badge bg-secondary ms-2">Eliminada</span>';

                                            $btns = $row['status'] == 0 
                                                ? $msgDelete . $btnDetailed 
                                                : ( ($user['role'] == 2 || $user['role'] == 3) 
                                                    ? $btnPrint . $btnDetailed . $btnRemove
                                                    : $btnPrint . $btnDetailed  );
                                        ?>
                                        <tr>
                                            <td>RC-<?= htmlspecialchars($row['payment']) ?></td>
                                            <td><?= $row['client_name'] ?></td>
                                            <td><?= $sal['sale'] ?></td>
                                            <td><?= number_format($sal['total']) ?></td>
                                            <td><?= number_format($sal['balance']) ?></td>
                                            <td><?= number_format($row['value']) ?></td>
                                            <td>
                                                <div class="row pb-3">
                                                    <div class="col-8 text-end text-sm">
                                                        <?php $payment = json_decode( $row['payments'], true ); foreach($payment as $pay) :
                                                            $form  = $pay['form'];
                                                            $value = (int) str_replace(['.', ','], '', $pay['value']);
                                                            if (!isset($sumPayment[$form])) { $sumPayment[$form] = 0; }
                                                            $sumPayment[$form] += $value;
                                                            ?>
                                                        <li><?=$pay['form']?>:</li>
                                                        <?php endforeach ?>
                                                    </div>
                                                    <div class="col-4 text-end text-sm">
                                                        <?php foreach($payment as $pay) :?>
                                                        <li><?=$pay['value']?></li>
                                                        <?php endforeach ?>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><div class="btn-group btn-group-sm"><?= $btns ?></div></td>
                                            <td><small><?= date("H:i:s", strtotime($row['created'])) ?></small></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card bl-grey mb-1" id="blqChanges">
                    <div class="card-header bg-white hand boxIcon" data-bs-toggle="collapse" href="#bqlChangesDetailed">
                        <div class="fw-bold">Cambios / devoluciones</div><i class="fas fa-angle-down"></i>
                    </div>
                    <div id="bqlChangesDetailed" class="collapse ">
                        <div class="card-body p-1">
                            <div class="table-responsive">
                                <table class="table table-sm text-sm" id="tblChanges">
                                    <thead class="text-center">
                                        <tr> <th>Venta</th> <th>Cliente</th> <th>Devolución</th> <th>Cambio</th> <th>Diferencia</th> <th>Pagos</th> <th>Acciones</th> <th><small>Creación</small></th> </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $cashC = $cardC = $otherC = 0; $tbl = 'changes_returns';
                                        foreach ($changes as $row):

                                            $ids = isset($terminalMap[$row['terminal_id']]) ? $terminalMap[$row['terminal_id']] . $row['sale_involved'] : $row['sale_involved'];

                                            $btnPrint = '<button class="btn btn-outline-primary btn-xs btnPrint" idr="'.$row['id'].'" tbl="'.$tbl.'" data-bs-toggle="tooltip" title="Documento"><i class="fas fa-print"></i></button>';
                                            $btnDetailed = '<button class="btn btn-outline-secondary btn-xs btnDetailed" idr="'.$row['id'].'" tbl="'.$tbl.'" ids="'.$ids.'" typ="cha" data-bs-toggle="tooltip" title="Detalle"><i class="far fa-folder-open"></i></button>';
                                            $btnRemove = '<button class="btn btn-outline-danger btn-xs btnRemove" idr="'.$row['id'].'" tbl="'.$tbl.'" data-bs-toggle="tooltip" title="Anular"><i class="far fa-trash-alt"></i></button>';
                                            $msgDelete = '<span class="badge bg-secondary ms-2">Eliminada</span>';

                                            $btns = $row['status'] == 0 
                                                ? $msgDelete . $btnDetailed 
                                                : ( ($user['role'] == 2 || $user['role'] == 3) 
                                                    ? $btnPrint . $btnDetailed . $btnRemove
                                                    : $btnPrint . $btnDetailed  );
                                        ?>
                                        <tr>
                                            <td><?= $ids ?> </td>
                                            <td><?= htmlspecialchars($row['client_name']) ?></td>
                                            <td><?= number_format($row['value_in']) ?></td>
                                            <td><?= number_format($row['value_out']) ?></td>
                                            <td><?= number_format($row['difference']) ?></td>
                                            <td>
                                                <div class="row pb-3">
                                                    <div class="col-8 text-end text-sm">
                                                        <?php
                                                        $payment = json_decode($row['payments'] ?? '[]', true);
                                                        $payment = is_array($payment) ? $payment : [];
                                                        
                                                        $sign = ($row['difference'] < 0) ? -1 : 1;

                                                        foreach ($payment as $pay):
                                                            $form  = $pay['form'];
                                                            $value = (int) str_replace(['.', ','], '', $pay['value']);
                                                            if (!isset($sumPayment[$form])) { $sumPayment[$form] = 0; }
                                                            $sumPayment[$form] += ($value * $sign);
                                                        ?>
                                                            <li><?= $pay['form'] ?>:</li>
                                                        <?php endforeach ?>
                                                    </div>
                                                    <div class="col-4 text-end text-sm">
                                                        <?php foreach ($payment as $pay): ?>
                                                            <li><?= $pay['value'] ?></li>
                                                        <?php endforeach ?>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><div class="btn-group btn-group-sm"><?= $btns ?></div></td>
                                            <td><small><?= date("H:i:s", strtotime($row['created'])) ?></small></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="col-md-4">
                <div class="card p-3">
                    <h6><u>Resumen</u></h6>

                    <div class="row mb-2">
                        <div class="col text-start">
                            <ul class="list-unstyled mb-0"> <li>Ventas:</li> <li>Devoluciones:</li> </ul>
                        </div>
                        <div class="col text-end">
                            <ul class="list-unstyled mb-0">
                                <li><?= number_format($totSal) ?></li>
                                <li><?= number_format($cashC + $cardC + $otherC) ?></li>
                            </ul>
                        </div>
                    </div>

                    <hr class="my-2">

                    <h6><u>Total pagos</u></h6>
                    <div class="row">
                        <div class="col text-start">
                            <?php foreach($sumPayment as $pay=>$val) :?>
                            <li><?=$pay?></li>
                            <?php endforeach ?>
                        </div>
                        <div class="col text-end">
                            <?php foreach($sumPayment as $pay=>$val) :?>
                            <li><?=number_format($val)?></li>
                            <?php endforeach ?>
                        </div>
                    </div>
                </div>
            </div>            

        </div>
    </div>
</div>




<div class="modal fade" id="modalDetailed">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-gradient-secondary"> <h5 class="modal-title" id="titleDetaile"></h5> </div>
            <div class="modal-body">
                <div class="card" id="firstTbl">
                    <p class="text-center" id="firstTitle"></p>
                    <table class="table table-sm text-sm w-100" id="tblFirstDetailed">
                        <thead> <tr id="tfHead"></tr> </thead> <tbody></tbody>
                    </table>
                </div>
                <div class="card hide mt-2" id="secondTbl">
                    <p class="text-center" id="secondTitle"></p>
                    <table class="table table-sm text-sm w-100" id="tblSecondDetailed">
                        <thead> <tr id="tsHead"></tr> </thead> <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script> let ven='<?=$routes[2]?>', dat='<?=$routes[3]?>' ;</script>