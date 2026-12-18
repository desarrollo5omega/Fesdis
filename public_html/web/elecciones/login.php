<?php require_once('../Connections/eleccionesBBVA.php'); ?>
<?php date_default_timezone_set('America/Bogota'); ?>
<?php session_start(); ?>
<?php
// Require the MXI classes
require_once ('../includes/mxi/MXI.php');

// Load the tNG classes
require_once('../includes/tng/tNG.inc.php');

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
$query_rsVotacion = "SELECT * FROM votacion";
$rsVotacion = mysql_query($query_rsVotacion, $eleccionesBBVA) or die(mysql_error());
$row_rsVotacion = mysql_fetch_assoc($rsVotacion);
$totalRows_rsVotacion = mysql_num_rows($rsVotacion);

$hoy = date("Y-m-d H:i:s");

?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">

<title>Elecciones Fondo de Empleados</title>
<style type="text/css">
<!--
body {
	//background-image: url(imagenes/nuevo2/Fondo-login.jpg);
	background-size:cover;
	background:#269cd8;
}
-->
</style>
<link href="../estilosSWBBVA.css" rel="stylesheet" type="text/css" />
<link href="estilos.css" rel="stylesheet" type="text/css" />
<link rel="shortcut icon" href="/favicon.ico" type="image/x-icon">
<link rel="icon" href="/favicon.ico" type="image/x-icon">
</head>

<body>
<div class="titulo_votaciones" align="center">Elecciones Delegados Asambleas <br /><span class="anio_votaciones"><?php echo date("Y"); ?> - <?php echo date("Y")+2; ?></span></div>


<?php
$paso=1;
  mxi_includes_start("paso.php");
  require(basename("paso.php"));
  mxi_includes_end();
?>
<?php
if($hoy<$row_rsVotacion['fecha_final'] and $hoy>$row_rsVotacion['fecha_inicio']){
  mxi_includes_start("loginVotaciones.php");
  require(basename("loginVotaciones.php"));
  mxi_includes_end();
}
if($hoy>$row_rsVotacion['fecha_final']){
	echo "<div align='center' class='blanco_login'>Elecciones finalizadas</div>";
}
if($hoy<$row_rsVotacion['fecha_inicio']){
	echo "<div align='center' class='blanco_login'>Las elecciones inician en ".$row_rsVotacion['fecha_inicio']."</div>";
}

if($_GET['prueba']=="1"){
	echo date("Y-m-d H:i:s");
}
?>
</body>
</html>