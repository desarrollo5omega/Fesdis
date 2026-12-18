<?php require_once('../Connections/eleccionesBBVA.php'); ?>
<?php 
session_start();

// Require the MXI classes
require_once ('../includes/mxi/MXI.php');
?>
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



$colname_rsUsuario = "-1";
if (isset($_SESSION['id'])) {
  $colname_rsUsuario = $_SESSION['id'];
}
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsUsuario = sprintf("SELECT * FROM usuarios_elecciones WHERE id = %s", GetSQLValueString($colname_rsUsuario, "int"));
$rsUsuario = mysql_query($query_rsUsuario, $eleccionesBBVA) or die(mysql_error());
$row_rsUsuario = mysql_fetch_assoc($rsUsuario);
$totalRows_rsUsuario = mysql_num_rows($rsUsuario);

$zona = $row_rsUsuario['zona'];

$colname_rsZona = "-1";
if (isset($zona)) {
  $colname_rsZona = $zona;
}
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsZona = sprintf("SELECT * FROM zonas WHERE id = %s", GetSQLValueString($colname_rsZona, "text"));
$rsZona = mysql_query($query_rsZona, $eleccionesBBVA) or die(mysql_error());
$row_rsZona = mysql_fetch_assoc($rsZona);
$totalRows_rsZona = mysql_num_rows($rsZona);

$voto = $_POST['voto'];

$colname_rsCandidatos = "-1";
if (isset($zona)) {
  $colname_rsCandidatos = $zona;
}
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsCandidatos = sprintf("(SELECT * FROM candidatos WHERE zona = %s AND numero != 0 AND id='$voto' ORDER BY numero ASC) UNION (SELECT * FROM candidatos WHERE zona = %s AND numero = 0)", GetSQLValueString($colname_rsCandidatos, "int"),GetSQLValueString($colname_rsCandidatos, "int"));
$rsCandidatos = mysql_query($query_rsCandidatos, $eleccionesBBVA) or die(mysql_error());
$row_rsCandidatos = mysql_fetch_assoc($rsCandidatos);
$totalRows_rsCandidatos = mysql_num_rows($rsCandidatos);

$anio = date("Y")."-".(date("Y")+1);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
<link href="../estilosSWBBVA.css?v=<?php echo $v; ?>" rel="stylesheet" type="text/css" />
<?php 
$total = 0;
if($_POST['voto']!=""){
	$total = 1;
}

if($total==0){
?>
<script type="text/javascript">
    	alert('No selecciono un candidato');
    	document.location = "elecciones.php?mod=candidatos";
    </script>
<?php }?>

<?php
  mxi_includes_start("seguridad.php");
  require(basename("seguridad.php"));
  mxi_includes_end();
?>
</head>

<body>
<?php //print_r($_POST); ?>
<form id="form1" name="form1" method="post" action="guardarRespuesta.php">
<table class="ancho_candidatos" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td valign="top"><p class="bienvenido_votacion3"><strong>Proceso electoral &nbsp;Delegados a la Asamblea Fondo de Empleados FESDIS <?php echo $anio; ?></strong></p>
      <p  class="contenidos14">Se&ntilde;or asociado, usted seleccion&oacute; los siguientes candidatos. debe hacer click en el bot&oacute;n confirmar.    </p></td>
  </tr>
</table>
<table class="ancho_candidatos" height="128" align="center" >
  <?php 
// Show IF Conditional region1 
if ($total>0) {
?>
    <tr>
      <td valign="top"><table width="95%" border="0" align="center" cellpadding="3" cellspacing="0" class="contenidos12" style="margin-top:20px;">

            <tr class="div_azul texto_blanco2">
              <td colspan="5"><span style=" text-transform:uppercase;"><?php echo $row_rsZona['zona'] ?></span></a></td>
            </tr>

            <tr>
              <td width="30" bgcolor="#FFFFFF" class="contenidos12">&nbsp;</td>
              <td width="30" bgcolor="#FFFFFF" class="contenidos12"><div align="left"><strong>N&ordm;</strong></div></td>
              <td bgcolor="#FFFFFF">Foto</td>
              <td bgcolor="#FFFFFF" class="contenidos12"><div align="left"><strong>Candidato</strong></div></td>
              <td bgcolor="#FFFFFF"><div align="left"><strong>Detalle</strong></div></td>
              
            </tr>
			<?php if($_POST['voto']>0){ ?>
            <tr>
            	<td bgcolor="#FFFFFF"><label><input type="radio" checked="checked" disabled="disabled" /></label>
                <input name="candidato" id="c<?php echo $i; ?>" type="hidden" value="<?php echo $row_rsCandidatos['id']; ?>" />                </td>
                <td bgcolor="#FFFFFF"><div align="left"><?php if($row_rsCandidatos['numero']!="99"){ echo $row_rsCandidatos['numero'];} else{ echo 0;} ?></div></td>
                <td bgcolor="#FFFFFF"><?php if(file_exists('fotos/'.$row_rsCandidatos['numero'].'.jpg') and 1==1){ ?><div align="center" onclick="document.getElementById('c<?php echo $i; ?>').click();"><img src="fotos/<?php echo $row_rsCandidatos['numero']; ?>.jpg" height="100" /></div><?php }?></td>
                <td bgcolor="#FFFFFF"><div align="left"><?php echo utf8_encode($row_rsCandidatos['nombre']); ?></div></td>
                
                <td bgcolor="#FFFFFF"><div align="center" class="contenidos12 pointer" onclick="document.getElementById('c<?php echo $i; ?>').click();">
                  <div align="left"><?php echo $row_rsCandidatos['suplente']; ?></div>
                </div></td>

            </tr>
            <?php }?>  
      </table></td>
    </tr>
    <?php } 
// endif Conditional region1
?>
  <?php 
// Show IF Conditional region2 
if (@$_POST['candidato'] == 0) {
?>
    
    <?php } 
// endif Conditional region2
?>
</table>

  <div align="center">
  	<div style="display:; margin-top:30px;">
<span class="contenidos14"><strong>Escriba alguna sugerencia, propuesta, queja o felicitaci&oacute;n para la asamblea</strong></span><br />
          <textarea name="opinion" id="opinion" cols="30" rows="3" class="observacion_votacion"></textarea>
    </div>
<br />
        <br />    
    <input type="submit" name="continuar" id="continuar" value="Confirmar" class="boton_votaciones2" />
    <input type="hidden" name="voto" id="voto" value="<?php echo $_POST['voto']; ?>" />
    <input type="hidden" name="votacion" id="votacion" value="<?php echo $_POST['votacion']; ?>" />
    <input type="hidden" name="zona" id="zona" value="<?php echo $row_rsUsuario['zona']; ?>" />

    <input type="button" name="button" id="button" value="Retornar" class="boton_votaciones2b" onclick="document.location = 'elecciones.php?mod=candidatos';" />
  </div>
</form>
<p align="center">&nbsp;</p>
</body>
</html>
<?php
mysql_free_result($rsCandidatos);

mysql_free_result($rsUsuario);

mysql_free_result($rsVotacion);
?>
