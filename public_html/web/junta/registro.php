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
$formValidation->addField("cedula", true, "text", "", "", "", "");
$formValidation->addField("nombre", true, "text", "", "", "", "");
$formValidation->addField("profesion", true, "text", "", "", "", "");
$formValidation->addField("tiempo", true, "text", "", "", "", "");
$formValidation->addField("empresa", true, "text", "", "", "", "");
$formValidation->addField("cargo", true, "text", "", "", "", "");
$formValidation->addField("correo", true, "text", "email", "", "", "");
$formValidation->addField("terminos", true, "", "", "", "", "");
$tNGs->prepareValidation($formValidation);
// End trigger

//start Trigger_CheckUnique trigger
//remove this line if you want to edit the code by hand
function Trigger_CheckUnique(&$tNG) {
  $tblFldObj = new tNG_CheckUnique($tNG);
  $tblFldObj->setTable("registro");
  $tblFldObj->addFieldName("cedula");
  $tblFldObj->setErrorMsg("Ya se encuentra registrado");
  return $tblFldObj->Execute();
}
//end Trigger_CheckUnique trigger

// Make an insert transaction instance
$ins_registro = new tNG_multipleInsert($conn_junta);
$tNGs->addTransaction($ins_registro);
// Register triggers
$ins_registro->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Insert1");
$ins_registro->registerTrigger("BEFORE", "Trigger_Default_FormValidation", 10, $formValidation);
$ins_registro->registerTrigger("END", "Trigger_Default_Redirect", 99, "index.php?mod=pasarCedula2&tipo={GET.tipo}");
$ins_registro->registerTrigger("BEFORE", "Trigger_CheckUnique", 30);
// Add columns
$ins_registro->setTable("registro");
$ins_registro->addColumn("cedula", "STRING_TYPE", "POST", "cedula");
$ins_registro->addColumn("nombre", "STRING_TYPE", "POST", "nombre");
$ins_registro->addColumn("profesion", "STRING_TYPE", "POST", "profesion");
$ins_registro->addColumn("tiempo", "STRING_TYPE", "POST", "tiempo");
$ins_registro->addColumn("empresa", "STRING_TYPE", "POST", "empresa");
$ins_registro->addColumn("cargo", "STRING_TYPE", "POST", "cargo");
$ins_registro->addColumn("cargos", "STRING_TYPE", "POST", "cargos");
$ins_registro->addColumn("entidad", "STRING_TYPE", "POST", "entidad");
$ins_registro->addColumn("tiempo2", "STRING_TYPE", "POST", "tiempo2");
$ins_registro->addColumn("correo", "STRING_TYPE", "POST", "correo");
$ins_registro->addColumn("terminos", "CHECKBOX_1_0_TYPE", "POST", "terminos", "1");
$ins_registro->addColumn("tipo", "NUMERIC_TYPE", "POST", "tipo", "{GET.tipo}");
$ins_registro->setPrimaryKey("id", "NUMERIC_TYPE");

// Make an update transaction instance
$upd_registro = new tNG_multipleUpdate($conn_junta);
$tNGs->addTransaction($upd_registro);
// Register triggers
$upd_registro->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Update1");
$upd_registro->registerTrigger("BEFORE", "Trigger_Default_FormValidation", 10, $formValidation);
$upd_registro->registerTrigger("END", "Trigger_Default_Redirect", 99, "../includes/nxt/back.php");
$upd_registro->registerTrigger("BEFORE", "Trigger_CheckUnique", 30);
// Add columns
$upd_registro->setTable("registro");
$upd_registro->addColumn("cedula", "STRING_TYPE", "POST", "cedula");
$upd_registro->addColumn("nombre", "STRING_TYPE", "POST", "nombre");
$upd_registro->addColumn("profesion", "STRING_TYPE", "POST", "profesion");
$upd_registro->addColumn("tiempo", "STRING_TYPE", "POST", "tiempo");
$upd_registro->addColumn("empresa", "STRING_TYPE", "POST", "empresa");
$upd_registro->addColumn("cargo", "STRING_TYPE", "POST", "cargo");
$upd_registro->addColumn("cargos", "STRING_TYPE", "POST", "cargos");
$upd_registro->addColumn("entidad", "STRING_TYPE", "POST", "entidad");
$upd_registro->addColumn("tiempo2", "STRING_TYPE", "POST", "tiempo2");
$upd_registro->addColumn("correo", "STRING_TYPE", "POST", "correo");
$upd_registro->addColumn("terminos", "CHECKBOX_1_0_TYPE", "POST", "terminos");
$upd_registro->addColumn("tipo", "NUMERIC_TYPE", "POST", "tipo");
$upd_registro->setPrimaryKey("id", "NUMERIC_TYPE", "GET", "id");

// Make an instance of the transaction object
$del_registro = new tNG_multipleDelete($conn_junta);
$tNGs->addTransaction($del_registro);
// Register triggers
$del_registro->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Delete1");
$del_registro->registerTrigger("END", "Trigger_Default_Redirect", 99, "../includes/nxt/back.php");
// Add columns
$del_registro->setTable("registro");
$del_registro->setPrimaryKey("id", "NUMERIC_TYPE", "GET", "id");

// Execute all the registered transactions
$tNGs->executeTransactions();

// Get the transaction recordset
$rsregistro = $tNGs->getRecordset("registro");
$row_rsregistro = mysql_fetch_assoc($rsregistro);
$totalRows_rsregistro = mysql_num_rows($rsregistro);
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
<link href="../estilosSWBBVA.css" rel="stylesheet" type="text/css" />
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
  show_as_grid: false,
  merge_down_value: false
}
</script>


<script language="javascript">
	function consulta(){
		cedula=document.getElementById('cedula_1').value;
		var d = new Date();
		var n = d.getTime(); 
		document.getElementById('frameConsulta1').src="consulta.php?cedula="+cedula+"&f="+n;

	}
	function retorno(nombre){
		if(nombre!=''){
			document.getElementById('nombre_1').value=nombre;
		}else{
			document.getElementById('nombre_1').value='';
		}
	}
</script>

</head>

<body>
<iframe id="frameConsulta1" src="" style="display:none;"></iframe>

<?php 
// Show IF Conditional region1 
if (@$_GET['tipo'] == 2) {
?>
  <div align="left" class="junta_titulo2">REGISTRO COMIT&Eacute; DE CONTROL SOCIAL</div>
  <?php 
// else Conditional region1
} else { ?>
<div align="left" class="junta_titulo2">REGISTRO COMIT&Eacute; DE APELACIONES</div>
<?php } 
// endif Conditional region1
?>
<br />
<br />
<table border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td height="39">&nbsp;
      <?php
	echo $tNGs->getErrorMsg();
?>
      <div class="KT_tng">
        <h1 style="display:none;">
          <?php 
// Show IF Conditional region2 
if (@$_GET['id'] == "") {
?>
            <?php echo NXT_getResource("Insert_FH"); ?>
            <?php 
// else Conditional region2
} else { ?>
            <?php echo NXT_getResource("Update_FH"); ?>
            <?php } 
// endif Conditional region2
?>
          Registro </h1>
        <div class="KT_tngform">
          <form method="post" id="form1" action="<?php echo KT_escapeAttribute(KT_getFullUri()); ?>">
            <?php $cnt1 = 0; ?>
            <?php do { ?>
              <?php $cnt1++; ?>
              <?php 
// Show IF Conditional region2 
if (@$totalRows_rsregistro > 1) {
?>
                <h2><?php echo NXT_getResource("Record_FH"); ?> <?php echo $cnt1; ?></h2>
                <?php } 
// endif Conditional region2
?>
              <table cellpadding="2" cellspacing="0" class="KT_tngtable">
                <tr>
                  <td class="KT_th"><label for="cedula_<?php echo $cnt1; ?>">C&eacute;dula:</label></td>
                  <td><input type="text" name="cedula_<?php echo $cnt1; ?>" id="cedula_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsregistro['cedula']); ?>" size="32" maxlength="50" onkeyup="consulta();" onchange="consulta();" />
                      <?php echo $tNGs->displayFieldHint("cedula");?> <?php echo $tNGs->displayFieldError("registro", "cedula", $cnt1); ?> </td>
                </tr>
                <tr>
                  <td class="KT_th"><label for="nombre_<?php echo $cnt1; ?>">Nombre:</label></td>
                  <td><input type="text" name="nombre_<?php echo $cnt1; ?>" id="nombre_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsregistro['nombre']); ?>" size="50" maxlength="200" readonly="readonly" style="background:#EEEEEE;" />
                      <?php echo $tNGs->displayFieldHint("nombre");?> <?php echo $tNGs->displayFieldError("registro", "nombre", $cnt1); ?> </td>
                </tr>
                <tr>
                  <td class="KT_th"><label for="correo_<?php echo $cnt1; ?>">Corre electr&oacute;nico:</label></td>
                  <td><input type="text" name="correo_<?php echo $cnt1; ?>" id="correo_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsregistro['correo']); ?>" size="32" maxlength="200" />
                      <?php echo $tNGs->displayFieldHint("correo");?> <?php echo $tNGs->displayFieldError("registro", "correo", $cnt1); ?> </td>
                </tr>
                <tr>
                  <td class="KT_th"><label for="terminos_<?php echo $cnt1; ?>">Aceptaci&oacute;n:</label></td>
                  <td><input  <?php if (!(strcmp(KT_escapeAttribute($row_rsregistro['terminos']),"1"))) {echo "checked";} ?> type="checkbox" name="terminos_<?php echo $cnt1; ?>" id="terminos_<?php echo $cnt1; ?>" value="1" />
                      <?php echo $tNGs->displayFieldError("registro", "terminos", $cnt1); ?> 

<div align="justify" style="width:350px; white-space: normal;"> Acepto la postulaci&oacute;n al cargo</div>                      </td>
                </tr>
              </table>
              <input type="hidden" name="kt_pk_registro_<?php echo $cnt1; ?>" class="id_field" value="<?php echo KT_escapeAttribute($row_rsregistro['kt_pk_registro']); ?>" />
              <input type="hidden" name="tipo_<?php echo $cnt1; ?>" id="tipo_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsregistro['tipo']); ?>" />
              <?php } while ($row_rsregistro = mysql_fetch_assoc($rsregistro)); ?>
            <div class="KT_bottombuttons">
              <div>
                <?php 
      // Show IF Conditional region2
      if (@$_GET['id'] == "") {
      ?>
                  <input type="submit" name="KT_Insert1" id="KT_Insert1" value="Enviar" class="junta_boton" />
                  <?php 
      // else Conditional region2
      } else { ?>
                  <input type="submit" name="KT_Update1" value="<?php echo NXT_getResource("Update_FB"); ?>" />
                  <input type="submit" name="KT_Delete1" value="<?php echo NXT_getResource("Delete_FB"); ?>" onclick="return confirm('<?php echo NXT_getResource("Are you sure?"); ?>');" />
                  <?php }
      // endif Conditional region2
      ?>
                  <?php 
// Show IF Conditional region5 
if (1 == 0) {
?>
                    <input type="button" name="KT_Cancel1" value="<?php echo NXT_getResource("Cancel_FB"); ?>" onclick="return UNI_navigateCancel(event, '../includes/nxt/back.php')" />
                    <?php } 
// endif Conditional region5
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



<div align="center"><a href="index.php" class="junta_boton">Regresar</a></div>

</body>

</html>
