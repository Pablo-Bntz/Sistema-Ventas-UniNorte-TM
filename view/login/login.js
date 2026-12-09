// =====================================================================
// LOGIN: valida credenciales contra tm_usuario mediante AJAX
// =====================================================================
$(document).ready(function () {
    $("#usu_sesion").trigger("focus");

    $("#btnVerClave").on("click", function () {
        var input = $("#usu_clave");
        input.attr("type", input.attr("type") === "password" ? "text" : "password");
        $(this).find("i").toggleClass("fa-eye fa-eye-slash");
    });

    $("#login_form").on("submit", function (e) {
        e.preventDefault();

        if ($.trim($("#usu_sesion").val()) === "" || $("#usu_clave").val() === "") {
            Swal.fire("Campos obligatorios", "Ingrese su nombre de usuario y contraseña.", "warning");
            return;
        }

        $("#btnIngresar").prop("disabled", true);

        $.ajax({
            url: "../../controller/usuario.php?op=login",
            type: "POST",
            data: $(this).serialize(),
            dataType: "json",
            success: function (data) {
                if (data.status === "success") {
                    window.location.href = data.redirect;
                } else {
                    Swal.fire("Acceso denegado", data.message, "error");
                    $("#usu_clave").val("").trigger("focus");
                }
            },
            error: function (xhr) {
                console.log(xhr.responseText);
                Swal.fire("Error", "No se pudo conectar con el servidor.", "error");
            },
            complete: function () { $("#btnIngresar").prop("disabled", false); }
        });
    });
});
