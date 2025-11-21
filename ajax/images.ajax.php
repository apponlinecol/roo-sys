<?php
require_once '../assets/vendor/autoload.php';

use Dotenv\Dotenv;
$dotenv = Dotenv::createImmutable(__DIR__.'/../');
$dotenv->load();

require_once '../controller/general.controller.php';
require_once '../helpers/general.helper.php';
require_once '../model/general.model.php';
require_once '../model/routes.php';

class AjaxImages{

    public $type, $id, $route, $images, $name, $table, $set, $file, $field, $text, $value ;

    public function AjaxLoadImage() {
        $directory = '../'.$this->route;      $file = $this->images;      $info_img = [];         $initial_preview = [];      $base_url = Rout::ctrRout();

        if (!file_exists($directory)) { mkdir($directory, 0777, true); }

        foreach ($file['name'] as $i => $name_file) {
            $name_file = $file['name'][$i] ?? null;
            $name_temp = $file['tmp_name'][$i] ?? null;

            if ($name_file && $name_temp) {
                $clean_name = str_replace('-', '', clean_name_file($name_file));
                $file_path = strtolower($directory.$clean_name);

                move_uploaded_file($name_temp, $file_path);

                $type = strtolower(pathinfo($name_file, PATHINFO_EXTENSION));
                $url_img = in_array($type, ['gif', 'png', 'webp']) ? $file_path : convertImageToWebP($file_path);

                $url_relative = str_replace('../', '', $url_img);
                $full_url = $base_url.$url_relative;

                $name = basename($url_img);
                $initial_preview[] = $full_url;

                $info_img[] = [ 'caption' => $name, 'height' => '120px', 'url' => $base_url.'ajax/images.ajax.php', 'key' => $name, 'route' => str_replace('../', '', $directory), 'remove' => 'delete' ];
            }
        }

        $scanned_directory = scandir($directory);
        $scan = clean_scanned(json_encode($scanned_directory), $directory);

        ControllerGeneral::ctrUpdateRow($this->table, ['id' => $this->id, $this->set => $scan]);

        echo json_encode([ 'initialPreview' => $initial_preview, 'initialPreviewConfig' => $info_img, 'append' => true ]);
    }

    public function AjaxDeleteImage() {
        $directory = '../'.$this->route;      $file_path = rtrim($directory, '/') . '/' . basename($this->name);      $data = [];
        if (file_exists($file_path) && is_file($file_path)) {
            if (unlink($file_path)) {
                if ( $this->set !== 'measure' ) {
                    $scanned_directory = scandir($directory);
                    $scan = clean_scanned(json_encode($scanned_directory), $directory);
                    ControllerGeneral::ctrUpdateRow($this->table, [ 'id' => $this->id, $this->set => $scan ]);
                }
                $data = ['status' => 'success', 'message' => 'Imagen eliminada correctamente'];
            } else {
                $data = ['status' => 'error', 'message' => 'No se pudo eliminar el archivo'];
            }
        } else {
            $data = ['status' => 'error', 'message' => 'Archivo no encontrado'];
        }
        echo json_encode($data);
    }

    public function AjaxOnlyImage(): void {
        $directory = '../' . $this->route;
        $file = $this->file;

        if (!is_dir($directory)) { mkdir($directory, 0777, true); }

        $info = ControllerGeneral::ctrRecord('single', $this->table, ['id' => $this->id]);

        $previous = $info[$this->field] ?? null;
        if ($previous && file_exists($previous)) { unlink($previous); }

        $name_file = $file['name'] ?? null;
        $name_temp = $file['tmp_name'] ?? null;

        if (!$name_file || !$name_temp) { echo 'Archivo no válido'; return; }

        $clean_name = strtolower(str_replace('-', '', clean_name_file($name_file)));
        $file_path = $directory . $clean_name;

        if (!move_uploaded_file($name_temp, $file_path)) { echo 'Error al mover archivo'; return; }

        $extension = strtolower(pathinfo($name_file, PATHINFO_EXTENSION));
        $isImage = in_array($extension, ['gif', 'png', 'webp']);

        $url_img = ($this->table !== 'emails_sending')
            ? ($isImage ? $file_path : convertImageToWebP($file_path))
            : $file_path;

        echo ControllerGeneral::ctrUpdateRow($this->table, [ 'id' => $this->id, $this->field => $url_img ]);
    }

    public function AjaxFeaturesImage() {
        $reply = ControllerGeneral::ctrUpdateRow('references', ['id'=>$this->id, 'set'=>$this->field ]);
        echo $reply;
    }

    public function AjaxImagesText(): void {
        $directory = '../' . $this->route;
        $file = $this->file;

        if (!is_dir($directory)) { mkdir($directory, 0777, true); }

        $info = ControllerGeneral::ctrRecord('single', $this->table, ['id' => $this->id]);
        $previousData = !empty($info[$this->field]) ? json_decode($info[$this->field], true) : [];

        $name_file = $file['name'] ?? null;
        $name_temp = $file['tmp_name'] ?? null;
        if (!$name_file || !$name_temp) { echo 'Archivo no válido'; return; }

        $clean_name = strtolower(str_replace('-', '', clean_name_file($name_file)));
        $file_path = rtrim($directory, '/') . '/' . $clean_name;

        if (!move_uploaded_file($name_temp, $file_path)) { echo 'Error al mover archivo'; return; }

        $extension = strtolower(pathinfo($name_file, PATHINFO_EXTENSION));
        if ($extension !== 'gif' && $extension !== 'webp') { $converted = convertImageToWebP($file_path); if ($converted) $file_path = $converted; }

        $relative_path = str_replace('../', '', (string)$file_path);

        $nextId = 1;
        if (!empty($previousData)) { $maxId = max(array_column($previousData, 'id')); $nextId = $maxId + 1; }

        $newEntry = [ 'id' => $nextId, 'name' => $this->text, 'img' => $relative_path ];

        $updatedData = array_merge($previousData, [$newEntry]);

        $jsonValue = json_encode($updatedData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        $response = ControllerGeneral::ctrUpdateRow($this->table, [ 'id' => $this->id, $this->field => $jsonValue ]);

        echo $response;
    }

    public function AjaxUpdateImageText(): void {
        $directory = '../' . $this->route;
        $file = $this->file;
        $imageId = (int)$this->value;

        if (!is_dir($directory)) { mkdir($directory, 0777, true); }

        $info = ControllerGeneral::ctrRecord('single', $this->table, ['id' => $this->id]);
        $previousData = !empty($info[$this->field]) ? json_decode($info[$this->field], true) : [];

        if (empty($previousData)) { echo 'No hay imágenes registradas'; return; }

        $index = array_search($imageId, array_column($previousData, 'id'));
        if ($index === false) { echo 'ID de imagen no encontrado'; return; }

        $name_file = $file['name'] ?? null;
        $name_temp = $file['tmp_name'] ?? null;
        if (!$name_file || !$name_temp) { echo 'Archivo no válido'; return; }

        $clean_name = strtolower(str_replace('-', '', clean_name_file($name_file)));
        $file_path = rtrim($directory, '/') . '/' . $clean_name;

        if (!move_uploaded_file($name_temp, $file_path)) { echo 'Error al mover archivo'; return; }

        $extension = strtolower(pathinfo($name_file, PATHINFO_EXTENSION));
        if ($extension !== 'gif' && $extension !== 'webp') {
            $converted = convertImageToWebP($file_path);
            if ($converted) $file_path = $converted;
        }

        $relative_path = str_replace('../', '', (string)$file_path);

        $previousData[$index]['img'] = $relative_path;
        $previousData[$index]['name'] = $this->text ?? $previousData[$index]['name'];

        $jsonValue = json_encode($previousData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        $response = ControllerGeneral::ctrUpdateRow($this->table, [ 'id' => $this->id, $this->field => $jsonValue ]);

        echo $response;
    }


}




if( isset( $_POST['load'] ) ){
    $img = new AjaxImages();
    $img -> id = $_POST['id'];
    $img -> route = $_POST['route'];
    $img -> images = $_FILES['images'];
    $img -> table = $_POST['direction'];
    $img -> set = $_POST['set'];
    $img -> AjaxLoadImage();
}
if( isset( $_POST['remove'] ) ){
    $img = new AjaxImages();
    $img -> id = $_POST['remove'];
    $img -> name = $_POST['key'];
    $img -> route = $_POST['route'];
    $img -> table = $_POST['site'];
    $img -> set = $_POST['set'];
    $img -> AjaxDeleteImage();
}
if( isset( $_POST['only'] ) ){
    $img = new AjaxImages();
    $img -> id = $_POST['only'];
    $img -> table = $_POST['direction'];
    $img -> route = $_POST['url'];
    $img -> file = $_FILES['file'];
    $img -> field = $_POST['field'];
    $img -> AjaxOnlyImage();
}
if( isset( $_POST['features'])){
    $img = new AjaxImages();
    $img -> id = $_POST['features'];
    $img -> field = $_POST['img'];
    $img -> AjaxFeaturesImage();
}
if( isset( $_POST['imgtxt'] ) ){
    $img = new AjaxImages();
    $img -> id = $_POST['imgtxt'];
    $img -> table = $_POST['direction'];
    $img -> route = $_POST['url'];
    $img -> file = $_FILES['file'];
    $img -> field = $_POST['field'];
    $img -> text = $_POST['text'];
    $img -> AjaxImagesText();
}
if( isset( $_POST['imgtxtupd'] ) ){
    $img = new AjaxImages();
    $img -> id = $_POST['imgtxtupd'];
    $img -> value = $_POST['idima'];
    $img -> table = $_POST['direction'];
    $img -> route = $_POST['url'];
    $img -> file = $_FILES['file'];
    $img -> field = $_POST['field'];
    $img -> AjaxUpdateImageText();
}