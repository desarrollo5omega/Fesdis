<?php require_once('../../Connections/junta.php'); ?>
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

mysql_select_db($database_junta, $junta);
$query_rsRegistros = "SELECT * FROM registro_revisoria";
$rsRegistros = mysql_query($query_rsRegistros, $junta) or die(mysql_error());
$row_rsRegistros = mysql_fetch_assoc($rsRegistros);
$totalRows_rsRegistros = mysql_num_rows($rsRegistros);

if($_GET['tipo']==2){
$tipo="control_social";
}
if($_GET['tipo']==3){
$tipo="apelaciones";
}

?><?php 
if($_GET['excel']==1){
  header("Content-type: application/vnd.ms-excel");
  header("Content-Disposition:  filename=\"revisoria.xls\";");
}
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Comites</title>
</head>

<body>
<table border="1" cellpadding="3" cellspacing="0">
  <tr>
    <td>ID</td>
    <td>empresa</td>
    <td>nit</td>
    <td>correo</td>
    <td>principal</td>
    <td>suplente</td>
    <td>horas</td>
    <td>valor</td>
  </tr>
  <?php do { ?>
    <tr>
      <td><?php echo $row_rsRegistros['id']; ?></td>
      <td><?php echo $row_rsRegistros['empresa']; ?></td>
      <td><?php echo $row_rsRegistros['nit']; ?></td>
      <td><?php echo $row_rsRegistros['correo']; ?></td>
      <td><?php echo $row_rsRegistros['principal']; ?></td>
      <td><?php echo $row_rsRegistros['suplente']; ?></td>
      <td><?php echo $row_rsRegistros['horas']; ?></td>
      <td><?php echo $row_rsRegistros['valor']; ?></td>
    </tr>
    <?php } while ($row_rsRegistros = mysql_fetch_assoc($rsRegistros)); ?>
</table>
</body>
</html>
<?php
mysql_free_result($rsRegistros);
?>
