<?php require_once('../../Connections/eleccionesBBVA.php'); ?>
<?php
// Load the common classes
require_once('../../includes/common/KT_common.php');

// Load the required classes
require_once('../../includes/tfi/TFI.php');
require_once('../../includes/tso/TSO.php');
require_once('../../includes/nav/NAV.php');

// Make unified connection variable
$conn_eleccionesBBVA = new KT_connection($eleccionesBBVA, $database_eleccionesBBVA);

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
$tfi_listvotacion2 = new TFI_TableFilter($conn_eleccionesBBVA, "tfi_listvotacion2");
$tfi_listvotacion2->addColumn("votacion.fecha_inicio", "DATE_TYPE", "fecha_inicio", "=");
$tfi_listvotacion2->addColumn("votacion.fecha_final", "DATE_TYPE", "fecha_final", "=");
$tfi_listvotacion2->addColumn("votacion.archivo", "FILE_TYPE", "archivo", "%");
$tfi_listvotacion2->Execute();

// Sorter
$tso_listvotacion2 = new TSO_TableSorter("rsvotacion1", "tso_listvotacion2");
$tso_listvotacion2->addColumn("votacion.fecha_inicio");
$tso_listvotacion2->addColumn("votacion.fecha_final");
$tso_listvotacion2->addColumn("votacion.archivo");
$tso_listvotacion2->setDefault("votacion.fecha_inicio");
$tso_listvotacion2->Execute();

// Navigation
$nav_listvotacion2 = new NAV_Regular("nav_listvotacion2", "rsvotacion1", "../../", $_SERVER['PHP_SELF'], 20);

//NeXTenesio3 Special List Recordset
$maxRows_rsvotacion1 = $_SESSION['max_rows_nav_listvotacion2'];
$pageNum_rsvotacion1 = 0;
if (isset($_GET['pageNum_rsvotacion1'])) {
  $pageNum_rsvotacion1 = $_GET['pageNum_rsvotacion1'];
}
$startRow_rsvotacion1 = $pageNum_rsvotacion1 * $maxRows_rsvotacion1;

// Defining List Recordset variable
$NXTFilter_rsvotacion1 = "1=1";
if (isset($_SESSION['filter_tfi_listvotacion2'])) {
  $NXTFilter_rsvotacion1 = $_SESSION['filter_tfi_listvotacion2'];
}
// Defining List Recordset variable
$NXTSort_rsvotacion1 = "votacion.fecha_inicio";
if (isset($_SESSION['sorter_tso_listvotacion2'])) {
  $NXTSort_rsvotacion1 = $_SESSION['sorter_tso_listvotacion2'];
}
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);

$query_rsvotacion1 = "SELECT votacion.fecha_inicio, votacion.fecha_final, votacion.archivo, votacion.id FROM votacion WHERE {$NXTFilter_rsvotacion1} ORDER BY {$NXTSort_rsvotacion1}";
$query_limit_rsvotacion1 = sprintf("%s LIMIT %d, %d", $query_rsvotacion1, $startRow_rsvotacion1, $maxRows_rsvotacion1);
$rsvotacion1 = mysql_query($query_limit_rsvotacion1, $eleccionesBBVA) or die(mysql_error());
$row_rsvotacion1 = mysql_fetch_assoc($rsvotacion1);

if (isset($_GET['totalRows_rsvotacion1'])) {
  $totalRows_rsvotacion1 = $_GET['totalRows_rsvotacion1'];
} else {
  $all_rsvotacion1 = mysql_query($query_rsvotacion1);
  $totalRows_rsvotacion1 = mysql_num_rows($all_rsvotacion1);
}
$totalPages_rsvotacion1 = ceil($totalRows_rsvotacion1/$maxRows_rsvotacion1)-1;
//End NeXTenesio3 Special List Recordset

$nav_listvotacion2->checkBoundries();
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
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
  duplicate_navigation: false,
  row_effects: false,
  show_as_buttons: true,
  record_counter: false
}
</script>
<style type="text/css">
  /* Dynamic List row settings */
  .KT_col_fecha_inicio {width:140px; overflow:hidden;}
  .KT_col_fecha_final {width:140px; overflow:hidden;}
  .KT_col_archivo {width:140px; overflow:hidden;}
</style>
</head>

<body>
<div class="KT_tng" id="listvotacion2">
  <h1> Votacion
    <?php
  $nav_listvotacion2->Prepare();
  require("../../includes/nav/NAV_Text_Statistics.inc.php");
?>
  </h1>
  <div class="KT_tnglist">
    <form action="<?php echo KT_escapeAttribute(KT_getFullUri()); ?>" method="post" id="form1">
      <div class="KT_options"> <a href="<?php echo $nav_listvotacion2->getShowAllLink(); ?>"><?php echo NXT_getResource("Show"); ?>
        <?php 
  // Show IF Conditional region1
  if (@$_GET['show_all_nav_listvotacion2'] == 1) {
?>
          <?php echo $_SESSION['default_max_rows_nav_listvotacion2']; ?>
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
  if (@$_SESSION['has_filter_tfi_listvotacion2'] == 1) {
?>
                  <a href="<?php echo $tfi_listvotacion2->getResetFilterLink(); ?>"><?php echo NXT_getResource("Reset filter"); ?></a>
                  <?php 
  // else Conditional region2
  } else { ?>
                  <a href="<?php echo $tfi_listvotacion2->getShowFilterLink(); ?>"><?php echo NXT_getResource("Show filter"); ?></a>
                  <?php } 
  // endif Conditional region2
?>
      </div>
      <table cellpadding="2" cellspacing="0" class="KT_tngtable">
        <thead>
          <tr class="KT_row_order">
            <th> <input type="checkbox" name="KT_selAll" id="KT_selAll"/>
            </th>
            <th id="fecha_inicio" class="KT_sorter KT_col_fecha_inicio <?php echo $tso_listvotacion2->getSortIcon('votacion.fecha_inicio'); ?>"> <a href="<?php echo $tso_listvotacion2->getSortLink('votacion.fecha_inicio'); ?>">Fecha inicio</a> </th>
            <th id="fecha_final" class="KT_sorter KT_col_fecha_final <?php echo $tso_listvotacion2->getSortIcon('votacion.fecha_final'); ?>"> <a href="<?php echo $tso_listvotacion2->getSortLink('votacion.fecha_final'); ?>">Fecha final</a> </th>
            <th id="archivo" class="KT_sorter KT_col_archivo <?php echo $tso_listvotacion2->getSortIcon('votacion.archivo'); ?>"> <a href="<?php echo $tso_listvotacion2->getSortLink('votacion.archivo'); ?>">Archivo</a> </th>
            <th>&nbsp;</th>
          </tr>
          <?php 
  // Show IF Conditional region3
  if (@$_SESSION['has_filter_tfi_listvotacion2'] == 1) {
?>
            <tr class="KT_row_filter">
              <td>&nbsp;</td>
              <td><input type="text" name="tfi_listvotacion2_fecha_inicio" id="tfi_listvotacion2_fecha_inicio" value="<?php echo @$_SESSION['tfi_listvotacion2_fecha_inicio']; ?>" size="10" maxlength="22" /></td>
              <td><input type="text" name="tfi_listvotacion2_fecha_final" id="tfi_listvotacion2_fecha_final" value="<?php echo @$_SESSION['tfi_listvotacion2_fecha_final']; ?>" size="10" maxlength="22" /></td>
              <td><input type="text" name="tfi_listvotacion2_archivo" id="tfi_listvotacion2_archivo" value="<?php echo KT_escapeAttribute(@$_SESSION['tfi_listvotacion2_archivo']); ?>" size="20" maxlength="250" /></td>
              <td><input type="submit" name="tfi_listvotacion2" value="<?php echo NXT_getResource("Filter"); ?>" /></td>
            </tr>
            <?php } 
  // endif Conditional region3
?>
        </thead>
        <tbody>
          <?php if ($totalRows_rsvotacion1 == 0) { // Show if recordset empty ?>
            <tr>
              <td colspan="5"><?php echo NXT_getResource("The table is empty or the filter you've selected is too restrictive."); ?></td>
            </tr>
            <?php } // Show if recordset empty ?>
          <?php if ($totalRows_rsvotacion1 > 0) { // Show if recordset not empty ?>
            <?php do { ?>
              <tr class="<?php echo @$cnt1++%2==0 ? "" : "KT_even"; ?>">
                <td><input type="checkbox" name="kt_pk_votacion" class="id_checkbox" value="<?php echo $row_rsvotacion1['id']; ?>" />
                    <input type="hidden" name="id" class="id_field" value="<?php echo $row_rsvotacion1['id']; ?>" />
                </td>
                <td><div class="KT_col_fecha_inicio"><?php echo KT_formatDate($row_rsvotacion1['fecha_inicio']); ?></div></td>
                <td><div class="KT_col_fecha_final"><?php echo KT_formatDate($row_rsvotacion1['fecha_final']); ?></div></td>
                <td><div class="KT_col_archivo"><a href="../../imagenes/<?php echo $row_rsvotacion1['archivo']; ?>" target="_blank"><?php echo KT_FormatForList($row_rsvotacion1['archivo'], 20); ?></a></div></td>
                <td><a class="KT_edit_link" href="../pp.php?mod=crearVotacion&amp;id=<?php echo $row_rsvotacion1['id']; ?>&amp;KT_back=1"><?php echo NXT_getResource("edit_one"); ?></a>
                    <?php 
// Show IF Conditional region5 
if (1 == 0) {
?>
                      <a class="KT_delete_link" href="#delete"><?php echo NXT_getResource("delete_one"); ?></a>
                      <?php } 
// endif Conditional region5
?>
                </td>
              </tr>
              <?php } while ($row_rsvotacion1 = mysql_fetch_assoc($rsvotacion1)); ?>
            <?php } // Show if recordset not empty ?>
        </tbody>
      </table>
      <div class="KT_bottomnav">
        <div>
          <?php
            $nav_listvotacion2->Prepare();
            require("../../includes/nav/NAV_Text_Navigation.inc.php");
          ?>
        </div>
      </div>
      <div class="KT_bottombuttons">
        <?php 
// Show IF Conditional region4 
if (1 == 0) {
?>
          <div class="KT_operations"> <a class="KT_edit_op_link" href="#" onclick="nxt_list_edit_link_form(this); return false;"><?php echo NXT_getResource("edit_all"); ?></a> <a class="KT_delete_op_link" href="#" onclick="nxt_list_delete_link_form(this); return false;"><?php echo NXT_getResource("delete_all"); ?></a> </div>
<span>&nbsp;</span>
          <select name="no_new" id="no_new">
            <option value="1">1</option>
            <option value="3">3</option>
            <option value="6">6</option>
          </select>
          <a class="KT_additem_op_link" href="../pp.php?mod=crearVotacion&amp;KT_back=1" onclick="return nxt_list_additem(this)"><?php echo NXT_getResource("add new"); ?></a>
          <?php } 
// endif Conditional region4
?> </div>
    </form>
  </div>
  <br class="clearfixplain" />
</div>
<p>&nbsp;</p>
</body>
</html>
<?php
mysql_free_result($rsvotacion1);
?>
