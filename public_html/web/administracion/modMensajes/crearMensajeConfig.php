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
$tNGs->prepareValidation($formValidation);
// End trigger

// Make an insert transaction instance
$ins_mensajes_config = new tNG_multipleInsert($conn_conexion_BBVA);
$tNGs->addTransaction($ins_mensajes_config);
// Register triggers
$ins_mensajes_config->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Insert1");
$ins_mensajes_config->registerTrigger("BEFORE", "Trigger_Default_FormValidation", 10, $formValidation);
$ins_mensajes_config->registerTrigger("END", "Trigger_Default_Redirect", 99, "../../includes/nxt/back.php");
// Add columns
$ins_mensajes_config->setTable("mensajes_config");
$ins_mensajes_config->addColumn("mensaje", "STRING_TYPE", "POST", "mensaje");
$ins_mensajes_config->setPrimaryKey("id", "NUMERIC_TYPE");

// Make an update transaction instance
$upd_mensajes_config = new tNG_multipleUpdate($conn_conexion_BBVA);
$tNGs->addTransaction($upd_mensajes_config);
// Register triggers
$upd_mensajes_config->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Update1");
$upd_mensajes_config->registerTrigger("BEFORE", "Trigger_Default_FormValidation", 10, $formValidation);
$upd_mensajes_config->registerTrigger("END", "Trigger_Default_Redirect", 99, "../../includes/nxt/back.php");
// Add columns
$upd_mensajes_config->setTable("mensajes_config");
$upd_mensajes_config->addColumn("mensaje", "STRING_TYPE", "POST", "mensaje");
$upd_mensajes_config->setPrimaryKey("id", "NUMERIC_TYPE", "GET", "id");

// Make an instance of the transaction object
$del_mensajes_config = new tNG_multipleDelete($conn_conexion_BBVA);
$tNGs->addTransaction($del_mensajes_config);
// Register triggers
$del_mensajes_config->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Delete1");
$del_mensajes_config->registerTrigger("END", "Trigger_Default_Redirect", 99, "../../includes/nxt/back.php");
// Add columns
$del_mensajes_config->setTable("mensajes_config");
$del_mensajes_config->setPrimaryKey("id", "NUMERIC_TYPE", "GET", "id");

// Execute all the registered transactions
$tNGs->executeTransactions();

// Get the transaction recordset
$rsmensajes_config = $tNGs->getRecordset("mensajes_config");
$row_rsmensajes_config = mysql_fetch_assoc($rsmensajes_config);
$totalRows_rsmensajes_config = mysql_num_rows($rsmensajes_config);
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

<script language="javascript" type="text/javascript" src="../../jscripts/tiny_mce3/tiny_mce.js"></script>
<script language="javascript" type="text/javascript">
tinyMCE.init({
//document_base_url : "http://www.polytac.edu.co/",
	mode : "textareas",
	theme : "advanced",
	plugins : "safari,pagebreak,style,layer,table,save,advhr,advimage,advlink,emotions,iespell,insertdatetime,preview,media,searchreplace,print,contextmenu,paste,directionality,fullscreen,noneditable,visualchars,nonbreaking,xhtmlxtras,template, Archiv",
	Archiv_settings_file : "../config.php",
	paste_auto_cleanup_on_paste : true,
    paste_strip_class_attributes: "all",
	paste_remove_spans: true,
	paste_remove_styles: true,
	theme_advanced_buttons1 : "bold,italic,underline,|,justifyleft,justifycenter,justifyright,justifyfull,|,fontsizeselect, styleselect, removeformat, Archiv_files, Archiv_images, media",
	theme_advanced_buttons2 : "cut,copy,pasteword,|,search,replace,|,bullist,numlist,|,outdent,indent,|,undo,redo,|,link,unlink,code,|,forecolor,backcolor",
	theme_advanced_buttons3 : "",
	theme_advanced_toolbar_location : "top",
	theme_advanced_toolbar_align : "left",
	theme_advanced_statusbar_location : "bottom",
	theme_advanced_resizing : true,
	content_css : "../estilos.css", 
	extended_valid_elements : "a[name|href|target|title|onclick],img[class|src|border=0|alt|title|hspace|vspace|width|height|align|onmouseover|onmouseout|name],hr[class|width|size|noshade],font[face|size|color|style],span[class|align|style]",
	template_external_list_url : "example_template_list.js"
	
	
});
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
    Mensajes_config </h1>
  <div class="KT_tngform">
    <form method="post" id="form1" action="<?php echo KT_escapeAttribute(KT_getFullUri()); ?>">
      <?php $cnt1 = 0; ?>
      <?php do { ?>
        <?php $cnt1++; ?>
        <?php 
// Show IF Conditional region1 
if (@$totalRows_rsmensajes_config > 1) {
?>
          <h2><?php echo NXT_getResource("Record_FH"); ?> <?php echo $cnt1; ?></h2>
          <?php } 
// endif Conditional region1
?>
        <table cellpadding="2" cellspacing="0" class="KT_tngtable">
          <tr>
            <td class="KT_th"><label for="mensaje_<?php echo $cnt1; ?>">Mensaje de respuesta al cont&aacute;ctenos:</label></td>
            <td><textarea name="mensaje_<?php echo $cnt1; ?>" id="mensaje_<?php echo $cnt1; ?>" cols="50" rows="5"><?php echo KT_escapeAttribute($row_rsmensajes_config['mensaje']); ?></textarea>
                <?php echo $tNGs->displayFieldHint("mensaje");?> <?php echo $tNGs->displayFieldError("mensajes_config", "mensaje", $cnt1); ?> </td>
          </tr>
        </table>
        <input type="hidden" name="kt_pk_mensajes_config_<?php echo $cnt1; ?>" class="id_field" value="<?php echo KT_escapeAttribute($row_rsmensajes_config['kt_pk_mensajes_config']); ?>" />
        <?php } while ($row_rsmensajes_config = mysql_fetch_assoc($rsmensajes_config)); ?>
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
