<?php
// =====================================================================
// CONTROLADOR: PRODUCTO
// =====================================================================
require_once("../config/conexion.php");
require_once("../config/seguridad.php");
require_once("../model/Producto.php");

header("Content-Type: application/json; charset=utf-8");

// Todas las operaciones de productos requieren sesión iniciada
proteger_controlador();

$producto = new Producto();
$op = isset($_GET["op"]) ? $_GET["op"] : "";

function responder($status, $message, $extra = array())
{
    echo json_encode(array_merge(array("status" => $status, "message" => $message), $extra), JSON_UNESCAPED_UNICODE);
}

switch ($op) {

    case "listar":
        $datos = $producto->get_product();
        $data = array();
        $n = 1;

        foreach ($datos as $row) {
            $sub_array = array();
            $sub_array[] = $n++;
            $sub_array[] = htmlspecialchars($row["prod_nom"]);
            $sub_array[] = empty($row["fech_crea"]) ? "-" : date("d/m/Y H:i", strtotime($row["fech_crea"]));
            $sub_array[] = empty($row["fech_modi"]) ? "-" : date("d/m/Y H:i", strtotime($row["fech_modi"]));
            $sub_array[] = '<span class="badge badge-success pd-x-10 pd-y-5">Activo</span>';
            $sub_array[] =
                '<button type="button" onClick="editar(' . $row["prod_id"] . ');" class="btn btn-primary btn-icon btn-sm mg-r-5" title="Editar"><div><i class="fa fa-pencil"></i></div></button>' .
                '<button type="button" onClick="eliminar(' . $row["prod_id"] . ');" class="btn btn-danger btn-icon btn-sm" title="Eliminar"><div><i class="fa fa-trash"></i></div></button>';
            $data[] = $sub_array;
        }

        echo json_encode(array(
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        ), JSON_UNESCAPED_UNICODE);
        break;

    case "guardaryeditar":
        $prod_id = (int) ($_POST["prod_id"] ?? 0);
        $prod_nom = trim($_POST["prod_nom"] ?? "");

        if ($prod_nom === "") {
            responder("error", "Ingrese el nombre del producto.");
            break;
        }
        if (preg_match_all("/./us", $prod_nom) > 150) {
            responder("error", "El nombre admite como máximo 150 caracteres.");
            break;
        }
        if ($producto->existe_producto($prod_nom, $prod_id)) {
            responder("error", "Ya existe un producto activo con ese nombre.");
            break;
        }

        if ($prod_id == 0) {
            $ok = $producto->insert_product($prod_nom);
            responder($ok ? "success" : "error", $ok ? "El producto se registró correctamente." : "No se pudo registrar el producto.");
        } else {
            if (count($producto->get_producto_x_id($prod_id)) == 0) {
                responder("error", "El producto no existe o fue eliminado.");
                break;
            }
            $ok = $producto->update_product($prod_id, $prod_nom);
            responder($ok ? "success" : "error", $ok ? "El producto se actualizó correctamente." : "No se pudo actualizar el producto.");
        }
        break;

    case "mostrar":
        $datos = $producto->get_producto_x_id((int) ($_POST["prod_id"] ?? 0));
        if (count($datos) > 0) {
            responder("success", "", array(
                "prod_id" => $datos[0]["prod_id"],
                "prod_nom" => $datos[0]["prod_nom"]
            ));
        } else {
            responder("error", "No se encontró el producto.");
        }
        break;

    case "eliminar":
        $prod_id = (int) ($_POST["prod_id"] ?? 0);
        if ($producto->delete_product($prod_id) > 0) {
            responder("success", "El producto fue eliminado correctamente.");
        } else {
            responder("error", "El producto no existe o ya fue eliminado.");
        }
        break;

    // Datos para las tarjetas del Dashboard (consulta SQL en tiempo real)
    case "resumen":
        $r = $producto->get_resumen();
        responder("success", "", array(
            "activos" => (int) $r["activos"],
            "inactivos" => (int) $r["inactivos"],
            "total" => (int) $r["total"]
        ));
        break;

    default:
        responder("error", "Operación no válida.");
        break;
}
