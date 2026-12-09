// =====================================================================
// VISTA: MANTENIMIENTO DE USUARIOS (AJAX + DataTables + SweetAlert2)
// =====================================================================
var tabla;
var URL_CTRL = "../../controller/usuario.php";
var timerBusqueda = null;

function init() {
    $("#usuario_form").on("submit", function (e) {
        guardaryeditar(e);
    });
}

$(document).ready(function () {
    tabla = $("#usuario_data").DataTable({
        processing: true,
        ajax: {
            url: URL_CTRL + "?op=listar",
            type: "GET",
            dataType: "json",
            // Se envía el texto de búsqueda al controlador (LIKE en la BD)
            data: function (d) { d.buscar = $("#txtBuscar").val(); },
            error: function (e) { console.log(e.responseText); }
        },
        dom: "rtip",              // Sin buscador propio: se usa #txtBuscar
        destroy: true,
        responsive: true,
        info: true,
        pageLength: 10,
        order: [],
        columnDefs: [{ orderable: false, targets: [0, 5, 6] }],
        language: DT_ESPANOL
    });

    // Búsqueda mientras se escribe (con pequeña espera para no saturar)
    $("#txtBuscar").on("input", function () {
        clearTimeout(timerBusqueda);
        timerBusqueda = setTimeout(function () { tabla.ajax.reload(); }, 300);
    });

    // Mostrar / ocultar contraseña
    $(document).on("click", ".btn-ver-clave", function () {
        var input = $($(this).data("target"));
        var visible = input.attr("type") === "text";
        input.attr("type", visible ? "password" : "text");
        $(this).find("i").toggleClass("fa-eye fa-eye-slash");
    });

    if (MODO_INSTALACION) {
        $("#btnNuevo").trigger("click");
    }
});

// Validación en el navegador (el controlador vuelve a validar)
function validarFormulario() {
    var esNuevo = $("#usu_id").val() === "";
    if ($.trim($("#usu_nom").val()) === "") { return "Ingrese el nombre del usuario."; }
    if ($.trim($("#usu_sesion").val()) === "") { return "Ingrese el nombre de sesión."; }
    if (/\s/.test($.trim($("#usu_sesion").val()))) { return "El nombre de sesión no puede contener espacios."; }
    if (esNuevo && $.trim($("#usu_clave").val()) === "") { return "Ingrese la contraseña."; }
    return "";
}

// Registrar o editar usuario
function guardaryeditar(e) {
    e.preventDefault();

    var error = validarFormulario();
    if (error !== "") {
        Swal.fire("Campos obligatorios", error, "warning");
        return;
    }

    var formData = new FormData($("#usuario_form")[0]);
    $("#btnGuardar").prop("disabled", true);

    $.ajax({
        url: URL_CTRL + "?op=guardaryeditar",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (datos) {
            if (datos.status === "success") {
                $("#usuario_form")[0].reset();
                $("#modalmantenimiento").modal("hide");
                tabla.ajax.reload();

                if (datos.instalacion) {
                    Swal.fire("Primer usuario registrado", datos.message + " Ahora inicie sesión con sus credenciales.", "success")
                        .then(function () { window.location.href = "../login/index.php"; });
                } else {
                    Swal.fire("Correcto", datos.message, "success");
                }
            } else {
                Swal.fire("Atención", datos.message, "warning");
            }
        },
        error: function (xhr) {
            console.log(xhr.responseText);
            if (xhr.status !== 401) { Swal.fire("Error", "No se pudo procesar la solicitud.", "error"); }
        },
        complete: function () { $("#btnGuardar").prop("disabled", false); }
    });
}

// Cargar datos del usuario en el modal de edición
function editar(usu_id) {
    $.post(URL_CTRL + "?op=mostrar", { usu_id: usu_id }, function (data) {
        if (data.status !== "success") {
            Swal.fire("Atención", data.message, "warning");
            tabla.ajax.reload();
            return;
        }
        $("#usuario_form")[0].reset();
        $("#usu_id").val(data.usu_id);
        $("#usu_nom").val(data.usu_nom);
        $("#usu_sesion").val(data.usu_sesion);
        $("#usu_clave").val(""); // Nunca se muestra la contraseña almacenada

        $("#mdltitulo").html("Editar Usuario");
        $("#lbl_clave").text("Nueva Contraseña").removeClass("lbl-req");
        $("#usu_clave").attr("placeholder", "Nueva contraseña (opcional)");
        $("#ayuda_clave").removeClass("d-none");
        $("#btnGuardar").text("Actualizar");
        $("#modalmantenimiento").modal("show");
    }, "json");
}

// Eliminación lógica con confirmación
function eliminar(usu_id) {
    Swal.fire({
        title: "Eliminar usuario",
        text: "¿Desea eliminar este registro?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#dc3545",
        confirmButtonText: "Sí, eliminar",
        cancelButtonText: "Cancelar",
        reverseButtons: true
    }).then(function (result) {
        if (!result.isConfirmed) { return; }
        $.post(URL_CTRL + "?op=eliminar", { usu_id: usu_id }, function (data) {
            tabla.ajax.reload();
            if (data.status === "success") {
                Swal.fire("Eliminado", data.message, "success");
            } else {
                Swal.fire("Atención", data.message, "warning");
            }
        }, "json");
    });
}

// Botón Nuevo Registro
$(document).on("click", "#btnNuevo", function () {
    $("#usuario_form")[0].reset();
    $("#usu_id").val("");
    $("#mdltitulo").html("Nuevo Registro");
    $("#lbl_clave").text("Contraseña").addClass("lbl-req");
    $("#usu_clave").attr("placeholder", "Ingrese Contraseña").attr("type", "password");
    $(".btn-ver-clave i").removeClass("fa-eye-slash").addClass("fa-eye");
    $("#ayuda_clave").addClass("d-none");
    $("#btnGuardar").text("Guardar");
    $("#modalmantenimiento").modal("show");
});

// Foco en el primer campo al abrir el modal
$("#modalmantenimiento").on("shown.bs.modal", function () { $("#usu_nom").trigger("focus"); });

init();
