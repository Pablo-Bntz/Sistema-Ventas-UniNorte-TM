<?php
// =====================================================================
// CONTROLADOR: USUARIO
// Recibe las peticiones AJAX de las vistas y usa el modelo Usuario
// =====================================================================
require_once("../config/conexion.php");
require_once("../config/seguridad.php");
require_once("../model/Usuario.php");

$usuario = new Usuario();
$op = isset($_GET["op"]) ? $_GET["op"] : "";

// Respuesta JSON estándar
function responder($status, $message, $extra = array())
{
    echo json_encode(array_merge(array("status" => $status, "message" => $message), $extra), JSON_UNESCAPED_UNICODE);
}

// Formato de fecha dd/mm/aaaa hh:mm
function formato_fecha($fecha)
{
    return empty($fecha) ? "-" : date("d/m/Y H:i", strtotime($fecha));
}

// ---------------------------------------------------------------------
// LOGOUT: destruye la sesión y vuelve al Login
// ---------------------------------------------------------------------
if ($op == "logout") {
    $_SESSION = array();
    if (ini_get("session.use_cookies")) {
        $p = session_get_cookie_params();
        setcookie(session_name(), "", time() - 42000, $p["path"], $p["domain"], $p["secure"], $p["httponly"]);
    }
    session_destroy();
    header("Location: ../view/login/index.php");
    exit();
}

header("Content-Type: application/json; charset=utf-8");

// ---------------------------------------------------------------------
// LOGIN: única operación pública
// ---------------------------------------------------------------------
if ($op == "login") {
    $usu_sesion = trim($_POST["usu_sesion"] ?? "");
    $usu_clave = $_POST["usu_clave"] ?? "";

    if ($usu_sesion === "" || $usu_clave === "") {
        responder("error", "Ingrese su nombre de usuario y contraseña.");
        exit();
    }

    // Solo se buscan usuarios activos (est = 1)
    $datos = $usuario->get_usuario_login($usu_sesion);

    if ($datos && password_verify($usu_clave, $datos["usu_clave"])) {
        session_regenerate_id(true);
        $_SESSION["usu_id"] = $datos["usu_id"];
        $_SESSION["usu_nom"] = $datos["usu_nom"];
        $_SESSION["usu_sesion"] = $datos["usu_sesion"];
        responder("success", "Bienvenido/a, " . $datos["usu_nom"] . ".", array("redirect" => "../HOME/index.php"));
    } else {
        responder("error", "Usuario o contraseña incorrectos, o el usuario está inactivo.");
    }
    exit();
}

// ---------------------------------------------------------------------
// A partir de aquí todas las operaciones requieren sesión.
// En modo instalación (sin usuarios activos) solo se permite listar y
// registrar el primer usuario.
// ---------------------------------------------------------------------
$instalacion = proteger_controlador(in_array($op, array("listar", "guardaryeditar")));

switch ($op) {

    // =====================================
    // LISTAR / BUSCAR USUARIOS ACTIVOS
    // =====================================
    case "listar":
        $buscar = trim($_GET["buscar"] ?? "");
        $datos = $usuario->get_usuarios($buscar);
        $data = array();
        $n = 1;

        foreach ($datos as $row) {
            $sub_array = array();
            $sub_array[] = $n++;
            $sub_array[] = htmlspecialchars($row["usu_nom"]);
            $sub_array[] = htmlspecialchars($row["usu_sesion"]);
            $sub_array[] = formato_fecha($row["fech_crea"]);
            $sub_array[] = formato_fecha($row["fech_modi"]);
            $sub_array[] = '<span class="badge badge-success pd-x-10 pd-y-5">Activo</span>';
            $sub_array[] =
                '<button type="button" onClick="editar(' . $row["usu_id"] . ');" class="btn btn-primary btn-icon btn-sm mg-r-5" title="Editar"><div><i class="fa fa-pencil"></i></div></button>' .
                '<button type="button" onClick="eliminar(' . $row["usu_id"] . ');" class="btn btn-danger btn-icon btn-sm" title="Eliminar"><div><i class="fa fa-trash"></i></div></button>';
            $data[] = $sub_array;
        }

        echo json_encode(array(
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        ), JSON_UNESCAPED_UNICODE);
        break;

    // =====================================
    // REGISTRAR O EDITAR USUARIO
    // =====================================
    case "guardaryeditar":
        $usu_id = (int) ($_POST["usu_id"] ?? 0);
        $usu_nom = trim($_POST["usu_nom"] ?? "");
        $usu_sesion = trim($_POST["usu_sesion"] ?? "");
        $usu_clave = $_POST["usu_clave"] ?? "";

        // Validaciones de campos obligatorios
        if ($usu_nom === "" || $usu_sesion === "") {
            responder("error", "Complete los campos obligatorios: Nombre y Usuario (Sesión).");
            break;
        }
        if (preg_match_all("/./us", $usu_nom) > 150 || preg_match_all("/./us", $usu_sesion) > 150) {
            responder("error", "El nombre y el usuario admiten como máximo 150 caracteres.");
            break;
        }
        if (preg_match('/\s/', $usu_sesion)) {
            responder("error", "El nombre de sesión no puede contener espacios.");
            break;
        }

        // Nombre de sesión único
        if ($usuario->existe_sesion($usu_sesion, $usu_id)) {
            responder("error", "El nombre de sesión \"" . $usu_sesion . "\" ya se encuentra registrado.");
            break;
        }

        if ($usu_id == 0) {
            // ---------- REGISTRO ----------
            if (trim($usu_clave) === "") {
                responder("error", "La contraseña es obligatoria para registrar un usuario.");
                break;
            }
            if ($usuario->insert_usuario($usu_nom, $usu_sesion, $usu_clave)) {
                responder("success", "El usuario se registró correctamente.", array("instalacion" => $instalacion));
            } else {
                responder("error", "No se pudo registrar el usuario.");
            }
        } else {
            // ---------- EDICIÓN (requiere sesión) ----------
            if ($instalacion) {
                responder("error", "Operación no permitida.");
                break;
            }
            if (count($usuario->get_usuario_activo_x_id($usu_id)) == 0) {
                responder("error", "El usuario no existe o fue eliminado.");
                break;
            }
            if ($usu_clave !== "" && trim($usu_clave) === "") {
                responder("error", "La nueva contraseña no puede contener solo espacios.");
                break;
            }
            if ($usuario->update_usuario($usu_id, $usu_nom, $usu_sesion, $usu_clave)) {
                // Si el usuario editado es el que inició sesión, actualizar su nombre
                if ($usu_id == $_SESSION["usu_id"]) {
                    $_SESSION["usu_nom"] = $usu_nom;
                    $_SESSION["usu_sesion"] = $usu_sesion;
                }
                $msg = $usu_clave !== "" ? "El usuario y su contraseña se actualizaron correctamente." : "El usuario se actualizó correctamente.";
                responder("success", $msg);
            } else {
                responder("error", "No se pudo actualizar el usuario.");
            }
        }
        break;

    // =====================================
    // MOSTRAR UN USUARIO (para editar)
    // La contraseña NUNCA se envía a la vista
    // =====================================
    case "mostrar":
        $datos = $usuario->get_usuario_activo_x_id((int) ($_POST["usu_id"] ?? 0));
        if (count($datos) > 0) {
            responder("success", "", array(
                "usu_id" => $datos[0]["usu_id"],
                "usu_nom" => $datos[0]["usu_nom"],
                "usu_sesion" => $datos[0]["usu_sesion"]
            ));
        } else {
            responder("error", "No se encontró el usuario.");
        }
        break;

    // =====================================
    // ELIMINAR USUARIO (eliminación lógica)
    // =====================================
    case "eliminar":
        $usu_id = (int) ($_POST["usu_id"] ?? 0);
        if ($usu_id == 0) {
            responder("error", "No se recibió el usuario a eliminar.");
            break;
        }
        if ($usu_id == $_SESSION["usu_id"]) {
            responder("error", "No puede eliminar el usuario con el que inició sesión.");
            break;
        }
        if ($usuario->delete_usuario($usu_id) > 0) {
            responder("success", "El usuario fue eliminado correctamente.");
        } else {
            responder("error", "El usuario no existe o ya fue eliminado.");
        }
        break;

    default:
        responder("error", "Operación no válida.");
        break;
}
