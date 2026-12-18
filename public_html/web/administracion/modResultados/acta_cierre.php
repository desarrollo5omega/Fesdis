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
$query_rsZonas = "SELECT * FROM zonas";
$rsZonas = mysql_query($query_rsZonas, $eleccionesBBVA) or die(mysql_error());
$row_rsZonas = mysql_fetch_assoc($rsZonas);
$totalRows_rsZonas = mysql_num_rows($rsZonas);

mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsResultados = "SELECT * FROM resultados";
$rsResultados = mysql_query($query_rsResultados, $eleccionesBBVA) or die(mysql_error());
$row_rsResultados = mysql_fetch_assoc($rsResultados);
$totalRows_rsResultados = mysql_num_rows($rsResultados);

mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsUsuarios = "SELECT * FROM usuarios_elecciones WHERE cedula!='12301' ";
$rsUsuarios = mysql_query($query_rsUsuarios, $eleccionesBBVA) or die(mysql_error());
$row_rsUsuarios = mysql_fetch_assoc($rsUsuarios);
$totalRows_rsUsuarios = mysql_num_rows($rsUsuarios);

$total_votos = $totalRows_rsResultados;
$total_asociados = $totalRows_rsUsuarios;
$novotos = $total_asociados-$total_votos;
 
if($_GET['excel']==1){
  header("Content-type: application/vnd.ms-word");
  header("Content-Disposition:  filename=\"acta_cierre.doc\";");
}
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
</head>

<body>
<p align="center">FONDO DE  EMPLEADOS FESDIS<br />
  ELECCI&Oacute;N DE DELEGADOS  EN FORMA ELECTR&Oacute;NICA<br />
  25 DE FEBRERO DE 2022</p>
<p align="center"><strong>ACTA CIERRE Y ESCRUTINIO  DE VOTACI&Oacute;N ELECTR&Oacute;NICA</strong><br />
</p>
<p>En Bogot&aacute;, D.C., siendo las 4.00 PM del d&iacute;a 25  de febrero de 2022, se procede a declarar cerrada la jornada de votaci&oacute;n  electr&oacute;nica para la elecci&oacute;n de los Delegados de FONDO DE EMPLEADOS FESDIS, a la Asamblea General Ordinaria  periodo  estatutario 2022 y 2024, verificando lo  siguiente: </p>
<div align="center">
  <table border="1" cellspacing="0" cellpadding="0" width="462">
    <tr>
      <td width="462" colspan="2" valign="top"><div align="center"><strong>REGISTROS&nbsp; DE VOTACI&Oacute;N</strong></div></td>
    </tr>
    <tr>
      <td width="272" valign="top"><div>No. de asociados    h&aacute;biles que ingresaron a plataforma</div></td>
      <td width="190" valign="top">
        <div align="center"><?php echo $total_votos ?></div>
      </td>
    </tr>
    <tr>
      <td width="272" valign="top"><div>No. de asociados    h&aacute;biles que no ingresaron a plataforma</div></td>
      <td width="190" valign="top"><div align="center"><?php echo $novotos; ?></div></td>
    </tr>
    <tr>
      <td width="272" valign="top"><div align="center"><strong>Total    asociados</strong></div></td>
      <td width="190" valign="top"><div align="center"><strong><?php echo $total_asociados; ?></strong> </div></td>
    </tr>
  </table>
</div>
<p>En  consecuencia, se procede a realizar el escrutinio para lo cual se dio inicio a  la revisi&oacute;n y validaci&oacute;n de la informaci&oacute;n enviada por Omega Soluciones Web  referente a los resultados de votaci&oacute;n dentro de aplicativo, conforme al  siguiente procedimiento:</p>
<p><strong>CONTEO DE VOTOS</strong><br />
  Se procede a la validaci&oacute;n y consolidaci&oacute;n de  votos electr&oacute;nicos efectuados en la plataforma <a href="https://fesdis.com.co/web/elecciones/">https://fesdis.com.co/web/elecciones/</a>,  as&iacute;:</p>
<?php do { ?>
<?php 
	$zona = $row_rsZonas['id'];
	
	mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
	$query_rsListas = "SELECT candidatos.*, COUNT(resultados.id) AS votos FROM candidatos LEFT JOIN resultados ON candidatos.id=resultados.candidato WHERE candidatos.zona='$zona' GROUP BY candidatos.id ORDER BY votos DESC, numero*1 ASC ";
	$rsListas = mysql_query($query_rsListas, $eleccionesBBVA) or die(mysql_error());
	$row_rsListas = mysql_fetch_assoc($rsListas);
	$totalRows_rsListas = mysql_num_rows($rsListas);
	
	$i=0;
?>

  <div align="center">
    <table border="1" cellspacing="0" cellpadding="0" width="416">
      
      <tr>
        <td width="416" nowrap="nowrap" colspan="2" valign="bottom"><div align="center"><strong>ELECCI&Oacute;N    DELEGADOS&nbsp; ZONA <?php echo $row_rsZonas['id']; ?> - <?php echo $row_rsZonas['zona']; ?></strong></div></td>
      </tr>
      <tr style="color:blue;">
        <td width="416" nowrap="nowrap" valign="middle"><div>
          <div align="center"><strong>CANDIDATOS</strong></div>
        </div></td>
        <td width="416" valign="bottom"><div align="center"><strong> VOTOS</strong><br />
        </div></td>
      </tr>
      
      
    <?php do { ?>
		<?php 
		$i++;
		
        $colname_rsVotos = "-1";
        if (isset($row_rsListas['id'])) {
          $colname_rsVotos = $row_rsListas['id'];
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
		$votos_zona[$zona]+=$totalRows_rsVotos;
		
	?>		      
      <?php if($i<=$totalRows_rsListas){ ?>
      <tr>
        <td width="416" valign="bottom"><div align="center"><em><?php echo $row_rsListas['nombre']; ?></em></div></td>
        <td width="416" valign="bottom"><div align="center"><?php echo $votos ?></div></td>
      </tr>
      <?php }?>
	  <?php } while ($row_rsListas = mysql_fetch_assoc($rsListas)); ?>
      
      <tr>
        <td width="416" valign="bottom"><div align="center">TOTAL VOTOS 
          ESCRUTADOS</div></td>
        <td width="416" valign="bottom"><div align="center"><?php echo $votos_zona[$zona]; ?></div></td>
      </tr>
      <?php if(1==0){?>
      <tr>
        <td width="416" nowrap="nowrap" valign="bottom"><div align="center">DELEGADOS&nbsp; A&nbsp;    ELEGIR</div></td>
        <td width="416" nowrap="nowrap" valign="bottom"><div align="center"><?php echo $row_rsZonas['elegidos']; ?></div></td>
      </tr>
      <?php }?>
    </table>
    <br />
    <br />
    <br />
  </div>
  <?php } while ($row_rsZonas = mysql_fetch_assoc($rsZonas)); ?><p>&nbsp;</p>
<p>En consecuencia, se procede a entregar el  registro de votantes (base de datos), as&iacute; como, el acta de cierre y escrutinio  de votaci&oacute;n al Comit&eacute; de Elecciones y Escrutinios, quien en Acta de Escrutinios  y despu&eacute;s de contabilizados los votos declarar&aacute; e informar&aacute; oficialmente a los  Delegados Elegidos.&nbsp; </p>
<p>&nbsp;</p>
<p><strong>OBSERVACIONES</strong></p>
<table border="1" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td width="655" valign="top"><br />
        <strong>Anexo acta cierre de    la firma Omega Soluciones Web del proceso electoral de la </strong> </td>
  </tr>
  <tr>
    <td width="655" valign="top"><div><strong>Referencia. </strong></div></td>
  </tr>
  <tr>
    <td width="655" valign="top"><div><strong>&nbsp;</strong></div></td>
  </tr>
  <tr>
    <td width="655" valign="top"><div><strong>&nbsp;</strong></div></td>
  </tr>
  <tr>
    <td width="655" valign="top"><div><strong>&nbsp;</strong></div></td>
  </tr>
  <tr>
    <td width="655" valign="top"><div><strong>&nbsp;</strong></div></td>
  </tr>
  <tr>
    <td width="655" valign="top"><div><strong>&nbsp;</strong></div></td>
  </tr>
</table>
<p>Para  constancia se firma la presente Acta.</p>
<table width="609" border="1" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td width="286" valign="top"><div>NOMBRE</div></td>
    <td width="16" valign="top"><div>&nbsp;</div></td>
    <td width="307" valign="top"><div>NOMBRE</div></td>
  </tr>
  <tr>
    <td width="286" valign="top"><div>C&Eacute;DULA</div></td>
    <td width="16" valign="top"><div>&nbsp;</div></td>
    <td width="307" valign="top"><div>C&Eacute;DULA</div></td>
  </tr>
  <tr>
    <td width="286" valign="top"><div>TEL&Eacute;FONO</div></td>
    <td width="16" valign="top"><div>&nbsp;</div></td>
    <td width="307" valign="top"><div>TEL&Eacute;FONO</div></td>
  </tr>
  <tr>
    <td width="286" valign="top"><div>EN    REPRESENTACI&Oacute;N DEL COMIT&Eacute; DE ESCRUTINIO</div></td>
    <td width="16" valign="top"><div>&nbsp;</div></td>
    <td width="307" valign="top"><div>EN    REPRESENTACI&Oacute;N DE OMEGA SOLUCIONES</div></td>
  </tr>
</table>
<br />
<table width="609" border="1" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td width="286" valign="top"><div>NOMBRE</div></td>
    <td width="16" valign="top"><div>&nbsp;</div></td>
    <td width="307" valign="top"><div>NOMBRE</div></td>
  </tr>
  <tr>
    <td width="286" valign="top"><div>C&Eacute;DULA</div></td>
    <td width="16" valign="top"><div>&nbsp;</div></td>
    <td width="307" valign="top"><div>C&Eacute;DULA</div></td>
  </tr>
  <tr>
    <td width="286" valign="top"><div>TEL&Eacute;FONO</div></td>
    <td width="16" valign="top"><div>&nbsp;</div></td>
    <td width="307" valign="top"><div>TEL&Eacute;FONO</div></td>
  </tr>
  <tr>
    <td width="286" valign="top"><div>EN    REPRESENTACI&Oacute;N DE FEMPHA</div></td>
    <td width="16" valign="top"><div>&nbsp;</div></td>
    <td width="307" valign="top"><div>EN    CALIDAD DE TESTIGO.</div></td>
  </tr>
</table>
<br />
<table width="609" border="1" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td width="286" valign="top"><div>NOMBRE</div></td>
    <td width="16" valign="top"><div>&nbsp;</div></td>
    <td width="307" valign="top"><div>NOMBRE</div></td>
  </tr>
  <tr>
    <td width="286" valign="top"><div>C&Eacute;DULA</div></td>
    <td width="16" valign="top"><div>&nbsp;</div></td>
    <td width="307" valign="top"><div>C&Eacute;DULA</div></td>
  </tr>
  <tr>
    <td width="286" valign="top"><div>TEL&Eacute;FONO</div></td>
    <td width="16" valign="top"><div>&nbsp;</div></td>
    <td width="307" valign="top"><div>TEL&Eacute;FONO</div></td>
  </tr>
  <tr>
    <td width="286" valign="top"><div>EN    CALIDAD DE TESTIGO</div></td>
    <td width="16" valign="top"><div>&nbsp;</div></td>
    <td width="307" valign="top"><div>EN    CALIDAD DE TESTIGO</div></td>
  </tr>
</table>
</body>
</html>
<?php
mysql_free_result($rsZonas);

mysql_free_result($rsResultados);
?>
