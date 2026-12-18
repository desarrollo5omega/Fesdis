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
$formValidation->addField("fecha_inicio", true, "date", "", "", "", "");
$formValidation->addField("fecha_final", true, "date", "", "", "", "");
$tNGs->prepareValidation($formValidation);
// End trigger

// Make an insert transaction instance
$ins_votacion = new tNG_multipleInsert($conn_eleccionesBBVA);
$tNGs->addTransaction($ins_votacion);
// Register triggers
$ins_votacion->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Insert1");
$ins_votacion->registerTrigger("BEFORE", "Trigger_Default_FormValidation", 10, $formValidation);
$ins_votacion->registerTrigger("END", "Trigger_Default_Redirect", 99, "../../includes/nxt/back.php");
// Add columns
$ins_votacion->setTable("votacion");
$ins_votacion->addColumn("fecha_inicio", "DATE_TYPE", "POST", "fecha_inicio");
$ins_votacion->addColumn("fecha_final", "DATE_TYPE", "POST", "fecha_final");
$ins_votacion->setPrimaryKey("id", "NUMERIC_TYPE");

// Make an update transaction instance
$upd_votacion = new tNG_multipleUpdate($conn_eleccionesBBVA);
$tNGs->addTransaction($upd_votacion);
// Register triggers
$upd_votacion->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Update1");
$upd_votacion->registerTrigger("BEFORE", "Trigger_Default_FormValidation", 10, $formValidation);
$upd_votacion->registerTrigger("END", "Trigger_Default_Redirect", 99, "../../includes/nxt/back.php");
// Add columns
$upd_votacion->setTable("votacion");
$upd_votacion->addColumn("fecha_inicio", "DATE_TYPE", "POST", "fecha_inicio");
$upd_votacion->addColumn("fecha_final", "DATE_TYPE", "POST", "fecha_final");
$upd_votacion->setPrimaryKey("id", "NUMERIC_TYPE", "GET", "id");

// Make an instance of the transaction object
$del_votacion = new tNG_multipleDelete($conn_eleccionesBBVA);
$tNGs->addTransaction($del_votacion);
// Register triggers
$del_votacion->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Delete1");
$del_votacion->registerTrigger("END", "Trigger_Default_Redirect", 99, "../../includes/nxt/back.php");
// Add columns
$del_votacion->setTable("votacion");
$del_votacion->setPrimaryKey("id", "NUMERIC_TYPE", "GET", "id");

// Execute all the registered transactions
$tNGs->executeTransactions();

// Get the transaction recordset
$rsvotacion = $tNGs->getRecordset("votacion");
$row_rsvotacion = mysql_fetch_assoc($rsvotacion);
$totalRows_rsvotacion = mysql_num_rows($rsvotacion);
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
if (@$totalRows_rsvotacion > 1) {
?>
          <h2><?php echo NXT_getResource("Record_FH"); ?> <?php echo $cnt1; ?></h2>
          <?php } 
// endif Conditional region1
?>
        <table cellpadding="2" cellspacing="0" class="KT_tngtable">
          <tr>
            <td class="KT_th"><label for="fecha_inicio_<?php echo $cnt1; ?>">Fecha inicio:</label></td>
            <td><input name="fecha_inicio_<?php echo $cnt1; ?>" id="fecha_inicio_<?php echo $cnt1; ?>" value="<?php echo KT_formatDate($row_rsvotacion['fecha_inicio']); ?>" size="22" maxlength="22" wdg:mondayfirst="false" wdg:subtype="Calendar" wdg:mask="<?php echo $KT_screen_date_format.' '.$KT_screen_time_format; ?>" wdg:type="widget" wdg:singleclick="true" wdg:restricttomask="yes" />
                <?php echo $tNGs->displayFieldHint("fecha_inicio");?> <?php echo $tNGs->displayFieldError("votacion", "fecha_inicio", $cnt1); ?> </td>
          </tr>
          <tr>
            <td class="KT_th"><label for="fecha_final_<?php echo $cnt1; ?>">Fecha final:</label></td>
            <td><input name="fecha_final_<?php echo $cnt1; ?>" id="fecha_final_<?php echo $cnt1; ?>" value="<?php echo KT_formatDate($row_rsvotacion['fecha_final']); ?>" size="22" maxlength="22" wdg:mondayfirst="false" wdg:subtype="Calendar" wdg:mask="<?php echo $KT_screen_date_format.' '.$KT_screen_time_format; ?>" wdg:type="widget" wdg:singleclick="true" wdg:restricttomask="yes" />
                <?php echo $tNGs->displayFieldHint("fecha_final");?> <?php echo $tNGs->displayFieldError("votacion", "fecha_final", $cnt1); ?> </td>
          </tr>
          
        </table>
        <input type="hidden" name="kt_pk_votacion_<?php echo $cnt1; ?>" class="id_field" value="<?php echo KT_escapeAttribute($row_rsvotacion['kt_pk_votacion']); ?>" />
        <?php } while ($row_rsvotacion = mysql_fetch_assoc($rsvotacion)); ?>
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
<script type="text/javascript">
alert('Recuerde: una vez configuradas la fechas no se podran editar hasta que haya finalizado el proceso de votaciones');
</script>
</body>
</html>
