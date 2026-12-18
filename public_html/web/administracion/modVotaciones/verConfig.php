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
$query_rsConfig = "SELECT * FROM votacion";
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
<?php $permitir=1;?>
<table width="100%" border="0" cellpadding="4" cellspacing="0" bgcolor="#CCCCCC" class="contenidos12">
  <tr>
    <td><strong>Configuraci&oacute;n</strong></td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>Fecha inicio votaci&oacute;n</td>
    <td><?php echo $row_rsConfig['fecha_inicio']; ?></td>
    <td><?php 
// Show IF Conditional region1 
if (@$row_rsConfig['fecha_final'] <=  date('Y-m-d H:i:s') or $permitir==1) {
?>
      <a href="../pp.php?mod=crearVotacion&amp;id=<?php echo $row_rsConfig['id']; ?>&amp;KT_back=1">Editar</a>
      <?php } 
// endif Conditional region1
?></td>
  </tr>
  <tr>
    <td>Fecha Final votaci&oacute;n</td>
    <td><?php echo $row_rsConfig['fecha_final']; ?></td>
    <td><?php 
// Show IF Conditional region2 
if (@$row_rsConfig['fecha_final'] <=  date('Y-m-d H:i:s') or $permitir==1) {
?>
        <a href="../pp.php?mod=crearVotacion&amp;id=<?php echo $row_rsConfig['id']; ?>&amp;KT_back=1">Editar</a>
        <?php } 
// endif Conditional region2
?></td>
  </tr>
  <tr>
    <td>Archivo de Delegados</td>
    <td><a href="../../imagenes/<?php echo $row_rsConfig['archivo']; ?>" target="_blank"><?php echo $row_rsConfig['archivo']; ?></a></td>
    <td><?php 
// Show IF Conditional region3 
if (@$row_rsConfig['fecha_final'] <=  date('Y-m-d H:i:s') or $permitir==1) {
?>
        <a href="../pp.php?mod=crearVotacion2&amp;id=<?php echo $row_rsConfig['id']; ?>&amp;KT_back=1">Editar</a>
        <?php } 
// endif Conditional region3
?></td>
  </tr>
  <tr>
    <td>Archivo de Usuarios Elecciones</td>
    <td><a href="../../imagenes/<?php echo $row_rsConfig['archivo2']; ?>" target="_blank"><?php echo $row_rsConfig['archivo2']; ?></a></td>
    <td><?php 
// Show IF Conditional region4 
if (@$row_rsConfig['fecha_final'] <=  date('Y-m-d H:i:s') or $permitir==1) {
?>
        <a href="../pp.php?mod=crearVotacion3&amp;id=<?php echo $row_rsConfig['id']; ?>&amp;KT_back=1">Editar</a>
        <?php } 
// endif Conditional region4
?></td>
  </tr>
</table>
</body>
</html>
<?php
mysql_free_result($rsConfig);
?>
