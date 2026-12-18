<?php error_reporting(E_ERROR | E_PARSE); ?>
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
$query_rsTotal = "SELECT * FROM resultados";
$rsTotal = mysql_query($query_rsTotal, $eleccionesBBVA) or die(mysql_error());
$row_rsTotal = mysql_fetch_assoc($rsTotal);
$totalRows_rsTotal = mysql_num_rows($rsTotal);

mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsConfig = "SELECT * FROM votacion";
$rsConfig = mysql_query($query_rsConfig, $eleccionesBBVA) or die(mysql_error());
$row_rsConfig = mysql_fetch_assoc($rsConfig);
$totalRows_rsConfig = mysql_num_rows($rsConfig);  

?>
<?php 
if($_GET['excel']==1){
  header("Content-type: application/vnd.ms-excel");
  header("Content-Disposition:  filename=\"resultadosFinal.xls\";");
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>ACTA</title>
<?php if($_GET['excel']!=1){?>
<link href="../../estilosSWBBVA.css?v=<?php echo $v; ?>" rel="stylesheet" type="text/css" />
<?php }?>
<style type="text/css" media="print" >
   .noprint {display: none; visibility:hidden;}
</style>
<script language="Javascript">
function imprimir() {
print();
//self.close();
}
function MM_openBrWindow(theURL,winName,features) { //v2.0
  window.open(theURL,winName,features);
}
</script>
</head>

<body>
<table width="500" border="1" cellpadding="3" cellspacing="0" bordercolor="#000000" class="contenidos12">
  <?php if($_GET['excel']!=1){?>
  <tr>
    <td colspan="4"><img src="http://www.foebbva.com/elecciones/imagenes/nuevo/banner-acta-inicio.png" width="500" height="155" /></td>
  </tr>
  <tr>
    <td colspan="4"><h2>ACTA ELECCIONES FELEVAPAN <?php echo date('Y'); ?></h2>
      <p>Fecha de Inicio votaciones: <?php echo $row_rsConfig['fecha_inicio']; ?></p>
    <p>Fecha Final votaciones: <?php echo $row_rsConfig['fecha_final']; ?></p></td>
  </tr>
  <?php }?>
  <tr>
    <td>&nbsp;</td>
    <td><strong>Zona</strong></td>
    <td><strong>Votantes</strong></td>
    <td><strong>Porcentaje</strong></td>
  </tr>
  <?php do { ?>
    <tr bgcolor="#D4D4D4">
      <td>&nbsp;</td>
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

$colname_rsCandidatos = "-1";
if (isset($zona)) {
  $colname_rsCandidatos = $zona;
}
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsCandidatos = sprintf("SELECT * FROM candidatos WHERE zona = %s", GetSQLValueString($colname_rsCandidatos, "int"));
$rsCandidatos = mysql_query($query_rsCandidatos, $eleccionesBBVA) or die(mysql_error());
$row_rsCandidatos = mysql_fetch_assoc($rsCandidatos);
$totalRows_rsCandidatos = mysql_num_rows($rsCandidatos);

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
      <td><?php //echo ''.$totalRows_rsResultados; $total = $total + $totalRows_rsResultados; echo '/'.$totalRows_rsUsuarios;
	  echo $totalRows_rsUsuarios;
	  $totalVotantes+=$totalRows_rsUsuarios;
	  ?>
      <?php if($_GET['excel']==1){ echo '.'; } ?>      </td>
      <td><?php $porcentaje = $totalRows_rsResultados/$totalRows_rsUsuarios*100; 
	  echo number_format($porcentaje,2).'%';
	  //echo '100.00%';
	  ?></td>
    </tr>
    <?php $i=0;?>
<?php do { ?>
<?php 
$candidato = $row_rsCandidatos['id']; 
$colname_rsResultadoCandidato = "-1";
if (isset($candidato)) {
  $colname_rsResultadoCandidato = $candidato;
}
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsResultadoCandidato = sprintf("SELECT * FROM resultados WHERE candidato = %s", GetSQLValueString($colname_rsResultadoCandidato, "int"));
$rsResultadoCandidato = mysql_query($query_rsResultadoCandidato, $eleccionesBBVA) or die(mysql_error());
$row_rsResultadoCandidato = mysql_fetch_assoc($rsResultadoCandidato);
$totalRows_rsResultadoCandidato = mysql_num_rows($rsResultadoCandidato);
?>    
    <tr style=" display:none;">
      <td></td>
      <td><?php echo $row_rsCandidatos['nombre']; ?> (<?php echo $row_rsCandidatos['suplente']; ?>)</td>
      <td><?php echo $totalRows_rsResultadoCandidato+0; ?></td>
      <td><?php 
	  if($totalRows_rsResultados > 0){
	  $porcen = $totalRows_rsResultadoCandidato/$totalRows_rsUsuarios*100; 
	  }
	  echo number_format($porcen,2).'%'; 
	  ?>
<?php 
$nombres[$i] = $row_rsCandidatos['nombre'].' ('.$row_rsCandidatos['suplente'].')';
if($row_rsCandidatos['suplente']==''){
$nombres[$i] = $row_rsCandidatos['nombre'];}
$nombres[$i] = str_replace('¾','&Ntilde;',$nombres[$i]);
$votos[$i]= $totalRows_rsResultadoCandidato+0;
$porcentajes[$i]= $porcen;

$candidato7 = ($row_rsCandidatos['nombre']);

$colname_rsCandidato7 = "-1";
if (isset($candidato7)) {
  $colname_rsCandidato7 = $candidato7;
}
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsCandidato7 = sprintf("SELECT * FROM usuarios_elecciones WHERE nombre LIKE %s", GetSQLValueString($colname_rsCandidato7, "text"));
$rsCandidato7 = mysql_query($query_rsCandidato7, $eleccionesBBVA) or die(mysql_error());
$row_rsCandidato7 = mysql_fetch_assoc($rsCandidato7);
$totalRows_rsCandidato7 = mysql_num_rows($rsCandidato7);

$suplente7 = ($row_rsCandidatos['suplente']);

$colname_rsCandidato8 = "-1";
if (isset($suplente7)) {
  $colname_rsCandidato8 = $suplente7;
}
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsCandidato8 = sprintf("SELECT * FROM usuarios_elecciones WHERE nombre LIKE %s", GetSQLValueString($colname_rsCandidato8, "text"));
$rsCandidato8 = mysql_query($query_rsCandidato8, $eleccionesBBVA) or die(mysql_error());
$row_rsCandidato8 = mysql_fetch_assoc($rsCandidato8);
$totalRows_rsCandidato8 = mysql_num_rows($rsCandidato8);

$cedulas[$i]= $row_rsCandidato7['cedula']." (".$row_rsCandidato8['cedula'].")";


$i++;





?>      </td>
    </tr>
   
<?php } while ($row_rsCandidatos = mysql_fetch_assoc($rsCandidatos)); if($totalRows_rsCandidatos  > 0){mysql_data_seek($rsCandidatos,0);} ?>
<?php 

for($j=0;$j<=$i;$j++){
	$max = -1;
	$posicion = 0;
	$nombre = 0;
	$porcen_aux = 0;
	$cedula7 = 0;
	
	
	for($k=0;$k<=$i;$k++){
		$nvotos = $votos[$k];
		
				
		if($nvotos > $max){
			$max = $nvotos;
			$posicion = $k;
			$nombre = $nombres[$k];
			$porcen_aux = $porcentajes[$k];
			$cedula7 = $cedulas[$k];

		}//if
	}//for
	$votos[$posicion]=-1;
	$votos2[$j] = $max;
	$nombres2[$j] = $nombre;
	$cedulas2[$j] = $cedula7;
	$porcentajes2[$j] = $porcen_aux;
}//for
?> 
<?php for($j = 0; $j<=$i; $j++){ ?>
	<?php if($nombres2[$j]!=''){ ?>
    <tr>
      <td><?php echo $cedulas2[$j]; ?></td>
      <td><?php echo $nombres2[$j]; ?></td>
      <td><?php //echo $votos2[$j]; ?></td>
      <td><?php echo round($porcentajes2[$j],2); ?>%</td>
    </tr> 
    <?php }?>
<?php }?>      
    <?php } while ($row_rsZonas = mysql_fetch_assoc($rsZonas)); ?>
    <tr style="display:;">
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td><?php echo $totalVotantes; ?>&nbsp;</td>
      <td>100%</td>
    </tr>
</table>
<br />
<table width="510" border="0" cellspacing="0" cellpadding="3">
  <tr>
    <td valign="top"><div align="left"><span class="contenidos12">Se genera reporte el <?php echo date('Y-m-d H:i') ?></span></div></td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td valign="top">&nbsp;</td>
    <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td><div align="center">__________________________________</div>
          <div align="center"></div></td>
      </tr>
      <tr>
        <td valign="middle"><div align="center" class="contenidos12">Firma</div></td>
      </tr>
    </table></td>
  </tr>
  <tr>
    <td colspan="2" valign="top"><div align="center">
      <div align="left" class="noprint">
        <div align="center">
          
          <input type="button" name="IMPRIMIR" id="IMPRIMIR" value="IMPRIMIR" onclick="javascript:imprimir()" style="display:none;" />
          <input name="IMPRIMIR" type="button" id="IMPRIMIR" value="IMPRIMIR" onclick="MM_openBrWindow('../../exportarPDF3.php?pagina=acta.php&titulo=acta_inicio_proceso_electoral','','')" />
          </div>
      </div>
    </div></td>
  </tr>
</table>
</body>
</html>
<?php
mysql_free_result($rsZonas);

mysql_free_result($rsResultados);

mysql_free_result($rsCandidatos);

mysql_free_result($rsResultadoCandidato);

mysql_free_result($rsTotal);
?>
