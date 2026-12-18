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

$nombre1 = $_GET['nombre1'];
$correo1 = $_GET['correo1'];
$nombre2 = $_GET['nombre2'];
$correo2 = $_GET['correo2'];
$id = $_GET['id'];
$id = str_pad($id,8,"0",STR_PAD_LEFT);



      include("class.phpmailer.php");
  
      include("class.smtp.php");

      $mail = new PHPMailer();
  
	  //$mail->IsSMTP();

      //$mail->SMTPAuth = true;
  
      //$mail->SMTPSecure = "ssl";

      //$mail->Host = "smtp.gmail.com";
	  $mail->Host = "localhost";

      //$mail->Port = 465;
	  $mail->Port = 25;
 
      //$mail->Username = "contactofoebbva@omegawebsystems.com";

      //$mail->Password = "omega.2007.";
	  
      $mail->From = "asambleafoe2016@foebbva.com";
   
      $mail->FromName = "ASAMBLEA FOE 2016";
	  
	  $mail->AddReplyTo("asambleafoe2016@foebbva.com","ASAMBLEA FOE 2016");
  
      $mail->Subject ="Confirmación registro delegado";
	  
	  //$mail->AddAttachment("resumenes/".$row_rsContactenos['resumen'], "".$row_rsContactenos['resumen']);
	  
      $mail->AltBody = "Señor(a)
	  <br /><br />
	  ".$nombre1."
	  <br /><br /><br />
Gracias por participar en el proceso de inscripción de delegados a la asamblea general ordinaria FOE 2016 y ejercer su derecho al voto. 
<br />
El número de registro de su inscripción es : ".$id."
<br /><br /><br />
Cordialmente
<br /><br />
Gerencia
<br />
FELEVAPAN";
						
      $mail->MsgHTML("Señor(a)
	  <br /><br />
	  ".$nombre1."
	  <br /><br /><br />
Gracias por participar en el proceso de inscripción de delegados a la asamblea general ordinaria FOE 2016 y ejercer su derecho al voto. 
<br />
El número de registro de su inscripción es : ".$id."
<br /><br /><br />
Cordialmente
<br /><br />
Gerencia
<br />
FELEVAPAN");
						
	  //$mail->AddAddress("sistemas@foebbva.com");	
	  //$mail->AddAddress("soporteomega@omegawebsystems.com");
	  if($correo1!=''){
	  $mail->AddAddress("".$correo1);	
	  }			
	  $mail->AddAddress("asambleafoe2016@foebbva.com");
	  //$mail->AddCC("".$email);
  
      $mail->IsHTML(true);
  
      if(!$mail->Send()) {
  		$mail->Send();
        echo "Error: " . $mail->ErrorInfo;
  
      } else {
  
        echo "Mensaje enviado correctamente";

      }

//////////////////////////////////////////////////////////////////////////

      $mail = new PHPMailer();
  
	  //$mail->IsSMTP();

      //$mail->SMTPAuth = true;
  
      //$mail->SMTPSecure = "ssl";

      //$mail->Host = "smtp.gmail.com";
	  $mail->Host = "localhost";

      //$mail->Port = 465;
	  $mail->Port = 25;
 
      //$mail->Username = "contactofoebbva@omegawebsystems.com";

      //$mail->Password = "omega.2007.";
	  
      $mail->From = "asambleafoe2016@foebbva.com";
   
      $mail->FromName = "ASAMBLEA FOE 2016";
	  
	  $mail->AddReplyTo("asambleafoe2016@foebbva.com","ASAMBLEA FOE 2016");
  
      $mail->Subject ="Confirmación registro delegado";
	  
	  //$mail->AddAttachment("resumenes/".$row_rsContactenos['resumen'], "".$row_rsContactenos['resumen']);
	  
      $mail->AltBody = "Señor(a)
	  <br /><br />
	  ".$nombre2."
	  <br /><br /><br />
Gracias por participar en el proceso de inscripción de delegados a la asamblea general ordinaria FOE 2016 y ejercer su derecho al voto. 
<br />
El número de registro de su inscripción es : ".$id."
<br /><br /><br />
Cordialmente
<br /><br />
Gerencia
<br />
FELEVAPAN";
						
      $mail->MsgHTML("Señor(a)
	  <br /><br />
	  ".$nombre2."
	  <br /><br /><br />
Gracias por participar en el proceso de inscripción de delegados a la asamblea general ordinaria FOE 2016 y ejercer su derecho al voto. 
<br />
El número de registro de su inscripción es : ".$id."
<br /><br /><br />
Cordialmente
<br /><br />
Gerencia
<br />
FELEVAPAN");
						
	  //$mail->AddAddress("sistemas@foebbva.com");	
	  //$mail->AddAddress("soporteomega@omegawebsystems.com");
	  if($correo2!=''){
	  $mail->AddAddress("".$correo2);	
	  }			
	  $mail->AddAddress("asambleafoe2016@foebbva.com");
	  //$mail->AddCC("".$email);
  
      $mail->IsHTML(true);
  
      if(!$mail->Send()) {
  		$mail->Send();
        echo "Error: " . $mail->ErrorInfo;
  
      } else {
  
        echo "Mensaje enviado correctamente";

      }

?>
</body>
</html>