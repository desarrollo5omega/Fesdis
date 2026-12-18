<?php require_once('../Connections/eleccionesBBVA.php'); ?>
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

$colname_rsVoto = "-1";
if (isset($_SESSION['id'])) {
  $colname_rsVoto = $_SESSION['id'];
}
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsVoto = sprintf("SELECT * FROM resultados WHERE usuario = %s", GetSQLValueString($colname_rsVoto, "int"));
$rsVoto = mysql_query($query_rsVoto, $eleccionesBBVA) or die(mysql_error());
$row_rsVoto = mysql_fetch_assoc($rsVoto);
$totalRows_rsVoto = mysql_num_rows($rsVoto);


$colname_rsUsuario = "-1";
if (isset($_SESSION['id'])) {
  $colname_rsUsuario = $_SESSION['id'];
}
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsUsuario = sprintf("SELECT * FROM usuarios_elecciones WHERE id = %s", GetSQLValueString($colname_rsUsuario, "int"));
$rsUsuario = mysql_query($query_rsUsuario, $eleccionesBBVA) or die(mysql_error());
$row_rsUsuario = mysql_fetch_assoc($rsUsuario);
$totalRows_rsUsuario = mysql_num_rows($rsUsuario);
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
</head>

<body>
<table class="ancho_votacion tabla" border="0"  cellspacing="0" cellpadding="5" style="border:1px solid #E1E1E1;">
  <tr>
    <td style="border:1px solid #E1E1E1; border-right:hidden;"><img src="https://www.fesdis.com.co/images/logopequenio.png" height="80" /></td>
    <td class="bienvenido_votacion3" style="border:1px solid #E1E1E1; border-left:hidden;"><strong>CERTIFICADO ELECTORAL No. <?php echo $row_rsVoto['id'] ?></strong></td>
  </tr>
  <tr>
    <td style="border:1px solid #E1E1E1;"><strong>Documento</strong></td>
    <td style="border:1px solid #E1E1E1;"><?php echo $row_rsUsuario['cedula'] ?></td>
  </tr>
  <tr>
    <td style="border:1px solid #E1E1E1;"><strong>Nombre</strong></td>
    <td style="border:1px solid #E1E1E1;"><?php echo $row_rsUsuario['nombre'] ?></td>
  </tr>
  <tr>
    <td style="border:1px solid #E1E1E1;"><strong>Fecha</strong></td>
    <td style="border:1px solid #E1E1E1;"><?php echo $row_rsVoto['fecha'] ?></td>
  </tr>
</table>
</body>
</html>
<?php
mysql_free_result($rsVoto);

mysql_free_result($rsUsuario);
?>
