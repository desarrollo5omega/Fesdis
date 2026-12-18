<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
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
alert('<?php echo utf8_encode('La cédula del delegado principal no se encuentra habilitada para la inscripción,\ndebe contactar al FELEVAPAN Colombia 327 53 00 al comité electoral.');?>'); 
}
if(zona2 == '' && cedula2 != ''){
alert('<?php echo utf8_encode('La cédula del delegado suplente no se encuentra habilitada para la inscripción,\ndebe contactar al FELEVAPAN Colombia 327 53 00 al comité electoral.');?>')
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
                  <li>Ser asociado h&aacute;bil. (no estar en mora en sus obligaciones con el   FOE, ni haber sido sancionado por los organismos de control del FOE)</li>
                  <li>No ser delegado o directivo de entidades con similar objeto social en las empresas con v&iacute;nculo de asociaci&oacute;n del FOE.</li>
                  <li>Contar con una vinculaci&oacute;n de forma continua no inferior a un a&ntilde;o y a corte del 31 de diciembre de 2011.</li>
                  <li>Los asociados que se desempe&ntilde;en como trabajadores, los miembros de   la Junta Directiva, del Comit&eacute; de Control Social, el Gerente y los   correspondientes suplentes del &ldquo;FOE&rdquo; no podr&aacute;n postularse ni ser electos   como delegados a la Asamblea General.</li>
                </ol>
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
            <td colspan="12" height="32"><h3 align="center">ASAMBLEA GENERAL ASOCIADOS 2012</h3></td>
          </tr>
      </table>
      <br /></td>
    </tr>
    <tr>
      <td><table border="0" cellspacing="0" cellpadding="0">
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
          <td height="20"><div align="left">Fondo de Empleados BBVA    Colombia</div></td>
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
          <td height="20"><div align="left">De acuerdo con la Resoluci&oacute;n    de Junta Directiva No 001 del 03 de febrero de 2012, nos permitimos    postularnos para participar como candidatos a Delegados a la    Asamblea Anual Ordinaria 2012 del Fondo de Empleados BBVA Colombia, que se    realizar&aacute; el pr&oacute;ximo 24 de Marzo de 2012 en la sede    del FOE &quot;Manglar de las Garzas&quot; TOLU Cove&ntilde;as.&nbsp; Para tal fin registro la siguiente    informaci&oacute;n:</div></td>
        </tr>

      </table>
      <br /></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td><table width="100%" border="0" cellspacing="0" cellpadding="3">
        <tr>
          <td><div align="center"><strong>Principal</strong></div></td>
          </tr>
        <tr>
          <td><table width="100%" border="0" align="left" cellpadding="3" cellspacing="0">
            <tr>
              <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
                  <tr>
                    <td><div align="left">Cedula *</div></td>
                    <td>
                      <div align="left">
                        <input type="text" name="cedula1" id="cedula1" onkeyup="consulta1();" /> 
                        <span style="color: #990000; display:none;" id="cedula1_e">obligatorio</span></div></td>
                  </tr>
              </table></td>
              <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
                  <tr>
                    <td><div align="left">Nombre *</div></td>
                    <td><div align="left">
                      <input name="nombre1" type="text" id="nombre1" size="60" /> 
                      <span style="color:#990000; display:none;" id="nombre1_e">obligatorio</span></div></td>
                  </tr>
              </table></td>
            </tr>
          </table></td>
        </tr>
        <tr>
          <td><table width="100%" border="0" align="left" cellpadding="3" cellspacing="0">
            <tr>
              <td><div align="left">Ubicaci&oacute;n laboral</div></td>
              <td><div align="left">
                <input name="ubicacion1" type="text" id="ubicacion1" size="40" /> 
                <span style="color:#990000; display:none;" id="ubicacion1_e">obligatorio</span></div></td>
            </tr>
          </table></td>
          </tr>
        <tr>
          <td><table width="100%" border="0" align="left" cellpadding="3" cellspacing="0">
            <tr>
              <td width="50%"><table width="100%" border="0" cellspacing="0" cellpadding="0">
                  <tr>
                    <td><div align="left">Sucursal </div></td>
                    <td><div align="left">
                        <input type="text" name="sucursal1" id="sucursal1" />
                        <span style="color:#990000; display:none;" id="sucursal1_e">obligatorio</span></div></td>
                  </tr>
              </table></td>
              <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
                  <tr>
                    <td><div align="left">Dependencia </div></td>
                    <td><div align="left">
                        <input name="dependencia1" type="text" id="dependencia1" />
                        <span style="color:#990000; display:none;" id="dependencia1_e">obligatorio</span></div></td>
                  </tr>
              </table></td>
            </tr>
          </table></td>
        </tr>
        <tr>
          <td><table width="100%" border="0" align="left" cellpadding="3" cellspacing="0">
            <tr>
              <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
                  <tr>
                    <td><div align="left">Ubicaci&oacute;n residencial</div></td>
                    <td><div align="left">
                        <input name="residencial1" type="text" id="residencial1" size="40" />
                        <span style="color:#990000; display:none;" id="nombre1_e2">obligatorio</span></div></td>
                  </tr>
                </table></td>
              <td><table width="100%" border="0" align="left" cellpadding="0" cellspacing="0">
                <tr>
                  <td><div align="left">Ciudad</div></td>
                  <td><div align="left">
                      <input type="text" name="ciudad1" id="ciudad1" onkeyup="consulta1();" />
                      <span style="color: #990000; display:none;" id="cedula1_e2">obligatorio</span></div></td>
                </tr>
              </table></td>
            </tr>
          </table></td>
        </tr>
        <tr>
          <td><table width="100%" border="0" align="left" cellpadding="3" cellspacing="0">
            <tr>
              <td width="50%"><table width="100%" border="0" cellspacing="0" cellpadding="0">
                  <tr>
                    <td><div align="left">Tel&eacute;fono fijo </div></td>
                    <td><div align="left">
                      <input type="text" name="telefono1" id="telefono1" /> 
                      <span style="color:#990000; display:none;" id="telefono1_e">obligatorio</span></div></td>
                  </tr>
              </table></td>
              <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
                  <tr>
                    <td><div align="left">Tel&eacute;fono celular </div></td>
                    <td><div align="left">
                      <input name="celular1" type="text" id="celular1" /> 
                      <span style="color:#990000; display:none;" id="celular1_e">obligatorio</span></div></td>
                  </tr>
              </table></td>
            </tr>
          </table></td>
        </tr>
        <tr>
          <td><table width="100%" border="0" align="left" cellpadding="3" cellspacing="0">
            <tr>
              <td><div align="left">Correo electr&oacute;nico *</div></td>
              <td><div align="left">
                <input name="correo1" type="text" id="correo1" size="60" /> 
                <span style="color:#990000; display:none;" id="correo1_e">obligatorio</span></div></td>
            </tr>
          </table></td>
          </tr>
        <tr>
          <td><table width="100%" border="0" align="left" cellpadding="3" cellspacing="0">
            <tr>
              <td width="50%" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
                  <tr>
                    <td><table width="100%" cellpadding="0" cellspacing="0">
                      <tr>
                        <td height="20" width="87"><div align="left">Zona    Electoral Actual *</div></td>
                        <td width="87"><div align="left">
                            <input type="text" name="nombrezona1" id="nombrezona1" onkeyup="consulta2();" readonly="readonly" style="background:#D4D4D4;" />
                            <input name="zona1" type="text" id="zona1" size="2" style="visibility:hidden;" />
                            <span style="color:#990000; display:none;" id="zona1_e">obligatorio</span> </div></td>
                      </tr>
                      <tr>
                        <td height="20" colspan="2"><span id="errorzona1" style="display:none; color:#990000"> Zona no encontrada o C&eacute;dula inhabilitada</span></td>
                      </tr>
                    </table></td>
                  </tr>
                  <tr>
                    <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
                      <tr>
                        <td>Empresa</td>
                        <td><input type="text" name="empresa1" id="empresa1" readonly="readonly" style="background:#D4D4D4;" /></td>
                      </tr>
                    </table></td>
                  </tr>
                </table></td>
              <td valign="top"><table width="100%" cellpadding="0" cellspacing="0">
                  <tr>
                    <td width="87" height="20" valign="top"><div align="left">Comentario </div></td>
                    <td width="87"><div align="left">
                      <textarea name="descripcion1" cols="30" rows="2" id="descripcion1"></textarea> 
                      <span style="color:#990000; display:none;" id="descripcion1_e">obligatorio</span></div></td>
                  </tr>
              </table></td>
            </tr>
          </table></td>
          </tr>
        
        <tr>
          <td>&nbsp;</td>
        </tr>
      </table></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td><table width="100%" border="0" cellspacing="0" cellpadding="3">
        <tr>
          <td><div align="center"><strong>Suplente</strong></div></td>
        </tr>
        <tr>
          <td><table width="100%" border="0" align="left" cellpadding="3" cellspacing="0">
              <tr>
                <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
                    <tr>
                      <td><div align="left">Cedula *</div></td>
                      <td><div align="left">
                        <input type="text" name="cedula2" id="cedula2" onkeyup="consulta2();" /> 
                        <span style="color:#990000; display:none;" id="cedula2_e">obligatorio</span></div></td>
                    </tr>
                </table></td>
                <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
                    <tr>
                      <td><div align="left">Nombre *</div></td>
                      <td><div align="left">
                        <input name="nombre2" type="text" id="nombre2" size="60" /> 
                        <span style="color:#990000; display:none;" id="nombre2_e">obligatorio</span></div></td>
                    </tr>
                </table></td>
              </tr>
          </table></td>
        </tr>
        <tr>
          <td><table width="100%" border="0" align="left" cellpadding="3" cellspacing="0">
              <tr>
                <td><div align="left">Ubicaci&oacute;n laboral</div></td>
                <td><div align="left">
                  <input name="ubicacion2" type="text" id="ubicacion2" size="40" /> 
                  <span style="color:#990000; display:none;" id="ubicacion2_e">obligatorio</span></div></td>
              </tr>
          </table></td>
        </tr>
        <tr>
          <td><table width="100%" border="0" align="left" cellpadding="3" cellspacing="0">
            <tr>
              <td width="50%"><table width="100%" border="0" cellspacing="0" cellpadding="0">
                  <tr>
                    <td><div align="left">Sucursal </div></td>
                    <td><div align="left">
                        <input type="text" name="sucursal2" id="sucursal2" />
                        <span style="color:#990000; display:none;" id="sucursal2_e">obligatorio</span></div></td>
                  </tr>
              </table></td>
              <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
                  <tr>
                    <td><div align="left">Dependencia </div></td>
                    <td><div align="left">
                        <input name="dependencia2" type="text" id="dependencia2" />
                        <span style="color:#990000; display:none;" id="dependencia2_e">obligatorio</span></div></td>
                  </tr>
              </table></td>
            </tr>
          </table></td>
        </tr>
        <tr>
          <td><table width="100%" border="0" align="left" cellpadding="3" cellspacing="0">
            <tr>
              <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
                  <tr>
                    <td><div align="left">Ubicaci&oacute;n residencial</div></td>
                    <td><div align="left">
                        <input name="residencial2" type="text" id="residencial2" size="40" />
                        <span style="color:#990000; display:none;" id="nombre1_e3">obligatorio</span></div></td>
                  </tr>
              </table></td>
              <td><table width="100%" border="0" align="left" cellpadding="0" cellspacing="0">
                  <tr>
                    <td><div align="left">Ciudad</div></td>
                    <td><div align="left">
                        <input type="text" name="ciudad2" id="ciudad2" onkeyup="consulta1();" />
                        <span style="color: #990000; display:none;" id="cedula1_e3">obligatorio</span></div></td>
                  </tr>
              </table></td>
            </tr>
          </table></td>
        </tr>
        <tr>
          <td><table width="100%" border="0" align="left" cellpadding="3" cellspacing="0">
              <tr>
                <td width="50%"><table width="100%" border="0" cellspacing="0" cellpadding="0">
                    <tr>
                      <td><div align="left">Tel&eacute;fono fijo  </div></td>
                      <td><div align="left">
                        <input type="text" name="telefono2" id="telefono2" /> 
                        <span style="color:#990000; display:none;" id="telefono2_e">obligatorio</span></div></td>
                    </tr>
                </table></td>
                <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
                    <tr>
                      <td><div align="left">Tel&eacute;fono celular  </div></td>
                      <td><div align="left">
                        <input name="celular2" type="text" id="celular2" /> 
                        <span style="color:#990000; display:none;" id="celular2_e">obligatorio</span></div></td>
                    </tr>
                </table></td>
              </tr>
          </table></td>
        </tr>
        <tr>
          <td><table width="100%" border="0" align="left" cellpadding="3" cellspacing="0">
              <tr>
                <td><div align="left">Correo electr&oacute;nico *</div></td>
                <td><div align="left">
                  <input name="correo2" type="text" id="correo2" size="60" /> 
                  <span style="color:#990000; display:none;" id="correo2_e">obligatorio</span></div></td>
              </tr>
          </table></td>
        </tr>
        <tr>
          <td><table width="100%" border="0" align="left" cellpadding="3" cellspacing="0">
              <tr>
                <td width="50%" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
                    <tr>
                      <td><table width="100%" cellpadding="0" cellspacing="0">
                        <tr>
                          <td height="20" width="87"><div align="left">Zona Electoral Actual *</div></td>
                          <td width="87"><div align="left">
                              <input type="text" name="nombrezona2" id="nombrezona2" readonly="readonly" style="background:#D4D4D4;" />
                              <input name="zona2" type="text" id="zona2" size="2" style=" visibility:hidden;" />
                              <span style="color:#990000; display:none;" id="zona2_e">obligatorio</span> </div></td>
                        </tr>
                        <tr>
                          <td height="20" colspan="2"><span id="errorzona2" style="display:none; color:#990000">Zona no encontrada o C&eacute;dula inhabilitada</span></td>
                        </tr>
                      </table></td>
                    </tr>
                    <tr>
                      <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
                        <tr>
                          <td>Empresa</td>
                          <td><input type="text" name="empresa2" id="empresa2" readonly="readonly" style="background:#D4D4D4;" /></td>
                        </tr>
                      </table></td>
                    </tr>
                  </table></td>
                <td width="51%" valign="top"><table width="100%" cellpadding="0" cellspacing="0">
                    <tr>
                      <td width="87" height="20" valign="top"><div align="left">Comentario </div></td>
                      <td width="87"><div align="left">
                        <textarea name="descripcion2" cols="30" rows="2" id="descripcion2"></textarea> 
                        <span style="color:#990000; display:none;" id="descripcion2_e">obligatorio</span></div></td>
                    </tr>
                </table></td>
              </tr>
          </table></td>
        </tr>
        
        <tr>
          <td>&nbsp;</td>
        </tr>
        <tr>
          <td><table width="100%" border="0" cellspacing="0" cellpadding="3">

            <tr>
              <td><div align="center"><strong>Propuestas para la Asamblea</strong></div></td>
            </tr>
            <tr>
              <td><div align="center">
                <textarea name="propuestas" id="propuestas" cols="60" rows="5"></textarea>
              </div></td>
              </tr>
          </table></td>
        </tr>
        <tr>
          <td><div align="center">
            <input type="button" name="button" id="button" value="Finalizar Inscripci&oacute;n" onclick=' validar();' />
          </div></td>
        </tr>
      </table></td>
    </tr>
  </table>
</form>
</body>
</html>