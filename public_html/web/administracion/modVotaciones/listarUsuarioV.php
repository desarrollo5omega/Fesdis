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
$tfi_listusuarios_elecciones1 = new TFI_TableFilter($conn_eleccionesBBVA, "tfi_listusuarios_elecciones1");
$tfi_listusuarios_elecciones1->addColumn("usuarios_elecciones.cedula", "STRING_TYPE", "cedula", "%");
$tfi_listusuarios_elecciones1->addColumn("usuarios_elecciones.nombre", "STRING_TYPE", "nombre", "%");
$tfi_listusuarios_elecciones1->addColumn("zonas.id", "NUMERIC_TYPE", "zona", "=");
$tfi_listusuarios_elecciones1->addColumn("usuarios_elecciones.activo", "NUMERIC_TYPE", "activo", "=");
$tfi_listusuarios_elecciones1->addColumn("usuarios_elecciones.estado", "NUMERIC_TYPE", "estado", "=");
$tfi_listusuarios_elecciones1->Execute();

// Sorter
$tso_listusuarios_elecciones1 = new TSO_TableSorter("rsusuarios_elecciones1", "tso_listusuarios_elecciones1");
$tso_listusuarios_elecciones1->addColumn("usuarios_elecciones.cedula");
$tso_listusuarios_elecciones1->addColumn("usuarios_elecciones.nombre");
$tso_listusuarios_elecciones1->addColumn("zonas.zona");
$tso_listusuarios_elecciones1->addColumn("usuarios_elecciones.activo");
$tso_listusuarios_elecciones1->addColumn("usuarios_elecciones.estado");
$tso_listusuarios_elecciones1->setDefault("usuarios_elecciones.zona");
$tso_listusuarios_elecciones1->Execute();

// Navigation
$nav_listusuarios_elecciones1 = new NAV_Regular("nav_listusuarios_elecciones1", "rsusuarios_elecciones1", "../../", $_SERVER['PHP_SELF'], 20);

mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_Recordset1 = "SELECT zona, id FROM zonas ORDER BY zona";
$Recordset1 = mysql_query($query_Recordset1, $eleccionesBBVA) or die(mysql_error());
$row_Recordset1 = mysql_fetch_assoc($Recordset1);
$totalRows_Recordset1 = mysql_num_rows($Recordset1);

//NeXTenesio3 Special List Recordset
$maxRows_rsusuarios_elecciones1 = $_SESSION['max_rows_nav_listusuarios_elecciones1'];
$pageNum_rsusuarios_elecciones1 = 0;
if (isset($_GET['pageNum_rsusuarios_elecciones1'])) {
  $pageNum_rsusuarios_elecciones1 = $_GET['pageNum_rsusuarios_elecciones1'];
}
$startRow_rsusuarios_elecciones1 = $pageNum_rsusuarios_elecciones1 * $maxRows_rsusuarios_elecciones1;

// Defining List Recordset variable
$NXTFilter_rsusuarios_elecciones1 = "1=1";
if (isset($_SESSION['filter_tfi_listusuarios_elecciones1'])) {
  $NXTFilter_rsusuarios_elecciones1 = $_SESSION['filter_tfi_listusuarios_elecciones1'];
}
// Defining List Recordset variable
$NXTSort_rsusuarios_elecciones1 = "usuarios_elecciones.zona";
if (isset($_SESSION['sorter_tso_listusuarios_elecciones1'])) {
  $NXTSort_rsusuarios_elecciones1 = $_SESSION['sorter_tso_listusuarios_elecciones1'];
}
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);

$query_rsusuarios_elecciones1 = "SELECT usuarios_elecciones.cedula, usuarios_elecciones.nombre, zonas.zona AS zona, usuarios_elecciones.activo, usuarios_elecciones.estado, usuarios_elecciones.id FROM usuarios_elecciones LEFT JOIN zonas ON usuarios_elecciones.zona = zonas.id WHERE {$NXTFilter_rsusuarios_elecciones1} ORDER BY {$NXTSort_rsusuarios_elecciones1}";
$query_limit_rsusuarios_elecciones1 = sprintf("%s LIMIT %d, %d", $query_rsusuarios_elecciones1, $startRow_rsusuarios_elecciones1, $maxRows_rsusuarios_elecciones1);
$rsusuarios_elecciones1 = mysql_query($query_limit_rsusuarios_elecciones1, $eleccionesBBVA) or die(mysql_error());
$row_rsusuarios_elecciones1 = mysql_fetch_assoc($rsusuarios_elecciones1);

if (isset($_GET['totalRows_rsusuarios_elecciones1'])) {
  $totalRows_rsusuarios_elecciones1 = $_GET['totalRows_rsusuarios_elecciones1'];
} else {
  $all_rsusuarios_elecciones1 = mysql_query($query_rsusuarios_elecciones1);
  $totalRows_rsusuarios_elecciones1 = mysql_num_rows($all_rsusuarios_elecciones1);
}
$totalPages_rsusuarios_elecciones1 = ceil($totalRows_rsusuarios_elecciones1/$maxRows_rsusuarios_elecciones1)-1;
//End NeXTenesio3 Special List Recordset

$nav_listusuarios_elecciones1->checkBoundries();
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
  .KT_col_cedula {width:140px; overflow:hidden;}
  .KT_col_nombre {width:140px; overflow:hidden;}
  .KT_col_zona {width:140px; overflow:hidden;}
  .KT_col_activo {width:35px; overflow:hidden;}
  .KT_col_estado {width:35px; overflow:hidden;}
</style>

</head>

<body>
<div class="KT_tng" id="listusuarios_elecciones1">
  <h1> Usuarios_elecciones
    <?php
  $nav_listusuarios_elecciones1->Prepare();
  require("../../includes/nav/NAV_Text_Statistics.inc.php");
?> <a href="exportarVotantes.php?excel=1" target="_blank">EXPORTAR</a>
  </h1>
  <div class="KT_tnglist">
    <form action="<?php echo KT_escapeAttribute(KT_getFullUri()); ?>" method="post" id="form1">
      <div class="KT_options"> <a href="<?php echo $nav_listusuarios_elecciones1->getShowAllLink(); ?>"><?php echo NXT_getResource("Show"); ?>
            <?php 
  // Show IF Conditional region1
  if (@$_GET['show_all_nav_listusuarios_elecciones1'] == 1) {
?>
            <?php echo $_SESSION['default_max_rows_nav_listusuarios_elecciones1']; ?>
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
  if (@$_SESSION['has_filter_tfi_listusuarios_elecciones1'] == 1) {
?>
                            <a href="<?php echo $tfi_listusuarios_elecciones1->getResetFilterLink(); ?>"><?php echo NXT_getResource("Reset filter"); ?></a>
                            <?php 
  // else Conditional region2
  } else { ?>
                            <a href="<?php echo $tfi_listusuarios_elecciones1->getShowFilterLink(); ?>"><?php echo NXT_getResource("Show filter"); ?></a>
                            <?php } 
  // endif Conditional region2
?>
      </div>
      <table cellpadding="2" cellspacing="0" class="KT_tngtable">
        <thead>
          <tr class="KT_row_order">
            <th> <input type="checkbox" name="KT_selAll" id="KT_selAll"/>
            </th>
            <th id="cedula" class="KT_sorter KT_col_cedula <?php echo $tso_listusuarios_elecciones1->getSortIcon('usuarios_elecciones.cedula'); ?>"> <a href="<?php echo $tso_listusuarios_elecciones1->getSortLink('usuarios_elecciones.cedula'); ?>">Cedula</a> </th>
            <th id="nombre" class="KT_sorter KT_col_nombre <?php echo $tso_listusuarios_elecciones1->getSortIcon('usuarios_elecciones.nombre'); ?>"> <a href="<?php echo $tso_listusuarios_elecciones1->getSortLink('usuarios_elecciones.nombre'); ?>">Nombre</a> </th>
            <th id="zona" class="KT_sorter KT_col_zona <?php echo $tso_listusuarios_elecciones1->getSortIcon('zonas.zona'); ?>"> <a href="<?php echo $tso_listusuarios_elecciones1->getSortLink('zonas.zona'); ?>">Zona</a> </th>
            <th id="activo" class="KT_sorter KT_col_activo <?php echo $tso_listusuarios_elecciones1->getSortIcon('usuarios_elecciones.activo'); ?>"> <a href="<?php echo $tso_listusuarios_elecciones1->getSortLink('usuarios_elecciones.activo'); ?>">Activo</a> </th>
            <th id="estado" class="KT_sorter KT_col_estado <?php echo $tso_listusuarios_elecciones1->getSortIcon('usuarios_elecciones.estado'); ?>"> <a href="<?php echo $tso_listusuarios_elecciones1->getSortLink('usuarios_elecciones.estado'); ?>">Estado</a> </th>
            <th>&nbsp;</th>
          </tr>
          <?php 
  // Show IF Conditional region3
  if (@$_SESSION['has_filter_tfi_listusuarios_elecciones1'] == 1) {
?>
          <tr class="KT_row_filter">
            <td>&nbsp;</td>
            <td><input type="text" name="tfi_listusuarios_elecciones1_cedula" id="tfi_listusuarios_elecciones1_cedula" value="<?php echo KT_escapeAttribute(@$_SESSION['tfi_listusuarios_elecciones1_cedula']); ?>" size="20" maxlength="50" /></td>
            <td><input type="text" name="tfi_listusuarios_elecciones1_nombre" id="tfi_listusuarios_elecciones1_nombre" value="<?php echo KT_escapeAttribute(@$_SESSION['tfi_listusuarios_elecciones1_nombre']); ?>" size="20" maxlength="200" /></td>
            <td><select name="tfi_listusuarios_elecciones1_zona" id="tfi_listusuarios_elecciones1_zona">
              <option value="" <?php if (!(strcmp("", @$_SESSION['tfi_listusuarios_elecciones1_zona']))) {echo "SELECTED";} ?>><?php echo NXT_getResource("None"); ?></option>
              <?php
do {  
?>
              <option value="<?php echo $row_Recordset1['id']?>"<?php if (!(strcmp($row_Recordset1['id'], @$_SESSION['tfi_listusuarios_elecciones1_zona']))) {echo "SELECTED";} ?>><?php echo $row_Recordset1['zona']?></option>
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
            <td><input type="text" name="tfi_listusuarios_elecciones1_activo" id="tfi_listusuarios_elecciones1_activo" value="<?php echo KT_escapeAttribute(@$_SESSION['tfi_listusuarios_elecciones1_activo']); ?>" size="5" maxlength="100" /></td>
            <td><input type="text" name="tfi_listusuarios_elecciones1_estado" id="tfi_listusuarios_elecciones1_estado" value="<?php echo KT_escapeAttribute(@$_SESSION['tfi_listusuarios_elecciones1_estado']); ?>" size="5" maxlength="100" /></td>
            <td><input type="submit" name="tfi_listusuarios_elecciones1" value="<?php echo NXT_getResource("Filter"); ?>" /></td>
          </tr>
          <?php } 
  // endif Conditional region3
?>
        </thead>
        <tbody>
          <?php if ($totalRows_rsusuarios_elecciones1 == 0) { // Show if recordset empty ?>
          <tr>
            <td colspan="7"><?php echo NXT_getResource("The table is empty or the filter you've selected is too restrictive."); ?></td>
          </tr>
          <?php } // Show if recordset empty ?>
          <?php if ($totalRows_rsusuarios_elecciones1 > 0) { // Show if recordset not empty ?>
          <?php do { ?>
          <tr class="<?php echo @$cnt1++%2==0 ? "" : "KT_even"; ?>">
            <td><input type="checkbox" name="kt_pk_usuarios_elecciones" class="id_checkbox" value="<?php echo $row_rsusuarios_elecciones1['id']; ?>" />
                <input type="hidden" name="id" class="id_field" value="<?php echo $row_rsusuarios_elecciones1['id']; ?>" />
            </td>
            <td><div class="KT_col_cedula"><?php echo KT_FormatForList($row_rsusuarios_elecciones1['cedula'], 20); ?></div></td>
            <td><div class="KT_col_nombre"><?php echo KT_FormatForList($row_rsusuarios_elecciones1['nombre'], 20); ?></div></td>
            <td><div class="KT_col_zona"><?php echo KT_FormatForList($row_rsusuarios_elecciones1['zona'], 20); ?></div></td>
            <td><div class="KT_col_activo"><?php echo KT_FormatForList($row_rsusuarios_elecciones1['activo'], 5); ?></div></td>
            <td><div class="KT_col_estado"><?php echo KT_FormatForList($row_rsusuarios_elecciones1['estado'], 5); ?></div></td>
            <td><?php 
// Show IF Conditional region5 
if (@$row_rsusuarios_elecciones1['estado'] == 0) {
?>
                <a class="KT_edit_link" href="../pp.php?mod=crearUsuarioV&amp;id=<?php echo $row_rsusuarios_elecciones1['id']; ?>&amp;KT_back=1"><?php echo NXT_getResource("edit_one"); ?></a>
                <?php } 
// endif Conditional region5
?>
              <?php 
// Show IF Conditional region4 
if (1 == 0) {
?>
                <a class="KT_delete_link" href="#delete"><?php echo NXT_getResource("delete_one"); ?></a>
                <?php } 
// endif Conditional region4
?> </td>
          </tr>
          <?php } while ($row_rsusuarios_elecciones1 = mysql_fetch_assoc($rsusuarios_elecciones1)); ?>
          <?php } // Show if recordset not empty ?>
        </tbody>
      </table>
      <div class="KT_bottomnav">
        <div>
          <?php
            $nav_listusuarios_elecciones1->Prepare();
            require("../../includes/nav/NAV_Text_Navigation.inc.php");
          ?>
        </div>
      </div>
      <div class="KT_bottombuttons">
        <?php 
// Show IF Conditional region6 
if (1 == 0) {
?>
          <div class="KT_operations"> <a class="KT_edit_op_link" href="#" onclick="nxt_list_edit_link_form(this); return false;"><?php echo NXT_getResource("edit_all"); ?></a> <a class="KT_delete_op_link" href="#" onclick="nxt_list_delete_link_form(this); return false;"><?php echo NXT_getResource("delete_all"); ?></a> </div>
          <span>&nbsp;</span>
          <select name="no_new" id="no_new">
            <option value="1">1</option>
            <option value="3">3</option>
            <option value="6">6</option>
          </select>
          <a class="KT_additem_op_link" href="../pp.php?mod=crearUsuarioV&amp;KT_back=1" onclick="return nxt_list_additem(this)"><?php echo NXT_getResource("add new"); ?></a>
          <?php } 
// endif Conditional region6
?> </div>
    </form>
  </div>
  <br class="clearfixplain" />
</div>
<p>&nbsp;</p>

</body>
</html>
<?php
mysql_free_result($Recordset1);

mysql_free_result($rsusuarios_elecciones1);
?>
