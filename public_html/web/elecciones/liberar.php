<?php error_reporting(E_ERROR | E_PARSE); ?>
<?php 
function diferencia($fecha1,$fecha2){
//defino fecha 1
$var1 = explode(' ',$fecha1);
$var1_fecha = explode('-',$var1[0]);
$var1_hora = explode(':',$var1[1]);
$ano1 = $var1_fecha[0];
$mes1 = $var1_fecha[1];
$dia1 = $var1_fecha[2];
$hora1 = $var1_hora[0];
$min1 = $var1_hora[1];
$seg1 = $var1_hora[2];

//defino fecha 2
$var2 = explode(' ',$fecha2);
$var2_fecha = explode('-',$var2[0]);
$var2_hora = explode(':',$var2[1]);
$ano2 = $var2_fecha[0];
$mes2 = $var2_fecha[1];
$dia2 = $var2_fecha[2];
$hora2 = $var2_hora[0];
$min2 = $var2_hora[1];
$seg2 = $var2_hora[2];

//calculo timestam de las dos fechas
$timestamp1 = mktime($hora1,$min1,$seg1,$mes1,$dia1,$ano1);
$timestamp2 = mktime($hora2,$min2,$seg2,$mes2,$dia2,$ano2);

//resto a una fecha la otra
$segundos_diferencia = $timestamp1 - $timestamp2;
//echo $segundos_diferencia;

//convierto segundos en días
//$dias_diferencia = $segundos_diferencia / (60 * 60 * 24);

//convierto segundos en minutos
$dias_diferencia = $segundos_diferencia / 60;

//obtengo el valor absoulto de los días (quito el posible signo negativo)
$dias_diferencia = abs($dias_diferencia);

//quito los decimales a los días de diferencia
$dias_diferencia = floor($dias_diferencia);

return $dias_diferencia;
}
?> 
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

$fecha = date('Y-m-d H:i:s');

$colname_rsLiberar = "-1";
if (isset($id)) {
  $colname_rsLiberar = $id;
}
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsLiberar = sprintf("SELECT * FROM bloqueos WHERE usuario = %s", GetSQLValueString($colname_rsLiberar, "int"));
$rsLiberar = mysql_query($query_rsLiberar, $eleccionesBBVA) or die(mysql_error());
$row_rsLiberar = mysql_fetch_assoc($rsLiberar);
$totalRows_rsLiberar = mysql_num_rows($rsLiberar);

//echo diferencia('2011-02-13 12:00:00','2011-02-13 14:00:00');
$diferencia = 0;
if($row_rsLiberar['fecha']!=''){
$diferencia = diferencia($fecha,$row_rsLiberar['fecha']);
}
$intentos = $row_rsLiberar['intentos'];

if($diferencia > 60 and $usuario != ''){
	mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
	$query = "UPDATE usuarios_elecciones SET activo = 1 WHERE id = '$usuario'";
	mysql_query($query, $eleccionesBBVA) or die(mysql_error());
	
	mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
	$query = "DELETE FROM bloqueos WHERE usuario = '$usuario'";
	mysql_query($query, $eleccionesBBVA) or die(mysql_error());	
}

?>
<?php
mysql_free_result($rsLiberar);
?>