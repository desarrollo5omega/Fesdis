<?php require_once('../../Connections/conexion_BBVA.php'); ?>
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

mysql_select_db($database_conexion_BBVA, $conexion_BBVA);
$query_rsConfig = "SELECT banners.titulo AS banner1, banners1.titulo AS banner2, banners2.titulo AS home1, banners3.titulo AS home2, banners4.titulo AS home3 FROM  
((((config LEFT JOIN banners ON banners.id = config.banner) 
LEFT JOIN banners AS banners1 ON banners1.id = config.banner_interna) 
LEFT JOIN banners AS banners2 ON banners2.id = config.home1) 
LEFT JOIN banners AS banners3 ON banners3.id = config.home2)
LEFT JOIN banners AS banners4 ON banners4.id = config.home3 
";
$rsConfig = mysql_query($query_rsConfig, $conexion_BBVA) or die(mysql_error());
$row_rsConfig = mysql_fetch_assoc($rsConfig);
$totalRows_rsConfig = mysql_num_rows($rsConfig);
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
<link href="../../estilosSWBBVA.css?v=<?php echo $v; ?>" rel="stylesheet" type="text/css" />
</head>

<body>
<br />
<br />
<table width="500" border="1" cellpadding="4" cellspacing="0" class="datosResaltados">
  <tr>
    <td>Banner Home</td>
    <td><?php echo $row_rsConfig['banner1']; ?></td>
    <td><a href="../pp.php?mod=crearConfigWeb&amp;id=1&amp;KT_back=1">Editar</a></td>
  </tr>
  <tr>
    <td>Banner Interna</td>
    <td><?php echo $row_rsConfig['banner2']; ?></td>
    <td><a href="../pp.php?mod=crearConfigWeb&amp;id=1&amp;KT_back=1">Editar</a></td>
  </tr>
  <tr>
    <td>Home1</td>
    <td><?php echo $row_rsConfig['home1']; ?></td>
    <td><a href="../pp.php?mod=crearConfigWeb&amp;id=1&amp;KT_back=1">Editar</a></td>
  </tr>
  <tr>
    <td>Home2</td>
    <td><?php echo $row_rsConfig['home2']; ?></td>
    <td><a href="../pp.php?mod=crearConfigWeb&amp;id=1&amp;KT_back=1">Editar</a></td>
  </tr>
  <tr>
    <td>Home3</td>
    <td><?php echo $row_rsConfig['home3']; ?></td>
    <td><a href="../pp.php?mod=crearConfigWeb&amp;id=1&amp;KT_back=1">Editar</a></td>
  </tr>
</table>
<p><img src="../../swfobject/posicion.jpg" width="691" height="282" /></p>
</body>
</html>
<?php
mysql_free_result($rsConfig);
?>
