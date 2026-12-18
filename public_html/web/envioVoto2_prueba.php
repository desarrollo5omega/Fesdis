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

$colname_rsVoto = "-1";
if (isset($_GET['id'])) {
  $colname_rsVoto = $_GET['id'];
}
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsVoto = sprintf("SELECT * FROM resultados WHERE id = %s", GetSQLValueString($colname_rsVoto, "int"));
$rsVoto = mysql_query($query_rsVoto, $eleccionesBBVA) or die(mysql_error());
$row_rsVoto = mysql_fetch_assoc($rsVoto);
$totalRows_rsVoto = mysql_num_rows($rsVoto);


$colname_rsUsuario = "-1";
if (isset($row_rsVoto['usuario'])) {
  $colname_rsUsuario = $row_rsVoto['usuario'];
}
mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsUsuario = sprintf("SELECT * FROM usuarios_elecciones WHERE id = %s", GetSQLValueString($colname_rsUsuario, "int"));
$rsUsuario = mysql_query($query_rsUsuario, $eleccionesBBVA) or die(mysql_error());
$row_rsUsuario = mysql_fetch_assoc($rsUsuario);
$totalRows_rsUsuario = mysql_num_rows($rsUsuario);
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
        $nombre = $row_rsUsuario['nombre'];
        $email = $row_rsUsuario['correo'];
        $id = $row_rsVoto['id'];
        $id = str_pad($id,8,"0",STR_PAD_LEFT);


$nombre = utf8_decode($nombre);

$anio = date("Y");
$asamblea = "Asamblea general ordinaria Fondo de Empleados ICONTEC ".$anio;

$mensaje = "Señor(a)
	  <br /><br />
	  ".$nombre."
	  <br /><br /><br />
Gracias por participar en el proceso electoral a la elección de delegados a la ".$asamblea." y ejercer su derecho al voto.
<br />
El número de registro de su voto es : ".$id."
<br /><br /><br />
Cordialmente
<br /><br />
Gerencia
<br />
Fondo de Empleados ICONTEC";


      include("class.phpmailer.php");
      include("class.smtp.php");

      $mail = new PHPMailer();
  
	  $mail->IsSMTP();
      $mail->SMTPAuth = true;
      $mail->SMTPSecure = "ssl";
      $mail->Host = "smtp.gmail.com";
      $mail->Port = 465;
      $mail->Username = "elecciones@omegawebsystems.com";
      $mail->Password = "admin.2008";
 
      $mail->From = "asamblea@colaborar.org.co";
   
      $mail->FromName = "ASAMBLEA Fondo de Empleados ICONTEC ".$anio;
	  
	  $mail->AddReplyTo("asamblea@colaborar.org.co","ASAMBLEA Fondo de Empleados ICONTEC ".$anio);	  
  
      $mail->Subject ="Confirmación de voto - Fondo de Empleados ICONTEC";
	  
	  //$mail->AddAttachment("resumenes/".$row_rsContactenos['resumen'], "".$row_rsContactenos['resumen']);
	  
      $mail->AltBody = "".$mensaje;
						
      $mail->MsgHTML("".$mensaje);
						
	  //$mail->AddAddress("sistemas@foebbva.com");	
	  $mail->AddBCC("soporteomega@omegawebsystems.com");
	  //$mail->AddBCC("fondoempleadosicontec@omegawebsystems.com");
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
  
        echo "Mensaje enviado correctamente";

      }
}

?>
</body>
</html>