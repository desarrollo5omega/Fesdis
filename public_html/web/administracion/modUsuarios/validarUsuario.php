<?php require_once('../../Connections/conexion_BBVA.php'); ?>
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

$colname_rsUsuario = "-1";
if (isset($_GET['id_Usuario'])) {
  $colname_rsUsuario = $_GET['id_Usuario'];
}
mysql_select_db($database_conexion_BBVA, $conexion_BBVA);
$query_rsUsuario = sprintf("SELECT * FROM usuarios WHERE id_Usuario = %s", GetSQLValueString($colname_rsUsuario, "int"));
$rsUsuario = mysql_query($query_rsUsuario, $conexion_BBVA) or die(mysql_error());
$row_rsUsuario = mysql_fetch_assoc($rsUsuario);
$totalRows_rsUsuario = mysql_num_rows($rsUsuario);
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
<meta http-equiv="refresh" content="0;url=../pp.php?mod=listarUsuario"> 
</head>

<body>
<?php 
if($row_rsUsuario['activo']==1 and $_GET['activo']!=1){
	
//envio activación de usuario
?>


<?php  

$usuario = $row_rsUsuario['usuario'];
$password = $row_rsUsuario['password'];
$correo = $row_rsUsuario['correo'];

?>
<iframe src="http://www.omegawebsystems.com/bbva/validarUsuario2.php?usuario=<?php echo $usuario ?>&amp;password=<?php echo $password ?>&amp;correo=<?php echo $correo?>" style=" visibility:hidden;">

</iframe>
<?php }?>
</body>
</html>
<?php
mysql_free_result($rsUsuario);
?>