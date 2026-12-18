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

mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsSolicitudes = "SELECT * FROM solicitud_claves ORDER BY id DESC";
$rsSolicitudes = mysql_query($query_rsSolicitudes, $eleccionesBBVA) or die(mysql_error());
$row_rsSolicitudes = mysql_fetch_assoc($rsSolicitudes);
$totalRows_rsSolicitudes = mysql_num_rows($rsSolicitudes);
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
<link href="../estilosSWBBVA.css?v=<?php echo $v; ?>" rel="stylesheet" type="text/css" />
</head>

<body>
<p align="center" class="contenidosBlanco">Gracias por contactarnos, en breve nos comunicaremos con ud.</p>
<p align="center">
  <input type="button" name="button" id="button" value="Regresar" onclick="window.location = '../index.php' " />
</p>
<iframe style="visibility:hidden;" width="1" height="1" src="http://www.omegawebsystems.com/bbva/envioClaveElecciones.php?nombre=<?php echo $row_rsSolicitudes['nombre'] ?>&cedula=<?php echo $row_rsSolicitudes['cedula'] ?>&email=<?php echo $row_rsSolicitudes['email'] ?>&empresa=<?php echo $row_rsSolicitudes['empresa']; ?>&f=<?php echo microtime(); ?>"></iframe>

</body>
</html>
<?php
mysql_free_result($rsSolicitudes);
?>
