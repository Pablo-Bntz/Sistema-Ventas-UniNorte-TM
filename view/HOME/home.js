// =====================================================================
// DASHBOARD: obtiene las cantidades de productos desde la BD (AJAX)
// =====================================================================
function cargarResumen() {
    $.get("../../controller/producto.php?op=resumen", function (data) {
        if (data.status !== "success") { return; }

        $("#lbl_activos, #txt_activos").text(data.activos);
        $("#lbl_inactivos, #txt_inactivos").text(data.inactivos);
        $("#lbl_total").text(data.total);

        var pa = data.total > 0 ? Math.round(data.activos * 100 / data.total) : 0;
        var pi = data.total > 0 ? 100 - pa : 0;
        $("#pct_activos").text(pa + "%");
        $("#pct_inactivos").text(pi + "%");
        $("#bar_activos").css("width", pa + "%");
        $("#bar_inactivos").css("width", pi + "%");

        // Gráfico de dona (peity, incluido en BRACKET)
        $("#donut_productos")
            .text(data.total > 0 ? data.activos + "," + data.inactivos : "0,1")
            .peity("donut", { fill: data.total > 0 ? ["#1CAF9A", "#DC3545"] : ["#E9ECEF", "#E9ECEF"], radius: 70, innerRadius: 48 })
            .change();
    }, "json");
}

// Reloj en tiempo real
function actualizarHora() {
    var d = new Date();
    var dd = ("0" + d.getDate()).slice(-2), mm = ("0" + (d.getMonth() + 1)).slice(-2);
    var hh = ("0" + d.getHours()).slice(-2), mi = ("0" + d.getMinutes()).slice(-2);
    $("#lbl_fecha").text(dd + "/" + mm + "/" + d.getFullYear());
    $("#lbl_hora").text(hh + ":" + mi + " hs");
}

$(document).ready(function () {
    cargarResumen();
    actualizarHora();
    setInterval(actualizarHora, 30000);
    setInterval(cargarResumen, 30000); // Refresca las tarjetas cada 30 s
});
