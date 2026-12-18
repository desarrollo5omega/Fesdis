<?php require_once('../Connections/eleccionesBBVA.php'); ?>
<?php date_default_timezone_set('America/Bogota'); ?>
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

/*
$id = $_POST['usuario'];
if($_GET['id']!=''){
	$id = $_GET['id'];
}
*/

$colname_rsUsuario = "-1";
if (isset($_SESSION['id'])) {
  $colname_rsUsuario = $_SESSION['id'];
}
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsUsuario = sprintf("SELECT * FROM usuarios_elecciones WHERE id = %s", GetSQLValueString($colname_rsUsuario, "int"));
$rsUsuario = mysql_query($query_rsUsuario, $eleccionesBBVA) or die(mysql_error());
$row_rsUsuario = mysql_fetch_assoc($rsUsuario);
$totalRows_rsUsuario = mysql_num_rows($rsUsuario);

mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsVotacion = "SELECT * FROM votacion";
$rsVotacion = mysql_query($query_rsVotacion, $eleccionesBBVA) or die(mysql_error());
$row_rsVotacion = mysql_fetch_assoc($rsVotacion);
$totalRows_rsVotacion = mysql_num_rows($rsVotacion);

$anio = date("Y");
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
<link href="../estilosSWBBVA.css?v=<?php echo $v; ?>" rel="stylesheet" type="text/css" />
<script type="text/javascript">
<!--
function MM_validateForm() { //v4.0
  if (document.getElementById){
    var i,p,q,nm,test,num,min,max,errors='',args=MM_validateForm.arguments;
    for (i=0; i<(args.length-2); i+=3) { test=args[i+2]; val=document.getElementById(args[i]);
      if (val) { nm=val.name; if ((val=val.value)!="") {
        if (test.indexOf('isEmail')!=-1) { p=val.indexOf('@');
          if (p<1 || p==(val.length-1)) errors+='- '+nm+' must contain an e-mail address.\n';
        } else if (test!='R') { num = parseFloat(val);
          if (isNaN(val)) errors+='- '+nm+' must contain a number.\n';
          if (test.indexOf('inRange') != -1) { p=test.indexOf(':');
            min=test.substring(8,p); max=test.substring(p+1);
            if (num<min || max<num) errors+='- '+nm+' must contain a number between '+min+' and '+max+'.\n';
      } } } else if (test.charAt(0) == 'R') errors += '- '+nm+' is required.\n'; }
    } if (errors) alert('The following error(s) occurred:\n'+errors);
    document.MM_returnValue = (errors == '');
} }
//-->
</script>
<script type="text/javascript">
function validar(){

var error = '';
	if(document.getElementById('cedula').value == ''){
		error = error + '<?php echo utf8_encode('La Identificación es requerida'); ?>\n';
	}
	if(document.getElementById('clave').value == ''){
		error = error + '<?php echo utf8_encode('La Clave es requerida'); ?>\n';
	}
	
	if(error == ''){
		document.form1.submit();
	}else{
		alert(error);
	}
	
}
</script>
<?php if($_GET['error']==1){?>
<script type="text/javascript">
alert('<?php echo utf8_encode('Identificación y clave invalidas'); ?>');
</script>
<?php }?>
<?php if($row_rsUsuario['estado']==1){?>
<script type="text/javascript">

alert('El usuario ya voto');
document.location = 'elecciones.php';
</script>
<?php }?>
<?php 
	$hoy = date('Y-m-d H:i:s');
	if($hoy >= $row_rsVotacion['fecha_final']){
?>
<script type="text/javascript">
alert('<?php echo utf8_encode("El proceso electoral para la elección  de delegados a la Asamblea General Ordinaria del FELEVAPAN ".$anio." ha Finalizado."); ?>');
document.location = 'elecciones.php';
</script>
<?php }?>
<?php 
	if($hoy < $row_rsVotacion['fecha_inicio']){
?>
<script type="text/javascript">
alert('<?php echo utf8_encode("El proceso electoral para la elección de Delegados a la Asamblea General Ordinaria del FELEVAPAN ".$anio." no ha iniciado."); ?>');
document.location = 'elecciones.php';
</script>
<?php }?>
</head>

<body>
<form id="form1" name="form1" method="post" action="validar2.php">
  <table width="776" border="0" align="center" cellpadding="0" cellspacing="0">
    <tr>
      <td><img src="Title/title-1.png" width="776" height="142" />        
      </td>
    </tr>
  </table>
  <table width="375" border="0" align="center" cellpadding="0" cellspacing="0">
    <tr>
      <td height="215" background="Title/Login - copia.png"><br />
          <br />
        <table border="0" align="center" cellpadding="3" cellspacing="0" class="contenidos12">
        <tr>
          <td class="cupo"><div align="left">Identificaci&oacute;n:</div></td>
          <td><div align="left">
            <input name="cedula" type="text" id="cedula" size="24" />
          </div></td>
        </tr>
        <tr>
          <td class="cupo"><div align="left">Contrase&ntilde;a:</div></td>
          <td><div align="left">
            <input name="clave" type="password" id="clave" size="24" />
          </div></td>
        </tr>
      </table></td>
    </tr>
  </table>
  <p align="center">
    <input type="button" name="continuar" id="continuar" value="Confirmar" onclick="validar();" />
    <input type="hidden" name="votacion" id="votacion" value="<?php echo $_POST['votacion']; ?>" />
    <input type="hidden" name="usuario" id="usuario" value="<?php echo $id; ?>" />
    <input type="hidden" name="candidato" id="candidato" value="<?php echo $_POST['candidato']; ?>" />
    <input type="hidden" name="opinion" id="opinion" value="<?php echo $_POST['opinion']; ?>" />
    <input type="hidden" name="zona" id="zona" value="<?php echo $row_rsUsuario['zona']; ?>" />

  </p>
</form>
<?php //echo 'usuario '.$id.'<br />'; ?>
<?php //echo 'candidato '.$_POST['candidato'].'<br />'; ?>
<?php //echo 'opinion '.$_POST['opinion'].'<br />'; ?>
</body>
</html><?php
mysql_free_result($rsUsuario);
?>
