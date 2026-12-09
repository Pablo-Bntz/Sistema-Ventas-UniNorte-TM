<?php
// Encabezado común (CSS del template BRACKET)
// Variable opcional: $titulo_pagina
?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta name="description" content="Sistema de Ventas - UniNorte">
<title><?php echo isset($titulo_pagina) ? $titulo_pagina . " | " : ""; ?>Sistema de Ventas</title>

<!-- vendor css -->
<link href="../../public/lib/font-awesome/css/font-awesome.css" rel="stylesheet">
<link href="../../public/lib/Ionicons/css/ionicons.css" rel="stylesheet">
<link href="../../public/lib/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet">
<link href="../../public/lib/jquery-switchbutton/jquery.switchButton.css" rel="stylesheet">
<link href="../../public/lib/datatables/jquery.dataTables.css" rel="stylesheet">

<!-- Bracket CSS -->
<link rel="stylesheet" href="../../public/css/bracket.css">

<style>
  .br-logo a span { color: #17A2B8; }
  .dataTables_wrapper .dataTables_info { padding-top: 15px; }
  table.dataTable td { vertical-align: middle; }
  .btn-sm.btn-icon div { width: 30px; height: 30px; }
  .lbl-req::after { content: " *"; color: #dc3545; }
</style>
