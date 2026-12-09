<?php
require_once("../../config/conexion.php");
require_once("../../config/seguridad.php");
// Requiere sesión. Única excepción: si no existe ningún usuario activo se
// permite registrar el primero (modo instalación).
$instalacion = proteger_vista(true);
$titulo_pagina = "Usuarios";
$menu_activo = "usuarios";
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <?php require_once("../html/MainHead.php"); ?>
</head>
<body>
  <?php require_once("../html/MainLeftPanel.php"); ?>
  <?php require_once("../html/MainHeader.php"); ?>

  <!-- ########## START: MAIN PANEL ########## -->
  <div class="br-mainpanel">
    <div class="br-pageheader pd-y-15 pd-l-20">
      <nav class="breadcrumb pd-0 mg-0 tx-12">
        <a class="breadcrumb-item" href="../HOME/index.php">Mantenimiento</a>
        <span class="breadcrumb-item active">Usuarios</span>
      </nav>
    </div>

    <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
      <h4 class="tx-gray-800 mg-b-5">Usuarios</h4>
      <p class="mg-b-0">Registro, edición, búsqueda y eliminación de usuarios del sistema.</p>
    </div>

    <div class="br-pagebody">

      <?php if ($instalacion) { ?>
      <div class="alert alert-info mg-b-20" role="alert">
        <div class="d-flex align-items-center">
          <i class="icon ion-ios-information alert-icon tx-32 mg-t-5 mg-xs-t-0"></i>
          <div>
            <h5 class="mg-b-2">Configuración inicial</h5>
            <p class="mg-b-0 tx-xs op-8">No existen usuarios activos. Registre el primer usuario con el botón <b>Nuevo Registro</b> y luego inicie sesión con esas credenciales.</p>
          </div>
        </div>
      </div>
      <?php } ?>

      <div class="br-section-wrapper">
        <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-15">Mantenimiento de Usuarios</h6>

        <div class="d-flex flex-wrap align-items-center justify-content-between mg-b-15">
          <button id="btnNuevo" type="button" class="btn btn-primary mg-b-10"><i class="fa fa-plus mg-r-5"></i> Nuevo Registro</button>
          <div class="d-flex align-items-center mg-b-10">
            <label for="txtBuscar" class="mg-b-0 mg-r-10 tx-medium">Buscar:</label>
            <input type="text" id="txtBuscar" class="form-control wd-250" placeholder="Ingrese nombre o sesión..." autocomplete="off">
          </div>
        </div>

        <div class="table-wrapper">
          <table id="usuario_data" class="table display responsive nowrap" style="width:100%">
            <thead>
              <tr>
                <th class="wd-5p">#</th>
                <th class="wd-20p">Nombre</th>
                <th class="wd-15p">Usuario (Sesión)</th>
                <th class="wd-15p">Fecha de creación</th>
                <th class="wd-15p">Fecha de modificación</th>
                <th class="wd-10p">Estado</th>
                <th class="wd-10p">Acciones</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>
      </div>
    </div>

    <footer class="br-footer">
      <div class="footer-left"><div>Sistema de Ventas &copy; <?php echo date("Y"); ?> - UniNorte</div></div>
    </footer>
  </div>
  <!-- ########## END: MAIN PANEL ########## -->

  <?php require_once("modalmantenimiento.php"); ?>
  <?php require_once("../html/MainJs.php"); ?>
  <script>var MODO_INSTALACION = <?php echo $instalacion ? "true" : "false"; ?>;</script>
  <script src="mntusuario.js"></script>
</body>
</html>
