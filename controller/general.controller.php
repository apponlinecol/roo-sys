<?php

class ControllerGeneral{
    static public function ctrRecord( string $type, string $table, array $filters=[], array $options=[] ) {
        return ModelsGeneral::mdlRecord( $type, $table, $filters, $options );
    }

    static public function ctrInsertRow( string $table, array $data ) {
        $response = ModelsGeneral::mdlInsertRow( $table, $data );
        return $response;
    }

    static public function ctrUpdateRow( string $table, array $data ) {
        $response = ModelsGeneral::mdlUpdateRow( $table, $data );
        return $response;
    }
    static public function ctrUpdateInventory($products, $terminal_id, $operation = 'decrease') {
        $products = is_array($products) ? $products : json_decode($products, true);
        $symbol = ($operation == 'decrease') ? '-' : '+';
        try {
            foreach ($products as $row) {
                $dataUpdate = [ 'id' => $row['ids'], 'terminal_id' => $terminal_id, 'quantity' => $row['qty'] ];   
                $res = ModelsGeneral::mdlUpdateRowAtomic('storages', $dataUpdate, $symbol);
                if ($res === false) { throw new Exception("Error al actualizar el producto ID: " . $row['ids']); }
            }
            return "ok";
        }
        catch (Exception $e) { throw $e; }
    }

    static public function ctrDeleteRow(string $table, array $conditions) {
        $response = ModelsGeneral::mdlDeleteRow($table, $conditions);
        return $response;
    }

    static public function ctrDataTableDynamic(string $report, array $params = []) {
        $query = ControllerGeneral::ctrRecord('single', 'reports', ['name' => $report]);
        if (!$query || !isset($query['data'])) return false;
        return ModelsGeneral::mdlDataTableDynamic( $query['data'], $params );
    }
    static public function ctrExecuteQuery( string $query, array $params = []  ) {
        $response = ModelsGeneral::mdlExecuteQuery( $query, $params );
        return $response;
    }

    static public function ctrDeleteConditions( string $table, array $conditions ) {
        $response = ModelsGeneral::mdlDeleteConditions( $table, $conditions );
        return $response;
    }

    
}