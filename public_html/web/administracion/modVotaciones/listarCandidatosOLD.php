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
$tfi_listcandidatos2 = new TFI_TableFilter($conn_eleccionesBBVA, "tfi_listcandidatos2");
$tfi_listcandidatos2->addColumn("candidatos.numero", "NUMERIC_TYPE", "numero", "=");
$tfi_listcandidatos2->addColumn("candidatos.nombre", "STRING_TYPE", "nombre", "%");
$tfi_listcandidatos2->addColumn("suplente", "STRING_TYPE", "suplente", "%");
$tfi_listcandidatos2->addColumn("zonas.id", "NUMERIC_TYPE", "zona", "=");
$tfi_listcandidatos2->Execute();

// Sorter
$tso_listcandidatos2 = new TSO_TableSorter("rscandidatos1", "tso_listcandidatos2");
$tso_listcandidatos2->addColumn("candidatos.numero");
$tso_listcandidatos2->addColumn("candidatos.nombre");
$tso_listcandidatos2->addColumn("suplente");
$tso_listcandidatos2->addColumn("zonas.zona");
$tso_listcandidatos2->setDefault("candidatos.numero");
$tso_listcandidatos2->Execute();

// Navigation
$nav_listcandidatos2 = new NAV_Regular("nav_listcandidatos2", "rscandidatos1", "../../", $_SERVER['PHP_SELF'], 20);

mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_Recordset1 = "SELECT zona, id FROM zonas ORDER BY zona";
$Recordset1 = mysql_query($query_Recordset1, $eleccionesBBVA) or die(mysql_error());
$row_Recordset1 = mysql_fetch_assoc($Recordset1);
$totalRows_Recordset1 = mysql_num_rows($Recordset1);

//NeXTenesio3 Special List Recordset
$maxRows_rscandidatos1 = $_SESSION['max_rows_nav_listcandidatos2'];
$pageNum_rscandidatos1 = 0;
if (isset($_GET['pageNum_rscandidatos1'])) {
  $pageNum_rscandidatos1 = $_GET['pageNum_rscandidatos1'];
}
$startRow_rscandidatos1 = $pageNum_rscandidatos1 * $maxRows_rscandidatos1;

// Defining List Recordset variable
$NXTFilter_rscandidatos1 = "1=1";
if (isset($_SESSION['filter_tfi_listcandidatos2'])) {
  $NXTFilter_rscandidatos1 = $_SESSION['filter_tfi_listcandidatos2'];
}
// Defining List Recordset variable
$NXTSort_rscandidatos1 = "candidatos.numero";
if (isset($_SESSION['sorter_tso_listcandidatos2'])) {
  $NXTSort_rscandidatos1 = $_SESSION['sorter_tso_listcandidatos2'];
}
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);

$query_rscandidatos1 = "SELECT candidatos.numero, candidatos.nombre,candidatos.suplente, zonas.zona AS zona, candidatos.id FROM candidatos LEFT JOIN zonas ON candidatos.zona = zonas.id WHERE {$NXTFilter_rscandidatos1} ORDER BY {$NXTSort_rscandidatos1}";
$query_limit_rscandidatos1 = sprintf("%s LIMIT %d, %d", $query_rscandidatos1, $startRow_rscandidatos1, $maxRows_rscandidatos1);
$rscandidatos1 = mysql_query($query_limit_rscandidatos1, $eleccionesBBVA) or die(mysql_error());
$row_rscandidatos1 = mysql_fetch_assoc($rscandidatos1);

if (isset($_GET['totalRows_rscandidatos1'])) {
  $totalRows_rscandidatos1 = $_GET['totalRows_rscandidatos1'];
} else {
  $all_rscandidatos1 = mysql_query($query_rscandidatos1);
  $totalRows_rscandidatos1 = mysql_num_rows($all_rscandidatos1);
}
$totalPages_rscandidatos1 = ceil($totalRows_rscandidatos1/$maxRows_rscandidatos1)-1;
//End NeXTenesio3 Special List Recordset

$nav_listcandidatos2->checkBoundries();
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title><link href="../../includes/skins/mxkollection3.css" rel="stylesheet" type="text/css" media="all" /><script src="../../includes/common/js/base.js" type="text/javascript"></script><script src="../../includes/common/js/utility.js" type="text/javascript"></script><script src="../../includes/skins/style.js" type="text/javascript"></script><script src="../../includes/nxt/scripts/list.js" type="text/javascript"></script><script src="../../includes/nxt/scripts/list.js.php" type="text/javascript"></script><script type="text/javascript">
$NXT_LIST_SETTINGS = {
  duplicate_buttons: true,
  duplicate_navigation: false,
  row_effects: false,
  show_as_buttons: true,
  record_counter: false
}
</script><style type="text/css">
  /* Dynamic List row settings */
  .KT_col_numero {width:140px; overflow:hidden;}
  .KT_col_nombre {width:210px; overflow:hidden;}
  .KT_col_suplente {width:210px; overflow:hidden;}
  .KT_col_zona {width:140px; overflow:hidden;}
</style>
</head>

<body>
<div class="KT_tng" id="listcandidatos2">
  <h1> Candidatos
    <?php
  $nav_listcandidatos2->Prepare();
  require("../../includes/nav/NAV_Text_Statistics.inc.php");
?>
  </h1>
  <div class="KT_tnglist">
    <form action="<?php echo KT_escapeAttribute(KT_getFullUri()); ?>" method="post" id="form1">
      <div class="KT_options"> <a href="<?php echo $nav_listcandidatos2->getShowAllLink(); ?>"><?php echo NXT_getResource("Show"); ?>
            <?php 
  // Show IF Conditional region1
  if (@$_GET['show_all_nav_listcandidatos2'] == 1) {
?>
            <?php echo $_SESSION['default_max_rows_nav_listcandidatos2']; ?>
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
  if (@$_SESSION['has_filter_tfi_listcandidatos2'] == 1) {
?>
                            <a href="<?php echo $tfi_listcandidatos2->getResetFilterLink(); ?>"><?php echo NXT_getResource("Reset filter"); ?></a>
                            <?php 
  // else Conditional region2
  } else { ?>
                            <a href="<?php echo $tfi_listcandidatos2->getShowFilterLink(); ?>"><?php echo NXT_getResource("Show filter"); ?></a>
                            <?php } 
  // endif Conditional region2
?>
      </div>
      <table cellpadding="2" cellspacing="0" class="KT_tngtable">
        <thead>
          <tr class="KT_row_order">
            <th> <input type="checkbox" name="KT_selAll" id="KT_selAll"/>
            </th>
            <th id="numero" class="KT_sorter KT_col_numero <?php echo $tso_listcandidatos2->getSortIcon('candidatos.numero'); ?>"> <a href="<?php echo $tso_listcandidatos2->getSortLink('candidatos.numero'); ?>">Numero</a> </th>
            <th id="nombre" class="KT_sorter KT_col_nombre <?php echo $tso_listcandidatos2->getSortIcon('candidatos.nombre'); ?>"> <a href="<?php echo $tso_listcandidatos2->getSortLink('candidatos.nombre'); ?>">Principal</a> </th>
            <th id="suplente" class="KT_sorter KT_col_suplente <?php echo $tso_listcandidatos2->getSortIcon('suplente'); ?>">
<a href="<?php echo $tso_listcandidatos2->getSortLink('suplente'); ?>">Suplente</a></th>
<th id="zona" class="KT_sorter KT_col_zona <?php echo $tso_listcandidatos2->getSortIcon('zonas.zona'); ?>"> <a href="<?php echo $tso_listcandidatos2->getSortLink('zonas.zona'); ?>">Zona</a> </th>
            <th>&nbsp;</th>
          </tr>
          <?php 
  // Show IF Conditional region3
  if (@$_SESSION['has_filter_tfi_listcandidatos2'] == 1) {
?>
          <tr class="KT_row_filter">
            <td>&nbsp;</td>
            <td><input type="text" name="tfi_listcandidatos2_numero" id="tfi_listcandidatos2_numero" value="<?php echo KT_escapeAttribute(@$_SESSION['tfi_listcandidatos2_numero']); ?>" size="20" maxlength="100" /></td>
            <td><input type="text" name="tfi_listcandidatos2_nombre" id="tfi_listcandidatos2_nombre" value="<?php echo KT_escapeAttribute(@$_SESSION['tfi_listcandidatos2_nombre']); ?>" size="30" maxlength="200" /></td>
            	<td><input type="text" name="tfi_listcandidatos2_suplente" id="tfi_listcandidatos2_suplente" value="<?php echo KT_escapeAttribute(@$_SESSION['tfi_listcandidatos2_suplente']); ?>" size="30" maxlength="100" /></td><td><select name="tfi_listcandidatos2_zona" id="tfi_listcandidatos2_zona">
              <option value="" <?php if (!(strcmp("", @$_SESSION['tfi_listcandidatos2_zona']))) {echo "SELECTED";} ?>><?php echo NXT_getResource("None"); ?></option>
              <?php
do {  
?>
              <option value="<?php echo $row_Recordset1['id']?>"<?php if (!(strcmp($row_Recordset1['id'], @$_SESSION['tfi_listcandidatos2_zona']))) {echo "SELECTED";} ?>><?php echo $row_Recordset1['zona']?></option>
              <?php
} while ($row_Recordset1 = mysql_fetch_assoc($Recordset1));
  $rows = mysql_num_rows($Recordset1);
  if($rows > 0) {
      mysql_data_seek($Recordset1, 0);
	  $row_Recordset1 = mysql_fetch_assoc($Recordset1);
  }
?>
            </select>
            </td>
            <td><input type="submit" name="tfi_listcandidatos2" value="<?php echo NXT_getResource("Filter"); ?>" /></td>
          </tr>
          <?php } 
  // endif Conditional region3
?>
        </thead>
        <tbody>
          <?php if ($totalRows_rscandidatos1 == 0) { // Show if recordset empty ?>
          <tr>
            <td colspan="6"><?php echo NXT_getResource("The table is empty or the filter you've selected is too restrictive."); ?></td>
          </tr>
          <?php } // Show if recordset empty ?>
          <?php if ($totalRows_rscandidatos1 > 0) { // Show if recordset not empty ?>
          <?php do { ?>
          <tr class="<?php echo @$cnt1++%2==0 ? "" : "KT_even"; ?>">
            <td><input type="checkbox" name="kt_pk_candidatos" class="id_checkbox" value="<?php echo $row_rscandidatos1['id']; ?>" />
                <input type="hidden" name="id" class="id_field" value="<?php echo $row_rscandidatos1['id']; ?>" />
            </td>
            <td><div class="KT_col_numero"><?php echo KT_FormatForList($row_rscandidatos1['numero'], 20); ?></div></td>
            <td><div class="KT_col_nombre"><?php echo KT_FormatForList($row_rscandidatos1['nombre'], 30); ?></div></td>
            <td><div class="KT_col_suplente"><?php echo KT_FormatForList($row_rscandidatos1['suplente'], 30); ?></div></td>
            <td><div class="KT_col_zona"><?php echo KT_FormatForList($row_rscandidatos1['zona'], 20); ?></div></td>
            <td><a class="KT_edit_link" href="../pp.php?mod=crearCandidato&amp;id=<?php echo $row_rscandidatos1['id']; ?>&amp;KT_back=1"><?php echo NXT_getResource("edit_one"); ?></a> <a class="KT_delete_link" href="#delete"><?php echo NXT_getResource("delete_one"); ?></a> </td>
          </tr>
          <?php } while ($row_rscandidatos1 = mysql_fetch_assoc($rscandidatos1)); ?>
          <?php } // Show if recordset not empty ?>
        </tbody>
      </table>
      <div class="KT_bottomnav">
        <div>
          <?php
            $nav_listcandidatos2->Prepare();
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
        <a class="KT_additem_op_link" href="../pp.php?mod=crearCandidato&amp;KT_back=1" onclick="return nxt_list_additem(this)"><?php echo NXT_getResource("add new"); ?></a> </div>
    </form>
  </div>
  <br class="clearfixplain" />
</div>
<p>&nbsp;</p>

</body>
</html>
<?php
mysql_free_result($Recordset1);

mysql_free_result($rscandidatos1);
?>
