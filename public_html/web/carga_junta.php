<?php require_once('Connections/junta.php'); ?>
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

$colname_rsJunta = "-1";
if (isset($_GET['cedula'])) {
  $colname_rsJunta = $_GET['cedula'];
}
mysql_select_db($database_junta, $junta);
$query_rsJunta = sprintf("SELECT * FROM cedulas WHERE cedula = %s", GetSQLValueString($colname_rsJunta, "text"));
$rsJunta = mysql_query($query_rsJunta, $junta) or die(mysql_error());
$row_rsJunta = mysql_fetch_assoc($rsJunta);
$totalRows_rsJunta = mysql_num_rows($rsJunta);


?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
<script type="text/javascript">
<!--
function MM_goToURL() { //v3.0
  var i, args=MM_goToURL.arguments; document.MM_returnValue = false;
  for (i=0; i<(args.length-1); i+=2) eval(args[i]+".location='"+args[i+1]+"'");
}
//-->
</script>
</head>

<body>
<?php
//error_reporting(E_ALL ^ E_NOTICE);
require_once 'excelReader/excel_reader2.php';
$data = new Spreadsheet_Excel_Reader("excelReader/antiguos.xls");
//$data = new Spreadsheet_Excel_Reader("archivos/".$row_rsArchivo['archivo_cedulas']);



for($i=2;$i<=10000;$i++){

$cedula = $data->val($i,1);
$nombre = $data->val($i,2);

$nombre = utf8_encode($nombre);

	

if($cedula != ''){

		$actualizar=" INSERT INTO cedulas (cedula,nombre) VALUES ('$cedula','$nombre') ";
		mysql_query($actualizar,$junta) or die(mysql_error());

}//if
 
 
}//for

?>
</body>
</html>
<?php
mysql_free_result($rsJunta);

mysql_free_result($rsConfig);

mysql_free_result($rsZona);
?>