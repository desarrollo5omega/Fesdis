<?php error_reporting(E_ERROR | E_PARSE); ?>
<?php require_once('../../Connections/eleccionesBBVA.php'); ?>
<?php require_once('../../Connections/conexion_BBVA.php'); ?>
<?php
// Load the tNG classes
require_once('../../includes/tng/tNG.inc.php');

// Make unified connection variable
$conn_conexion_BBVA = new KT_connection($conexion_BBVA, $database_conexion_BBVA);

//Start Restrict Access To Page
$restrict = new tNG_RestrictAccess($conn_conexion_BBVA, "../../");
//Grand Levels: Any
$restrict->Execute();
//End Restrict Access To Page
?>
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
$query_rsZonas = "SELECT * FROM zonas ORDER BY zona ASC";
$rsZonas = mysql_query($query_rsZonas, $eleccionesBBVA) or die(mysql_error());
$row_rsZonas = mysql_fetch_assoc($rsZonas);
$totalRows_rsZonas = mysql_num_rows($rsZonas);

mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsTotal = "SELECT * FROM usuarios_elecciones";
$rsTotal = mysql_query($query_rsTotal, $eleccionesBBVA) or die(mysql_error());
$row_rsTotal = mysql_fetch_assoc($rsTotal);
$totalRows_rsTotal = mysql_num_rows($rsTotal);
	  

?>
<?php 
if($_GET['excel']==1){
  header("Content-type: application/vnd.ms-excel");
  header("Content-Disposition:  filename=\"resultadosZona.xls\";");
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
<?php if($_GET['excel']!=1){?>
<link href="../../estilosSWBBVA.css" rel="stylesheet" type="text/css" />
<?php }?>
</head>

<body>
<table width="500" border="1" align="center" cellpadding="3" cellspacing="0" bordercolor="#000000" class="contenidos12">
  <?php if($_GET['excel']!=1){?>
  <tr>
    <td colspan="3"><div align="center"><img src="https://fesdis.com.co/images/logogrande.png"  height="118" /><strong><br />
            <span style="font-size:26px;">RESULTADOS</span></strong></div></td>
  </tr>
  <?php }?>
  <tr>
    <td><strong>Zona</strong></td>
    <td><strong>Votos</strong></td>
    <td><strong>Porcentaje</strong></td>
  </tr>
  <?php do { ?>
    <tr>
      <td><?php echo $row_rsZonas['zona']; ?>
	  <?php
$zona = $row_rsZonas['id'];	  
	  
$colname_rsResultados = "-1";
if (isset($zona)) {
  $colname_rsResultados = $zona;
}
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsResultados = sprintf("SELECT * FROM (resultados LEFT JOIN candidatos ON resultados.candidato = candidatos.id) LEFT JOIN zonas ON candidatos.zona  = zonas.id WHERE zonas.id = %s", GetSQLValueString($colname_rsResultados, "int"));
$rsResultados = mysql_query($query_rsResultados, $eleccionesBBVA) or die(mysql_error());
$row_rsResultados = mysql_fetch_assoc($rsResultados);
$totalRows_rsResultados = mysql_num_rows($rsResultados);

$colname_rsUsuarios = "-1";
if (isset($zona)) {
  $colname_rsUsuarios = $zona;
}
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsUsuarios = sprintf("SELECT * FROM usuarios_elecciones WHERE zona = %s", GetSQLValueString($colname_rsUsuarios, "int"));
$rsUsuarios = mysql_query($query_rsUsuarios, $eleccionesBBVA) or die(mysql_error());
$row_rsUsuarios = mysql_fetch_assoc($rsUsuarios);
$totalRows_rsUsuarios = mysql_num_rows($rsUsuarios);

$totalUsuarios = $totalUsuarios + $totalRows_rsUsuarios;

	  ?>      </td>
      <td><?php echo $totalRows_rsResultados; $total = $total + $totalRows_rsResultados; ?></td>
      <td><?php $porcentaje = $totalRows_rsResultados/$totalRows_rsUsuarios*100; echo number_format($porcentaje,2).'%'; ?></td>
    </tr>
    <?php } while ($row_rsZonas = mysql_fetch_assoc($rsZonas)); ?>
    <tr>
      <td>&nbsp;</td>
      <td><?php echo $total; ?>&nbsp;</td>
      <td><?php echo number_format($total/$totalRows_rsTotal*100,2); ?>%</td>
    </tr>
</table>
</body>
</html>
<?php
mysql_free_result($rsZonas);

mysql_free_result($rsResultados);

mysql_free_result($rsUsuarios);

mysql_free_result($rsTotal);
?>
