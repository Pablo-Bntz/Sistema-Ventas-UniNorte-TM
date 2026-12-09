// =====================================================================
// VISTA: MANTENIMIENTO DE PRODUCTOS (AJAX + DataTables + SweetAlert2)
// =====================================================================
var tabla;
var URL_CTRL = "../../controller/producto.php";

function init() {
    $("#producto_form").on("submit", function (e) {
        guardaryeditar(e);
    });
}

$(document).ready(function () {
    tabla = $("#producto_data").DataTable({
        processing: true,
        ajax: {
            url: URL_CTRL + "?op=listar",
            type: "GET",
            dataType: "json",
            error: function (e) { console.log(e.responseText); }
        },
        destroy: true,
        responsive: true,
        info: true,
        pageLength: 10,
        order: [],
        columnDefs: [{ orderable: false, targets: [0, 4, 5] }],
        language: $.extend({}, DT_ESPANOL, { searchPlaceholder: "Buscar producto..." })
    });
});

function guardaryeditar(e) {
    e.preventDefault();

    if ($.trim($("#prod_nom").val()) === "") {
        Swal.fire("Campo obligatorio", "Ingrese el nombre del producto.", "warning");
        return;
    }

    var formData = new FormData($("#producto_form")[0]);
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
                $("#producto_form")[0].reset();
                $("#modalmantenimiento").modal("hide");
                tabla.ajax.reload();
                Swal.fire("Correcto", datos.message, "success");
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

function editar(prod_id) {
    $.post(URL_CTRL + "?op=mostrar", { prod_id: prod_id }, function (data) {
        if (data.status !== "success") {
            Swal.fire("Atención", data.message, "warning");
            tabla.ajax.reload();
            return;
        }
        $("#prod_id").val(data.prod_id);
        $("#prod_nom").val(data.prod_nom);
        $("#mdltitulo").html("Editar Producto");
        $("#btnGuardar").text("Actualizar");
        $("#modalmantenimiento").modal("show");
    }, "json");
}

function eliminar(prod_id) {
    Swal.fire({
        title: "Eliminar producto",
        text: "¿Desea eliminar este registro?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#dc3545",
        confirmButtonText: "Sí, eliminar",
        cancelButtonText: "Cancelar",
        reverseButtons: true
    }).then(function (result) {
        if (!result.isConfirmed) { return; }
        $.post(URL_CTRL + "?op=eliminar", { prod_id: prod_id }, function (data) {
            tabla.ajax.reload();
            Swal.fire(data.status === "success" ? "Eliminado" : "Atención", data.message, data.status === "success" ? "success" : "warning");
        }, "json");
    });
}

$(document).on("click", "#btnNuevo", function () {
    $("#producto_form")[0].reset();
    $("#prod_id").val("");
    $("#mdltitulo").html("Nuevo Registro");
    $("#btnGuardar").text("Guardar");
    $("#modalmantenimiento").modal("show");
});

$("#modalmantenimiento").on("shown.bs.modal", function () { $("#prod_nom").trigger("focus"); });

init();
