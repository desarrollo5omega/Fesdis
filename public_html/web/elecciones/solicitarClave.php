<?php require_once('../Connections/eleccionesBBVA.php'); ?>
<?php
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
$formValidation->addField("cedula", true, "numeric", "", "3", "", "");
$formValidation->addField("nombre", true, "text", "", "10", "", "");
$formValidation->addField("empresa", true, "text", "", "3", "", "");
$formValidation->addField("email", true, "text", "email", "", "", "");
$tNGs->prepareValidation($formValidation);
// End trigger

// Make an insert transaction instance
$ins_solicitud_claves = new tNG_multipleInsert($conn_eleccionesBBVA);
$tNGs->addTransaction($ins_solicitud_claves);
// Register triggers
$ins_solicitud_claves->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Insert1");
$ins_solicitud_claves->registerTrigger("BEFORE", "Trigger_Default_FormValidation", 10, $formValidation);
$ins_solicitud_claves->registerTrigger("END", "Trigger_Default_Redirect", 99, "elecciones.php?mod=solicitarClave2");
// Add columns
$ins_solicitud_claves->setTable("solicitud_claves");
$ins_solicitud_claves->addColumn("fecha", "DATE_TYPE", "POST", "fecha", "{NOW_DT}");
$ins_solicitud_claves->addColumn("cedula", "NUMERIC_TYPE", "POST", "cedula");
$ins_solicitud_claves->addColumn("nombre", "STRING_TYPE", "POST", "nombre");
$ins_solicitud_claves->addColumn("empresa", "STRING_TYPE", "POST", "empresa");
$ins_solicitud_claves->addColumn("email", "STRING_TYPE", "POST", "email");
$ins_solicitud_claves->setPrimaryKey("id", "NUMERIC_TYPE");

// Make an update transaction instance
$upd_solicitud_claves = new tNG_multipleUpdate($conn_eleccionesBBVA);
$tNGs->addTransaction($upd_solicitud_claves);
// Register triggers
$upd_solicitud_claves->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Update1");
$upd_solicitud_claves->registerTrigger("BEFORE", "Trigger_Default_FormValidation", 10, $formValidation);
$upd_solicitud_claves->registerTrigger("END", "Trigger_Default_Redirect", 99, "../includes/nxt/back.php");
// Add columns
$upd_solicitud_claves->setTable("solicitud_claves");
$upd_solicitud_claves->addColumn("fecha", "DATE_TYPE", "POST", "fecha");
$upd_solicitud_claves->addColumn("cedula", "NUMERIC_TYPE", "POST", "cedula");
$upd_solicitud_claves->addColumn("nombre", "STRING_TYPE", "POST", "nombre");
$upd_solicitud_claves->addColumn("empresa", "STRING_TYPE", "POST", "empresa");
$upd_solicitud_claves->addColumn("email", "STRING_TYPE", "POST", "email");
$upd_solicitud_claves->setPrimaryKey("id", "NUMERIC_TYPE", "GET", "id");

// Make an instance of the transaction object
$del_solicitud_claves = new tNG_multipleDelete($conn_eleccionesBBVA);
$tNGs->addTransaction($del_solicitud_claves);
// Register triggers
$del_solicitud_claves->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Delete1");
$del_solicitud_claves->registerTrigger("END", "Trigger_Default_Redirect", 99, "../includes/nxt/back.php");
// Add columns
$del_solicitud_claves->setTable("solicitud_claves");
$del_solicitud_claves->setPrimaryKey("id", "NUMERIC_TYPE", "GET", "id");

// Execute all the registered transactions
$tNGs->executeTransactions();

// Get the transaction recordset
$rssolicitud_claves = $tNGs->getRecordset("solicitud_claves");
$row_rssolicitud_claves = mysql_fetch_assoc($rssolicitud_claves);
$totalRows_rssolicitud_claves = mysql_num_rows($rssolicitud_claves);
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title></title>
<link href="../includes/skins/mxkollection3.css" rel="stylesheet" type="text/css" media="all" />
<script src="../includes/common/js/base.js" type="text/javascript"></script>
<script src="../includes/common/js/utility.js" type="text/javascript"></script>
<script src="../includes/skins/style.js" type="text/javascript"></script>
<?php echo $tNGs->displayValidationRules();?>
<script src="../includes/nxt/scripts/form.js" type="text/javascript"></script>
<script src="../includes/nxt/scripts/form.js.php" type="text/javascript"></script>
<script type="text/javascript">
$NXT_FORM_SETTINGS = {
  duplicate_buttons: false,
  show_as_grid: true,
  merge_down_value: true
}
</script>
<link href="../estilosSWBBVA.css?v=<?php echo $v; ?>" rel="stylesheet" type="text/css" />
</head>

<body>
<table width="90%" border="0" align="center">
  <tr>
    <td><p class="contenidosBlanco">Solicitud de clave elecciones</p>
    <p class="contenidosBlanco">Por favor diligencie estos datos y a vuelta de correo recibir&aacute; su clave.</p></td>
  </tr>
  <tr>
    <td valign="top">&nbsp;
      <table border="0" align="center">
        <tr>
          <td><div class="KT_tng">
            <h1 style="display:none;">
              <?php 
// Show IF Conditional region1 
if (@$_GET['id'] == "") {
?>
              <?php echo NXT_getResource("Insert_FH"); ?>
              <?php 
// else Conditional region1
} else { ?>
              <?php echo NXT_getResource("Update_FH"); ?>
              <?php } 
// endif Conditional region1
?>
              Solicitud_claves </h1>
            <div class="KT_tngform">
              <form method="post" id="form1" action="<?php echo KT_escapeAttribute(KT_getFullUri()); ?>">
                <?php $cnt1 = 0; ?>
                <?php do { ?>
                <?php $cnt1++; ?>
                <?php 
// Show IF Conditional region1 
if (@$totalRows_rssolicitud_claves > 1) {
?>
                <h2><?php echo NXT_getResource("Record_FH"); ?> <?php echo $cnt1; ?></h2>
                <?php } 
// endif Conditional region1
?>
                <table cellpadding="2" cellspacing="0" class="KT_tngtable">
                  <tr>
                    <td class="KT_th"><label for="cedula_<?php echo $cnt1; ?>">C&eacute;dula:</label></td>
                    <td><input type="text" name="cedula_<?php echo $cnt1; ?>" id="cedula_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rssolicitud_claves['cedula']); ?>" size="32" />
                        <?php echo $tNGs->displayFieldHint("cedula");?> <?php echo $tNGs->displayFieldError("solicitud_claves", "cedula", $cnt1); ?> </td>
                  </tr>
                  <tr>
                    <td class="KT_th"><label for="nombre_<?php echo $cnt1; ?>">Nombre:</label></td>
                    <td><input type="text" name="nombre_<?php echo $cnt1; ?>" id="nombre_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rssolicitud_claves['nombre']); ?>" size="32" maxlength="200" />
                        <?php echo $tNGs->displayFieldHint("nombre");?> <?php echo $tNGs->displayFieldError("solicitud_claves", "nombre", $cnt1); ?> </td>
                  </tr>
                  <tr>
                    <td class="KT_th"><label for="empresa_<?php echo $cnt1; ?>">Empresa:</label></td>
                    <td><input type="text" name="empresa_<?php echo $cnt1; ?>" id="empresa_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rssolicitud_claves['empresa']); ?>" size="32" maxlength="200" />
                        <?php echo $tNGs->displayFieldHint("empresa");?> <?php echo $tNGs->displayFieldError("solicitud_claves", "empresa", $cnt1); ?> </td>
                  </tr>
                  <tr>
                    <td class="KT_th"><label for="email_<?php echo $cnt1; ?>">Email:</label></td>
                    <td><input type="text" name="email_<?php echo $cnt1; ?>" id="email_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rssolicitud_claves['email']); ?>" size="32" maxlength="200" />
                        <?php echo $tNGs->displayFieldHint("email");?> <?php echo $tNGs->displayFieldError("solicitud_claves", "email", $cnt1); ?> </td>
                  </tr>
                </table>
                <input type="hidden" name="kt_pk_solicitud_claves_<?php echo $cnt1; ?>" class="id_field" value="<?php echo KT_escapeAttribute($row_rssolicitud_claves['kt_pk_solicitud_claves']); ?>" />
                <input type="hidden" name="fecha_<?php echo $cnt1; ?>" id="fecha_<?php echo $cnt1; ?>" value="<?php echo KT_formatDate($row_rssolicitud_claves['fecha']); ?>" />
                <?php } while ($row_rssolicitud_claves = mysql_fetch_assoc($rssolicitud_claves)); ?>
                <div class="KT_bottombuttons">
                  <div>
                    <?php 
      // Show IF Conditional region1
      if (@$_GET['id'] == "") {
      ?>
                    <input type="submit" name="KT_Insert1" id="KT_Insert1" value="Enviar" />
                    <?php 
      // else Conditional region1
      } else { ?>
                    <input type="submit" name="KT_Update1" value="<?php echo NXT_getResource("Update_FB"); ?>" />
                    <input type="submit" name="KT_Delete1" value="<?php echo NXT_getResource("Delete_FB"); ?>" onclick="return confirm('<?php echo NXT_getResource("Are you sure?"); ?>');" />
                    <?php }
      // endif Conditional region1
      ?>
                    <?php 
// Show IF Conditional region4 
if (1 == 0) {
?>
                      <input type="button" name="KT_Cancel1" value="<?php echo NXT_getResource("Cancel_FB"); ?>" onclick="return UNI_navigateCancel(event, '../includes/nxt/back.php')" />
                      <?php } 
// endif Conditional region4
?>
                  </div>
                </div>
              </form>
            </div>
            <br class="clearfixplain" />
          </div></td>
        </tr>
      </table>
      <p>&nbsp;</p></td>
  </tr>
</table>
</body>
</html>
