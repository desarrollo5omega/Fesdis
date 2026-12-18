<?php require_once('../../Connections/conexion_BBVA.php'); ?>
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
$tfi_listtexto_cupo1 = new TFI_TableFilter($conn_conexion_BBVA, "tfi_listtexto_cupo1");
$tfi_listtexto_cupo1->addColumn("texto_cupo.texto_cupo", "STRING_TYPE", "texto_cupo", "%");
$tfi_listtexto_cupo1->addColumn("archivo_cupo", "STRING_TYPE", "archivo_cupo", "%");
$tfi_listtexto_cupo1->Execute();

// Sorter
$tso_listtexto_cupo1 = new TSO_TableSorter("rstexto_cupo1", "tso_listtexto_cupo1");
$tso_listtexto_cupo1->addColumn("texto_cupo.texto_cupo");
$tso_listtexto_cupo1->addColumn("archivo_cupo");
$tso_listtexto_cupo1->setDefault("texto_cupo.texto_cupo");
$tso_listtexto_cupo1->Execute();

// Navigation
$nav_listtexto_cupo1 = new NAV_Regular("nav_listtexto_cupo1", "rstexto_cupo1", "../../", $_SERVER['PHP_SELF'], 50);

//NeXTenesio3 Special List Recordset
$maxRows_rstexto_cupo1 = $_SESSION['max_rows_nav_listtexto_cupo1'];
$pageNum_rstexto_cupo1 = 0;
if (isset($_GET['pageNum_rstexto_cupo1'])) {
  $pageNum_rstexto_cupo1 = $_GET['pageNum_rstexto_cupo1'];
}
$startRow_rstexto_cupo1 = $pageNum_rstexto_cupo1 * $maxRows_rstexto_cupo1;

// Defining List Recordset variable
$NXTFilter_rstexto_cupo1 = "1=1";
if (isset($_SESSION['filter_tfi_listtexto_cupo1'])) {
  $NXTFilter_rstexto_cupo1 = $_SESSION['filter_tfi_listtexto_cupo1'];
}
// Defining List Recordset variable
$NXTSort_rstexto_cupo1 = "texto_cupo.texto_cupo";
if (isset($_SESSION['sorter_tso_listtexto_cupo1'])) {
  $NXTSort_rstexto_cupo1 = $_SESSION['sorter_tso_listtexto_cupo1'];
}
mysql_select_db($database_conexion_BBVA, $conexion_BBVA);

$query_rstexto_cupo1 = "SELECT texto_cupo.texto_cupo, texto_cupo.id, archivo_cupo FROM texto_cupo WHERE {$NXTFilter_rstexto_cupo1} ORDER BY {$NXTSort_rstexto_cupo1}";
$query_limit_rstexto_cupo1 = sprintf("%s LIMIT %d, %d", $query_rstexto_cupo1, $startRow_rstexto_cupo1, $maxRows_rstexto_cupo1);
$rstexto_cupo1 = mysql_query($query_limit_rstexto_cupo1, $conexion_BBVA) or die(mysql_error());
$row_rstexto_cupo1 = mysql_fetch_assoc($rstexto_cupo1);

if (isset($_GET['totalRows_rstexto_cupo1'])) {
  $totalRows_rstexto_cupo1 = $_GET['totalRows_rstexto_cupo1'];
} else {
  $all_rstexto_cupo1 = mysql_query($query_rstexto_cupo1);
  $totalRows_rstexto_cupo1 = mysql_num_rows($all_rstexto_cupo1);
}
$totalPages_rstexto_cupo1 = ceil($totalRows_rstexto_cupo1/$maxRows_rstexto_cupo1)-1;
//End NeXTenesio3 Special List Recordset

$nav_listtexto_cupo1->checkBoundries();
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
  .KT_col_texto_cupo {width:280px; overflow:hidden;}
  .KT_col_archivo_cupo {width:280px; overflow:hidden;}
</style>
</head>

<body>
<div class="KT_tng" id="listtexto_cupo1">
  <h1> Texto_cupo
    <?php
  $nav_listtexto_cupo1->Prepare();
  require("../../includes/nav/NAV_Text_Statistics.inc.php");
?>
  </h1>
  <div class="KT_tnglist">
    <form action="<?php echo KT_escapeAttribute(KT_getFullUri()); ?>" method="post" id="form1">
      <div class="KT_options"> <a href="<?php echo $nav_listtexto_cupo1->getShowAllLink(); ?>"><?php echo NXT_getResource("Show"); ?>
        <?php 
  // Show IF Conditional region1
  if (@$_GET['show_all_nav_listtexto_cupo1'] == 1) {
?>
          <?php echo $_SESSION['default_max_rows_nav_listtexto_cupo1']; ?>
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
  if (@$_SESSION['has_filter_tfi_listtexto_cupo1'] == 1) {
?>
                  <a href="<?php echo $tfi_listtexto_cupo1->getResetFilterLink(); ?>"><?php echo NXT_getResource("Reset filter"); ?></a>
                  <?php 
  // else Conditional region2
  } else { ?>
                  <a href="<?php echo $tfi_listtexto_cupo1->getShowFilterLink(); ?>"><?php echo NXT_getResource("Show filter"); ?></a>
                  <?php } 
  // endif Conditional region2
?>
      </div>
      <table cellpadding="2" cellspacing="0" class="KT_tngtable">
        <thead>
          <tr class="KT_row_order">
            <th> <input type="checkbox" name="KT_selAll" id="KT_selAll"/>
            </th>
            <th id="texto_cupo" class="KT_sorter KT_col_texto_cupo <?php echo $tso_listtexto_cupo1->getSortIcon('texto_cupo.texto_cupo'); ?>"> <a href="<?php echo $tso_listtexto_cupo1->getSortLink('texto_cupo.texto_cupo'); ?>">Texto cupo</a> </th>
            <th id="archivo_cupo" class="KT_sorter KT_col_archivo_cupo <?php echo $tso_listtexto_cupo1->getSortIcon('archivo_cupo'); ?>">
<a href="<?php echo $tso_listtexto_cupo1->getSortLink('archivo_cupo'); ?>">Archivo_cupo</a></th>
<th>&nbsp;</th>
          </tr>
          <?php 
  // Show IF Conditional region3
  if (@$_SESSION['has_filter_tfi_listtexto_cupo1'] == 1) {
?>
            <tr class="KT_row_filter">
              <td>&nbsp;</td>
              <td><input type="text" name="tfi_listtexto_cupo1_texto_cupo" id="tfi_listtexto_cupo1_texto_cupo" value="<?php echo KT_escapeAttribute(@$_SESSION['tfi_listtexto_cupo1_texto_cupo']); ?>" size="20" maxlength="100" /></td>
              	<td><input type="text" name="tfi_listtexto_cupo1_archivo_cupo" id="tfi_listtexto_cupo1_archivo_cupo" value="<?php echo KT_escapeAttribute(@$_SESSION['tfi_listtexto_cupo1_archivo_cupo']); ?>" size="10" maxlength="100" /></td><td><input type="submit" name="tfi_listtexto_cupo1" value="<?php echo NXT_getResource("Filter"); ?>" /></td>
            </tr>
            <?php } 
  // endif Conditional region3
?>
        </thead>
        <tbody>
          <?php if ($totalRows_rstexto_cupo1 == 0) { // Show if recordset empty ?>
            <tr>
              <td colspan="4"><?php echo NXT_getResource("The table is empty or the filter you've selected is too restrictive."); ?></td>
            </tr>
            <?php } // Show if recordset empty ?>
          <?php if ($totalRows_rstexto_cupo1 > 0) { // Show if recordset not empty ?>
            <?php do { ?>
              <tr class="<?php echo @$cnt1++%2==0 ? "" : "KT_even"; ?>">
                <td><input type="checkbox" name="kt_pk_texto_cupo" class="id_checkbox" value="<?php echo $row_rstexto_cupo1['id']; ?>" />
                    <input type="hidden" name="id" class="id_field" value="<?php echo $row_rstexto_cupo1['id']; ?>" />
                </td>
                <td><div class="KT_col_texto_cupo"><?php echo KT_FormatForList($row_rstexto_cupo1['texto_cupo'], 40); ?></div></td>
                <td><div class="KT_col_archivo_cupo"><a href="../../imagenes/<?php echo $row_rstexto_cupo1['archivo_cupo']; ?>" target="_blank"><?php echo KT_FormatForList($row_rstexto_cupo1['archivo_cupo'], 40); ?></a></div></td>
                <td><a class="KT_edit_link" href="../pp.php?mod=crearTextoCupo&amp;id=<?php echo $row_rstexto_cupo1['id']; ?>&amp;KT_back=1">Editar Plantilla Cupos</a> <br />
<a class="KT_edit_link" href="../pp.php?mod=crearArchivoCupo&amp;id=<?php echo $row_rstexto_cupo1['id']; ?>&amp;KT_back=1">Cargar Archivo Cupos</a>
<br />
<a class="KT_edit_link" href="../pp.php?mod=generarPDF&amp;KT_back=1">Generar PDF</a>

                    <?php 
// Show IF Conditional region4 
if (1 == 0) {
?>
                      <a class="KT_delete_link" href="#delete"><?php echo NXT_getResource("delete_one"); ?></a>
                      <?php } 
// endif Conditional region4
?>
                </td>
              </tr>
              <?php } while ($row_rstexto_cupo1 = mysql_fetch_assoc($rstexto_cupo1)); ?>
            <?php } // Show if recordset not empty ?>
        </tbody>
      </table>
      <div class="KT_bottomnav">
        <div>
          <?php
            $nav_listtexto_cupo1->Prepare();
            require("../../includes/nav/NAV_Text_Navigation.inc.php");
          ?>
        </div>
      </div>
      <div class="KT_bottombuttons">
        <div class="KT_operations"> <a class="KT_edit_op_link" href="#" onclick="nxt_list_edit_link_form(this); return false;"><?php echo NXT_getResource("edit_all"); ?></a> 
          <?php 
// Show IF Conditional region5 
if (1 == 0) {
?>
            <a class="KT_delete_op_link" href="#" onclick="nxt_list_delete_link_form(this); return false;"><?php echo NXT_getResource("delete_all"); ?></a>
            <?php } 
// endif Conditional region5
?> </div>
<span>&nbsp;</span>
        <select name="no_new" id="no_new">
          <option value="1">1</option>
          <option value="3">3</option>
          <option value="6">6</option>
        </select>
        <a class="KT_additem_op_link" href="../pp.php?mod=crearTextoCupo&amp;KT_back=1" onclick="return nxt_list_additem(this)"><?php echo NXT_getResource("add new"); ?></a> </div>
    </form>
  </div>
  <br class="clearfixplain" />
</div>
<p>&nbsp;</p>
</body>
</html>
<?php
mysql_free_result($rstexto_cupo1);
?>
