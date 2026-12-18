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

$colname_rsRegistros = "-1";
if (isset($_GET['tipo'])) {
  $colname_rsRegistros = $_GET['tipo'];
}
mysql_select_db($database_junta, $junta);
$query_rsRegistros = sprintf("SELECT * FROM registro WHERE tipo = %s", GetSQLValueString($colname_rsRegistros, "int"));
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
  header("Content-Disposition:  filename=\"comite_".$tipo.".xls\";");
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
    <td>cedula</td>
    <td>nombre</td>
    <td>profesion</td>
    <td>tiempo profesion</td>
    <td>empresa</td>
    <td>cargo</td>
    <td>cargos sector solidario</td>
    <td>entidad solidaria</td>
    <td>tiempo en el sector solidario</td>
    <td>correo el&eacute;ctronico</td>
  </tr>
  <?php do { ?>
    <tr>
      <td><?php echo $row_rsRegistros['id2']; ?></td>
      <td><?php echo $row_rsRegistros['cedula']; ?></td>
      <td><?php echo $row_rsRegistros['nombre']; ?></td>
      <td><?php echo $row_rsRegistros['profesion']; ?></td>
      <td><?php echo $row_rsRegistros['tiempo']; ?></td>
      <td><?php echo $row_rsRegistros['empresa']; ?></td>
      <td><?php echo $row_rsRegistros['cargo']; ?></td>
      <td><?php echo $row_rsRegistros['cargos']; ?></td>
      <td><?php echo $row_rsRegistros['entidad']; ?></td>
      <td><?php echo $row_rsRegistros['tiempo2']; ?></td>
      <td><?php echo $row_rsRegistros['correo']; ?></td>
    </tr>
    <?php } while ($row_rsRegistros = mysql_fetch_assoc($rsRegistros)); ?>
</table>
</body>
</html>
<?php
mysql_free_result($rsRegistros);
?>
