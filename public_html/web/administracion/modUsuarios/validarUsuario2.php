<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>

</head>

<body >

<?php  

$usuario = $_GET['usuario'];
$password = $_GET['password'];
$email = $_GET['correo'];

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
	  
      $mail->From = "contactofoebbva@foebbva.com";
   
      $mail->FromName = "contactofoebbva";
	  
	  $mail->AddReplyTo("".$email,"".$nombre);
  
      $mail->Subject ="Activación de cuenta en foebbva.com";
	  
	  //$mail->AddAttachment("resumenes/".$row_rsContactenos['resumen'], "".$row_rsContactenos['resumen']);
	  
      $mail->AltBody = "Su cuenta en foebbva.com ha sido activada, por favor ingrese con los siguientes datos: <br><br>
						<strong>Usuario:</strong> ".$usuario."<br>
						<strong>Contraseña:</strong> ".$password."<br><br />
						ingresando a la siguiente direccion:  <a href= http://www.foebbva.com/login.php>http://www.foebbva.com/login.php</a>
						";
  
      $mail->MsgHTML("Su cuenta en foebbva.com ha sido activada, por favor ingrese con los siguientes datos: <br><br>
						<strong>Usuario:</strong> ".$usuario."<br>
						<strong>Contraseña:</strong> ".$password."<br><br>
						ingresando a la siguiente direccion:  <a href= http://www.foebbva.com/login.php>http://www.foebbva.com/login.php</a>
						");
						
						
/*  do {   
	
		$destino=$row_rsCorreos['correo'];
		if ($destino!= '')
		{
		  $mail->AddAddress("$destino");
		} 
	
	} 
	while ($row_rsCorreos = mysql_fetch_assoc($rsCorreos));  */
	
	$mail->AddAddress("".$email);
  
  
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