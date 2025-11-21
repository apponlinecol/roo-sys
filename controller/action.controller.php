<?php
use services\Mailer;

class ControllerAction {

    static public function sell(): void {
        if (isset($_POST['sell'])){

            if( $_SERVER['REQUEST_METHOD'] !== 'POST') { alert('Error', 'Método de solicitud no permitido.', 'error'); return; }

            $sales = ControllerGeneral::ctrRecord( 'single', 'sales', ['status' => ['op' => '!=', 'val' => 0]], ['order' => 'ORDER BY id DESC', 'limit' => 'LIMIT 1'] );

            $num = $sales ? $sales['sale'] + 1 : 1;
            $data = ['sale' => $num];

            foreach ($_POST as $field => $value) {
                if ($field === 'sell' || $value === '') continue;
                $data[$field] = $value;
            }

            $reply = ($_POST['id'] == 0)
                ? ModelsGeneral::mdlInsertRow('sales', $data)
                : ModelsGeneral::mdlUpdateRow('sales', $data);

            if (!is_numeric($reply)) { alert('Ocurrió un error', 'No se pudo guardar la venta. Inténtelo nuevamente.', 'error'); return; }

            localStorageClear();
            $print = $_POST['sell'] == 'large' ? 'print-laptop' : 'print' ;
            print_pos('commercial/'.$print.'/1/' . $reply);
        }
    }

    static public function handleUserSave(): void {
        if (isset($_POST['username'])) {

            if ($_SERVER['REQUEST_METHOD'] !== 'POST') { alert('Error', 'Método de solicitud no permitido.', 'error'); return; }
            if (empty($_POST['username'])) { alert('Error', 'El nombre de usuario es obligatorio.', 'error'); return; }
            if (!isset($_POST['id']) || !is_numeric($_POST['id'])) { alert('Error', 'ID de usuario inválido.', 'error'); return; }

            $data = [];
            foreach ($_POST as $field => $value) {
                if ($value !== '') {
                    if (in_array($field, ['phone'])) { $data[$field] = str_replace([' ', '-', '_'], '', trim($value)); }
                    else { $data[$field] = is_string($value) ? trim($value) : $value; }
                }
            }

            $reply = ($_POST['id'] == 0)
                ? ModelsGeneral::mdlInsertRow('users', $data)
                : ModelsGeneral::mdlUpdateRow('users', $data);

            if (is_numeric($reply)) { alert('Datos guardados con éxito', 'Los datos del usuario fueron guardados correctamente.', 'success'); }
            else { alert('Ocurrió un error', 'No se pudo guardar el usuario. Inténtelo nuevamente.', 'error'); }

        }
    }

    static public function terminals(): void {
        if (isset($_POST['terminal_name'])) {

            if ($_SERVER['REQUEST_METHOD'] !== 'POST') { alert('Error', 'Método de solicitud no permitido.', 'error'); return; }

            $data = [];
            foreach ($_POST as $field => $value) {
                if ($value !== '') { $data[$field] = is_string($value) ? trim($value) : $value; }
            }

            $reply = ($_POST['id'] == 0)
                ? ModelsGeneral::mdlInsertRow('terminals', $data)
                : ModelsGeneral::mdlUpdateRow('terminals', $data);

            if (is_numeric($reply)) { alert('Datos guardados con éxito', 'Los datos de la terminal fueron guardados correctamente.', 'success'); }
            else { alert('Ocurrió un error', 'No se pudo guardar información de la terminal. Inténtelo nuevamente.', 'error'); }

        }
    }

    static public function supplier() {
        if (isset($_POST['supplier'])) {

            if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['supplier'])) { alert('Error', 'Método no permitido o proveedor vacío.', 'error'); return; }

            $data = [];
            foreach ($_POST as $field => $value) {
                if ($value === '') continue;
                $data[$field] = ($field === 'phone') ? str_replace(' ', '', $value) : $value;
            }

            echo $response = !empty($_POST['id'])
                ? ControllerGeneral::ctrUpdateRow('suppliers', $data)
                : ControllerGeneral::ctrInsertRow('suppliers', $data);

            if (is_numeric($response)) { alert('Datos guardados con éxito', 'Los datos del proveedor fueron actualizados de forma exitosa', 'success'); }
            else { alert('Correo electrónico ya esta almacenado', 'Este correo ya está registrado con otro proveedor, no puede existir el mismo correo para otro proveedor, actualice los datos del que ya existe.', 'warning'); }
        }
    }
    static public function raw_materials(): void {
        if (isset($_POST['raw_material'])) {

            if ($_SERVER['REQUEST_METHOD'] !== 'POST') { alert('Error', 'Método de solicitud no permitido.', 'error'); return; }

            $mea = ControllerGeneral::ctrRecord('single', 'measure', ['id' => $_POST['measure']]);

            $ignoredFields = [];
            $data = [];
            foreach ($_POST as $field => $value) {
                if (in_array($field, $ignoredFields) || $value === '') continue;
                $value = trim($value);
                if ($field === 'cost') { $value = str_replace('.', '', $value); } ;
                if ( $field === 'measure' ) {
                    $cost = str_replace(',', '', $_POST['cost']) /$mea['standar'] ;
                    $data['standard_cost'] = $cost ;
                };
                $data[$field] = $value;
            }
            $data['measure_standar'] = $mea['base_unit'];

            $reply = ($_POST['id'] == 0)
                ? ModelsGeneral::mdlInsertRow('raw_materials', $data)
                : ModelsGeneral::mdlUpdateRow('raw_materials', $data);

            if (is_numeric($reply)) { alert('Datos guardados con éxito', 'Los datos de producto fueron guardados correctamente.', 'success'); }
            else { alert('Ocurrió un error', 'No se pudo guardar el producto. Inténtelo nuevamente.', 'error'); }
            
        }
    }

    static public function purchase(): void {
        if (isset($_POST['purchase'])){

            if( $_SERVER['REQUEST_METHOD'] !== 'POST') { alert('Error', 'Método de solicitud no permitido.', 'error'); return; }

            $purchace = ControllerGeneral::ctrRecord( 'single', 'purchases', ['status' => ['op' => '!=', 'val' => 0]], ['order' => 'ORDER BY id DESC', 'limit' => 'LIMIT 1'] );

            $num = $purchace ? $purchace['purchase'] + 1 : 1;
            $data = ['purchase' => $num];

            foreach ($_POST as $field => $value) {
                if ($field === 'purchase' || $value === '') continue;
                $value = trim($value);
                $data[$field] = in_array($field, ['cash', 'card', 'other', 'bank']) ? str_replace('.', '', $value) : $value;
            }

            $reply = ($_POST['id'] == 0)
                ? ModelsGeneral::mdlInsertRow('purchases', $data)
                : ModelsGeneral::mdlUpdateRow('purchases', $data);

            if (!is_numeric($reply)) { alert('Ocurrió un error', 'No se pudo guardar la compra. Inténtelo nuevamente.', 'error'); return; }

            $products = json_decode($data['products'], true);
            $standarMap = array_column( ControllerGeneral::ctrRecord('all', 'measure'), 'standar', 'id' );

            foreach ($products as $row) {
                $id  = $row['idr'] ?? 0;
                $qty = $row['qty'] ?? 0;

                if (($row['typ'] ?? '') === 'pro') {

                    $size = $row['um'] ?? null;
                    if (!$id || !$size || $qty <= 0) continue;

                    $existStorage = ControllerGeneral::ctrRecord('single', 'storages', [ 'terminal_id'=>0, 'idr'=>$id, 'size'=>$size ]);

                    if ($existStorage) { ControllerGeneral::ctrUpdateRow('storages', [ 'id'=>$existStorage['id'], 'quantity'=>($existStorage['qty'] ?? 0) + $qty ]); }
                    else { ControllerGeneral::ctrInsertRow('storages', [ 'terminal_id'=>0, 'terminal_name'=>'bodega', 'idr'=>$id, 'ref'=>$row['ref'], 'product'=>$row['ele'], 'size'=>$size, 'quantity'=>$qty ]); }
                        
                    $references = ControllerGeneral::ctrRecord('single', 'references', ['id' => $id]);
                    $dbSizes = !empty($references['size']) ? json_decode($references['size'], true) : [];
                    $dbInven = !empty($references['inventories']) ? json_decode($references['inventories'], true) : [];

                    $sizeName = ControllerGeneral::ctrRecord('single', 'tags', [ 'type'=>'size', 'code'=>$size ]);

                    if (!$sizeName) continue;

                    $name = $sizeName['name'];

                    if (!in_array($name, $dbSizes)) { $dbSizes[] = $name; }
                    $dbInven[$name] = ($dbInven[$name] ?? 0) + $qty;

                    ModelsGeneral::mdlUpdateRow('references', [ 'id'=>$id, 'stock'=>($references['stock'] ?? 0) + $qty, 'size'=>json_encode($dbSizes, JSON_UNESCAPED_UNICODE), 'inventories'=>json_encode($dbInven, JSON_UNESCAPED_UNICODE) ]);

                }
                else {
                    $measureID = $row['um'] ?? '';
                    $dataRM = [
                        'id' => $id, 'raw_material_id' => $row['idr'], 'raw_material' => trim($row['ele'] ?? ''),
                        'cost' => str_replace('.', '', $row['cos']) * $qty, 'quantity' => $qty * $standarMap[$measureID]
                    ];

                    $existing = ControllerGeneral::ctrRecord('single', 'raw_materials_inventories', ['id' => $id]);

                    if (!empty($existing)) { $dataRM['quantity'] += $existing['quantity']; $dataRM['cost'] += $existing['cost']; ModelsGeneral::mdlUpdateRow('raw_materials_inventories', $dataRM); }
                    else { ModelsGeneral::mdlInsertRow('raw_materials_inventories', $dataRM); }
                }

            }

            localStorageClear();
            alert('Datos guardados con éxito', 'Los datos de la compra fueron guardados correctamente.', 'success');
        }
    }

    

    static public function changes_returns(): void {
        if (isset($_POST['products_in'])){

            if( $_SERVER['REQUEST_METHOD'] !== 'POST') { alert('Error', 'Método de solicitud no permitido.', 'error'); return; }

            $data = [];
            foreach ($_POST as $field => $value) {
                if ( $value === '') continue;
                $value = trim($value);
                $data[$field] = in_array($field, ['value_in','value_out','difference','cash', 'card', 'other']) ? str_replace('.', '', $value) : $value;
            }

            $diff = abs((float)$_POST['difference']);
            $pay_cash = (float)$_POST['cash']; $card = (float)$_POST['card']; $other = (float)$_POST['other'];
            $pay_virt = $card + $other;

            if ( $pay_virt >= $diff ) { $cash = 0; }
            elseif ( $pay_virt + $pay_cash > $diff ) { $cash = $diff - $pay_virt; }
            else { $cash = $pay_cash; }

            $data['cash'] = $cash ;

            $reply = ($_POST['id'] == 0)
                ? ModelsGeneral::mdlInsertRow('changes_returns', $data)
                : ModelsGeneral::mdlUpdateRow('changes_returns', $data);

            if (!is_numeric($reply)) { alert('Ocurrió un error', 'No se pudo guardar el cambio/devolución. Inténtelo nuevamente.', 'error'); return; }

            localStorageClear();
            print_pos('commercial/print/2/' . $reply);
        }
    }

    static public function transfers(): void {
        if (isset($_POST['sending_terminal'])){

            if( $_SERVER['REQUEST_METHOD'] !== 'POST') { alert('Error', 'Método de solicitud no permitido.', 'error'); return; }

            $data = [];
            foreach ($_POST as $field => $value) {
                if ( $value === '') continue;
                $data[$field] = $value;
            }
            $reply = ($_POST['id'] == 0)
                ? ModelsGeneral::mdlInsertRow('transfers', $data)
                : ModelsGeneral::mdlUpdateRow('transfers', $data);

            if (!is_numeric($reply)) { alert('Ocurrió un error', 'No se pudo guardar la transferencia. Inténtelo nuevamente.', 'error'); return; }

            localStorageClear();
            alert('Transferencia creada!!!', 'La transferencia se creó con éxito, pendiente aceptación del que recibe.', 'success');
        }
    }

    static public function process(): void {
        if (isset($_POST['product_id'])){

            if( $_SERVER['REQUEST_METHOD'] !== 'POST') { alert('Error', 'Método de solicitud no permitido.', 'error'); return; }

            foreach ($_POST as $field => $value) {
                if ( $value === '') continue;
                $value = trim($value);
                if ($field === 'qty_product') $value = str_replace('_', '', $value);
                $data[$field] = $value;
            }

            $reply = ($_POST['id'] == 0)
                ? ModelsGeneral::mdlInsertRow('processes', $data)
                : ModelsGeneral::mdlUpdateRow('processes', $data);

            if (!is_numeric($reply)) { alert('Ocurrió un error', 'No se pudo guardar el proceso. Inténtelo nuevamente.', 'error'); return; }

            $rawmaterial = json_decode($_POST['raw_materia_cutting'], true);

            foreach ($rawmaterial['rawMaterials'] as $row) {

                $id  = $row['idr'] ?? 0; $qty = $row['qty'] ?? 0;

                $measure = ControllerGeneral::ctrRecord('single', 'measure', ['id'=>$row['um']] );
                $rmInv = ControllerGeneral::ctrRecord('single', 'raw_materials_inventories', ['id'=>$id] );
                $rm = ControllerGeneral::ctrRecord('single', 'raw_materials', ['id'=>$rmInv['raw_material_id']] );

                $qtyT = $qty * $measure['standar'] ;
                $cosT = $qtyT * $rm['standard_cost'] ;

                $dataRM = [
                    'id' => $id, 'cost' => $rmInv['cost'] - $cosT, 'quantity' => $rmInv['quantity'] - $qtyT
                ];

                ModelsGeneral::mdlUpdateRow('raw_materials_inventories', $dataRM);
            }
            
            localStorageClear();
            alert('Datos guardados con éxito', 'Los datos del proceso fueron guardados correctamente.', 'success');
            
        }
    }

    static public function reference(): void {
        if (isset($_POST['product'])) {

            if ($_SERVER['REQUEST_METHOD'] !== 'POST') { alert('Error', 'Método de solicitud no permitido.', 'error'); return; }
            if (empty($_POST['product'])) { alert('Error', 'El nombre del producto es obligatorio.', 'error'); return; }
            if (!isset($_POST['id']) || !is_numeric($_POST['id'])) { alert('Error', 'ID de usuario inválido.', 'error'); return; }

            $data = [];
            foreach ($_POST as $field => $value) {
                if ($value !== '' && $field != 'images') {
                    $data[$field] = is_string($value) ? trim($value) : $value;
                }
            }

            $reply = ($_POST['id'] == 0)
                ? ModelsGeneral::mdlInsertRow('references', $data)
                : ModelsGeneral::mdlUpdateRow('references', $data);
            
            if (is_numeric($reply)) { alert('Datos guardados con éxito', 'Los datos de producto fueron guardados correctamente.', 'success'); }
            else { alert('Ocurrió un error', 'No se pudo guardar el producto. Inténtelo nuevamente.', 'error'); }
        }
    }

    static public function client() {
        if (isset($_POST['client'])) {

            if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['client'])) { alert('Error', 'Método no permitido o cliente vacío.', 'error'); return; }

            $data = [];
            foreach ($_POST as $field => $value) {
                if ($value === '' || $field === 'client' ) continue;
                $value = match ($field) { 'document' => str_replace('.', '', $value), 'phone' => str_replace(' ', '', $value), default => $value };
                $data[$field] = $value;
            }

            $response = !empty($_POST['id'])
                ? ControllerGeneral::ctrUpdateRow('customers', $data)
                : ControllerGeneral::ctrInsertRow('customers', $data);
            
            if (is_numeric($response)) { $_SESSION['client_id'] = $response; }

            match (true) {
                is_numeric($response) => alert( 'Datos guardados con éxito', 'Los datos del cliente fueron actualizados de forma exitosa', 'success' ),
                default => alert( 'Correo electrónico ya está almacenado', 'Este correo ya está registrado con otro cliente, no puede existir el mismo correo para otro cliente, actualice los datos del que ya existe.', 'warning' ),
            };
        }
    }

    static public function save_topic(){
        if (isset($_POST['title'])){
            
            $data = [];
            foreach ($_POST as $field => $value) {
                if (trim($value) !== '') {
                    $data[$field] = is_string($value) ? trim($value) : $value;
                }
            }

            $insertId = ($_POST['id'] == 0)
                ? ModelsGeneral::mdlInsertRow('blog', $data)
                : ModelsGeneral::mdlUpdateRow('blog', $data);

            if (is_numeric($insertId)) { alert('Datos guardados con éxito', 'Los datos del nuevo tema fueron guardados correctamente.', 'success'); }
            else { alert('Ocurrió un error', 'No se pudo guardar el nuevo tema. Inténtelo nuevamente.', 'error'); }
        }
    } 

    static public function newTag() {
        if (isset($_POST['newTag'])) {

            switch ($_POST['newTag']) {
                case 'category'     : $msg='Categoría creada';  break;
                case 'size'         : $msg='Tamaño creado';     break;
                case 'color'        : $msg='Color creado';      break;
            }

            $ignoredFields = ['newTag'];
            $data = [];
            foreach ($_POST as $field => $value) {
                if (in_array($field, $ignoredFields) || $value === '') continue;
                if (in_array($field, ['name'])) { $data[$field] = str_replace(' ', '-', $value); }
                else { $data[$field] = is_string($value) ? trim($value) : $value; }
            }
            $data['type' ] = $_POST['newTag'];

            $reply = ModelsGeneral::mdlInsertRow('tags', $data);

            switch (is_numeric($reply)) {
                case 'ok': alert('Datos guardados con éxito', $msg . ' de forma exitosa', 'success'); break;
                default: alert('Ocurrio un error', 'Intente de nuevo o comuníquese con el administrador <small>(' . $reply . ')</small>', 'error'); break;
            }
        }
    }

    static public function policies() {
        if (isset($_POST['question'])) {

            if ($_SERVER['REQUEST_METHOD'] !== 'POST') { alert('Error', 'Método de solicitud no permitido.', 'error'); return; }

            $data = [];
            foreach ($_POST as $field => $value) {
                if ($value !== '' ) {
                    $data[$field] = is_string($value) ? trim($value) : $value;
                }
            }

            $reply = ($_POST['id'] == 0)
                ? ModelsGeneral::mdlInsertRow('policies_conditions', $data)
                : ModelsGeneral::mdlUpdateRow('policies_conditions', $data);
            
            if (is_numeric($reply)) { alert('Datos guardados con éxito', 'Los datos de políticas y condiciones fueron guardados correctamente.', 'success'); }
            else { alert('Ocurrió un error', 'No se pudo guardar la nueva política y/o condición. Inténtelo nuevamente.', 'error'); }

        }
    }


}
