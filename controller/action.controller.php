<?php

use GrahamCampbell\ResultType\Success;
use services\Mailer;

class ControllerAction {

    static public function sell(): void {
        if (isset($_POST['sell'])){
            if( $_SERVER['REQUEST_METHOD'] !== 'POST') { alert('Error', 'Método de solicitud no permitido.', 'error'); return; }

            $type = $_POST['type'] ;
            $terminal_id = $_POST['terminal_id'] ;

            $sales = ControllerGeneral::ctrRecord( 'single', 'sales', ['status'=>['op'=>'!=', 'val'=>0], 'terminal_id'=>$terminal_id, 'type'=>$type ], ['order'=>'ORDER BY id DESC', 'limit'=>'LIMIT 1'] );

            $num = $sales ? $sales['sale'] + 1 : 1;
            $data = ['sale' => $num];

            foreach ($_POST as $field => $value) {
                if ($field === 'sell' || $value === '') continue;
                $data[$field] = $value;
            }

            $data['status'] = $data['balance'] > 0 ? 2 : 1 ;

            $reply = ($_POST['id'] == 0)
                ? ModelsGeneral::mdlInsertRow('sales', $data)
                : ModelsGeneral::mdlUpdateRow('sales', $data);
            
            if (!is_numeric($reply)) { alert('Ocurrió un error', 'No se pudo guardar la venta. Inténtelo nuevamente.', 'error'); return; }

            $products = json_decode($data['products'], true);
            foreach ($products as $row) {
                $ids = $row['ids'] ;                
                $exiSto = ControllerGeneral::ctrRecord('single', 'storages', [ 'terminal_id'=>$terminal_id, 'id'=>$ids ]);
                if ($exiSto) { ControllerGeneral::ctrUpdateRow('storages', [ 'id'=>$exiSto['id'], 'quantity'=>($exiSto['quantity'] ?? 0) - $row['qty'] ]); }
            }

            localStorageClear();
            $print = $_POST['sell'] == 'large' ? 'print-laptop' : 'print' ;
            print_pos('commercial/'.$print.'/1/' . $reply);
        }
    }

    static public function payment(): void {
        if (isset($_POST['separated'])){
            if( $_SERVER['REQUEST_METHOD'] !== 'POST') { alert('Error', 'Método de solicitud no permitido.', 'error'); return; }

            $payment = ControllerGeneral::ctrRecord( 'single', 'payments', ['status'=>['op'=>'!=', 'val'=>0]], ['order'=>'ORDER BY id DESC', 'limit'=>'LIMIT 1'] );

            $num = $payment ? $payment['payment'] + 1 : 1;
            $data = ['payment' => $num];

            foreach ($_POST as $field => $value) {
                if ($field === 'separated' || $value === '') continue;
                $data[$field] = $value;
            }

            $reply = ($_POST['id'] == 0)
                ? ModelsGeneral::mdlInsertRow('payments', $data)
                : ModelsGeneral::mdlUpdateRow('payments', $data);
            
            if (!is_numeric($reply)) { alert('Ocurrió un error', 'No se pudo guardar la venta. Inténtelo nuevamente.', 'error'); return; }

            $sale = ControllerGeneral::ctrRecord( 'single', 'sales', ['id'=>$_POST['sales_id']] );
            $newBalance = ($sale['balance'] ?? 0) - ($_POST['value'] ?? 0);
            $newPay = ($sale['pay'] ?? 0) + ($_POST['value'] ?? 0);
            ModelsGeneral::mdlUpdateRow('sales', [ 'id'=>$_POST['sales_id'], 'balance'=>$newBalance, 'pay'=>$newPay, 'status'=> $newBalance <= 0 ? 1 : 2 ]);

            localStorageClear();
            $print = $_POST['separated'] == 'large' ? 'print-laptop' : 'print' ;
            print_pos('commercial/'.$print.'/3/' . $reply);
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

            foreach ($products as $row) {
                $idr  = $row['idr'] ?? 0;
                $qty = $row['qty'] ?? 0;
                $size = $row['size'] ;
                $color = $row['color'] ;
                $barCode = $row['barCode'];

                $existStorage = ControllerGeneral::ctrRecord('single', 'storages', [ 'terminal_id'=>0, 'idr'=>$idr, 'size'=>$size, 'color'=>$color ]);

                if ($existStorage) { ControllerGeneral::ctrUpdateRow('storages', [ 'id'=>$existStorage['id'], 'quantity'=>($existStorage['quantity'] ?? 0) + $qty ]); }
                else { ControllerGeneral::ctrInsertRow('storages', [ 'terminal_id'=>0, 'terminal_name'=>'bodega', 'idr'=>$idr, 'ref'=>$row['ref'], 'product'=>$row['ele'], 'size'=>$size, 'color'=>$color, 'quantity'=>$qty, 'upc'=>$barCode ]); }
                    
                $references = ControllerGeneral::ctrRecord('single', 'references', ['id' => $idr]);

                $dbSizes = !empty($references['size']) ? json_decode($references['size'], true) : [];
                $dbColor = !empty($references['color']) ? json_decode($references['color'], true) : [];
                $dbAvail = !empty($references['available']) ? json_decode($references['available'], true) : [];

                if (!in_array($size, $dbSizes)) { $dbSizes[] = $size; }
                if (!in_array($color, $dbColor)) { $dbColor[] = $color; }

                $map = [];
                foreach ($dbAvail as $item) {
                    $key = $item['size'] . '|' . $item['color'];
                    $item['qty'] = intval($item['qty']);
                    $map[$key] = [ 'size' => $item['size'], 'color' => $item['color'], 'qty' => $item['qty'], 'barCode' => $item['barCode'] ];
                }

                $key = $size . '|' . $color;

                if (!isset($map[$key])) { $map[$key] = [ 'size' => $size, 'color' => $color, 'qty' => $qty, 'barCode' => $barCode ]; }
                else { $map[$key]['qty'] += $qty; }

                $dbAvail = array_values($map);

                ModelsGeneral::mdlUpdateRow('references', [ 'id' => $idr, 'stock' => ($references['stock'] ?? 0) + $qty, 'size' => json_encode($dbSizes, JSON_UNESCAPED_UNICODE), 'color' => json_encode($dbColor, JSON_UNESCAPED_UNICODE), 'available' => json_encode($dbAvail, JSON_UNESCAPED_UNICODE) ]);
            }

            localStorageClear();
            alert('Datos guardados con éxito', 'Los datos de la compra fueron guardados correctamente.', 'success');
        }
    }

    static public function expenses(): void {
        if (isset($_POST['expense'])){
            if( $_SERVER['REQUEST_METHOD'] !== 'POST') { alert('Error', 'Método de solicitud no permitido.', 'error'); return; }

            foreach ($_POST as $field => $value) {
                if ($field === 'expense' || $value === '') continue;
                $value = trim($value);
                $data[$field] = in_array($field, ['value']) ? str_replace('.', '', $value) : $value;
            }

            $reply = ($_POST['id'] == 0)
                ? ModelsGeneral::mdlInsertRow('expenses', $data)
                : ModelsGeneral::mdlUpdateRow('expenses', $data);
            
            if (!is_numeric($reply)) { alert('Ocurrió un error', 'No se pudo guardar el gasto. Inténtelo nuevamente.', 'error'); return; }

            alert('Datos guardados con éxito', 'Los datos del gasto fueron guardados correctamente.', 'success');
        }
    }

    

    static public function changes_returns(): void {
        if (isset($_POST['products_in'])){

            if( $_SERVER['REQUEST_METHOD'] !== 'POST') { alert('Error', 'Método de solicitud no permitido.', 'error'); return; }

            $data = [];
            foreach ($_POST as $field => $value) {
                if ( $field === 'changesReturns' || $value === '') continue;
                $value = trim($value);
                $data[$field] = in_array($field, ['value_in','value_out','difference','value']) ? str_replace('.', '', $value) : $value;
            }

            $reply = ($_POST['id'] == 0)
                ? ModelsGeneral::mdlInsertRow('changes_returns', $data)
                : ModelsGeneral::mdlUpdateRow('changes_returns', $data);

            if (!is_numeric($reply)) { alert('Ocurrió un error', 'No se pudo guardar el cambio/devolución. Inténtelo nuevamente.', 'error'); return; }

            localStorageClear();
            $print = $_POST['changesReturns'] == 'large' ? 'print-laptop' : 'print' ;
            print_pos('commercial/'.$print.'/2/' . $reply);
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

    static public function reference(): void {
        if (isset($_POST['product'])) {

            if ($_SERVER['REQUEST_METHOD'] !== 'POST') { alert('Error', 'Método de solicitud no permitido.', 'error'); return; }
            if (empty($_POST['product'])) { alert('Error', 'El nombre del producto es obligatorio.', 'error'); return; }
            if (!isset($_POST['id']) || !is_numeric($_POST['id'])) { alert('Error', 'ID de usuario inválido.', 'error'); return; }

            $data = [];
            $numericFields = ['price1', 'price2', 'price3', 'discount_value', 'discount_percentage', 'cost'];

            foreach ($_POST as $field => $value) {
                if ($value === '' || $field === 'images') continue;
                $value = trim($value);
                if (in_array($field, $numericFields, true)) { $value = str_replace('.', '', $value); $value = str_replace(',', '.', $value); }
                $data[$field] = $value;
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

    static public function newTag() {
        if (isset($_POST['newTag'])) {

            switch ($_POST['newTag']) {
                case 'category'     : $msg='Categoría creada';  break;
                case 'size'         : $msg='Tamaño creado';     break;
                case 'color'        : $msg='Color creado';      break;
                case 'expenses'     : $msg='Item creado';      break;
            }

            $ignoredFields = ['newTag','other_id'];
            $data = [];
            foreach ($_POST as $field => $value) {
                if (in_array($field, $ignoredFields) || $value === '') continue;
                if (in_array($field, ['name'])) { $data[$field] = str_replace(' ', '-', $value); }
                else { $data[$field] = is_string($value) ? trim($value) : $value; }
            }
            $data['type' ] = $_POST['newTag'];

            $reply = ModelsGeneral::mdlInsertRow('tags', $data);

            if (!is_numeric($reply)) { alert('Ocurrió un error', 'No se pudo guardar el registro. Inténtelo nuevamente.', 'error'); return; }
            alert('Datos guardados con éxito', $msg . ' de forma exitosa', 'success');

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
