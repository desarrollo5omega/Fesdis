<?php require_once('../Connections/junta.php'); ?>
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
$conn_junta = new KT_connection($junta, $database_junta);

// Start trigger
$formValidation = new tNG_FormValidation();
$formValidation->addField("empresa", true, "text", "", "", "", "");
$formValidation->addField("nit", true, "text", "", "", "", "");
$formValidation->addField("correo", true, "text", "email", "", "", "");
$formValidation->addField("principal", true, "text", "", "", "", "");
$formValidation->addField("suplente", true, "text", "", "", "", "");
$formValidation->addField("horas", true, "text", "", "", "", "");
$formValidation->addField("valor", true, "text", "", "", "", "");
$tNGs->prepareValidation($formValidation);
// End trigger

// Make an insert transaction instance
$ins_registro_revisoria = new tNG_multipleInsert($conn_junta);
$tNGs->addTransaction($ins_registro_revisoria);
// Register triggers
$ins_registro_revisoria->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Insert1");
$ins_registro_revisoria->registerTrigger("BEFORE", "Trigger_Default_FormValidation", 10, $formValidation);
$ins_registro_revisoria->registerTrigger("END", "Trigger_Default_Redirect", 99, "pasarCedula3.php?tipo=4");
// Add columns
$ins_registro_revisoria->setTable("registro_revisoria");
$ins_registro_revisoria->addColumn("empresa", "STRING_TYPE", "POST", "empresa");
$ins_registro_revisoria->addColumn("nit", "STRING_TYPE", "POST", "nit");
$ins_registro_revisoria->addColumn("correo", "STRING_TYPE", "POST", "correo");
$ins_registro_revisoria->addColumn("principal", "STRING_TYPE", "POST", "principal");
$ins_registro_revisoria->addColumn("suplente", "STRING_TYPE", "POST", "suplente");
$ins_registro_revisoria->addColumn("horas", "STRING_TYPE", "POST", "horas");
$ins_registro_revisoria->addColumn("valor", "STRING_TYPE", "POST", "valor");
$ins_registro_revisoria->addColumn("fecha", "DATE_TYPE", "POST", "fecha", "{NOW_DT}");
$ins_registro_revisoria->setPrimaryKey("id", "NUMERIC_TYPE");

// Make an update transaction instance
$upd_registro_revisoria = new tNG_multipleUpdate($conn_junta);
$tNGs->addTransaction($upd_registro_revisoria);
// Register triggers
$upd_registro_revisoria->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Update1");
$upd_registro_revisoria->registerTrigger("BEFORE", "Trigger_Default_FormValidation", 10, $formValidation);
$upd_registro_revisoria->registerTrigger("END", "Trigger_Default_Redirect", 99, "../includes/nxt/back.php");
// Add columns
$upd_registro_revisoria->setTable("registro_revisoria");
$upd_registro_revisoria->addColumn("empresa", "STRING_TYPE", "POST", "empresa");
$upd_registro_revisoria->addColumn("nit", "STRING_TYPE", "POST", "nit");
$upd_registro_revisoria->addColumn("correo", "STRING_TYPE", "POST", "correo");
$upd_registro_revisoria->addColumn("principal", "STRING_TYPE", "POST", "principal");
$upd_registro_revisoria->addColumn("suplente", "STRING_TYPE", "POST", "suplente");
$upd_registro_revisoria->addColumn("horas", "STRING_TYPE", "POST", "horas");
$upd_registro_revisoria->addColumn("valor", "STRING_TYPE", "POST", "valor");
$upd_registro_revisoria->addColumn("fecha", "DATE_TYPE", "POST", "fecha");
$upd_registro_revisoria->setPrimaryKey("id", "NUMERIC_TYPE", "GET", "id");

// Make an instance of the transaction object
$del_registro_revisoria = new tNG_multipleDelete($conn_junta);
$tNGs->addTransaction($del_registro_revisoria);
// Register triggers
$del_registro_revisoria->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Delete1");
$del_registro_revisoria->registerTrigger("END", "Trigger_Default_Redirect", 99, "../includes/nxt/back.php");
// Add columns
$del_registro_revisoria->setTable("registro_revisoria");
$del_registro_revisoria->setPrimaryKey("id", "NUMERIC_TYPE", "GET", "id");

// Execute all the registered transactions
$tNGs->executeTransactions();

// Get the transaction recordset
$rsregistro_revisoria = $tNGs->getRecordset("registro_revisoria");
$row_rsregistro_revisoria = mysql_fetch_assoc($rsregistro_revisoria);
$totalRows_rsregistro_revisoria = mysql_num_rows($rsregistro_revisoria);
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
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
</head>

<body>
<table border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td><?php
	echo $tNGs->getErrorMsg();
?>
      <div class="KT_tng">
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
          Registro revisoria </h1>
        <div class="KT_tngform">
          <form method="post" id="form1" action="<?php echo KT_escapeAttribute(KT_getFullUri()); ?>">
            <?php $cnt1 = 0; ?>
            <?php do { ?>
            <?php $cnt1++; ?>
            <?php 
// Show IF Conditional region1 
if (@$totalRows_rsregistro_revisoria > 1) {
?>
            <h2><?php echo NXT_getResource("Record_FH"); ?> <?php echo $cnt1; ?></h2>
            <?php } 
// endif Conditional region1
?>
            <table cellpadding="2" cellspacing="0" class="KT_tngtable" style="text-transform:uppercase;">
              <tr>
                <td class="KT_th"><label for="empresa_<?php echo $cnt1; ?>">Nombre Empresa:</label></td>
                <td><input type="text" name="empresa_<?php echo $cnt1; ?>" id="empresa_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsregistro_revisoria['empresa']); ?>" size="32" maxlength="200" />
                    <?php echo $tNGs->displayFieldHint("empresa");?> <?php echo $tNGs->displayFieldError("registro_revisoria", "empresa", $cnt1); ?> </td>
              </tr>
              <tr>
                <td class="KT_th"><label for="nit_<?php echo $cnt1; ?>">Nit:</label></td>
                <td><input type="text" name="nit_<?php echo $cnt1; ?>" id="nit_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsregistro_revisoria['nit']); ?>" size="32" maxlength="200" />
                    <?php echo $tNGs->displayFieldHint("nit");?> <?php echo $tNGs->displayFieldError("registro_revisoria", "nit", $cnt1); ?> </td>
              </tr>
              <tr>
                <td class="KT_th"><label for="correo_<?php echo $cnt1; ?>">Correo electronico:</label></td>
                <td><input type="text" name="correo_<?php echo $cnt1; ?>" id="correo_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsregistro_revisoria['correo']); ?>" size="32" maxlength="200" />
                    <?php echo $tNGs->displayFieldHint("correo");?> <?php echo $tNGs->displayFieldError("registro_revisoria", "correo", $cnt1); ?> </td>
              </tr>
              <tr>
                <td class="KT_th"><label for="principal_<?php echo $cnt1; ?>">nombre revisor Principal:</label></td>
                <td><input type="text" name="principal_<?php echo $cnt1; ?>" id="principal_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsregistro_revisoria['principal']); ?>" size="32" maxlength="200" />
                    <?php echo $tNGs->displayFieldHint("principal");?> <?php echo $tNGs->displayFieldError("registro_revisoria", "principal", $cnt1); ?> </td>
              </tr>
              <tr>
                <td class="KT_th"><label for="suplente_<?php echo $cnt1; ?>">nombre revisor Suplente:</label></td>
                <td><input type="text" name="suplente_<?php echo $cnt1; ?>" id="suplente_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsregistro_revisoria['suplente']); ?>" size="32" maxlength="200" />
                    <?php echo $tNGs->displayFieldHint("suplente");?> <?php echo $tNGs->displayFieldError("registro_revisoria", "suplente", $cnt1); ?> </td>
              </tr>
              <tr>
                <td class="KT_th"><label for="horas_<?php echo $cnt1; ?>">Horas propuestas al mes:</label></td>
                <td><input type="text" name="horas_<?php echo $cnt1; ?>" id="horas_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsregistro_revisoria['horas']); ?>" size="32" maxlength="50" />
                    <?php echo $tNGs->displayFieldHint("horas");?> <?php echo $tNGs->displayFieldError("registro_revisoria", "horas", $cnt1); ?> </td>
              </tr>
              <tr>
                <td class="KT_th"><label for="valor_<?php echo $cnt1; ?>">Valor propuesta iva incluido:</label></td>
                <td><input type="text" name="valor_<?php echo $cnt1; ?>" id="valor_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsregistro_revisoria['valor']); ?>" size="32" maxlength="50" />
                    <?php echo $tNGs->displayFieldHint("valor");?> <?php echo $tNGs->displayFieldError("registro_revisoria", "valor", $cnt1); ?> </td>
              </tr>
            </table>
            <input type="hidden" name="kt_pk_registro_revisoria_<?php echo $cnt1; ?>" class="id_field" value="<?php echo KT_escapeAttribute($row_rsregistro_revisoria['kt_pk_registro_revisoria']); ?>" />
            <input type="hidden" name="fecha_<?php echo $cnt1; ?>" id="fecha_<?php echo $cnt1; ?>" value="<?php echo KT_formatDate($row_rsregistro_revisoria['fecha']); ?>" />
            <?php } while ($row_rsregistro_revisoria = mysql_fetch_assoc($rsregistro_revisoria)); ?>
            <div class="KT_bottombuttons">
              <div>
                <?php 
      // Show IF Conditional region1
      if (@$_GET['id'] == "") {
      ?>
                <input type="submit" name="KT_Insert1" id="KT_Insert1" value="ENVIAR" class="junta_boton" />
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
      </div>
    <p>&nbsp;</p></td>
  </tr>
</table>
<p align="center" class="contenidosBlanco">Favor hacer llegar propuesta en f&iacute;sico a m&aacute;s   tardar el d&iacute;a siete (7) de Marzo de 2016 a las dependencias del FOE<br />
ubicadas en la avenida calle 39 No. 13 &ndash; 13 piso 3, Bogot&aacute; D.C. en   horario de 9:00 a. m a 5:00 p.m.</p>
</body>
</html>
