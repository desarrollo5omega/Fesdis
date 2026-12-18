<?php error_reporting(E_ERROR | E_PARSE); ?>
<?php require_once('../Connections/eleccionesBBVA.php'); ?>
<?php
// Load the common classes
require_once('../includes/common/KT_common.php');

// Require the MXI classes
require_once ('../includes/mxi/MXI.php');

// Load the tNG classes
require_once('../includes/tng/tNG.inc.php');

// Make a transaction dispatcher instance
$tNGs = new tNG_dispatcher("");

// Make unified connection variable
$conn_eleccionesBBVA = new KT_connection($eleccionesBBVA, $database_eleccionesBBVA);

// Include Multiple Static Pages
$mxiObj = new MXI_Includes("mod");
$mxiObj->IncludeStatic("", "loginVotaciones.php", "", "", "");
$mxiObj->IncludeStatic("tutorial", "tutorial.php", "", "", "");
$mxiObj->IncludeStatic("login", "loginVotaciones.php", "", "", "");
$mxiObj->IncludeStatic("gracias", "gracias.php", "", "", "");
$mxiObj->IncludeStatic("votaciones", "votaciones.php", "", "", "");
$mxiObj->IncludeStatic("candidatos", "candidatos.php", "", "", "");
$mxiObj->IncludeStatic("actualizar", "actualizar.php", "", "", "");
$mxiObj->IncludeStatic("confirmar", "confirmar.php", "", "", "");
$mxiObj->IncludeStatic("confirmar2", "confirmar2.php", "", "", "");
$mxiObj->IncludeStatic("registroDelegados", "registroDelegados.php", "", "", "");
$mxiObj->IncludeStatic("exitoRegistro", "exitoRegistro.php", "", "", "");
$mxiObj->IncludeStatic("solicitarClave", "solicitarClave.php", "", "", "");
$mxiObj->IncludeStatic("solicitarClave2", "solicitarClave2.php", "", "", "");
// End Include Multiple Static Pages

// Make a logout transaction instance
$logoutTransaction1 = new tNG_logoutTransaction($conn_eleccionesBBVA);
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

if($_GET['mod']==""){
	header("Location:login.php");
}
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<!-- saved from url=(0014)about:internet -->
<html xmlns="http://www.w3.org/1999/xhtml">
<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>Elecciones Fondo de Empleados Icontec</title>

<style type="text/css">
td img {display: block;}body {
	background-image: url(../imagenes/fondo.jpg);
	background-position:center top;
	margin-left: 0px;
	margin-top: 0px;
	margin-right: 0px;
	margin-bottom: 0px;
}
</style>
<!--Fireworks CS5 Dreamweaver CS5 target.  Created Mon Sep 05 15:09:25 GMT-0500 2011-->
<script src="../Scripts/AC_RunActiveContent.js" type="text/javascript"></script>
<link href="../includes/skins/mxkollection3.css" rel="stylesheet" type="text/css" media="all" />
<script src="../includes/common/js/base.js" type="text/javascript"></script>
<script src="../includes/common/js/utility.js" type="text/javascript"></script>
<script src="../includes/skins/style.js" type="text/javascript"></script>
<meta name="keywords" content="<?php echo $mxiObj->getKeywords(); ?>" />
<meta name="description" content="<?php echo $mxiObj->getDescription(); ?>" />
<base href="<?php echo mxi_getBaseURL(); ?>" />
<link href="estilos.css" rel="stylesheet" type="text/css" />
<link rel="shortcut icon" href="/favicon.ico" type="image/x-icon">
<link rel="icon" href="/favicon.ico" type="image/x-icon">
</head>
<body>
<div align="center">

  <div class="fondo_header" align="left">
    <div class="enlinea"><img src="imagenes/nuevo2/header_fesdis.png?v=1.01" width="100%" style="max-height:200px;" /></div>
  </div>
    

	<?php
    if($_GET['mod']=="actualizar"){
        $paso=2;
    }
    if($_GET['mod']=="candidatos"){
        $paso=3;
    }
    if($_GET['mod']=="confirmar"){
        $paso=4;
    }
    if($_GET['mod']=="gracias"){
        $paso=5;
    }
      mxi_includes_start("paso.php");
      require(basename("paso.php"));
      mxi_includes_end();
    ?>
    <div align="center" class="alto_votaciones">
          <?php
      $incFileName = $mxiObj->getCurrentInclude();
      if ($incFileName !== null)  {
        mxi_includes_start($incFileName);
        require(basename($incFileName)); // require the page content
        mxi_includes_end();
    }
    
    ?>
    </div>
</div>

<div class="footer_votaciones">
Cels: (+57) 316 472 9487 | PBX: 805 9169 |

Avenida Jiménez No. 7-25, Oficina 811 |

Correo: info@fesdis.com.co
</div>
</body>
</html>
