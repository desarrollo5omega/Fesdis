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
$formValidation->addField("numero", true, "numeric", "", "", "", "");
$formValidation->addField("nombre", true, "text", "", "", "", "");
$formValidation->addField("zona", true, "numeric", "", "", "", "");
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
$query_rsZona = "SELECT * FROM zonas ORDER BY zona ASC";
$rsZona = mysql_query($query_rsZona, $eleccionesBBVA) or die(mysql_error());
$row_rsZona = mysql_fetch_assoc($rsZona);
$totalRows_rsZona = mysql_num_rows($rsZona);

// Make an insert transaction instance
$ins_candidatos = new tNG_multipleInsert($conn_eleccionesBBVA);
$tNGs->addTransaction($ins_candidatos);
// Register triggers
$ins_candidatos->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Insert1");
$ins_candidatos->registerTrigger("BEFORE", "Trigger_Default_FormValidation", 10, $formValidation);
$ins_candidatos->registerTrigger("END", "Trigger_Default_Redirect", 99, "../../includes/nxt/back.php");
// Add columns
$ins_candidatos->setTable("candidatos");
$ins_candidatos->addColumn("zona", "NUMERIC_TYPE", "POST", "zona");
$ins_candidatos->addColumn("lista", "STRING_TYPE", "POST", "lista");
$ins_candidatos->addColumn("numero", "NUMERIC_TYPE", "POST", "numero");
$ins_candidatos->addColumn("nombre", "STRING_TYPE", "POST", "nombre");
$ins_candidatos->addColumn("suplente", "STRING_TYPE", "POST", "suplente");
$ins_candidatos->setPrimaryKey("id", "NUMERIC_TYPE");

// Make an update transaction instance
$upd_candidatos = new tNG_multipleUpdate($conn_eleccionesBBVA);
$tNGs->addTransaction($upd_candidatos);
// Register triggers
$upd_candidatos->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Update1");
$upd_candidatos->registerTrigger("BEFORE", "Trigger_Default_FormValidation", 10, $formValidation);
$upd_candidatos->registerTrigger("END", "Trigger_Default_Redirect", 99, "../../includes/nxt/back.php");
// Add columns
$upd_candidatos->setTable("candidatos");
$upd_candidatos->addColumn("zona", "NUMERIC_TYPE", "POST", "zona");
$upd_candidatos->addColumn("lista", "NUMERIC_TYPE", "POST", "lista");
$upd_candidatos->addColumn("numero", "NUMERIC_TYPE", "POST", "numero");
$upd_candidatos->addColumn("nombre", "STRING_TYPE", "POST", "nombre");
$upd_candidatos->addColumn("suplente", "STRING_TYPE", "POST", "suplente");
$upd_candidatos->setPrimaryKey("id", "NUMERIC_TYPE", "GET", "id");

// Make an instance of the transaction object
$del_candidatos = new tNG_multipleDelete($conn_eleccionesBBVA);
$tNGs->addTransaction($del_candidatos);
// Register triggers
$del_candidatos->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Delete1");
$del_candidatos->registerTrigger("END", "Trigger_Default_Redirect", 99, "../../includes/nxt/back.php");
// Add columns
$del_candidatos->setTable("candidatos");
$del_candidatos->setPrimaryKey("id", "NUMERIC_TYPE", "GET", "id");

// Execute all the registered transactions
$tNGs->executeTransactions();

// Get the transaction recordset
$rscandidatos = $tNGs->getRecordset("candidatos");
$row_rscandidatos = mysql_fetch_assoc($rscandidatos);
$totalRows_rscandidatos = mysql_num_rows($rscandidatos);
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
    Candidatos </h1>
  <div class="KT_tngform">
    <form method="post" id="form1" action="<?php echo KT_escapeAttribute(KT_getFullUri()); ?>">
      <?php $cnt1 = 0; ?>
      <?php do { ?>
        <?php $cnt1++; ?>
        <?php 
// Show IF Conditional region1 
if (@$totalRows_rscandidatos > 1) {
?>
          <h2><?php echo NXT_getResource("Record_FH"); ?> <?php echo $cnt1; ?></h2>
          <?php } 
// endif Conditional region1
?>
        <table cellpadding="2" cellspacing="0" class="KT_tngtable">
          <tr>
            <td class="KT_th"><label for="zona_<?php echo $cnt1; ?>">Zona:</label></td>
            <td><select name="zona_<?php echo $cnt1; ?>" id="zona_<?php echo $cnt1; ?>">
                <option value=""><?php echo NXT_getResource("Select one..."); ?></option>
                <?php 
do {  
?>
                <option value="<?php echo $row_rsZona['id']?>"<?php if (!(strcmp($row_rsZona['id'], $row_rscandidatos['zona']))) {echo "SELECTED";} ?>><?php echo $row_rsZona['zona']?></option>
                <?php
} while ($row_rsZona = mysql_fetch_assoc($rsZona));
  $rows = mysql_num_rows($rsZona);
  if($rows > 0) {
      mysql_data_seek($rsZona, 0);
	  $row_rsZona = mysql_fetch_assoc($rsZona);
  }
?>
              </select>
                <?php echo $tNGs->displayFieldError("candidatos", "zona", $cnt1); ?> </td>
          </tr>
          <tr style="display:none;">
            <td class="KT_th"><label for="lista_<?php echo $cnt1; ?>">Lista:</label></td>
            <td><input type="text" name="lista_<?php echo $cnt1; ?>" id="lista_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rscandidatos['lista']); ?>" size="7" />
                <?php echo $tNGs->displayFieldHint("lista");?> <?php echo $tNGs->displayFieldError("candidatos", "lista", $cnt1); ?> </td>
          </tr>
          <tr>
            <td class="KT_th"><label for="numero_<?php echo $cnt1; ?>">N&uacute;mero:</label></td>
            <td><input type="text" name="numero_<?php echo $cnt1; ?>" id="numero_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rscandidatos['numero']); ?>" size="7" />
                <?php echo $tNGs->displayFieldHint("numero");?> <?php echo $tNGs->displayFieldError("candidatos", "numero", $cnt1); ?> </td>
          </tr>
          <tr>
            <td class="KT_th"><label for="nombre_<?php echo $cnt1; ?>">Candidato:</label></td>
            <td><input type="text" name="nombre_<?php echo $cnt1; ?>" id="nombre_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rscandidatos['nombre']); ?>" size="32" maxlength="200" />
                <?php echo $tNGs->displayFieldHint("nombre");?> <?php echo $tNGs->displayFieldError("candidatos", "nombre", $cnt1); ?> </td>
          </tr>
          <tr style="display:none;">
            <td class="KT_th"><label for="suplente_<?php echo $cnt1; ?>">Suplente:</label></td>
            <td><input type="text" name="suplente_<?php echo $cnt1; ?>" id="suplente_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rscandidatos['suplente']); ?>" size="32" />
                <?php echo $tNGs->displayFieldHint("suplente");?> <?php echo $tNGs->displayFieldError("candidatos", "suplente", $cnt1); ?> </td>
          </tr>
        </table>
        <input type="hidden" name="kt_pk_candidatos_<?php echo $cnt1; ?>" class="id_field" value="<?php echo KT_escapeAttribute($row_rscandidatos['kt_pk_candidatos']); ?>" />
        <?php } while ($row_rscandidatos = mysql_fetch_assoc($rscandidatos)); ?>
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
<?php
mysql_free_result($rsZona);
?>
