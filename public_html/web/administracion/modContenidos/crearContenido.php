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
$formValidation->addField("descripcion", true, "text", "", "", "", "");
$formValidation->addField("seccion", true, "text", "", "", "", "");
$tNGs->prepareValidation($formValidation);
// End trigger

//start Trigger_SetOrderColumn trigger
//remove this line if you want to edit the code by hand 
function Trigger_SetOrderColumn(&$tNG) {
  $orderFieldObj = new tNG_SetOrderField($tNG);
  $orderFieldObj->setFieldName("orden");
  return $orderFieldObj->Execute();
}
//end Trigger_SetOrderColumn trigger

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
  $uploadObj->setMaxSize(1500);
  $uploadObj->setAllowedExtensions("gif, jpg, jpe, jpeg, png");
  $uploadObj->setRename("auto");
  return $uploadObj->Execute();
}
//end Trigger_ImageUpload trigger

// Make an insert transaction instance
$ins_contenidos = new tNG_multipleInsert($conn_conexion_BBVA);
$tNGs->addTransaction($ins_contenidos);
// Register triggers
$ins_contenidos->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Insert1");
$ins_contenidos->registerTrigger("BEFORE", "Trigger_Default_FormValidation", 10, $formValidation);
$ins_contenidos->registerTrigger("END", "Trigger_Default_Redirect", 99, "../../includes/nxt/back.php");
$ins_contenidos->registerTrigger("BEFORE", "Trigger_SetOrderColumn", 50);
$ins_contenidos->registerTrigger("AFTER", "Trigger_ImageUpload", 97);
// Add columns
$ins_contenidos->setTable("contenidos");
$ins_contenidos->addColumn("titulo", "STRING_TYPE", "POST", "titulo");
$ins_contenidos->addColumn("descripcion", "STRING_TYPE", "POST", "descripcion");
$ins_contenidos->addColumn("imagen", "FILE_TYPE", "FILES", "imagen");
$ins_contenidos->addColumn("seccion", "STRING_TYPE", "POST", "seccion");
$ins_contenidos->addColumn("enlace", "STRING_TYPE", "POST", "enlace");
$ins_contenidos->addColumn("activo", "CHECKBOX_1_0_TYPE", "POST", "activo", "1");
$ins_contenidos->setPrimaryKey("id_contenido", "NUMERIC_TYPE");

// Make an update transaction instance
$upd_contenidos = new tNG_multipleUpdate($conn_conexion_BBVA);
$tNGs->addTransaction($upd_contenidos);
// Register triggers
$upd_contenidos->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Update1");
$upd_contenidos->registerTrigger("BEFORE", "Trigger_Default_FormValidation", 10, $formValidation);
$upd_contenidos->registerTrigger("END", "Trigger_Default_Redirect", 99, "../../includes/nxt/back.php");
$upd_contenidos->registerTrigger("AFTER", "Trigger_ImageUpload", 97);
// Add columns
$upd_contenidos->setTable("contenidos");
$upd_contenidos->addColumn("titulo", "STRING_TYPE", "POST", "titulo");
$upd_contenidos->addColumn("descripcion", "STRING_TYPE", "POST", "descripcion");
$upd_contenidos->addColumn("imagen", "FILE_TYPE", "FILES", "imagen");
$upd_contenidos->addColumn("seccion", "STRING_TYPE", "POST", "seccion");
$upd_contenidos->addColumn("enlace", "STRING_TYPE", "POST", "enlace");
$upd_contenidos->addColumn("activo", "CHECKBOX_1_0_TYPE", "POST", "activo");
$upd_contenidos->setPrimaryKey("id_contenido", "NUMERIC_TYPE", "GET", "id_contenido");

// Make an instance of the transaction object
$del_contenidos = new tNG_multipleDelete($conn_conexion_BBVA);
$tNGs->addTransaction($del_contenidos);
// Register triggers
$del_contenidos->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Delete1");
$del_contenidos->registerTrigger("END", "Trigger_Default_Redirect", 99, "../../includes/nxt/back.php");
$del_contenidos->registerTrigger("AFTER", "Trigger_FileDelete", 98);
// Add columns
$del_contenidos->setTable("contenidos");
$del_contenidos->setPrimaryKey("id_contenido", "NUMERIC_TYPE", "GET", "id_contenido");

// Execute all the registered transactions
$tNGs->executeTransactions();

// Get the transaction recordset
$rscontenidos = $tNGs->getRecordset("contenidos");
$row_rscontenidos = mysql_fetch_assoc($rscontenidos);
$totalRows_rscontenidos = mysql_num_rows($rscontenidos);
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
	theme_advanced_buttons3 : "tablecontrols",
	theme_advanced_toolbar_location : "top",
	theme_advanced_toolbar_align : "left",
	theme_advanced_statusbar_location : "bottom",
	theme_advanced_resizing : true,
	content_css : "../estilosAdmin.css", 
	extended_valid_elements : "a[name|href|target|title|onclick],img[class|src|border=0|alt|title|hspace|vspace|width|height|align|onmouseover|onmouseout|name],hr[class|width|size|noshade],font[face|size|color|style],span[class|align|style]",
	template_external_list_url : "example_template_list.js"
	
	
});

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
if (@$_GET['id_contenido'] == "") {
?>
            <?php echo NXT_getResource("Insert_FH"); ?>
            <?php 
// else Conditional region1
} else { ?>
            <?php echo NXT_getResource("Update_FH"); ?>
            <?php } 
// endif Conditional region1
?>
          Contenidos </h1>
        <div class="KT_tngform">
          <form method="post" id="form1" action="<?php echo KT_escapeAttribute(KT_getFullUri()); ?>" enctype="multipart/form-data">
            <?php $cnt1 = 0; ?>
            <?php do { ?>
              <?php $cnt1++; ?>
              <?php 
// Show IF Conditional region1 
if (@$totalRows_rscontenidos > 1) {
?>
                <h2><?php echo NXT_getResource("Record_FH"); ?> <?php echo $cnt1; ?></h2>
                <?php } 
// endif Conditional region1
?>
              <table cellpadding="2" cellspacing="0" class="KT_tngtable">
                <tr>
                  <td class="KT_th"><label for="titulo_<?php echo $cnt1; ?>">Titulo:</label></td>
                  <td><div align="left">
                      <input type="text" name="titulo_<?php echo $cnt1; ?>" id="titulo_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rscontenidos['titulo']); ?>" size="32" maxlength="255" />
                      <?php echo $tNGs->displayFieldHint("titulo");?> <?php echo $tNGs->displayFieldError("contenidos", "titulo", $cnt1); ?> </div></td>
                </tr>
                <tr>
                  <td class="KT_th"><label for="descripcion_<?php echo $cnt1; ?>">Descripcion:</label></td>
                  <td><div align="left">
                      <textarea name="descripcion_<?php echo $cnt1; ?>" id="descripcion_<?php echo $cnt1; ?>" cols="50" rows="5"><?php echo KT_escapeAttribute($row_rscontenidos['descripcion']); ?></textarea>
                      <?php echo $tNGs->displayFieldHint("descripcion");?> <?php echo $tNGs->displayFieldError("contenidos", "descripcion", $cnt1); ?> </div></td>
                </tr>
                <tr>
                  <td class="KT_th"><label for="imagen_<?php echo $cnt1; ?>">Imagen:</label></td>
                  <td><div align="left">
                      <input type="file" name="imagen_<?php echo $cnt1; ?>" id="imagen_<?php echo $cnt1; ?>" size="32" />
                      <?php echo $tNGs->displayFieldError("contenidos", "imagen", $cnt1); ?> </div></td>
                </tr>
                <tr>
                  <td class="KT_th"><label for="seccion_<?php echo $cnt1; ?>">Seccion:</label></td>
                  <td><div align="left">
                      <select name="seccion_<?php echo $cnt1; ?>" id="seccion_<?php echo $cnt1; ?>">
                        <option value="" <?php if (!(strcmp("", KT_escapeAttribute($row_rscontenidos['seccion'])))) {echo "selected=\"selected\"";} ?>>Seleccione...</option>
                        <option value="Asamblea" <?php if (!(strcmp("Asamblea", KT_escapeAttribute($row_rscontenidos['seccion'])))) {echo "selected=\"selected\"";} ?>>Asamblea</option>
                        <option value="Beneficios" <?php if (!(strcmp("Beneficios", KT_escapeAttribute($row_rscontenidos['seccion'])))) {echo "selected=\"selected\"";} ?>>Beneficios</option>
                        <option value="Bienvenida" <?php if (!(strcmp("Bienvenida", KT_escapeAttribute($row_rscontenidos['seccion'])))) {echo "selected=\"selected\"";} ?>>Bienvenida</option>
                        <option value="Centros" <?php if (!(strcmp("Centros", KT_escapeAttribute($row_rscontenidos['seccion'])))) {echo "selected=\"selected\"";} ?>>Centros</option>
                        <option value="Contactenos" <?php if (!(strcmp("Contactenos", KT_escapeAttribute($row_rscontenidos['seccion'])))) {echo "selected=\"selected\"";} ?>>Contactenos</option>
                        <option value="Convenios" <?php if (!(strcmp("Convenios", KT_escapeAttribute($row_rscontenidos['seccion'])))) {echo "selected=\"selected\"";} ?>>Convenios</option>
                        <option value="Normatividad" <?php if (!(strcmp("Normatividad", KT_escapeAttribute($row_rscontenidos['seccion'])))) {echo "selected=\"selected\"";} ?>>Normatividad</option>
                        <option value="Noticias" <?php if (!(strcmp("Noticias", KT_escapeAttribute($row_rscontenidos['seccion'])))) {echo "selected=\"selected\"";} ?>>Noticias</option>
                        <option value="Nuestro Portafolio" <?php if (!(strcmp("Nuestro Portafolio", KT_escapeAttribute($row_rscontenidos['seccion'])))) {echo "selected=\"selected\"";} ?>>Nuestro                         Portafolio</option>
                        <option value="Preguntas Frecuentes" <?php if (!(strcmp("Preguntas Frecuentes", KT_escapeAttribute($row_rscontenidos['seccion'])))) {echo "selected=\"selected\"";} ?>>Preguntas                         Frecuentes</option>
                        <option value="Quienes Somos" <?php if (!(strcmp("Quienes Somos", KT_escapeAttribute($row_rscontenidos['seccion'])))) {echo "selected=\"selected\"";} ?>>Quienes                         Somos</option>
                        <option value="Sedes" <?php if (!(strcmp("Sedes", KT_escapeAttribute($row_rscontenidos['seccion'])))) {echo "selected=\"selected\"";} ?>>Sedes</option>
                        <option value="Videos" <?php if (!(strcmp("Videos", KT_escapeAttribute($row_rscontenidos['seccion'])))) {echo "selected=\"selected\"";} ?>>Videos</option>
                        <option value="Campanas" <?php if (!(strcmp("Campanas", KT_escapeAttribute($row_rscontenidos['seccion'])))) {echo "selected=\"selected\"";} ?>>Campanas</option>
                        <option value="Directorio" <?php if (!(strcmp("Directorio", KT_escapeAttribute($row_rscontenidos['seccion'])))) {echo "selected=\"selected\"";} ?>>Directorio</option>
                      </select>
                      <?php echo $tNGs->displayFieldError("contenidos", "seccion", $cnt1); ?> </div></td>
                </tr>
                <tr>
                  <td class="KT_th"><label for="enlace_<?php echo $cnt1; ?>">Enlace:</label></td>
                  <td><input type="text" name="enlace_<?php echo $cnt1; ?>" id="enlace_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rscontenidos['enlace']); ?>" size="32" />
                      <?php echo $tNGs->displayFieldHint("enlace");?> <?php echo $tNGs->displayFieldError("contenidos", "enlace", $cnt1); ?> </td>
                </tr>
                <tr>
                  <td class="KT_th"><label for="activo_<?php echo $cnt1; ?>">Activo:</label></td>
                  <td><input  <?php if (!(strcmp(KT_escapeAttribute($row_rscontenidos['activo']),"1"))) {echo "checked";} ?> type="checkbox" name="activo_<?php echo $cnt1; ?>" id="activo_<?php echo $cnt1; ?>" value="1" />
                      <?php echo $tNGs->displayFieldError("contenidos", "activo", $cnt1); ?> </td>
                </tr>
              </table>
              <input type="hidden" name="kt_pk_contenidos_<?php echo $cnt1; ?>" class="id_field" value="<?php echo KT_escapeAttribute($row_rscontenidos['kt_pk_contenidos']); ?>" />
              <?php } while ($row_rscontenidos = mysql_fetch_assoc($rscontenidos)); ?>
            <div class="KT_bottombuttons">
              <div>
                <?php 
      // Show IF Conditional region1
      if (@$_GET['id_contenido'] == "") {
      ?>
                  <input type="submit" name="KT_Insert1" id="KT_Insert1" value="<?php echo NXT_getResource("Insert_FB"); ?>" />
                  <?php 
      // else Conditional region1
      } else { ?>
                  <div class="KT_operations">
                    <input type="submit" name="KT_Insert1" value="<?php echo NXT_getResource("Insert as new_FB"); ?>" onclick="nxt_form_insertasnew(this, 'id_contenido')" />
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
