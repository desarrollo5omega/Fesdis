<?php error_reporting(E_ERROR | E_PARSE);?>
<?php ini_set('memory_limit','2000M'); ?>
<?php ini_set('pcre.recursion_limit','100000000'); ?>
<?php ini_set('pcre.backtrack_limit','100000000'); ?>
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
$query_rsResultados = "SELECT usuarios_elecciones.nombre, usuarios_elecciones.cedula, candidatos.nombre AS candidato, resultados.opinion, zonas.zona, resultados.id FROM ((resultados LEFT JOIN usuarios_elecciones ON usuarios_elecciones.id = resultados.usuario) LEFT JOIN candidatos ON resultados.candidato = candidatos.id) LEFT JOIN zonas ON zonas.id = candidatos.zona ORDER BY zona";
$rsResultados = mysql_query($query_rsResultados, $eleccionesBBVA) or die(mysql_error());
$row_rsResultados = mysql_fetch_assoc($rsResultados);
$totalRows_rsResultados = mysql_num_rows($rsResultados);
?>
<?php require_once('../../Connections/eleccionesBBVA.php'); ?>
<?php 
if($_GET['excel']==1){
  header("Content-type: application/vnd.ms-excel");
  header("Content-Disposition:  filename=\"resultadosUnoaUno.xls\";");
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
<?php if($_GET['excel']!=1){?>
<link href="../../estilosSWBBVA.css" rel="stylesheet" type="text/css" />
<?php }?></head>

<body>
<table width="900" border="1" align="center" cellpadding="3" cellspacing="0" bordercolor="#000000" class="contenidos12">
  <?php if($_GET['excel']!=1){?>
  <tr>
    <td colspan="5" ><table width="100%" border="0" cellspacing="0" cellpadding="0" >
      <tr>
        <td><div align="center"><img src="https://fesdis.com.co/images/logogrande.png"  height="118" /><strong><br />
                <span style="font-size:26px;">RESULTADOS</span></strong></div></td>
      </tr>
    </table></td>
  </tr>
  <?php }?>
  <tr>
    <td><strong>Identificador de Voto</strong></td>
    <td><strong>Documento</strong></td>
    <td>Nombre</td>
    <td><strong>Zona</strong></td>
    <td width="200"><strong>Opini&oacute;n</strong></td>
  </tr>
  <?php do { ?>
    <tr>
      <td><?php echo str_pad($row_rsResultados['id'],8,"0",STR_PAD_LEFT); ?></td>
      <td><?php echo $row_rsResultados['cedula']; ?></td>
      <td><?php echo utf8_decode($row_rsResultados['nombre']); ?></td>
      <td><?php echo $row_rsResultados['zona']; ?></td>
      <td><?php 
	  $opinion =  utf8_decode($row_rsResultados['opinion']); 
	  $opinion = str_replace("ñ","�",$opinion);
	  $opinion = str_replace("é","�",$opinion);
	  $opinion = str_replace("ó","�",$opinion);
	  $opinion = str_replace("á","�",$opinion);
	  $opinion = str_replace("ÍA","�A",$opinion);
	  $opinion = str_replace("ía","�a",$opinion);
	  $opinion = str_replace("É","�",$opinion);
	  $opinion = str_replace("ú","�",$opinion);
	  $opinion = str_replace("as�","as�",$opinion);
	  $opinion = str_replace("Ñ","�",$opinion);
	  $opinion = str_replace("ü","u",$opinion);
	  $opinion = str_replace("í","�",$opinion);
	  $opinion = str_replace("Ó","�",$opinion);
	  $opinion = str_replace("ò","�",$opinion);
	  
	  
	  
	
	  
	  echo $opinion;
	  ?></td>
    </tr>
    <?php } while ($row_rsResultados = mysql_fetch_assoc($rsResultados)); ?>
</table>
</body>
</html>
<?php
mysql_free_result($rsResultados);
?>
