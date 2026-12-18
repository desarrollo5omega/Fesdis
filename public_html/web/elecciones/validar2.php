<?php error_reporting(E_ERROR | E_PARSE); ?>
<?php require_once('../Connections/eleccionesBBVA.php'); ?>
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

/*
$id = $_POST['usuario'];
if($_GET['id']!=''){
	$id = $_GET['id'];
}


$colname_rsValidar = "-1";
if (isset($_POST['cedula'])) {
  $colname_rsValidar = $_POST['cedula'];
}
$colname3_rsValidar = "-1";
if (isset($id)) {
  $colname3_rsValidar = $id;
}
$colname2_rsValidar = "-1";
if (isset($_POST['clave'])) {
  $colname2_rsValidar = $_POST['clave'];
}
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsValidar = sprintf("SELECT * FROM usuarios_elecciones WHERE cedula = %s AND clave = %s AND id = %s", GetSQLValueString($colname_rsValidar, "text"),GetSQLValueString($colname2_rsValidar, "text"),GetSQLValueString($colname3_rsValidar, "int"));
$rsValidar = mysql_query($query_rsValidar, $eleccionesBBVA) or die(mysql_error());
$row_rsValidar = mysql_fetch_assoc($rsValidar);
$totalRows_rsValidar = mysql_num_rows($rsValidar);

*/

$colname_rsLogin = "-1";
if (isset($_SESSION['id'])) {
  $colname_rsLogin = $_SESSION['id'];
}
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsLogin = sprintf("SELECT * FROM usuarios_elecciones WHERE cedula = %s", GetSQLValueString($colname_rsLogin, "text"));
$rsLogin = mysql_query($query_rsLogin, $eleccionesBBVA) or die(mysql_error());
$row_rsLogin = mysql_fetch_assoc($rsLogin);
$totalRows_rsLogin = mysql_num_rows($rsLogin);

//$usuario = $row_rsLogin['id'];
$usuario = $id;
$usuario = $_SESSION['id'];



?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title></title>
<?php if($totalRows_rsValidar > 0){?>
<?php 
$opinion = $_POST['opinion']; 
$mal = array(',',';','*','-','@','(',')','+','%','&','=','{','}','\'','"');
$bien = array('','','','','','','','','','','','','','','');
$opinion = str_replace($mal, $bien, $opinion);
$opinion = eregi_replace("[\n|\r|\n\r]",'',$opinion);
$bloqueo = 0;
?>
<script type="text/javascript">
document.location = 'guardarRespuesta.php?candidato=<?php echo $_POST['candidato']; ?>&usuario=<?php echo $id; ?>&opinion=<?php echo $opinion; ?>';
</script>
<?php }else{?>
<?php
include('liberar.php');
?>
<?php
include('bloqueos.php');
?>
<form id="form1" name="form1" method="post" action="elecciones.php?mod=confirmar2">
<input name="usuario" type="hidden" value="<?php echo $id; ?>" />
<input name="candidato" type="hidden" value="<?php echo $_POST['candidato']; ?>" />
<input name="opinion" type="hidden" value="<?php echo  $_POST['opinion']; ?>" />
</form>
<?php if($bloqueo == 1){?>
<script type="text/javascript">
document.form1.submit();
</script>
<?php }?>
<?php 
}
?>
</head>
<body>
</body>
</html>
<?php
mysql_free_result($rsValidar);

mysql_free_result($rsLogin);

mysql_free_result($rsBloqueos);
?>
