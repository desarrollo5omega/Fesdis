<?php require_once('../Connections/eleccionesBBVA.php'); ?>
<?php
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

mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsZonas = "SELECT * FROM zonas ORDER BY zona ASC";
$rsZonas = mysql_query($query_rsZonas, $eleccionesBBVA) or die(mysql_error());
$row_rsZonas = mysql_fetch_assoc($rsZonas);
$totalRows_rsZonas = mysql_num_rows($rsZonas);
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
<link href="../estilosSWBBVA.css?v=<?php echo $v; ?>" rel="stylesheet" type="text/css" />
<script type="text/javascript">
function validar(){
var error = '';
	if(document.getElementById('cedula').value == ''){
		error = error + '<?php echo utf8_encode('Cédula es obligatoria\n'); ?>';
	}
	if(document.getElementById('nombre').value == ''){
		error = error + 'Nombres y Apellidos es obligatorio\n';
	}
	if(document.getElementById('zona').value == ''){
		error = error + 'Zona es obligatoria\n';
	}
	if(document.getElementById('detalle').value == ''){
		error = error + 'Detalle es obligatorio\n';
	}

	if(error != ''){
	alert(error);
	}else{
	document.form1.submit();
	}
}
</script>
</head>

<body>
<div align="center" class="autorizo3">Proceso Electoral 2012<br />
Registro de delegados<br />
</div>
<form id="form1" name="form1" method="post" action="validarDelegado.php">
  <br />
  <table width="392" border="1" align="center" cellpadding="3" cellspacing="0" bordercolor="#FFFFFF" bgcolor="#CCCCCC" class="contenidos12">
    <tr>
      <td width="173"><div align="left">C&eacute;dula <span style="color:#FF0000">*</span></div></td>
      <td width="207">
        <div align="left">
          <input type="text" name="cedula" id="cedula" />
        </div></td>
    </tr>
    <tr>
      <td><div align="left">Nombres y Apellidos <span style="color:#FF0000">*</span></div></td>
      <td>
        <div align="left">
          <input name="nombre" type="text" id="nombre" size="32" />
        </div></td>
    </tr>
    <tr>
      <td><div align="left">Zona <span style="color:#FF0000">*</span></div></td>
      <td>
        <div align="left">
          <select name="zona" class="contenidos12" id="zona">
            <?php
do {  
?>
            <option value="<?php echo $row_rsZonas['id']?>"><?php echo $row_rsZonas['zona']?></option>
            <?php
} while ($row_rsZonas = mysql_fetch_assoc($rsZonas));
  $rows = mysql_num_rows($rsZonas);
  if($rows > 0) {
      mysql_data_seek($rsZonas, 0);
	  $row_rsZonas = mysql_fetch_assoc($rsZonas);
  }
?>
          </select>
        </div></td>
    </tr>
    <tr>
      <td><div align="left">Detalle del Delegado <span style="color: #FF0000">*</span></div></td>
      <td>
        <div align="left">
          <textarea name="detalle" id="detalle" cols="30" rows="3"></textarea>
        </div></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td><div align="right">
        <input type="button" name="button" id="button" value="Registrarse" onclick="validar();" />
      </div></td>
    </tr>
  </table>
</form>
<p>&nbsp;</p>
</body>
</html>
<?php
mysql_free_result($rsZonas);
?>
