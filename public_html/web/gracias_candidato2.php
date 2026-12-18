<?php
// Require the MXI classes
require_once ('includes/mxi/MXI.php');
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
</head>

<body>
<style>
input[type='number'] {
    -moz-appearance:textfield;
}

input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
    -webkit-appearance: none;
}

.campo{
width:200px;
}

*{
font-family: Verdana, Arial, Helvetica, sans-serif;
}
</style>

  <p align="center"><strong>Inscripci&oacute;n de Candidatos Organismos de Administraci&oacute;n y Control <br />
  Asamblea Felevapan 2017-2018</strong></p>
<p align="center">&nbsp;</p>
  <p align="center">Su inscripci&oacute;n fue realizada.
    <?php
  mxi_includes_start("envio_candidato2.php");
  require(basename("envio_candidato2.php"));
  mxi_includes_end();
?></p>
</body>
</html>
