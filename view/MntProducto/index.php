<?php
require_once("../../config/conexion.php");
require_once("../../config/seguridad.php");
proteger_vista();
$titulo_pagina = "Productos";
$menu_activo = "productos";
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
        <span class="breadcrumb-item active">Productos</span>
      </nav>
    </div>

    <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
      <h4 class="tx-gray-800 mg-b-5">Productos</h4>
      <p class="mg-b-0">Registro, edición, búsqueda y eliminación de productos.</p>
    </div>

    <div class="br-pagebody">
      <div class="br-section-wrapper">
        <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-15">Mantenimiento de Productos</h6>

        <button id="btnNuevo" type="button" class="btn btn-primary mg-b-15"><i class="fa fa-plus mg-r-5"></i> Nuevo Registro</button>

        <div class="table-wrapper">
          <table id="producto_data" class="table display responsive nowrap" style="width:100%">
            <thead>
              <tr>
                <th class="wd-5p">#</th>
                <th class="wd-30p">Nombre del Producto</th>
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
  <script src="mntproducto.js"></script>
</body>
</html>
