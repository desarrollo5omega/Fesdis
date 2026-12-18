<?php require_once('../../Connections/eleccionesBBVA.php'); ?>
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
$conn_eleccionesBBVA = new KT_connection($eleccionesBBVA, $database_eleccionesBBVA);

// Start trigger
$formValidation = new tNG_FormValidation();
$formValidation->addField("zona", true, "text", "", "", "", "");
$tNGs->prepareValidation($formValidation);
// End trigger

//start Trigger_CheckUnique trigger
//remove this line if you want to edit the code by hand
function Trigger_CheckUnique(&$tNG) {
  $tblFldObj = new tNG_CheckUnique($tNG);
  $tblFldObj->setTable("zonas");
  $tblFldObj->addFieldName("zona");
  $tblFldObj->setErrorMsg("ya existe");
  return $tblFldObj->Execute();
}
//end Trigger_CheckUnique trigger

// Make an insert transaction instance
$ins_zonas = new tNG_multipleInsert($conn_eleccionesBBVA);
$tNGs->addTransaction($ins_zonas);
// Register triggers
$ins_zonas->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Insert1");
$ins_zonas->registerTrigger("BEFORE", "Trigger_Default_FormValidation", 10, $formValidation);
$ins_zonas->registerTrigger("END", "Trigger_Default_Redirect", 99, "../../includes/nxt/back.php");
$ins_zonas->registerTrigger("BEFORE", "Trigger_CheckUnique", 30);
// Add columns
$ins_zonas->setTable("zonas");
$ins_zonas->addColumn("zona", "STRING_TYPE", "POST", "zona");
$ins_zonas->addColumn("elegidos", "STRING_TYPE", "POST", "elegidos");
$ins_zonas->setPrimaryKey("id", "NUMERIC_TYPE");

// Make an update transaction instance
$upd_zonas = new tNG_multipleUpdate($conn_eleccionesBBVA);
$tNGs->addTransaction($upd_zonas);
// Register triggers
$upd_zonas->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Update1");
$upd_zonas->registerTrigger("BEFORE", "Trigger_Default_FormValidation", 10, $formValidation);
$upd_zonas->registerTrigger("END", "Trigger_Default_Redirect", 99, "../../includes/nxt/back.php");
$upd_zonas->registerTrigger("BEFORE", "Trigger_CheckUnique", 30);
// Add columns
$upd_zonas->setTable("zonas");
$upd_zonas->addColumn("zona", "STRING_TYPE", "POST", "zona");
$upd_zonas->addColumn("elegidos", "STRING_TYPE", "POST", "elegidos");
$upd_zonas->setPrimaryKey("id", "NUMERIC_TYPE", "GET", "id");

// Make an instance of the transaction object
$del_zonas = new tNG_multipleDelete($conn_eleccionesBBVA);
$tNGs->addTransaction($del_zonas);
// Register triggers
$del_zonas->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Delete1");
$del_zonas->registerTrigger("END", "Trigger_Default_Redirect", 99, "../../includes/nxt/back.php");
// Add columns
$del_zonas->setTable("zonas");
$del_zonas->setPrimaryKey("id", "NUMERIC_TYPE", "GET", "id");

// Execute all the registered transactions
$tNGs->executeTransactions();

// Get the transaction recordset
$rszonas = $tNGs->getRecordset("zonas");
$row_rszonas = mysql_fetch_assoc($rszonas);
$totalRows_rszonas = mysql_num_rows($rszonas);
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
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
    Zonas </h1>
  <div class="KT_tngform">
    <form method="post" id="form1" action="<?php echo KT_escapeAttribute(KT_getFullUri()); ?>">
      <?php $cnt1 = 0; ?>
      <?php do { ?>
        <?php $cnt1++; ?>
        <?php 
// Show IF Conditional region1 
if (@$totalRows_rszonas > 1) {
?>
          <h2><?php echo NXT_getResource("Record_FH"); ?> <?php echo $cnt1; ?></h2>
          <?php } 
// endif Conditional region1
?>
        <table cellpadding="2" cellspacing="0" class="KT_tngtable">
          <tr>
            <td class="KT_th"><label for="zona_<?php echo $cnt1; ?>">Zona:</label></td>
            <td><input type="text" name="zona_<?php echo $cnt1; ?>" id="zona_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rszonas['zona']); ?>" size="32" maxlength="200" />
                <?php echo $tNGs->displayFieldHint("zona");?> <?php echo $tNGs->displayFieldError("zonas", "zona", $cnt1); ?> </td>
          </tr>
          <tr>
            <td class="KT_th"><label for="elegidos_<?php echo $cnt1; ?>">Delegados a elegir:</label></td>
            <td><input type="text" name="elegidos_<?php echo $cnt1; ?>" id="elegidos_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rszonas['elegidos']); ?>" size="32" />
                <?php echo $tNGs->displayFieldHint("elegidos");?> <?php echo $tNGs->displayFieldError("zonas", "elegidos", $cnt1); ?> </td>
          </tr>
        </table>
        <input type="hidden" name="kt_pk_zonas_<?php echo $cnt1; ?>" class="id_field" value="<?php echo KT_escapeAttribute($row_rszonas['kt_pk_zonas']); ?>" />
        <?php } while ($row_rszonas = mysql_fetch_assoc($rszonas)); ?>
      <div class="KT_bottombuttons">
        <div>
          <?php 
      // Show IF Conditional region1
      if (@$_GET['id'] == "") {
      ?>
            <input type="submit" name="KT_Insert1" id="KT_Insert1" value="<?php echo NXT_getResource("Insert_FB"); ?>" />
            <?php 
      // else Conditional region1
      } else { ?>
            <div class="KT_operations">
              <input type="submit" name="KT_Insert1" value="<?php echo NXT_getResource("Insert as new_FB"); ?>" onclick="nxt_form_insertasnew(this, 'id')" />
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
