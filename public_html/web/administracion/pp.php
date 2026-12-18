<?php require_once('../Connections/conexion_BBVA.php'); ?>
<?php
// Load the common classes
require_once('../includes/common/KT_common.php');

// Require the MXI classes
require_once ('../includes/mxi/MXI.php');

// Load the tNG classes
require_once('../includes/tng/tNG.inc.php');

// Make a transaction dispatcher instance
$tNGs = new tNG_dispatcher("../");

// Make unified connection variable
$conn_conexion_BBVA = new KT_connection($conexion_BBVA, $database_conexion_BBVA);

//Start Restrict Access To Page
$restrict = new tNG_RestrictAccess($conn_conexion_BBVA, "../");
//Grand Levels: Level
$restrict->addLevel("0");
$restrict->addLevel("1");
$restrict->addLevel("2");
$restrict->addLevel("4");
$restrict->addLevel("5");
$restrict->addLevel("6");
$restrict->addLevel("7");
$restrict->Execute();
//End Restrict Access To Page

// Make a logout transaction instance
$logoutTransaction = new tNG_logoutTransaction($conn_conexion_BBVA);
$tNGs->addTransaction($logoutTransaction);
// Register triggers
$logoutTransaction->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "GET", "KT_logout_now");
$logoutTransaction->registerTrigger("END", "Trigger_Default_Redirect", 99, "index.php");
// Add columns
// End of logout transaction instance

// Execute all the registered transactions
$tNGs->executeTransactions();

// Get the transaction recordset
$rscustom = $tNGs->getRecordset("custom");
$row_rscustom = mysql_fetch_assoc($rscustom);
$totalRows_rscustom = mysql_num_rows($rscustom);
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>.O. CMS Omega .O.</title>
<link href="css/administracion.css" rel="stylesheet" type="text/css" />
<link href="../includes/skins/mxkollection3.css" rel="stylesheet" type="text/css" media="all" />
<script src="../includes/common/js/base.js" type="text/javascript"></script>
<script src="../includes/common/js/utility.js" type="text/javascript"></script>
<script src="../includes/skins/style.js" type="text/javascript"></script>
</head>

<body>
<div align="center">
<table width="950" border="0" cellspacing="10" cellpadding="0">
  <tr>
    <td width="200"  valign="top"><div align="center">
        <?php
  mxi_includes_start("panel.php");
  require(basename("panel.php"));
  mxi_includes_end();
?>
  </div></td>
<td height="130" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td height="140" valign="middle"><table border="0" cellspacing="5" cellpadding="0">
      <tr>
        <td><img src="imagenes/logo-interna.png" height="100" align="left" /></td>
        <td valign="bottom"><div align="left" class="contenidosheader">Cll 56 #13-28 of 203<br />
          Tels: 314 5891 - 248 8592<br />
          info@omegawebsystems.com</div></td>
      </tr>
    </table></td>
  </tr>
  <tr>
    <td>
    
    <div align="right"> <a href="<?php echo $logoutTransaction->getLogoutLink(); ?>"><img src="imagenes/iconos/icono-44.png" border="0" class="salir"/></a>
    <div class="cuadropri">
    <div align="center">
              <?php
  mxi_includes_start("pp2.php");
  require(basename("pp2.php"));
  mxi_includes_end();
?></div>
    </div>
    </div>    </td>
  </tr>
</table>  </td>
  </tr>
  <tr>
    <td colspan="2"  valign="top" class="textoslogin"><div align="center" style=" color:#66CCFF; font-size:13PX;">WWW.OMEGAWEBSYSTEMS.COM</div></td>
    </tr>
</table>
</div>
</body>
</html>
