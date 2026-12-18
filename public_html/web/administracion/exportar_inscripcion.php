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
$query_rsRegistros = "SELECT * FROM registros ORDER BY id ASC";
$rsRegistros = mysql_query($query_rsRegistros, $eleccionesBBVA) or die(mysql_error());
$row_rsRegistros = mysql_fetch_assoc($rsRegistros);
$totalRows_rsRegistros = mysql_num_rows($rsRegistros);

$colname_rsZona = "-1";
if (isset($_GET['id'])) {
  $colname_rsZona = $_GET['id'];
}
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsZona = sprintf("SELECT * FROM zonas WHERE id = %s", GetSQLValueString($colname_rsZona, "int"));
$rsZona = mysql_query($query_rsZona, $eleccionesBBVA) or die(mysql_error());
$row_rsZona = mysql_fetch_assoc($rsZona);
$totalRows_rsZona = mysql_num_rows($rsZona);
?><?php
if($_GET['excel']==1){
  header("Content-type: application/vnd.ms-excel");
  header("Content-Disposition:  filename=\"inscritos.xls\";");
}
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
</head>

<body>
<table border="1">
  <tr>
    <td><strong>id</strong></td>
    <td><strong>documento</strong></td>
    <td><strong>nombre</strong></td>
    <td><strong>correo</strong></td>
    <td><strong>celular</strong></td>
    <td><strong>zona</strong></td>
    <td><strong>fecha</strong></td>
  </tr>
  <?php do { ?>
  
	<?php 
    
    $colname_rsZona = "-1";
    if (isset($row_rsRegistros['zona'])) {
      $colname_rsZona = $row_rsRegistros['zona'];
    }
    mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
    $query_rsZona = sprintf("SELECT * FROM zonas WHERE id = %s", GetSQLValueString($colname_rsZona, "int"));
    $rsZona = mysql_query($query_rsZona, $eleccionesBBVA) or die(mysql_error());
    $row_rsZona = mysql_fetch_assoc($rsZona);
    $totalRows_rsZona = mysql_num_rows($rsZona);
    
    
    ?>  
    <tr>
      <td><?php echo $row_rsRegistros['id']; ?></td>
      <td><?php echo $row_rsRegistros['documento']; ?></td>
      <td><?php echo $row_rsRegistros['nombre']; ?></td>
      <td><?php echo $row_rsRegistros['correo']; ?></td>
      <td><?php echo $row_rsRegistros['celular']; ?></td>
      <td><?php echo $row_rsZona['zona']; ?></td>
      <td><?php echo $row_rsRegistros['fecha']; ?></td>
    </tr>
    <?php } while ($row_rsRegistros = mysql_fetch_assoc($rsRegistros)); ?>
</table>
</body>
</html>
<?php
mysql_free_result($rsRegistros);

mysql_free_result($rsZona);

mysql_free_result($rsUsuarios);
?>
