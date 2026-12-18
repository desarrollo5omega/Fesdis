<?php
// Require the MXI classes
require_once ('../includes/mxi/MXI.php');
 
session_start();

?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
<link href="../estilosSWBBVA.css?v=<?php echo $v; ?>" rel="stylesheet" type="text/css" />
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



<div align="center">
  <p class="bienvenido_votacion2">Gracias por ejercer su derecho al voto.<br />
  Se ha enviado el certificado electoral a su correo electrónico</p>
  
    <p align="center">
      <?php
      mxi_includes_start("certificado_electoral.php");
      require(basename("certificado_electoral.php"));
      mxi_includes_end();
    ?>
    </p>
 
<input name="button" type="button" id="button" class="boton_votaciones2" onclick="window.location='https://www.fesdis.com.co';" value="Finalizar" />

	<?php if($_SESSION['id']!=''){ ?>
        <?php
		$nombre = $row_rsUsuario['nombre'];
        $email = $row_rsUsuario['correo'];
		//$email = $row_rsUsuario['correo'];
        $id = $row_rsVoto['id'];
        $id = str_pad($id,8,"0",STR_PAD_LEFT);
        
		if(1==1){
          mxi_includes_start("../envioVoto2.php");
          require(basename("../envioVoto2.php"));
          mxi_includes_end();
        }
		?>
    <?php } ?> 
    <p>&nbsp;</p>

</div>

</body>
</html>
