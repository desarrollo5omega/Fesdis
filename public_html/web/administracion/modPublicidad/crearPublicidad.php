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
$formValidation->addField("titulo", true, "text", "", "", "", "");
$formValidation->addField("imagen", true, "", "", "", "", "");
$formValidation->addField("enlace", false, "text", "url", "", "", "");
$tNGs->prepareValidation($formValidation);
// End trigger

//start Trigger_FileDelete trigger
//remove this line if you want to edit the code by hand 
function Trigger_FileDelete(&$tNG) {
  $deleteObj = new tNG_FileDelete($tNG);
  $deleteObj->setFolder("../../imagenes/");
  $deleteObj->setDbFieldName("imagen");
  return $deleteObj->Execute();
}
//end Trigger_FileDelete trigger

//start Trigger_ImageUpload trigger
//remove this line if you want to edit the code by hand 
function Trigger_ImageUpload(&$tNG) {
  $uploadObj = new tNG_ImageUpload($tNG);
  $uploadObj->setFormFieldName("imagen");
  $uploadObj->setDbFieldName("imagen");
  $uploadObj->setFolder("../../imagenes/");
  $uploadObj->setResize("true", 800, 600);
  $uploadObj->setMaxSize(1500);
  $uploadObj->setAllowedExtensions("gif, jpg, jpe, jpeg, png");
  $uploadObj->setRename("auto");
  return $uploadObj->Execute();
}
//end Trigger_ImageUpload trigger

// Make an insert transaction instance
$ins_publicidad = new tNG_multipleInsert($conn_conexion_BBVA);
$tNGs->addTransaction($ins_publicidad);
// Register triggers
$ins_publicidad->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Insert1");
$ins_publicidad->registerTrigger("BEFORE", "Trigger_Default_FormValidation", 10, $formValidation);
$ins_publicidad->registerTrigger("END", "Trigger_Default_Redirect", 99, "../../includes/nxt/back.php");
$ins_publicidad->registerTrigger("AFTER", "Trigger_ImageUpload", 97);
// Add columns
$ins_publicidad->setTable("publicidad");
$ins_publicidad->addColumn("titulo", "STRING_TYPE", "POST", "titulo");
$ins_publicidad->addColumn("subtitulo", "STRING_TYPE", "POST", "subtitulo");
$ins_publicidad->addColumn("imagen", "FILE_TYPE", "FILES", "imagen");
$ins_publicidad->addColumn("enlace", "STRING_TYPE", "POST", "enlace");
$ins_publicidad->addColumn("seccion", "STRING_TYPE", "POST", "seccion");
$ins_publicidad->setPrimaryKey("id_publicidad", "NUMERIC_TYPE");

// Make an update transaction instance
$upd_publicidad = new tNG_multipleUpdate($conn_conexion_BBVA);
$tNGs->addTransaction($upd_publicidad);
// Register triggers
$upd_publicidad->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Update1");
$upd_publicidad->registerTrigger("BEFORE", "Trigger_Default_FormValidation", 10, $formValidation);
$upd_publicidad->registerTrigger("END", "Trigger_Default_Redirect", 99, "../../includes/nxt/back.php");
$upd_publicidad->registerTrigger("AFTER", "Trigger_ImageUpload", 97);
// Add columns
$upd_publicidad->setTable("publicidad");
$upd_publicidad->addColumn("titulo", "STRING_TYPE", "POST", "titulo");
$upd_publicidad->addColumn("subtitulo", "STRING_TYPE", "POST", "subtitulo");
$upd_publicidad->addColumn("imagen", "FILE_TYPE", "FILES", "imagen");
$upd_publicidad->addColumn("enlace", "STRING_TYPE", "POST", "enlace");
$upd_publicidad->addColumn("seccion", "STRING_TYPE", "POST", "seccion");
$upd_publicidad->setPrimaryKey("id_publicidad", "NUMERIC_TYPE", "GET", "id_publicidad");

// Make an instance of the transaction object
$del_publicidad = new tNG_multipleDelete($conn_conexion_BBVA);
$tNGs->addTransaction($del_publicidad);
// Register triggers
$del_publicidad->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Delete1");
$del_publicidad->registerTrigger("END", "Trigger_Default_Redirect", 99, "../../includes/nxt/back.php");
$del_publicidad->registerTrigger("AFTER", "Trigger_FileDelete", 98);
// Add columns
$del_publicidad->setTable("publicidad");
$del_publicidad->setPrimaryKey("id_publicidad", "NUMERIC_TYPE", "GET", "id_publicidad");

// Execute all the registered transactions
$tNGs->executeTransactions();

// Get the transaction recordset
$rspublicidad = $tNGs->getRecordset("publicidad");
$row_rspublicidad = mysql_fetch_assoc($rspublicidad);
$totalRows_rspublicidad = mysql_num_rows($rspublicidad);

// Show Dynamic Thumbnail
$objDynamicThumb1 = new tNG_DynamicThumbnail("../../", "KT_thumbnail1");
$objDynamicThumb1->setFolder("../../imagenes/");
$objDynamicThumb1->setRenameRule("{rspublicidad.imagen}");
$objDynamicThumb1->setResize(50, 0, true);
$objDynamicThumb1->setWatermark(false);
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
  show_as_grid: false,
  merge_down_value: true
}
</script>
</head>

<body>
<table align="center">
  <tr>
    <td><div align="center">
      <?php
	echo $tNGs->getErrorMsg();
?>
      <div class="KT_tng">
        <h1>
          <?php 
// Show IF Conditional region1 
if (@$_GET['id_publicidad'] == "") {
?>
            <?php echo NXT_getResource("Insert_FH"); ?>
            <?php 
// else Conditional region1
} else { ?>
            <?php echo NXT_getResource("Update_FH"); ?>
            <?php } 
// endif Conditional region1
?>
          Publicidad </h1>
        <div class="KT_tngform">
          <form method="post" id="form1" action="<?php echo KT_escapeAttribute(KT_getFullUri()); ?>" enctype="multipart/form-data">
            <?php $cnt1 = 0; ?>
            <?php do { ?>
              <?php $cnt1++; ?>
              <?php 
// Show IF Conditional region1 
if (@$totalRows_rspublicidad > 1) {
?>
                <h2><?php echo NXT_getResource("Record_FH"); ?> <?php echo $cnt1; ?></h2>
                <?php } 
// endif Conditional region1
?>
              <table cellpadding="2" cellspacing="0" class="KT_tngtable">
                <tr>
                  <td class="KT_th"><label for="titulo_<?php echo $cnt1; ?>">Titulo:</label></td>
                  <td><div align="left">
                      <input type="text" name="titulo_<?php echo $cnt1; ?>" id="titulo_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rspublicidad['titulo']); ?>" size="32" maxlength="255" />
                      <?php echo $tNGs->displayFieldHint("titulo");?> <?php echo $tNGs->displayFieldError("publicidad", "titulo", $cnt1); ?> </div></td>
                </tr>
                <tr>
                  <td class="KT_th"><label for="subtitulo_<?php echo $cnt1; ?>">Subtitulo:</label></td>
                  <td><input type="text" name="subtitulo_<?php echo $cnt1; ?>" id="subtitulo_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rspublicidad['subtitulo']); ?>" size="32" />
                      <?php echo $tNGs->displayFieldHint("subtitulo");?> <?php echo $tNGs->displayFieldError("publicidad", "subtitulo", $cnt1); ?> </td>
                </tr>
                <tr>
                  <td class="KT_th"><label for="imagen_<?php echo $cnt1; ?>">Imagen:</label></td>
                  <td><div align="left">
                      <input type="file" name="imagen_<?php echo $cnt1; ?>" id="imagen_<?php echo $cnt1; ?>" size="32" />
                      <?php 
// Show If File Exists (region4)
if (tNG_fileExists("../../imagenes/", "{rspublicidad.imagen}")) {
?>
                        <img src="<?php echo $objDynamicThumb1->Execute(); ?>" border="0" />
                        <?php } 
// EndIf File Exists (region4)
?>
                      <?php echo $tNGs->displayFieldError("publicidad", "imagen", $cnt1); ?> </div></td>
                </tr>
                <tr>
                  <td class="KT_th"><label for="enlace_<?php echo $cnt1; ?>">Enlace:</label></td>
                  <td><div align="left">
                      <input type="text" name="enlace_<?php echo $cnt1; ?>" id="enlace_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rspublicidad['enlace']); ?>" size="32" maxlength="255" />
                      <?php echo $tNGs->displayFieldHint("enlace");?> <?php echo $tNGs->displayFieldError("publicidad", "enlace", $cnt1); ?> </div></td>
                </tr>
                <tr>
                  <td class="KT_th"><label for="seccion_<?php echo $cnt1; ?>">Seccion:</label></td>
                  <td><select name="seccion_<?php echo $cnt1; ?>" id="seccion_<?php echo $cnt1; ?>">
                      <option value=""  <?php if (!(strcmp("", KT_escapeAttribute($row_rspublicidad['seccion'])))) {echo "selected=\"selected\"";} ?>>Seleccione...</option>
                      <option value="Principal" <?php if (!(strcmp("Principal", KT_escapeAttribute($row_rspublicidad['seccion'])))) {echo "selected=\"selected\"";} ?>>Banner Principal</option>
                      <option value="Derecha" <?php if (!(strcmp("Derecha", KT_escapeAttribute($row_rspublicidad['seccion'])))) {echo "selected=\"selected\"";} ?>>Lateral Derecha</option>
                      <option value="Enlaces de Interes" <?php if (!(strcmp("Enlaces de Interes", KT_escapeAttribute($row_rspublicidad['seccion'])))) {echo "selected=\"selected\"";} ?>>Enlaces de Interes</option>
                      <option value="Popup" <?php if (!(strcmp("Popup", KT_escapeAttribute($row_rspublicidad['seccion'])))) {echo "selected=\"selected\"";} ?>>Popup</option>
                      <option value="Ninguno" <?php if (!(strcmp("Ninguno", KT_escapeAttribute($row_rspublicidad['seccion'])))) {echo "selected=\"selected\"";} ?>>Ninguno</option>
                    </select>
                      <?php echo $tNGs->displayFieldError("publicidad", "seccion", $cnt1); ?> </td>
                </tr>
              </table>
              <input type="hidden" name="kt_pk_publicidad_<?php echo $cnt1; ?>" class="id_field" value="<?php echo KT_escapeAttribute($row_rspublicidad['kt_pk_publicidad']); ?>" />
              <?php } while ($row_rspublicidad = mysql_fetch_assoc($rspublicidad)); ?>
            <div class="KT_bottombuttons">
              <div>
                <?php 
      // Show IF Conditional region1
      if (@$_GET['id_publicidad'] == "") {
      ?>
                  <input type="submit" name="KT_Insert1" id="KT_Insert1" value="<?php echo NXT_getResource("Insert_FB"); ?>" />
                  <?php 
      // else Conditional region1
      } else { ?>
                  <div class="KT_operations">
                    <input type="submit" name="KT_Insert1" value="<?php echo NXT_getResource("Insert as new_FB"); ?>" onclick="nxt_form_insertasnew(this, 'id_publicidad')" />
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
    </div></td>
  </tr>
</table>
</body>
</html>
