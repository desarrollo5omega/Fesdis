<?php
//MX Widgets3 include
require_once('../includes/wdg/WDG.php');
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xmlns:wdg="http://ns.adobe.com/addt">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
<link href="../estilosSWBBVA.css?v=<?php echo $v; ?>" rel="stylesheet" type="text/css" />
<script>
function validarEmail(valor){
    re=/^[_a-z0-9-]+(.[_a-z0-9-]+)*@[a-z0-9-]+(.[a-z0-9-]+)*(.[a-z]{2,3})$/
    if(!re.exec(valor))    {
        alert("La <?php echo utf8_encode('dirección'); ?> de email '" + valor + "' es incorrecta.");
		return false;
    }else{
        return true;
    }
}

</script>
<script type="text/javascript">
function validar(){
var error = '';
	if(document.getElementById('fecha').value == ''){
		error = error + 'Fecha es obligatoria';
	}
	if(document.getElementById('cedula1').value == ''){
		error = error + '<?php echo utf8_encode('Cédula delegado es obligatoria\n'); ?>';
		document.getElementById('cedula1_e').style.display='';
	}else{
		document.getElementById('cedula1_e').style.display='none';
	}
	if(document.getElementById('nombre1').value == ''){
		error = error + 'Nombre delegado es obligatorio\n';
		document.getElementById('nombre1_e').style.display='';
	}else{
		document.getElementById('nombre1_e').style.display='none';
	}
/*	if(document.getElementById('ubicacion1').value == ''){
		error = error + '<?php //echo utf8_encode('Ubicación delegado es obligatoria\n'); ?>';
		document.getElementById('ubicacion1_e').style.display='';
	}else{
		document.getElementById('ubicacion1_e').style.display='none';
	}
	if(document.getElementById('telefono1').value == ''){
		error = error + '<?php //echo utf8_encode('Teléfono fijo delegado es obligatorio\n'); ?>';
		document.getElementById('telefono1_e').style.display='';
	}
	else{
		document.getElementById('telefono1_e').style.display='none';
	}
	if(document.getElementById('celular1').value == ''){
		error = error + '<?php //echo utf8_encode('Celular delegado es obligatorio\n'); ?>';
		document.getElementById('celular1_e').style.display='';
	}
	else{
		document.getElementById('celular1_e').style.display='none';
	}
*/	
	if(document.getElementById('correo1').value == ''){
		error = error + '<?php echo utf8_encode('correo electrónico delegado es obligatorio\n'); ?>';
		document.getElementById('correo1_e').style.display='';
	}
	else{
		document.getElementById('correo1_e').style.display='none';
	}	
	if(document.getElementById('zona1').value == ''){
		error = error + '<?php echo utf8_encode('Zona delegado es obligatoria\n'); ?>';
		document.getElementById('zona1_e').style.display='';
	}
	else{
		document.getElementById('zona1_e').style.display='none';
	}
/*	
	if(document.getElementById('descripcion1').value == ''){
		error = error + '<?php //echo utf8_encode('Descripción delegado es obligatoria\n'); ?>';
		document.getElementById('descripcion1_e').style.display='';
	}
	else{
		document.getElementById('descripcion1_e').style.display='none';
	}	
	if(document.getElementById('sucursal1').value == ''){
		error = error + '<?php //echo utf8_encode('Sucursal delegado es obligatoria\n'); ?>';
		document.getElementById('sucursal1_e').style.display='';
	}
	else{
		document.getElementById('sucursal1_e').style.display='none';
	}	
	if(document.getElementById('dependencia1').value == ''){
		error = error + '<?php //echo utf8_encode('Dependencia delegado es obligatoria\n'); ?>';
		document.getElementById('dependencia1_e').style.display='';
	}	
	else{
		document.getElementById('dependencia1_e').style.display='none';
	}
*/	
	if(document.getElementById('cedula2').value == ''){
		error = error + '<?php echo utf8_encode('Cédula suplente es obligatoria\n'); ?>';
		document.getElementById('cedula2_e').style.display='';
	}
	else{
		document.getElementById('cedula2_e').style.display='none';
	}	
	if(document.getElementById('nombre2').value == ''){
		error = error + 'Nombre suplente es obligatorio\n';
		document.getElementById('nombre2_e').style.display='';
	}
	else{
		document.getElementById('nombre2_e').style.display='none';
	}
/*	
	if(document.getElementById('ubicacion2').value == ''){
		error = error + '<?php //echo utf8_encode('Ubicación suplente es obligatoria\n'); ?>';
		document.getElementById('ubicacion2_e').style.display='';
	}
	else{
		document.getElementById('ubicacion2_e').style.display='none';
	}
	if(document.getElementById('telefono2').value == ''){
		error = error + '<?php //echo utf8_encode('Teléfono fijo suplente es obligatorio\n'); ?>';
		document.getElementById('telefono2_e').style.display='';
	}
	else{
		document.getElementById('telefono2_e').style.display='none';
	}
	if(document.getElementById('celular2').value == ''){
		error = error + '<?php //echo utf8_encode('Celular suplente es obligatorio\n'); ?>';
		document.getElementById('celular2_e').style.display='';
	}
	else{
		document.getElementById('celular2_e').style.display='none';
	}
*/	
	if(document.getElementById('correo2').value == ''){
		error = error + '<?php echo utf8_encode('correo electrónico suplente es obligatorio\n'); ?>';
		document.getElementById('correo2_e').style.display='';
	}
	else{
		document.getElementById('correo2_e').style.display='none';
	}
	if(document.getElementById('zona2').value == ''){
		error = error + '<?php echo utf8_encode('Zona suplente es obligatoria\n'); ?>';
		document.getElementById('zona2_e').style.display='';
	}
	else{
		document.getElementById('zona2_e').style.display='none';
	}
/*	
	if(document.getElementById('descripcion2').value == ''){
		error = error + '<?php //echo utf8_encode('Descripción suplente es obligatoria\n'); ?>';
		document.getElementById('descripcion2_e').style.display='';
	}
	else{
		document.getElementById('descripcion2_e').style.display='none';
	}	
	if(document.getElementById('sucursal2').value == ''){
		error = error + '<?php //echo utf8_encode('Sucursal suplente es obligatoria\n'); ?>';
		document.getElementById('sucursal2_e').style.display='';
	}
	else{
		document.getElementById('sucursal2_e').style.display='none';
	}	
	if(document.getElementById('dependencia2').value == ''){
		error = error + '<?php //echo utf8_encode('Dependencia suplente es obligatoria\n'); ?>';
		document.getElementById('dependencia2_e').style.display='';
	}
	else{
		document.getElementById('dependencia2_e').style.display='none';
	}								

*/

var zona1 = document.getElementById('zona1').value;
var zona2 = document.getElementById('zona2').value;
var cedula1 = document.getElementById('cedula1').value;
var cedula2 = document.getElementById('cedula2').value;


//validar zonas
if(zona1 != zona2 && zona1!='' && zona2 !=''){
	alert('El delegado y el suplente no pertenecen a la misma zona');
	error = error + 'El delegado y el suplente no pertenecen a la misma zona';
}
if(zona1 == '' && cedula1 != ''){
alert('<?php echo utf8_encode('La cédula del delegado principal no se encuentra habilitada para la inscripción,\ndebe contactar al FELEVAPAN 327 53 00 al comité electoral.');?>'); 
}
if(zona2 == '' && cedula2 != ''){
alert('<?php echo utf8_encode('La cédula del delegado suplente no se encuentra habilitada para la inscripción,\ndebe contactar al FELEVAPAN 327 53 00 al comité electoral.');?>');
}

if(cedula1==cedula2 && cedula1!='' && cedula2!=''){
alert('El delegado y el suplente debe ser diferentes');
error = error + 'El delegado y el suplente debe ser diferentes\n';
}


//validar correos
var correo1 = document.getElementById('correo1').value;
var correo2 = document.getElementById('correo2').value;
if(correo1!=''){
var c1 = validarEmail(correo1);}
if(correo2!=''){
var c2 = validarEmail(correo2);}
if(c1 === false || c2 === false){
	error = error+' correo invalido';
}



	if(error != ''){
	//alert(error);
	}else{
	document.form1.submit();
	}
	
}
</script>
<script language="javascript">
	function consulta1(){
		cedula=document.getElementById('cedula1').value;
		document.getElementById('frameConsulta1').src="consulta.php?cedula="+cedula+"&delegado=1";
	}
	function consulta2(){
		cedula=document.getElementById('cedula2').value;
		document.getElementById('frameConsulta2').src="consulta.php?cedula="+cedula+"&delegado=0";
	}	
	function retorno(zona,nombrezona,delegado,empresa){
	
		if(zona !=0){
			if(delegado==1){
				document.getElementById('zona1').value = zona;
				document.getElementById('nombrezona1').value = nombrezona;
				document.getElementById('empresa1').value = empresa;
				document.getElementById('errorzona1').style.display = 'none';
			}
			if(delegado==0){
				document.getElementById('zona2').value = zona;
				document.getElementById('nombrezona2').value = nombrezona;
				document.getElementById('empresa2').value = empresa;
				document.getElementById('errorzona2').style.display = 'none';
			}			
		}else{
			if(delegado==1){
			document.getElementById('errorzona1').style.display = '';
				document.getElementById('zona1').value = '';
				document.getElementById('nombrezona1').value = '';
				document.getElementById('empresa1').value = '';			
			}
			if(delegado==0){
			document.getElementById('errorzona2').style.display = '';
				document.getElementById('zona2').value = '';
				document.getElementById('nombrezona2').value = '';	
				document.getElementById('empresa2').value = '';		
			}
		}
	}
		
</script>	
<script> 
function minusculas(field) { 
	field.value = field.value.toLowerCase() 
}
</script>
<script type="text/javascript" src="../includes/common/js/sigslot_core.js"></script>
<script src="../includes/common/js/base.js" type="text/javascript"></script>
<script src="../includes/common/js/utility.js" type="text/javascript"></script>
<script type="text/javascript" src="../includes/wdg/classes/MXWidgets.js"></script>
<script type="text/javascript" src="../includes/wdg/classes/MXWidgets.js.php"></script>
<script type="text/javascript" src="../includes/wdg/classes/RestrictedTextArea.js"></script>
<link href="../includes/skins/mxkollection3.css" rel="stylesheet" type="text/css" media="all" />

<?php 
$anio = date("Y");
?>
</head>

<body>
<iframe id="frameConsulta1" src="" style="display:none;"></iframe>
<iframe id="frameConsulta2" src="" style="display:none;"></iframe>
<form id="form1" name="form1" method="post" action="validarDelegado.php">
  <table width="848" border="0" align="center" cellpadding="3" cellspacing="0" class="cupo">
    <tr>
      <td><table align="center" cellpadding="0" cellspacing="0">
          <col width="17" />
          <col width="87" />
          <col width="80" span="3" />
          <col width="87" />
          <col width="80" span="5" />
          <col width="17" />
          <tr height="21">
            <td colspan="12" height="47" style="font-size:11px;"><p align="justify"><strong>REQUISITOS PARA SER DELEGADO FOE:</strong></p>
              <div align="justify" >
                <ol>
                  <li><span lang="es" xml:lang="es"> </span><u></u><span lang="es" xml:lang="es">Ser   asociado h&aacute;bil y&nbsp; tener una antig&uuml;edad como asociado no inferior a dos   (2)&nbsp; a&ntilde;os continuos desde la fecha de su &uacute;ltima asociaci&oacute;n al FOE.</span></li>
                  <li><span lang="es" xml:lang="es">No haber sido sancionado con la p&eacute;rdida de sus derechos sociales durante el a&ntilde;o inmediatamente anterior a la elecci&oacute;n</span>.</li>
                  <li><span lang="es" xml:lang="es">No   haber sido sancionado con multa por inasistencia parcial o total a   cualquier asamblea celebrada en el a&ntilde;o inmediatamente anterior.</span></li>
                  <li><span lang="es" xml:lang="es">No   estar incurso en incompatibilidades establecidas por la Ley y el   presente Estatuto o en inhabilidad para el ejercicio del cargo declarada   por el organismo gubernamental de inspecci&oacute;n y vigilancia del sector de   la Econom&iacute;a Solidaria. </span></li>
                  <li><span lang="es" xml:lang="es">No poseer la calidad de delegado o directivo en entidades similares a aquellas en que se tiene vinculo de asociaci&oacute;n con el FOE.</span></li>
                  <li><span lang="es" xml:lang="es">Las dem&aacute;s que contemple la convocatoria de elecci&oacute;n de delegados establecido por la Junta Directiva.</span></li>
                  <li><span lang="es" xml:lang="es">La fecha para la antig&uuml;edad de asociaci&oacute;n para lo estipulado en el numeral primero es el 18 de febrero de <?php echo $anio; ?>.</span></li>
                </ol>
                <p>Los   asociados elegidos como delegados para las Asambleas Generales de   Delegados, los miembros de la Junta Directiva y del Comit&eacute; de Control   Social no pueden hacerse representar en reuniones a las cuales deban   asistir en cumplimiento de sus funciones.</p>
              </div>
              <ol>
            </ol></td>
          </tr>
          <tr height="21">
            <td colspan="12" rowspan="3" height="47" width="848"><h2 align="center">FORMATO DE INSCRIPCI&Oacute;N</h2></td>
          </tr>
          <tr height="20"> </tr>
          <tr height="6"> </tr>
          <tr height="32">
            <td colspan="12" height="32"><h3 align="center">ASAMBLEA GENERAL DE DELEGADOS <?php echo $anio; ?></h3></td>
          </tr>
      </table>
      <br /></td>
    </tr>
    <tr>
      <td><table border="0" align="left" cellpadding="0" cellspacing="0">
        <tr>
          <td><div align="left">Fecha</div></td>
          <td width="10"><div align="left"></div></td>
          <td><div align="left">
            <input type="text" name="fecha" id="fecha" value="<?php echo date('Y-m-d'); ?>" readonly="readonly" size="10" />
          </div></td>
        </tr>
      </table>
        <br />
      <div align="left"></div></td>
    </tr>
    <tr>
      <td><table width="100%" cellpadding="0" cellspacing="0">
        <col width="87" />
        <tr height="20">
          <td height="20" width="87"><div align="left">Se&ntilde;ores</div></td>
        </tr>
        <tr height="20">
          <td height="20"><div align="left">Comision Central de Elecciones    y Escrutinios</div></td>
        </tr>
        <tr height="20">
          <td height="20"><div align="left">Fondo de Empleados BBVA</div></td>
        </tr>
      </table>
      <br /></td>
    </tr>
    <tr>
      <td><table width="90%" align="left" cellpadding="0" cellspacing="0">
        <col width="87" />
        <tr height="20">
          <td height="20" width="87"><div align="left">Respetados Se&ntilde;ores:</div></td>
        </tr>
        <tr height="20">
          <td height="20">&nbsp;</td>
        </tr>
        <tr height="20">
          <td height="20"><div align="left">De acuerdo con la Resoluci&oacute;n de Junta Directiva No 004 del 18 de febrero   de <?php echo $anio; ?>, nos permitimos postularnos para participar como candidatos a   Delegados a la Asamblea General de delegados <?php echo $anio; ?> del Fondo de Empleados   BBVA, que se realizar&aacute; el pr&oacute;ximo el 12 de marzo de <?php echo $anio; ?> en la sede   Manglar de las Garzas, Tol&uacute; Cove&ntilde;as.&nbsp; Para tal fin registro la siguiente   informaci&oacute;n:</div></td>
        </tr>

      </table>
      <br /></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td><table width="90%" border="0" align="center" cellpadding="3" cellspacing="0">
        <tr>
          <td colspan="4"><div align="center"><strong>Principal</strong></div></td>
          </tr>
        <tr>
          <td><div align="left">Cedula *</div></td>
          <td><div align="left">
            <input type="text" name="cedula1" id="cedula1" onkeyup="consulta1();" onchange="consulta1();" />
            <span style="color: #990000; display:none;" id="cedula1_e">obligatorio</span></div></td>
          <td><div align="left">Nombre *</div></td>
          <td><div align="left">
            <input name="nombre1" type="text" id="nombre1" size="40" />
            <span style="color:#990000; display:none;" id="nombre1_e">obligatorio</span></div></td>
          </tr>
        <tr>
          <td><div align="left">Ubicaci&oacute;n laboral</div></td>
          <td colspan="3"><div align="left">
            <input name="ubicacion1" type="text" id="ubicacion1" size="40" />
            <span style="color:#990000; display:none;" id="ubicacion1_e">obligatorio</span></div></td>
          </tr>
        <tr>
          <td><div align="left">Sucursal </div></td>
          <td><div align="left">
            <input type="text" name="sucursal1" id="sucursal1" />
            <span style="color:#990000; display:none;" id="sucursal1_e">obligatorio</span></div></td>
          <td><div align="left">Dependencia </div></td>
          <td><div align="left">
            <input name="dependencia1" type="text" id="dependencia1" />
            <span style="color:#990000; display:none;" id="dependencia1_e">obligatorio</span></div></td>
        </tr>
        <tr>
          <td><div align="left">Ubicaci&oacute;n residencial</div></td>
          <td><div align="left">
            <input name="residencial1" type="text" id="residencial1" size="40" />
            <span style="color:#990000; display:none;" id="nombre1_e2">obligatorio</span></div></td>
          <td><div align="left">Ciudad</div></td>
          <td><div align="left">
              <input type="text" name="ciudad1" id="ciudad1" />
              <span style="color: #990000; display:none;" id="ciudad1_e">obligatorio</span></div></td>
        </tr>
        <tr>
          <td><div align="left">Tel&eacute;fono fijo </div></td>
          <td><div align="left">
            <input type="text" name="telefono1" id="telefono1" />
            <span style="color:#990000; display:none;" id="telefono1_e">obligatorio</span></div></td>
          <td><div align="left">Tel&eacute;fono celular </div></td>
          <td><div align="left">
              <input name="celular1" type="text" id="celular1" />
              <span style="color:#990000; display:none;" id="celular1_e">obligatorio</span></div></td>
        </tr>
        <tr>
          <td><div align="left">Correo electr&oacute;nico *</div></td>
          <td colspan="3"><div align="left">
              <input name="correo1" type="text" id="correo1" size="40" onkeyup = "minusculas(this)" onchange="minusculas(this)" />
              <span style="color:#990000; display:none;" id="correo1_e">obligatorio</span></div></td>
          </tr>
        <tr>
          <td><div align="left">Zona    Electoral Actual *</div></td>
          <td><div align="left">
            <input type="text" name="nombrezona1" id="nombrezona1" readonly="readonly" style="background:#D4D4D4;" /> 
            <span style="color:#990000; display:none;" id="zona1_e">obligatorio</span> 
            <input name="zona1" type="text" id="zona1" size="2" style="visibility:hidden;" /></div></td>
          <td height="20" valign="top"><div align="left">Comentario </div></td>
          <td><div align="left">
              <textarea name="descripcion1" cols="30" rows="2" id="descripcion1"></textarea>
              <span style="color:#990000; display:none;" id="descripcion1_e">obligatorio</span></div></td>
        </tr>
        <tr>
          <td colspan="2"><div align="left"><span id="errorzona1" style="display:none; color:#990000"> Zona no encontrada o C&eacute;dula inhabilitada</span>&nbsp;</div></td>
          <td>&nbsp;</td>
          <td>&nbsp;</td>
        </tr>
        <tr>
          <td><div align="left">Empresa</div></td>
          <td>
            <div align="left">
              <input type="text" name="empresa1" id="empresa1" readonly="readonly" style="background:#D4D4D4;" />
              </div></td>
          <td>&nbsp;</td>
          <td>&nbsp;</td>
        </tr>
        
        <tr>
          <td colspan="4">&nbsp;</td>
        </tr>
      </table></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td><table width="90%" border="0" align="center" cellpadding="3" cellspacing="0">
        <tr>
          <td colspan="4"><div align="center"><strong>Suplente</strong></div></td>
        </tr>
        <tr>
          <td><div align="left">Cedula *</div></td>
          <td><div align="left">
              <input type="text" name="cedula2" id="cedula2" onkeyup="consulta2();" onchange="consulta2();" />
              <span style="color:#990000; display:none;" id="cedula2_e">obligatorio</span></div></td>
          <td><div align="left">Nombre *</div></td>
          <td><div align="left">
              <input name="nombre2" type="text" id="nombre2" size="40" />
              <span style="color:#990000; display:none;" id="nombre2_e">obligatorio</span></div></td>
        </tr>
        <tr>
          <td><div align="left">Ubicaci&oacute;n laboral</div></td>
          <td colspan="3"><div align="left">
              <input name="ubicacion2" type="text" id="ubicacion2" size="40" />
              <span style="color:#990000; display:none;" id="ubicacion2_e">obligatorio</span></div></td>
          </tr>
        <tr>
          <td><div align="left">Sucursal </div></td>
          <td><div align="left">
              <input type="text" name="sucursal2" id="sucursal2" />
              <span style="color:#990000; display:none;" id="sucursal2_e">obligatorio</span></div></td>
          <td><div align="left">Dependencia </div></td>
          <td><div align="left">
              <input name="dependencia2" type="text" id="dependencia2" />
              <span style="color:#990000; display:none;" id="dependencia2_e">obligatorio</span></div></td>
        </tr>
        <tr>
          <td><div align="left">Ubicaci&oacute;n residencial</div></td>
          <td><div align="left">
              <input name="residencial2" type="text" id="residencial2" size="40" />
              <span style="color:#990000; display:none;" id="nombre1_e3">obligatorio</span></div></td>
          <td><div align="left">Ciudad</div></td>
          <td><div align="left">
              <input type="text" name="ciudad2" id="ciudad2"/>
              <span style="color: #990000; display:none;" id="ciudad2_e">obligatorio</span></div></td>
        </tr>
        <tr>
          <td><div align="left">Tel&eacute;fono fijo </div></td>
          <td><div align="left">
              <input type="text" name="telefono2" id="telefono2" />
              <span style="color:#990000; display:none;" id="telefono2_e">obligatorio</span></div></td>
          <td><div align="left">Tel&eacute;fono celular </div></td>
          <td><div align="left">
              <input name="celular2" type="text" id="celular2" />
              <span style="color:#990000; display:none;" id="celular2_e">obligatorio</span></div></td>
        </tr>
        <tr>
          <td><div align="left">Correo electr&oacute;nico *</div></td>
          <td colspan="3"><div align="left">
              <input name="correo2" type="text" id="correo2" size="40" onkeyup = "minusculas(this)" onchange="minusculas(this)"  />
              <span style="color:#990000; display:none;" id="correo2_e">obligatorio</span></div></td>
          </tr>
        <tr>
          <td height="20"><div align="left">Zona Electoral Actual *</div></td>
          <td><div align="left">
              <input type="text" name="nombrezona2" id="nombrezona2" readonly="readonly" style="background:#D4D4D4;" />
              
              <span style="color:#990000; display:none;" id="zona2_e">obligatorio</span> 
              <input name="zona2" type="text" id="zona2" size="2" style=" visibility:hidden;" />
              </div></td>
          <td height="20" valign="top"><div align="left">Comentario </div></td>
          <td><div align="left">
              <textarea name="descripcion2" cols="30" rows="2" id="descripcion2"></textarea>
              <span style="color:#990000; display:none;" id="descripcion2_e">obligatorio</span></div></td>
        </tr>
        <tr>
          <td colspan="2"><div align="left"><span id="errorzona2" style="display:none; color:#990000">Zona no encontrada o C&eacute;dula inhabilitada</span>&nbsp;</div></td>
          <td>&nbsp;</td>
          <td>&nbsp;</td>
        </tr>
        <tr>
          <td><div align="left">Empresa</div></td>
          <td><div align="left">
            <input type="text" name="empresa2" id="empresa2" readonly="readonly" style="background:#D4D4D4;" />
          </div></td>
          <td>&nbsp;</td>
          <td>&nbsp;</td>
        </tr>
        <tr>
          <td>&nbsp;</td>
          <td>&nbsp;</td>
          <td>&nbsp;</td>
          <td>&nbsp;</td>
        </tr>
        <tr>
          <td colspan="4"><table width="100%" border="0" cellspacing="0" cellpadding="3">

            <tr>
              <td><div align="center"><strong>Propuestas para la Asamblea (m&aacute;ximo 200 caracteres)</strong></div></td>
            </tr>
            <tr>
              <td><div align="center" style="margin-left:130px;">
                <textarea name="propuestas" cols="60" rows="5" id="propuestas" wdg:subtype="RestrictedTextArea" wdg:type="widget" wdg:maxchars="200" wdg:showcount="false" wdg:showmessage="false"></textarea>
              </div></td>
              </tr>
          </table></td>
        </tr>
        <tr>
          <td colspan="4"><div align="center">
            <input type="button" name="button" id="button" value="Finalizar Inscripci&oacute;n" onclick=' validar();' />
          </div></td>
        </tr>
      </table></td>
    </tr>
  </table>
</form>
</body>
</html>