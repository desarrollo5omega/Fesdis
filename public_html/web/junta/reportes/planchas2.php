<?php require_once('../../Connections/junta.php'); ?>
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

mysql_select_db($database_junta, $junta);
$query_rsPlanchas = "SELECT * FROM planchas";
$rsPlanchas = mysql_query($query_rsPlanchas, $junta) or die(mysql_error());
$row_rsPlanchas = mysql_fetch_assoc($rsPlanchas);
$totalRows_rsPlanchas = mysql_num_rows($rsPlanchas);
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin t&iacute;tulo</title>
<link href="../../estilosSWBBVA.css" rel="stylesheet" type="text/css" />
</head>

<body>
<?php do { ?>
  <div align="left">
    <table width="800" border="1" cellpadding="2" cellspacing="0" bordercolor="#000000" class="contenidos14 t">
      <tr>
        <td colspan="2" class="junta_titulo3"><div align="left">Plancha N&ordm; <?php echo $row_rsPlanchas['id']; ?></div></td>
      </tr>
      <tr>
        <td colspan="2" class="junta_titulo4"><div align="left">Presentada por: <?php echo $row_rsPlanchas['nombre']; ?></div></td>
      </tr>
      <tr>
        <td colspan="2"><div align="left">&nbsp;</div></td>
      </tr>
      <tr>
        <td width="50%" class="junta_titulo4"><div align="left"><strong>Principales</strong></div></td>
        <td class="junta_titulo4"><div align="left"><strong>Suplentes</strong></div></td>
      </tr>
      <tr>
        <td><div align="left"><?php echo $row_rsPlanchas['nombre1']; ?></div></td>
        <td><div align="left"><?php echo $row_rsPlanchas['nombre6']; ?></div></td>
      </tr>
      <tr>
        <td><div align="left"><?php echo $row_rsPlanchas['nombre2']; ?></div></td>
        <td><div align="left"><?php echo $row_rsPlanchas['nombre7']; ?></div></td>
      </tr>
      <tr>
        <td><div align="left"><?php echo $row_rsPlanchas['nombre3']; ?></div></td>
        <td><div align="left"><?php echo $row_rsPlanchas['nombre8']; ?></div></td>
      </tr>
      <tr>
        <td><div align="left"><?php echo $row_rsPlanchas['nombre4']; ?></div></td>
        <td><div align="left"><?php echo $row_rsPlanchas['nombre9']; ?></div></td>
      </tr>
      <tr>
        <td><div align="left"><?php echo $row_rsPlanchas['nombre5']; ?></div></td>
        <td><div align="left"><?php echo $row_rsPlanchas['nombre10']; ?></div></td>
      </tr>
        </table>
    <br />
      </div>
  <?php } while ($row_rsPlanchas = mysql_fetch_assoc($rsPlanchas)); ?></body>
</html>
<?php
mysql_free_result($rsPlanchas);
?>
