<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
</head>
<body>
<style>
.pasos_votaciones{
color:#269cd8;
}
.fondo_verde{
background:#269cd8;
}
.bienvenido_votacion, .bienvenido_votacion2, .bienvenido_votacion3{
color:#269cd8;
}

.div_azul{
background:#269cd8 !important;
}

.fondo_header{
margin-bottom: 0px;
padding: 0px;
}

.boton_votaciones2{
background:#269cd8;
}
</style>
<div align="center">
	<?php if($_GET['mod']=="" or $_GET['mod']=="login"){ ?>
    	<div align="center" class="pasos_votaciones">Paso <?php echo $paso; ?> de 5</div>
    <?php }else{?>
    	<div align="right" class="pasos_votaciones2"><div class="fondo_verde">Paso <?php echo $paso; ?> / 5</div></div>
    <?php }?>
</div>
</body>
</html>
