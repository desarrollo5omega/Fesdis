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

$colname_rsLogin = "-1";
if (isset($_POST['cedula'])) {
  $colname_rsLogin = $_POST['cedula'];
}
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsLogin = sprintf("SELECT * FROM usuarios_elecciones WHERE cedula = %s", GetSQLValueString($colname_rsLogin, "text"));
$rsLogin = mysql_query($query_rsLogin, $eleccionesBBVA) or die(mysql_error());
$row_rsLogin = mysql_fetch_assoc($rsLogin);
$totalRows_rsLogin = mysql_num_rows($rsLogin);

$id = $row_rsLogin['id'];
$usuario = $id;
$_SESSION['id'] = $id;

//liberar
  mxi_includes_start("liberar.php");
  require(basename("liberar.php"));
  mxi_includes_end();
//liberar



$colname_rsValidar = "-1";
if (isset($_POST['cedula'])) {
  $colname_rsValidar = $_POST['cedula'];
}
$colname2_rsValidar = "-1";
if (isset($_POST['clave'])) {
  $colname2_rsValidar = $_POST['clave'];
}
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsValidar = sprintf("SELECT * FROM usuarios_elecciones WHERE cedula = %s AND clave = %s", GetSQLValueString($colname_rsValidar, "text"),GetSQLValueString($colname2_rsValidar, "text"));
$rsValidar = mysql_query($query_rsValidar, $eleccionesBBVA) or die(mysql_error());
$row_rsValidar = mysql_fetch_assoc($rsValidar);
$totalRows_rsValidar = mysql_num_rows($rsValidar);
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title></title>
<?php if($totalRows_rsValidar > 0 and $row_rsValidar['activo']==1 and $row_rsValidar['estado']!=1){?>
<script type="text/javascript">
//document.location = 'elecciones.php?mod=actualizar&id=<?php //echo $row_rsValidar['id']; ?>';
document.location = 'elecciones.php?mod=actualizar';
</script>
<?php }else{?>
	<?php if($totalRows_rsValidar == 0){ ?>
    <script type="text/javascript">
    document.location = 'login.php?mod=login&error=1';
    </script>
    <?php }?>
	<?php if($row_rsValidar['activo']!=1){ ?>
    <script type="text/javascript">
    document.location = 'login.php?mod=login&error=2';
    </script>
    <?php }?> 
	<?php if($row_rsValidar['estado']==1){ ?>
    <script type="text/javascript">
    document.location = 'login.php?mod=login&error=3';
    </script>
    <?php }?>        
<?php }?>
</head>

<body>
</body>
</html>
<?php
mysql_free_result($rsValidar);
?>
