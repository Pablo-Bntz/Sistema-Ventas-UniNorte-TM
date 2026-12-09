<?php
// Cabecera común: nombre del usuario autenticado y Cerrar sesión
$nombre_usuario = isset($_SESSION["usu_nom"]) ? $_SESSION["usu_nom"] : "Configuración inicial";
$sesion_usuario = isset($_SESSION["usu_sesion"]) ? $_SESSION["usu_sesion"] : "";
?>
<!-- ########## START: HEAD PANEL ########## -->
<div class="br-header">
  <div class="br-header-left">
    <div class="navicon-left hidden-md-down"><a id="btnLeftMenu" href=""><i class="icon ion-navicon-round"></i></a></div>
    <div class="navicon-left hidden-lg-up"><a id="btnLeftMenuMobile" href=""><i class="icon ion-navicon-round"></i></a></div>
  </div>
  <div class="br-header-right">
    <nav class="nav">
      <div class="dropdown">
        <a href="" class="nav-link nav-link-profile" data-toggle="dropdown">
          <span class="logged-name hidden-md-down"><?php echo htmlspecialchars($nombre_usuario); ?></span>
          <span class="wd-32 ht-32 rounded-circle bg-primary tx-white d-inline-flex align-items-center justify-content-center"><i class="fa fa-user"></i></span>
          <?php if ($sesion_usuario !== "") { ?><span class="square-10 bg-success"></span><?php } ?>
        </a>
        <?php if ($sesion_usuario !== "") { ?>
        <div class="dropdown-menu dropdown-menu-header wd-220">
          <div class="tx-center pd-y-10">
            <h6 class="logged-fullname mg-b-0"><?php echo htmlspecialchars($nombre_usuario); ?></h6>
            <p class="tx-12 mg-b-0">@<?php echo htmlspecialchars($sesion_usuario); ?></p>
          </div>
          <hr>
          <ul class="list-unstyled user-profile-nav">
            <li><a href="../HOME/index.php"><i class="icon ion-ios-home-outline"></i> Dashboard</a></li>
            <li><a href="../../controller/usuario.php?op=logout" class="btn-logout"><i class="icon ion-power"></i> Cerrar Sesión</a></li>
          </ul>
        </div>
        <?php } ?>
      </div>
    </nav>
  </div>
</div>
<!-- ########## END: HEAD PANEL ########## -->
