<?php require_once('../../Connections/eleccionesBBVA.php'); ?>
<?php
// Require the MXI classes
require_once ('../../includes/mxi/MXI.php');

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
$query_rsZonas = "SELECT * FROM zonas";
$rsZonas = mysql_query($query_rsZonas, $eleccionesBBVA) or die(mysql_error());
$row_rsZonas = mysql_fetch_assoc($rsZonas);
$totalRows_rsZonas = mysql_num_rows($rsZonas);

mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsListas = "SELECT lista FROM candidatos GROUP BY lista";
$rsListas = mysql_query($query_rsListas, $eleccionesBBVA) or die(mysql_error());
$row_rsListas = mysql_fetch_assoc($rsListas);
$totalRows_rsListas = mysql_num_rows($rsListas);

$colname_rsVotos = "-1";
if (isset($_GET['candidato'])) {
  $colname_rsVotos = $_GET['candidato'];
}
$colname2_rsVotos = "-1";
if (isset($_GET['zona'])) {
  $colname2_rsVotos = $_GET['zona'];
}
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsVotos = sprintf("SELECT * FROM resultados WHERE candidato = %s AND zona = %s", GetSQLValueString($colname_rsVotos, "int"),GetSQLValueString($colname2_rsVotos, "int"));
$rsVotos = mysql_query($query_rsVotos, $eleccionesBBVA) or die(mysql_error());
$row_rsVotos = mysql_fetch_assoc($rsVotos);
$totalRows_rsVotos = mysql_num_rows($rsVotos);
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
<link href="../../estilosSWBBVA.css?v=<?php echo $v; ?>" rel="stylesheet" type="text/css" />
</head>

<body>
<p class="div_azul texto_blanco"><strong>Resumen</strong></p>

<?php do { ?>

<?php 
//calcular total votos de la zona
        $colname2_rsVotos = "-1";
        if (isset($row_rsZonas['id'])) {
          $colname2_rsVotos = $row_rsZonas['id'];
        }
        mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
        $query_rsVotos = sprintf("SELECT * FROM resultados WHERE zona = %s",GetSQLValueString($colname2_rsVotos, "int"));
        $rsVotos = mysql_query($query_rsVotos, $eleccionesBBVA) or die(mysql_error());
        $row_rsVotos = mysql_fetch_assoc($rsVotos);
        $totalRows_rsVotos = mysql_num_rows($rsVotos);
		
		$total_votos=$totalRows_rsVotos;
		$cociente = round($total_votos/$row_rsZonas['elegidos'],2);
?>

<div align="left">&nbsp;
  <table border="1" cellspacing="0" cellpadding="2" class="tablaBlanca  contenidos12">
    <tr>
      <td><strong><?php echo strtoupper($row_rsZonas['zona']); ?></strong></td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td><div align="left"><strong>N&deg; Lista </strong></div></td>
      <td><div align="center"><strong>Votos</strong></div></td>
      <td><div align="center"><strong>Cociente</strong></div></td>
      <td><div align="center"><strong>Cupos</strong></div></td>
    </tr>
    <?php do { ?>
		<?php 
        $colname_rsVotos = "-1";
        if (isset($row_rsListas['lista'])) {
          $colname_rsVotos = $row_rsListas['lista'];
        }
        $colname2_rsVotos = "-1";
        if (isset($row_rsZonas['id'])) {
          $colname2_rsVotos = $row_rsZonas['id'];
        }
        mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
        $query_rsVotos = sprintf("SELECT * FROM resultados WHERE candidato = %s AND zona = %s", GetSQLValueString($colname_rsVotos, "int"),GetSQLValueString($colname2_rsVotos, "int"));
        $rsVotos = mysql_query($query_rsVotos, $eleccionesBBVA) or die(mysql_error());
        $row_rsVotos = mysql_fetch_assoc($rsVotos);
        $totalRows_rsVotos = mysql_num_rows($rsVotos);
		
		$votos = $totalRows_rsVotos;
		
		$cociente2 = round($votos/$cociente,2);
		$cociente3 = round($votos/$cociente,0);
		
		$zona = $row_rsZonas['id'];
		$lista = $row_rsListas['lista'];
		$cupos[$zona][$lista]=$cociente3;
        ?>

      <tr>
        <td><div align="left"><?php echo $row_rsListas['lista']; ?></div></td>
        <td><div align="center"><?php echo $votos; ?>&nbsp;</div></td>
        <td><div align="center"><?php echo $cociente2; ?></div></td>
        <td><div align="center"><?php echo $cociente3; ?></div></td>
      </tr>
      <?php } while ($row_rsListas = mysql_fetch_assoc($rsListas)); ?>
    <tr>
      <td><div align="left"><strong>Total votos</strong></div></td>
      <td><div align="center"><?php echo $total_votos; ?>&nbsp;</div></td>
      <td><div align="center"></div></td>
      <td><div align="center"></div></td>
    </tr>
    <tr>
      <td><div align="left"><strong>Delegados a elegir</strong></div></td>
      <td><div align="center"><?php echo $row_rsZonas['elegidos']; ?></div></td>
      <td><div align="center"></div></td>
      <td><div align="center"></div></td>
    </tr>
    <tr>
      <td><div align="left"><strong>Cociente</strong></div></td>
      <td>
	    <div align="center"><?php echo $cociente; ?>&nbsp;</div></td>
      <td><div align="center"></div></td>
      <td><div align="center"></div></td>
    </tr>
  </table>
  <div style="height:30px;"></div>
</div>
<?php } while ($row_rsZonas = mysql_fetch_assoc($rsZonas)); ?>


<br />
<br />
<p class="div_azul texto_blanco"><strong>Elegidos</strong></p>
<?php
  mxi_includes_start("elegidos.php");
  require(basename("elegidos.php"));
  mxi_includes_end();
?>
</body>
</html>
<?php
mysql_free_result($rsZonas);

mysql_free_result($rsListas);

mysql_free_result($rsVotos);
?>
