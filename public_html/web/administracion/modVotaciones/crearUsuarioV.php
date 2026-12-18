<?php require_once('../../Connections/eleccionesBBVA.php'); ?>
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
$conn_eleccionesBBVA = new KT_connection($eleccionesBBVA, $database_eleccionesBBVA);

// Start trigger
$formValidation = new tNG_FormValidation();
$tNGs->prepareValidation($formValidation);
// End trigger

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

mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsZonas = "SELECT * FROM zonas ORDER BY zona ASC";
$rsZonas = mysql_query($query_rsZonas, $eleccionesBBVA) or die(mysql_error());
$row_rsZonas = mysql_fetch_assoc($rsZonas);
$totalRows_rsZonas = mysql_num_rows($rsZonas);

// Make an insert transaction instance
$ins_usuarios_elecciones = new tNG_multipleInsert($conn_eleccionesBBVA);
$tNGs->addTransaction($ins_usuarios_elecciones);
// Register triggers
$ins_usuarios_elecciones->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Insert1");
$ins_usuarios_elecciones->registerTrigger("BEFORE", "Trigger_Default_FormValidation", 10, $formValidation);
$ins_usuarios_elecciones->registerTrigger("END", "Trigger_Default_Redirect", 99, "../../includes/nxt/back.php");
// Add columns
$ins_usuarios_elecciones->setTable("usuarios_elecciones");
$ins_usuarios_elecciones->addColumn("cedula", "STRING_TYPE", "VALUE", "");
$ins_usuarios_elecciones->addColumn("zona", "NUMERIC_TYPE", "POST", "zona");
$ins_usuarios_elecciones->setPrimaryKey("id", "NUMERIC_TYPE");

// Make an update transaction instance
$upd_usuarios_elecciones = new tNG_multipleUpdate($conn_eleccionesBBVA);
$tNGs->addTransaction($upd_usuarios_elecciones);
// Register triggers
$upd_usuarios_elecciones->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Update1");
$upd_usuarios_elecciones->registerTrigger("BEFORE", "Trigger_Default_FormValidation", 10, $formValidation);
$upd_usuarios_elecciones->registerTrigger("END", "Trigger_Default_Redirect", 99, "../../includes/nxt/back.php");
// Add columns
$upd_usuarios_elecciones->setTable("usuarios_elecciones");
$upd_usuarios_elecciones->addColumn("cedula", "STRING_TYPE", "CURRVAL", "");
$upd_usuarios_elecciones->addColumn("zona", "NUMERIC_TYPE", "POST", "zona");
$upd_usuarios_elecciones->setPrimaryKey("id", "NUMERIC_TYPE", "GET", "id");

// Make an instance of the transaction object
$del_usuarios_elecciones = new tNG_multipleDelete($conn_eleccionesBBVA);
$tNGs->addTransaction($del_usuarios_elecciones);
// Register triggers
$del_usuarios_elecciones->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Delete1");
$del_usuarios_elecciones->registerTrigger("END", "Trigger_Default_Redirect", 99, "../../includes/nxt/back.php");
// Add columns
$del_usuarios_elecciones->setTable("usuarios_elecciones");
$del_usuarios_elecciones->setPrimaryKey("id", "NUMERIC_TYPE", "GET", "id");

// Execute all the registered transactions
$tNGs->executeTransactions();

// Get the transaction recordset
$rsusuarios_elecciones = $tNGs->getRecordset("usuarios_elecciones");
$row_rsusuarios_elecciones = mysql_fetch_assoc($rsusuarios_elecciones);
$totalRows_rsusuarios_elecciones = mysql_num_rows($rsusuarios_elecciones);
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
<p>&nbsp;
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
    Usuarios_elecciones </h1>
  <div class="KT_tngform">
    <form method="post" id="form1" action="<?php echo KT_escapeAttribute(KT_getFullUri()); ?>">
      <?php $cnt1 = 0; ?>
      <?php do { ?>
        <?php $cnt1++; ?>
        <?php 
// Show IF Conditional region1 
if (@$totalRows_rsusuarios_elecciones > 1) {
?>
          <h2><?php echo NXT_getResource("Record_FH"); ?> <?php echo $cnt1; ?></h2>
          <?php } 
// endif Conditional region1
?>
        <table cellpadding="2" cellspacing="0" class="KT_tngtable">
          <tr>
            <td class="KT_th">Cedula:</td>
            <td><?php echo KT_escapeAttribute($row_rsusuarios_elecciones['cedula']); ?></td>
          </tr>
          <tr>
            <td class="KT_th"><label for="zona_<?php echo $cnt1; ?>">Zona:</label></td>
            <td><select name="zona_<?php echo $cnt1; ?>" id="zona_<?php echo $cnt1; ?>">
              <option value=""><?php echo NXT_getResource("Select one..."); ?></option>
              <?php 
do {  
?>
              <option value="<?php echo $row_rsZonas['id']?>"<?php if (!(strcmp($row_rsZonas['id'], $row_rsusuarios_elecciones['zona']))) {echo "SELECTED";} ?>><?php echo $row_rsZonas['zona']?></option>
              <?php
} while ($row_rsZonas = mysql_fetch_assoc($rsZonas));
  $rows = mysql_num_rows($rsZonas);
  if($rows > 0) {
      mysql_data_seek($rsZonas, 0);
	  $row_rsZonas = mysql_fetch_assoc($rsZonas);
  }
?>
            </select>
                <?php echo $tNGs->displayFieldError("usuarios_elecciones", "zona", $cnt1); ?> </td>
          </tr>
        </table>
        <input type="hidden" name="kt_pk_usuarios_elecciones_<?php echo $cnt1; ?>" class="id_field" value="<?php echo KT_escapeAttribute($row_rsusuarios_elecciones['kt_pk_usuarios_elecciones']); ?>" />
        <?php } while ($row_rsusuarios_elecciones = mysql_fetch_assoc($rsusuarios_elecciones)); ?>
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
</p>
</body>
</html>
<?php
mysql_free_result($rsZonas);
?>
