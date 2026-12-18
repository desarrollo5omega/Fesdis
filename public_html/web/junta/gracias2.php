<?php
// Require the MXI classes
require_once ('../includes/mxi/MXI.php');
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
<link href="estilosSWBBVA.css" rel="stylesheet" type="text/css" />
</head>

<body><br />

<div align="center" class="contenidosBlanco">
  <p>Gracias por su inscripci&oacute;n<br />

Hemos enviado un correo electronico al correo aqu&iacute; registrado favor imprimirlo, y continuar con el proceso indicado en este correo
</p>
</div>


<br />
<br />
<div align="center"><a href="http://www.foebbva.com" class="botonAzul">FINALIZAR</a></div>

<?php
  mxi_includes_start("../envioJuntaB.php");
  require(basename("../envioJuntaB.php"));
  mxi_includes_end();
?>

</body>
</html>
