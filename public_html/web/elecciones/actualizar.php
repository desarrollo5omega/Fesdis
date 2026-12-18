<?php require_once('../Connections/eleccionesBBVA.php'); ?>
<?php session_start(); ?>
<?php

// Require the MXI classes
require_once ('../includes/mxi/MXI.php');

// Load the common classes
require_once('../includes/common/KT_common.php');

// Load the tNG classes
require_once('../includes/tng/tNG.inc.php');

// Load the KT_back class
require_once('../includes/nxt/KT_back.php');

// Make a transaction dispatcher instance
$tNGs = new tNG_dispatcher("../");


// Make unified connection variable
$conn_eleccionesBBVA = new KT_connection($eleccionesBBVA, $database_eleccionesBBVA);

// Start trigger
$formValidation = new tNG_FormValidation();
$formValidation->addField("correo", true, "text", "email", "", "", "");
$tNGs->prepareValidation($formValidation);
// End trigger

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

mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsVotacion = "SELECT * FROM votacion";
$rsVotacion = mysql_query($query_rsVotacion, $eleccionesBBVA) or die(mysql_error());
$row_rsVotacion = mysql_fetch_assoc($rsVotacion);
$totalRows_rsVotacion = mysql_num_rows($rsVotacion);

// Make an insert transaction instance
$ins_usuarios_elecciones = new tNG_multipleInsert($conn_eleccionesBBVA);
$tNGs->addTransaction($ins_usuarios_elecciones);
// Register triggers
$ins_usuarios_elecciones->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Insert1");
$ins_usuarios_elecciones->registerTrigger("BEFORE", "Trigger_Default_FormValidation", 10, $formValidation);
$ins_usuarios_elecciones->registerTrigger("END", "Trigger_Default_Redirect", 99, "includes/nxt/back.php");
// Add columns
$ins_usuarios_elecciones->setTable("usuarios_elecciones");
$ins_usuarios_elecciones->addColumn("cedula", "STRING_TYPE", "POST", "cedula");
$ins_usuarios_elecciones->addColumn("nombre", "STRING_TYPE", "POST", "nombre");
$ins_usuarios_elecciones->addColumn("correo", "STRING_TYPE", "POST", "correo");
$ins_usuarios_elecciones->addColumn("celular", "STRING_TYPE", "POST", "celular");
$ins_usuarios_elecciones->setPrimaryKey("id", "NUMERIC_TYPE");

// Make an update transaction instance
$upd_usuarios_elecciones = new tNG_multipleUpdate($conn_eleccionesBBVA);
$tNGs->addTransaction($upd_usuarios_elecciones);
// Register triggers
$upd_usuarios_elecciones->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Update1");
$upd_usuarios_elecciones->registerTrigger("BEFORE", "Trigger_Default_FormValidation", 10, $formValidation);
$upd_usuarios_elecciones->registerTrigger("END", "Trigger_Default_Redirect", 99, "elecciones.php?mod=candidatos");
// Add columns
$upd_usuarios_elecciones->setTable("usuarios_elecciones");
$upd_usuarios_elecciones->addColumn("cedula", "STRING_TYPE", "POST", "cedula");
$upd_usuarios_elecciones->addColumn("nombre", "STRING_TYPE", "POST", "nombre");
$upd_usuarios_elecciones->addColumn("correo", "STRING_TYPE", "POST", "correo");
$upd_usuarios_elecciones->addColumn("celular", "STRING_TYPE", "POST", "celular");
$upd_usuarios_elecciones->setPrimaryKey("id", "NUMERIC_TYPE", "SESSION", "id");

// Make an instance of the transaction object
$del_usuarios_elecciones = new tNG_multipleDelete($conn_eleccionesBBVA);
$tNGs->addTransaction($del_usuarios_elecciones);
// Register triggers
$del_usuarios_elecciones->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Delete1");
$del_usuarios_elecciones->registerTrigger("END", "Trigger_Default_Redirect", 99, "includes/nxt/back.php");
// Add columns
$del_usuarios_elecciones->setTable("usuarios_elecciones");
$del_usuarios_elecciones->setPrimaryKey("id", "NUMERIC_TYPE", "SESSION", "id");

// Execute all the registered transactions
$tNGs->executeTransactions();

// Get the transaction recordset
$rsusuarios_elecciones = $tNGs->getRecordset("usuarios_elecciones");
$row_rsusuarios_elecciones = mysql_fetch_assoc($rsusuarios_elecciones);
$totalRows_rsusuarios_elecciones = mysql_num_rows($rsusuarios_elecciones);
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
<link href="../includes/skins/mxkollection3.css" rel="stylesheet" type="text/css" media="all" />
<link href="../includes/skins/mxkollection3.css" rel="stylesheet" type="text/css" media="all" />
<?php echo $tNGs->displayValidationRules();?>
<link href="../estilosSWBBVA.css?v=<?php echo $v; ?>" rel="stylesheet" type="text/css" />
<script src="../includes/common/js/base.js" type="text/javascript"></script>
<script src="../includes/common/js/utility.js" type="text/javascript"></script>
<script src="../includes/skins/style.js" type="text/javascript"></script>
<script src="../includes/nxt/scripts/form.js" type="text/javascript"></script>
<script src="../includes/nxt/scripts/form.js.php" type="text/javascript"></script>
<script type="text/javascript">
$NXT_FORM_SETTINGS = {
  duplicate_buttons: false,
  show_as_grid: true,
  merge_down_value: true
}
</script>

<?php
  mxi_includes_start("seguridad.php");
  require(basename("seguridad.php"));
  mxi_includes_end();
?>

</head>

<body>


<br />
<table class="ancho_votacion" border="0" align="center" >
  <tr>
    <td>
    <div class="" align="center">
        <div class="bienvenido_votacion">Bienvenido(a)</div>
        <div class="bienvenido_votacion2">Por favor actualice su correo electr&oacute;nico</div>
    </div>
    <table border="0" align="center" cellpadding="0" cellspacing="0" >
      <tr>
        <td><div class="KT_tng1">
            <h1 style="display:none;">
              <?php 
// Show IF Conditional region1 
if (@$_SESSION['id'] == "") {
?>
              <?php echo NXT_getResource("Insert_FH"); ?>
              <?php 
// else Conditional region1
} else { ?>
              <?php echo NXT_getResource("Update_FH"); ?>
              <?php } 
// endif Conditional region1
?>
              Usuario </h1>
          <div class="KT_tngform1">
              <form method="post" id="form1" action="guardar2.php">
                <?php $cnt1 = 0; ?>
                <?php do { ?>
                <?php $cnt1++; ?>
                <?php 
// Show IF Conditional region1 
if (@$totalRows_rsusuarios_elecciones > 1) {
?>
                <h2><?php echo NXT_getResource("Record_FH"); ?> <?php echo $cnt1; ?></h2>
                <?php } 
// endif Conditional region1
?>
                <table cellpadding="2" cellspacing="0" class="KT_tngtable1">
                  <tr>
                    <td class="KT_th1"><div align="left" class="div_campo"><label for="cedula_<?php echo $cnt1; ?>">
                        Identificaci&oacute;n:
                      </label></div></td>
                    <td><div align="left">
                        <input type="text" name="cedula_<?php echo $cnt1; ?>" id="cedula_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsusuarios_elecciones['cedula']); ?>" size="32" maxlength="50" readonly="readonly" />
                        <?php echo $tNGs->displayFieldHint("cedula");?> <?php echo $tNGs->displayFieldError("usuarios_elecciones", "cedula", $cnt1); ?> </div></td>
                  </tr>
                  <tr>
                    <td class="KT_th1"><div align="left" class="div_campo"><label for="nombre_<?php echo $cnt1; ?>">
                        Nombre:
                      </label></div></td>
                    <td><div align="left">
                        <input type="text" name="nombre_<?php echo $cnt1; ?>" id="nombre_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsusuarios_elecciones['nombre']); ?>" size="40" maxlength="200" readonly="readonly" />
                        <?php echo $tNGs->displayFieldHint("nombre");?> <?php echo $tNGs->displayFieldError("usuarios_elecciones", "nombre", $cnt1); ?> </div></td>
                  </tr>
                  <tr>
                    <td class="KT_th1"><div align="left" class="div_campo"><label for="correo_<?php echo $cnt1; ?>">
                        Correo:
                      </label></div></td>
                    <td><div align="left">
                        <input type="text" name="correo_<?php echo $cnt1; ?>" id="correo_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsusuarios_elecciones['correo']); ?>" size="40" maxlength="200" />
                        <?php echo $tNGs->displayFieldHint("correo");?> <?php echo $tNGs->displayFieldError("usuarios_elecciones", "correo", $cnt1); ?> </div></td>
                  </tr>
                  <tr style="display:none">
                    <td class="KT_th1"><div align="left" class="div_campo"><label for="celular_<?php echo $cnt1; ?>">
                        Celular:
                      </label></div></td>
                    <td><div align="left">
                        <input type="text" name="celular_<?php echo $cnt1; ?>" id="celular_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsusuarios_elecciones['celular']); ?>" size="40" maxlength="200" />
                        <?php echo $tNGs->displayFieldHint("celular");?> <?php echo $tNGs->displayFieldError("usuarios_elecciones", "celular", $cnt1); ?> </div></td>
                  </tr>
                </table>
                <input type="hidden" name="kt_pk_usuarios_elecciones_<?php echo $cnt1; ?>" class="id_field" value="<?php echo KT_escapeAttribute($row_rsusuarios_elecciones['kt_pk_usuarios_elecciones']); ?>" />
                <?php } while ($row_rsusuarios_elecciones = mysql_fetch_assoc($rsusuarios_elecciones)); ?>
                <div class="KT_bottombuttons" style="display:none;">
                  <div>
                    <?php 
      // Show IF Conditional region1
      if (@$_SESSION['id'] == "") {
      ?>
                    <input type="submit" name="KT_Insert1" id="KT_Insert1" value="<?php echo NXT_getResource("Insert_FB"); ?>" />
                    <?php 
      // else Conditional region1
      } else { ?>
                    <input type="submit" id="KT_Update1" name="KT_Update1" value="<?php echo NXT_getResource("Update_FB"); ?>" />
                    <?php }
      // endif Conditional region1
      ?>
                  </div>
                </div>
              </form>
          </div>
          <br class="clearfixplain" />
        </div></td>
      </tr>
    </table> </td>
  </tr>
</table>

<div align="center"><a class="boton_votaciones2" onclick="document.getElementById('KT_Update1').click();">CONTINUAR</a></div>

</body>
</html>
<?php
mysql_free_result($rsUsuario);

mysql_free_result($rsVotacion);
?>
