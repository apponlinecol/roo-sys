<?php
require_once 'connection.php';

class ModelsGeneral {
    private static function getConnection() { return connection::connect(); }

    const NUMERIC_STR_FIELDS = [
        'city_code', 'state_code',
        'subtotal', 'discount', 'total', 'cash', 'card', 'other', 'balance', 'payment',
        'tax1', 'tax2', 'icui', 'rtefte', 'rteica', 'rteiva', 'value', 'cost', 'quantity',
        'price1', 'price2', 'price3', 'discount_percentage'
    ];

    static public function mdlRecord(string $type, string $table, array $filters = [], array $options = []): array|string|false {
        $conn = self::getConnection();
        if (!$conn) return 'Error al conectar con la base de datos';

        $allowed = [];
        if (in_array($table, $allowed)) return 'Tabla no permitida';

        try {
            $whereClauses = [];     $params = [];

            if (!empty($options['customWhere'])) { $whereSql = $options['customWhere']; $params = $options['params'] ?? []; }
            else {
                if (isset($filters['or']) && is_array($filters['or'])) {
                    $orGroup = [];
                    foreach ($filters['or'] as $i => $cond) {
                        if (!isset($cond['field'], $cond['op'], $cond['val'])) continue;
                        $key = ":or_{$i}";
                        $orGroup[] = "`{$cond['field']}` {$cond['op']} $key";
                        $params[$key] = $cond['val'];
                    }
                    if (!empty($orGroup)) $whereClauses[] = '(' . implode(' OR ', $orGroup) . ')';
                    unset($filters['or']);
                }
                foreach ($filters as $field => $rule) {
                    $paramKey = ":$field";
                    if (is_array($rule) && isset($rule['op'], $rule['val'])) { $whereClauses[] = "`$field` {$rule['op']} $paramKey"; $params[$paramKey] = $rule['val']; }
                    else { $whereClauses[] = "`$field` = $paramKey"; $params[$paramKey] = $rule; }
                }
                $whereSql = $whereClauses ? 'WHERE ' . implode(' AND ', $whereClauses) : '';
            }

            $order = $options['order'] ?? '';   $limit = $options['limit'] ?? '';

            $query = "SELECT * FROM `$table` $whereSql $order $limit";
            $stmt = $conn->prepare($query);

            foreach ($params as $key => $val) { $stmt->bindValue($key, $val); }

            $stmt->execute();
            return match ($type) { 'all' => $stmt->fetchAll(PDO::FETCH_ASSOC), 'single' => $stmt->fetch(PDO::FETCH_ASSOC), default => [] };
        }
        catch (PDOException $e) {
            $fecha = date('[Y-m-d H:i:s]'); $archivo = $e->getFile(); $linea = $e->getLine(); $mensaje = "$fecha-Error en mdlRecord: " . $e->getMessage() . " en $archivo línea $linea" . PHP_EOL;
            error_log($mensaje, 3, __DIR__ . '/../error.log');
            return false;
        }
        finally { $stmt = null; }
    }
    
    static public function mdlInsertRow( string $table, array $data ): mixed {
        $conn = self::getConnection();
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $table)) { throw new InvalidArgumentException("Nombre de tabla inválido."); }

        try {
            unset($data['id']);

            $fields = array_keys($data);
            $columns = implode(', ', array_map(fn($f) => "`$f`", $fields));
            $placeholders = implode(', ', array_map(fn($f) => ":$f", $fields));

            $sql = "INSERT INTO `$table` ($columns) VALUES ($placeholders)";
            $stmt = $conn->prepare($sql);

            foreach ( $data as $key => $value ) {
                $paramType = PDO::PARAM_STR;
                if ( is_int($value) || (is_numeric($value) && !in_array($key, self::NUMERIC_STR_FIELDS)) ) { $paramType = PDO::PARAM_INT; }
                $stmt->bindValue( ":$key", $value, $paramType );
            }

            $stmt->execute();
            return $conn->lastInsertId();
        }
        catch (PDOException $e) {
            $fecha = date('[Y-m-d H:i:s]'); $archivo = $e->getFile(); $linea = $e->getLine(); $mensaje = "$fecha-Error en mdlInsertRow: " . $e->getMessage() . " en $archivo línea $linea" . PHP_EOL;
            error_log($mensaje, 3, __DIR__ . '/../error.log');
            return false;
        }
        finally { $stmt = null; }
    }

    static public function mdlUpdateRow( string $table, array $data ) : mixed {
        $conn = self::getConnection();
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $table)) { throw new InvalidArgumentException("Nombre de tabla inválido."); }
        if (!isset($data['id'])) { throw new InvalidArgumentException("El campo 'id' es obligatorio para actualizar."); }

        try {
            $fields = array_keys(array_filter($data, fn($k) => $k !== 'id', ARRAY_FILTER_USE_KEY));
            $setClause = implode(', ', array_map(fn($f) => "`$f` = :$f", $fields));

            $sql = "UPDATE `$table` SET $setClause WHERE `id` = :id";
            $stmt = $conn->prepare($sql);

            foreach ($data as $key => $value) {
                $paramType = PDO::PARAM_STR;
                if (is_int($value) || (is_numeric($value) && !in_array($key, self::NUMERIC_STR_FIELDS))) { $paramType = PDO::PARAM_INT; }
                $stmt->bindValue(":$key", $value, $paramType);
            }

            $stmt->execute();
            return (int) $data['id'];
        }
        catch (PDOException $e) {
            $fecha = date('[Y-m-d H:i:s]'); $archivo = $e->getFile(); $linea = $e->getLine(); $mensaje = "$fecha-Error en mdlUpdateRow: " . $e->getMessage() . " en $archivo línea $linea" . PHP_EOL;
            error_log($mensaje, 3, __DIR__ . '/../error.log');
            return false;
        }
        finally { $stmt = null; }
    }
    static public function mdlUpdateRowAtomic(string $table, array $data, string $operator = '-') : mixed {
        $conn = self::getConnection();
        
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $table)) { throw new InvalidArgumentException("Nombre de tabla inválido."); }
        if (!isset($data['id'])) { throw new InvalidArgumentException("El campo 'id' es obligatorio."); }
        
        $op = ($operator === '+') ? '+' : '-';

        try {
            $fields = array_keys(array_filter($data, fn($k) => !in_array($k, ['id', 'terminal_id']), ARRAY_FILTER_USE_KEY));
        
            $setClause = implode(', ', array_map(fn($f) => "`$f` = `$f` $op :$f", $fields));

            $whereClause = "`id` = :id";
            if (isset($data['terminal_id'])) { $whereClause .= " AND `terminal_id` = :terminal_id"; }

            $sql = "UPDATE `$table` SET $setClause WHERE $whereClause";
            $stmt = $conn->prepare($sql);

            foreach ($data as $key => $value) {
                $paramType = (is_int($value)) ? PDO::PARAM_INT : PDO::PARAM_STR;
                $stmt->bindValue(":$key", $value, $paramType);
            }

            $stmt->execute();
            return (int) $data['id'];
        }
        catch (PDOException $e) { $fecha = date('[Y-m-d H:i:s]'); $mensaje = "$fecha-Error en mdlUpdateRowAtomic: " . $e->getMessage() . PHP_EOL; error_log($mensaje, 3, __DIR__ . '/../error.log'); return false; }
        finally { $stmt = null; }
    }

    static public function mdlDeleteRow(string $table, array $conditions): bool {
        $conn = self::getConnection();
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $table)) { throw new InvalidArgumentException("Nombre de tabla inválido."); }

        try {
            if (empty($conditions)) { throw new InvalidArgumentException("No se especificaron condiciones para eliminar."); }

            $whereParts = [];
            foreach ($conditions as $field => $value) { $whereParts[] = "`$field` = :$field"; }
            $whereClause = implode(' AND ', $whereParts);

            $sql = "DELETE FROM `$table` WHERE $whereClause";
            $stmt = $conn->prepare($sql);

            foreach ($conditions as $key => $value) {
                $paramType = PDO::PARAM_STR;
                if (is_int($value) || (is_numeric($value) && !in_array($key, self::NUMERIC_STR_FIELDS))) {
                    $paramType = PDO::PARAM_INT;
                }
                $stmt->bindValue(":$key", $value, $paramType);
            }

            return $stmt->execute();
        }
        catch (PDOException $e) { error_log( sprintf("[%s] mdlDeleteRow: %s (%s:%d)%s", date('Y-m-d H:i:s'), $e->getMessage(), $e->getFile(), $e->getLine(), PHP_EOL ), 3, __DIR__ . '/../error.log' ); return false; }
        finally { $stmt = null; }
    }

    static public function mdlDataTableDynamic(string $query, array $params = []): array|false {
        $conn = self::getConnection();

        try {
            $bindings = []; $whereParts = [];
            if (!empty($params) && !preg_match('/\bWHERE\b/i', $query)) {
                foreach ($params as $key => $value) {
                    if (preg_match('/^([\w\.]+)\s*(>=|<=|!=|<>|=|<|>|LIKE)$/i', $key, $matches)) { $field = $matches[1]; $operator = strtoupper($matches[2]); }
                    else { $field = $key; $operator = '='; }
                    $paramName = str_replace('.', '_', $field) . uniqid('_');
                    $whereParts[] = "`$field` $operator :$paramName";
                    $bindings[$paramName] = $value;
                }
                if (!empty($whereParts)) { $query .= ' WHERE ' . implode(' AND ', $whereParts); }
            }

            $stmt = $conn->prepare($query);

            foreach ($bindings as $key => $value) { $stmt->bindValue(":$key", $value); }

            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (!empty($data)) { return [ "header" => array_keys($data[0]), "data" => $data ]; }

            $header = [];
            $columnCount = $stmt->columnCount();
            for ($i = 0; $i < $columnCount; $i++) {
                $meta = $stmt->getColumnMeta($i); if ($meta && isset($meta['name'])) { $header[] = $meta['name']; }
            }

            return ["header" => $header, "data" => []];
        }
        catch (PDOException $e) {
            $fecha = date('[Y-m-d H:i:s]'); $archivo = $e->getFile(); $linea = $e->getLine(); $mensaje = "$fecha-Error en mdlDataTableDynamic: " . $e->getMessage() . " en $archivo línea $linea" . PHP_EOL;
            error_log($mensaje, 3, __DIR__ . '/../error.log');
            return false;
        }
        finally { $stmt = null; }
    }
    static public function mdlExecuteQuery( string $query, array $params = [] ): array|false {
        $conn = self::getConnection();

        try {
            $stmt = $conn->prepare($query);
            foreach ($params as $key => $value) { $stmt->bindValue(":$key", $value); }

            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        catch (PDOException $e) {
            $fecha = date('[Y-m-d H:i:s]'); $archivo = $e->getFile(); $linea = $e->getLine(); $mensaje = "$fecha-Error en mdlExecuteQuery: " . $e->getMessage() . " en $archivo línea $linea" . PHP_EOL;
            error_log($mensaje, 3, __DIR__ . '/../error.log');
            return false;
        }
        finally { $stmt = null; }
    }

    static public function mdlDeleteConditions( string $table, array $conditions ): bool {
        $conn = self::getConnection();
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $table)) { throw new InvalidArgumentException("Nombre de tabla inválido."); }
        if (empty($conditions)) { throw new InvalidArgumentException("No se permiten eliminaciones sin condiciones."); }

        try {
            $whereClause = implode(' AND ', array_map(fn($key) => "`$key` = :$key", array_keys($conditions)));
            $sql = "DELETE FROM `$table` WHERE $whereClause";
            $stmt = $conn->prepare($sql);

            foreach ($conditions as $key => $value) {
                $param = is_numeric($value) ? PDO::PARAM_INT : PDO::PARAM_STR;
                $stmt->bindValue(":$key", $value, $param);
            }

            $stmt->execute();
            return true;
        }
        catch (PDOException $e) {
            $fecha = date('[Y-m-d H:i:s]'); $archivo = $e->getFile(); $linea = $e->getLine(); $mensaje = "$fecha-Error en mdlDeleteConditions: " . $e->getMessage() . " en $archivo línea $linea" . PHP_EOL;
            error_log($mensaje, 3, __DIR__ . '/../error.log');
            return false;
        }
        finally { $stmt = null; }
    }

    
}