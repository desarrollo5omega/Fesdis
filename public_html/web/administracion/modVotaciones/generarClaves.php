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
$query_rsUsuarios = "SELECT * FROM usuarios_elecciones";
$rsUsuarios = mysql_query($query_rsUsuarios, $eleccionesBBVA) or die(mysql_error());
$row_rsUsuarios = mysql_fetch_assoc($rsUsuarios);
$totalRows_rsUsuarios = mysql_num_rows($rsUsuarios);
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
<link href="../../estilosSWBBVA.css?v=<?php echo $v; ?>" rel="stylesheet" type="text/css" />
</head>

<body>
<div align="center">
  <p>&nbsp;</p>
  <p class="contenidos14"><strong>&iquest;Desea generar claves para todos los votantes?
    </strong><br />
  (Las nuevas claves reemplazaran las actuales)</p>
  <form id="form1" name="form1" method="post" action="">
    <label>
      <input type="submit" name="GENERAR" id="GENERAR" value="GENERAR" />
    </label>
  </form>
  
  
<?php if($_POST['GENERAR']!=''){ ?>  
<?php do { ?>
<?php 
$clave = "";
$clave = rand(1000,9999);
$clave = str_pad($clave, 4, "0", STR_PAD_LEFT);

//actualizar clave
$id = $row_rsUsuarios['id'];
if($id!=''){
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query = "UPDATE usuarios_elecciones SET clave='$clave' WHERE id = '$id'";
mysql_query($query, $eleccionesBBVA) or die(mysql_error());
}
//actualizar clave
?>
<?php } while ($row_rsUsuarios = mysql_fetch_assoc($rsUsuarios)); ?>
<p class="contenidos14"><strong><?php echo $totalRows_rsUsuarios; ?> claves generadas <a href="exportarVotantes.php?excel=1" target="_blank">EXPORTAR</a></strong></p>
<?php }?>
</div>
</body>
</html>
<?php
mysql_free_result($rsUsuarios);
?>