<?php require_once('../Connections/eleccionesBBVA.php'); ?>
<?php
// Load the common classes
require_once('../includes/common/KT_common.php');

// Load the tNG classes
require_once('../includes/tng/tNG.inc.php');

// Make a transaction dispatcher instance
$tNGs = new tNG_dispatcher("");

// Make unified connection variable
$conn_eleccionesBBVA = new KT_connection($eleccionesBBVA, $database_eleccionesBBVA);

?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
<link href="../includes/skins/mxkollection3.css" rel="stylesheet" type="text/css" media="all" />
<script src="../includes/common/js/base.js" type="text/javascript"></script>
<script src="../includes/common/js/utility.js" type="text/javascript"></script>
<script src="../includes/skins/style.js" type="text/javascript"></script>
<?php echo $tNGs->displayValidationRules();?>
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
<?php if($_GET['error']==2){?>
<script type="text/javascript">
alert('<?php echo utf8_encode('El usuario no se encuentra habilitado o se encuentra bloqueado temporalmente'); ?>');
</script>
<?php }?>
<?php if($_GET['error']==3){?>
<script type="text/javascript">
alert('<?php echo utf8_encode('El usuario ya votó'); ?>');
</script>
<?php }?>
</head>

<body>
<div align="center">
	<img src="https://fesdis.com.co/images/logogrande.png" class="logo_login" height="100" style="max-width:100%;"  />
    <form method="post" id="form1" name="form1"  action="validar.php">
      <div align="center" class="caja_login">
        <div class="blanco_login">INGRESO USUARIO</div>
        <table border="0" align="center" cellpadding="3" cellspacing="0" class="contenidos14">
          <tr>
            <td><div align="left"><img src="imagenes/nuevo2/usuario.png" width="20" height="23" /></div></td>
            <td><div align="left">
              <input name="cedula" type="number" id="cedula" placeholder="Identificaci&oacute;n" size="24" class="campo_votacion" />
            </div></td>
          </tr>
          <tr>
            <td><div align="left"><img src="imagenes/nuevo2/clave.png" width="20" height="23" /></div></td>
            <td><div align="left">
              <input name="clave" type="password" id="clave" placeholder="Contrase&ntilde;a" size="24" class="campo_votacion" />
            </div></td>
          </tr>
        </table>
        <div class="blanco_login2">Recuerde digitar su documento de identificaci&oacute;n<br />
        sin puntos ni espacios</div>
        <p>
          <input type="button" name="ingresar" id="ingresar" class="boton_votaciones" value="Ingresar" onclick="validar();" />
        </p>
      </div>
    </form>
</div>
<br />
<p align="center" style="display:none;"><a href="tutorial.ppsx" target="_blank">&iquest;No sabes c&oacute;mo votar?</a></p>
</body>
</html>
