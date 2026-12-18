<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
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
ob_start();
mxi_includes_start("elecciones/certificado_electoral.php");
require(basename("elecciones/certificado_electoral.php"));
mxi_includes_end();
$certificado = ob_get_contents();
ob_end_clean();


$nombre = utf8_decode($nombre);

$anio = date("Y");
$asamblea = "Asamblea general ordinaria Fondo de Empleados FESDIS ".$anio;

$mensaje = "Señor(a)
	  <br /><br />
	  ".$nombre."
	  <br /><br /><br />
Gracias por participar en el proceso electoral a la elección de delegados a la ".$asamblea." y ejercer su derecho al voto.
<br />
<br /><br />".$certificado."
<br /><br /><br />
Cordialmente
<br /><br />
Gerencia
<br />
Fondo de Empleados FESDIS";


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
 
      $mail->From = "elecciones@omegawebsystems.com";
   
      $mail->FromName = "ASAMBLEA Fondo de Empleados FESDIS ".$anio;
	  
	  $mail->AddReplyTo("elecciones@omegawebsystems.com","ASAMBLEA Fondo de Empleados FESDIS ".$anio);	  
  
      $mail->Subject ="Confirmación de voto - Fondo de Empleados FESDIS";
	  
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
  
        //echo "Mensaje enviado correctamente";

      }
}

?>
</body>
</html>