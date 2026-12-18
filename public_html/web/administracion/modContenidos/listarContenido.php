<?php require_once('../../Connections/conexion_BBVA.php'); ?>
<?php
// Load the common classes
require_once('../../includes/common/KT_common.php');

// Load the required classes
require_once('../../includes/tor/TOR.php');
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

// Order
$tor_listcontenidos1 = new TOR_SetOrder($conn_conexion_BBVA, 'contenidos', 'id_contenido', 'NUMERIC_TYPE', 'orden', 'listcontenidos1_orden_order');
$tor_listcontenidos1->Execute();

// Filter
$tfi_listcontenidos1 = new TFI_TableFilter($conn_conexion_BBVA, "tfi_listcontenidos1");
$tfi_listcontenidos1->addColumn("contenidos.titulo", "STRING_TYPE", "titulo", "%");
$tfi_listcontenidos1->addColumn("contenidos.descripcion", "STRING_TYPE", "descripcion", "%");
$tfi_listcontenidos1->addColumn("contenidos.imagen", "STRING_TYPE", "imagen", "%");
$tfi_listcontenidos1->addColumn("contenidos.seccion", "STRING_TYPE", "seccion", "%");
$tfi_listcontenidos1->addColumn("activo", "NUMERIC_TYPE", "activo", "=");
$tfi_listcontenidos1->Execute();

// Sorter
$tso_listcontenidos1 = new TSO_TableSorter("rscontenidos1", "tso_listcontenidos1");
$tso_listcontenidos1->addColumn("contenidos.orden"); // Order column
$tso_listcontenidos1->setDefault("contenidos.orden");
$tso_listcontenidos1->Execute();

// Navigation
$nav_listcontenidos1 = new NAV_Regular("nav_listcontenidos1", "rscontenidos1", "../../", $_SERVER['PHP_SELF'], 20);

//NeXTenesio3 Special List Recordset
$maxRows_rscontenidos1 = $_SESSION['max_rows_nav_listcontenidos1'];
$pageNum_rscontenidos1 = 0;
if (isset($_GET['pageNum_rscontenidos1'])) {
  $pageNum_rscontenidos1 = $_GET['pageNum_rscontenidos1'];
}
$startRow_rscontenidos1 = $pageNum_rscontenidos1 * $maxRows_rscontenidos1;

// Defining List Recordset variable
$NXTFilter_rscontenidos1 = "1=1";
if (isset($_SESSION['filter_tfi_listcontenidos1'])) {
  $NXTFilter_rscontenidos1 = $_SESSION['filter_tfi_listcontenidos1'];
}
// Defining List Recordset variable
$NXTSort_rscontenidos1 = "contenidos.orden";
if (isset($_SESSION['sorter_tso_listcontenidos1'])) {
  $NXTSort_rscontenidos1 = $_SESSION['sorter_tso_listcontenidos1'];
}
mysql_select_db($database_conexion_BBVA, $conexion_BBVA);

$query_rscontenidos1 = "SELECT contenidos.titulo, contenidos.descripcion, contenidos.imagen, contenidos.seccion, contenidos.id_contenido, contenidos.orden, contenidos.activo  FROM contenidos WHERE {$NXTFilter_rscontenidos1} ORDER BY {$NXTSort_rscontenidos1}";
$query_limit_rscontenidos1 = sprintf("%s LIMIT %d, %d", $query_rscontenidos1, $startRow_rscontenidos1, $maxRows_rscontenidos1);
$rscontenidos1 = mysql_query($query_limit_rscontenidos1, $conexion_BBVA) or die(mysql_error());
$row_rscontenidos1 = mysql_fetch_assoc($rscontenidos1);

if (isset($_GET['totalRows_rscontenidos1'])) {
  $totalRows_rscontenidos1 = $_GET['totalRows_rscontenidos1'];
} else {
  $all_rscontenidos1 = mysql_query($query_rscontenidos1);
  $totalRows_rscontenidos1 = mysql_num_rows($all_rscontenidos1);
}
$totalPages_rscontenidos1 = ceil($totalRows_rscontenidos1/$maxRows_rscontenidos1)-1;
//End NeXTenesio3 Special List Recordset

$nav_listcontenidos1->checkBoundries();

// Show Dynamic Thumbnail
$objDynamicThumb1 = new tNG_DynamicThumbnail("../../", "KT_thumbnail1");
$objDynamicThumb1->setFolder("../../imagenes/");
$objDynamicThumb1->setRenameRule("{rscontenidos1.imagen}");
$objDynamicThumb1->setResize(80, 80, true);
$objDynamicThumb1->setWatermark(false);
?>
<?php
// Load the tNG classes
require_once('../../includes/tng/tNG.inc.php');

// Show Dynamic Thumbnail
$objDynamicThumb1 = new tNG_DynamicThumbnail("../../", "KT_thumbnail1");
$objDynamicThumb1->setFolder("../../imagenes/");
$objDynamicThumb1->setRenameRule("{rscontenidos1.imagen}");
$objDynamicThumb1->setResize(100, 100, true);
$objDynamicThumb1->setWatermark(false);
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin t&iacute;tulo</title>
<?php ?>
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
  .KT_col_descripcion {width:140px; overflow:hidden;}
  .KT_col_imagen {width:140px; overflow:hidden;}
  .KT_col_seccion {width:140px; overflow:hidden;}
  .KT_col_activo {width:70px; overflow:hidden;}
</style><?php echo $tor_listcontenidos1->scriptDefinition(); ?>
</head>

<body>
<div class="KT_tng" id="listcontenidos1">
  <h1> Contenidos
    <?php
  $nav_listcontenidos1->Prepare();
  require("../../includes/nav/NAV_Text_Statistics.inc.php");
?>
  </h1>
  <div class="KT_tnglist">
    <form action="<?php echo KT_escapeAttribute(KT_getFullUri()); ?>" method="post" id="form1">
      <div class="KT_options"> <a href="<?php echo $nav_listcontenidos1->getShowAllLink(); ?>"><?php echo NXT_getResource("Show"); ?>
        <?php 
  // Show IF Conditional region1
  if (@$_GET['show_all_nav_listcontenidos1'] == 1) {
?>
          <?php echo $_SESSION['default_max_rows_nav_listcontenidos1']; ?>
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
  if (@$_SESSION['has_filter_tfi_listcontenidos1'] == 1) {
?>
                  <a href="<?php echo $tfi_listcontenidos1->getResetFilterLink(); ?>"><?php echo NXT_getResource("Reset filter"); ?></a>
                  <?php 
  // else Conditional region2
  } else { ?>
                  <a href="<?php echo $tfi_listcontenidos1->getShowFilterLink(); ?>"><?php echo NXT_getResource("Show filter"); ?></a>
                  <?php } 
  // endif Conditional region2
?>
      </div>
      <table cellpadding="2" cellspacing="0" class="KT_tngtable">
        <thead>
          <tr class="KT_row_order">
            <th> <input type="checkbox" name="KT_selAll" id="KT_selAll"/>            </th>
            <th id="titulo" class="KT_col_titulo">Titulo</th>
            <th id="descripcion" class="KT_col_descripcion">Descripcion</th>
            <th id="imagen" class="KT_col_imagen">Imagen</th>
            <th id="seccion" class="KT_col_seccion">Seccion</th>
            <th id="activo" class="KT_col_seccion">Activo</th>
            <th id="orden" class="KT_sorter <?php echo $tso_listcontenidos1->getSortIcon('contenidos.orden'); ?> KT_order"> <a href="<?php echo $tso_listcontenidos1->getSortLink('contenidos.orden'); ?>"><?php echo NXT_getResource("Order"); ?></a> <a class="KT_move_op_link" href="#" onclick="nxt_list_move_link_form(this); return false;"><?php echo NXT_getResource("save"); ?></a> </th>
            <th>&nbsp;</th>
          </tr>
          <?php 
  // Show IF Conditional region3
  if (@$_SESSION['has_filter_tfi_listcontenidos1'] == 1) {
?>
            <tr class="KT_row_filter">
              <td>&nbsp;</td>
              <td><div align="left">
                <input type="text" name="tfi_listcontenidos1_titulo" id="tfi_listcontenidos1_titulo" value="<?php echo KT_escapeAttribute(@$_SESSION['tfi_listcontenidos1_titulo']); ?>" size="20" maxlength="255" />
              </div></td>
              <td><div align="left">
                <input type="text" name="tfi_listcontenidos1_descripcion" id="tfi_listcontenidos1_descripcion" value="<?php echo KT_escapeAttribute(@$_SESSION['tfi_listcontenidos1_descripcion']); ?>" size="20" maxlength="100" />
              </div></td>
              <td><div align="left">
                <input type="text" name="tfi_listcontenidos1_imagen" id="tfi_listcontenidos1_imagen" value="<?php echo KT_escapeAttribute(@$_SESSION['tfi_listcontenidos1_imagen']); ?>" size="20" maxlength="255" />
              </div></td>
              <td><div align="left"><span class="KT_options">
            
                <select name="tfi_listcontenidos1_seccion" id="tfi_listcontenidos1_seccion">
                      <option value="" >Seleccione...</option>
                   <option value="" <?php if (!(strcmp("", KT_escapeAttribute($row_rscontenidos['seccion'])))) {echo "selected=\"selected\"";} ?>>Seleccione...</option>
                        <option value="Asamblea" <?php if (!(strcmp("Asamblea", KT_escapeAttribute($row_rscontenidos['seccion'])))) {echo "selected=\"selected\"";} ?>>Asamblea</option>
                        <option value="Beneficios" <?php if (!(strcmp("Beneficios", KT_escapeAttribute($row_rscontenidos['seccion'])))) {echo "selected=\"selected\"";} ?>>Beneficios</option>
                        <option value="Bienvenida" <?php if (!(strcmp("Bienvenida", KT_escapeAttribute($row_rscontenidos['seccion'])))) {echo "selected=\"selected\"";} ?>>Bienvenida</option>
                        <option value="Campanas" <?php if (!(strcmp("Campanas", KT_escapeAttribute($row_rscontenidos['seccion'])))) {echo "selected=\"selected\"";} ?>>Campanas</option>
                        <option value="Centros" <?php if (!(strcmp("Centros", KT_escapeAttribute($row_rscontenidos['seccion'])))) {echo "selected=\"selected\"";} ?>>Centros</option>
                        <option value="Contactenos" <?php if (!(strcmp("Contactenos", KT_escapeAttribute($row_rscontenidos['seccion'])))) {echo "selected=\"selected\"";} ?>>Contactenos</option>
                        <option value="Convenios" <?php if (!(strcmp("Convenios", KT_escapeAttribute($row_rscontenidos['seccion'])))) {echo "selected=\"selected\"";} ?>>Convenios</option>
                        <option value="Normatividad" <?php if (!(strcmp("Normatividad", KT_escapeAttribute($row_rscontenidos['seccion'])))) {echo "selected=\"selected\"";} ?>>Normatividad</option>
                        <option value="Noticias" <?php if (!(strcmp("Noticias", KT_escapeAttribute($row_rscontenidos['seccion'])))) {echo "selected=\"selected\"";} ?>>Noticias</option>
                        <option value="Nuestro Portafolio" <?php if (!(strcmp("Nuestro Portafolio", KT_escapeAttribute($row_rscontenidos['seccion'])))) {echo "selected=\"selected\"";} ?>>Nuestro                         Portafolio</option>
                        <option value="Preguntas Frecuentes" <?php if (!(strcmp("Preguntas Frecuentes", KT_escapeAttribute($row_rscontenidos['seccion'])))) {echo "selected=\"selected\"";} ?>>Preguntas                         Frecuentes</option>
                        <option value="Quienes Somos" <?php if (!(strcmp("Quienes Somos", KT_escapeAttribute($row_rscontenidos['seccion'])))) {echo "selected=\"selected\"";} ?>>Quienes                         Somos</option>
                        <option value="Sedes" <?php if (!(strcmp("Sedes", KT_escapeAttribute($row_rscontenidos['seccion'])))) {echo "selected=\"selected\"";} ?>>Sedes</option>
                        <option value="Videos" <?php if (!(strcmp("Videos", KT_escapeAttribute($row_rscontenidos['seccion'])))) {echo "selected=\"selected\"";} ?>>Videos</option>
                        <option value="Campanas" <?php if (!(strcmp("Campanas", KT_escapeAttribute($row_rscontenidos['seccion'])))) {echo "selected=\"selected\"";} ?>>Campanas</option>
                      </select>
              </span></div></td>
              <td><div align="left"><span class="KT_options">
                <input type="text" name="tfi_listcontenidos1_activo" id="tfi_listcontenidos1_activo" value="<?php echo KT_escapeAttribute(@$_SESSION['tfi_listcontenidos1_activo']); ?>" size="25" maxlength="100" />
              </span></div></td>
              <td>&nbsp;</td>
              <td><input type="submit" name="tfi_listcontenidos1" value="<?php echo NXT_getResource("Filter"); ?>" /></td>
            </tr>
            <?php } 
  // endif Conditional region3
?>
        </thead>
        <tbody>
          <?php if ($totalRows_rscontenidos1 == 0) { // Show if recordset empty ?>
            <tr>
              <td colspan="8"><?php echo NXT_getResource("The table is empty or the filter you've selected is too restrictive."); ?></td>
            </tr>
            <?php } // Show if recordset empty ?>
          <?php if ($totalRows_rscontenidos1 > 0) { // Show if recordset not empty ?>
            <?php do { ?>
              <tr class="<?php echo @$cnt1++%2==0 ? "" : "KT_even"; ?>">
                <td><input type="checkbox" name="kt_pk_contenidos" class="id_checkbox" value="<?php echo $row_rscontenidos1['id_contenido']; ?>" />
                    <input type="hidden" name="id_contenido" class="id_field" value="<?php echo $row_rscontenidos1['id_contenido']; ?>" />                </td>
                <td><div class="KT_col_titulo"><?php echo KT_FormatForList($row_rscontenidos1['titulo'], 20); ?></div></td>
                <td><div class="KT_col_descripcion"><?php echo KT_FormatForList($row_rscontenidos1['descripcion'], 20); ?></div></td>
                <td><?php 
// Show If File Exists (region4)
if (tNG_fileExists("../../imagenes/", "{rscontenidos1.imagen}")) {
?>
                    <img src="<?php echo $objDynamicThumb1->Execute(); ?>" border="0" />
                    <?php } 
// EndIf File Exists (region4)
?>
                <div class="KT_col_imagen"><?php echo KT_FormatForList($row_rscontenidos1['imagen'], 20); ?></div></td>
                <td><div class="KT_col_seccion"><?php echo KT_FormatForList($row_rscontenidos1['seccion'], 20); ?></div></td>
                <td><div class="KT_col_seccion"><?php echo KT_FormatForList($row_rscontenidos1['activo'], 10); ?></div></td>
                <td class="KT_order"><input type="hidden" class="KT_orderhidden" name="<?php echo $tor_listcontenidos1->getOrderFieldName() ?>" value="<?php echo $tor_listcontenidos1->getOrderFieldValue($row_rscontenidos1) ?>" />
                  <a class="KT_movedown_link" href="#move_down">v</a> <a class="KT_moveup_link" href="#move_up">^</a> </td>
                <td><a class="KT_edit_link" href="../pp.php?mod=crearContenido&amp;id_contenido=<?php echo $row_rscontenidos1['id_contenido']; ?>&amp;KT_back=1"><?php echo NXT_getResource("edit_one"); ?></a> <a class="KT_delete_link" href="#delete"><?php echo NXT_getResource("delete_one"); ?></a> </td>
              </tr>
              <?php } while ($row_rscontenidos1 = mysql_fetch_assoc($rscontenidos1)); ?>
            <?php } // Show if recordset not empty ?>
        </tbody>
      </table>
      <div class="KT_bottomnav">
        <div>
          <?php
            $nav_listcontenidos1->Prepare();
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
        <a class="KT_additem_op_link" href="../pp.php?mod=crearContenido&amp;KT_back=1" onclick="return nxt_list_additem(this)"><?php echo NXT_getResource("add new"); ?></a> </div>
    </form>
  </div>
  <br class="clearfixplain" />
</div>
<p>&nbsp;</p>
</body>
</html>
<?php
mysql_free_result($rscontenidos1);
?>
