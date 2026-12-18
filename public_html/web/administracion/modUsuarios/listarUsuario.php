<?php require_once('../../Connections/conexion_BBVA.php'); ?><?php require_once('../../Connections/conexion_BBVA.php');
error_reporting(E_ERROR | E_PARSE);?>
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

$filtro = '';
if($_SESSION['kt_login_level']==1 or $_SESSION['kt_login_level']==2){
$filtro = " AND nivel = 3 ";
}

// Filter
$tfi_listusuarios1 = new TFI_TableFilter($conn_conexion_BBVA, "tfi_listusuarios1");
$tfi_listusuarios1->addColumn("usuarios.nombre", "STRING_TYPE", "nombre", "%");
$tfi_listusuarios1->addColumn("usuarios.usuario", "STRING_TYPE", "usuario", "%");
$tfi_listusuarios1->addColumn("telefono", "STRING_TYPE", "telefono", "%");
$tfi_listusuarios1->addColumn("direccion", "STRING_TYPE", "direccion", "%");
$tfi_listusuarios1->addColumn("celular", "STRING_TYPE", "celular", "%");
$tfi_listusuarios1->addColumn("usuarios.correo", "STRING_TYPE", "correo", "%");
$tfi_listusuarios1->addColumn("nivel", "NUMERIC_TYPE", "nivel", "=");
$tfi_listusuarios1->addColumn("activo", "NUMERIC_TYPE", "activo", "=");
$tfi_listusuarios1->Execute();

// Sorter
$tso_listusuarios1 = new TSO_TableSorter("rsusuarios1", "tso_listusuarios1");
$tso_listusuarios1->addColumn("usuarios.nombre");
$tso_listusuarios1->addColumn("usuarios.usuario");
$tso_listusuarios1->addColumn("telefono");
$tso_listusuarios1->addColumn("direccion");
$tso_listusuarios1->addColumn("celular");
$tso_listusuarios1->addColumn("usuarios.correo");
$tso_listusuarios1->addColumn("nivel");
$tso_listusuarios1->addColumn("activo");
$tso_listusuarios1->setDefault("usuarios.usuario");
$tso_listusuarios1->Execute();

// Navigation
$nav_listusuarios1 = new NAV_Regular("nav_listusuarios1", "rsusuarios1", "../../", $_SERVER['PHP_SELF'], 20);

//NeXTenesio3 Special List Recordset
$maxRows_rsusuarios1 = $_SESSION['max_rows_nav_listusuarios1'];
$pageNum_rsusuarios1 = 0;
if (isset($_GET['pageNum_rsusuarios1'])) {
  $pageNum_rsusuarios1 = $_GET['pageNum_rsusuarios1'];
}
$startRow_rsusuarios1 = $pageNum_rsusuarios1 * $maxRows_rsusuarios1;

// Defining List Recordset variable
$NXTFilter_rsusuarios1 = "1=1";
if (isset($_SESSION['filter_tfi_listusuarios1'])) {
  $NXTFilter_rsusuarios1 = $_SESSION['filter_tfi_listusuarios1'];
}
// Defining List Recordset variable
$NXTSort_rsusuarios1 = "usuarios.usuario";
if (isset($_SESSION['sorter_tso_listusuarios1'])) {
  $NXTSort_rsusuarios1 = $_SESSION['sorter_tso_listusuarios1'];
}
mysql_select_db($database_conexion_BBVA, $conexion_BBVA);

$query_rsusuarios1 = "SELECT usuarios.usuario, usuarios.nombre, usuarios.correo, usuarios.id_Usuario, usuarios.telefono, usuarios.direccion, usuarios.celular, usuarios.nivel, usuarios.activo FROM usuarios WHERE {$NXTFilter_rsusuarios1} $filtro ORDER BY {$NXTSort_rsusuarios1}";
$query_limit_rsusuarios1 = sprintf("%s LIMIT %d, %d", $query_rsusuarios1, $startRow_rsusuarios1, $maxRows_rsusuarios1);
$rsusuarios1 = mysql_query($query_limit_rsusuarios1, $conexion_BBVA) or die(mysql_error());
$row_rsusuarios1 = mysql_fetch_assoc($rsusuarios1);

if (isset($_GET['totalRows_rsusuarios1'])) {
  $totalRows_rsusuarios1 = $_GET['totalRows_rsusuarios1'];
} else {
  $all_rsusuarios1 = mysql_query($query_rsusuarios1);
  $totalRows_rsusuarios1 = mysql_num_rows($all_rsusuarios1);
}
$totalPages_rsusuarios1 = ceil($totalRows_rsusuarios1/$maxRows_rsusuarios1)-1;
//End NeXTenesio3 Special List Recordset

$nav_listusuarios1->checkBoundries();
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
  .KT_col_nombre {width:140px; overflow:hidden;}
  .KT_col_usuario {width:140px; overflow:hidden;}
  .KT_col_telefono {width:84px; overflow:hidden;}
  .KT_col_direccion {width:140px; overflow:hidden;}
  .KT_col_celular {width:84px; overflow:hidden;}
  .KT_col_correo {width:140px; overflow:hidden;}
  .KT_col_nivel {width:70px; overflow:hidden;}
  .KT_col_activo {width:14px; overflow:hidden;}
</style>
</head>

<body>
<div class="KT_tng" id="listusuarios1">
  <h1> Usuarios
    <?php
  $nav_listusuarios1->Prepare();
  require("../../includes/nav/NAV_Text_Statistics.inc.php");
?>
  </h1>
  <div class="KT_tnglist">
    <form action="<?php echo KT_escapeAttribute(KT_getFullUri()); ?>" method="post" id="form1">
      <div class="KT_options"> <a href="<?php echo $nav_listusuarios1->getShowAllLink(); ?>"><?php echo NXT_getResource("Show"); ?>
        <?php 
  // Show IF Conditional region1
  if (@$_GET['show_all_nav_listusuarios1'] == 1) {
?>
          <?php echo $_SESSION['default_max_rows_nav_listusuarios1']; ?>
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
  if (@$_SESSION['has_filter_tfi_listusuarios1'] == 1) {
?>
                  <a href="<?php echo $tfi_listusuarios1->getResetFilterLink(); ?>"><?php echo NXT_getResource("Reset filter"); ?></a>
                  <?php 
  // else Conditional region2
  } else { ?>
                  <a href="<?php echo $tfi_listusuarios1->getShowFilterLink(); ?>"><?php echo NXT_getResource("Show filter"); ?></a>
                  <?php } 
  // endif Conditional region2
?>
      </div>
      <table cellpadding="2" cellspacing="0" class="KT_tngtable">
        <thead>
          <tr class="KT_row_order">
            <th> <input type="checkbox" name="KT_selAll" id="KT_selAll"/>            </th>
            <th id="usuario" class="KT_sorter KT_col_usuario <?php echo $tso_listusuarios1->getSortIcon('usuarios.usuario'); ?>"> <a href="<?php echo $tso_listusuarios1->getSortLink('usuarios.usuario'); ?>">Usuario</a> </th>
            <th id="telefono" class="KT_sorter KT_col_telefono <?php echo $tso_listusuarios1->getSortIcon('telefono'); ?>"> <a href="<?php echo $tso_listusuarios1->getSortLink('telefono'); ?>">Telefono</a></th>
            <th id="direccion" class="KT_sorter KT_col_direccion <?php echo $tso_listusuarios1->getSortIcon('direccion'); ?>"> <a href="<?php echo $tso_listusuarios1->getSortLink('direccion'); ?>">Direccion</a></th>
            <th id="celular" class="KT_sorter KT_col_celular <?php echo $tso_listusuarios1->getSortIcon('celular'); ?>"> <a href="<?php echo $tso_listusuarios1->getSortLink('celular'); ?>">Celular</a></th>
            <th id="correo" class="KT_sorter KT_col_correo <?php echo $tso_listusuarios1->getSortIcon('usuarios.correo'); ?>"> <a href="<?php echo $tso_listusuarios1->getSortLink('usuarios.correo'); ?>">Correo</a> </th>
            <th id="nivel" class="KT_sorter KT_col_nivel <?php echo $tso_listusuarios1->getSortIcon('nivel'); ?>"> <a href="<?php echo $tso_listusuarios1->getSortLink('nivel'); ?>">Nivel</a></th>
            <th id="activo" class="KT_sorter KT_col_activo <?php echo $tso_listusuarios1->getSortIcon('activo'); ?>"> <a href="<?php echo $tso_listusuarios1->getSortLink('activo'); ?>">Activo</a></th>
            <th>&nbsp;</th>
          </tr>
          <?php 
  // Show IF Conditional region3
  if (@$_SESSION['has_filter_tfi_listusuarios1'] == 1) {
?>
            <tr class="KT_row_filter">
              <td>&nbsp;</td>
              <td><div align="left">
                  <input type="text" name="tfi_listusuarios1_usuario" id="tfi_listusuarios1_usuario" value="<?php echo KT_escapeAttribute(@$_SESSION['tfi_listusuarios1_usuario']); ?>" size="20" maxlength="255" />
              </div></td>
              <td><input type="text" name="tfi_listusuarios1_telefono" id="tfi_listusuarios1_telefono" value="<?php echo KT_escapeAttribute(@$_SESSION['tfi_listusuarios1_telefono']); ?>" size="10" maxlength="100" /></td>
              <td><input type="text" name="tfi_listusuarios1_direccion" id="tfi_listusuarios1_direccion" value="<?php echo KT_escapeAttribute(@$_SESSION['tfi_listusuarios1_direccion']); ?>" size="10" maxlength="100" /></td>
              <td><input type="text" name="tfi_listusuarios1_celular" id="tfi_listusuarios1_celular" value="<?php echo KT_escapeAttribute(@$_SESSION['tfi_listusuarios1_celular']); ?>" size="10" maxlength="100" /></td>
              <td><div align="left">
                <input type="text" name="tfi_listusuarios1_correo" id="tfi_listusuarios1_correo" value="<?php echo KT_escapeAttribute(@$_SESSION['tfi_listusuarios1_correo']); ?>" size="20" maxlength="255" />
              </div></td>
              <td><select name="tfi_listusuarios1_nivel" id="tfi_listusuarios1_nivel">
              <option value="0" <?php if (!(strcmp(0, KT_escapeAttribute($row_rsusuarios['nivel'])))) {echo "selected=\"selected\"";} ?>>Administrador</option>
              <option value="1" <?php if (!(strcmp(1, KT_escapeAttribute($row_rsusuarios['nivel'])))) {echo "selected=\"selected\"";} ?>>Turismo</option>
              <option value="2" <?php if (!(strcmp(2, KT_escapeAttribute($row_rsusuarios['nivel'])))) {echo "selected=\"selected\"";} ?>>Clasificados</option>
              <option value="3" <?php if (!(strcmp(3, KT_escapeAttribute($row_rsusuarios['nivel'])))) {echo "selected=\"selected\"";} ?>>Usuario</option>
<option value="4" <?php if (!(strcmp(4, KT_escapeAttribute($row_rsusuarios['nivel'])))) {echo "selected=\"selected\"";} ?>>Elecciones</option>
<option value="5" <?php if (!(strcmp(5, KT_escapeAttribute($row_rsusuarios['nivel'])))) {echo "selected=\"selected\"";} ?>>Eventos</option>
<option value="6" <?php if (!(strcmp(6, KT_escapeAttribute($row_rsusuarios['nivel'])))) {echo "selected=\"selected\"";} ?>>Convenios</option>
<option value="7" <?php if (!(strcmp(7, KT_escapeAttribute($row_rsusuarios['nivel'])))) {echo "selected=\"selected\"";} ?>>Contactos</option>
                </select>              </td>
              <td><input  <?php if (!(strcmp(KT_escapeAttribute(@$_SESSION['tfi_listusuarios1_activo']),""))) {echo "checked";} ?> type="checkbox" name="tfi_listusuarios1_activo" id="tfi_listusuarios1_activo" value="" /></td>
              <td><input type="submit" name="tfi_listusuarios1" value="<?php echo NXT_getResource("Filter"); ?>" /></td>
            </tr>
            <?php } 
  // endif Conditional region3
?>
        </thead>
        <tbody>
          <?php if ($totalRows_rsusuarios1 == 0) { // Show if recordset empty ?>
            <tr>
              <td colspan="9"><?php echo NXT_getResource("The table is empty or the filter you've selected is too restrictive."); ?></td>
            </tr>
            <?php } // Show if recordset empty ?>
          <?php if ($totalRows_rsusuarios1 > 0) { // Show if recordset not empty ?>
            <?php do { ?>
              <?php 
// Show IF Conditional region4 
if (@$row_rsusuarios1['usuario'] != "admin") {
?>
                  <tr class="<?php echo @$cnt1++%2==0 ? "" : "KT_even"; ?>">
                    <td><input type="checkbox" name="kt_pk_usuarios" class="id_checkbox" value="<?php echo $row_rsusuarios1['id_Usuario']; ?>" />
                        <input type="hidden" name="id_Usuario" class="id_field" value="<?php echo $row_rsusuarios1['id_Usuario']; ?>" />
                    </td>
                    <td><div class="KT_col_usuario"><?php echo KT_FormatForList($row_rsusuarios1['usuario'], 20); ?></div></td>
                    <td><div class="KT_col_telefono"><?php echo KT_FormatForList($row_rsusuarios1['telefono'], 12); ?></div></td>
                    <td><div class="KT_col_direccion"><?php echo KT_FormatForList($row_rsusuarios1['direccion'], 20); ?></div></td>
                    <td><div class="KT_col_celular"><?php echo KT_FormatForList($row_rsusuarios1['celular'], 12); ?></div></td>
                    <td><div class="KT_col_correo"><?php echo KT_FormatForList($row_rsusuarios1['correo'], 20); ?></div></td>
                    <td><div class="KT_col_nivel"><?php 
					if($row_rsusuarios1['nivel']==0){
						echo 'Administrador';
					}
					if($row_rsusuarios1['nivel']==1){
						echo 'Turismo';
					}
					if($row_rsusuarios1['nivel']==2){
						echo 'Clasificados';
					}										
					if($row_rsusuarios1['nivel']==3){
						echo 'Usuario';
					}	
					if($row_rsusuarios1['nivel']==4){
						echo 'Elecciones';
					}
					if($row_rsusuarios1['nivel']==5){
						echo 'Eventos';
					}
					if($row_rsusuarios1['nivel']==6){
						echo 'Convenios';
					}
					if($row_rsusuarios1['nivel']==7){
						echo 'Contactos';
					}																									
					?></div></td>
                    <td><div class="KT_col_activo"><?php echo KT_FormatForList($row_rsusuarios1['activo'], 2); ?></div></td>
                    <td><a class="KT_edit_link" href="../pp.php?mod=crearUsuario&amp;id_Usuario=<?php echo $row_rsusuarios1['id_Usuario']; ?>&amp;activo=<?php echo $row_rsusuarios1['activo']; ?>&amp;KT_back=1"><?php echo NXT_getResource("edit_one"); ?></a> <a class="KT_delete_link" href="#delete"><?php echo NXT_getResource("delete_one"); ?></a> </td>
                  </tr>
                  <?php } 
// endif Conditional region4
?>
              <?php } while ($row_rsusuarios1 = mysql_fetch_assoc($rsusuarios1)); ?>
            <?php } // Show if recordset not empty ?>
        </tbody>
      </table>
      <div class="KT_bottomnav">
        <div>
          <?php
            $nav_listusuarios1->Prepare();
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
        <a class="KT_additem_op_link" href="../pp.php?mod=crearUsuario&amp;KT_back=1" onclick="return nxt_list_additem(this)"><?php echo NXT_getResource("add new"); ?></a> </div>
    </form>
  </div>
  <br class="clearfixplain" />
</div>
<p>&nbsp;</p>
</body>
</html>
<?php
mysql_free_result($rsusuarios1);
?>