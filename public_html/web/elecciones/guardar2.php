<?php error_reporting(E_ERROR | E_PARSE); ?>
<?php require_once('../Connections/eleccionesBBVA.php'); ?>
<?php session_start(); ?>
<?php
// Require the MXI classes
require_once ('../includes/mxi/MXI.php');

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
if (isset($_SESSION['usuario'])) {
  $colname_rsUsuario = $_SESSION['usuario'];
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
<title> </title>
<?php
  mxi_includes_start("seguridad.php");
  require(basename("seguridad.php"));
  mxi_includes_end();
?>
<script type="text/javascript">
function MM_goToURL() { //v3.0
  var i, args=MM_goToURL.arguments; document.MM_returnValue = false;
  for (i=0; i<(args.length-1); i+=2) eval(args[i]+".location='"+args[i+1]+"'");
}
</script>
<?php


$correo = $_POST['correo_1'];
$celular = $_POST['celular1'];
$usuario = $_SESSION['id'];

	mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
	$query = "UPDATE usuarios_elecciones SET correo='$correo', celular='$celular' WHERE id = '$usuario'";
	mysql_query($query, $eleccionesBBVA) or die(mysql_error());

?>
<?php 
$link = "elecciones.php?mod=candidatos";
?>
</head>
<body onload="MM_goToURL('parent','<?php echo $link; ?>');return document.MM_returnValue">

</body>
</html>
<?php
mysql_free_result($rsUsuario);

mysql_free_result($rsUltimo);

mysql_free_result($rsExiste);

mysql_free_result($rsClave);
?>