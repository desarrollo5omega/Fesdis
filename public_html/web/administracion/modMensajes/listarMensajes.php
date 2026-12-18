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
$tfi_listmensajes1 = new TFI_TableFilter($conn_conexion_BBVA, "tfi_listmensajes1");
$tfi_listmensajes1->addColumn("id", "STRING_TYPE", "id", "%");
$tfi_listmensajes1->addColumn("mensajes.nombre", "STRING_TYPE", "nombre", "%");
$tfi_listmensajes1->addColumn("mensajes.cedula", "STRING_TYPE", "cedula", "%");
$tfi_listmensajes1->addColumn("mensajes.telefono", "STRING_TYPE", "telefono", "%");
$tfi_listmensajes1->addColumn("mensajes.ciudad", "STRING_TYPE", "ciudad", "%");
$tfi_listmensajes1->addColumn("mensajes.asunto", "STRING_TYPE", "asunto", "%");
$tfi_listmensajes1->addColumn("mensajes.fecha", "DATE_TYPE", "fecha", "=");
$tfi_listmensajes1->Execute();

// Sorter
$tso_listmensajes1 = new TSO_TableSorter("rsmensajes1", "tso_listmensajes1");
$tso_listmensajes1->addColumn("id");
$tso_listmensajes1->addColumn("mensajes.nombre");
$tso_listmensajes1->addColumn("mensajes.cedula");
$tso_listmensajes1->addColumn("mensajes.telefono");
$tso_listmensajes1->addColumn("mensajes.ciudad");
$tso_listmensajes1->addColumn("mensajes.asunto");
$tso_listmensajes1->addColumn("mensajes.fecha");
$tso_listmensajes1->setDefault("mensajes.fecha DESC");
$tso_listmensajes1->Execute();

// Navigation
$nav_listmensajes1 = new NAV_Regular("nav_listmensajes1", "rsmensajes1", "../../", $_SERVER['PHP_SELF'], 25);

//NeXTenesio3 Special List Recordset
$maxRows_rsmensajes1 = $_SESSION['max_rows_nav_listmensajes1'];
$pageNum_rsmensajes1 = 0;
if (isset($_GET['pageNum_rsmensajes1'])) {
  $pageNum_rsmensajes1 = $_GET['pageNum_rsmensajes1'];
}
$startRow_rsmensajes1 = $pageNum_rsmensajes1 * $maxRows_rsmensajes1;

// Defining List Recordset variable
$NXTFilter_rsmensajes1 = "1=1";
if (isset($_SESSION['filter_tfi_listmensajes1'])) {
  $NXTFilter_rsmensajes1 = $_SESSION['filter_tfi_listmensajes1'];
}
// Defining List Recordset variable
$NXTSort_rsmensajes1 = "mensajes.fecha DESC";
if (isset($_SESSION['sorter_tso_listmensajes1'])) {
  $NXTSort_rsmensajes1 = $_SESSION['sorter_tso_listmensajes1'];
}
mysql_select_db($database_conexion_BBVA, $conexion_BBVA);

$query_rsmensajes1 = "SELECT mensajes.nombre, mensajes.cedula, mensajes.telefono, mensajes.email, mensajes.ciudad, mensajes.asunto, mensajes.comentario, mensajes.fecha, mensajes.id FROM mensajes WHERE {$NXTFilter_rsmensajes1} ORDER BY {$NXTSort_rsmensajes1}";
$query_limit_rsmensajes1 = sprintf("%s LIMIT %d, %d", $query_rsmensajes1, $startRow_rsmensajes1, $maxRows_rsmensajes1);
$rsmensajes1 = mysql_query($query_limit_rsmensajes1, $conexion_BBVA) or die(mysql_error());
$row_rsmensajes1 = mysql_fetch_assoc($rsmensajes1);

if (isset($_GET['totalRows_rsmensajes1'])) {
  $totalRows_rsmensajes1 = $_GET['totalRows_rsmensajes1'];
} else {
  $all_rsmensajes1 = mysql_query($query_rsmensajes1);
  $totalRows_rsmensajes1 = mysql_num_rows($all_rsmensajes1);
}
$totalPages_rsmensajes1 = ceil($totalRows_rsmensajes1/$maxRows_rsmensajes1)-1;
//End NeXTenesio3 Special List Recordset

$nav_listmensajes1->checkBoundries();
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
  duplicate_navigation: true,
  row_effects: true,
  show_as_buttons: true,
  record_counter: true
}
</script>
<style type="text/css">
  /* Dynamic List row settings */
  .KT_col_id {width:70px; overflow:hidden;}
  .KT_col_nombre {width:140px; overflow:hidden;}
  .KT_col_cedula {width:140px; overflow:hidden;}
  .KT_col_telefono {width:140px; overflow:hidden;}
  .KT_col_ciudad {width:140px; overflow:hidden;}
  .KT_col_asunto {width:140px; overflow:hidden;}
  .KT_col_fecha {width:140px; overflow:hidden;}
</style>
<link href="../../estilosSWBBVA.css?v=<?php echo $v; ?>" rel="stylesheet" type="text/css" />
</head>

<body>
<br />



<div class="KT_tng" id="listmensajes1">
  <h1> Mensajes
    <?php
  $nav_listmensajes1->Prepare();
  require("../../includes/nav/NAV_Text_Statistics.inc.php");
?>
  </h1>
  <div class="KT_tnglist">
    <form action="<?php echo KT_escapeAttribute(KT_getFullUri()); ?>" method="post" id="form1">
      <div class="KT_options"> <a href="<?php echo $nav_listmensajes1->getShowAllLink(); ?>"><?php echo NXT_getResource("Show"); ?>
        <?php 
  // Show IF Conditional region1
  if (@$_GET['show_all_nav_listmensajes1'] == 1) {
?>
          <?php echo $_SESSION['default_max_rows_nav_listmensajes1']; ?>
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
  if (@$_SESSION['has_filter_tfi_listmensajes1'] == 1) {
?>
                  <a href="<?php echo $tfi_listmensajes1->getResetFilterLink(); ?>"><?php echo NXT_getResource("Reset filter"); ?></a>
                  <?php 
  // else Conditional region2
  } else { ?>
                  <a href="<?php echo $tfi_listmensajes1->getShowFilterLink(); ?>"><?php echo NXT_getResource("Show filter"); ?></a>
                  <?php } 
  // endif Conditional region2
?>
      </div>
      <table cellpadding="2" cellspacing="0" class="KT_tngtable">
        <thead>
          <tr class="KT_row_order">
            <th> <input type="checkbox" name="KT_selAll" id="KT_selAll"/>            </th>
            <th id="id" class="KT_sorter KT_col_id <?php echo $tso_listmensajes1->getSortIcon('id'); ?>"> <a href="<?php echo $tso_listmensajes1->getSortLink('id'); ?>">Id</a></th>
            <th id="nombre" class="KT_sorter KT_col_nombre <?php echo $tso_listmensajes1->getSortIcon('mensajes.nombre'); ?>"> <a href="<?php echo $tso_listmensajes1->getSortLink('mensajes.nombre'); ?>">Nombre</a> </th>
            <th id="cedula" class="KT_sorter KT_col_cedula <?php echo $tso_listmensajes1->getSortIcon('mensajes.cedula'); ?>"> <a href="<?php echo $tso_listmensajes1->getSortLink('mensajes.cedula'); ?>">C&eacute;dula</a> </th>
            <th id="telefono" class="KT_sorter KT_col_telefono <?php echo $tso_listmensajes1->getSortIcon('mensajes.telefono'); ?>"> <a href="<?php echo $tso_listmensajes1->getSortLink('mensajes.telefono'); ?>">Tel&eacute;fono</a> </th>
            
            <th id="ciudad" class="KT_sorter KT_col_ciudad <?php echo $tso_listmensajes1->getSortIcon('mensajes.ciudad'); ?>"> <a href="<?php echo $tso_listmensajes1->getSortLink('mensajes.ciudad'); ?>">Ciudad</a> </th>
            <th id="asunto" class="KT_sorter KT_col_asunto <?php echo $tso_listmensajes1->getSortIcon('mensajes.asunto'); ?>"> <a href="<?php echo $tso_listmensajes1->getSortLink('mensajes.asunto'); ?>">Asunto</a> </th>
            <th id="fecha" class="KT_sorter KT_col_fecha <?php echo $tso_listmensajes1->getSortIcon('mensajes.fecha'); ?>"> <a href="<?php echo $tso_listmensajes1->getSortLink('mensajes.fecha'); ?>">Fecha</a> </th>
            <th>&nbsp;</th>
          </tr>
          <?php 
  // Show IF Conditional region3
  if (@$_SESSION['has_filter_tfi_listmensajes1'] == 1) {
?>
            <tr class="KT_row_filter">
              <td>&nbsp;</td>
              <td><input type="text" name="tfi_listmensajes1_id" id="tfi_listmensajes1_id" value="<?php echo KT_escapeAttribute(@$_SESSION['tfi_listmensajes1_id']); ?>" size="10" maxlength="100" /></td>
              <td><input type="text" name="tfi_listmensajes1_nombre" id="tfi_listmensajes1_nombre" value="<?php echo KT_escapeAttribute(@$_SESSION['tfi_listmensajes1_nombre']); ?>" size="20" maxlength="100" /></td>
              <td><input type="text" name="tfi_listmensajes1_cedula" id="tfi_listmensajes1_cedula" value="<?php echo KT_escapeAttribute(@$_SESSION['tfi_listmensajes1_cedula']); ?>" size="20" maxlength="50" /></td>
              <td><input type="text" name="tfi_listmensajes1_telefono" id="tfi_listmensajes1_telefono" value="<?php echo KT_escapeAttribute(@$_SESSION['tfi_listmensajes1_telefono']); ?>" size="20" maxlength="50" /></td>
             
              <td><input type="text" name="tfi_listmensajes1_ciudad" id="tfi_listmensajes1_ciudad" value="<?php echo KT_escapeAttribute(@$_SESSION['tfi_listmensajes1_ciudad']); ?>" size="20" maxlength="50" /></td>
              <td><input type="text" name="tfi_listmensajes1_asunto" id="tfi_listmensajes1_asunto" value="<?php echo KT_escapeAttribute(@$_SESSION['tfi_listmensajes1_asunto']); ?>" size="20" maxlength="100" /></td>
              <td><input type="text" name="tfi_listmensajes1_fecha" id="tfi_listmensajes1_fecha" value="<?php echo @$_SESSION['tfi_listmensajes1_fecha']; ?>" size="10" maxlength="22" /></td>
              <td><input type="submit" name="tfi_listmensajes1" value="<?php echo NXT_getResource("Filter"); ?>" /></td>
            </tr>
            <?php } 
  // endif Conditional region3
?>
        </thead>
        <tbody>
          <?php if ($totalRows_rsmensajes1 == 0) { // Show if recordset empty ?>
            <tr>
              <td colspan="10"><?php echo NXT_getResource("The table is empty or the filter you've selected is too restrictive."); ?></td>
            </tr>
            <?php } // Show if recordset empty ?>
          <?php if ($totalRows_rsmensajes1 > 0) { // Show if recordset not empty ?>
            <?php do { ?>
              <tr class="<?php echo @$cnt1++%2==0 ? "" : "KT_even"; ?>">
                <td><input type="checkbox" name="kt_pk_mensajes" class="id_checkbox" value="<?php echo $row_rsmensajes1['id']; ?>" />
                    <input type="hidden" name="id" class="id_field" value="<?php echo $row_rsmensajes1['id']; ?>" />                </td>
                <td><div class="KT_col_id"><?php echo KT_FormatForList($row_rsmensajes1['id'], 10); ?></div></td>
                <td><div class="KT_col_nombre"><?php echo KT_FormatForList($row_rsmensajes1['nombre'], 20); ?></div></td>
                <td><div class="KT_col_cedula"><?php echo KT_FormatForList($row_rsmensajes1['cedula'], 20); ?></div></td>
                <td><div class="KT_col_telefono"><?php echo KT_FormatForList($row_rsmensajes1['telefono'], 20); ?></div></td>
              
                <td><div class="KT_col_ciudad"><?php echo KT_FormatForList($row_rsmensajes1['ciudad'], 20); ?></div></td>
                <td><div class="KT_col_asunto"><?php echo KT_FormatForList($row_rsmensajes1['asunto'], 20); ?></div></td>
                <td><div class="KT_col_fecha"><?php echo KT_formatDate($row_rsmensajes1['fecha']); ?></div></td>
                <td><a class="KT_edit_link" href="../pp.php?mod=crearMensaje&amp;id=<?php echo $row_rsmensajes1['id']; ?>&amp;KT_back=1"><?php echo NXT_getResource("edit_one"); ?></a> <a class="KT_delete_link" href="#delete"><?php echo NXT_getResource("delete_one"); ?></a> </td>
              </tr>
              <?php } while ($row_rsmensajes1 = mysql_fetch_assoc($rsmensajes1)); ?>
            <?php } // Show if recordset not empty ?>
        </tbody>
      </table>
      <div class="KT_bottomnav">
        <div>
          <?php
            $nav_listmensajes1->Prepare();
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
        <a class="KT_additem_op_link" href="../pp.php?mod=crearMensaje&amp;KT_back=1" onclick="return nxt_list_additem(this)"><?php echo NXT_getResource("add new"); ?></a> </div>
    </form>
  </div>
  <br class="clearfixplain" />
</div>
<p>&nbsp;</p>
</body>
</html>
<?php
mysql_free_result($rsmensajes1);
?>
