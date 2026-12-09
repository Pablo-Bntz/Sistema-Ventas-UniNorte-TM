<?php
// Menú lateral común. Variable: $menu_activo = dashboard | productos | usuarios
$menu_activo = isset($menu_activo) ? $menu_activo : "";
$en_mnt = in_array($menu_activo, array("productos", "usuarios"));
?>
<!-- ########## START: LEFT PANEL ########## -->
<div class="br-logo"><a href="../HOME/index.php"><i class="fa fa-shopping-cart mg-r-10"></i><span>[</span>Ventas<span>]</span></a></div>
<div class="br-sideleft overflow-y-auto">
  <label class="sidebar-label pd-x-15 mg-t-20">Navegación</label>
  <div class="br-sideleft-menu">

    <a href="../HOME/index.php" class="br-menu-link <?php echo $menu_activo == "dashboard" ? "active" : ""; ?>">
      <div class="br-menu-item">
        <i class="menu-item-icon icon ion-ios-home-outline tx-22"></i>
        <span class="menu-item-label">Dashboard</span>
      </div>
    </a>

    <a href="#" class="br-menu-link <?php echo $en_mnt ? "active show-sub" : ""; ?>">
      <div class="br-menu-item">
        <i class="menu-item-icon icon ion-ios-filing-outline tx-24"></i>
        <span class="menu-item-label">Mantenimientos</span>
        <i class="menu-item-arrow fa fa-angle-down"></i>
      </div>
    </a>
    <ul class="br-menu-sub nav flex-column">
      <li class="nav-item"><a href="../MntProducto/index.php" class="nav-link <?php echo $menu_activo == "productos" ? "active" : ""; ?>">Productos</a></li>
      <li class="nav-item"><a href="../MntUsuario/index.php" class="nav-link <?php echo $menu_activo == "usuarios" ? "active" : ""; ?>">Usuarios</a></li>
    </ul>

    <a href="../../controller/usuario.php?op=logout" class="br-menu-link btn-logout">
      <div class="br-menu-item">
        <i class="menu-item-icon icon ion-power tx-20"></i>
        <span class="menu-item-label">Cerrar Sesión</span>
      </div>
    </a>
  </div>

  <label class="sidebar-label pd-x-15 mg-t-25 mg-b-20 tx-info op-9">Sistema de Ventas - UniNorte</label>
</div>
<!-- ########## END: LEFT PANEL ########## -->
