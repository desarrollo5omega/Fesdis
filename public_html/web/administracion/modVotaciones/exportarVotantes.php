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

$f1="";
if($_GET['estado']!=""){
	$estado = $_GET['estado'];
	$f1= " AND estado='$estado' ";
}

mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsVotantes = "SELECT * FROM usuarios_elecciones WHERE 1 $f1 ";
$rsVotantes = mysql_query($query_rsVotantes, $eleccionesBBVA) or die(mysql_error());
$row_rsVotantes = mysql_fetch_assoc($rsVotantes);
$totalRows_rsVotantes = mysql_num_rows($rsVotantes);
?>
<?php
if($_GET['excel']==1){
  header("Content-type: application/vnd.ms-excel");
  header("Content-Disposition:  filename=\"votantes.xls\";");
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
</head>

<body>
<table border="1" cellpadding="3" bordercolor="#000000">
  <tr>
    <td><strong>cedula</strong></td>
    <td><strong>clave</strong></td>
    <td><strong>nombre</strong></td>
    <td><strong>correo</strong></td>
    <td><strong>celular</strong></td>
    <td><strong>zona</strong></td>
    <td><strong>activo</strong></td>
    <td><strong>voto?</strong></td>
  </tr>
  <?php do { ?>

	<?php 
    $colname_rsZona = "-1";
    if (isset($row_rsVotantes['zona'])) {
      $colname_rsZona = $row_rsVotantes['zona'];
    }
    mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
    $query_rsZona = sprintf("SELECT * FROM zonas WHERE id = %s", GetSQLValueString($colname_rsZona, "int"));
    $rsZona = mysql_query($query_rsZona, $eleccionesBBVA) or die(mysql_error());
    $row_rsZona = mysql_fetch_assoc($rsZona);
    $totalRows_rsZona = mysql_num_rows($rsZona);
	
    $colname_rsCedulas = "-1";
    if (isset($row_rsVotantes['cedula'])) {
      $colname_rsCedulas = $row_rsVotantes['cedula'];
    }
    mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
    $query_rsCedulas = sprintf("SELECT * FROM usuarios_elecciones WHERE cedula = %s", GetSQLValueString($colname_rsCedulas, "text"));
    $rsCedulas = mysql_query($query_rsCedulas, $eleccionesBBVA) or die(mysql_error());
    $row_rsCedulas = mysql_fetch_assoc($rsCedulas);
    $totalRows_rsCedulas = mysql_num_rows($rsCedulas);	
    ?>

    <tr>
      <td><?php echo $row_rsVotantes['cedula']; ?></td>
      <td><?php echo $row_rsVotantes['clave']; ?></td>
      <td><?php echo utf8_decode($row_rsVotantes['nombre']); ?></td>
      <td><?php echo $row_rsVotantes['correo']; ?></td>
      <td><?php echo $row_rsVotantes['celular']; ?></td>
      <td><?php echo $row_rsZona['zona']; ?></td>
      <td><?php echo $row_rsVotantes['activo']; ?></td>
      <td><?php if($row_rsCedulas['estado']=="1"){ echo "SI"; } else { echo "NO"; } ?></td>
    </tr>
    <?php } while ($row_rsVotantes = mysql_fetch_assoc($rsVotantes)); ?>
</table>
</body>
</html>
<?php
mysql_free_result($rsVotantes);
?>
