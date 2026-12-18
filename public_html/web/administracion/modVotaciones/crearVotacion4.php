<?php require_once('../../Connections/eleccionesBBVA.php'); ?>
<?php
//MX Widgets3 include
require_once('../../includes/wdg/WDG.php');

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
$tNGs->prepareValidation($formValidation);
// End trigger

//start Trigger_FileDelete trigger
//remove this line if you want to edit the code by hand 
function Trigger_FileDelete(&$tNG) {
  $deleteObj = new tNG_FileDelete($tNG);
  $deleteObj->setFolder("../../imagenes/");
  $deleteObj->setDbFieldName("archivo3");
  return $deleteObj->Execute();
}
//end Trigger_FileDelete trigger

//start Trigger_FileUpload trigger
//remove this line if you want to edit the code by hand 
function Trigger_FileUpload(&$tNG) {
  $uploadObj = new tNG_FileUpload($tNG);
  $uploadObj->setFormFieldName("archivo3");
  $uploadObj->setDbFieldName("archivo3");
  $uploadObj->setFolder("../../imagenes/");
  $uploadObj->setMaxSize(1500);
  $uploadObj->setAllowedExtensions("csv, txt");
  $uploadObj->setRename("auto");
  return $uploadObj->Execute();
}
//end Trigger_FileUpload trigger

// Make an insert transaction instance
$ins_archivo_inscripcion = new tNG_multipleInsert($conn_eleccionesBBVA);
$tNGs->addTransaction($ins_archivo_inscripcion);
// Register triggers
$ins_archivo_inscripcion->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Insert1");
$ins_archivo_inscripcion->registerTrigger("BEFORE", "Trigger_Default_FormValidation", 10, $formValidation);
$ins_archivo_inscripcion->registerTrigger("END", "Trigger_Default_Redirect", 99, "../../includes/nxt/back.php");
$ins_archivo_inscripcion->registerTrigger("AFTER", "Trigger_FileUpload", 97);
// Add columns
$ins_archivo_inscripcion->setTable("archivo_inscripcion");
$ins_archivo_inscripcion->addColumn("archivo3", "FILE_TYPE", "FILES", "archivo3");
$ins_archivo_inscripcion->setPrimaryKey("id", "NUMERIC_TYPE");

// Make an update transaction instance
$upd_archivo_inscripcion = new tNG_multipleUpdate($conn_eleccionesBBVA);
$tNGs->addTransaction($upd_archivo_inscripcion);
// Register triggers
$upd_archivo_inscripcion->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Update1");
$upd_archivo_inscripcion->registerTrigger("BEFORE", "Trigger_Default_FormValidation", 10, $formValidation);
$upd_archivo_inscripcion->registerTrigger("END", "Trigger_Default_Redirect", 99, "../actualizarPlancha3.php");
$upd_archivo_inscripcion->registerTrigger("AFTER", "Trigger_FileUpload", 97);
// Add columns
$upd_archivo_inscripcion->setTable("archivo_inscripcion");
$upd_archivo_inscripcion->addColumn("archivo3", "FILE_TYPE", "FILES", "archivo3");
$upd_archivo_inscripcion->setPrimaryKey("id", "NUMERIC_TYPE", "GET", "id");

// Make an instance of the transaction object
$del_archivo_inscripcion = new tNG_multipleDelete($conn_eleccionesBBVA);
$tNGs->addTransaction($del_archivo_inscripcion);
// Register triggers
$del_archivo_inscripcion->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Delete1");
$del_archivo_inscripcion->registerTrigger("END", "Trigger_Default_Redirect", 99, "../../includes/nxt/back.php");
$del_archivo_inscripcion->registerTrigger("AFTER", "Trigger_FileDelete", 98);
// Add columns
$del_archivo_inscripcion->setTable("archivo_inscripcion");
$del_archivo_inscripcion->setPrimaryKey("id", "NUMERIC_TYPE", "GET", "id");

// Execute all the registered transactions
$tNGs->executeTransactions();

// Get the transaction recordset
$rsarchivo_inscripcion = $tNGs->getRecordset("archivo_inscripcion");
$row_rsarchivo_inscripcion = mysql_fetch_assoc($rsarchivo_inscripcion);
$totalRows_rsarchivo_inscripcion = mysql_num_rows($rsarchivo_inscripcion);
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xmlns:wdg="http://ns.adobe.com/addt">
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
<script type="text/javascript" src="../../includes/common/js/sigslot_core.js"></script>
<script type="text/javascript" src="../../includes/wdg/classes/MXWidgets.js"></script>
<script type="text/javascript" src="../../includes/wdg/classes/MXWidgets.js.php"></script>
<script type="text/javascript" src="../../includes/wdg/classes/Calendar.js"></script>
<script type="text/javascript" src="../../includes/wdg/classes/SmartDate.js"></script>
<script type="text/javascript" src="../../includes/wdg/calendar/calendar_stripped.js"></script>
<script type="text/javascript" src="../../includes/wdg/calendar/calendar-setup_stripped.js"></script>
<script src="../../includes/resources/calendar.js"></script>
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
    Config </h1>
  <div class="KT_tngform">
    <form method="post" id="form1" action="<?php echo KT_escapeAttribute(KT_getFullUri()); ?>" enctype="multipart/form-data">
      <?php $cnt1 = 0; ?>
      <?php do { ?>
        <?php $cnt1++; ?>
        <?php 
// Show IF Conditional region1 
if (@$totalRows_rsarchivo_inscripcion > 1) {
?>
          <h2><?php echo NXT_getResource("Record_FH"); ?> <?php echo $cnt1; ?></h2>
          <?php } 
// endif Conditional region1
?>
        <table cellpadding="2" cellspacing="0" class="KT_tngtable">
          <tr>
            <td class="KT_th"><label for="archivo3_<?php echo $cnt1; ?>">Archivo de C&eacute;dulas Aptas para Inscripci&oacute;n de Delegados:</label></td>
            <td>
              <input name="archivo3_<?php echo $cnt1; ?>" type="file" id="archivo3_<?php echo $cnt1; ?>" size="32" />
            
                <?php echo $tNGs->displayFieldHint("archivo3");?> <?php echo $tNGs->displayFieldError("archivo_inscripcion", "archivo3", $cnt1); ?> </td>
          </tr>
        </table>
        <input type="hidden" name="kt_pk_archivo_inscripcion_<?php echo $cnt1; ?>" class="id_field" value="<?php echo KT_escapeAttribute($row_rsarchivo_inscripcion['kt_pk_archivo_inscripcion']); ?>" />
        <?php } while ($row_rsarchivo_inscripcion = mysql_fetch_assoc($rsarchivo_inscripcion)); ?>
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
