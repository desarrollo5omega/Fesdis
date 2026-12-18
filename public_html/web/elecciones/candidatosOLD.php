<?php require_once('../Connections/eleccionesBBVA.php'); ?>
<?php
session_start();

// Require the MXI classes
require_once ('../includes/mxi/MXI.php');
?>
<?php
// Load the tNG classes
require_once('../includes/tng/tNG.inc.php');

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

$colname_rsCandidatos = "-1";
if (isset($zona)) {
  $colname_rsCandidatos = $zona;
}
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsCandidatos = sprintf(" SELECT * FROM candidatos WHERE zona = %s ORDER BY numero ASC ", GetSQLValueString($colname_rsCandidatos, "int"),GetSQLValueString($colname_rsCandidatos, "int"));
$rsCandidatos = mysql_query($query_rsCandidatos, $eleccionesBBVA) or die(mysql_error());
$row_rsCandidatos = mysql_fetch_assoc($rsCandidatos);
$totalRows_rsCandidatos = mysql_num_rows($rsCandidatos);


$colname_rsZona = "-1";
if (isset($zona)) {
  $colname_rsZona = $zona;
}
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsZona = sprintf("SELECT * FROM zonas WHERE id = %s", GetSQLValueString($colname_rsZona, "text"));
$rsZona = mysql_query($query_rsZona, $eleccionesBBVA) or die(mysql_error());
$row_rsZona = mysql_fetch_assoc($rsZona);
$totalRows_rsZona = mysql_num_rows($rsZona);

$anio = date("Y")."-".(date("Y")+1);

// Show Dynamic Thumbnail
$objDynamicThumb1 = new tNG_DynamicThumbnail("", "KT_thumbnail1");
$objDynamicThumb1->setFolder("imagenes/");
$objDynamicThumb1->setRenameRule("{rsCandidatos.foto}");
$objDynamicThumb1->setResize(128, 128, true);
$objDynamicThumb1->setWatermark(false);
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
<link href="../estilosSWBBVA.css?v=<?php echo $v; ?>" rel="stylesheet" type="text/css" />

<?php
  mxi_includes_start("seguridad.php");
  require(basename("seguridad.php"));
  mxi_includes_end();
?>

<link rel="stylesheet" type="text/css" href="balloontip.css" />

<script type="text/javascript" src="balloontip.js">

/***********************************************
* Rich HTML Balloon Tooltip- © Dynamic Drive DHTML code library (www.dynamicdrive.com)
* This notice MUST stay intact for legal use
* Visit Dynamic Drive at http://www.dynamicdrive.com/ for full source code
***********************************************/

</script>

<script type="text/javascript">
function validar_checkbox(){
	var max1 = '<?php echo $row_rsZona['elegidos']; ?>';
	max1 = Number(max1);
	var i=0;
	var total=0;

	for(i=1;i<=100;i++){
		if(document.getElementById('c'+i)){
			if(document.getElementById('c'+i).checked===true){
				total++;
				if(document.getElementById('nombre'+i).value=="VOTO EN BLANCO"){
					total=1;
					sel_blanco(i);
				}
			}
		}
	}
	if(total>max1){
		document.getElementById('boton').style.display='none';
		document.getElementById('e1').style.display='';
	}else{
		document.getElementById('boton').style.display='';
		document.getElementById('e1').style.display='none';	
	}
	if(total==0){
		document.getElementById('boton').style.display='none';
		document.getElementById('e1').style.display='none';
	}
	if(total==1){
		document.getElementById('boton').style.display='';
		document.getElementById('e1').style.display='none';
	}
}

function sel_blanco(id){
	var i=0;
	for(i=1;i<=100;i++){
		if(document.getElementById('c'+i)){
			if(document.getElementById('c'+i).checked===true){
				document.getElementById('c'+i).checked=false;
			}
		}
	}
	document.getElementById('c'+id).checked=true;
}

function solo_uno(id){
	var i=0;
	var total=0;
	for(i=1;i<=100;i++){
		if(document.getElementById('c'+i)){
			document.getElementById('c'+i).checked=false;
		}
	}
	document.getElementById(id).checked=true;
}

</script>
</head>

<body >

<form id="form1" name="form1" method="post" action="elecciones.php?mod=confirmar" onsubmit=" return validar();">
<table class="ancho_candidatos" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td valign="top"><p class="bienvenido_votacion3"><strong>Proceso electoral &nbsp;Delegados a la Asamblea  Fondo de Empleados FESDIS <?php echo $anio; ?></strong></p>
      <p class="contenidos14">Apreciado(a) Asociado(a) a continuaci&oacute;n se relacionan los(as) candidatos(as) por los cuales usted podr&aacute; ejercer su derecho al voto.</p>
      <p class="contenidos14">Por favor seleccione uno (1) candidato (a) de su preferencia.</p>      </td>
  </tr>
</table>
<table width="752" align="center">
  <tr>
    <td valign="top" ><table width="670" border="0" align="center" cellpadding="0" cellspacing="0">
        <!-- fwtable fwsrc="candidatos.png" fwpage="P&aacute;gina 1" fwbase="candidatos.jpg" fwstyle="Dreamweaver" fwdocid = "2142283994" fwnested="0" -->
        <tr>
          <td><img src="imagenes/candidatos/spacer.gif" width="670" height="1" border="0" alt="" /></td>
          <td><img src="imagenes/candidatos/spacer.gif" width="1" height="1" border="0" alt="" /></td>
        </tr>
        
          
        
        <tr>
          <td><table width="95%" border="0" align="center" cellpadding="3" cellspacing="0">
            <?php if($totalRows_rsCandidatos > 0){ ?>
            <tr class="div_azul texto_blanco2">
              <td colspan="5"><div align="left"><span style=" text-transform:uppercase; cursor:pointer;" onclick="document.getElementById('lista<?php echo $row_rsCandidatos['lista']; ?>').click();"><?php echo $row_rsZona['zona'] ?></a></span></div></td>
              </tr>
            <tr>
              <td width="30" bgcolor="#FFFFFF">&nbsp;</td>
              
              <td width="30" bgcolor="#FFFFFF"><div align="left"><span class="contenidos12"><strong>N&ordm;</strong></span></div></td>
              <td bgcolor="#FFFFFF" class="contenidos12">Foto</td>
              <td bgcolor="#FFFFFF" class="contenidos12"><div align="left"><strong>Candidato</strong></div></td>
              <td bgcolor="#FFFFFF" class="contenidos12"><div align="left"><strong>Detalle</strong></div></td>
              
            </tr>
            <?php do { ?>
            <?php $i++;?>
            <tr>
              <td bgcolor="#FFFFFF"><div align="left">
                <input type="radio" name="voto" id="c<?php echo $i; ?>" value="<?php echo $row_rsCandidatos['id']; ?>" onclick="solo_uno('c<?php echo $i; ?>');"  />
                <input id="nombre<?php echo $i; ?>" type="hidden" value="<?php echo ($row_rsCandidatos['nombre']); ?>"  />
              </div></td>
             
              <td bgcolor="#FFFFFF"><div align="left"><span class="contenidos12"><?php if($row_rsCandidatos['numero']!="99"){ echo $row_rsCandidatos['numero'];} else{ echo 0;} ?></span></div></td>
              <td bgcolor="#FFFFFF"><?php if(file_exists('fotos/'.$row_rsCandidatos['numero'].'.jpg') and 1==1){ ?><div align="center" onclick="document.getElementById('c<?php echo $i; ?>').click();"><img src="fotos/<?php echo $row_rsCandidatos['numero']; ?>.jpg" height="100" /></div><?php }?></td>               
              <td bgcolor="#FFFFFF"><div align="center" class="contenidos12 pointer" onclick="document.getElementById('c<?php echo $i; ?>').click();">
                  <div align="left"> <span class="contenidos12"><?php echo utf8_encode($row_rsCandidatos['nombre']); ?></span></div>
              </div></td>
              <td bgcolor="#FFFFFF"><div align="center" class="contenidos12 pointer" onclick="document.getElementById('c<?php echo $i; ?>').click();">
                <div align="left"><?php echo $row_rsCandidatos['suplente']; ?></div>
              </div></td>

            </tr>
            <?php } while ($row_rsCandidatos = mysql_fetch_assoc($rsCandidatos)); ?>
            <tr>
              <td colspan="5">&nbsp;</td>
              </tr>
            
            <?php }?>
          </table>        </td>
          <td><img src="imagenes/candidatos/spacer.gif" width="1" height="134" border="0" alt="" /></td>
        </tr>   
        
      </table></td>
  </tr>
</table>
<div align="center">
  <input type="submit" name="boton" id="boton" value="Continuar" class="boton_votaciones2" style="display:;" />
  <div id="e1" class="caja_error" style="display:none;">Debe seleccionar m&aacute;ximo <?php echo $row_rsZona['elegidos']; ?> candidatos</div>
  <input type="hidden" name="votacion" id="votacion" value="<?php echo $votacion; ?>" />
</div>
<div style="height:10px;"></div>
</form>

<div style="height:20px;"></div>
<div align="center" class="contenidos12" style="display:none;">Si  la zona asignada esta errada favor enviar un correo a <a href="mailto:elecciones@colaborar.org.co">elecciones@colaborar.org.co</a></div>

</body>
</html>
<?php
mysql_free_result($rsCandidatos);

mysql_free_result($rsZona);

mysql_free_result($rsListas);

mysql_free_result($rsVotacion);

mysql_free_result($rsUsuario);
?>
