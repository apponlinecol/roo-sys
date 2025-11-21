<?php $vendor_id = $routes[2] ?? null; $date = $routes[3] ?? null; $inventories = []; $alert_txt=''; $alert_col='';

if ( !is_numeric($vendor_id) ) { echo '<script>window.location.href = "' . $url . 'storage/inventories/' . $user['id'] . '/' . $$date . '";</script>'; return; }
if ( !in_array($user['role'], [1, 2]) && $user['id'] != $vendor_id ) { echo '<script>window.location.href = "' . $url . 'storage/inventories/' . $user['id'] . '/' . $$date . '";</script>'; return; }

$users = ControllerGeneral::ctrRecord('all', 'users', 'where status != 0');
$load_cerrado = ControllerGeneral::ctrRecord('single', 'loads', "where vendor_id = $vendor_id AND DATE(created) = '$date' AND status = 2"); $load_id = 0;
$title='activo' ; $textColor='color';

if (!empty($load_cerrado) && !empty($load_cerrado['closure'])) {
    $inventories = json_decode($load_cerrado['closure'], true);
    $alert_txt='Inventario inactivo'; $alert_col='warning';
    $title='inactivo'; $textColor='text-secondary';
}
else {
    $load_activo = ControllerGeneral::ctrRecord('single', 'loads', "WHERE vendor_id = $vendor_id AND status = 1 ORDER BY id DESC LIMIT 1"); 
    if (!empty($load_activo)) {
        $load_id = $load_activo['id'];
        $created_date = date('Y-m-d', strtotime($load_activo['created']));
        $inventories = ControllerGeneral::ctrRecord('all', 'inventories_vendor', "WHERE vendor_id = $vendor_id");
        if ( $created_date !== $date ) { echo '<script>window.location.href = "' . $url . 'storage/inventories/' . $vendor_id . '/' . $created_date . '";</script>'; return; }
    } else {
        $alert_txt='Esta fecha no tienen inventario asociado al vendedor seleccionado'; $alert_col='secondary';
    }
}
$load_active = ControllerGeneral::ctrRecord('single','loads','where status=1 and vendor_id='.$routes[2] );
?>
<style>
    input::placeholder, textarea { color: #656F77 !important; font-size: 16px !important; }
    input[type="text"], textarea[type="text"] { padding-left: 15px;  }
    #tblCustomers th { text-align: center; }
    input.form-control { color:#34373B;  padding-left: 11px }
</style>
<div class="page">
    <div class="alert bg-color text-white p-1 mb-1 shadow-sm "><b class="text-capitalize"><?=$subV['name']?></b></div>

    <div class="card p-2 mb-1">
        <div class="d-flex flex-row-reverse">
            <div class="field mb-1">
                <input class="form-control" id="filterDate" type="text" value="<?=$routes[3]?>" />
                <i class="fat fas fa-calendar-alt" data-bs-toggle="tooltip" data-bs-placement="left" title="Fecha"></i>
            </div> <?php if( $user['role'] == 1 || $user['role'] == 2 ){echo'
            <div class="field mb-1">
                <select class="form-control text-capitalize" id="vendor" > <option></option> '; foreach($users as $row){ if($row['role']==3){ echo'
                    <option value="'.$row['id'].'">'.$row['name'].'</option>';}} echo'
                </select>
            </div>';}?>
        </div><?php if( ($user['role'] == 1 || $user['role'] == 2) && $load_active == false  ){echo'
        <form id="formLoadActivate" method="post" > '; $load_activate = new ControllerAction; $load_activate->load_activate();  echo'
            <input name="load_active" type="hidden" value="'.$routes[2].'" />
            <div class="d-flex" >
                <button class="btn btn-link text-sm ms-auto" id="btnInvActivate" type="button" >Activar el ultimo inventario</button>
            </div>
        </form>';} ?>
    </div>

    <div class="card p-2"> <?php  if( !empty($inventories) ){ echo'
        <div class="'.$textColor.'">Inventario <b>'.$title.'</b></div>
        <div class="table-responsive">
            <table class="table table-sm text-sm" id="tblInvetories">
                <thead>
                    <th>Código</th> <th>Producto</th> <th>Cargue</th> <th>Venta</th> <th>Cotización</th> <th>Devolución</th> <th>Cambio</th> <th>Transferencia</th> <th>Existencia</th>
                </thead>
                <tbody>'; foreach( $inventories as $row){echo'
                    <tr> <td>'.$row['code'].'</td> <td>'.$row['product'].'</td> <td>'.$row['loads'].'</td> <td>'.$row['sale'].'</td> <td>'.$row['quote'].'</td> <td>'.$row['returned'].'</td> <td>'.$row['delivery'].'</td> <td>'.$row['transfer'].'</td> <td>'.$row['budget'].'</td> </tr>';} echo' 
                </tbody>
            </table>
        </div>
         ';} else { echo'
        <div class="alert alert-'.$alert_col.' text-center p-2"><b>'.$alert_txt.'</b></div>'; } ?>
    </div>
</div>




<script> let ven='<?=$routes[2]?>', dat='<?=$routes[3]?>' ;</script>