<?php 
    $fecha = explode("-", $this->content->sol_fecha); 
    $nombreCiudad = '';
    foreach ($this->ciudades as $ciudad):
        if ($ciudad->CityId == $this->content->sol_ciudad) {
            $nombreCiudad = utf8_encode($ciudad->Municipio) . " (" . utf8_encode($ciudad->Departamento) . ")";
            break;
        }
    endforeach;

    $fonts = "font-size: 13px;";
?>


<table>
    <tr>
        <td style="width: 10%;height: 50px;<?= $fonts ?>">Fecha: </td>
        <td style="width: 4%;<?= $fonts ?>"><?= $fecha[2]; ?></td>
        <td style="width: 4%;<?= $fonts ?>"><?= $fecha[1]; ?></td>
        <td style="width: 6%;<?= $fonts ?>"><?= $fecha[0]; ?></td>
    </tr>
</table>

<table>
    <tr>
        <td style="<?= $fonts ?>" colspan="2">Señores</td>
    </tr>
    <tr>
        <td style="<?= $fonts ?>" colspan="2">FONDO DE EMPLEADOS DE LA SECRETARÍA DISTRITAL DE INTEGRACIÓN SOCIAL - FESDIS</td>
    </tr>
    <tr>
        <td style="width: 10%;<?= $fonts ?>;height: 50px;">Ciudad: </td>
        <td style="<?= $fonts ?>"><?= $nombreCiudad ?></td>
    </tr>
</table>

<table>
    <tr>
        <td style="<?= $fonts ?>; text-align: center;height: 50px;"><b>REF: RETIRO DEFINITIVO DEL FONDO DE EMPLEADOS - FESDIS</b></td>
    </tr>
</table>

<table>
    <tr>
        <td style="<?= $fonts ?>;height: 50px;">Por medio del presente solicito de manera voluntaria el retiro definitivo del Fondo de Empleados de la Secretaría Distrital de Integración Social - FESDIS</td>
    </tr>
</table>

<table>
    <tr>
        <td style="<?= $fonts ?>;width: 10%;"><b>Motivo:</b></td>
        <td style="<?= $fonts ?>;height: 40px;"><?= $this->content->sol_motivo ?></td>
    </tr>
</table>

<table>
    <tr>
        <td style="<?= $fonts ?>"><b>Describe en forma breve tu motivo:</b></td>
    </tr>
    <tr>
        <td style="<?= $fonts ?>;height: 132px;"><?= $this->content->sol_descripcion ?></td>
    </tr>
</table>

<table>
    <tr>
        <td style="<?= $fonts ?>;height: 50px;">Atentamente,</td>
    </tr>
</table>

<table>
    <tr>
        <td style="<?= $fonts ?>; height: 20px;" colspan="2"><b>Nombre Completo: </b><?= $this->content->sol_nombre ?></td>
    </tr>
    <tr>
        <td style="<?= $fonts ?>; height: 20px;" colspan="2"><b>No. de Documento: </b><?= $this->content->sol_doc ?></td>
    </tr>
    <tr>
        <td style="<?= $fonts ?>; height: 20px;" colspan="2"><b>Correo: </b><?= $this->content->sol_correo ?></td>
    </tr>
    <tr>
        <td style="<?= $fonts ?>; height: 20px;" colspan="2"><b>Celular: </b><?= $this->content->sol_celular ?></td>
    </tr>
    <tr>
        <td style="<?= $fonts ?>; height: 20px;" colspan="2"><b>Dependencia: </b><?= $this->content->sol_dependencia ?></td>
    </tr>
    <tr>
        <td style="<?= $fonts ?>; height: 20px;" colspan="2"><b>Banco: </b><?= $this->content->sol_banco ?></td>
    </tr>
    <tr>
        <td style="<?= $fonts ?>"><b>No. de cuenta: </b><?= $this->content->sol_nocuenta ?></td>
        <td style="<?= $fonts ?>;height: 100px;"><b>Tipo de cuenta: </b><?= $this->content->sol_tipocuenta ?></td>
    </tr>
</table>


<table>
    <tr>
        <td style="<?= $fonts ?>;height: 50px;"><b>Firma:</b></td>
    </tr>
</table>


<table>
    <tr>
        <td style="<?= $fonts ?>;height: 120px;text-align: justify;">"<i><b>ARTÍCULO 77°. DEVOLUCIÓN DE APORTES Y AHORROS PERMANENTES</b>. Los asociados desvinculados por cualquier causa o los herederos del asociado fallecido, tendrán derecho a que “FESDIS” les devuelva el valor de sus aportes, ahorros y demás derechos económicos que existan a su favor, hasta un término máximo de sesenta (60) días siguientes a la fecha del retiro, previas las compensaciones y deducida su participación en las pérdidas si a ello hubiere lugar.</i>" Estatuto vigente FESDIS.</td>
    </tr>
</table>

<!--<table>
    <tr>
        <td style="<?= $fonts ?>;text-align: center;">
            <b>FONDO DE EMPLEADOS DE LA SECRETARÍA DISTRITAL DE INTEGRACIÓN SOCIAL - Pers. Jurídica 1649 de 08/24/1988 DANCOOP Contáctenos: Cel.: </b> 316 4729487 <b>- PBX:</b> (+601) 805 9169 / 805 8459
            <b>Atención al Asociado: </b> Ext. 101 / <b>Crédito y Cartera: </b> Ext. 102 / <b> Nómina y Contabilidad: </b> Ext. 103 / <b> Gerencia: </b> Ext. 105 Avenida Jiménez No. 7-25, Of. 811, Bogotá D.C., Colombia
        </td>
    </tr>
</table>-->

    
    
    
    
    