<?php 

/**
 * Get the full URL for an asset with versioning.
 * @param string $path Path to the asset.
 * @return string Full URL to the asset with versioning.
 */ 
function asset($path = '') {
    $url = $_SERVER['HTTP_HOST'] === $_ENV['DB_HTTP_HOST'] ? 'http://'.$_ENV['DB_HTTP_HOST'].'/' : 'https://'.$_ENV['DB_HTTP_SERVER'].'/' ;
    $ver = $_SERVER['HTTP_HOST'] === $_ENV['DB_HTTP_HOST'] ? time() : $_ENV['ASSETS_VERSION'] ;
    return $url . ltrim($path, '/') . '?v=' . $ver;
}
/**
 * Get current date and/or time
 * @param string $type ('date_time', 'date', 'time')
 * @return string
 */
function current_date(string $type): string {
    $dt = new DateTime('now', new DateTimeZone('America/Bogota'));
    return match($type) {
        'date_time' => $dt->format('Y-m-d H:i:s'),
        'date'      => $dt->format('Y-m-d'),
        'time'      => $dt->format('H:i:s'),
        default     => '',
    };
}

/**
 * Display an alert with SweetAlert2 and reload the page
 * @param string $title
 * @param string $text
 * @param string $icon (success, error, warning, info, question)
 */
function alert($title, $text, $icon, $reload = true): void {
    $isLocal = ($_SERVER['HTTP_HOST'] === ($_ENV['DB_HTTP_HOST'] ?? 'localhost'));
    $scheme = $isLocal ? 'http://' : 'https://';
    $url = $scheme . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];

    echo <<<HTML
    <script>
        Swal.fire({ title: "{$title}", html: "{$text}", icon: "{$icon}", confirmButtonText: "Ok!", allowOutsideClick: false }).
        then((result) => { if (result.isConfirmed) { window.location.href = "{$url}"; } });
    </script>
    HTML;
}

function localStorageClear(): void { echo '<script>localStorage.clear();</script>'; }

/**
 * Clear file name (accents, spaces, underscores)
 * @param string $text
 * @return string
 */
function clean_name_file( $text ): string {
    $replacements = [
        'á'=>'a', 'é'=>'e', 'í'=>'i', 'ó'=>'o', 'ú'=>'u',
        'Á'=>'A', 'É'=>'E', 'Í'=>'I', 'Ó'=>'O', 'Ú'=>'U',
        ' '=>'-', '_'=>'-'
    ];
    return strtr($text, $replacements);
}

/**
 * Clean up the file scanning and format it as JSON
 * @param string $scan
 * @param string $dir
 * @return string
 */
function clean_scanned(string $scan, string $dir): string {
    $scan = trim($scan, '[]"');
    $images = explode('","', $scan);

    $images = array_filter($images, fn($img) => !in_array($img, ['.', '..', 'measure', ''], true) );
    $json = array_map(fn($img) => [ 'img' => $dir . ltrim(str_replace('../', '', $img), '/') ], $images);

    return json_encode(array_values($json), JSON_UNESCAPED_SLASHES);
}



/**
 * Convert image to WebP format and delete original
 * @param string $imagePath
 * @return string|null
 */
function convertImageToWebP(string $imagePath): mixed {
    if (!file_exists($imagePath)) return null;

    $mime = mime_content_type($imagePath);
    $newPath = preg_replace('/\.\w+$/', '.webp', $imagePath);

    switch ($mime) {
        case 'image/jpeg':
            $image = @imagecreatefromjpeg($imagePath);
            break;
        case 'image/png':
            $image = @imagecreatefrompng($imagePath);
            break;
        default:
            return null;
    }

    if (!$image) return null;

    imagewebp($image, $newPath, 80);
    imagedestroy($image);
    unlink($imagePath);

    return $newPath;
}


/**
 * Difference between two associative arrays by key
 * @param array $first
 * @param array $second
 * @param string $matchF
 * @param string $matchS
 * @return array
 */
function diff_array( $first, $second, $matchF, $matchS ): array {
    return array_filter($first, function($itemF) use ($second, $matchF, $matchS) {
        foreach ($second as $itemS) {
            if ($itemF[$matchF] == $itemS[$matchS]) return false;
        }
        return true;
    });
}

/**
 * Redirect with localStorage cleanup
 * @param string $dir
 */
function print_pos( $dir ): void {
    $url = Rout::ctrRout();
    echo "<script>localStorage.clear(); location.href = '{$url}{$dir}';</script>";
}

/**
 * Convert a decimal number into its equivalent text in Colombian Pesos.
 *
 * Converts numbers into words, handling thousands, millions, and cents properly.
 * For example: 15400.50 → "Fifteen thousand four hundred pesos with fifty cents".
 *
 * @param float $numero The number to convert (e.g., 123456.78)
 * @return string The number expressed in words (e.g., "One hundred twenty-three thousand four hundred fifty-six pesos with seventy-eight cents")
 */
function valuesInLetters( float $numero ): string {
    $unidades = ['', 'uno', 'dos', 'tres', 'cuatro', 'cinco', 'seis', 'siete', 'ocho', 'nueve'];
    $decenas = ['', 'diez', 'veinte', 'treinta', 'cuarenta', 'cincuenta', 'sesenta', 'setenta', 'ochenta', 'noventa'];
    $centenas = ['', 'ciento', 'doscientos', 'trescientos', 'cuatrocientos', 'quinientos', 'seiscientos', 'setecientos', 'ochocientos', 'novecientos'];
    $especiales = [10 => 'diez', 11 => 'once', 12 => 'doce', 13 => 'trece', 14 => 'catorce', 15 => 'quince',
                   16 => 'dieciséis', 17 => 'diecisiete', 18 => 'dieciocho', 19 => 'diecinueve'];

    $numero = number_format($numero, 2, '.', '');
    [$entero, $decimal] = explode('.', $numero);
    $entero = (int) $entero;
    $decimal = (int) $decimal;

    $convertir = function(int $n) use (&$convertir, $unidades, $decenas, $centenas, $especiales): string
    {
        if ($n === 0) return 'cero';
        if ($n < 10) return $unidades[$n];
        if ($n < 20) return $especiales[$n] ?? '';
        if ($n < 100) {
            $d = intdiv($n, 10); $u = $n % 10;
            return $decenas[$d] . ($u ? ' y ' . $unidades[$u] : '');
        }
        if ($n === 100) return 'cien';
        if ($n < 1000) {
            $c = intdiv($n, 100); $r = $n % 100;
            return $centenas[$c] . ($r ? ' ' . $convertir($r) : '');
        }
        if ($n < 1_000_000) {
            $miles = intdiv($n, 1000); $r = $n % 1000;
            $texto = match($miles) {
                1 => 'mil',
                default => $convertir($miles) . ' mil'
            };
            return $texto . ($r ? ' ' . $convertir($r) : '');
        }
        if ($n < 1_000_000_000) {
            $millones = intdiv($n, 1_000_000); $r = $n % 1_000_000;
            $texto = $millones === 1 ? 'un millón' : $convertir($millones) . ' millones';
            return $texto . ($r ? ' ' . $convertir($r) : '');
        }
        return 'número demasiado grande';
    };

    $texto = ucfirst($convertir($entero)) . ' pesos';
    return $decimal > 0 ? $texto . ' con ' . $convertir($decimal) . ' centavos' : $texto;
}

/**
 * Truncate a decimal number to two decimal places without rounding.
 *
 * This function returns the given number truncated to two decimal places.
 * It handles both positive and negative numbers correctly, avoiding rounding.
 *
 * @param float $value The numeric value to truncate.
 * @return float The truncated value to two decimal places.
 */
function truncate( float $value ): float {
    $multiplied = $value * 100;
    $truncated = $value < 0 ? ceil($multiplied) : floor($multiplied);
    return $truncated / 100;
}


/**
 * Render a select field with optional icon, tooltip, and required class.
 *
 * @param string $name Name and ID of the select element.
 * @param array $data Data for the options.
 * @param string|null $filterValue Value to filter by (e.g., 'price_list').
 * @param string|null $filterField Field to filter by (e.g., 'type', 'status'), or null for no filter.
 * @param string $icon Icon class to use.
 * @param string $tooltip Tooltip text.
 * @param string $requiredClass CSS class to indicate if field is required.
 * @param string $valueField Field name to use for option values.
 * @param string $textField Field name to use for option display text.
 * @param string|null $selected Selected option value.
 * @return string HTML for the select field.
 */
function renderSelectField( array $config ): string {
    
    $icon           = $config['icon'] ?? '';
    $name           = $config['name'] ?? '';
    $class          = $config['class'] ?? '';
    $reqClass       = $config['reqClass'] ?? '';
    $tooltip        = $config['tooltip'] ?? '';
    
    $data           = $config['data'] ?? [];
    $filterField    = $config['filterField'] ?? null;
    $filterValue    = $config['filterValue'] ?? null;
    $valueField     = $config['valueField'] ?? 'code';
    $textField      = $config['textField'] ?? 'name';
    $selected       = $config['selected'] ?? '';
    
    $requiredIcon = $reqClass !== '' ? '<i class="fas fa-asterisk"></i>' : '';
    $optionsHtml = renderOptionsByType([ 'data'=>$data,'filterField'=>$filterField, 'filterValue'=>$filterValue, 'valueField'=>$valueField, 'textField'=>$textField, 'selected'=>$selected ]);
    $tooltipEscaped = htmlspecialchars($tooltip, ENT_QUOTES);

    return <<<HTML
    <div class="field mb-1"> $requiredIcon
        <select class="form-control text-capitalize $class $reqClass" id="$name" name="$name"> $optionsHtml </select>
        <i class="$icon" data-bs-toggle="tooltip" data-bs-placement="left" title="$tooltipEscaped"></i>
    </div>
    HTML;
}
/**
 * Render HTML <option> elements from an array of data.
 *
 * @param array $data Array of data items (associative arrays).
 * @param string|null $filterValue Optional value to filter by.
 * @param string|null $filterField Field name to filter on (e.g., 'type', 'status'), or null for no filter.
 * @param string $valueField Name of the field to use for option values. Default 'code'.
 * @param string $textField Name of the field to use for option text. Default 'name'.
 * @param string|null $selected Value to mark as selected.
 * @return string HTML string with <option> elements.
 */
function renderOptionsByType(array $config): string {
    $data        = $config['data'];
    $filterField = $config['filterField'];
    $filterValue = $config['filterValue'];
    $valueField  = $config['valueField'];
    $textField   = $config['textField'];
    $selected    = $config['selected'];
    $sort        = $config['sort'] ?? true;

    $filtered = array_filter($data, function($item) use ($filterValue, $filterField) {
        if ($filterValue === null || $filterField === null) return true;
        return isset($item[$filterField]) && $item[$filterField] == $filterValue;
    });

    if ($sort) {
        usort($filtered, function($a, $b) use ($valueField) {
            return strcmp(strtolower($a[$valueField] ?? ''), strtolower($b[$valueField] ?? ''));
        });
    }

    $html = '<option></option>';
    foreach ($filtered as $item) {
        $value = htmlspecialchars($item[$valueField] ?? '');
        $text = htmlspecialchars($item[$textField] ?? '');
        $isSelected = ($selected !== null && (string)$value === (string)$selected) ? ' selected' : '';
        $html .= '<option value="' . $value . '"' . $isSelected . '>' . $text . '</option>';
    }
    return $html;
}

/**
 * Render a text input field with optional mask, icon, and tooltip.
 * @param string    $name of the input.
 * @param string    $place holder of the input.
 * @param string    $icon of the input.
 * @param string    $mask if required for phone or numeric.
 * @param string    $reqClass required class if required.
 * @param string    $value for default.
 * @param string    $idr for send.
 * @param string    $tbl for send.
 * @param string    $class for send.
 * @param string    $field for send.
 * @return string   HTML for the input field.
 */
function renderInputField(array $config): string {

    $name       = $config['name'] ?? '';
    $place      = $config['place'] ?? '';
    $icon       = $config['icon'] ?? '';
    $class      = $config['class'] ?? '';
    $idr        = $config['idr'] ?? '';
    $tbl        = $config['tbl'] ?? '';
    $field      = $config['field'] ?? '';
    $value      = $config['value'] ?? '';
    $mask       = $config['mask'] ?? '';
    $reqClass   = $config['reqClass'] ?? '';
    $readonly   = $config['readonly'] ?? false;

    $requiredIcon = $reqClass !== '' ? '<i class="fas fa-asterisk me-1 text-danger"></i>' : '';
    $classes = trim("form-control $reqClass" . ($mask !== '' ? ' inputmask' : ''));
    $maskAttr = $mask !== '' ? " data-inputmask=\"'mask': ['$mask']\"" : '';
    $read = $readonly === true ? ' readonly' : '';

    return <<<HTML
    <div class="field mb-1"> $requiredIcon
        <input type="text" class="$classes $class" id="$name" name="$name" idr="$idr" tbl="$tbl" field="$field" value="$value" placeholder="$place" $maskAttr $read />
        <i class="$icon" data-bs-toggle="tooltip" data-bs-placement="left" title="$place"></i>
    </div>
    HTML;

}
/**
 * Render a text textarea field with optional icon, and tooltip.
 *
 
 * @param string $name          Name of the input element.
 * @param string $place   Placeholder text and tooltip content.
 * @param string $icon          Icon class (e.g. 'fas fa-hashtag').
 * @param string $reqClass      CSS class to indicate if field is required (optional).
 * @param string $value         if it has default value it goes here.
 * @param string $idr           idr of the input element.
 * @param string $tbl           tbl of the input element.
 * @param string $field         field of the input element.
 * @param int    $rows          rous of the input element.
 * @return string               HTML for the textarea field.
 */
function renderTextareaField(array $config): string {

    $name = $config['name'] ?? '';
    $place = $config['place'] ?? '';
    $icon = $config['icon'] ?? '';
    $reqClass = $config['reqClass'] ?? '';
    $value = $config['value'] ?? '';
    $idr = $config['idr'] ?? '';
    $tbl = $config['tbl'] ?? '';
    $field = $config['field'] ?? '';
    $rows = $config['rows'] ?? '';

    $requiredIcon = $reqClass !== '' ? '<i class="fas fa-asterisk me-1 text-danger"></i>' : '';
    $text = is_string($value) && trim($value) !== '' ? htmlspecialchars($value, ENT_QUOTES, 'UTF-8') : '';
    return <<<HTML
    <div class="field mb-1">{$requiredIcon}
        <textarea class="form-control {$reqClass}" id="{$name}" name="{$name}" rows="{$rows}" placeholder="{$place}" tbl="$tbl" field="$field" idr="$idr">{$text}</textarea>
        <i class="{$icon}" data-bs-toggle="tooltip" data-bs-placement="left" title="{$place}"></i>
    </div>
    HTML;
    
}

/**
 * Renders an HTML form group containing:
 * - a <select> input for country/area codes (indicatives),
 * - a masked <input> for the phone number,
 * - and hidden input + icons for validation and tooltip.
 *
 * The <select> options are generated using the existing `renderOptionsByType()` function.
 *
 * @param string $name              ID attribute for the <select> element (default: 'indicative').
 * @param array  $data              Array of associative data to populate <option> elements.
 * @param string $inputId           ID attribute for the phone number input (default: 'phone').
 * @param string $placeholder       Placeholder text for the phone number input (default: 'Celular').
 * @param string $mask              Input mask for the phone number (default: '999 999 9999').
 * @param string $requiredClass     Additional CSS class, often used for validations (default: 'cusR').
 *
 * @return string                   The generated HTML markup.
 */
function renderPhoneField( string $name, array $data, string $inputId, string $placeholder, string $mask, string $requiredClass ): string {
    $selectOptions = renderOptionsByType($data, 'indicative', 'type', 'code', 'name', '');
    $requiredIcon = $requiredClass !== '' ? '<i class="fas fa-asterisk me-1 text-danger"></i>' : '';
    $placeholderEscaped = htmlspecialchars($placeholder, ENT_QUOTES);

    return <<<HTML
    <div class="field mb-1">
    $requiredIcon
    <select class="form-control $requiredClass" id="$name" name="$name">$selectOptions</select>
    <input type="text" class="form-control text-capitalize inputmask $requiredClass" id="$inputId" name="$inputId" placeholder="$placeholderEscaped" data-inputmask="'mask': ['$mask']" />
    <i class="thin fas fa-mobile-alt" data-bs-toggle="tooltip" data-bs-placement="left" title="$placeholderEscaped"></i>
    </div>
    HTML;
}
/**
 * Generates HTML <option> elements for a product <select> dropdown.
 *
 * For each product in the given list, it fetches additional reference data from
 * the 'references' table based on the product's `idr` field, calculates tax-adjusted
 * prices, and builds the complete <option> HTML tag with relevant attributes.
 *
 * @param array $products An array of products, each with reference ID (`idr`), code, stock, etc.
 * @param array $client An associative array containing client data including selected price list.
 * @return string The HTML string containing all <option> elements to be rendered inside a <select>.
 */
function renderProductOptions( array $products, array $client ): string {
    $options = "<option></option>\n";

    foreach ($products as $row) {
        $list = ControllerGeneral::ctrRecord('single', 'references', ['id' => $row['idr']]);
        if (!$list) continue;

        $priceKey = 'list' . $client['price_list'];
        $rawPrice = $list[$priceKey] ?? 0;

        $taxMultiplier = 1 + ($list['tax'] + $list['other_tax']);
        $realPrice = round($rawPrice / $taxMultiplier, 2);

        $productName = htmlspecialchars($row['product']);
        
        $option = <<<HTML
            <option idr="{$list['id']}" ref="{$row['code']}" pro="{$productName}" rpr="{$realPrice}" pri="{$rawPrice}" tax="{$list['tax']}" ota="{$list['other_tax']}" ida="{$list['id_alegra']}" sto="{$row['stock']}" dto="{$row['dto']}" cad="{$row['can']}" >
                {$productName} ({$row['stock']})
            </option>
            HTML;

        $options .= $option . "\n";
    }

    return $options;
}


/**
 * Generate a dynamic HTML table using heredoc syntax.
 *
 * @param array $tableData Associative array containing:
 *      - 'header' => array List of column names.
 *      - 'data' => array[] List of rows (each row is an associative array matching the 'header' keys).
 * @param string $tableId The HTML ID attribute for the table element.
 * @param string $table The table name.
 * @param bool $showActions Whether to include an additional "Actions" column with action buttons.
 *
 * @return string The complete HTML markup for the generated table.
 */
function renderDynamicTable(string $table, array $tableData, string $tableId, bool $showActions = true): string {
    $headers = $tableData['header'] ?? [];
    $data = $tableData['data'] ?? [];

    if (!empty($headers)) {
        $headers = array_filter($headers, fn($h) => $h !== 'status' && $h !== 'id');
    }

    $thead = '';
    foreach ($headers as $header) {
        $thead .= '<th>' . ucfirst(str_replace('_', ' ', $header)) . '</th>';
    }
    if ($showActions) {
        $thead .= '<th>Acciones</th>';
    }

    $tbody = '';
    foreach ($data as $row) {
        $tbody .= '<tr>';
        foreach ($headers as $header) {
            $value = htmlspecialchars((string)($row[$header] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            $tbody .= "<td>{$value}</td>";
        }

        if ($showActions) {
            $id = $row['id'] ?? 0;
            $status = (int)($row['status'] ?? 0);

            $statusClass = $status === 1 ? 'btn-outline-success' : 'btn-outline-danger';
            $statusIcon = $status === 1 ? 'fa-toggle-on' : 'fa-toggle-off';
            $newSta = $status === 1 ? 0 : 1;

            $tbody .= <<<HTML
            <td>
                <div class="btn-group" role="group">
                    <button class="btn btn-sm btn-outline-warning btnEdit" idr="{$id}" data-bs-toggle="tooltip" data-bs-placement="left" title="Modificar" ><i class="fa fa-edit"></i></button>
                    <button class="btn btn-sm {$statusClass} btnSta" idr="{$id}" sta="{$newSta}" tbl="{$table}" data-bs-toggle="tooltip" data-bs-placement="left" title="Cambiar estado" >
                        <i class="fa {$statusIcon}"></i>
                    </button>
                </div>
            </td>
            HTML;
        }

        $tbody .= '</tr>';
    }

    return <<<HTML
    <table id="{$tableId}" class="table table-sm text-sm w-100">
        <thead><tr>{$thead}</tr></thead>
        <tbody>{$tbody}</tbody>
    </table>
    HTML;
}





/**
 * Render a text input field floating.
 *
 * @param string $name      Name of the input element.
 * @param string $rows      Row bootstrap.
 * @param string $value     Value input.
 * @param string $label     label use.
 * @param string $reqClass  required class use.
 * @param string $class     class use.
 * @return string           HTML for the input field floating.
 */
function renderInputFieldFloating( array $config ): string {
    $name       = $config['name'] ?? '';
    $rows       = $config['rows'] ?? '';
    $value      = $config['value'] ?? '';
    $label      = $config['label'] ?? '';
    $reqClass   = $config['reqClass'] ?? '';
    $class      = $config['class'] ?? '';
    
    return <<<HTML
    <div class="col-md-{$rows}">
        <div class="form-floating">
            <input type="text" class="form-control text-center {$reqClass} {$class}" id="{$name}" name="{$name}" value="{$value}" placeholder="">
            <label for="product">{$label}</label>
        </div>
    </div>
    HTML;
}
/**
 * Render a text input field floating.
 *
 * @param string $name         Name of the input element.
 * @param string $row          Row bootstrap.
 * @param string $value        Value input.
 * @param string $rows         Rows textarea.
 * @param string $label        label use.
 * @return string              HTML for the input field floating.
 */
function renderTextareaFieldFloating(string $name, int $row, string $value, int $rows, string $label, string $required=''): string {
    return <<<HTML
    <div class="col-md-{$row}">
        <div class="form-floating">
            <textarea class="form-control border-corporate-focus h-100 {$required}" id="{$name}" name="{$name}"
                rows="{$rows}" placeholder="">{$value}</textarea>
            <label for="description">{$label}</label>
        </div>
    </div>
    HTML;
}

/**
 * Render a select floating field with optional icon, tooltip, and required class.
 *
 * @param string        $lable Name of the label.
 * @param int           $rows grid row bootstrap.
 * @param string        $name Name and ID of the select element.
 * @param string        $requiredClass CSS class to indicate if field is required.
 * @param array         $data Data for the options.
 * @param string|null   $filterField Field to filter by (e.g., 'type', 'status'), or null for no filter.
 * @param string|null   $filterValue Value to filter by (e.g., 'price_list').
 * @param string        $valueField Field name to use for option values.
 * @param string        $textField Field name to use for option display text.
 * @param string|null   $selected Selected option value.
 * @return string       HTML for the select field.
 */
function renderSelectFieldFloating( array $config ): string {

    $label          = $config['label'] ?? '';
    $rows           = $config['rows'] ?? '';
    $icon           = $config['icon'] ?? '';
    $iconClass      = $config['iconClass'] ?? '';
    $name           = $config['name'] ?? '';
    $requiredClass  = $config['requiredClass'] ?? '';
    
    $data           = $config['data'] ?? [];
    $filterField    = $config['filterField'] ?? null;
    $filterValue    = $config['filterValue'] ?? null;
    $valueField     = $config['valueField'] ?? 'code';
    $textField      = $config['textField'] ?? 'name';
    $selected       = $config['selected'] ?? '';

    $btn = $icon !== '' ? "<i class=\"$icon floating-icon\" id=\"$iconClass\"></i>" : '';
    
    $optionsHtml = renderOptionsByType([ 'data'=>$data,'filterField'=>$filterField, 'filterValue'=>$filterValue, 'valueField'=>$valueField, 'textField'=>$textField, 'selected'=>$selected ]);

    return <<<HTML
    <div class="col-md-{$rows} position-relative">{$btn}
        <div class="form-floating">
            <select class="form-control text-capitalize $requiredClass" id="$name" name="$name"> $optionsHtml </select>
            <label for="description">{$label}</label>
        </div>
    </div>
    HTML;
}




/**
 * Validate the images that are registered in the database with the folder.
 *
 * @param array     $imageArray Name of the label.
 * @param string    $basePath Name and ID of the select element.
 * @return array    Images available.
 */
function getValidImages(array $imageArray, string $basePath = ''): array {
    $valid = [];
    $projectRoot = dirname($basePath, 2);
    foreach ($imageArray as $item) {
        $img = $item['img'] ?? '';
        $relativePath = ltrim(preg_replace('#^\.\./#', '', $img), '/');
        $fullPath = $projectRoot . '/' . $relativePath;
        if (!empty($relativePath) && file_exists($fullPath) && is_file($fullPath)) {
            $valid[] = $relativePath;
        }
    }
    return $valid;
}

/**
 * Convert a value to a human-readable format based on the standard unit.
 *
 * @param float  $value The numeric value to convert.
 * @param string $standard The standard unit (e.g., 'cm', 'g', 'ml', 'und').
 * @return string A formatted string representing the converted value.
 */
function converterMeasure(float $value, string $standard): string {
    $standard = strtolower(trim($standard));
    $conversions = [
        'cm'  => [ ['mt', 100], ['cm', 1], ['mm', 0.1] ],
        'g'   => [ ['kg', 1000], ['lb', 453.59237], ['g', 1] ],
        'ml'  => [ ['gal', 3785.41], ['lt', 1000], ['ml', 1] ],
        'und' => [ ['und', 1] ]
    ];

    if (!isset($conversions[$standard])) return "Unidad no soportada";

    $result = [];
    foreach ($conversions[$standard] as [$unit, $factor]) {
        $qty = $factor >= 1 ? (int)($value / $factor) : (int)round($value / $factor);
        $value -= $qty * $factor;
        $result[] = "{$qty}<small>{$unit}</small> ";
        if ($factor < 1) break;
    }
    return implode(' ', $result);
}




