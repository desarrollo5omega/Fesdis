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
$tfi_listsolicitud_claves1 = new TFI_TableFilter($conn_eleccionesBBVA, "tfi_listsolicitud_claves1");
$tfi_listsolicitud_claves1->addColumn("solicitud_claves.fecha", "DATE_TYPE", "fecha", "=");
$tfi_listsolicitud_claves1->addColumn("solicitud_claves.cedula", "NUMERIC_TYPE", "cedula", "=");
$tfi_listsolicitud_claves1->addColumn("solicitud_claves.nombre", "STRING_TYPE", "nombre", "%");
$tfi_listsolicitud_claves1->addColumn("solicitud_claves.empresa", "STRING_TYPE", "empresa", "%");
$tfi_listsolicitud_claves1->addColumn("solicitud_claves.email", "STRING_TYPE", "email", "%");
$tfi_listsolicitud_claves1->Execute();

// Sorter
$tso_listsolicitud_claves1 = new TSO_TableSorter("rssolicitud_claves1", "tso_listsolicitud_claves1");
$tso_listsolicitud_claves1->addColumn("solicitud_claves.fecha");
$tso_listsolicitud_claves1->addColumn("solicitud_claves.cedula");
$tso_listsolicitud_claves1->addColumn("solicitud_claves.nombre");
$tso_listsolicitud_claves1->addColumn("solicitud_claves.empresa");
$tso_listsolicitud_claves1->addColumn("solicitud_claves.email");
$tso_listsolicitud_claves1->setDefault("solicitud_claves.fecha DESC");
$tso_listsolicitud_claves1->Execute();

// Navigation
$nav_listsolicitud_claves1 = new NAV_Regular("nav_listsolicitud_claves1", "rssolicitud_claves1", "../../", $_SERVER['PHP_SELF'], 50);

//NeXTenesio3 Special List Recordset
$maxRows_rssolicitud_claves1 = $_SESSION['max_rows_nav_listsolicitud_claves1'];
$pageNum_rssolicitud_claves1 = 0;
if (isset($_GET['pageNum_rssolicitud_claves1'])) {
  $pageNum_rssolicitud_claves1 = $_GET['pageNum_rssolicitud_claves1'];
}
$startRow_rssolicitud_claves1 = $pageNum_rssolicitud_claves1 * $maxRows_rssolicitud_claves1;

// Defining List Recordset variable
$NXTFilter_rssolicitud_claves1 = "1=1";
if (isset($_SESSION['filter_tfi_listsolicitud_claves1'])) {
  $NXTFilter_rssolicitud_claves1 = $_SESSION['filter_tfi_listsolicitud_claves1'];
}
// Defining List Recordset variable
$NXTSort_rssolicitud_claves1 = "solicitud_claves.fecha DESC";
if (isset($_SESSION['sorter_tso_listsolicitud_claves1'])) {
  $NXTSort_rssolicitud_claves1 = $_SESSION['sorter_tso_listsolicitud_claves1'];
}
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);

$query_rssolicitud_claves1 = "SELECT solicitud_claves.fecha, solicitud_claves.cedula, solicitud_claves.nombre, solicitud_claves.empresa, solicitud_claves.email, solicitud_claves.id FROM solicitud_claves WHERE {$NXTFilter_rssolicitud_claves1} ORDER BY {$NXTSort_rssolicitud_claves1}";
$query_limit_rssolicitud_claves1 = sprintf("%s LIMIT %d, %d", $query_rssolicitud_claves1, $startRow_rssolicitud_claves1, $maxRows_rssolicitud_claves1);
$rssolicitud_claves1 = mysql_query($query_limit_rssolicitud_claves1, $eleccionesBBVA) or die(mysql_error());
$row_rssolicitud_claves1 = mysql_fetch_assoc($rssolicitud_claves1);

if (isset($_GET['totalRows_rssolicitud_claves1'])) {
  $totalRows_rssolicitud_claves1 = $_GET['totalRows_rssolicitud_claves1'];
} else {
  $all_rssolicitud_claves1 = mysql_query($query_rssolicitud_claves1);
  $totalRows_rssolicitud_claves1 = mysql_num_rows($all_rssolicitud_claves1);
}
$totalPages_rssolicitud_claves1 = ceil($totalRows_rssolicitud_claves1/$maxRows_rssolicitud_claves1)-1;
//End NeXTenesio3 Special List Recordset

$nav_listsolicitud_claves1->checkBoundries();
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
  duplicate_buttons: false,
  duplicate_navigation: true,
  row_effects: true,
  show_as_buttons: true,
  record_counter: true
}
</script>
<style type="text/css">
  /* Dynamic List row settings */
  .KT_col_fecha {width:140px; overflow:hidden;}
  .KT_col_cedula {width:140px; overflow:hidden;}
  .KT_col_nombre {width:210px; overflow:hidden;}
  .KT_col_empresa {width:210px; overflow:hidden;}
  .KT_col_email {width:210px; overflow:hidden;}
</style>
</head>

<body>
<div class="KT_tng" id="listsolicitud_claves1">
  <h1> Solicitud_claves
    <?php
  $nav_listsolicitud_claves1->Prepare();
  require("../../includes/nav/NAV_Text_Statistics.inc.php");
?>
  </h1>
  <div class="KT_tnglist">
    <form action="<?php echo KT_escapeAttribute(KT_getFullUri()); ?>" method="post" id="form1">
      <div class="KT_options"> <a href="<?php echo $nav_listsolicitud_claves1->getShowAllLink(); ?>"><?php echo NXT_getResource("Show"); ?>
        <?php 
  // Show IF Conditional region1
  if (@$_GET['show_all_nav_listsolicitud_claves1'] == 1) {
?>
          <?php echo $_SESSION['default_max_rows_nav_listsolicitud_claves1']; ?>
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
  if (@$_SESSION['has_filter_tfi_listsolicitud_claves1'] == 1) {
?>
                  <a href="<?php echo $tfi_listsolicitud_claves1->getResetFilterLink(); ?>"><?php echo NXT_getResource("Reset filter"); ?></a>
                  <?php 
  // else Conditional region2
  } else { ?>
                  <a href="<?php echo $tfi_listsolicitud_claves1->getShowFilterLink(); ?>"><?php echo NXT_getResource("Show filter"); ?></a>
                  <?php } 
  // endif Conditional region2
?>
      </div>
      <table cellpadding="2" cellspacing="0" class="KT_tngtable">
        <thead>
          <tr class="KT_row_order">
            <th> <input type="checkbox" name="KT_selAll" id="KT_selAll"/>
            </th>
            <th id="fecha" class="KT_sorter KT_col_fecha <?php echo $tso_listsolicitud_claves1->getSortIcon('solicitud_claves.fecha'); ?>"> <a href="<?php echo $tso_listsolicitud_claves1->getSortLink('solicitud_claves.fecha'); ?>">Fecha</a> </th>
            <th id="cedula" class="KT_sorter KT_col_cedula <?php echo $tso_listsolicitud_claves1->getSortIcon('solicitud_claves.cedula'); ?>"> <a href="<?php echo $tso_listsolicitud_claves1->getSortLink('solicitud_claves.cedula'); ?>">Cedula</a> </th>
            <th id="nombre" class="KT_sorter KT_col_nombre <?php echo $tso_listsolicitud_claves1->getSortIcon('solicitud_claves.nombre'); ?>"> <a href="<?php echo $tso_listsolicitud_claves1->getSortLink('solicitud_claves.nombre'); ?>">Nombre</a> </th>
            <th id="empresa" class="KT_sorter KT_col_empresa <?php echo $tso_listsolicitud_claves1->getSortIcon('solicitud_claves.empresa'); ?>"> <a href="<?php echo $tso_listsolicitud_claves1->getSortLink('solicitud_claves.empresa'); ?>">Empresa</a> </th>
            <th id="email" class="KT_sorter KT_col_email <?php echo $tso_listsolicitud_claves1->getSortIcon('solicitud_claves.email'); ?>"> <a href="<?php echo $tso_listsolicitud_claves1->getSortLink('solicitud_claves.email'); ?>">Email</a> </th>
            <th>&nbsp;</th>
          </tr>
          <?php 
  // Show IF Conditional region3
  if (@$_SESSION['has_filter_tfi_listsolicitud_claves1'] == 1) {
?>
            <tr class="KT_row_filter">
              <td>&nbsp;</td>
              <td><input type="text" name="tfi_listsolicitud_claves1_fecha" id="tfi_listsolicitud_claves1_fecha" value="<?php echo @$_SESSION['tfi_listsolicitud_claves1_fecha']; ?>" size="10" maxlength="22" /></td>
              <td><input type="text" name="tfi_listsolicitud_claves1_cedula" id="tfi_listsolicitud_claves1_cedula" value="<?php echo KT_escapeAttribute(@$_SESSION['tfi_listsolicitud_claves1_cedula']); ?>" size="20" maxlength="100" /></td>
              <td><input type="text" name="tfi_listsolicitud_claves1_nombre" id="tfi_listsolicitud_claves1_nombre" value="<?php echo KT_escapeAttribute(@$_SESSION['tfi_listsolicitud_claves1_nombre']); ?>" size="30" maxlength="200" /></td>
              <td><input type="text" name="tfi_listsolicitud_claves1_empresa" id="tfi_listsolicitud_claves1_empresa" value="<?php echo KT_escapeAttribute(@$_SESSION['tfi_listsolicitud_claves1_empresa']); ?>" size="30" maxlength="200" /></td>
              <td><input type="text" name="tfi_listsolicitud_claves1_email" id="tfi_listsolicitud_claves1_email" value="<?php echo KT_escapeAttribute(@$_SESSION['tfi_listsolicitud_claves1_email']); ?>" size="30" maxlength="200" /></td>
              <td><input type="submit" name="tfi_listsolicitud_claves1" value="<?php echo NXT_getResource("Filter"); ?>" /></td>
            </tr>
            <?php } 
  // endif Conditional region3
?>
        </thead>
        <tbody>
          <?php if ($totalRows_rssolicitud_claves1 == 0) { // Show if recordset empty ?>
            <tr>
              <td colspan="7"><?php echo NXT_getResource("The table is empty or the filter you've selected is too restrictive."); ?></td>
            </tr>
            <?php } // Show if recordset empty ?>
          <?php if ($totalRows_rssolicitud_claves1 > 0) { // Show if recordset not empty ?>
            <?php do { ?>
              <tr class="<?php echo @$cnt1++%2==0 ? "" : "KT_even"; ?>">
                <td><input type="checkbox" name="kt_pk_solicitud_claves" class="id_checkbox" value="<?php echo $row_rssolicitud_claves1['id']; ?>" />
                    <input type="hidden" name="id" class="id_field" value="<?php echo $row_rssolicitud_claves1['id']; ?>" />
                </td>
                <td><div class="KT_col_fecha"><?php echo KT_formatDate($row_rssolicitud_claves1['fecha']); ?></div></td>
                <td><div class="KT_col_cedula"><?php echo KT_FormatForList($row_rssolicitud_claves1['cedula'], 20); ?></div></td>
                <td><div class="KT_col_nombre"><?php echo KT_FormatForList($row_rssolicitud_claves1['nombre'], 30); ?></div></td>
                <td><div class="KT_col_empresa"><?php echo KT_FormatForList($row_rssolicitud_claves1['empresa'], 30); ?></div></td>
                <td><div class="KT_col_email"><?php echo KT_FormatForList($row_rssolicitud_claves1['email'], 35); ?></div></td>
                <td><a class="KT_edit_link" href="../pp.php?mod=crearSolicitudClave&amp;id=<?php echo $row_rssolicitud_claves1['id']; ?>&amp;KT_back=1"><?php echo NXT_getResource("edit_one"); ?></a><br />
<a class="KT_delete_link" href="#delete"><?php echo NXT_getResource("delete_one"); ?></a> </td>
              </tr>
              <?php } while ($row_rssolicitud_claves1 = mysql_fetch_assoc($rssolicitud_claves1)); ?>
            <?php } // Show if recordset not empty ?>
        </tbody>
      </table>
      <div class="KT_bottomnav">
        <div>
          <?php
            $nav_listsolicitud_claves1->Prepare();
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
        <a class="KT_additem_op_link" href="../pp.php?mod=crearSolicitudClave&amp;KT_back=1" onclick="return nxt_list_additem(this)"><?php echo NXT_getResource("add new"); ?></a> </div>
    </form>
  </div>
  <br class="clearfixplain" />
</div>
<p>&nbsp;</p>
</body>
</html>
<?php
mysql_free_result($rssolicitud_claves1);
?>
