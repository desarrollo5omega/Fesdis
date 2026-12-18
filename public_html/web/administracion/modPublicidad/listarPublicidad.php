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
$tfi_listpublicidad1 = new TFI_TableFilter($conn_conexion_BBVA, "tfi_listpublicidad1");
$tfi_listpublicidad1->addColumn("publicidad.titulo", "STRING_TYPE", "titulo", "%");
$tfi_listpublicidad1->addColumn("publicidad.imagen", "STRING_TYPE", "imagen", "%");
$tfi_listpublicidad1->addColumn("publicidad.enlace", "STRING_TYPE", "enlace", "%");
$tfi_listpublicidad1->addColumn("seccion", "STRING_TYPE", "seccion", "%");
$tfi_listpublicidad1->Execute();

// Sorter
$tso_listpublicidad1 = new TSO_TableSorter("rspublicidad1", "tso_listpublicidad1");
$tso_listpublicidad1->addColumn("publicidad.titulo");
$tso_listpublicidad1->addColumn("publicidad.imagen");
$tso_listpublicidad1->addColumn("publicidad.enlace");
$tso_listpublicidad1->addColumn("seccion");
$tso_listpublicidad1->setDefault("publicidad.titulo");
$tso_listpublicidad1->Execute();

// Navigation
$nav_listpublicidad1 = new NAV_Regular("nav_listpublicidad1", "rspublicidad1", "../../", $_SERVER['PHP_SELF'], 20);

//NeXTenesio3 Special List Recordset
$maxRows_rspublicidad1 = $_SESSION['max_rows_nav_listpublicidad1'];
$pageNum_rspublicidad1 = 0;
if (isset($_GET['pageNum_rspublicidad1'])) {
  $pageNum_rspublicidad1 = $_GET['pageNum_rspublicidad1'];
}
$startRow_rspublicidad1 = $pageNum_rspublicidad1 * $maxRows_rspublicidad1;

// Defining List Recordset variable
$NXTFilter_rspublicidad1 = "1=1";
if (isset($_SESSION['filter_tfi_listpublicidad1'])) {
  $NXTFilter_rspublicidad1 = $_SESSION['filter_tfi_listpublicidad1'];
}
// Defining List Recordset variable
$NXTSort_rspublicidad1 = "publicidad.titulo";
if (isset($_SESSION['sorter_tso_listpublicidad1'])) {
  $NXTSort_rspublicidad1 = $_SESSION['sorter_tso_listpublicidad1'];
}
mysql_select_db($database_conexion_BBVA, $conexion_BBVA);

$query_rspublicidad1 = "SELECT publicidad.titulo, publicidad.imagen, publicidad.enlace, publicidad.id_publicidad, publicidad.seccion FROM publicidad WHERE {$NXTFilter_rspublicidad1} ORDER BY {$NXTSort_rspublicidad1}";
$query_limit_rspublicidad1 = sprintf("%s LIMIT %d, %d", $query_rspublicidad1, $startRow_rspublicidad1, $maxRows_rspublicidad1);
$rspublicidad1 = mysql_query($query_limit_rspublicidad1, $conexion_BBVA) or die(mysql_error());
$row_rspublicidad1 = mysql_fetch_assoc($rspublicidad1);

if (isset($_GET['totalRows_rspublicidad1'])) {
  $totalRows_rspublicidad1 = $_GET['totalRows_rspublicidad1'];
} else {
  $all_rspublicidad1 = mysql_query($query_rspublicidad1);
  $totalRows_rspublicidad1 = mysql_num_rows($all_rspublicidad1);
}
$totalPages_rspublicidad1 = ceil($totalRows_rspublicidad1/$maxRows_rspublicidad1)-1;
//End NeXTenesio3 Special List Recordset

$nav_listpublicidad1->checkBoundries();

// Show Dynamic Thumbnail
$objDynamicThumb1 = new tNG_DynamicThumbnail("../../", "KT_thumbnail1");
$objDynamicThumb1->setFolder("../../imagenes/");
$objDynamicThumb1->setRenameRule("{rspublicidad1.imagen}");
$objDynamicThumb1->setResize(80, 80, true);
$objDynamicThumb1->setWatermark(false);

// Load the tNG classes
require_once('../../includes/tng/tNG.inc.php');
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
  duplicate_navigation: false,
  row_effects: true,
  show_as_buttons: true,
  record_counter: true
}
</script>
<style type="text/css">
  /* Dynamic List row settings */
  .KT_col_titulo {width:140px; overflow:hidden;}
  .KT_col_imagen {width:140px; overflow:hidden;}
  .KT_col_enlace {width:140px; overflow:hidden;}
  .KT_col_seccion {width:140px; overflow:hidden;}
</style>
</head>

<body>
<table align="center">
  <tr>
    <td><div align="center">
      <div class="KT_tng" id="listpublicidad1">
        <h1> Publicidad
          <?php
  $nav_listpublicidad1->Prepare();
  require("../../includes/nav/NAV_Text_Statistics.inc.php");
?>
        </h1>
        <div class="KT_tnglist">
          <form action="<?php echo KT_escapeAttribute(KT_getFullUri()); ?>" method="post" id="form1">
            <div class="KT_options"> <a href="<?php echo $nav_listpublicidad1->getShowAllLink(); ?>"><?php echo NXT_getResource("Show"); ?>
              <?php 
  // Show IF Conditional region1
  if (@$_GET['show_all_nav_listpublicidad1'] == 1) {
?>
                <?php echo $_SESSION['default_max_rows_nav_listpublicidad1']; ?>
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
  if (@$_SESSION['has_filter_tfi_listpublicidad1'] == 1) {
?>
                  <a href="<?php echo $tfi_listpublicidad1->getResetFilterLink(); ?>"><?php echo NXT_getResource("Reset filter"); ?></a>
                  <?php 
  // else Conditional region2
  } else { ?>
                  <a href="<?php echo $tfi_listpublicidad1->getShowFilterLink(); ?>"><?php echo NXT_getResource("Show filter"); ?></a>
                  <?php } 
  // endif Conditional region2
?>
            </div>
            <table cellpadding="2" cellspacing="0" class="KT_tngtable">
              <thead>
                <tr class="KT_row_order">
                  <th> <input type="checkbox" name="KT_selAll" id="KT_selAll"/>                  </th>
                  <th id="titulo" class="KT_sorter KT_col_titulo <?php echo $tso_listpublicidad1->getSortIcon('publicidad.titulo'); ?>"> <a href="<?php echo $tso_listpublicidad1->getSortLink('publicidad.titulo'); ?>">Titulo</a> </th>
                  <th id="imagen" class="KT_sorter KT_col_imagen <?php echo $tso_listpublicidad1->getSortIcon('publicidad.imagen'); ?>"> <a href="<?php echo $tso_listpublicidad1->getSortLink('publicidad.imagen'); ?>">Imagen</a> </th>
                  <th id="enlace" class="KT_sorter KT_col_enlace <?php echo $tso_listpublicidad1->getSortIcon('publicidad.enlace'); ?>"> <a href="<?php echo $tso_listpublicidad1->getSortLink('publicidad.enlace'); ?>">Enlace</a> </th>
                  <th id="seccion" class="KT_sorter KT_col_seccion <?php echo $tso_listpublicidad1->getSortIcon('seccion'); ?>"> <a href="<?php echo $tso_listpublicidad1->getSortLink('seccion'); ?>">Seccion</a></th>
                  <th>&nbsp;</th>
                </tr>
                <?php 
  // Show IF Conditional region3
  if (@$_SESSION['has_filter_tfi_listpublicidad1'] == 1) {
?>
                  <tr class="KT_row_filter">
                    <td>&nbsp;</td>
                    <td><div align="left">
                      <input type="text" name="tfi_listpublicidad1_titulo" id="tfi_listpublicidad1_titulo" value="<?php echo KT_escapeAttribute(@$_SESSION['tfi_listpublicidad1_titulo']); ?>" size="20" maxlength="255" />
                    </div></td>
                    <td><div align="left">
                      <input type="text" name="tfi_listpublicidad1_imagen" id="tfi_listpublicidad1_imagen" value="<?php echo KT_escapeAttribute(@$_SESSION['tfi_listpublicidad1_imagen']); ?>" size="20" maxlength="255" />
                    </div></td>
                    <td><div align="left">
                      <input type="text" name="tfi_listpublicidad1_enlace" id="tfi_listpublicidad1_enlace" value="<?php echo KT_escapeAttribute(@$_SESSION['tfi_listpublicidad1_enlace']); ?>" size="20" maxlength="255" />
                    </div></td>
                    <td><select name="tfi_listpublicidad1_seccion" id="tfi_listpublicidad1_seccion">
                      <option value="" >Seleccione...</option>
                      <option value="Principal" >Banner Principal</option>
                      <option value="Derecha" >Lateral Derecha</option>
                      <option value="Enlaces de Interes" >Enlaces de Interes</option>
                      <option value="Popup">Popup</option>
                      <option value="Ninguno">Ninguno</option>
                      </select>
                    </td>
                    <td><input type="submit" name="tfi_listpublicidad1" value="<?php echo NXT_getResource("Filter"); ?>" /></td>
                  </tr>
                  <?php } 
  // endif Conditional region3
?>
              </thead>
              <tbody>
                <?php if ($totalRows_rspublicidad1 == 0) { // Show if recordset empty ?>
                  <tr>
                    <td colspan="6"><?php echo NXT_getResource("The table is empty or the filter you've selected is too restrictive."); ?></td>
                  </tr>
                  <?php } // Show if recordset empty ?>
                <?php if ($totalRows_rspublicidad1 > 0) { // Show if recordset not empty ?>
                  <?php do { ?>
                    <tr class="<?php echo @$cnt1++%2==0 ? "" : "KT_even"; ?>">
                      <td><input type="checkbox" name="kt_pk_publicidad" class="id_checkbox" value="<?php echo $row_rspublicidad1['id_publicidad']; ?>" />
                          <input type="hidden" name="id_publicidad" class="id_field" value="<?php echo $row_rspublicidad1['id_publicidad']; ?>" />                      </td>
                      <td><div class="KT_col_titulo"><?php echo KT_FormatForList($row_rspublicidad1['titulo'], 20); ?></div></td>
                      <td><div class="KT_col_imagen">
                        <?php 
// Show If File Exists (region4)
if (tNG_fileExists("../../imagenes/", "{rspublicidad1.imagen}")) {
?>
                          <img src="<?php echo $objDynamicThumb1->Execute(); ?>" border="0" />
                          <?php } 
// EndIf File Exists (region4)
?>
                        <?php echo KT_FormatForList($row_rspublicidad1['imagen'], 20); ?></div></td>
                      <td><div class="KT_col_enlace"><?php echo KT_FormatForList($row_rspublicidad1['enlace'], 20); ?></div></td>
                      <td><div class="KT_col_seccion"><?php echo KT_FormatForList($row_rspublicidad1['seccion'], 20); ?></div></td>
                      <td><a class="KT_edit_link" href="../pp.php?mod=crearPublicidad&amp;id_publicidad=<?php echo $row_rspublicidad1['id_publicidad']; ?>&amp;KT_back=1"><?php echo NXT_getResource("edit_one"); ?></a> <a class="KT_delete_link" href="#delete"><?php echo NXT_getResource("delete_one"); ?></a> </td>
                    </tr>
                    <?php } while ($row_rspublicidad1 = mysql_fetch_assoc($rspublicidad1)); ?>
                  <?php } // Show if recordset not empty ?>
              </tbody>
            </table>
            <div class="KT_bottomnav">
              <div>
                <?php
            $nav_listpublicidad1->Prepare();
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
              <a class="KT_additem_op_link" href="../pp.php?mod=crearPublicidad&amp;KT_back=1" onclick="return nxt_list_additem(this)"><?php echo NXT_getResource("add new"); ?></a> </div>
          </form>
        </div>
        <br class="clearfixplain" />
      </div>
      <p>&nbsp;</p>
    </div></td>
  </tr>
</table>
</body>
</html>
<?php
mysql_free_result($rspublicidad1);
?>