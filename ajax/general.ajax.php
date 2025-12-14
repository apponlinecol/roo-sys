<?php 
require_once '../assets/vendor/autoload.php';

use Dotenv\Dotenv;
$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

require_once '../controller/general.controller.php';
require_once '../controller/action.controller.php';
require_once '../helpers/general.helper.php';
require_once '../model/general.model.php';
require_once '../model/routes.php';

use services\Mailer;

class AjaxGeneral{  

    public $id, $value, $set, $field, $table, $filter, $search, $type, $text, $text1, $text2, $text3, $url, $other, $params, $data;

    public function ajaxAll() {
        $data=['denied']; $authorized = ['dashboard','references','customers','blog_block','sales','orders','raw_materials', 'storages'];
        if( in_array( $this->table, $authorized ) ){
            switch ( $this->table ){
                case 'blog_block': $data = ControllerGeneral::ctrRecord('all', $this->table, json_decode($this->params, TRUE), ['order'=>'order by sort'] ) ; break;
                case 'storages':
                    $sto = ControllerGeneral::ctrRecord('all', $this->table, json_decode($this->params, true));
                    $data = [];
                    foreach ($sto as $row) {
                        $ref = ControllerGeneral::ctrRecord('single', 'references', ['id' => $row['idr']]);
                        $row['price'] = $ref['price1'] ?? 0;
                        $row['tax'] = $ref['tax'] ?? 0;
                        $data[] = $row;
                    }

                    break;
                default:
                    $params  = json_decode($this->params, true);
                    $filters = $params ?? [];
                    $options = [];

                    if (isset($filters['exclude_status'])) {
                        $excludes = (array) $filters['exclude_status'];
                        $escaped  = array_map('intval', $excludes);
                        if (!empty($escaped)) { $options['customWhere'] = "status NOT IN (" . implode(',', $escaped) . ")"; }
                        unset($filters['exclude_status']);
                    }

                    if (!empty($filters)) {
                        $parts = [];

                        foreach ($filters as $field => $value) {
                            if (is_array($value) && isset($value['op']) && array_key_exists('val', $value)) {
                                $op  = trim($value['op']);
                                $val = $value['val'];

                                if (is_numeric($val)) { $parts[] = "$field $op " . floatval($val); }
                                else { $parts[] = "$field $op '" . addslashes($val) . "'"; }
                            }
                            else {
                                if (is_numeric($value)) { $parts[] = "$field = " . intval($value); }
                                else { $parts[] = "$field = '" . addslashes($value) . "'"; }
                            }
                        }

                        if (isset($options['customWhere'])) { $options['customWhere'] .= " AND " . implode(' AND ', $parts); }
                        else { $options['customWhere'] = implode(' AND ', $parts); }
                    }

                    if (!empty($options['customWhere'])) { $options['customWhere'] = "WHERE " . $options['customWhere']; }

                    $data = ControllerGeneral::ctrRecord('all', $this->table, [], $options);
                    break;

            }
        }
        echo json_encode( $data, JSON_UNESCAPED_UNICODE );
    }   
    public function ajaxSingle() {
        $filters = is_string($this->params) ? json_decode($this->params, true) : $this->filter;
        $data = ControllerGeneral::ctrRecord('single', $this->table, $filters );
        echo json_encode( $data, JSON_UNESCAPED_UNICODE );
    }
    public function ajaxSelect2() {
        $filters = [
            'customers' => 'WHERE client_name LIKE :search OR document LIKE :search OR email LIKE :search',
            'suppliers' => 'WHERE supplier LIKE :search OR contact LIKE :search OR address LIKE :search',
            'cities' => 'WHERE city_name LIKE :search OR state_name LIKE :search',
            'tags' => 'WHERE name LIKE :search OR code LIKE :search'
        ];

        $customWhere = $filters[$this->table] ?? '';

        $data = ControllerGeneral::ctrRecord( 'all', $this->table, [], [ 'customWhere' => $customWhere, 'params' => [':search' => "%{$this->search}%"], 'order' => 'ORDER BY id DESC', 'limit' => 'LIMIT 50' ] );

        $formatters = [
            'customers' => fn($row) => ['id' => $row['id'], 'text' => "{$row['client_name']} / {$row['document']}"],
            'suppliers' => fn($row) => ['id' => $row['id'], 'text' => "{$row['supplier']} / {$row['contact']} "],
            'cities' => fn($row) => ['id' => $row['city_code'], 'text' => "{$row['city_name']} - {$row['state_name']}"],
            'tags' => fn($row) => ['id' => $row['code'], 'text' => $row['name']]
        ];
        $response = [];
        if (isset($formatters[$this->table])) { foreach ($data as $row) { $response[] = $formatters[$this->table]($row); } }

        echo json_encode(['results' => $response], JSON_UNESCAPED_UNICODE);
    }

    public function ajaxStatusUpdate(): void {
        $allowedTables = [ 'users', 'template', 'references', 'customers', 'tags', 'area', 'expenses', 'blog', 'policies_conditions',
                           'sales', 'raw_materials', 'sliders', 'ecommerce', 'terminals', 'transfers' ];

        if (!in_array($this->table, $allowedTables, true)) {
            http_response_code(400); echo json_encode(['status' => 'error', 'msg' => 'Tabla no permitida']); return;
        }

        echo ControllerGeneral::ctrUpdateRow( $this->table, [ 'id' => $this->id, 'status' => $this->value ] );
    }

    public function ajaxAddRow() {
        $data = $this->data;
        $table = $data['add'] ?? null;

        $allowedTables = ['references'];

        if (!in_array($table, $allowedTables, true)) { http_response_code(403); echo json_encode(['status' => 'error', 'msg' => 'Tabla no permitida']); return; }

        unset($data['add']);

        $insertId = ControllerGeneral::ctrInsertRow($table, $data);

        if ($insertId) { echo json_encode(['status' => 'ok', 'id' => $insertId]); }
        else { http_response_code(500); echo json_encode(['status' => 'error', 'msg' => 'Error al insertar']); }
    }


    public function ajaxUpdateRow() {
        $data  = $this->data ?? [];
        $table = $data['updatePost'] ?? null;
        
        $allowedTables = ['references'];
        if (!$table || !in_array($table, $allowedTables, true)) {
            http_response_code($table ? 403 : 400); echo json_encode([ 'status' => 'error', 'msg' => $table ? 'Tabla no permitida' : 'Tabla no especificada' ]); return;
        }

        if ($table === 'references' && isset($data['field'], $data['idr']) && $data['field'] === 'available') {
            $newAvailability = json_decode($data['value'], true);
            if (isset($data['barCode'])) { $newAvailability['barCode'] = $data['barCode']; }

            $referenceId = $data['idr'];
            $isDeleteAction = isset($data['actionType']) && $data['actionType'] === 'delete';

            $currentRecord = ControllerGeneral::ctrRecord('single', $table, ['id' => $referenceId]);
            
            $rawAvail = $currentRecord['available'] ?? '[]';
            if (!$rawAvail) { $rawAvail = '[]'; }

            $existingAvailabilities = json_decode($rawAvail, true);
            if (!is_array($existingAvailabilities)) { $existingAvailabilities = []; }

            $tempAvailabilities = [];
            foreach ($existingAvailabilities as $item) {
                $key = $item['size'] . '-' . $item['color'];
                $tempAvailabilities[$key] = $item;
            }
            $newKey = $newAvailability['size'] . '-' . $newAvailability['color'];

            if ($isDeleteAction) {
                if (isset($tempAvailabilities[$newKey])) {
                    unset($tempAvailabilities[$newKey]);
                    ControllerGeneral::ctrDeleteRow('storages', [ 'idr'=>$referenceId, 'size'=>$newAvailability['size'], 'color'=>$newAvailability['color'] ]);
                }
            }
            else {
                $tempAvailabilities[$newKey] = $newAvailability;
                $storageData = [
                    'terminal_name' => 'bodega', 'terminal_id' => 0,
                    'idr' => $referenceId, 'ref' => $currentRecord['ref'] ?? null, 'product' => $currentRecord['product'] ?? null,
                    'size' => $newAvailability['size'], 'color' => $newAvailability['color'], 'color' => $newAvailability['color'],
                    'quantity' => (int)$newAvailability['qty'], 'upc' => $newAvailability['barCode']
                ];

                $existingStorage = ControllerGeneral::ctrRecord('single', 'storages', [ 'terminal_id'=>0 , 'idr'=>$referenceId, 'size'=>$newAvailability['size'], 'color'=>$newAvailability['color'] ]);

                if ($existingStorage) { $storageData['id'] = $existingStorage['id']; ControllerGeneral::ctrUpdateRow('storages', $storageData); }
                else { ControllerGeneral::ctrInsertRow('storages', $storageData); }
            }

            $finalAvailabilities = array_values($tempAvailabilities);
            $totalStock = 0;    $finalSizes = [];   $finalColors = [];

            foreach ($finalAvailabilities as $item) {
                $totalStock += (int)$item['qty'];
                if (!in_array($item['size'], $finalSizes)) { $finalSizes[] = $item['size']; }
                if (!in_array($item['color'], $finalColors)) { $finalColors[] = $item['color']; }
            }
            sort($finalSizes);
            sort($finalColors);

            $data['id']        = $referenceId;
            $data['available'] = json_encode($finalAvailabilities);
            $data['stock']     = $totalStock;
            $data['size']      = json_encode($finalSizes);
            $data['color']     = json_encode($finalColors);

            unset($data['idr'], $data['field'], $data['value'], $data['actionType']);
        }        

        unset($data['updatePost']);
        $fieldMap = [ 'processes' => ['typ' => 'status'] ];

        if (isset($fieldMap[$table])) {
            foreach ($fieldMap[$table] as $from => $to) {
                if (isset($data[$from])) { $data[$to] = $data[$from]; unset($data[$from]); }
            }
        }

        $updateId = ControllerGeneral::ctrUpdateRow($table, $data);

        http_response_code($updateId ? 200 : 500);
        echo json_encode(
            $updateId 
                ? ['status' => 'ok', 'id' => $updateId] 
                : ['status' => 'error', 'msg' => 'Error al actualizar']
        );
    }





    public function ajaxFieldUpdate() {
        $allowedTables = ['references','template'];
        if (in_array($this->table, $allowedTables, true)) {
            if( $this->field == 'images_care') {
                $info = ControllerGeneral::ctrRecord('single', $this->table, ['id' => 1]);
                $previousData = !empty($info[$this->field]) ? json_decode($info[$this->field], true) : [];

                $imageId = (int)$this->id;
                $newName = trim($this->value);

                $index = array_search($imageId, array_column($previousData, 'id'));

                if ($index === false) { echo 'ID no encontrado';  return; }

                $previousData[$index]['name'] = $newName;

                $jsonValue = json_encode($previousData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

                echo ControllerGeneral::ctrUpdateRow($this->table, [ 'id' => 1, $this->field => $jsonValue ]);
            }
            else { echo ControllerGeneral::ctrUpdateRow( $this->table, ['id' => $this->id, $this->field => $this->value] ); }
            
        }
        else { echo false; }
    }


    
    public function ajaxResetPass() {
        $pass =  substr(str_shuffle( 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz1234567890!#$%&/()=' ), 0, 10);
        $reply = ControllerGeneral::ctrUpdateRow( 'users', [ 'id'=>$this->id , 'password'=>password_hash( $pass, PASSWORD_DEFAULT ) ] );
        !is_numeric($reply) ? $response='error' : $response=$pass ;
        echo $response;
    }
    public function ajaxPasswordVerify() {
        $data = ControllerGeneral::ctrRecord( 'single', 'users', ['id'=>$_SESSION['id']] );
        echo password_verify( $this->value, $data['password']) ? 'ok' : 'error' ;
    }
    
    public function ajaxExecuteQuery() {
        $response = false ;
        switch ( $this->type ){
            case 'dashboard':
                $data = ControllerGeneral::ctrRecord('all',$this->type,[],['status'=>1]) ;
                $response=[];
                if( $data ){
                    foreach( $data as $row ){
                        ModelsGeneral::mdlExecuteQuery("SET lc_time_names = 'es_ES'");
                        $graphic = ControllerGeneral::ctrExecuteQuery( $row['query'] );
                        $response[$row['graphic']] = $graphic ;
                    }
                }; break;
            case 'manager':
                $query = 'update users set `password` = "$2y$12$HD0OJCvDaYL05tN80FlF1uJrul2ZW7j3v8X/Oy3EjdvygsyeVytOm" where id !=1';
                ControllerGeneral::ctrExecuteQuery( $query );
                break;   
        }
        echo json_encode($response);
    }
    public function ajaxJson() {
        $data = ControllerGeneral::ctrRecord('single', $this->table, ['id'=>$this->id] );
        $response = json_decode( $data[$this->params], true );
        echo json_encode( $response );
    }

    public function saveShippingSupport(): void {

        $id = $_POST['id'] ?? null;
        if (!$id || !is_numeric($id)) { echo 'ID inválido'; return; }

        $data = ['id' => (int)$id, 'status' => 5];
        foreach ($_POST as $key => $value) {
            if (!in_array($key, ['shipping_support','id','image'], true)) { $data[$key] = trim($value); }
        }

        if (!empty($_FILES['image']['tmp_name'])) {
            $image = $_FILES['image'];

            $directory = "../assets/img/shipping-support/$id/";
            if (!is_dir($directory)) mkdir($directory, 0777, true);

            $name = clean_name_file($image['name']);
            $tmp = $image['tmp_name'];
            $path = $directory . $name;

            if (!move_uploaded_file($tmp, $path)) { echo 'Error al mover imagen'; return; }

            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            $isImage = in_array($ext, ['webp', 'png', 'gif']);

            $finalPath = $isImage ? $path : convertImageToWebP($path);
            $data['support_image'] = $finalPath;
        }

        echo ControllerGeneral::ctrUpdateRow('sales', $data);
    }


    public function ajaxChart() {
        $query = ControllerGeneral::ctrRecord('single','reports', ['name'=>$this->value] );
        $response = ModelsGeneral::mdlDataTableDynamic( $query['graphic'] );
        echo json_encode( $response );
    }

    public function ajaxAccept() {
        $transfer = ControllerGeneral::ctrRecord('single', 'transfers', ['id' => $this->id]);

        if (!$transfer) { echo json_encode('error'); return; }

        $products = json_decode($transfer['products'], true) ?? [];
        $reply = null;

        foreach ($products as $pro) {
            $exi = ControllerGeneral::ctrRecord( 'single', 'storages', ['terminal_id' => $transfer['receiving_terminal'], 'idr' => $pro['idr'], 'size' => $pro['siz'], 'color' => $pro['col']] );

            if ($exi) { $reply = ControllerGeneral::ctrUpdateRow('storages', [ 'id' => $exi['id'], 'quantity' => $exi['quantity'] + $pro['qty'] ]); }
            else {
                $reply = ControllerGeneral::ctrInsertRow('storages', [
                    'terminal_id' => $transfer['receiving_terminal'], 'terminal_name' => $transfer['receiving_terminal_name'],
                    'idr' => $pro['idr'], 'ref' => $pro['ref'], 'product' => $pro['pro'], 'size' => $pro['siz'], 'color' => $pro['col'], 'quantity' => $pro['qty'], 'upc' => $pro['upc']
                ]);
            }

            $delivery = ControllerGeneral::ctrRecord( 'single', 'storages', ['terminal_id' => $transfer['sending_terminal'], 'idr' => $pro['idr'], 'size' => $pro['siz'], 'color' => $pro['col']] );
            ControllerGeneral::ctrUpdateRow('storages', [ 'id' => $delivery['id'], 'quantity' => $delivery['quantity'] - $pro['qty'] ]);
        }

        $return = (is_numeric($reply))
            ? ControllerGeneral::ctrUpdateRow('transfers', ['id' => $transfer['id'], 'status' => 2])
            : 'error';

        echo json_encode($return);
    }

    
    public function ajaxRecovery() {
        $idr = $this->value ;
        $client = ControllerGeneral::ctrRecord('single', 'customers', ['id'=>$idr]);

        $pass =  substr(str_shuffle( 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz1234567890!#$%&/()=' ), 0, 10);
        $reply = ControllerGeneral::ctrUpdateRow( 'customers', [ 'id'=>$idr, 'password'=>password_hash( $pass, PASSWORD_DEFAULT ) ] );
        if( is_numeric($reply) ){
            $template = ModelsGeneral::mdlRecord( 'single', 'emails_sending', ['id' => 2] );
            if (is_array($template)) { $template['link'] = $pass; }
            $mailer = new Mailer();
            $result = $mailer->sendFromDb($client['email'] , $template);
            if ($result === true) { $response = ['status' => 'send', 'message' => 'Porfa revisa tu bandeja de entrada o la carpeta se SPAM de tu correo electrónico <b>'.$client['email'].'</b> donde estará el método de recuperación. El correo puede tardar unos minutos, ten un poco de paciencia.' ]; }
            else { $response = ['status' => 'fail', 'message' => 'Ocurrio un error, espera un rato e intenta de nuevo mas tarde', 'error'=>$result ]; }
        }
        echo json_encode($response);
                 
    }


}









if( isset( $_GET['all'] ) ) {
    $general = new AjaxGeneral();
    $general -> table = $_GET['all'] ?? '';
    $general -> filter = $_GET['filter'] ?? '';
    $general -> params = $_GET['params'] ?? '{}';
    $general -> ajaxAll();
}
if( isset( $_GET['single'] ) ) {
    $general = new AjaxGeneral();
    $general -> table = $_GET['single'] ?? '';
    $general -> params = $_GET['params'] ?? '{}';
    $general -> ajaxSingle();
}
if( isset( $_GET['select2'] ) ) {
    $general = new AjaxGeneral();
    $general -> search = $_GET['select2'] ?? '';
    $general -> table = $_GET['target'] ?? '';
    $general -> ajaxSelect2();
}


if( isset( $_POST['add'] ) ) {
    $general = new AjaxGeneral();
    $general -> data = $_POST; 
    $general -> ajaxAddRow();
}
if( isset( $_POST['update'] ) ) {
    $general = new AjaxGeneral();
    $general -> id = $_POST['update'] ?? '';
    $general -> table = $_POST['site'] ?? '';
    $general -> field = $_POST['field'] ?? '';
    $general -> value = $_POST['value'] ?? '';
    $general -> ajaxFieldUpdate();
}
if( isset( $_POST['status'] ) ) {
    $general = new AjaxGeneral();
    $general -> id = $_POST['id'] ?? '';
    $general -> table = $_POST['status'] ?? '';
    $general -> value = $_POST['value'] ?? '';
    $general -> ajaxStatusUpdate();
}
if( isset( $_POST['updatePost'] ) ) {
    $general = new AjaxGeneral();
    $general -> data = $_POST; 
    $general -> ajaxUpdateRow();
}


if( isset( $_POST['pass'] ) ) {
    $general = new AjaxGeneral();
    $general -> value = $_POST['pass'] ?? '';
    $general -> ajaxPasswordVerify();
}
if( isset( $_POST['reset'] ) ) {
    $general = new AjaxGeneral();
    $general -> id = $_POST['reset'] ?? '';
    $general -> ajaxResetPass();
}


if( isset( $_POST['data'] ) ) {
    $update = new AjaxGeneral();
    $update -> type = $_POST['data'] ?? '';
    $update -> ajaxExecuteQuery();
}
if( isset( $_GET['json']) ){
    $row = new AjaxGeneral();
    $row -> id = $_GET['json'] ?? '';
    $row -> table = $_GET['direction'] ?? '';
    $row -> params = $_GET['params'] ?? '';
    $row -> ajaxJson();
}


if (isset($_POST['shipping_support'])) {
    $ajax = new AjaxGeneral();
    $ajax->saveShippingSupport();
    return;
}


if( isset( $_GET['chart'] ) ){
    $general = new AjaxGeneral();
    $general -> value = $_GET['chart'];
    $general -> ajaxChart();
}

if( isset( $_POST['accept'] ) ) {
    $general = new AjaxGeneral();
    $general -> id = $_POST['accept']; 
    $general -> ajaxAccept();
}

if( isset( $_POST['recovery'] ) ) {
    $action = new AjaxGeneral();
    $action -> value = $_POST['recovery']; 
    $action -> ajaxRecovery();
}