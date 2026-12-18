<?php error_reporting(E_ERROR | E_PARSE); ?>
<?php ini_set('memory_limit','2000M'); ?>
<?php ini_set('pcre.recursion_limit','100000000'); ?>
<?php ini_set('pcre.backtrack_limit','100000000'); ?>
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
$query_rsDelegados = "SELECT *, zonas.zona AS nombrezona, registro_candidatos.id AS idRegistro, zonas.id AS idZona FROM registro_candidatos LEFT JOIN zonas ON zonas.id = registro_candidatos.zona1 ORDER BY zonas.id ASC, registro_candidatos.id ASC";
$rsDelegados = mysql_query($query_rsDelegados, $eleccionesBBVA) or die(mysql_error());
$row_rsDelegados = mysql_fetch_assoc($rsDelegados);
$totalRows_rsDelegados = mysql_num_rows($rsDelegados);
?>
<?php 
if($_GET['excel']==1){
  header("Content-type: application/vnd.ms-excel");
  header("Content-Disposition:  filename=\"reporteDelegados.xls\";");
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
<?php if($_GET['excel']!=1){?>
<link href="../../estilosSWBBVA.css?v=<?php echo $v; ?>" rel="stylesheet" type="text/css" />
<?php }?>
</head>

<body>
<table width="100%" border="1" cellpadding="3" bordercolor="#000000" class="contenidos12">
  <?php if($_GET['excel']!=1){?>
  <tr>
    <td colspan="15" ><table width="100%" border="0" cellspacing="0" cellpadding="0" background="../../elecciones/imagenes/nuevo/fondo.jpg">
        <tr>
          <td><img src="../../elecciones/imagenes/nuevo/banner-resultados-2013.png" width="500" height="155" /></td>
        </tr>
      </table></td>
  </tr>
  <?php }?>
  <tr>
    <td><strong>N&uacute;mero <br />
  Inscripci&oacute;n</strong></td>
    <td><strong>Delegado</strong></td>
    <td><strong>Fecha</strong></td>
    <td><strong>C&eacute;dula</strong></td>
    <td><strong>Nombre</strong></td>
    <td><strong>Ubicaci&oacute;n Laboral</strong></td>
    <td><strong>Sucursal</strong></td>
    <td><strong>Dependencia</strong></td>
    <td><strong>Ciudad</strong></td>
    <td><strong>Tel&eacute;fono <br />
    fijo</strong></td>
    <td><strong>Tel&eacute;fono <br />
    celular</strong></td>
    <td><strong>Correo <br />
  el&eacute;ctronico</strong></td>
    <td><strong>Zona</strong></td>
    <td><strong>Comentario</strong></td>
    <td><strong>Propuestas</strong></td>
  </tr>
  <?php do { ?>
      <tr>
        <td><?php echo $row_rsDelegados['idRegistro']; ?></td>
        <td>Principal</td>
        <td><?php echo $row_rsDelegados['fecha']; ?></td>
        <td><?php echo $row_rsDelegados['cedula1']; ?></td>
        <td><?php echo $row_rsDelegados['nombre1']; ?></td>
        <td><?php echo $row_rsDelegados['ubicacion1']; ?></td>
        <td><?php echo $row_rsDelegados['sucursal1']; ?></td>
        <td><?php echo $row_rsDelegados['dependencia1']; ?></td>
        <td><?php echo $row_rsDelegados['ciudad1']; ?></td>
        <td><?php echo $row_rsDelegados['telefono1']; ?></td>
        <td><?php echo $row_rsDelegados['celular1']; ?></td>
        <td><?php echo $row_rsDelegados['correo1']; ?></td>
        <td><?php echo $row_rsDelegados['nombrezona']; ?></td>
        <td><?php echo utf8_decode($row_rsDelegados['descripcion1']); ?></td>
        <td><?php echo utf8_decode($row_rsDelegados['propuestas']); ?></td>
      </tr>
    <tr>
      <td><?php echo $row_rsDelegados['idRegistro']; ?></td>
      <td>Suplente</td>
      <td><?php echo $row_rsDelegados['fecha']; ?></td>
      <td><?php echo $row_rsDelegados['cedula2']; ?></td>
      <td><?php echo $row_rsDelegados['nombre2']; ?></td>
      <td><?php echo $row_rsDelegados['ubicacion2']; ?></td>
      <td><?php echo $row_rsDelegados['sucursal2']; ?></td>
      <td><?php echo $row_rsDelegados['dependencia2']; ?></td>
      <td><?php echo $row_rsDelegados['ciudad2']; ?></td>
      <td><?php echo $row_rsDelegados['telefono2']; ?></td>
      <td><?php echo $row_rsDelegados['celular2']; ?></td>
      <td><?php echo $row_rsDelegados['correo2']; ?></td>
      <td><?php echo $row_rsDelegados['nombrezona']; ?></td>
      <td><?php echo utf8_decode($row_rsDelegados['descripcion2']); ?></td>
      <td><?php echo utf8_decode($row_rsDelegados['propuestas']); ?></td>
    </tr>
    <?php } while ($row_rsDelegados = mysql_fetch_assoc($rsDelegados)); ?>
</table>
</body>
</html>
<?php
mysql_free_result($rsDelegados);
?>
