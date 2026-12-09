<?php
// Punto de entrada: Dashboard si hay sesión, si no el Login
require_once("config/conexion.php");
require_once("config/seguridad.php");

if (usuario_logueado()) {
    header("Location: view/HOME/index.php");
} else {
    header("Location: view/login/index.php");
}
exit();
