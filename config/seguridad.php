<?php
// =====================================================================
// SEGURIDAD: CONTROL DE ACCESO A VISTAS Y CONTROLADORES
// =====================================================================
require_once(__DIR__ . "/conexion.php");
require_once(__DIR__ . "/../model/Usuario.php");

// Devuelve true si hay un usuario autenticado y sigue activo (est = 1)
function usuario_logueado()
{
    if (empty($_SESSION["usu_id"])) {
        return false;
    }

    $usuario = new Usuario();
    $datos = $usuario->get_usuario_activo_x_id($_SESSION["usu_id"]);

    // Si el usuario fue eliminado lógicamente, se cierra su sesión
    if (count($datos) == 0) {
        session_unset();
        session_destroy();
        return false;
    }

    // Mantener actualizado el nombre mostrado en el sistema
    $_SESSION["usu_nom"] = $datos[0]["usu_nom"];
    $_SESSION["usu_sesion"] = $datos[0]["usu_sesion"];
    return true;
}

// Modo de configuración inicial: no existe ningún usuario activo.
// Solo en este caso se permite registrar el PRIMER usuario desde el
// módulo de usuarios sin iniciar sesión (no se precargan usuarios por SQL).
function modo_instalacion()
{
    $usuario = new Usuario();
    return $usuario->contar_usuarios_activos() == 0;
}

// Protege una vista: redirige al Login si no hay sesión
function proteger_vista($permitir_instalacion = false)
{
    if (usuario_logueado()) {
        return false;
    }
    if ($permitir_instalacion && modo_instalacion()) {
        return true; // Acceso permitido solo para crear el primer usuario
    }
    header("Location: ../login/index.php");
    exit();
}

// Protege un controlador (peticiones AJAX): responde 401 si no hay sesión
function proteger_controlador($permitir_instalacion = false)
{
    if (usuario_logueado()) {
        return false;
    }
    if ($permitir_instalacion && modo_instalacion()) {
        return true;
    }
    http_response_code(401);
    header("Content-Type: application/json; charset=utf-8");
    echo json_encode(array(
        "status" => "error",
        "message" => "Su sesión ha expirado. Inicie sesión nuevamente."
    ), JSON_UNESCAPED_UNICODE);
    exit();
}
