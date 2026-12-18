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
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
</head>

<body>
<?php  

//$nombre = $_GET['nombre'];
//$correo = $_GET['correo'];
//$id = $_GET['id'];
$anio = date("Y");

if($_GET['tipo']==1){
	$aux = " en el formulario de junta directiva ";
}
if($_GET['tipo']==2){
	$aux = " en el formulario de Comité de control social ";
}
if($_GET['tipo']==3){
	$aux = " en el formulario de Comité de apelaciones ";
}
if($_GET['tipo']==4){
	$aux = " en el formulario de Revisoría Fiscal ";
}

$mensaje = "
Felicitaciones, su inscripción ".$aux." ha sido registrada con el número ".$id."
<br />
<br />
ASAMBLEA FELEVAPAN
";

if($_GET['tipo']==4){
	$mensaje = "
	Felicitaciones, su inscripción ".$aux." ha sido registrada con el número ".$id."
	<br />
	<br />
	ASAMBLEA FELEVAPAN
	";
}

if($_GET['tipo']==1){
	$asunto = "Inscripción Nº ".$id." candidatos Junta Directiva FELEVAPAN $anio";
}
if($_GET['tipo']==2){
	$asunto = "Inscripción Nº ".$id." candidatos Comité de control social FELEVAPAN $anio";
}
if($_GET['tipo']==3){
	$asunto = "Inscripción Nº ".$id." candidatos Comité de apelaciones FELEVAPAN $anio";
}
if($_GET['tipo']==4){
	$asunto = "Inscripción Nº ".$id." candidatos Revisoría fiscal FELEVAPAN $anio";
}


      include("class.phpmailer.php");  
      include("class.smtp.php");

      $mail = new PHPMailer();

	if(1==0){  
	  $mail->IsSMTP();
      $mail->Host = "localhost";
      $mail->Port = 25;
	}
	if(1==1){
	  $mail->IsSMTP();
      $mail->SMTPAuth = true;
      $mail->SMTPSecure = "tls";
      $mail->Host = "smtp.gmail.com";
      $mail->Port = 587;
      $mail->Username = "elecciones@omegawebsystems.com";
      $mail->Password = "admin.2008";	  
	}	  
      
	  $mail->From = "asamblea@felevapan.com";
      $mail->FromName = "ASAMBLEA FELEVAPAN ".$anio; 
	  $mail->AddReplyTo("asamblea@felevapan.com","ASAMBLEA FELEVAPAN ".$anio);	  
	  
      $mail->Subject = "".$asunto;
	  
	  //$mail->AddAttachment("junta/ACEPTACION_DE_POSTULACION_A_CARGOS_2016.pdf", "ACEPTACION_DE_POSTULACION_A_CARGOS_2016.pdf");
	  
      $mail->AltBody = "".$mensaje;
  
      $mail->MsgHTML("".$mensaje);
						
	
	$mail->AddBCC("soporteomega@omegawebsystems.com");
	//$mail->AddAddress("asambleafoe2016@foebbva.com");
	
	$mail->AddAddress("".$correo);
	
	if($correo1!=""){
		$mail->AddCC("".$correo1);
	}
	if($correo2!=""){
		$mail->AddCC("".$correo2);
	}
	if($correo3!=""){
		$mail->AddCC("".$correo3);
	}
	if($correo4!=""){
		$mail->AddCC("".$correo4);
	}
	if($correo5!=""){
		$mail->AddCC("".$correo5);
	}
	if($correo6!=""){
		$mail->AddCC("".$correo6);
	}
	if($correo7!=""){
		$mail->AddCC("".$correo7);
	}
	if($correo8!=""){
		$mail->AddCC("".$correo8);
	}							
	if($correo9!=""){
		$mail->AddCC("".$correo9);
	}  	
	if($correo10!=""){
		$mail->AddCC("".$correo10);
	}

  
      $mail->IsHTML(true);
  
      if(!$mail->Send()) {
  		$mail->Send();
        echo "Error: " . $mail->ErrorInfo;
  
      } else {
  
        //echo "Mensaje enviado correctamente";

      }

?>

</body>
</html>