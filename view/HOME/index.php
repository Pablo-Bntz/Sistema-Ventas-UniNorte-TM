<?php
require_once("../../config/conexion.php");
require_once("../../config/seguridad.php");
proteger_vista();
$titulo_pagina = "Dashboard";
$menu_activo = "dashboard";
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
        <a class="breadcrumb-item" href="index.php">Inicio</a>
        <span class="breadcrumb-item active">Dashboard</span>
      </nav>
    </div>

    <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
      <h4 class="tx-gray-800 mg-b-5">Dashboard</h4>
      <p class="mg-b-0">Bienvenido/a, <b><?php echo htmlspecialchars($_SESSION["usu_nom"]); ?></b>. Resumen general del sistema.</p>
    </div>

    <div class="br-pagebody mg-t-20 pd-x-30">

      <!-- Tarjetas informativas (valores obtenidos por SQL vía AJAX) -->
      <div class="row row-sm">
        <div class="col-sm-6 col-xl-4">
          <div class="bg-teal rounded overflow-hidden">
            <div class="pd-25 d-flex align-items-center">
              <i class="ion ion-cube tx-60 lh-0 tx-white op-7"></i>
              <div class="mg-l-20">
                <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">Productos Activos</p>
                <p id="lbl_activos" class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1">...</p>
                <span class="tx-11 tx-roboto tx-white-6">Productos con est = 1</span>
              </div>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-xl-4 mg-t-20 mg-sm-t-0">
          <div class="bg-danger rounded overflow-hidden">
            <div class="pd-25 d-flex align-items-center">
              <i class="ion ion-trash-b tx-60 lh-0 tx-white op-7"></i>
              <div class="mg-l-20">
                <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">Productos Inactivos</p>
                <p id="lbl_inactivos" class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1">...</p>
                <span class="tx-11 tx-roboto tx-white-6">Eliminados lógicamente (est = 0)</span>
              </div>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-xl-4 mg-t-20 mg-xl-t-0">
          <div class="bg-primary rounded overflow-hidden">
            <div class="pd-25 d-flex align-items-center">
              <i class="ion ion-ios-albums tx-60 lh-0 tx-white op-7"></i>
              <div class="mg-l-20">
                <p class="tx-10 tx-spacing-1 tx-mont tx-medium tx-uppercase tx-white-8 mg-b-10">Total de Productos</p>
                <p id="lbl_total" class="tx-24 tx-white tx-lato tx-bold mg-b-2 lh-1">...</p>
                <span class="tx-11 tx-roboto tx-white-6">Registrados en el sistema</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="row row-sm mg-t-20">
        <!-- Resumen gráfico -->
        <div class="col-lg-7">
          <div class="card shadow-base bd-0 ht-100p">
            <div class="card-header bg-transparent pd-20">
              <h6 class="card-title tx-uppercase tx-12 mg-b-0"><i class="fa fa-bar-chart mg-r-5"></i> Resumen de Productos</h6>
            </div>
            <div class="card-body pd-25 d-flex align-items-center flex-wrap">
              <div class="pos-relative mg-r-40 mg-b-20">
                <span id="donut_productos">0,0</span>
              </div>
              <div class="mg-b-20" style="flex:1 1 220px;">
                <div class="d-flex justify-content-between mg-b-10">
                  <span><span class="square-10 bg-teal rounded-circle d-inline-block mg-r-5"></span> Activos (<span id="txt_activos">0</span>)</span>
                  <b id="pct_activos">0%</b>
                </div>
                <div class="progress ht-8 mg-b-20"><div id="bar_activos" class="progress-bar bg-teal" style="width:0%"></div></div>
                <div class="d-flex justify-content-between mg-b-10">
                  <span><span class="square-10 bg-danger rounded-circle d-inline-block mg-r-5"></span> Inactivos (<span id="txt_inactivos">0</span>)</span>
                  <b id="pct_inactivos">0%</b>
                </div>
                <div class="progress ht-8"><div id="bar_inactivos" class="progress-bar bg-danger" style="width:0%"></div></div>
              </div>
            </div>
          </div>
        </div>

        <!-- Información del sistema -->
        <div class="col-lg-5 mg-t-20 mg-lg-t-0">
          <div class="card shadow-base bd-0 ht-100p">
            <div class="card-header bg-transparent pd-20">
              <h6 class="card-title tx-uppercase tx-12 mg-b-0"><i class="fa fa-info-circle mg-r-5"></i> Información del Sistema</h6>
            </div>
            <div class="card-body pd-25">
              <div class="d-flex justify-content-between bd-b pd-b-10 mg-b-10">
                <span><i class="fa fa-user mg-r-10 tx-gray-500"></i> Usuario:</span>
                <b><?php echo htmlspecialchars($_SESSION["usu_nom"]); ?></b>
              </div>
              <div class="d-flex justify-content-between bd-b pd-b-10 mg-b-10">
                <span><i class="fa fa-id-badge mg-r-10 tx-gray-500"></i> Sesión:</span>
                <b><?php echo htmlspecialchars($_SESSION["usu_sesion"]); ?></b>
              </div>
              <div class="d-flex justify-content-between bd-b pd-b-10 mg-b-10">
                <span><i class="fa fa-calendar mg-r-10 tx-gray-500"></i> Fecha:</span>
                <b id="lbl_fecha"><?php echo date("d/m/Y"); ?></b>
              </div>
              <div class="d-flex justify-content-between">
                <span><i class="fa fa-clock-o mg-r-10 tx-gray-500"></i> Hora:</span>
                <b id="lbl_hora"><?php echo date("H:i"); ?> hs</b>
              </div>
              <a href="../MntProducto/index.php" class="btn btn-outline-primary btn-block mg-t-25"><i class="fa fa-cubes mg-r-5"></i> Ir a Productos</a>
            </div>
          </div>
        </div>
      </div>

    </div>

    <footer class="br-footer">
      <div class="footer-left"><div>Sistema de Ventas &copy; <?php echo date("Y"); ?> - UniNorte</div></div>
    </footer>
  </div>
  <!-- ########## END: MAIN PANEL ########## -->

  <?php require_once("../html/MainJs.php"); ?>
  <script src="home.js"></script>
</body>
</html>
