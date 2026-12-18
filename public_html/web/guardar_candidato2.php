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

mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsRegistros = "SELECT * FROM registros2 ORDER BY id DESC";
$rsRegistros = mysql_query($query_rsRegistros, $eleccionesBBVA) or die(mysql_error());
$row_rsRegistros = mysql_fetch_assoc($rsRegistros);
$totalRows_rsRegistros = mysql_num_rows($rsRegistros);
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
</head>

<body>
<?php 
extract($_POST);
$fecha = date("Y-m-d H:i:s");

$colname_rsExiste = "-1";
if (isset($_POST['documento'])) {
  $colname_rsExiste = $_POST['documento'];
}
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsExiste = sprintf("SELECT * FROM registros2 WHERE documento = %s", GetSQLValueString($colname_rsExiste, "text"));
$rsExiste = mysql_query($query_rsExiste, $eleccionesBBVA) or die(mysql_error());
$row_rsExiste = mysql_fetch_assoc($rsExiste);
$totalRows_rsExiste = mysql_num_rows($rsExiste);

if($totalRows_rsExiste==0 and $nombre!="" and $zona!="" and $correo!="" and $celular!=""){
	$insertar = " INSERT INTO registros2 (documento,nombre,zona,correo,celular,fecha) VALUES ('$documento','$nombre','$zona','$correo','$celular','$fecha') ";
	mysql_query($insertar, $eleccionesBBVA) or die(mysql_error());
}

mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsRegistros = "SELECT * FROM registros2 ORDER BY id DESC";
$rsRegistros = mysql_query($query_rsRegistros, $eleccionesBBVA) or die(mysql_error());
$row_rsRegistros = mysql_fetch_assoc($rsRegistros);
$totalRows_rsRegistros = mysql_num_rows($rsRegistros);



?>

<?php if($nombre!="" and $zona!="" and $correo!="" and $celular!=""){ ?>
<script type="text/javascript">
	window.location="gracias_candidato2.php?id=<?php echo $row_rsRegistros['id']; ?>";
</script>
<?php }?>

<?php if($nombre=="" or $zona=="" or $correo=="" or $celular==""){ ?>
<script type="text/javascript">
	window.location="inscripcion_candidato2.php?error=2";
</script>
<?php }?>

</body>
</html>
<?php
mysql_free_result($rsRegistros);

mysql_free_result($rsExiste);
?>
