<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
<link href="estilosSWBBVA.css?v=<?php echo $v; ?>" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="jscripts/jquery.min.js"></script>
</head>

<body>


<script type="text/javascript">
	function consulta(){
		var cedula=document.getElementById('documento').value;
		var d = new Date();
		var n = d.getTime(); 
		$('#div_consulta').load("consulta.php?cedula="+cedula+"&f="+n);

	}
	function retorno(nombre,zona,zona1){
	
		if(zona=="1"){
			zona1 = "DESARROLLOS CAMPESINOS";
		}
		if(zona=="2"){
			zona1 = "DISTRIBUIDORES";
		}
		if(zona=="13"){
			zona1 = "LEVACOL SAS";
		}
		if(zona=="3"){
			zona1 = "LEVAPAN BOGOTA";
		}
		if(zona=="4"){
			zona1 = "LEVAPAN CALI";
		}
		if(zona=="5"){
			zona1 = "LEVAPAN COSTA";
		}
		if(zona=="6"){
			zona1 = "LEVAPAN MEDELLIN";
		}
		if(zona=="7"){
			zona1 = "LEVAPAN OTROS DISTRITOS";
		}
		if(zona=="8"){
			zona1 = "LEVAPAN TULUA";
		}
		if(zona=="9"){
			zona1 = "LEVAPAN TUNJA - BUCARAMANGA";
		}			
		if(zona=="10"){
			zona1 = "PANAL";
		}			
		if(zona=="11"){
			zona1 = "POR EXTENSION";
		}																
		if(zona=="12"){
			zona1 = "T-VAPAN";
		}	
			
		if(nombre!=''){
			document.getElementById('nombre').value=nombre.replace('Ã‘','Ñ');
			document.getElementById('zona').value=zona;
			document.getElementById('zona1').value=zona1;
			document.getElementById('error_validar').style.display='none';
		}else{
			document.getElementById('error_validar').style.display='';
			document.getElementById('nombre').value="";
			document.getElementById('zona').value="";
			document.getElementById('zona1').value="";			
		}	
	}	
</script>

<style>
input[type='number'] {
    -moz-appearance:textfield;
}

input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
    -webkit-appearance: none;
}

.campo{
width:200px;
}

*{
font-family: Verdana, Arial, Helvetica, sans-serif;
}
</style>

<?php 
$hoy = date("Y-m-d H:i:s");
if($hoy <= "2017-03-07 14:00:00"){
?>
<form id="form1" name="form1" method="post" action="guardar_candidato.php">
  <p align="center"><strong>Inscripci&oacute;n de candidatos Organismos de control Asamblea Felevapan 2017-2018</strong></p>

<div align="center">
<div style="max-width:800px;" align="justify">
De acuerdo con la Resoluci&oacute;n No 004 del 15 de febrero de 2017, me permito postularme para participar como candidato para organos de administraci&oacute;n y control de la Asamblea General de delegados 2017 Felevapan.</div>  
</div>

  <br />
  <br />
  <table border="0" align="center" cellpadding="4" cellspacing="0">
    <tr>
      <td>Documento</td>
      <td><label>
        <input type="number" name="documento" id="documento" class="campo" onchange="consulta();"  onkeyup="consulta();"  required />
      </label></td>
    </tr>
    <tr>
      <td>Nombre</td>
      <td><label>
        <input type="text" name="nombre" id="nombre" class="campo" readonly="readonly" required />
      </label></td>
    </tr>
    <tr>
      <td>Zona</td>
      <td><label>
        <input type="text" name="zona1" id="zona1" class="campo" readonly="readonly" required />
        <input type="hidden" name="zona" id="zona" />
      </label></td>
    </tr>
    <tr>
      <td>Correo</td>
      <td><label>
        <input type="email" name="correo" id="correo" class="campo" required />
      </label></td>
    </tr>
    <tr>
      <td>Celular</td>
      <td><label>
        <input type="number" name="celular" id="celular" class="campo" required />
      </label></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td><label>

        <div align="right">
          <input type="submit" name="enviar" id="enviar" value="Enviar" />
          </div>
      </label></td>
    </tr>
  </table>
</form>
<?php } else {?>
<div align="center" id="error_validar" class="caja_error">Inscripci&oacute;n finalizada</div>
<?php }?>

<div align="center" id="error_validar" style="display:none;" class="caja_error">El documento no es v&aacute;lido</div>

<?php if($_GET['error']==2){ ?>
<div align="center" id="error_validar" class="caja_error">Todos los campos son obligatorios</div>
<?php }?>

<div id="div_consulta"></div>

<div style="height:50px;"></div>
<div align="center" class="contenidos10" style="display:none;">Si  la zona asignada esta errada favor enviar un correo a <a href="mailto:fondodeempleados@levapan.com">fondodeempleados@levapan.com</a></div>


</body>
</html>
