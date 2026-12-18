<?php
// Require the MXI classes
require_once ('includes/mxi/MXI.php');
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Felevapan</title>
<link href="estilosSWBBVA.css?v=<?php echo $v; ?>" rel="stylesheet" type="text/css" />
<meta name="viewport" content="width=device-width, initial-scale=1.0">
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

<div align="center" class="no_cel"><img src="elecciones/imagenes/nuevo2/header_felevapan2.jpg" width="100%" /></div>
<div align="center" class="solo_cel"><img src="elecciones/imagenes/nuevo2/header_cel.jpg" width="100%" /></div>

  <p align="center"><strong>Inscripci&oacute;n de delegados Asamblea Felevapan 2018-2019</strong></p>
  <p align="center">&nbsp;</p>
  <p align="center">Su inscripci&oacute;n fue realizada.
    <?php
  mxi_includes_start("envio_candidato.php");
  require(basename("envio_candidato.php"));
  mxi_includes_end();
?></p>

<div align="center" class="no_cel"><img src="elecciones/imagenes/nuevo2/footer.jpg" width="100%" /></div>
<div align="center" class="solo_cel"><img src="elecciones/imagenes/nuevo2/footer_cel.jpg" width="100%" /></div>

</body>
</html>
