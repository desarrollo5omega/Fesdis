<?php require_once('Connections/junta.php'); ?>
<?php
// Require the MXI classes
require_once ('includes/mxi/MXI.php');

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


$colname_rsUsuario = "-1";
if (isset($_GET['cedula'])) {
  $colname_rsUsuario = $_GET['cedula'];
}
mysql_select_db($database_junta, $junta);
$query_rsUsuario = sprintf("SELECT * FROM planchas WHERE cedula = %s", GetSQLValueString($colname_rsUsuario, "text"));
$rsUsuario = mysql_query($query_rsUsuario, $junta) or die(mysql_error());
$row_rsUsuario = mysql_fetch_assoc($rsUsuario);
$totalRows_rsUsuario = mysql_num_rows($rsUsuario);

$colname_rsRegistro = "-1";
if (isset($_GET['cedula'])) {
  $colname_rsRegistro = $_GET['cedula'];
}
mysql_select_db($database_junta, $junta);
$query_rsRegistro = sprintf("SELECT * FROM registro WHERE cedula = %s AND tipo = '".$_GET['tipo']."' ", GetSQLValueString($colname_rsRegistro, "text"));
$rsRegistro = mysql_query($query_rsRegistro, $junta) or die(mysql_error());
$row_rsRegistro = mysql_fetch_assoc($rsRegistro);
$totalRows_rsRegistro = mysql_num_rows($rsRegistro);


if($_GET['tipo']==4){
	$colname_rsRegistro = "-1";
	if (isset($_GET['id'])) {
	  $colname_rsRegistro = $_GET['id'];
	}
	mysql_select_db($database_junta, $junta);
	$query_rsRegistro = sprintf("SELECT * FROM registro_revisoria WHERE id = %s ", GetSQLValueString($colname_rsRegistro, "text"));
	$rsRegistro = mysql_query($query_rsRegistro, $junta) or die(mysql_error());
	$row_rsRegistro = mysql_fetch_assoc($rsRegistro);
	$totalRows_rsRegistro = mysql_num_rows($rsRegistro);
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
</head>

<body>
<?php  

$cedula = $row_rsUsuario['cedula'];
$nombre = $row_rsUsuario['nombre'];
$correo = $row_rsUsuario['correo'];
$id = $row_rsUsuario['id'];

$correo1 = $row_rsUsuario['email1'];
$correo2 = $row_rsUsuario['email2'];
$correo3 = $row_rsUsuario['email3'];
$correo4 = $row_rsUsuario['email4'];
$correo5 = $row_rsUsuario['email5'];
$correo6 = $row_rsUsuario['email6'];
$correo7 = $row_rsUsuario['email7'];
$correo8 = $row_rsUsuario['email8'];
$correo9 = $row_rsUsuario['email9'];
$correo10 = $row_rsUsuario['email0'];

if($_GET['tipo']==2 or $_GET['tipo']==3 or $_GET['tipo']==4){
	$cedula = $row_rsRegistro['cedula'];
	$nombre = $row_rsRegistro['nombre'];
	$correo = $row_rsRegistro['correo'];
	$id = $row_rsRegistro['id2'];
}

if($_GET['tipo']==4){
	$id = $row_rsRegistro['id'];
	$nombre = $row_rsRegistro['principal'];
}

?>
<?php
  mxi_includes_start("envioJunta2.php");
  require(basename("envioJunta2.php"));
  mxi_includes_end();
?>
</body>
</html>
<?php
mysql_free_result($rsUsuario);

mysql_free_result($rsRegistro);
?>