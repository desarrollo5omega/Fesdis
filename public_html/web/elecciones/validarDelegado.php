<?php error_reporting(E_ERROR | E_PARSE); ?>
<?php 
$fecha = $_POST['fecha'];
$cedula1 = $_POST['cedula1'];
$nombre1 = $_POST['nombre1'];
$ubicacion1 = $_POST['ubicacion1'];
$telefono1 = $_POST['telefono1'];
$celular1 = $_POST['celular1'];
$correo1 = $_POST['correo1'];
$zona1 = $_POST['zona1'];
$descripcion1 = $_POST['descripcion1'];
$sucursal1 = $_POST['sucursal1'];
$dependencia1 = $_POST['dependencia1'];
$residencial1 = $_POST['residencial1'];
$ciudad1 = $_POST['ciudad1'];

$cedula2 = $_POST['cedula2'];
$nombre2 = $_POST['nombre2'];
$ubicacion2 = $_POST['ubicacion2'];
$telefono2 = $_POST['telefono2'];
$celular2 = $_POST['celular2'];
$correo2 = $_POST['correo2'];
$zona2 = $_POST['zona2'];
$descripcion2 = $_POST['descripcion2'];
$sucursal2 = $_POST['sucursal2'];
$dependencia2 = $_POST['dependencia2'];
$residencial2 = $_POST['residencial2'];
$ciudad2 = $_POST['ciudad2'];

$propuestas = $_POST['propuestas'];

$mal = array(',',';','*','-','@','(',')','+','%','&','=','{','}','\'','"','AND','OR','and','or');
$bien = array('','','','','','','','','','','','','','','','','','','');

$propuestas = str_replace($mal, $bien, $propuestas);
$descripcion1 = str_replace($mal, $bien, $descripcion1);
$descripcion2 = str_replace($mal, $bien, $descripcion2);


$cedula1 = utf8_encode($cedula1);
$nombre1 = utf8_encode($nombre1);
$ubicacion1 = utf8_encode($ubicacion1);
$sucursal1 = utf8_encode($sucursal1);
$dependencia1 = utf8_encode($dependencia1);
$residencial1 = utf8_encode($residencial1);
$ubicacion1 = utf8_encode($ubicacion1);
$ciudad1 = utf8_encode($ciudad1);
$telefono1 = utf8_encode($telefono1);
$celular1 = utf8_encode($celular1);
$correo1 = utf8_encode($correo1);
$zona1 = utf8_encode($zona1);

$cedula2 = utf8_encode($cedula2);
$nombre2 = utf8_encode($nombre2);
$ubicacion2 = utf8_encode($ubicacion2);
$sucursal2 = utf8_encode($sucursal2);
$dependencia2 = utf8_encode($dependencia2);
$residencial2 = utf8_encode($residencial2);
$ubicacion2 = utf8_encode($ubicacion2);
$ciudad2 = utf8_encode($ciudad2);
$descripcion2 = utf8_encode($descripcion2);
$telefono2 = utf8_encode($telefono2);
$celular2 = utf8_encode($celular2);
$correo2 = utf8_encode($correo2);
$zona2 = utf8_encode($zona2);

$propuestas = utf8_encode($propuestas);

?>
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

$colname_rsRegistro = "-1";
if (isset($_POST['cedula1'])) {
  $colname_rsRegistro = $_POST['cedula1'];
}
$colname2_rsRegistro = "-1";
if (isset($_POST['cedula2'])) {
  $colname2_rsRegistro = $_POST['cedula2'];
}
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsRegistro = sprintf("SELECT * FROM registro_candidatos WHERE cedula1 = %s OR cedula2 = %s OR cedula1 = %s OR cedula2 = %s", GetSQLValueString($colname_rsRegistro, "text"),GetSQLValueString($colname_rsRegistro, "text"),GetSQLValueString($colname2_rsRegistro, "text"),GetSQLValueString($colname2_rsRegistro, "text"));
$rsRegistro = mysql_query($query_rsRegistro, $eleccionesBBVA) or die(mysql_error());
$row_rsRegistro = mysql_fetch_assoc($rsRegistro);
$totalRows_rsRegistro = mysql_num_rows($rsRegistro);



?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
<?php if($totalRows_rsRegistro > 0){?>
<script type="text/javascript">
alert('El Delegado o el Suplente ya se encuentran registrados');
history.back();
</script>
<?php }?>
<?php if($totalRows_rsRegistro == 0){
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query = "INSERT INTO registro_candidatos (fecha,
cedula1,nombre1,ubicacion1,residencial1,ciudad1,telefono1,celular1,correo1,zona1,descripcion1,sucursal1,dependencia1,
cedula2,nombre2,ubicacion2,residencial2,ciudad2,telefono2,celular2,correo2,zona2,descripcion2,sucursal2,dependencia2,
propuestas
) VALUES ('$fecha',
'$cedula1','$nombre1','$ubicacion1','$residencial1','$ciudad1','$telefono1','$celular1','$correo1','$zona1','$descripcion1','$sucursal1','$dependencia1',
'$cedula2','$nombre2','$ubicacion2','$residencial2','$ciudad2','$telefono2','$celular2','$correo2','$zona2','$descripcion2','$sucursal2','$dependencia2',
'$propuestas')";
mysql_query($query, $eleccionesBBVA) or die(mysql_error());
$id = mysql_insert_id();
?>
<meta http-equiv="refresh" content="0;url=elecciones.php?mod=exitoRegistro&nombre1=<?php echo $nombre1 ?>&correo1=<?php echo $correo1 ?>&nombre2=<?php echo $nombre2 ?>&correo2=<?php echo $correo2 ?>&id=<?php echo $id ?>">
<?php }?>
</head>
<body>
</body>
</html>
<?php
mysql_free_result($rsRegistro);
?>