<?php // Scripts comunes del template BRACKET ?>
<script src="../../public/lib/jquery/jquery.js"></script>
<script src="../../public/lib/popper.js/popper.js"></script>
<script src="../../public/lib/bootstrap/bootstrap.js"></script>
<script src="../../public/lib/perfect-scrollbar/js/perfect-scrollbar.jquery.js"></script>
<script src="../../public/lib/moment/moment.js"></script>
<script src="../../public/lib/jquery-ui/jquery-ui.js"></script>
<script src="../../public/lib/jquery-switchbutton/jquery.switchButton.js"></script>
<script src="../../public/lib/peity/jquery.peity.js"></script>
<script src="../../public/lib/datatables/jquery.dataTables.js"></script>
<script src="../../public/lib/datatables-responsive/dataTables.responsive.js"></script>
<script src="../../public/lib/sweetalert2/sweetalert2.all.min.js"></script>
<script src="../../public/js/bracket.js"></script>
<script>
  // Confirmación antes de cerrar sesión
  $(document).on("click", ".btn-logout", function (e) {
    e.preventDefault();
    var url = $(this).attr("href");
    Swal.fire({
      title: "Cerrar sesión",
      text: "¿Desea salir del sistema?",
      icon: "question",
      showCancelButton: true,
      confirmButtonText: "Sí, salir",
      cancelButtonText: "Cancelar",
      reverseButtons: true
    }).then(function (r) { if (r.isConfirmed) { window.location.href = url; } });
  });

  // Si una petición AJAX responde 401 (sesión vencida) se vuelve al Login
  $(document).ajaxError(function (e, xhr) {
    if (xhr.status === 401) { window.location.href = "../login/index.php"; }
  });

  // Idioma español para DataTables
  var DT_ESPANOL = {
    sProcessing: "Procesando...", sLengthMenu: "Mostrar _MENU_ registros",
    sZeroRecords: "No se encontraron resultados", sEmptyTable: "Ningún dato disponible en esta tabla",
    sInfo: "Mostrando un total de _TOTAL_ registros", sInfoEmpty: "Mostrando un total de 0 registros",
    sInfoFiltered: "(filtrado de un total de _MAX_ registros)", sSearch: "Buscar:", sLoadingRecords: "Cargando...",
    oPaginate: { sFirst: "Primero", sLast: "Último", sNext: "Siguiente", sPrevious: "Anterior" }
  };
</script>
