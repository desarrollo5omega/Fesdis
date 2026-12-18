<?php require_once('../../Connections/eleccionesBBVA.php'); ?>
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

$colname_rsVotante = "-1";
if (isset($_POST['cedula'])) {
  $colname_rsVotante = $_POST['cedula'];
}
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsVotante = sprintf("SELECT * FROM usuarios_elecciones WHERE cedula = %s", GetSQLValueString($colname_rsVotante, "text"));
$rsVotante = mysql_query($query_rsVotante, $eleccionesBBVA) or die(mysql_error());
$row_rsVotante = mysql_fetch_assoc($rsVotante);
$totalRows_rsVotante = mysql_num_rows($rsVotante);
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
<link href="../../estilosSWBBVA.css?v=<?php echo $v; ?>" rel="stylesheet" type="text/css" />
</head>

<body>
<form id="form1" name="form1" method="post" action="">
<div align="center" class="contenidos14">
  <p>&nbsp;</p>
  <p><strong>Ingrese la c&eacute;dula del votante</strong><br />
    </p>
</div>
<table border="0" align="center" bgcolor="#FFFFFF">
    <tr>
      <td class="contenidos12"><strong>C&eacute;dula</strong></td>
      <td><label>
        <input type="text" name="cedula" id="cedula" value="<?php echo $_POST['cedula']; ?>" />
      </label></td>
      <td><label>
        <input type="submit" name="enviar" id="enviar" value="Generar clave" />
      </label></td>
    </tr>
  </table>

<?php if($_POST['enviar']!='' and $totalRows_rsVotante > 0){?>
<?php 
$clave = "";
$clave = rand(1000,9999);
$clave = str_pad($clave, 4, "0", STR_PAD_LEFT);

//actualizar clave
$id = $row_rsVotante['id'];
if($id!=''){
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query = "UPDATE usuarios_elecciones SET clave='$clave' WHERE id = '$id'";
mysql_query($query, $eleccionesBBVA) or die(mysql_error());
}
//actualizar clave

?>  
<p align="center" class="contenidos14" style="font-size:18px;">Nueva Clave: <?php echo $clave; ?></p>
<?php } else{ ?>
<?php if($_POST['enviar']!=''){ ?>
<p align="center" class="contenidos14" style="font-size:18px;">C&eacute;dula no valida</p>
<?php }//if?>
<?php }//else ?>
</form>
</body>
</html>
<?php
mysql_free_result($rsVotante);
?>
