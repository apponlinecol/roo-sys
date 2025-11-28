<?php
class ControllerUsers
{
    static public function entry(): void
    {
        if( isset( $_POST['username'] ) ){
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') { alert('Error', 'Método de solicitud no permitido.', 'error'); return; }

            $username = trim($_POST['username'] ?? ''); $password = $_POST['password'] ?? '';

            if ($username === '' || $password === '') { alert('Datos incompletos', 'Debe ingresar usuario y contraseña.', 'info'); return; }

            $data = ModelsGeneral::mdlRecord('single', 'users', ['username' => $username]);

            if (empty($data)) { alert('Usuario no encontrado', 'El usuario no existe. Inténtelo de nuevo.', 'warning'); return; }
            if (!password_verify($password, $data['password'])) { alert('Contraseña incorrecta', 'Ingrese nuevamente su contraseña o utilice “¿Olvidó su contraseña?”.', 'error'); return; }
            if ((int)$data['status'] !== 1) { alert('Usuario bloqueado', 'Su usuario está bloqueado. Comuníquese con su jefe directo.', 'info'); return; }

            ModelsGeneral::mdlUpdateRow('users', [ 'last_login' => current_date('date_time'), 'id' => $data['id'] ]);

            $_SESSION['start_session'] = 'ok';
            $_SESSION['id'] = $data['id'];
            $_SESSION['role'] = $data['role'];

            $redirect = match ((int)$data['role']) {
                1,2     => 'dashboard/' . current_date('date'),
                3,4     => 'commercial/sell',
                5       => 'inventories/storage',
                6,7,8   => 'inventories/productions',
                9       => 'commercial/sales/0',
                default => 'home'
            };

            echo "<script>window.location = '$redirect';</script>";
        }
    }
    static public function updatePass(): void
    {
        if( isset( $_POST['passwordOld'] ) ){
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') { alert('Error', 'Método de solicitud no permitido.', 'error'); return; }

            $idUser = $_POST['idUser'] ?? null;
            $passwordOld = trim($_POST['passwordOld'] ?? '');
            $password1 = trim($_POST['password1'] ?? '');
            $password2 = trim($_POST['password2'] ?? '');

            if (!$idUser || $passwordOld === '' || $password1 === '' || $password2 === '') { alert('Datos incompletos', 'Debe ingresar su contraseña actual, la nueva y repetirla.', 'info'); return; }

            $data = ModelsGeneral::mdlRecord('single', 'users', ['id' => $idUser]);

            if (empty($data) || !password_verify($passwordOld, $data['password'])) { alert('Contraseña actual incorrecta', 'Debe ingresar su contraseña actual correctamente.', 'warning'); return; }

            if ($password1 !== $password2) { alert('Las contraseñas no coinciden', 'La nueva y repetir contraseña deben ser iguales.', 'error'); return; }

            $update = ModelsGeneral::mdlUpdateRow('users', [ 'id' => $data['id'], 'password' => password_hash($password1, PASSWORD_DEFAULT) ]);

            alert(  
                $update && is_numeric($update) ? '¡Cambio realizado con éxito!' : '¡Ocurrió un error!',
                $update && is_numeric($update)
                    ? 'Su nueva contraseña está activa en el sistema.'
                    : 'Intente de nuevo o comuníquese con el administrador.',
                $update && is_numeric($update) ? 'success' : 'error'
            );
        }
    }
}