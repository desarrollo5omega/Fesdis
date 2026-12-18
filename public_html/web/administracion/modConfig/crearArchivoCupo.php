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
$formValidation->addField("archivo_cupo", true, "", "", "", "", "");
$tNGs->prepareValidation($formValidation);
// End trigger

//start Trigger_FileDelete trigger
//remove this line if you want to edit the code by hand 
function Trigger_FileDelete(&$tNG) {
  $deleteObj = new tNG_FileDelete($tNG);
  $deleteObj->setFolder("../../imagenes/");
  $deleteObj->setDbFieldName("archivo_cupo");
  return $deleteObj->Execute();
}
//end Trigger_FileDelete trigger

//start Trigger_FileUpload trigger
//remove this line if you want to edit the code by hand 
function Trigger_FileUpload(&$tNG) {
  $uploadObj = new tNG_FileUpload($tNG);
  $uploadObj->setFormFieldName("archivo_cupo");
  $uploadObj->setDbFieldName("archivo_cupo");
  $uploadObj->setFolder("../../imagenes/");
  $uploadObj->setMaxSize(2000);
  $uploadObj->setAllowedExtensions("csv");
  $uploadObj->setRename("auto");
  return $uploadObj->Execute();
}
//end Trigger_FileUpload trigger

// Make an insert transaction instance
$ins_texto_cupo = new tNG_multipleInsert($conn_conexion_BBVA);
$tNGs->addTransaction($ins_texto_cupo);
// Register triggers
$ins_texto_cupo->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Insert1");
$ins_texto_cupo->registerTrigger("BEFORE", "Trigger_Default_FormValidation", 10, $formValidation);
$ins_texto_cupo->registerTrigger("END", "Trigger_Default_Redirect", 99, "../../includes/nxt/back.php");
$ins_texto_cupo->registerTrigger("AFTER", "Trigger_FileUpload", 97);
// Add columns
$ins_texto_cupo->setTable("texto_cupo");
$ins_texto_cupo->addColumn("archivo_cupo", "FILE_TYPE", "FILES", "archivo_cupo");
$ins_texto_cupo->setPrimaryKey("id", "NUMERIC_TYPE");

// Make an update transaction instance
$upd_texto_cupo = new tNG_multipleUpdate($conn_conexion_BBVA);
$tNGs->addTransaction($upd_texto_cupo);
// Register triggers
$upd_texto_cupo->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Update1");
$upd_texto_cupo->registerTrigger("BEFORE", "Trigger_Default_FormValidation", 10, $formValidation);
$upd_texto_cupo->registerTrigger("END", "Trigger_Default_Redirect", 99, "../../includes/nxt/back.php");
$upd_texto_cupo->registerTrigger("AFTER", "Trigger_FileUpload", 97);
// Add columns
$upd_texto_cupo->setTable("texto_cupo");
$upd_texto_cupo->addColumn("archivo_cupo", "FILE_TYPE", "FILES", "archivo_cupo");
$upd_texto_cupo->setPrimaryKey("id", "NUMERIC_TYPE", "GET", "id");

// Make an instance of the transaction object
$del_texto_cupo = new tNG_multipleDelete($conn_conexion_BBVA);
$tNGs->addTransaction($del_texto_cupo);
// Register triggers
$del_texto_cupo->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Delete1");
$del_texto_cupo->registerTrigger("END", "Trigger_Default_Redirect", 99, "../../includes/nxt/back.php");
$del_texto_cupo->registerTrigger("AFTER", "Trigger_FileDelete", 98);
// Add columns
$del_texto_cupo->setTable("texto_cupo");
$del_texto_cupo->setPrimaryKey("id", "NUMERIC_TYPE", "GET", "id");

// Execute all the registered transactions
$tNGs->executeTransactions();

// Get the transaction recordset
$rstexto_cupo = $tNGs->getRecordset("texto_cupo");
$row_rstexto_cupo = mysql_fetch_assoc($rstexto_cupo);
$totalRows_rstexto_cupo = mysql_num_rows($rstexto_cupo);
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
  duplicate_buttons: false,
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
    Archivo Cupos</h1>
  <div class="KT_tngform">
    <form method="post" id="form1" action="<?php echo KT_escapeAttribute(KT_getFullUri()); ?>" enctype="multipart/form-data">
      <?php $cnt1 = 0; ?>
      <?php do { ?>
        <?php $cnt1++; ?>
        <?php 
// Show IF Conditional region1 
if (@$totalRows_rstexto_cupo > 1) {
?>
          <h2><?php echo NXT_getResource("Record_FH"); ?> <?php echo $cnt1; ?></h2>
          <?php } 
// endif Conditional region1
?>
        <table cellpadding="2" cellspacing="0" class="KT_tngtable">
          <tr>
            <td class="KT_th"><label for="archivo_cupo_<?php echo $cnt1; ?>">Archivo cupos:</label></td>
            <td><input type="file" name="archivo_cupo_<?php echo $cnt1; ?>" id="archivo_cupo_<?php echo $cnt1; ?>" size="32" />
                <?php echo $tNGs->displayFieldError("texto_cupo", "archivo_cupo", $cnt1); ?> </td>
          </tr>
        </table>
        <input type="hidden" name="kt_pk_texto_cupo_<?php echo $cnt1; ?>" class="id_field" value="<?php echo KT_escapeAttribute($row_rstexto_cupo['kt_pk_texto_cupo']); ?>" />
        <?php } while ($row_rstexto_cupo = mysql_fetch_assoc($rstexto_cupo)); ?>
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
            <input type="submit" name="KT_Update1" value="<?php echo NXT_getResource("Update_FB"); ?>" />
            <?php 
// Show IF Conditional region4 
if (1 == 0) {
?>
              <input type="submit" name="KT_Delete1" value="<?php echo NXT_getResource("Delete_FB"); ?>" onclick="return confirm('<?php echo NXT_getResource("Are you sure?"); ?>');" />
              <?php } 
// endif Conditional region4
?>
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
