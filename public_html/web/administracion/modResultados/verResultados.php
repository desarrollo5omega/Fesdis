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
$query_rsConfiguracion = "SELECT * FROM votacion";
$rsConfiguracion = mysql_query($query_rsConfiguracion, $eleccionesBBVA) or die(mysql_error());
$row_rsConfiguracion = mysql_fetch_assoc($rsConfiguracion);
$totalRows_rsConfiguracion = mysql_num_rows($rsConfiguracion);
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
<link href="../../estilosSWBBVA.css?v=<?php echo $v; ?>" rel="stylesheet" type="text/css" />
</head>

<body>
<br />
<table width="500" border="1" cellpadding="5" cellspacing="0" class="contenidos12">
  <?php 
// Show IF Conditional region2 
if (@$row_rsConfiguracion['fecha_final'] <=  date('Y-m-d H:i:s') or 1==1) {
?>
    <tr>
      <td>Resultados Individuales</td>
      <td><div align="center"><a href="resultadosUnoaUno.php?excel=0" target="_blank"><img src="../magnifying_glass.png" alt="ver" width="22" height="22" border="0" /></a></div></td>
      <td><div align="center"><a href="resultadosUnoaUno.php?excel=1" target="_blank"><img src="../excel.png" alt="excel" width="22" height="22" border="0" /></a></div></td>
    </tr>
    <?php } 
// endif Conditional region2
?>
  <tr>
    <td width="94%">Resultado de seguimiento</td>
    <td width="3%"><div align="center"><a href="resultadosZona.php?excel=0" target="_blank"><img src="../magnifying_glass.png" alt="ver" width="22" height="22" border="0" /></a></div></td>
    <td width="3%"><div align="center"><a href="resultadosZona.php?excel=1" target="_blank"><img src="../excel.png" alt="excel" width="22" height="22" border="0" /></a></div></td>
  </tr>
  <tr>
    <?php 
// Show IF Conditional region1 
if (@$row_rsConfiguracion['fecha_final'] <= date('Y-m-d H:i:s') or 1==1) {
?>
      <td>Resultado final</td>
      <td><div align="center"><a href="resultadosFinal.php?excel=0" target="_blank"><img src="../magnifying_glass.png" alt="ver" width="22" height="22" border="0" /></a></div></td>
      <td><div align="center"><a href="resultadosFinal.php?excel=1" target="_blank"><img src="../excel.png" alt="excel" width="22" height="22" border="0" /></a></div></td>
      <?php } 
// endif Conditional region1
?>
</tr>
</table>
<p><a href="../modVotaciones/exportarVotantes.php?excel=1&estado=0"><button type="button">Exportar personas que no han votado</button></a></p>

<p><a href="../modResultados/acta_cierre.php?excel=1"><button type="button">Exportar Acta de cierre</button></a></p>
</body>
</html>
<?php
mysql_free_result($rsConfiguracion);
?>
