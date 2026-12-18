<?php require_once('../../Connections/conexion_BBVA.php'); ?>
<?php
// Load the common classes
require_once('../../includes/common/KT_common.php');

// Load the tNG classes
require_once('../../includes/tng/tNG.inc.php');

// Load the KT_back class
require_once('../../includes/nxt/KT_back.php');

// Make a transaction dispatcher instance
$tNGs = new tNG_dispatcher("../../");

// Make unified connection variable
$conn_conexion_BBVA = new KT_connection($conexion_BBVA, $database_conexion_BBVA);

// Start trigger
$formValidation = new tNG_FormValidation();
$formValidation->addField("asunto", true, "text", "", "", "", "");
$formValidation->addField("correo", true, "text", "email", "", "", "");
$tNGs->prepareValidation($formValidation);
// End trigger

// Make an insert transaction instance
$ins_correos = new tNG_multipleInsert($conn_conexion_BBVA);
$tNGs->addTransaction($ins_correos);
// Register triggers
$ins_correos->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Insert1");
$ins_correos->registerTrigger("BEFORE", "Trigger_Default_FormValidation", 10, $formValidation);
$ins_correos->registerTrigger("END", "Trigger_Default_Redirect", 99, "../../includes/nxt/back.php");
// Add columns
$ins_correos->setTable("correos");
$ins_correos->addColumn("asunto", "STRING_TYPE", "POST", "asunto");
$ins_correos->addColumn("correo", "STRING_TYPE", "POST", "correo");
$ins_correos->setPrimaryKey("idCorreo", "NUMERIC_TYPE");

// Make an update transaction instance
$upd_correos = new tNG_multipleUpdate($conn_conexion_BBVA);
$tNGs->addTransaction($upd_correos);
// Register triggers
$upd_correos->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Update1");
$upd_correos->registerTrigger("BEFORE", "Trigger_Default_FormValidation", 10, $formValidation);
$upd_correos->registerTrigger("END", "Trigger_Default_Redirect", 99, "../../includes/nxt/back.php");
// Add columns
$upd_correos->setTable("correos");
$upd_correos->addColumn("asunto", "STRING_TYPE", "POST", "asunto");
$upd_correos->addColumn("correo", "STRING_TYPE", "POST", "correo");
$upd_correos->setPrimaryKey("idCorreo", "NUMERIC_TYPE", "GET", "idCorreo");

// Make an instance of the transaction object
$del_correos = new tNG_multipleDelete($conn_conexion_BBVA);
$tNGs->addTransaction($del_correos);
// Register triggers
$del_correos->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Delete1");
$del_correos->registerTrigger("END", "Trigger_Default_Redirect", 99, "../../includes/nxt/back.php");
// Add columns
$del_correos->setTable("correos");
$del_correos->setPrimaryKey("idCorreo", "NUMERIC_TYPE", "GET", "idCorreo");

// Execute all the registered transactions
$tNGs->executeTransactions();

// Get the transaction recordset
$rscorreos = $tNGs->getRecordset("correos");
$row_rscorreos = mysql_fetch_assoc($rscorreos);
$totalRows_rscorreos = mysql_num_rows($rscorreos);
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin t&iacute;tulo</title>
<link href="../../includes/skins/mxkollection3.css" rel="stylesheet" type="text/css" media="all" />
<script src="../../includes/common/js/base.js" type="text/javascript"></script>
<script src="../../includes/common/js/utility.js" type="text/javascript"></script>
<script src="../../includes/skins/style.js" type="text/javascript"></script>
<?php echo $tNGs->displayValidationRules();?>
<script src="../../includes/nxt/scripts/form.js" type="text/javascript"></script>
<script src="../../includes/nxt/scripts/form.js.php" type="text/javascript"></script>
<script type="text/javascript">
$NXT_FORM_SETTINGS = {
  duplicate_buttons: true,
  show_as_grid: true,
  merge_down_value: true
}
</script>
</head>

<body>
<?php
	echo $tNGs->getErrorMsg();
?>
<div class="KT_tng">
  <h1>
    <?php 
// Show IF Conditional region1 
if (@$_GET['idCorreo'] == "") {
?>
      <?php echo NXT_getResource("Insert_FH"); ?>
      <?php 
// else Conditional region1
} else { ?>
      <?php echo NXT_getResource("Update_FH"); ?>
      <?php } 
// endif Conditional region1
?>
    Correos </h1>
  <div class="KT_tngform">
    <form method="post" id="form1" action="<?php echo KT_escapeAttribute(KT_getFullUri()); ?>">
      <?php $cnt1 = 0; ?>
      <?php do { ?>
        <?php $cnt1++; ?>
        <?php 
// Show IF Conditional region1 
if (@$totalRows_rscorreos > 1) {
?>
          <h2><?php echo NXT_getResource("Record_FH"); ?> <?php echo $cnt1; ?></h2>
          <?php } 
// endif Conditional region1
?>
        <table cellpadding="2" cellspacing="0" class="KT_tngtable">
          <tr>
            <td class="KT_th"><label for="asunto_<?php echo $cnt1; ?>">Asunto:</label></td>
            <td><select name="asunto_<?php echo $cnt1; ?>" id="asunto_<?php echo $cnt1; ?>">
              <option value="Felicitaciones" <?php if (!(strcmp("Felicitaciones", KT_escapeAttribute($row_rscorreos['asunto'])))) {echo "selected=\"selected\"";} ?>>Felicitaciones</option>
              <option value="Quejas" <?php if (!(strcmp("Quejas", KT_escapeAttribute($row_rscorreos['asunto'])))) {echo "selected=\"selected\"";} ?>>Quejas
              y Reclamos</option>
              <option value="Informacion" <?php if (!(strcmp("Informacion", KT_escapeAttribute($row_rscorreos['asunto'])))) {echo "selected=\"selected\"";} ?>>Informacion</option>
              <option value="Otros" <?php if (!(strcmp("Otros", KT_escapeAttribute($row_rscorreos['asunto'])))) {echo "selected=\"selected\"";} ?>>Otros
              Conceptos</option>
            </select>
                <?php echo $tNGs->displayFieldError("correos", "asunto", $cnt1); ?> </td>
          </tr>
          <tr>
            <td class="KT_th"><label for="correo_<?php echo $cnt1; ?>">Correo:</label></td>
            <td><input type="text" name="correo_<?php echo $cnt1; ?>" id="correo_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rscorreos['correo']); ?>" size="32" maxlength="255" />
                <?php echo $tNGs->displayFieldHint("correo");?> <?php echo $tNGs->displayFieldError("correos", "correo", $cnt1); ?> </td>
          </tr>
        </table>
        <input type="hidden" name="kt_pk_correos_<?php echo $cnt1; ?>" class="id_field" value="<?php echo KT_escapeAttribute($row_rscorreos['kt_pk_correos']); ?>" />
        <?php } while ($row_rscorreos = mysql_fetch_assoc($rscorreos)); ?>
      <div class="KT_bottombuttons">
        <div>
          <?php 
      // Show IF Conditional region1
      if (@$_GET['idCorreo'] == "") {
      ?>
            <input type="submit" name="KT_Insert1" id="KT_Insert1" value="<?php echo NXT_getResource("Insert_FB"); ?>" />
            <?php 
      // else Conditional region1
      } else { ?>
            <div class="KT_operations">
              <input type="submit" name="KT_Insert1" value="<?php echo NXT_getResource("Insert as new_FB"); ?>" onclick="nxt_form_insertasnew(this, 'idCorreo')" />
            </div>
            <input type="submit" name="KT_Update1" value="<?php echo NXT_getResource("Update_FB"); ?>" />
            <input type="submit" name="KT_Delete1" value="<?php echo NXT_getResource("Delete_FB"); ?>" onclick="return confirm('<?php echo NXT_getResource("Are you sure?"); ?>');" />
            <?php }
      // endif Conditional region1
      ?>
          <input type="button" name="KT_Cancel1" value="<?php echo NXT_getResource("Cancel_FB"); ?>" onclick="return UNI_navigateCancel(event, '../../includes/nxt/back.php')" />
        </div>
      </div>
    </form>
  </div>
  <br class="clearfixplain" />
</div>
<p>&nbsp;</p>
</body>
</html>
