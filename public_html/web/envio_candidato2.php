<?php require_once('Connections/eleccionesBBVA.php'); ?>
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

$colname_rsRegistro = "-1";
if (isset($_GET['id'])) {
  $colname_rsRegistro = $_GET['id'];
}
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsRegistro = sprintf("SELECT * FROM registros2 WHERE id = %s", GetSQLValueString($colname_rsRegistro, "int"));
$rsRegistro = mysql_query($query_rsRegistro, $eleccionesBBVA) or die(mysql_error());
$row_rsRegistro = mysql_fetch_assoc($rsRegistro);
$totalRows_rsRegistro = mysql_num_rows($rsRegistro);

$id=$_GET['id'];
$nombre = $row_rsRegistro['nombre'];
$email = $row_rsRegistro['correo'];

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
$nombre = utf8_decode($nombre);

$anio = date("Y");
$asamblea = "Asamblea general ordinaria FELEVAPAN ".$anio;

$mensaje = "Señor(a)
	  <br /><br />
	  ".$nombre."
	  <br /><br /><br />
Gracias por participar en el proceso inscripción de candidatos para Organismos de Administración y Control de la ".$asamblea.".
<br />
Su número de registro es: ".$id."
<br /><br /><br />
Cordialmente
<br /><br />
Gerencia
<br />
FELEVAPAN";


      include("class.phpmailer.php");
      include("class.smtp.php");

      $mail = new PHPMailer();
  
	  $mail->IsSMTP();

      //$mail->SMTPAuth = true;
  
      //$mail->SMTPSecure = "ssl";

      $mail->Host = "localhost";
	  //$mail->Host = "localhost";

      $mail->Port = 25;
	  //$mail->Port = 25;
 
      //$mail->Username = "asambleafoe2016@foebbva.com";

      //$mail->Password = "Foebbva2016";
 
      $mail->From = "asamblea@felevapan.com";
   
      $mail->FromName = "ASAMBLEA FELEVAPAN ".$anio;
	  
	  $mail->AddReplyTo("asamblea@felevapan.com","ASAMBLEA FELEVAPAN ".$anio);	  
  
      $mail->Subject ="Confirmación registro candidato Organismo Administración y Control";
	  
	  //$mail->AddAttachment("resumenes/".$row_rsContactenos['resumen'], "".$row_rsContactenos['resumen']);
	  
      $mail->AltBody = "".$mensaje;
						
      $mail->MsgHTML("".$mensaje);
						
	  //$mail->AddAddress("sistemas@foebbva.com");	
	  $mail->AddBCC("soporteomega@omegawebsystems.com");
	  if($email!=''){
	  	$mail->AddAddress("".$email);	
	  }
	  //$mail->AddCC("".$email);
  
      $mail->IsHTML(true);

if(1==1){  
      if(!$mail->Send()) {
  		$mail->Send();
        echo "Error: " . $mail->ErrorInfo;
  
      } else {
  
        //echo "Mensaje enviado correctamente";

      }
}

?>
</body>
</html>
<?php
mysql_free_result($rsRegistro);
?>