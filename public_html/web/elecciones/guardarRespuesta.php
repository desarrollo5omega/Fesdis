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
$candidato = $_POST['candidato'];
//echo "<br />";
$usuario = $_SESSION['id'];
//echo $usuario;
//echo "<br />";
$fecha = date('Y-m-d H:i:s');
//echo "<br />";
$opinion = $_POST['opinion'];
$mal = array(',',';','*','-','@','(',')','+','%','&','=','{','}','\'','"',"'");
$bien = array('','','','','','','','','','','','','','','',"");
$opinion = str_replace($mal, $bien, $opinion);
$opinion = eregi_replace("[\n|\r|\n\r]",'',$opinion);
$opinion = utf8_encode($opinion);

$ip = $_SERVER['REMOTE_ADDR'];
$isp = getHostByAddr($ip);
$zona = $_POST['zona'];

if($candidato != '' and $usuario != '' and $fecha != '' and $row_rsUsuario['estado']!=1){
	mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
	$query = "INSERT INTO resultados (candidato,usuario,fecha,opinion,ip,isp,zona) VALUES ('$candidato','$usuario','$fecha','$opinion','$ip','$isp','$zona')";
	mysql_query($query, $eleccionesBBVA) or die(mysql_error());
	
	$id = mysql_insert_id();
	
	mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
	$query = "UPDATE usuarios_elecciones SET estado = 1 WHERE id = '$usuario'";
	mysql_query($query, $eleccionesBBVA) or die(mysql_error());
}
?>
<?php 
$_SESSION['nombre']=$row_rsUsuario['nombre'];
$_SESSION['correo']=$row_rsUsuario['correo'];
$_SESSION['voto']=$id;
//$link = "elecciones.php?mod=gracias&id=".$id."&nombre=".$row_rsUsuario['nombre']."&correo=".$row_rsUsuario['correo'];
$link = "elecciones.php?mod=gracias";
if($id == ''){
	$link = "elecciones.php";
?>
	<script type="text/javascript">
    	alert('No se pudo registrar el voto');
    </script>
<?php
}//if($id == ''){
?>
<link href="estilos.css" rel="stylesheet" type="text/css" />
<link rel="shortcut icon" href="/favicon.ico" type="image/x-icon">
<link rel="icon" href="/favicon.ico" type="image/x-icon">
</head>
<body>

<div align="center">
  <div><img src="imagenes/loading.gif" /></div>
  <div class="bienvenido_votacion2">Guardando su voto. por favor espere.</div>
</div>

<script type="text/javascript">
MM_goToURL('parent','<?php echo $link; ?>');
</script>

</body>
</html>
<?php
mysql_free_result($rsUsuario);

mysql_free_result($rsClave);
?>
