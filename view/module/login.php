<?php  $system_name = []; $system_name = explode(" ", $template["system_name"]); ?>

<style>
    .login-box, .login-card-body, input.form-control:focus{ border-color:<?=$color?>; box-shadow: 0 0 5px <?=$color?>; }
    .login-title, .input-icon, i.thin, i.fat{ color:<?=$color?>; }
    .input-icon i.thin, .input-icon i.fat { color:<?=$color?>; }
    a, a:hover { color:<?=$color?>; }
</style>

<div id="body_login">
    <div class="login-box">
        <div class="card">
            <div class="card-body login-card-body ">
                <div class="login-title text-center mt-3 mb-4 "><?=$template["system_name"]?> </div>
                <form id="formLogin" method="post" autocomplete="off" class="form-box">
                    <?php $login = new ControllerUsers(); $login -> entry(); ?>
                    <div class="input-icon m-2">
                        <input class="form-control" name="username" placeholder="Usuario" autofocus />
                        <i class="thin fas fa-user-circle" data-bs-toggle="tooltip" data-bs-placement="left" title="Usuario" ></i>
                    </div>
                    <div class="input-icon m-2">
                        <input class="form-control" type="password" id="password" name="password" placeholder="Contraseña" />
                        <i class="thin fas fa-eye pass" data-bs-toggle="tooltip" data-bs-placement="left" title="Contraseña" ></i>
                    </div>
                    <div class="text-center">
                        <button class="btn btn-corporate btn-sm mt-3" type="submit">Iniciar sesión</button>
                    </div>
                    <div class="text-center pt-3">
                        <a href="#" class="h7" data-bs-toggle="modal" data-bs-target="#recover" >¿Olvidó su contraseña?</a><br>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="recover">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">

            <div class="modal-header bg-color text-white p-2">
                <h6 class="modal-title ">Recuperar contraseña</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" id="btnNC"></button>
            </div>

            <div class="modal-body">
                    <form id="form_recovery" method="post" autocomplete="off">
                        <div class="input-icon mb-1"> <i class="fat far fa-envelope" data-bs-toggle="tooltip" data-bs-placement="left" title="Correo registrado" ></i>
                            <input class="form-control" name="mail_recovery" type="text" placeholder="Correo registrado..." autofocus>
                        </div>
                        <div class="input-icon mb-3"> <i class="thin far fa-user" data-bs-toggle="tooltip" data-bs-placement="left" title="Usuario" ></i>
                            <input class="form-control" name="username_recovery" type="text" placeholder="Usuario..." autofocus>
                        </div>
                        <div class="d-flex ">
                            <button class="btn btn-color btn-sm ms-auto" id="btnSave" type="button">Recuperar</button>
                        </div>
                    </form>
            </div>


        </div>
    </div>
</div>