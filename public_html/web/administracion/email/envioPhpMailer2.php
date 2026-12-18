<?php require_once('../../Connections/conexion.php'); ?>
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

$colname_rsUsuarios = "-1";
if (isset($_GET['correo'])) {
  $colname_rsUsuarios = $_GET['correo'];
}
mysql_select_db($database_conexion, $conexion);
$query_rsUsuarios = sprintf("SELECT * FROM usuarios WHERE correo = %s", GetSQLValueString($colname_rsUsuarios, "text"));
$rsUsuarios = mysql_query($query_rsUsuarios, $conexion) or die(mysql_error());
$row_rsUsuarios = mysql_fetch_assoc($rsUsuarios);
$totalRows_rsUsuarios = mysql_num_rows($rsUsuarios);
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin t&iacute;tulo</title>
<script type="text/javascript">
<!--
function MM_goToURL() { //v3.0
  var i, args=MM_goToURL.arguments; document.MM_returnValue = false;
  for (i=0; i<(args.length-1); i+=2) eval(args[i]+".location='"+args[i+1]+"'");
}
//-->
</script>
<link href="../css/administracion.css" rel="stylesheet" type="text/css" />
</head>

<body style="background:#FFFFFF;" >

<div align="center" class="textosOlvidologin">
  <?php
if($row_rsUsuarios['id_usu']){
$nombre= $row_rsUsuarios['nombre'];
$usuario=$row_rsUsuarios['usuario'];
$contrasena=$row_rsUsuarios['contrasena'];
$correo=$row_rsUsuarios['correo'];


      include("class.phpmailer.php");
  
      include("class.smtp.php");

      $mail = new PHPMailer();

      $mail->Host = "localhost";

      //$mail->From = "Olvidopass@omegawebsystems";
   
      $mail->FromName = "Administracion Omega";
	  
	  //$mail->AddReplyTo("info@prueba.com","Informacion");
  
      $mail->Subject = "Contacto desde .O. CSM OMEGA .O.";
	  
	  //$mail->AddAttachment("resumenes/".$row_rsContactenos['resumen'], "".$row_rsContactenos['resumen']);
	  $mens="Buen Día ".$nombre."<br />

En respuesta a la solicitud de su contraseña en nuestro sistema  su  información es:<br />
Usuario:".$usuario."<br />
Contraseña:".$contrasena."<br />";
      $mail->AltBody = $mens;
  
      $mail->MsgHTML($mens);
    
      $mail->AddAddress("".$correo);
  
      $mail->IsHTML(true);
      if(!$mail->Send()) {
        echo "Error: " . $mail->ErrorInfo;
      } else {
        echo "Se ha enviado al Correo su <br />
usuario y contraseña.<br /><br />

<a class='botonold' href='../index.php' target='_top'>Volver</a> ";
      }
}else{
echo"Lo sentimos pero ese correo no se 
<br /> encuentra en nuestro sistema.";

}
?></div>
</body>
</html>
<?php
mysql_free_result($rsUsuarios);
?>