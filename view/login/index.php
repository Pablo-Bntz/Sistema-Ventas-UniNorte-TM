<?php
require_once("../../config/conexion.php");
require_once("../../config/seguridad.php");

// Si ya inició sesión, ir directo al Dashboard
if (usuario_logueado()) {
    header("Location: ../HOME/index.php");
    exit();
}
$instalacion = modo_instalacion();
$titulo_pagina = "Iniciar Sesión";
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <?php require_once("../html/MainHead.php"); ?>
</head>
<body>

  <!-- Página de Login del template BRACKET (signin-simple) -->
  <div class="d-flex align-items-center justify-content-center bg-br-primary ht-100v">

    <div class="login-wrapper wd-300 wd-xs-400 pd-25 pd-xs-40 bg-white rounded shadow-base">
      <div class="signin-logo tx-center tx-28 tx-bold tx-inverse">
        <i class="fa fa-shopping-cart tx-primary d-block tx-40 mg-b-10"></i>
        <span class="tx-normal">[</span> Sistema de Ventas <span class="tx-normal">]</span>
      </div>
      <div class="tx-center mg-b-40">Inicio de Sesión</div>

      <form id="login_form" method="post" autocomplete="off" novalidate>
        <div class="form-group">
          <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-user tx-16 lh-0 op-6"></i></span>
            <input type="text" id="usu_sesion" name="usu_sesion" class="form-control" placeholder="Usuario (Nombre de sesión)">
          </div>
        </div>
        <div class="form-group">
          <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-lock tx-16 lh-0 op-6"></i></span>
            <input type="password" id="usu_clave" name="usu_clave" class="form-control" placeholder="Contraseña">
            <span class="input-group-btn">
              <button class="btn bd bg-white tx-gray-600" type="button" id="btnVerClave" title="Mostrar/ocultar"><i class="fa fa-eye"></i></button>
            </span>
          </div>
        </div>
        <button type="submit" id="btnIngresar" class="btn btn-info btn-block"><i class="fa fa-sign-in mg-r-5"></i> Iniciar Sesión</button>
      </form>

      <?php if ($instalacion) { ?>
      <div class="alert alert-warning mg-t-30 mg-b-0 tx-12">
        No hay usuarios activos registrados.
        <a href="../MntUsuario/index.php" class="tx-semibold">Registrar el primer usuario</a>
      </div>
      <?php } ?>

      <div class="mg-t-40 tx-center tx-12 tx-gray-500">UniNorte &middot; Programación IV</div>
    </div>
  </div>

  <script src="../../public/lib/jquery/jquery.js"></script>
  <script src="../../public/lib/popper.js/popper.js"></script>
  <script src="../../public/lib/bootstrap/bootstrap.js"></script>
  <script src="../../public/lib/sweetalert2/sweetalert2.all.min.js"></script>
  <script src="login.js"></script>
</body>
</html>
