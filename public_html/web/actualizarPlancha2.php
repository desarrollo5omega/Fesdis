<?php require_once('Connections/eleccionesBBVA.php'); ?>
<?php


if (!function_exists("GetSQLValueString")) {
function GetSQLValueString($theValue, $theType, $theDefinedValue = "", $theNotDefinedValue = "") 
{
  $theValue = get_magic_quotes_gpc() ? stripslashes($theValue) : $theValue;

  $theValue = function_exists("mysql_real_escape_string") ? mysql_real_escape_string($theValue) : 

mysql_escape_string($theValue);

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
$query_rsConfig = "SELECT * FROM votacion";
$rsConfig = mysql_query($query_rsConfig, $eleccionesBBVA) or die(mysql_error());
$row_rsConfig = mysql_fetch_assoc($rsConfig);
$totalRows_rsConfig = mysql_num_rows($rsConfig);

$colname_rsZona = "-1";
if (isset($_GET['zona'])) {
  $colname_rsZona = $_GET['zona'];
}
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsZona = sprintf("SELECT * FROM zonas WHERE zona = %s", GetSQLValueString($colname_rsZona, "text"));
$rsZona = mysql_query($query_rsZona, $eleccionesBBVA) or die(mysql_error());
$row_rsZona = mysql_fetch_assoc($rsZona);
$totalRows_rsZona = mysql_num_rows($rsZona);

?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
<script type="text/javascript">
<!--
function MM_goToURL() { //v3.0
  var i, args=MM_goToURL.arguments; document.MM_returnValue = false;
  for (i=0; i<(args.length-1); i+=2) eval(args[i]+".location='"+args[i+1]+"'");
}
//-->
</script>
</head>

<body onload="MM_goToURL('parent','administracion/pp.php?mod=verConfig');return document.MM_returnValue">
<?php
$row = 1;
$archivo = $row_rsConfig['archivo2'];
$fp = fopen ("imagenes/$archivo","r");

$truncar="TRUNCATE usuarios_elecciones";
//mysql_query($truncar,$eleccionesBBVA) or die(mysql_error()); 
$primero = 0; //poner en cero para saltar la primera linea, dejar en 1 para tomar la primera linea tambien
while ($data = fgetcsv ($fp, 1000, "|"))
{
$num = count ($data);
//print " <br>";
$row++;
//echo "$row- ".$data[0]." ".$data[1];

$cedula = $data[0];
$clave = $data[1];
$nombre = $data[2];
$correo = $data[3];
$zona = $data[4];
$empresa = $data[5];
$celular = $data[6];

$estado = 0;
$activo = 1;

//$nombre = utf8_encode($nombre);
$nombre = str_replace("'","''",$nombre);
//$empresa = utf8_encode($empresa);
$empresa = str_replace("'","''",$empresa);

if($correo=="-"){
	$correo="";
}

//$zona = str_replace("ZONA ","",$zona);



if($primero != 0){
	$insertar="INSERT INTO usuarios_elecciones (cedula,clave,nombre,correo,zona,activo,estado,empresa,celular) VALUES 
('$cedula','$clave','$nombre','$correo','$zona','$activo','$estado','$empresa','$celular')";
	mysql_query($insertar,$eleccionesBBVA) or die(mysql_error()); }
	$primero = 1;
} 
fclose ($fp);

?>
</body>
</html>
<?php
mysql_free_result($rsConfig);

mysql_free_result($rsZona);
?>