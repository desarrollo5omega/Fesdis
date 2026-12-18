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
$query_rsPlanchas = "SELECT * FROM planchas";
$rsPlanchas = mysql_query($query_rsPlanchas, $junta) or die(mysql_error());
$row_rsPlanchas = mysql_fetch_assoc($rsPlanchas);
$totalRows_rsPlanchas = mysql_num_rows($rsPlanchas);
?><?php 
if($_GET['excel']==1){
  header("Content-type: application/vnd.ms-excel");
  header("Content-Disposition:  filename=\"junta_directiva.xls\";");
}
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Planchas</title>
</head>

<body>
<table border="1" cellpadding="3" cellspacing="0">
  <tr>
    <td>ID</td>
    <td>Cedula</td>
    <td>Nombre</td>
    <td>Correo</td>
    <td>cedula1 principal</td>
    <td>nombre1 principal</td>
    <td>email1 principal</td>
    <td>cedula2 principal</td>
    <td>nombre2 principal</td>
    <td>email2 principal</td>
    <td>cedula3 principal</td>
    <td>nombre3 principal</td>
    <td>email3 principal</td>
    <td>cedula4 principal</td>
    <td>nombre4 principal</td>
    <td>email4 principal</td>
    <td>cedula5 principal</td>
    <td>nombre5 principal</td>
    <td>email5 principal</td>
    <td>cedula6 suplente</td>
    <td>nombre6 suplente</td>
    <td>email6 suplente</td>
    <td>cedula7 suplente</td>
    <td>nombre7 suplente</td>
    <td>email7 suplente</td>
    <td>cedula8 suplente</td>
    <td>nombre8 suplente</td>
    <td>email8 suplente</td>
    <td>cedula9 suplente</td>
    <td>email9 suplente</td>
    <td>nombre9 suplente</td>
    <td>cedula10 suplente</td>
    <td>nombre10 suplente</td>
    <td>email10 suplente</td>
  </tr>
  <?php do { ?>
    <tr>
      <td height="30"><?php echo $row_rsPlanchas['id']; ?></td>
      <td><?php echo $row_rsPlanchas['cedula']; ?></td>
      <td><?php echo $row_rsPlanchas['nombre']; ?></td>
      <td><?php echo $row_rsPlanchas['correo']; ?></td>
      <td><?php echo $row_rsPlanchas['cedula1']; ?></td>
      <td><?php echo $row_rsPlanchas['nombre1']; ?></td>
      <td><?php echo $row_rsPlanchas['email1']; ?></td>
      <td><?php echo $row_rsPlanchas['cedula2']; ?></td>
      <td><?php echo $row_rsPlanchas['nombre2']; ?></td>
      <td><?php echo $row_rsPlanchas['email2']; ?></td>
      <td><?php echo $row_rsPlanchas['cedula3']; ?></td>
      <td><?php echo $row_rsPlanchas['nombre3']; ?></td>
      <td><?php echo $row_rsPlanchas['email3']; ?></td>
      <td><?php echo $row_rsPlanchas['cedula4']; ?></td>
      <td><?php echo $row_rsPlanchas['nombre4']; ?></td>
      <td><?php echo $row_rsPlanchas['email4']; ?></td>
      <td><?php echo $row_rsPlanchas['cedula5']; ?></td>
      <td><?php echo $row_rsPlanchas['nombre5']; ?></td>
      <td><?php echo $row_rsPlanchas['email5']; ?></td>
      <td><?php echo $row_rsPlanchas['cedula6']; ?></td>
      <td><?php echo $row_rsPlanchas['nombre6']; ?></td>
      <td><?php echo $row_rsPlanchas['email6']; ?></td>
      <td><?php echo $row_rsPlanchas['cedula7']; ?></td>
      <td><?php echo $row_rsPlanchas['nombre7']; ?></td>
      <td><?php echo $row_rsPlanchas['email7']; ?></td>
      <td><?php echo $row_rsPlanchas['cedula8']; ?></td>
      <td><?php echo $row_rsPlanchas['nombre8']; ?></td>
      <td><?php echo $row_rsPlanchas['email8']; ?></td>
      <td><?php echo $row_rsPlanchas['cedula9']; ?></td>
      <td><?php echo $row_rsPlanchas['email1']; ?></td>
      <td><?php echo $row_rsPlanchas['nombre9']; ?></td>
      <td><?php echo $row_rsPlanchas['cedula10']; ?></td>
      <td><?php echo $row_rsPlanchas['nombre10']; ?></td>
      <td><?php echo $row_rsPlanchas['email10']; ?></td>
    </tr>
    <?php } while ($row_rsPlanchas = mysql_fetch_assoc($rsPlanchas)); ?>
</table>
</body>
</html>
<?php
mysql_free_result($rsPlanchas);
?>
