<?php error_reporting(E_ERROR | E_PARSE); ?>
<?php require_once('../../Connections/eleccionesBBVA.php'); ?>
<?php
if (!function_exists("GetSQLValueString")) {
function GetSQLValueString($theValue, $theType, $theDefinedValue = "", $theNotDefinedValue = "") 
{
  $theValue = get_magic_quotes_gpc() ? stripslashes($theValue) : $theValue;

  $theValue = function_exists("mysql_real_escape_string") ? mysql_real_escape_string($theValue) : mysql_escape_string($theValue);

  switch ($theType) {
    case "text":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;    
    case "long":
    case "int":
      $theValue = ($theValue != "") ? intval($theValue) : "NULL";
      break;
    case "double":
      $theValue = ($theValue != "") ? "'" . doubleval($theValue) . "'" : "NULL";
      break;
    case "date":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;
    case "defined":
      $theValue = ($theValue != "") ? $theDefinedValue : $theNotDefinedValue;
      break;
  }
  return $theValue;
}
}

mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsConfig = "SELECT * FROM archivo_inscripcion";
$rsConfig = mysql_query($query_rsConfig, $eleccionesBBVA) or die(mysql_error());
$row_rsConfig = mysql_fetch_assoc($rsConfig);
$totalRows_rsConfig = mysql_num_rows($rsConfig);
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
<link href="../../estilosSWBBVA.css?v=<?php echo $v; ?>" rel="stylesheet" type="text/css" />
</head>

<body>
<table width="100%" border="0" cellpadding="4" cellspacing="0" bgcolor="#CCCCCC" class="contenidos12">
  <tr>
    <td><strong>Configuraci&oacute;n</strong></td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>Archivo de C&eacute;dulas Aptas para Inscripci&oacute;n de Delegados</td>
    <td><a href="../../imagenes/<?php echo $row_rsConfig['archivo3']; ?>" target="_blank"><?php echo $row_rsConfig['archivo3']; ?></a></td>
    <td><?php 
// Show IF Conditional region3 
if (@$row_rsConfig['fecha_final'] <=  date('Y-m-d H:i:s')) {
?>
      <a href="../pp.php?mod=crearVotacion4&amp;id=<?php echo $row_rsConfig['id']; ?>&amp;KT_back=1">Editar</a>
      <?php } 
// endif Conditional region3
?></td>
  </tr>
</table>
<br />
<table width="500" border="1" cellpadding="5" cellspacing="0" class="contenidos12">
  <tr>
    <td>Reporte Inscripci&oacute;n delegados</td>
    <td><div align="center"><a href="../modResultados/reporteDelegados.php?excel=0" target="_blank"><img src="../magnifying_glass.png" alt="ver" width="22" height="22" border="0" /></a></div></td>
    <td><div align="center"><a href="../modResultados/reporteDelegados.php?excel=1" target="_blank"><img src="../excel.png" alt="excel" width="22" height="22" border="0" /></a></div></td>
  </tr>
  <?php 
// Show IF Conditional region2 
if (@$row_rsConfiguracion['fecha_final'] <=  date('Y-m-d H:i:s')) {
?>
  <?php } 
// endif Conditional region2
?>
  <tr>
    <td width="94%">Resultado de seguimiento Inscripciones</td>
    <td width="3%"><div align="center"><a href="../modResultados/inscripcionZona.php?excel=0" target="_blank"><img src="../magnifying_glass.png" alt="ver" width="22" height="22" border="0" /></a></div></td>
    <td width="3%"><div align="center"><a href="../modResultados/inscripcionZona.php?excel=1" target="_blank"><img src="../excel.png" alt="excel" width="22" height="22" border="0" /></a></div></td>
  </tr>
  <tr>
    <td>Imprimir Acta Inscripci&oacute;n Delegados</td>
    <td><a href="../modResultados/acta_inscripcion.php" target="_blank"><img src="../magnifying_glass.png" alt="ver" width="22" height="22" border="0" /></a></td>
    <td>&nbsp;</td>
  </tr>
</table>
<p>&nbsp;</p>
</body>
</html>
<?php
mysql_free_result($rsConfig);
?>
