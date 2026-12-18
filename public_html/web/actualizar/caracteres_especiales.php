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
$query_rsConfig = "SELECT * FROM usuarios_elecciones ";
$rsConfig = mysql_query($query_rsConfig, $eleccionesBBVA) or die(mysql_error());
$row_rsConfig = mysql_fetch_assoc($rsConfig);
$totalRows_rsConfig = mysql_num_rows($rsConfig);


?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
</head>

<body>
<?php 
do{
	$nombre = $row_rsConfig['nombre'];
	$id = $row_rsConfig['id'];
	if(strpos($nombre,"Ã‘")!==FALSE){
		$nombre = str_replace("Ã‘","Ñ",$nombre);
		$actualizar = " UPDATE usuarios_elecciones SET nombre='$nombre' WHERE id='$id' ";
		echo $actualizar."<br>";
		mysql_query($actualizar, $eleccionesBBVA) or die(mysql_error());
	}
	if(strpos($nombre,"ï¿½")!==FALSE){
		$nombre = str_replace("ï¿½","Ñ",$nombre);
		$actualizar = " UPDATE usuarios_elecciones SET nombre='$nombre' WHERE id='$id' ";
		echo $actualizar."<br>";
		mysql_query($actualizar, $eleccionesBBVA) or die(mysql_error());
	}
	
}while($row_rsConfig = mysql_fetch_assoc($rsConfig));
?>
</body>
</html>
