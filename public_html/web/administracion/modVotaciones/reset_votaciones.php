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
$query_Recordset1 = "SELECT * FROM resultados";
$Recordset1 = mysql_query($query_Recordset1, $eleccionesBBVA) or die(mysql_error());
$row_Recordset1 = mysql_fetch_assoc($Recordset1);
$totalRows_Recordset1 = mysql_num_rows($Recordset1);
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Pruebas</title>
</head>

<body>
<?php 

//bloqueos
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query = " TRUNCATE bloqueos ";
mysql_query($query, $eleccionesBBVA) or die(mysql_error());

//candidatos
if($_POST['candidatos']==1){
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query = " TRUNCATE candidatos ";
mysql_query($query, $eleccionesBBVA) or die(mysql_error());
}

//votos
if($_POST['votos']==1){
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query = " TRUNCATE resultados ";
mysql_query($query, $eleccionesBBVA) or die(mysql_error());
}

//usuarios
if($_POST['usuarios']==1){
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query = " TRUNCATE usuarios_elecciones ";
mysql_query($query, $eleccionesBBVA) or die(mysql_error());
}

//config
if($_POST['config']==1){
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query = " UPDATE votacion SET fecha_inicio=NULL, fecha_final=NULL WHERE 1 ";
mysql_query($query, $eleccionesBBVA) or die(mysql_error());
}

//registros candidatos
if($_POST['registros']==1 and 1==0){
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query = " TRUNCATE registro_candidatos ";
mysql_query($query, $eleccionesBBVA) or die(mysql_error());
}

?>
<script type="text/javascript">
function f1(){
	alert("Reset de pruebas completo!");
	window.location="../pp.php?mod=pruebas_votaciones";
}
setTimeout('f1()',3000);
</script>
</body>
</html>
<?php
mysql_free_result($Recordset1);
?>
