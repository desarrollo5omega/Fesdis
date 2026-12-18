<?php error_reporting(E_ERROR | E_PARSE); ?>
<?php require_once('Connections/conexion_BBVA.php'); ?>
<?php
// Load the common classes
require_once('includes/common/KT_common.php');

// Require the MXI classes
require_once ('includes/mxi/MXI.php');

// Load the tNG classes
require_once('includes/tng/tNG.inc.php');

// Make a transaction dispatcher instance
$tNGs = new tNG_dispatcher("");

// Make unified connection variable
$conn_conexion_BBVA = new KT_connection($conexion_BBVA, $database_conexion_BBVA);

// Include Multiple Static Pages
$mxiObj = new MXI_Includes("mod");
$mxiObj->IncludeStatic("", "loginVotaciones.php", "", "", "");
$mxiObj->IncludeStatic("gracias", "gracias.php", "", "", "");
$mxiObj->IncludeStatic("votaciones", "votaciones.php", "", "", "");
$mxiObj->IncludeStatic("candidatos", "candidatos.php", "", "", "");
$mxiObj->IncludeStatic("actualizar", "actualizar.php", "", "", "");
$mxiObj->IncludeStatic("confirmar", "confirmar.php", "", "", "");
$mxiObj->IncludeStatic("confirmar2", "confirmar2.php", "", "", "");
// End Include Multiple Static Pages

// Make a logout transaction instance
$logoutTransaction1 = new tNG_logoutTransaction($conn_conexion_BBVA);
$tNGs->addTransaction($logoutTransaction1);
// Register triggers
$logoutTransaction1->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "GET", "KT_logout_now");
$logoutTransaction1->registerTrigger("END", "Trigger_Default_Redirect", 99, "elecciones.php");
// Add columns
// End of logout transaction instance

// Execute all the registered transactions
$tNGs->executeTransactions();

// Get the transaction recordset
$rscustom = $tNGs->getRecordset("custom");
$row_rscustom = mysql_fetch_assoc($rscustom);
$totalRows_rscustom = mysql_num_rows($rscustom);
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<!-- saved from url=(0014)about:internet -->
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title><?php echo $mxiObj->getTitle(); ?></title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<style type="text/css">
td img {display: block;}body {
	background-image: url(imagenes/fondo.jpg);
	background-position:center top;
	margin-left: 0px;
	margin-top: 0px;
	margin-right: 0px;
	margin-bottom: 0px;
}
</style>
<!--Fireworks CS5 Dreamweaver CS5 target.  Created Mon Sep 05 15:09:25 GMT-0500 2011-->
<script src="Scripts/AC_RunActiveContent.js" type="text/javascript"></script>
<link href="includes/skins/mxkollection3.css" rel="stylesheet" type="text/css" media="all" />
<script src="includes/common/js/base.js" type="text/javascript"></script>
<script src="includes/common/js/utility.js" type="text/javascript"></script>
<script src="includes/skins/style.js" type="text/javascript"></script>
<meta name="keywords" content="<?php echo $mxiObj->getKeywords(); ?>" />
<meta name="description" content="<?php echo $mxiObj->getDescription(); ?>" />
<base href="<?php echo mxi_getBaseURL(); ?>" />
</head>
<body bgcolor="#ffffff">
<div align="center">
  <table style="display: inline-table;" border="0" cellpadding="0" cellspacing="0" width="1024">
    <!-- fwtable fwsrc="internas c.png" fwpage="Page 1" fwbase="internas.png" fwstyle="Dreamweaver" fwdocid = "150992324" fwnested="0" -->
    <tr>
      <td><img src="images/spacer.gif" width="37" height="1" border="0" alt="" /></td>
      <td><img src="images/spacer.gif" width="12" height="1" border="0" alt="" /></td>
      <td><img src="images/spacer.gif" width="7" height="1" border="0" alt="" /></td>
      <td><img src="images/spacer.gif" width="20" height="1" border="0" alt="" /></td>
      <td><img src="images/spacer.gif" width="7" height="1" border="0" alt="" /></td>
      <td><img src="images/spacer.gif" width="51" height="1" border="0" alt="" /></td>
      <td><img src="images/spacer.gif" width="9" height="1" border="0" alt="" /></td>
      <td><img src="images/spacer.gif" width="38" height="1" border="0" alt="" /></td>
      <td><img src="images/spacer.gif" width="7" height="1" border="0" alt="" /></td>
      <td><img src="images/spacer.gif" width="40" height="1" border="0" alt="" /></td>
      <td><img src="images/spacer.gif" width="8" height="1" border="0" alt="" /></td>
      <td><img src="images/spacer.gif" width="34" height="1" border="0" alt="" /></td>
<div align="center"><?php include('botoneramovil.php'); ?></div><td><img src="images/spacer.gif" width="4" height="1" border="0" alt="" /></td>
      <td><img src="images/spacer.gif" width="10" height="1" border="0" alt="" /></td>
      <td><img src="images/spacer.gif" width="69" height="1" border="0" alt="" /></td>
      <td><img src="images/spacer.gif" width="7" height="1" border="0" alt="" /></td>
      <td><img src="images/spacer.gif" width="270" height="1" border="0" alt="" /></td>
      <td><img src="images/spacer.gif" width="45" height="1" border="0" alt="" /></td>
      <td><img src="images/spacer.gif" width="7" height="1" border="0" alt="" /></td>
      <td><img src="images/spacer.gif" width="260" height="1" border="0" alt="" /></td>
      <td><img src="images/spacer.gif" width="15" height="1" border="0" alt="" /></td>
      <td><img src="images/spacer.gif" width="18" height="1" border="0" alt="" /></td>
      <td><img src="images/spacer.gif" width="26" height="1" border="0" alt="" /></td>
      <td><img src="images/spacer.gif" width="23" height="1" border="0" alt="" /></td>
      <td><img src="images/spacer.gif" width="1" height="1" border="0" alt="" /></td>
    </tr>
    <tr>
      <td colspan="24">
<div align="center"><?php include('botoneramovil.php'); ?></div>
	  </td>
      <td><img src="images/spacer.gif" width="1" height="319" border="0" alt="" /></td>
    </tr>
    <tr>
      <td colspan="5" background="images/internas_r2_c1.png">&nbsp;</td>
      <td colspan="15">
      <?php $useragent=$_SERVER['HTTP_USER_AGENT'];    if(preg_match('/android.+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|meego.+mobile|midp|mmp|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows (ce|phone)|xda|xiino/i',$useragent)||preg_match('/1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(di|rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i',substr($useragent,0,4)))
{ ?>
      <?php
  mxi_includes_start("flash/botonera3.html");
  require(basename("flash/botonera3.html"));
  mxi_includes_end();
?>
<?php }else{ ?>
	  <script type="text/javascript">
AC_FL_RunContent( 'codebase','http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=9,0,28,0','width','859','height','95','src','flash/botonera3','quality','high','pluginspage','http://www.adobe.com/shockwave/download/download.cgi?P1_Prod_Version=ShockwaveFlash','wmode','opaque','movie','flash/botonera3' ); //end AC code
</script>
<noscript><object classid="clsid:D27CDB6E-AE6D-11cf-96B8-444553540000" codebase="http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=9,0,28,0" width="859" height="95">
        <param name="movie" value="flash/botonera3.swf" />
        <param name="quality" value="high" />
        <param name="wmode" value="opaque" />
        <embed src="flash/botonera3.swf" width="859" height="95" quality="high" pluginspage="http://www.adobe.com/shockwave/download/download.cgi?P1_Prod_Version=ShockwaveFlash" type="application/x-shockwave-flash" wmode="opaque"></embed>
      </object>
</noscript>
	  <?php } ?>      
      </td>
      <td colspan="4" background="images/internas_r2_c21.png">&nbsp;</td>
      <td><img src="images/spacer.gif" width="1" height="40" border="0" alt="" /></td>
    </tr>
    <tr>
      <td colspan="24"><img name="internas_r3_c1" src="images/internas_r3_c1.png" width="1024" height="17" border="0" id="internas_r3_c1" alt="" /></td>
      <td><img src="images/spacer.gif" width="1" height="17" border="0" alt="" /></td>
    </tr>
    <tr>
      <td rowspan="26" colspan="2"><img name="internas_r4_c1" src="images/internas_r4_c1.png" width="49" height="811" border="0" id="internas_r4_c1" alt="" /></td>
      <td rowspan="16"><img name="internas_r4_c3" src="images/internas_r4_c3.png" width="7" height="262" border="0" id="internas_r4_c3" alt="" /></td>
      <td colspan="10"><img name="internas_r4_c4" src="images/internas_r4_c4.png" width="218" height="12" border="0" id="internas_r4_c4" alt="" /></td>
      <td rowspan="16"><img name="internas_r4_c14" src="images/internas_r4_c14.png" width="10" height="262" border="0" id="internas_r4_c14" alt="" /></td>
      <td rowspan="2" colspan="7"><img name="internas_r4_c15" src="images/internas_r4_c15.png" width="673" height="22" border="0" id="internas_r4_c15" alt="" /></td>
      <td rowspan="26"><img name="internas_r4_c22" src="images/internas_r4_c22.png" width="18" height="811" border="0" id="internas_r4_c22" alt="" /></td>
      <td rowspan="26" colspan="2"><img name="internas_r4_c23" src="images/internas_r4_c23.png" width="49" height="811" border="0" id="internas_r4_c23" alt="" /></td>
      <td><img src="images/spacer.gif" width="1" height="12" border="0" alt="" /></td>
    </tr>
    <tr>
      <td rowspan="2" colspan="10"><img name="internas_r5_c4" src="images/internas_r5_c4.png" width="218" height="20" border="0" id="internas_r5_c4" alt="" /></td>
      <td><img src="images/spacer.gif" width="1" height="10" border="0" alt="" /></td>
    </tr>
    <tr>
      <td colspan="7" rowspan="22" valign="top" background="images/internas_r6_c15.png"><div align="left" style="background:url(imagenes/fondo-login.png); background-repeat:no-repeat; overflow:auto; width:556px; height:390px; vertical-align:middle;"> <br />
      <?php
  $incFileName = $mxiObj->getCurrentInclude();
  if ($incFileName !== null)  {
    mxi_includes_start($incFileName);
    require(basename($incFileName)); // require the page content
    mxi_includes_end();
}







?>
      </div>
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td>&nbsp;</td>
          </tr>
        </table></td>
      <td><img src="images/spacer.gif" width="1" height="10" border="0" alt="" /></td>
    </tr>
    <tr>
      <td colspan="10" rowspan="10" valign="top" bgcolor="#86BC25">
        <?php
  mxi_includes_start("moduloNoticias.php");
  require(basename("moduloNoticias.php"));
  mxi_includes_end();
?></td>
      <td><img src="images/spacer.gif" width="1" height="39" border="0" alt="" /></td>
    </tr>
    <tr>
      <td><img src="images/spacer.gif" width="1" height="7" border="0" alt="" /></td>
    </tr>
    <tr>
      <td><img src="images/spacer.gif" width="1" height="28" border="0" alt="" /></td>
    </tr>
    <tr>
      <td><img src="images/spacer.gif" width="1" height="7" border="0" alt="" /></td>
    </tr>
    <tr>
      <td><img src="images/spacer.gif" width="1" height="30" border="0" alt="" /></td>
    </tr>
    <tr>
      <td><img src="images/spacer.gif" width="1" height="7" border="0" alt="" /></td>
    </tr>
    <tr>
      <td><img src="images/spacer.gif" width="1" height="37" border="0" alt="" /></td>
    </tr>
    <tr>
      <td><img src="images/spacer.gif" width="1" height="7" border="0" alt="" /></td>
    </tr>
    <tr>
      <td><img src="images/spacer.gif" width="1" height="33" border="0" alt="" /></td>
    </tr>
    <tr>
      <td><img src="images/spacer.gif" width="1" height="7" border="0" alt="" /></td>
    </tr>
    <tr>
      <td colspan="10"><img name="internas_r17_c4" src="images/internas_r17_c4.png" width="218" height="9" border="0" id="internas_r17_c4" alt="" /></td>
      <td><img src="images/spacer.gif" width="1" height="9" border="0" alt="" /></td>
    </tr>
    <tr>
      <td colspan="10"><a href="noticias.php"><img name="internas_r18_c4" src="images/internas_r18_c4.png" width="218" height="12" border="0" id="internas_r18_c4" alt="" /></a></td>
      <td><img src="images/spacer.gif" width="1" height="12" border="0" alt="" /></td>
    </tr>
    <tr>
      <td colspan="10"><img name="internas_r19_c4" src="images/internas_r19_c4.png" width="218" height="7" border="0" id="internas_r19_c4" alt="" /></td>
      <td><img src="images/spacer.gif" width="1" height="7" border="0" alt="" /></td>
    </tr>
    <tr>
      <td colspan="12"><img name="internas_r20_c3" src="images/internas_r20_c3.png" width="235" height="21" border="0" id="internas_r20_c3" alt="" /></td>
      <td><img src="images/spacer.gif" width="1" height="21" border="0" alt="" /></td>
    </tr>
    <tr>
      <td colspan="12"><img name="internas_r21_c3" src="images/internas_r21_c3.png" width="235" height="238" border="0" id="internas_r21_c3" alt="" /></td>
      <td><img src="images/spacer.gif" width="1" height="238" border="0" alt="" /></td>
    </tr>
    <tr>
      <td colspan="12"><img name="internas_r22_c3" src="images/internas_r22_c3.png" width="235" height="23" border="0" id="internas_r22_c3" alt="" /></td>
      <td><img src="images/spacer.gif" width="1" height="23" border="0" alt="" /></td>
    </tr>
    <tr>
      <td colspan="12"><a href="contactenos.php"><img name="internas_r23_c3" src="images/internas_r23_c3.png" width="235" height="52" border="0" id="internas_r23_c3" alt="" /></a></td>
      <td><img src="images/spacer.gif" width="1" height="52" border="0" alt="" /></td>
    </tr>
    <tr>
      <td colspan="12"><a href="contactenos.php"><img name="internas_r24_c3" src="images/internas_r24_c3.png" width="235" height="124" border="0" id="internas_r24_c3" alt="" /></a></td>
      <td><img src="images/spacer.gif" width="1" height="124" border="0" alt="" /></td>
    </tr>
    <tr>
      <td colspan="12"><img name="internas_r25_c3" src="images/internas_r25_c3.png" width="235" height="10" border="0" id="internas_r25_c3" alt="" /></td>
      <td><img src="images/spacer.gif" width="1" height="10" border="0" alt="" /></td>
    </tr>
    <tr>
      <td colspan="12"><img name="internas_r26_c3" src="images/internas_r26_c3.png" width="235" height="38" border="0" id="internas_r26_c3" alt="" /></td>
      <td><img src="images/spacer.gif" width="1" height="38" border="0" alt="" /></td>
    </tr>
    <tr>
      <td rowspan="3" colspan="2"><img name="internas_r27_c3" src="images/internas_r27_c3.png" width="27" height="43" border="0" id="internas_r27_c3" alt="" /></td>
      <td rowspan="3" colspan="2"><img name="internas_r27_c5" src="images/internas_r27_c5.png" width="58" height="43" border="0" id="internas_r27_c5" alt="" /></td>
      <td rowspan="3"><img name="internas_r27_c7" src="images/internas_r27_c7.png" width="9" height="43" border="0" id="internas_r27_c7" alt="" /></td>
      <td rowspan="3"><img name="internas_r27_c8" src="images/internas_r27_c8.png" width="38" height="43" border="0" id="internas_r27_c8" alt="" /></td>
      <td rowspan="3"><img name="internas_r27_c9" src="images/internas_r27_c9.png" width="7" height="43" border="0" id="internas_r27_c9" alt="" /></td>
      <td rowspan="3"><img name="internas_r27_c10" src="images/internas_r27_c10.png" width="40" height="43" border="0" id="internas_r27_c10" alt="" /></td>
      <td rowspan="3"><img name="internas_r27_c11" src="images/internas_r27_c11.png" width="8" height="43" border="0" id="internas_r27_c11" alt="" /></td>
      <td rowspan="3"><img name="internas_r27_c12" src="images/internas_r27_c12.png" width="34" height="43" border="0" id="internas_r27_c12" alt="" /></td>
      <td rowspan="3" colspan="2"><img name="internas_r27_c13" src="images/internas_r27_c13.png" width="14" height="43" border="0" id="internas_r27_c13" alt="" /></td>
      <td><img src="images/spacer.gif" width="1" height="6" border="0" alt="" /></td>
    </tr>
    <tr>
      <td colspan="7"><img name="internas_r28_c15" src="images/internas_r28_c15.png" width="673" height="19" border="0" id="internas_r28_c15" alt="" /></td>
      <td><img src="images/spacer.gif" width="1" height="19" border="0" alt="" /></td>
    </tr>
    <tr>
      <td colspan="7"><img name="internas_r29_c15" src="images/internas_r29_c15.png" width="673" height="18" border="0" id="internas_r29_c15" alt="" /></td>
      <td><img src="images/spacer.gif" width="1" height="18" border="0" alt="" /></td>
    </tr>
    <tr>
      <td colspan="24"><img name="internas_r30_c1" src="images/internas_r30_c1.png" width="1024" height="20" border="0" id="internas_r30_c1" alt="" /></td>
      <td><img src="images/spacer.gif" width="1" height="20" border="0" alt="" /></td>
    </tr>
    <tr>
      <td rowspan="4"><img name="internas_r31_c1" src="images/internas_r31_c1.png" width="37" height="243" border="0" id="internas_r31_c1" alt="" /></td>
      <td colspan="22"><img name="internas_r31_c2" src="images/internas_r31_c2.png" width="964" height="7" border="0" id="internas_r31_c2" alt="" /></td>
      <td rowspan="4"><img name="internas_r31_c24" src="images/internas_r31_c24.png" width="23" height="243" border="0" id="internas_r31_c24" alt="" /></td>
      <td><img src="images/spacer.gif" width="1" height="7" border="0" alt="" /></td>
    </tr>
    <tr>
      <td colspan="14" valign="top" background="images/internas_r32_c2.png"><table width="100%" border="0" cellspacing="2" cellpadding="0">
        <tr>
          <td class="titulosModNoticias"><img src="title/tittles-05.png" width="170" height="20" /></td>
        </tr>
        <tr>
          <td><?php
  mxi_includes_start("enlacesdeinteres.php");
  require(basename("enlacesdeinteres.php"));
  mxi_includes_end();
?></td>
        </tr>
        <tr>
          <td align="center"><div align="right"><span class="contenidos"><a href="enlaces.php" class="contenidos">Ver todos[+]</a></span></div></td>
        </tr>
      </table></td>
      <td><img name="internas_r32_c16" src="images/internas_r32_c16.png" width="7" height="178" border="0" id="internas_r32_c16" alt="" /></td>
      <td colspan="2" valign="top" background="images/internas_r32_c17.png"><table width="100%" border="0" cellspacing="2" cellpadding="0">
        <tr>
          <td class="titulosModNoticias"><img src="title/tittles-06.png" alt="" width="170" height="20" /></td>
        </tr>
        <tr>
          <td><?php
  mxi_includes_start("preguntasFrecuentes.php");
  require(basename("preguntasFrecuentes.php"));
  mxi_includes_end();
?></td>
        </tr>
        <tr>
          <td><div align="right" class="contenidos"><a href="preguntasFrecuentesTodase.php" class="contenidos">Ver todos[+]</a></div></td>
        </tr>
      </table></td>
      <td><img name="internas_r32_c19" src="images/internas_r32_c19.png" width="7" height="178" border="0" id="internas_r32_c19" alt="" /></td>
      <td colspan="4" valign="top" background="images/internas_r32_c20.png"><table width="100%" border="0" cellspacing="2" cellpadding="0"><tr><td class="contenidos"><table width="100%" border="0" cellspacing="2" cellpadding="0">
        <tr>
          <td class="contenidos"><img src="title/tittles-07.png" alt="" width="170" height="20" /></td>
        </tr>
        <tr>
          <td><?php
  mxi_includes_start("beneficios.php");
  require(basename("beneficios.php"));
  mxi_includes_end();
?></td>
        </tr>
        <tr>
          <td><div align="right"><a href="nuestrosBeneficios.php" class="contenidos">Ver todos[+]</a></div></td>
        </tr>
      </table></td>
        </tr>
      </table></td>
      <td><img src="images/spacer.gif" width="1" height="178" border="0" alt="" /></td>
    </tr>
    <tr>
      <td colspan="22"><img src="images/internas_r33_c2.png" alt="" name="internas_r33_c2" width="964" height="44" border="0" usemap="#index_r40_c2Map" id="internas_r33_c2" />
        <map name="index_r40_c2Map" id="index_r40_c2Map">
          <area shape="rect" coords="63,11,99,33" href="index.php" target="_self" alt="FELEVAPAN" />
          <area shape="rect" coords="145,9,230,33" href="quienes.php" target="_self" alt="FELEVAPAN" />
          <area shape="rect" coords="275,9,369,35" href="portafolio.php" target="_self" alt="FELEVAPAN" />
          <area shape="rect" coords="415,11,501,34" href="sedes.php" target="_self" alt="FELEVAPAN" />
          <area shape="rect" coords="545,10,650,36" href="centrosatencion.php" target="_self" alt="FELEVAPAN" />
          <area shape="rect" coords="695,10,770,34" href="normatividad.php" target="_self" alt="FELEVAPAN" />
          <area shape="rect" coords="815,11,888,36" href="contactenos.php" target="_self" alt="FELEVAPAN" />
        </map>      </td>
      <td><img src="images/spacer.gif" width="1" height="44" border="0" alt="" /></td>
    </tr>
    <tr>
      <td colspan="22"><img name="internas_r34_c2" src="images/internas_r34_c2.png" width="964" height="14" border="0" id="internas_r34_c2" alt="" /></td>
      <td><img src="images/spacer.gif" width="1" height="14" border="0" alt="" /></td>
    </tr>
    <tr>
      <td colspan="24"><img src="images/internas_r35_c1.png" alt="" name="internas_r35_c1" width="1024" height="31" border="0" usemap="#index_r42_c1Map" id="internas_r35_c1" />
        <map name="index_r42_c1Map" id="index_r42_c1Map">
          <area shape="rect" coords="788,9,979,27" href="http://omegawebsystems.com" target="_blank" alt="Omega Web Systems" />
        </map>      </td>
      <td><img src="images/spacer.gif" width="1" height="31" border="0" alt="" /></td>
    </tr>
  </table>
</div>
</body>
</html>
