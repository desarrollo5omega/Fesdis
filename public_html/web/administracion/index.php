<?php require_once('../Connections/conexion_BBVA.php'); ?>
<?php
// Load the common classes
require_once('../includes/common/KT_common.php');

// Load the tNG classes
require_once('../includes/tng/tNG.inc.php');

// Make a transaction dispatcher instance
$tNGs = new tNG_dispatcher("../");

// Make unified connection variable
$conn_conexion_BBVA = new KT_connection($conexion_BBVA, $database_conexion_BBVA);

// Start trigger
$formValidation = new tNG_FormValidation();
$formValidation->addField("kt_login_user", true, "text", "", "", "", "");
$formValidation->addField("kt_login_password", true, "text", "", "", "", "");
$tNGs->prepareValidation($formValidation);
// End trigger

// Make a login transaction instance
$loginTransaction = new tNG_login($conn_conexion_BBVA);
$tNGs->addTransaction($loginTransaction);
// Register triggers
$loginTransaction->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "kt_login1");
$loginTransaction->registerTrigger("BEFORE", "Trigger_Default_FormValidation", 10, $formValidation);
$loginTransaction->registerTrigger("END", "Trigger_Default_Redirect", 99, "{kt_login_redirect}");
// Add columns
$loginTransaction->addColumn("kt_login_user", "STRING_TYPE", "POST", "kt_login_user");
$loginTransaction->addColumn("kt_login_password", "STRING_TYPE", "POST", "kt_login_password");
// End of login transaction instance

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
<?php echo $tNGs->displayValidationRules();?>
</head>

<body>
<div align="center" >
<div  style=" margin-top:30px; margin-left:-30px;"><img src="imagenes/imagen-61.png" /></div>
<img src="imagenes/cms.png" class="cms1" />
<div  class="cuadrologin"  align="right">
<img src="imagenes/logo-login.png" align="left" />
<div style="width:350px;  margin-right:20px; margin-top:130px;">

  <?php
	echo $tNGs->getLoginMsg();
?>
  <?php
	echo $tNGs->getErrorMsg();
?>
  <form method="post" id="form1" action="<?php echo KT_escapeAttribute(KT_getFullUri()); ?>">
    <table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td><div align="left"></div>
          <table cellpadding="2" cellspacing="0" >
          <tr>
            <td valign="top" class="textoslogin"><label for="kt_login_user">
            <div align="right">Usuario:</div>
            </label></td>
            <td class="error"><div align="right">
              <input name="kt_login_user" type="text" class="cuadrosu" id="kt_login_user" value="<?php echo KT_escapeAttribute($row_rscustom['kt_login_user']); ?>" size="32" />
              <?php echo $tNGs->displayFieldHint("kt_login_user");?> <?php echo $tNGs->displayFieldError("custom", "kt_login_user"); ?> </div></td>
          </tr>
          <tr>
            <td valign="top" class="textoslogin"><label for="kt_login_password">
              <div align="right">Contraseña:</div>
            </label></td>
            <td class="error">
              <div align="right">
                <input name="kt_login_password" type="password" class="cuadroc" id="kt_login_password" value="" size="32" />
                <?php echo $tNGs->displayFieldHint("kt_login_password");?> <?php echo $tNGs->displayFieldError("custom", "kt_login_password"); ?> </div></td>
          </tr>
          <tr class="textoslogin">
            <td colspan="2" class="KT_th"><div align="right" class="textosOlvidologin"><a href="olvidoSucontrasena.php" class="textosOlvidologin">¿Olvidó su contraseña?</a></div></td>
          </tr>
        </table></td>
        </tr>
      <tr>
        <td><div align="right">
          <input name="kt_login1" type="submit" class="botonEnviarlogin" id="kt_login1" value="" />
        </div></td>
      </tr>
    </table>
  </form>
  <p>&nbsp;</p>
  <br />
<br />
<br />
<br />
<br />
</div>
</div>
</div>
<div class="inferior" align="center">
<div  class="textofooterlogin" align="right">
OMEGA SOLUCIONES WEB S.A.S<br />
Cll 56 # 13-28 of 203<br />
gerencia@omegawebsystems.com<br />
info@omegawebsystems.com<br />
Bogotá - Colombia

</div>
</div>
</body>
</html>
