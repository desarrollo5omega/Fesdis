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

//start Trigger_CheckPasswords trigger
//remove this line if you want to edit the code by hand
function Trigger_CheckPasswords(&$tNG) {
  $myThrowError = new tNG_ThrowError($tNG);
  $myThrowError->setErrorMsg("Could not create account.");
  $myThrowError->setField("password");
  $myThrowError->setFieldErrorMsg("The two passwords do not match.");
  return $myThrowError->Execute();
}
//end Trigger_CheckPasswords trigger

if (!function_exists("GetSQLValueString")) {
function GetSQLValueString($theValue, $theType, $theDefinedValue = "", $theNotDefinedValue = "") 
{
  $theValue = get_magic_quotes_gpc() ? stripslashes($theValue) : $theValue;

  $theValue = function_exists("mysql_real_escape_string") ? mysql_real_escape_string($theValue) : mysql_escape_string($theValue);

  switch ($theType) {
    case "text":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;    
    case "long":
    case "int":
      $theValue = ($theValue != "") ? intval($theValue) : "NULL";
      break;
    case "double":
      $theValue = ($theValue != "") ? "'" . doubleval($theValue) . "'" : "NULL";
      break;
    case "date":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;
    case "defined":
      $theValue = ($theValue != "") ? $theDefinedValue : $theNotDefinedValue;
      break;
  }
  return $theValue;
}
}

mysql_select_db($database_conexion_BBVA, $conexion_BBVA);
$query_rsZonas = "SELECT * FROM zonas ORDER BY zona ASC";
$rsZonas = mysql_query($query_rsZonas, $conexion_BBVA) or die(mysql_error());
$row_rsZonas = mysql_fetch_assoc($rsZonas);
$totalRows_rsZonas = mysql_num_rows($rsZonas);

// Start trigger
$formValidation = new tNG_FormValidation();
$formValidation->addField("nombre", true, "text", "", "", "", "");
$formValidation->addField("telefono", true, "text", "", "", "", "");
$formValidation->addField("celular", true, "text", "", "", "", "");
$formValidation->addField("correo", true, "text", "email", "", "", "");
$formValidation->addField("direccion", true, "text", "", "", "", "");
$formValidation->addField("usuario", true, "text", "", "", "", "");
$formValidation->addField("password", true, "text", "", "", "", "");
$formValidation->addField("nivel", true, "numeric", "", "", "", "");
$tNGs->prepareValidation($formValidation);
// End trigger

// Make an insert transaction instance
$ins_usuarios = new tNG_multipleInsert($conn_conexion_BBVA);
$tNGs->addTransaction($ins_usuarios);
// Register triggers
$ins_usuarios->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Insert1");
$ins_usuarios->registerTrigger("BEFORE", "Trigger_Default_FormValidation", 10, $formValidation);
$ins_usuarios->registerTrigger("END", "Trigger_Default_Redirect", 99, "../../includes/nxt/back.php");
$ins_usuarios->registerConditionalTrigger("{POST.password} != {POST.re_password}", "BEFORE", "Trigger_CheckPasswords", 50);
// Add columns
$ins_usuarios->setTable("usuarios");
$ins_usuarios->addColumn("cedula", "STRING_TYPE", "POST", "cedula");
$ins_usuarios->addColumn("zona", "STRING_TYPE", "POST", "zona");
$ins_usuarios->addColumn("nombre", "STRING_TYPE", "POST", "nombre");
$ins_usuarios->addColumn("telefono", "STRING_TYPE", "POST", "telefono");
$ins_usuarios->addColumn("celular", "STRING_TYPE", "POST", "celular");
$ins_usuarios->addColumn("correo", "STRING_TYPE", "POST", "correo");
$ins_usuarios->addColumn("direccion", "STRING_TYPE", "POST", "direccion");
$ins_usuarios->addColumn("usuario", "STRING_TYPE", "POST", "usuario");
$ins_usuarios->addColumn("password", "STRING_TYPE", "POST", "password");
$ins_usuarios->addColumn("nivel", "NUMERIC_TYPE", "POST", "nivel");
$ins_usuarios->addColumn("activo", "CHECKBOX_1_0_TYPE", "POST", "activo");
$ins_usuarios->setPrimaryKey("id_Usuario", "NUMERIC_TYPE");

// Make an update transaction instance
$upd_usuarios = new tNG_multipleUpdate($conn_conexion_BBVA);
$tNGs->addTransaction($upd_usuarios);
// Register triggers
$upd_usuarios->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Update1");
$upd_usuarios->registerTrigger("BEFORE", "Trigger_Default_FormValidation", 10, $formValidation);
$upd_usuarios->registerTrigger("END", "Trigger_Default_Redirect", 99, "modUsuarios/validarUsuario.php?id_Usuario={GET.id_Usuario}&activo={GET.activo}"); //../../includes/nxt/back.php
$upd_usuarios->registerConditionalTrigger("{POST.password} != {POST.re_password}", "BEFORE", "Trigger_CheckPasswords", 50);
// Add columns
$upd_usuarios->setTable("usuarios");
$upd_usuarios->addColumn("nombre", "STRING_TYPE", "POST", "nombre");
$upd_usuarios->addColumn("telefono", "STRING_TYPE", "POST", "telefono");
$upd_usuarios->addColumn("celular", "STRING_TYPE", "POST", "celular");
$upd_usuarios->addColumn("correo", "STRING_TYPE", "POST", "correo");
$upd_usuarios->addColumn("direccion", "STRING_TYPE", "POST", "direccion");
$upd_usuarios->addColumn("usuario", "STRING_TYPE", "POST", "usuario");
$upd_usuarios->addColumn("password", "STRING_TYPE", "POST", "password");
$upd_usuarios->addColumn("nivel", "NUMERIC_TYPE", "POST", "nivel");
$upd_usuarios->addColumn("activo", "CHECKBOX_1_0_TYPE", "POST", "activo");
$upd_usuarios->setPrimaryKey("id_Usuario", "NUMERIC_TYPE", "GET", "id_Usuario");

// Make an instance of the transaction object
$del_usuarios = new tNG_multipleDelete($conn_conexion_BBVA);
$tNGs->addTransaction($del_usuarios);
// Register triggers
$del_usuarios->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Delete1");
$del_usuarios->registerTrigger("END", "Trigger_Default_Redirect", 99, "../../includes/nxt/back.php");
// Add columns
$del_usuarios->setTable("usuarios");
$del_usuarios->setPrimaryKey("id_Usuario", "NUMERIC_TYPE", "GET", "id_Usuario");

// Execute all the registered transactions
$tNGs->executeTransactions();

// Get the transaction recordset
$rsusuarios = $tNGs->getRecordset("usuarios");
$row_rsusuarios = mysql_fetch_assoc($rsusuarios);
$totalRows_rsusuarios = mysql_num_rows($rsusuarios);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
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
  show_as_grid: true,
  merge_down_value: true
}
</script>
</head>

<body>
<div class="KT_tng">
  <h1>
    <?php 
// Show IF Conditional region1 
if (@$_GET['id_Usuario'] == "") {
?>
      <?php echo NXT_getResource("Insert_FH"); ?>
      <?php 
// else Conditional region1
} else { ?>
      <?php echo NXT_getResource("Update_FH"); ?>
      <?php } 
// endif Conditional region1
?>
    Usuarios </h1>
  <div class="KT_tngform">
    <form method="post" id="form1" action="<?php echo KT_escapeAttribute(KT_getFullUri()); ?>">
      <?php $cnt1 = 0; ?>
      <?php do { ?>
        <?php $cnt1++; ?>
        <?php 
// Show IF Conditional region1 
if (@$totalRows_rsusuarios > 1) {
?>
          <h2><?php echo NXT_getResource("Record_FH"); ?> <?php echo $cnt1; ?></h2>
          <?php } 
// endif Conditional region1
?>
        <table cellpadding="2" cellspacing="0" class="KT_tngtable">
          <tr>
            <td class="KT_th"><label for="cedula_<?php echo $cnt1; ?>">
              <div align="left">Cedula:</div>
            </label></td>
            <td><div align="left">
              <input type="text" name="cedula_<?php echo $cnt1; ?>" id="cedula_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsusuarios['cedula']); ?>" size="32" />
              <?php echo $tNGs->displayFieldHint("cedula");?> <?php echo $tNGs->displayFieldError("usuarios", "cedula", $cnt1); ?> </div></td>
          </tr>
          <?php 
// Show IF Conditional region4 
if (1 == 0) {
?>
            <tr>
              <td class="KT_th"><label for="zona_<?php echo $cnt1; ?>">
                <div align="left">Zona:</div>
              </label></td>
              <td><div align="left">
                <select name="zona_<?php echo $cnt1; ?>" id="zona_<?php echo $cnt1; ?>">
                  <option value=""><?php echo NXT_getResource("Select one..."); ?></option>
                  <?php 
do {  
?>
                  <option value="<?php echo $row_rsZonas['id']?>"<?php if (!(strcmp($row_rsZonas['id'], $row_rsusuarios['zona']))) {echo "SELECTED";} ?>><?php echo $row_rsZonas['zona']?></option>
                  <?php
} while ($row_rsZonas = mysql_fetch_assoc($rsZonas));
  $rows = mysql_num_rows($rsZonas);
  if($rows > 0) {
      mysql_data_seek($rsZonas, 0);
	  $row_rsZonas = mysql_fetch_assoc($rsZonas);
  }
?>
                  </select>
                <?php echo $tNGs->displayFieldError("usuarios", "zona", $cnt1); ?> </div></td>
            </tr>
            <?php } 
// endif Conditional region4
?>
          <tr>
            <td class="KT_th"><label for="nombre_<?php echo $cnt1; ?>">
              <div align="left">Nombre:</div>
            </label></td>
            <td><div align="left">
              <input type="text" name="nombre_<?php echo $cnt1; ?>" id="nombre_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsusuarios['nombre']); ?>" size="32" maxlength="255" />
              <?php echo $tNGs->displayFieldHint("nombre");?> <?php echo $tNGs->displayFieldError("usuarios", "nombre", $cnt1); ?> </div></td>
          </tr>
          <tr>
            <td class="KT_th"><label for="telefono_<?php echo $cnt1; ?>">
              <div align="left">Telefono:</div>
            </label></td>
            <td><div align="left">
              <input type="text" name="telefono_<?php echo $cnt1; ?>" id="telefono_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsusuarios['telefono']); ?>" size="32" maxlength="255" />
              <?php echo $tNGs->displayFieldHint("telefono");?> <?php echo $tNGs->displayFieldError("usuarios", "telefono", $cnt1); ?> </div></td>
          </tr>
          <tr>
            <td class="KT_th"><label for="celular_<?php echo $cnt1; ?>">
              <div align="left">Celular:</div>
            </label></td>
            <td><div align="left">
              <input type="text" name="celular_<?php echo $cnt1; ?>" id="celular_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsusuarios['celular']); ?>" size="32" maxlength="255" />
              <?php echo $tNGs->displayFieldHint("celular");?> <?php echo $tNGs->displayFieldError("usuarios", "celular", $cnt1); ?> </div></td>
          </tr>
          <tr>
            <td class="KT_th"><label for="correo_<?php echo $cnt1; ?>">
              <div align="left">Correo:</div>
            </label></td>
            <td><div align="left">
              <input type="text" name="correo_<?php echo $cnt1; ?>" id="correo_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsusuarios['correo']); ?>" size="32" maxlength="255" />
              <?php echo $tNGs->displayFieldHint("correo");?> <?php echo $tNGs->displayFieldError("usuarios", "correo", $cnt1); ?> </div></td>
          </tr>
          <tr>
            <td class="KT_th"><label for="direccion_<?php echo $cnt1; ?>">
              <div align="left">Direccion:</div>
            </label></td>
            <td><div align="left">
              <input type="text" name="direccion_<?php echo $cnt1; ?>" id="direccion_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsusuarios['direccion']); ?>" size="32" maxlength="255" />
              <?php echo $tNGs->displayFieldHint("direccion");?> <?php echo $tNGs->displayFieldError("usuarios", "direccion", $cnt1); ?> </div></td>
          </tr>
          <tr>
            <td class="KT_th"><label for="usuario_<?php echo $cnt1; ?>">
              <div align="left">Usuario:</div>
            </label></td>
            <td><div align="left">
              <input type="text" name="usuario_<?php echo $cnt1; ?>" id="usuario_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsusuarios['usuario']); ?>" size="32" maxlength="255" />
              <?php echo $tNGs->displayFieldHint("usuario");?> <?php echo $tNGs->displayFieldError("usuarios", "usuario", $cnt1); ?> </div></td>
          </tr>
          <tr>
            <td class="KT_th"><label for="password_<?php echo $cnt1; ?>">
              <div align="left">Password:</div>
            </label></td>
            <td><div align="left">
              <input type="password" name="password_<?php echo $cnt1; ?>" id="password_<?php echo $cnt1; ?>" value="" size="32" maxlength="255" />
              <?php echo $tNGs->displayFieldHint("password");?> <?php echo $tNGs->displayFieldError("usuarios", "password", $cnt1); ?> </div></td>
          </tr>
          <tr>
            <td class="KT_th"><label for="re_password_<?php echo $cnt1; ?>">
              <div align="left">Re-type
                Password:</div>
            </label></td>
            <td><div align="left">
              <input type="password" name="re_password_<?php echo $cnt1; ?>" id="re_password_<?php echo $cnt1; ?>" value="" size="32" maxlength="255" />
            </div></td>
          </tr>
          <tr>
            <td class="KT_th"><label for="nivel_<?php echo $cnt1; ?>">
              <div align="left">Nivel:</div>
            </label></td>
            <td><div align="left">
              <select name="nivel_<?php echo $cnt1; ?>" id="nivel_<?php echo $cnt1; ?>">
              <?php if ($_SESSION['kt_login_level']==0){ ?>
                <option value="0" <?php if (!(strcmp(0, KT_escapeAttribute($row_rsusuarios['nivel'])))) {echo "selected=\"selected\"";} ?>>Administrador</option>
              <?php  }?>
              <?php if ($_SESSION['kt_login_level']==0){ ?>
                <option value="1" <?php if (!(strcmp(1, KT_escapeAttribute($row_rsusuarios['nivel'])))) {echo "selected=\"selected\"";} ?>>Turismo</option>
              <?php  }?> 
              <?php if ($_SESSION['kt_login_level']==0){ ?>               
                <option value="2" <?php if (!(strcmp(2, KT_escapeAttribute($row_rsusuarios['nivel'])))) {echo "selected=\"selected\"";} ?>>Clasificados</option>
              <?php  }?>  
                             
                <option value="3" <?php if (!(strcmp(3, KT_escapeAttribute($row_rsusuarios['nivel'])))) {echo "selected=\"selected\"";} ?>>Usuario</option>
              <?php if ($_SESSION['kt_login_level']==0){ ?>   
                <option value="4" <?php if (!(strcmp(4, KT_escapeAttribute($row_rsusuarios['nivel'])))) {echo "selected=\"selected\"";} ?>>Elecciones</option>
                <option value="5" <?php if (!(strcmp(5, KT_escapeAttribute($row_rsusuarios['nivel'])))) {echo "selected=\"selected\"";} ?>>Eventos</option>                
              <?php  }?>  
              <?php if ($_SESSION['kt_login_level']==0){ ?>   
                <option value="6" <?php if (!(strcmp(6, KT_escapeAttribute($row_rsusuarios['nivel'])))) {echo "selected=\"selected\"";} ?>>Convenios</option>             
              <?php  }?>    
              <?php if ($_SESSION['kt_login_level']==0){ ?>   
                <option value="7" <?php if (!(strcmp(7, KT_escapeAttribute($row_rsusuarios['nivel'])))) {echo "selected=\"selected\"";} ?>>Contactos</option>             
              <?php  }?>                              
                </select>
              <?php echo $tNGs->displayFieldError("usuarios", "nivel", $cnt1); ?> </div></td>
          </tr>
          <tr>
            <td class="KT_th"><label for="activo_<?php echo $cnt1; ?>">
              <div align="left">Activo:</div>
            </label></td>
            <td><div align="left">
              <input  <?php if (!(strcmp(KT_escapeAttribute($row_rsusuarios['activo']),"1"))) {echo "checked";} ?> type="checkbox" name="activo_<?php echo $cnt1; ?>" id="activo_<?php echo $cnt1; ?>" value="1" />
              <?php echo $tNGs->displayFieldError("usuarios", "activo", $cnt1); ?> </div></td>
          </tr>
        </table>
        <input type="hidden" name="kt_pk_usuarios_<?php echo $cnt1; ?>" class="id_field" value="<?php echo KT_escapeAttribute($row_rsusuarios['kt_pk_usuarios']); ?>" />
        <?php } while ($row_rsusuarios = mysql_fetch_assoc($rsusuarios)); ?>
      <div class="KT_bottombuttons">
        <div>
          <?php 
      // Show IF Conditional region1
      if (@$_GET['id_Usuario'] == "") {
      ?>
            <input type="submit" name="KT_Insert1" id="KT_Insert1" value="<?php echo NXT_getResource("Insert_FB"); ?>" />
            <?php 
      // else Conditional region1
      } else { ?>
            <div class="KT_operations">
              <input type="submit" name="KT_Insert1" value="<?php echo NXT_getResource("Insert as new_FB"); ?>" onclick="nxt_form_insertasnew(this, 'id_Usuario')" />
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
</body>
</html>
<?php
mysql_free_result($rsZonas);
?>
