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
$query_rsBanner1 = "SELECT * FROM banners ORDER BY titulo ASC";
$rsBanner1 = mysql_query($query_rsBanner1, $conexion_BBVA) or die(mysql_error());
$row_rsBanner1 = mysql_fetch_assoc($rsBanner1);
$totalRows_rsBanner1 = mysql_num_rows($rsBanner1);

mysql_select_db($database_conexion_BBVA, $conexion_BBVA);
$query_rsBanner2 = "SELECT * FROM banners ORDER BY titulo ASC";
$rsBanner2 = mysql_query($query_rsBanner2, $conexion_BBVA) or die(mysql_error());
$row_rsBanner2 = mysql_fetch_assoc($rsBanner2);
$totalRows_rsBanner2 = mysql_num_rows($rsBanner2);

// Make an insert transaction instance
$ins_config = new tNG_multipleInsert($conn_conexion_BBVA);
$tNGs->addTransaction($ins_config);
// Register triggers
$ins_config->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Insert1");
$ins_config->registerTrigger("BEFORE", "Trigger_Default_FormValidation", 10, $formValidation);
$ins_config->registerTrigger("END", "Trigger_Default_Redirect", 99, "../../includes/nxt/back.php");
// Add columns
$ins_config->setTable("config");
$ins_config->addColumn("banner", "NUMERIC_TYPE", "POST", "banner");
$ins_config->addColumn("banner_interna", "NUMERIC_TYPE", "POST", "banner_interna");
$ins_config->addColumn("home1", "STRING_TYPE", "POST", "home1");
$ins_config->addColumn("home2", "STRING_TYPE", "POST", "home2");
$ins_config->addColumn("home3", "STRING_TYPE", "POST", "home3");
$ins_config->setPrimaryKey("id", "NUMERIC_TYPE");

// Make an update transaction instance
$upd_config = new tNG_multipleUpdate($conn_conexion_BBVA);
$tNGs->addTransaction($upd_config);
// Register triggers
$upd_config->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Update1");
$upd_config->registerTrigger("BEFORE", "Trigger_Default_FormValidation", 10, $formValidation);
$upd_config->registerTrigger("END", "Trigger_Default_Redirect", 99, "../../includes/nxt/back.php");
// Add columns
$upd_config->setTable("config");
$upd_config->addColumn("banner", "NUMERIC_TYPE", "POST", "banner");
$upd_config->addColumn("banner_interna", "NUMERIC_TYPE", "POST", "banner_interna");
$upd_config->addColumn("home1", "STRING_TYPE", "POST", "home1");
$upd_config->addColumn("home2", "STRING_TYPE", "POST", "home2");
$upd_config->addColumn("home3", "STRING_TYPE", "POST", "home3");
$upd_config->setPrimaryKey("id", "NUMERIC_TYPE", "GET", "id");

// Make an instance of the transaction object
$del_config = new tNG_multipleDelete($conn_conexion_BBVA);
$tNGs->addTransaction($del_config);
// Register triggers
$del_config->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Delete1");
$del_config->registerTrigger("END", "Trigger_Default_Redirect", 99, "../../includes/nxt/back.php");
// Add columns
$del_config->setTable("config");
$del_config->setPrimaryKey("id", "NUMERIC_TYPE", "GET", "id");

// Execute all the registered transactions
$tNGs->executeTransactions();

// Get the transaction recordset
$rsconfig = $tNGs->getRecordset("config");
$row_rsconfig = mysql_fetch_assoc($rsconfig);
$totalRows_rsconfig = mysql_num_rows($rsconfig);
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
    Config </h1>
  <div class="KT_tngform">
    <form method="post" id="form1" action="<?php echo KT_escapeAttribute(KT_getFullUri()); ?>">
      <?php $cnt1 = 0; ?>
      <?php do { ?>
        <?php $cnt1++; ?>
        <?php 
// Show IF Conditional region1 
if (@$totalRows_rsconfig > 1) {
?>
          <h2><?php echo NXT_getResource("Record_FH"); ?> <?php echo $cnt1; ?></h2>
          <?php } 
// endif Conditional region1
?>
        <table cellpadding="2" cellspacing="0" class="KT_tngtable">
          <tr>
            <td class="KT_th"><label for="banner_<?php echo $cnt1; ?>">Banner Home:</label></td>
            <td><select name="banner_<?php echo $cnt1; ?>" id="banner_<?php echo $cnt1; ?>">
                <option value=""><?php echo NXT_getResource("Select one..."); ?></option>
                <?php 
do {  
?>
                <option value="<?php echo $row_rsBanner1['id']?>"<?php if (!(strcmp($row_rsBanner1['id'], $row_rsconfig['banner']))) {echo "SELECTED";} ?>><?php echo $row_rsBanner1['titulo']?></option>
                <?php
} while ($row_rsBanner1 = mysql_fetch_assoc($rsBanner1));
  $rows = mysql_num_rows($rsBanner1);
  if($rows > 0) {
      mysql_data_seek($rsBanner1, 0);
	  $row_rsBanner1 = mysql_fetch_assoc($rsBanner1);
  }
?>
              </select>
                <?php echo $tNGs->displayFieldError("config", "banner", $cnt1); ?> </td>
          </tr>
          <tr>
            <td class="KT_th"><label for="banner_interna_<?php echo $cnt1; ?>">Banner Interna:</label></td>
            <td><select name="banner_interna_<?php echo $cnt1; ?>" id="banner_interna_<?php echo $cnt1; ?>">
                <option value=""><?php echo NXT_getResource("Select one..."); ?></option>
                <?php 
do {  
?>
                <option value="<?php echo $row_rsBanner2['id']?>"<?php if (!(strcmp($row_rsBanner2['id'], $row_rsconfig['banner_interna']))) {echo "SELECTED";} ?>><?php echo $row_rsBanner2['titulo']?></option>
                <?php
} while ($row_rsBanner2 = mysql_fetch_assoc($rsBanner2));
  $rows = mysql_num_rows($rsBanner2);
  if($rows > 0) {
      mysql_data_seek($rsBanner2, 0);
	  $row_rsBanner2 = mysql_fetch_assoc($rsBanner2);
  }
?>
              </select>
                <?php echo $tNGs->displayFieldError("config", "banner_interna", $cnt1); ?> </td>
          </tr>
          <tr>
            <td class="KT_th"><label for="home1_<?php echo $cnt1; ?>">Home1:</label></td>
            <td><select name="home1_<?php echo $cnt1; ?>" id="home1_<?php echo $cnt1; ?>">
                <option value=""><?php echo NXT_getResource("Select one..."); ?></option>
                <?php 
do {  
?>
                <option value="<?php echo $row_rsBanner1['id']?>"<?php if (!(strcmp($row_rsBanner1['id'], $row_rsconfig['home1']))) {echo "SELECTED";} ?>><?php echo $row_rsBanner1['titulo']?></option>
                <?php
} while ($row_rsBanner1 = mysql_fetch_assoc($rsBanner1));
  $rows = mysql_num_rows($rsBanner1);
  if($rows > 0) {
      mysql_data_seek($rsBanner1, 0);
	  $row_rsBanner1 = mysql_fetch_assoc($rsBanner1);
  }
?>
              </select>
                <?php echo $tNGs->displayFieldError("config", "home1", $cnt1); ?> </td>
          </tr>
          <tr>
            <td class="KT_th"><label for="home2_<?php echo $cnt1; ?>">Home2:</label></td>
            <td><select name="home2_<?php echo $cnt1; ?>" id="home2_<?php echo $cnt1; ?>">
                <option value=""><?php echo NXT_getResource("Select one..."); ?></option>
                <?php 
do {  
?>
                <option value="<?php echo $row_rsBanner1['id']?>"<?php if (!(strcmp($row_rsBanner1['id'], $row_rsconfig['home2']))) {echo "SELECTED";} ?>><?php echo $row_rsBanner1['titulo']?></option>
                <?php
} while ($row_rsBanner1 = mysql_fetch_assoc($rsBanner1));
  $rows = mysql_num_rows($rsBanner1);
  if($rows > 0) {
      mysql_data_seek($rsBanner1, 0);
	  $row_rsBanner1 = mysql_fetch_assoc($rsBanner1);
  }
?>
              </select>
                <?php echo $tNGs->displayFieldError("config", "home2", $cnt1); ?> </td>
          </tr>
          <tr>
            <td class="KT_th"><label for="home3_<?php echo $cnt1; ?>">Home3:</label></td>
            <td><select name="home3_<?php echo $cnt1; ?>" id="home3_<?php echo $cnt1; ?>">
                <option value=""><?php echo NXT_getResource("Select one..."); ?></option>
                <?php 
do {  
?>
                <option value="<?php echo $row_rsBanner1['id']?>"<?php if (!(strcmp($row_rsBanner1['id'], $row_rsconfig['home3']))) {echo "SELECTED";} ?>><?php echo $row_rsBanner1['titulo']?></option>
                <?php
} while ($row_rsBanner1 = mysql_fetch_assoc($rsBanner1));
  $rows = mysql_num_rows($rsBanner1);
  if($rows > 0) {
      mysql_data_seek($rsBanner1, 0);
	  $row_rsBanner1 = mysql_fetch_assoc($rsBanner1);
  }
?>
              </select>
                <?php echo $tNGs->displayFieldError("config", "home3", $cnt1); ?> </td>
          </tr>
        </table>
        <input type="hidden" name="kt_pk_config_<?php echo $cnt1; ?>" class="id_field" value="<?php echo KT_escapeAttribute($row_rsconfig['kt_pk_config']); ?>" />
        <?php } while ($row_rsconfig = mysql_fetch_assoc($rsconfig)); ?>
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
<p>Posiciones Home<br />
<img src="../../swfobject/posicion.jpg" width="691" height="282" /></p>
</body>
</html>
<?php
mysql_free_result($rsBanner1);

mysql_free_result($rsBanner2);
?>
