<?php
    foreach ($this->ciudades as $ciudad){ 
        if ($this->content->ahorros_ciudad == $ciudad->codigo) {
            $ciudad_user =  utf8_encode($ciudad->nombre)." (".utf8_encode($ciudad->departamento).")";
        }
    } 
?>

<div>
	<table style="width: 100%">
		<tr>
			<td style="width: 50%;"></td>
			<td>
				<div align="right">
					<img src="/skins/page/images/logo.png" height="100">
				</div>
			</td>
		</tr>
	</table>
    
    <table><tr><td height="40"></td></tr></table>
    
    <table style="width: 100%">
        <tr>
            <td align="center"><b>CREACIÓN O MODIFICACIÓN DE AHORROS</b></td>
        </tr>
    </table>
    
    <table><tr><td height="25"></td></tr></table>

    <table style="width: 100%">
        <tr>
            <td width="50%"><b>Fecha: </b><?= $this->content->ahorros_fecha; ?></td>
            <td width="50%"></td>
        </tr>
    </table>
    
    <table><tr><td height="25"></td></tr></table>
    
    <table style="width: 100%">
        <tr>
            <td colspan="3">Señores</td>
        </tr>
        <tr>
            <td colspan="3"><b>FONDO DE EMPLEADOS DE LA SECRETARÍA DISTRITAL DE INTEGRACIÓN SOCIAL - FESDIS</b></td>
        </tr>
        <tr>
            <td width="50%">Ciudad: <?= $ciudad_user; ?></td>
            <td width="50%"></td>
        </tr>
    </table>
    
    <table><tr><td height="20"></td></tr></table>
    
    <table style="width: 100%">
        <tr>
            <td><span>Por medio del presente solicito a FESDIS la <b><?= $this->lista_tipo_solicitud[$this->content->ahorros_solicitud]; ?></b> de mi <b><?= $this->lista_tipos[$this->content->ahorros_tipo]->ahorrostipo_nombre ?></b> por el valor de <b>$ <?= $this->content->ahorros_valor ?></b> para ser descontado por (nómina, caja o débito), a partir del mes de <b><?= $this->content->ahorros_mes ?></b> del año <b><?= $this->content->ahorros_ano ?></b></span></td>
        </tr>
    </table>
    
    <table><tr><td height="20"></td></tr></table>

    <table style="width: 100%">
        <tr>
            <td><span>Declaro que he leído y entiendo las condiciones para la apertura del ahorro voluntario navideño, dando certeza de que todo lo aquí consignado es cierto, realizo la siguiente declaración de origen de mis fondos:</span></td>
        </tr>
    </table>
    
    <table><tr><td height="20"></td></tr></table>
    
    <table style="width: 100%">
        <tr>
            <td><span>1. Los recursos que poseo provienen del giro ordinario de mis actividades licitas que son (detalle ocupación, oficio o negocio):&nbsp;<b><?= $this->content->ahorros_detalle ?></b></span></td>
        </tr>
    </table>
    
    <table><tr><td height="15"></td></tr></table>
    
    <table style="width: 100%">
        <tr>
            <td><img src="images/checkbox.png" width="13" height="13">&nbsp;<span>2. Autorizo a FESDIS para tomar las medidas correspondientes, en caso de detectar cualquier inconsistencia en la información consignada en esta declaración, eximiendo al Fondo de Empleados de toda responsabilidad que se derive de ello.</span></td>
        </tr>
    </table>
    
    <table><tr><td height="25"></td></tr></table>

    <table style="width: 100%">
        <tr>
            <td width="70%"><b>Nombre Completo:</b> <?= $this->content->ahorros_nombre ?></td>
            <td width="30%"><b>No. Documento:</b> <?= $this->content->ahorros_documento ?></td>
        </tr>
    </table>
    
    <table><tr><td height="20"></td></tr></table>

    <table style="width: 100%">
        <tr>
            <td><b>Firma:</b></td>
            <td></td>
        </tr>
    </table>
    
    <table><tr><td height="30"></td></tr></table>
    
    <table style="width: 100%">
        <tr>
            <td align="center"><b>ESPACIO PARA USO EXCLUSIVO DE FESDIS</b></td>
        </tr>
    </table>
    
    <table style="width: 100%">
        <tr>
            <td align="center"><b>AHORROS</b></td>
        </tr>
        <tr><td height="15"></td></tr>
        <tr>
            <td><b>DCTO. ACTUAL:</b>&nbsp;<span><?= $this->content->ahorros_actual ?></span></td>
        </tr>
        <tr>
            <td><b>DCTO. NOVEDAD:</b>&nbsp;<span><?= $this->content->ahorros_novedad ?></span></td>
        </tr>
        <tr>
            <td><b>OBSERVACIONES:</b>&nbsp;<span><?= $this->content->ahorros_observaciones ?></span></td>
        </tr>
    </table>
    
    <table><tr><td height="30"></td></tr></table>
    
    <table style="width: 100%">
        <tr>
            <td align="center"><b>ESPACIO PARA USO EXCLUSIVO DE RRHH</b></td>
        </tr>
    </table>
    
    <table><tr><td height="20"></td></tr></table>
    
    <table style="width: 100%">
        <tr>
            <td><b>Fecha de aprobación:</b>&nbsp;<?= $this->ahorrosfirma_fecha ?></td>
        </tr>
        <tr><td height="20"></td></tr>
        <tr>
            <td><b>Firma:</b></td>
        </tr>
    </table>
    
</div>

                    
            