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
$ins_mensajes = new tNG_multipleInsert($conn_conexion_BBVA);
$tNGs->addTransaction($ins_mensajes);
// Register triggers
$ins_mensajes->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Insert1");
$ins_mensajes->registerTrigger("BEFORE", "Trigger_Default_FormValidation", 10, $formValidation);
$ins_mensajes->registerTrigger("END", "Trigger_Default_Redirect", 99, "../../includes/nxt/back.php");
// Add columns
$ins_mensajes->setTable("mensajes");
$ins_mensajes->addColumn("nombre", "STRING_TYPE", "POST", "nombre");
$ins_mensajes->addColumn("cedula", "STRING_TYPE", "POST", "cedula");
$ins_mensajes->addColumn("telefono", "STRING_TYPE", "POST", "telefono");
$ins_mensajes->addColumn("email", "STRING_TYPE", "POST", "email");
$ins_mensajes->addColumn("ciudad", "STRING_TYPE", "POST", "ciudad");
$ins_mensajes->addColumn("asunto", "STRING_TYPE", "POST", "asunto");
$ins_mensajes->addColumn("comentario", "STRING_TYPE", "POST", "comentario");
$ins_mensajes->setPrimaryKey("id", "NUMERIC_TYPE");

// Make an update transaction instance
$upd_mensajes = new tNG_multipleUpdate($conn_conexion_BBVA);
$tNGs->addTransaction($upd_mensajes);
// Register triggers
$upd_mensajes->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Update1");
$upd_mensajes->registerTrigger("BEFORE", "Trigger_Default_FormValidation", 10, $formValidation);
$upd_mensajes->registerTrigger("END", "Trigger_Default_Redirect", 99, "../../includes/nxt/back.php");
// Add columns
$upd_mensajes->setTable("mensajes");
$upd_mensajes->addColumn("nombre", "STRING_TYPE", "POST", "nombre");
$upd_mensajes->addColumn("cedula", "STRING_TYPE", "POST", "cedula");
$upd_mensajes->addColumn("telefono", "STRING_TYPE", "POST", "telefono");
$upd_mensajes->addColumn("email", "STRING_TYPE", "POST", "email");
$upd_mensajes->addColumn("ciudad", "STRING_TYPE", "POST", "ciudad");
$upd_mensajes->addColumn("asunto", "STRING_TYPE", "POST", "asunto");
$upd_mensajes->addColumn("comentario", "STRING_TYPE", "POST", "comentario");
$upd_mensajes->setPrimaryKey("id", "NUMERIC_TYPE", "GET", "id");

// Make an instance of the transaction object
$del_mensajes = new tNG_multipleDelete($conn_conexion_BBVA);
$tNGs->addTransaction($del_mensajes);
// Register triggers
$del_mensajes->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Delete1");
$del_mensajes->registerTrigger("END", "Trigger_Default_Redirect", 99, "../../includes/nxt/back.php");
// Add columns
$del_mensajes->setTable("mensajes");
$del_mensajes->setPrimaryKey("id", "NUMERIC_TYPE", "GET", "id");

// Execute all the registered transactions
$tNGs->executeTransactions();

// Get the transaction recordset
$rsmensajes = $tNGs->getRecordset("mensajes");
$row_rsmensajes = mysql_fetch_assoc($rsmensajes);
$totalRows_rsmensajes = mysql_num_rows($rsmensajes);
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
    Mensajes </h1>
  <div class="KT_tngform">
    <form method="post" id="form1" action="<?php echo KT_escapeAttribute(KT_getFullUri()); ?>">
      <?php $cnt1 = 0; ?>
      <?php do { ?>
        <?php $cnt1++; ?>
        <?php 
// Show IF Conditional region1 
if (@$totalRows_rsmensajes > 1) {
?>
          <h2><?php echo NXT_getResource("Record_FH"); ?> <?php echo $cnt1; ?></h2>
          <?php } 
// endif Conditional region1
?>
        <table cellpadding="2" cellspacing="0" class="KT_tngtable">
          <tr>
            <td class="KT_th"><label for="nombre_<?php echo $cnt1; ?>">Nombre:</label></td>
            <td><input type="text" name="nombre_<?php echo $cnt1; ?>" id="nombre_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsmensajes['nombre']); ?>" size="32" maxlength="100" />
                <?php echo $tNGs->displayFieldHint("nombre");?> <?php echo $tNGs->displayFieldError("mensajes", "nombre", $cnt1); ?> </td>
          </tr>
          <tr>
            <td class="KT_th"><label for="cedula_<?php echo $cnt1; ?>">C&eacute;dula:</label></td>
            <td><input type="text" name="cedula_<?php echo $cnt1; ?>" id="cedula_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsmensajes['cedula']); ?>" size="32" maxlength="50" />
                <?php echo $tNGs->displayFieldHint("cedula");?> <?php echo $tNGs->displayFieldError("mensajes", "cedula", $cnt1); ?> </td>
          </tr>
          <tr>
            <td class="KT_th"><label for="telefono_<?php echo $cnt1; ?>">Tel&eacute;fono:</label></td>
            <td><input type="text" name="telefono_<?php echo $cnt1; ?>" id="telefono_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsmensajes['telefono']); ?>" size="32" maxlength="50" />
                <?php echo $tNGs->displayFieldHint("telefono");?> <?php echo $tNGs->displayFieldError("mensajes", "telefono", $cnt1); ?> </td>
          </tr>
          
          <tr>
            <td class="KT_th"><label for="email_<?php echo $cnt1; ?>">Email:</label></td>
            <td><input type="text" name="email_<?php echo $cnt1; ?>" id="email_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsmensajes['email']); ?>" size="32" maxlength="100" />
                <?php echo $tNGs->displayFieldHint("email");?> <?php echo $tNGs->displayFieldError("mensajes", "email", $cnt1); ?> </td>
          </tr>
          <tr>
            <td class="KT_th"><label for="ciudad_<?php echo $cnt1; ?>">Ciudad:</label></td>
            <td><input type="text" name="ciudad_<?php echo $cnt1; ?>" id="ciudad_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsmensajes['ciudad']); ?>" size="32" maxlength="50" />
                <?php echo $tNGs->displayFieldHint("ciudad");?> <?php echo $tNGs->displayFieldError("mensajes", "ciudad", $cnt1); ?> </td>
          </tr>
          <tr>
            <td class="KT_th"><label for="asunto_<?php echo $cnt1; ?>">Asunto:</label></td>
            <td><input type="text" name="asunto_<?php echo $cnt1; ?>" id="asunto_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsmensajes['asunto']); ?>" size="32" maxlength="100" />
                <?php echo $tNGs->displayFieldHint("asunto");?> <?php echo $tNGs->displayFieldError("mensajes", "asunto", $cnt1); ?> </td>
          </tr>
          <tr>
            <td class="KT_th"><label for="comentario_<?php echo $cnt1; ?>">Comentario:</label></td>
            <td><textarea name="comentario_<?php echo $cnt1; ?>" id="comentario_<?php echo $cnt1; ?>" cols="50" rows="5"><?php echo KT_escapeAttribute($row_rsmensajes['comentario']); ?></textarea>
                <?php echo $tNGs->displayFieldHint("comentario");?> <?php echo $tNGs->displayFieldError("mensajes", "comentario", $cnt1); ?> </td>
          </tr>
        </table>
        <input type="hidden" name="kt_pk_mensajes_<?php echo $cnt1; ?>" class="id_field" value="<?php echo KT_escapeAttribute($row_rsmensajes['kt_pk_mensajes']); ?>" />
        <?php } while ($row_rsmensajes = mysql_fetch_assoc($rsmensajes)); ?>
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
