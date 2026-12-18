<?php require_once('../Connections/eleccionesBBVA.php'); ?>
<?php date_default_timezone_set('America/Bogota'); ?>
<?php session_start(); ?>
<?php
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

$colname_rsUsuario = "-1";
if (isset($_SESSION['id'])) {
  $colname_rsUsuario = $_SESSION['id'];
}
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsUsuario = sprintf("SELECT * FROM usuarios_elecciones WHERE id = %s", GetSQLValueString($colname_rsUsuario, "int"));
$rsUsuario = mysql_query($query_rsUsuario, $eleccionesBBVA) or die(mysql_error());
$row_rsUsuario = mysql_fetch_assoc($rsUsuario);
$totalRows_rsUsuario = mysql_num_rows($rsUsuario);


mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsVotacion = "SELECT * FROM votacion";
$rsVotacion = mysql_query($query_rsVotacion, $eleccionesBBVA) or die(mysql_error());
$row_rsVotacion = mysql_fetch_assoc($rsVotacion);
$totalRows_rsVotacion = mysql_num_rows($rsVotacion);

?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
<?php 
$anio = date("Y");

	if($_SESSION['id']==''){
?>
<script type="text/javascript">
	document.location = 'login.php';
</script>
<?php }?>
<?php 
	$hoy = date('Y-m-d H:i:s');
	if($hoy >= $row_rsVotacion['fecha_final']){
?>
<script type="text/javascript">
alert('<?php echo utf8_encode("El proceso electoral para la elección  de delegados a la Asamblea Felevapan ".$anio." ha Finalizado."); ?>');
document.location = 'login.php';
</script>
<?php }?>
<?php 
	if($hoy < $row_rsVotacion['fecha_inicio']){
?>
<script type="text/javascript">
alert('<?php echo utf8_encode("El proceso electoral para la elección de Delegados a la Asamblea Felevapan ".$anio." no ha iniciado."); ?>');
document.location = 'login.php';
</script>
<?php }?>
<?php if($totalRows_rsVoto > 0){?>
<script type="text/javascript">
alert('Usted ya voto');
document.location = 'login.php';
</script>
<?php }?>
<?php if($row_rsUsuario['estado']==1){?>
<script type="text/javascript">
alert('El usuario ya votó');
document.location = 'login.php';
</script>
<?php }?>
</head>
<body>
</body>
</html>
