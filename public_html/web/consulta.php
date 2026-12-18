<?php require_once('Connections/eleccionesBBVA.php'); ?>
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

$colname_rsCedulas = "-1";
if (isset($_GET['cedula'])) {
  $colname_rsCedulas = $_GET['cedula'];
}
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsCedulas = sprintf("SELECT * FROM validacion_cedulas WHERE cedula = %s", GetSQLValueString($colname_rsCedulas, "text"));
$rsCedulas = mysql_query($query_rsCedulas, $eleccionesBBVA) or die(mysql_error());
$row_rsCedulas = mysql_fetch_assoc($rsCedulas);
$totalRows_rsCedulas = mysql_num_rows($rsCedulas);

$colname_rsZona = "-1";
if (isset($row_rsCedulas['zona'])) {
  $colname_rsZona = $row_rsCedulas['zona'];
}
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsZona = sprintf("SELECT * FROM zonas WHERE id = %s", GetSQLValueString($colname_rsZona, "int"));
$rsZona = mysql_query($query_rsZona, $eleccionesBBVA) or die(mysql_error());
$row_rsZona = mysql_fetch_assoc($rsZona);
$totalRows_rsZona = mysql_num_rows($rsZona);
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
</head>

<body>


<script type="text/javascript">
	top.retorno('<?php echo $row_rsCedulas['nombre']; ?>','<?php echo $row_rsCedulas['zona']; ?>','');
</script>


</body>
</html>
<?php
mysql_free_result($rsCedulas);

mysql_free_result($rsZona);
?>
