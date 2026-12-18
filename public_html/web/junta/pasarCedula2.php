<?php require_once('../Connections/junta.php'); ?>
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
$query_rsRegistro = "SELECT * FROM planchas ORDER BY id DESC LIMIT 1";
$rsRegistro = mysql_query($query_rsRegistro, $junta) or die(mysql_error());
$row_rsRegistro = mysql_fetch_assoc($rsRegistro);
$totalRows_rsRegistro = mysql_num_rows($rsRegistro);

if($_GET['tipo']==2 or $_GET['tipo']==3){
	mysql_select_db($database_junta, $junta);
	$query_rsRegistro = "SELECT * FROM registro WHERE tipo='".$_GET['tipo']."' ORDER BY id DESC LIMIT 1";
	$rsRegistro = mysql_query($query_rsRegistro, $junta) or die(mysql_error());
	$row_rsRegistro = mysql_fetch_assoc($rsRegistro);
	$totalRows_rsRegistro = mysql_num_rows($rsRegistro);
	
	$tipo = $row_rsRegistro['tipo']; 
	
	$colname_rsUltimo = "-1";
	if (isset($tipo)) {
	  $colname_rsUltimo = $tipo;
	}
	mysql_select_db($database_junta, $junta);
	$query_rsUltimo = sprintf("SELECT * FROM registro WHERE tipo = %s AND (id2!='' AND id2 IS NOT NULL) ORDER BY id2 DESC", GetSQLValueString($colname_rsUltimo, "int"));
	$rsUltimo = mysql_query($query_rsUltimo, $junta) or die(mysql_error());
	$row_rsUltimo = mysql_fetch_assoc($rsUltimo);
	$totalRows_rsUltimo = mysql_num_rows($rsUltimo);
	
	
	$id = $row_rsRegistro['id'];
	$id2 = $row_rsUltimo['id2']+1;
	if($id2==''){
	$id2=1;
	}
	
	if($id2!='' and $id!=''){
	$query = " UPDATE registro SET id2 = '$id2' WHERE id = '$id' ";
	mysql_query($query, $junta) or die(mysql_error());
	}
}


?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
</head>

<body>
<script type="text/javascript">
function funcion(){
window.location='index.php?mod=gracias&cedula=<?php echo $row_rsRegistro['cedula']; ?>&tipo=<?php echo $_GET['tipo']; ?>';
}

setTimeout('funcion();',1000);

</script>
</body>
</html>
<?php
mysql_free_result($rsRegistro);
?>
