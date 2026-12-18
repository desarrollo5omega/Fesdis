<?php ini_set('memory_limit','2000M'); ?>
<?php ini_set('pcre.recursion_limit','100000000'); ?>
<?php ini_set('pcre.backtrack_limit','100000000'); ?>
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

mysql_select_db($database_conexion_BBVA, $conexion_BBVA);
$query_rsMensajes = "SELECT mensajes.nombre, mensajes.cedula, mensajes.telefono, mensajes.email, mensajes.ciudad, mensajes.asunto, mensajes.comentario, mensajes.fecha, mensajes.id FROM mensajes ORDER BY id DESC";
$rsMensajes = mysql_query($query_rsMensajes, $conexion_BBVA) or die(mysql_error());
$row_rsMensajes = mysql_fetch_assoc($rsMensajes);
$totalRows_rsMensajes = mysql_num_rows($rsMensajes);
?><?php 
if($_GET['excel']==1){
  header("Content-type: application/vnd.ms-excel");
  header("Content-Disposition:  filename=\"mensajes.xls\";");
}
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin t&iacute;tulo</title>
</head>

<body>
<table border="1">
  <tr>
    <td><strong>ID</strong></td>
    <td><strong>nombre</strong></td>
    <td><strong>cedula</strong></td>
    <td><strong>telefono</strong></td>
    <td><strong>email</strong></td>
    <td><strong>ciudad</strong></td>
    <td><strong>asunto</strong></td>
    <td><strong>comentario</strong></td>
    <td><strong>fecha</strong></td>
  </tr>
  <?php do { ?>
    <tr>
      <td height="40"><?php echo $row_rsMensajes['id']; ?></td>
      <td><?php echo $row_rsMensajes['nombre']; ?></td>
      <td><?php echo $row_rsMensajes['cedula']; ?></td>
      <td><?php echo $row_rsMensajes['telefono']; ?></td>
      <td><?php echo $row_rsMensajes['email']; ?></td>
      <td><?php echo $row_rsMensajes['ciudad']; ?></td>
      <td><?php echo $row_rsMensajes['asunto']; ?></td>
      <td><?php echo ($row_rsMensajes['comentario']); ?></td>
      <td><?php echo $row_rsMensajes['fecha']; ?></td>
    </tr>
    <?php } while ($row_rsMensajes = mysql_fetch_assoc($rsMensajes)); ?>
</table>
</body>
</html>
<?php
mysql_free_result($rsMensajes);
?>
