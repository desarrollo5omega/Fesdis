<?php require_once('../../Connections/conexion_BBVA.php');
error_reporting(E_ERROR | E_PARSE); ?>
<?php
// Load the common classes
require_once('../../includes/common/KT_common.php');

// Load the required classes
require_once('../../includes/tfi/TFI.php');
require_once('../../includes/tso/TSO.php');
require_once('../../includes/nav/NAV.php');

// Make unified connection variable
$conn_conexion_BBVA = new KT_connection($conexion_BBVA, $database_conexion_BBVA);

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

// Filter
$tfi_listcorreos1 = new TFI_TableFilter($conn_conexion_BBVA, "tfi_listcorreos1");
$tfi_listcorreos1->addColumn("correos.asunto", "STRING_TYPE", "asunto", "%");
$tfi_listcorreos1->addColumn("correos.correo", "STRING_TYPE", "correo", "%");
$tfi_listcorreos1->Execute();

// Sorter
$tso_listcorreos1 = new TSO_TableSorter("rscorreos1", "tso_listcorreos1");
$tso_listcorreos1->addColumn("correos.asunto");
$tso_listcorreos1->addColumn("correos.correo");
$tso_listcorreos1->setDefault("correos.asunto DESC");
$tso_listcorreos1->Execute();

// Navigation
$nav_listcorreos1 = new NAV_Regular("nav_listcorreos1", "rscorreos1", "../../", $_SERVER['PHP_SELF'], 20);

//NeXTenesio3 Special List Recordset
$maxRows_rscorreos1 = $_SESSION['max_rows_nav_listcorreos1'];
$pageNum_rscorreos1 = 0;
if (isset($_GET['pageNum_rscorreos1'])) {
  $pageNum_rscorreos1 = $_GET['pageNum_rscorreos1'];
}
$startRow_rscorreos1 = $pageNum_rscorreos1 * $maxRows_rscorreos1;

// Defining List Recordset variable
$NXTFilter_rscorreos1 = "1=1";
if (isset($_SESSION['filter_tfi_listcorreos1'])) {
  $NXTFilter_rscorreos1 = $_SESSION['filter_tfi_listcorreos1'];
}
// Defining List Recordset variable
$NXTSort_rscorreos1 = "correos.asunto DESC";
if (isset($_SESSION['sorter_tso_listcorreos1'])) {
  $NXTSort_rscorreos1 = $_SESSION['sorter_tso_listcorreos1'];
}
mysql_select_db($database_conexion_BBVA, $conexion_BBVA);

$query_rscorreos1 = "SELECT correos.asunto, correos.correo, correos.idCorreo FROM correos WHERE {$NXTFilter_rscorreos1} ORDER BY {$NXTSort_rscorreos1}";
$query_limit_rscorreos1 = sprintf("%s LIMIT %d, %d", $query_rscorreos1, $startRow_rscorreos1, $maxRows_rscorreos1);
$rscorreos1 = mysql_query($query_limit_rscorreos1, $conexion_BBVA) or die(mysql_error());
$row_rscorreos1 = mysql_fetch_assoc($rscorreos1);

if (isset($_GET['totalRows_rscorreos1'])) {
  $totalRows_rscorreos1 = $_GET['totalRows_rscorreos1'];
} else {
  $all_rscorreos1 = mysql_query($query_rscorreos1);
  $totalRows_rscorreos1 = mysql_num_rows($all_rscorreos1);
}
$totalPages_rscorreos1 = ceil($totalRows_rscorreos1/$maxRows_rscorreos1)-1;
//End NeXTenesio3 Special List Recordset

$nav_listcorreos1->checkBoundries();
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin t&iacute;tulo</title>
<link href="../../includes/skins/mxkollection3.css" rel="stylesheet" type="text/css" media="all" />
<script src="../../includes/common/js/base.js" type="text/javascript"></script>
<script src="../../includes/common/js/utility.js" type="text/javascript"></script>
<script src="../../includes/skins/style.js" type="text/javascript"></script>
<script src="../../includes/nxt/scripts/list.js" type="text/javascript"></script>
<script src="../../includes/nxt/scripts/list.js.php" type="text/javascript"></script>
<script type="text/javascript">
$NXT_LIST_SETTINGS = {
  duplicate_buttons: true,
  duplicate_navigation: true,
  row_effects: true,
  show_as_buttons: true,
  record_counter: true
}
</script>
<style type="text/css">
  /* Dynamic List row settings */
  .KT_col_asunto {width:140px; overflow:hidden;}
  .KT_col_correo {width:140px; overflow:hidden;}
</style>
</head>

<body>
<div class="KT_tng" id="listcorreos1">
  <h1> Correos
    <?php
  $nav_listcorreos1->Prepare();
  require("../../includes/nav/NAV_Text_Statistics.inc.php");
?>
  </h1>
  <div class="KT_tnglist">
    <form action="<?php echo KT_escapeAttribute(KT_getFullUri()); ?>" method="post" id="form1">
      <div class="KT_options"> <a href="<?php echo $nav_listcorreos1->getShowAllLink(); ?>"><?php echo NXT_getResource("Show"); ?>
        <?php 
  // Show IF Conditional region1
  if (@$_GET['show_all_nav_listcorreos1'] == 1) {
?>
          <?php echo $_SESSION['default_max_rows_nav_listcorreos1']; ?>
          <?php 
  // else Conditional region1
  } else { ?>
          <?php echo NXT_getResource("all"); ?>
          <?php } 
  // endif Conditional region1
?>
            <?php echo NXT_getResource("records"); ?></a> &nbsp;
        &nbsp;
                <?php 
  // Show IF Conditional region2
  if (@$_SESSION['has_filter_tfi_listcorreos1'] == 1) {
?>
                  <a href="<?php echo $tfi_listcorreos1->getResetFilterLink(); ?>"><?php echo NXT_getResource("Reset filter"); ?></a>
                  <?php 
  // else Conditional region2
  } else { ?>
                  <a href="<?php echo $tfi_listcorreos1->getShowFilterLink(); ?>"><?php echo NXT_getResource("Show filter"); ?></a>
                  <?php } 
  // endif Conditional region2
?>
      </div>
      <table cellpadding="2" cellspacing="0" class="KT_tngtable">
        <thead>
          <tr class="KT_row_order">
            <th> <input type="checkbox" name="KT_selAll" id="KT_selAll"/>
            </th>
            <th id="asunto" class="KT_sorter KT_col_asunto <?php echo $tso_listcorreos1->getSortIcon('correos.asunto'); ?>"> <a href="<?php echo $tso_listcorreos1->getSortLink('correos.asunto'); ?>">Asunto</a> </th>
            <th id="correo" class="KT_sorter KT_col_correo <?php echo $tso_listcorreos1->getSortIcon('correos.correo'); ?>"> <a href="<?php echo $tso_listcorreos1->getSortLink('correos.correo'); ?>">Correo</a> </th>
            <th>&nbsp;</th>
          </tr>
          <?php 
  // Show IF Conditional region3
  if (@$_SESSION['has_filter_tfi_listcorreos1'] == 1) {
?>
            <tr class="KT_row_filter">
              <td>&nbsp;</td>
              <td><select name="tfi_listcorreos1_asunto" id="tfi_listcorreos1_asunto">
                  <option value="Felicitaciones" <?php if (!(strcmp("Felicitaciones", KT_escapeAttribute($row_rscorreos['asunto'])))) {echo "selected=\"selected\"";} ?>>Felicitaciones</option>
                  <option value="Quejas" <?php if (!(strcmp("Quejas", KT_escapeAttribute($row_rscorreos['asunto'])))) {echo "selected=\"selected\"";} ?>>Quejas
                  y Reclamos</option>
                  <option value="Informacion" <?php if (!(strcmp("Informacion", KT_escapeAttribute($row_rscorreos['asunto'])))) {echo "selected=\"selected\"";} ?>>Informacion</option>
                  <option value="Otros" <?php if (!(strcmp("Otros", KT_escapeAttribute($row_rscorreos['asunto'])))) {echo "selected=\"selected\"";} ?>>Otros
                  Conceptos</option>
              </select>
              </td>
              <td><input type="text" name="tfi_listcorreos1_correo" id="tfi_listcorreos1_correo" value="<?php echo KT_escapeAttribute(@$_SESSION['tfi_listcorreos1_correo']); ?>" size="20" maxlength="255" /></td>
              <td><input type="submit" name="tfi_listcorreos1" value="<?php echo NXT_getResource("Filter"); ?>" /></td>
            </tr>
            <?php } 
  // endif Conditional region3
?>
        </thead>
        <tbody>
          <?php if ($totalRows_rscorreos1 == 0) { // Show if recordset empty ?>
            <tr>
              <td colspan="4"><?php echo NXT_getResource("The table is empty or the filter you've selected is too restrictive."); ?></td>
            </tr>
            <?php } // Show if recordset empty ?>
          <?php if ($totalRows_rscorreos1 > 0) { // Show if recordset not empty ?>
            <?php do { ?>
              <tr class="<?php echo @$cnt1++%2==0 ? "" : "KT_even"; ?>">
                <td><input type="checkbox" name="kt_pk_correos" class="id_checkbox" value="<?php echo $row_rscorreos1['idCorreo']; ?>" />
                    <input type="hidden" name="idCorreo" class="id_field" value="<?php echo $row_rscorreos1['idCorreo']; ?>" />
                </td>
                <td><div class="KT_col_asunto"><?php echo KT_FormatForList($row_rscorreos1['asunto'], 20); ?></div></td>
                <td><div class="KT_col_correo"><?php echo KT_FormatForList($row_rscorreos1['correo'], 20); ?></div></td>
                <td><a class="KT_edit_link" href="../pp.php?mod=crearCorreo&amp;idCorreo=<?php echo $row_rscorreos1['idCorreo']; ?>&amp;KT_back=1"><?php echo NXT_getResource("edit_one"); ?></a> <a class="KT_delete_link" href="#delete"><?php echo NXT_getResource("delete_one"); ?></a> </td>
              </tr>
              <?php } while ($row_rscorreos1 = mysql_fetch_assoc($rscorreos1)); ?>
            <?php } // Show if recordset not empty ?>
        </tbody>
      </table>
      <div class="KT_bottomnav">
        <div>
          <?php
            $nav_listcorreos1->Prepare();
            require("../../includes/nav/NAV_Text_Navigation.inc.php");
          ?>
        </div>
      </div>
      <div class="KT_bottombuttons">
        <div class="KT_operations"> <a class="KT_edit_op_link" href="#" onclick="nxt_list_edit_link_form(this); return false;"><?php echo NXT_getResource("edit_all"); ?></a> <a class="KT_delete_op_link" href="#" onclick="nxt_list_delete_link_form(this); return false;"><?php echo NXT_getResource("delete_all"); ?></a> </div>
<span>&nbsp;</span>
        <select name="no_new" id="no_new">
          <option value="1">1</option>
          <option value="3">3</option>
          <option value="6">6</option>
        </select>
        <a class="KT_additem_op_link" href="../pp.php?mod=crearCorreo&amp;KT_back=1" onclick="return nxt_list_additem(this)"><?php echo NXT_getResource("add new"); ?></a> </div>
    </form>
  </div>
  <br class="clearfixplain" />
</div>
<p>&nbsp;</p>
</body>
</html>
<?php
mysql_free_result($rscorreos1);
?>
