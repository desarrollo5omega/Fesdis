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

$colname_rsBloqueos = "-1";
if (isset($usuario)) {
  $colname_rsBloqueos = $usuario;
}
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsBloqueos = sprintf("SELECT * FROM bloqueos WHERE usuario = %s", GetSQLValueString($colname_rsBloqueos, "int"));
$rsBloqueos = mysql_query($query_rsBloqueos, $eleccionesBBVA) or die(mysql_error());
$row_rsBloqueos = mysql_fetch_assoc($rsBloqueos);
$totalRows_rsBloqueos = mysql_num_rows($rsBloqueos);
 
//bloqueos
$fecha = date('Y-m-d H:i:s');
$intentos = $row_rsBloqueos['intentos']+1;
$restan  = 3 - $intentos;
if($intentos <= 3 and $usuario != ''){
	if($totalRows_rsBloqueos > 0){
	mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
	$query = "UPDATE bloqueos SET intentos = '$intentos' WHERE usuario = '$usuario'";
	mysql_query($query, $eleccionesBBVA) or die(mysql_error());
	}
	if($totalRows_rsBloqueos == 0){
	mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
	$query = "INSERT INTO bloqueos (usuario,fecha,intentos) VALUES ('$usuario','$fecha','$intentos')";
	mysql_query($query, $eleccionesBBVA) or die(mysql_error());
	}	
}//if($intentos < 3){
if($intentos == 3 and $usuario != ''){
	mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
	$query = "UPDATE usuarios_elecciones SET activo = 0 WHERE id = '$usuario' ";
	mysql_query($query, $eleccionesBBVA) or die(mysql_error());	
?>
<script type="text/javascript">
alert('<?php echo utf8_encode('Su cuenta fue bloqueada temporalmente. Podra ingresar nuevamente dentro de 1 hora'); ?>');
document.location = 'elecciones.php';
</script>
<?php	
}//if($intentos >= 3){
if($intentos < 3){
?>
<script type="text/javascript">
alert('<?php echo utf8_encode('Identificación y clave invalidas\nTiene '.$restan.' intentos o su usuario sera bloqueado temporalmente por 1 hora'); ?>');
//document.location = 'elecciones.php?mod=confirmar2&id=<?php //echo $id; ?>';
</script>
<?php 
$bloqueo = 1;	
} //if($intentos < 3){
//bloqueos

mysql_free_result($rsBloqueos);
?>