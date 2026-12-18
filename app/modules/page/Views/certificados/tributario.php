<div>
    <table>
        <tr>
            <td>
                <br>
                <br>
                <br>NIT: 860.516.532-2<br>Teléfono: (+57)320 8320 ext 3031/3032/<br>Transversal 5 No 42A - 65 2 piso,
                edificio Iemanya<br>www.fej.com.co
            </td>
            <td>
                <div align="right">
                    <img src="/skins/page/images/logo.png" height="50">

                </div>
            </td>
        </tr>
    </table>
</div>

<div>
    
    <table cellpadding="0" border="0" width="100%" align="center">
        <h2>EL FONDO DE EMPLEADOS DE LA PONTIFICIA UNIVERSIDAD JAVERIANA<br>NIT. 860.516.532-2<br><br>CERTIFICADO AÑO GRAVABLE 2022
        </h2>
    </table>
    <table cellpadding="0" border="0" width="100%" align="" style="font-size:9px">
        <div style="border-top:1px solid #000000;">
            <br>
            <table cellpadding="0" border="0">
                <tr>
                    <td>
                        <div><strong>NOMBRE:</strong></div>
                        <div><strong>CEDULA:</strong></div>
                        <div><strong>FECHA DE AFILIACIÓN:</strong></div>
                        <div><strong>FECHA DE EXPEDICIÓN:</strong></div>

                    </td>
                    <td>
                        <div><?php echo utf8_encode($this->user->user_names);?></div>
                        <div><?php echo $this->ibasica->cedula;?></div>
                        <div><?php echo $this->ibasica->fechaafiliciacion;?></div>
                        <div><?php echo date('d-m-Y');?></div>

                    </td>
                </tr>
            </table>
        </div>
    </table>

    <table class="tabla" cellpadding="0" cellspacing="1.3" align="center" border="0" width="100%"
        style="border-color: #ffffff; font-size:9px">
        <tr>
            <th colspan="2" style="background-color:#1D266C; color: #ffffff; font-size:10px;" align="center">
                <b><br>Información de Ahorros<br></b>
            </th>
        </tr>


        <tr style="background-color:#DCDCDC; color: #000000; font-size:8px; " width="100%">
            <th width="50%">
                <div><strong>Tipo de Ahorro</strong><br></div>
            </th>
            <th width="50%">
                <div><strong>Saldo</strong><br></div>
            </th>
        </tr>

        <tbody>
            <?php $saldo=0;?>
            <?php foreach ($this->certahorros as $key => $value) { ?>
            <?php if($value->ahorros != 0){ ?>
            <tr cellpadding="3" style="background-color: #E9E9E9; color: #000; font-size:8px;">
                <td>
                    <div>Ahorros permanentes<br></div>
                </td>
                <td>
                    <div><?php if($value->ahorros != 0){ echo "$".number_format((double) $value->ahorros); }?><br>
                    </div>
                </td>
            </tr>
            <?php } ?>
            <?php if($value->aportes != 0){ ?>
            <tr cellpadding="3" style="background-color: #E9E9E9; color: #000; font-size:8px;">
                <td>
                    <div>Aportes Sociales<br></div>
                </td>
                <td>
                    <div><?php if($value->aportes != 0){ echo "$".number_format((double) $value->aportes); }?><br>
                    </div>
                </td>
            </tr>
            <?php } ?>
            <?php if($value->beneficios != 0){ ?>
            <tr cellpadding="3" style="background-color: #E9E9E9; color: #000; font-size:8px;">
                <td>
                    <div>Beneficios<br></div>
                </td>
                <td>
                    <div>
                        <?php if($value->beneficios != 0){ echo "$".number_format((double) $value->beneficios); }?><br>
                    </div>
                </td>
            </tr>
            <?php } ?>
            <?php if($value->fonvivienda != 0){ ?>
            <tr cellpadding="3" style="background-color: #E9E9E9; color: #000; font-size:8px;">
                <td>
                    <div>Aporte Vivienda<br></div>
                </td>
                <td>
                    <div>
                        <?php if($value->fonvivienda != 0){ echo "$".number_format((double) $value->fonvivienda); }?><br>
                    </div>
                </td>
            </tr>
            <?php } ?>
            <?php if($value->fondoreserva != 0){ ?>
            <tr cellpadding="3" style="background-color: #E9E9E9; color: #000; font-size:8px;">
                <td>
                     <div>Ahorro Contractual Fondo de reserva<br></div>
                </td>
                <td>
                    <div>
                        <?php if($value->fondoreserva != 0){ echo "$".number_format((double) $value->fondoreserva); }?><br>
                    </div>
                </td>
            </tr>
            <?php } ?>
            <?php $saldo=$saldo+$value->ahorros+$value->aportes+$value->beneficios+$value->fonvivienda+$value->fondoreserva ?>
            <?php }?>
            <tr cellpadding="3" style="background-color: #E9E9E9; color: #000; font-size:8px;">
                <td>
                    <div><strong>Total</strong><br></div>
                </td>
                <td>
                    <div><strong><?php if($saldo!=0){echo "$".number_format((double) ($saldo));}?></strong><br>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>

    <table class="tabla" cellpadding="0" cellspacing="1.3" align="center" border="0" width="100%"
        style="border-color: #ffffff; font-size:9px">
        <tr>
            <th colspan="2" style="background-color:#1D266C; color: #ffffff; font-size:10px;" align="center">
                <b><br>Información Abonos en Cuenta<br></b>
            </th>
        </tr>


        <tr style="background-color:#DCDCDC; color: #000000; font-size:8px; " width="100%">
            <th width="50%">
                <div><strong>Tipo de Abono</strong><br></div>
            </th>
            <th width="50%">
                <div><strong>Saldo</strong><br></div>
            </th>
        </tr>

        <tbody>
            <?php $saldo=0;?>
            <?php foreach ($this->certabonos as $key => $value) { ?>
            <?php if($value->bonosolidario != 0){ ?>
            <tr cellpadding="3" style="background-color: #E9E9E9; color: #000; font-size:8px;">
                <td>
                    <div>Bono Solidario<br></div>
                </td>
                <td>
                    <div>
                        <?php if($value->bonosolidario != 0){ echo "$".number_format((double) $value->bonosolidario); }?><br>
                    </div>
                </td>
            </tr>
            <?php } ?>
            <?php if($value->asamblea != 0){ ?>
            <tr cellpadding="3" style="background-color: #E9E9E9; color: #000; font-size:8px;">
                <td>
                    <div>Asamblea<br></div>
                </td>
                <td>
                    <div><?php if($value->asamblea != 0){ echo "$".number_format((double) $value->asamblea); }?><br>
                    </div>
                </td>
            </tr>
            <?php } ?>
            <?php if($value->bononavideno != 0){ ?>
            <tr cellpadding="3" style="background-color: #E9E9E9; color: #000; font-size:8px;">
                <td>
                    <div>Obsequio Navideño fin de año<br></div>
                </td>
                <td>
                    <div>
                        <?php if($value->bononavideno != 0){ echo "$".number_format((double) $value->bononavideno); }?><br>
                    </div>
                </td>
            </tr>
            <?php } ?>

            <?php $saldo=$saldo+$value->bonosolidario+$value->asamblea+$value->bononavideno ?>
            <?php }?>
            <tr cellpadding="3" style="background-color: #E9E9E9; color: #000; font-size:8px;">
                <td>
                    <div><strong>Total</strong><br></div>
                </td>
                <td>
                    <div><strong><?php if($saldo!=0){echo "$".number_format((double) ($saldo));}?></strong><br>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>

    <table class="tabla" cellpadding="0" cellspacing="1.3" align="center" border="0" width="100%"
        style="border-color: #ffffff; font-size:9px">
        <tr>
            <th colspan="2" style="background-color:#1D266C; color: #ffffff; font-size:10px;" align="center">
                <b><br>Información Cartera<br></b>
            </th>
        </tr>


        <tr style="background-color:#DCDCDC; color: #000000; font-size:8px; " width="100%">
            <th width="25%">
                <div><strong>Modalidad</strong><br></div>
            </th>
            <th width="25%">
                <div><strong>No de Crédito</strong><br></div>
            </th>
            <th width="25%">
                <div><strong>Saldo</strong><br></div>
            </th>
            <th width="25%">
                <div><strong>Intereses</strong><br></div>
            </th>
        </tr>

        <tbody>
            <?php $saldo=0;?>
            <?php $pagados=0;?>
            <?php $interes=0;?>
            <?php foreach ($this->certcreditos as $key => $value) { ?>
            
            <tr cellpadding="3" style="background-color: #E9E9E9; color: #000; font-size:8px;">
                <td>
                    <div><?php echo $value->linea ?><br></div>
                </td>
                <td>
                    <div><?php echo $value->saldo ?><br></div>
                </td>
                <td>
                    <div>
                        <?php if($value->intereses!= 0){ echo "$".number_format((double) $value->intereses); }?><br>
                    </div>
                </td>
                <td>
                    <div>
                        <?php if($value->numerocredito!= 0){ echo "$".number_format((double) $value->numerocredito); }?><br>
                    </div>
                </td>
            </tr>
            
            
            <?php $saldo=$saldo+$value->saldo ?>
            <?php $pagados=$pagados+$value->intereses ?>
            <?php $interes=$interes+$value->numerocredito ?>
            <?php }?>
            <tr cellpadding="3" style="background-color: #E9E9E9; color: #000; font-size:8px;">
                <td>
                    <div><strong>Total</strong><br></div>
                </td>
                <td></td>
                <!--
                <td>
                    <div><strong><?php if($saldo!=0){echo "$".number_format((double) ($saldo));}?></strong><br>
                    </div>
                </td>
                -->
                <td>
                    <div><strong><?php if($pagados!=0){echo "$".number_format((double) ($pagados));}?></strong><br>
                    </div>
                </td>
                <td>
                    <div><strong><?php if($interes!=0){echo "$".number_format((double) ($interes));}?></strong><br>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>

    
    <table class="tabla" cellpadding="0" cellspacing="1.3" align="center" border="0" width="100%"
        style="border-color: #ffffff; font-size:9px">
        <tr>
            <th colspan="2" style="background-color:#1D266C; color: #ffffff; font-size:10px;" align="center">
                <b><br>Rendimientos Pagados<br></b>
            </th>
        </tr>


        <tr style="background-color:#DCDCDC; color: #000000; font-size:8px; " width="100%">
            <th width="50%">
                <div><strong>Tipo de Ahorro</strong><br></div>
            </th>
            <th width="50%">
                <div><strong>Valor Pagado</strong><br></div>
            </th>
        </tr>

        <tbody>
            <?php $saldopagados=0;?>
            <?php foreach ($this->rendipagados as $key => $value) { ?>
            <?php if($value->intahorros != 0){ ?>
            <tr cellpadding="3" style="background-color: #E9E9E9; color: #000; font-size:8px;">
                <td>
                    <div>Intereses Ahorros Permanentes<br></div>
                </td>
                <td>
                    <div>
                        <?php if($value->intahorros != 0){ echo "$".number_format((double) $value->intahorros); }?><br>
                    </div>
                </td>
            </tr>
            <?php } ?>
            <?php if($value->intfonvivienda != 0){ ?>
            <tr cellpadding="3" style="background-color: #E9E9E9; color: #000; font-size:8px;">
                <td>
                    <div>Intereses Fonvivienda<br></div>
                </td>
                <td>
                    <div><?php if($value->intfonvivienda != 0){ echo "$".number_format((double) $value->intfonvivienda); }?><br>
                    </div>
                </td>
            </tr>
            <?php } ?>
            <?php if($value->intbeneficios != 0){ ?>
            <tr cellpadding="3" style="background-color: #E9E9E9; color: #000; font-size:8px;">
                <td>
                    <div>Intereses Beneficios<br></div>
                </td>
                <td>
                    <div>
                        <?php if($value->intbeneficios != 0){ echo "$".number_format((double) $value->intbeneficios); }?><br>
                    </div>
                </td>
            </tr>
            <?php } ?>

            <?php $saldopagados=$saldopagados+$value->intahorros+$value->intfonvivienda+$value->intbeneficios ?>
            <?php } ?>
            <tr cellpadding="3" style="background-color: #E9E9E9; color: #000; font-size:8px;">
                <td>
                    <div><strong>Total</strong><br></div>
                </td>
                <td>
                    <div><strong><?php if($saldopagados!=0){echo "$".number_format((double) ($saldopagados));}?></strong><br>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>

    <table class="tabla" cellpadding="0" cellspacing="1.3" align="center" border="0" width="100%"
        style="border-color: #ffffff; font-size:9px">
        <tr>
            <th colspan="3" style="background-color:#1D266C; color: #ffffff; font-size:10px;" align="center">
                <b><br>Información Retenciones<br></b>
            </th>
        </tr>


        <tr style="background-color:#DCDCDC; color: #000000; font-size:8px; " width="100%">
            <th width="33.3%">
                <div><strong>Concepto</strong><br></div>
            </th>
            <th width="33.3%">
                <div><strong>Valor Retención</strong><br></div>
            </th>
            <th width="33.3%">
                <div><strong>Valor Base</strong><br></div>
            </th>
        </tr>

        <tbody>
            <?php $retencion=0;?>
            <?php $base=0;?>
            <?php foreach ($this->retenciones as $key => $value) { ?>
            <?php if($value->retencionahorros != 0){ ?>
            <tr cellpadding="3" style="background-color: #E9E9E9; color: #000; font-size:8px;">
                <td>
                    <div>Intereses Ahorros Permanente<br></div>
                </td>
                <td>
                    <div>
                        <?php if($value->retencionahorros != 0){ echo "$".number_format((double) $value->retencionahorros); }?><br>
                    </div>
                </td>
                <td>
                    <div>
                        <?php if($value->baseahorros != 0){ echo "$".number_format((double) $value->baseahorros); }?><br>
                    </div>
                </td>
            </tr>
            <?php } ?>
            <?php if($value->retencionfv != 0){ ?>
            <tr cellpadding="3" style="background-color: #E9E9E9; color: #000; font-size:8px;">
                <td>
                    <div>Retención FV<br></div>
                </td>
                <td>
                    <div><?php if($value->retencionfv != 0){ echo "$".number_format((double) $value->retencionfv); }?><br>
                    </div>
                </td>
                <td>
                    <div>
                        <?php if($value->basefonvivienda != 0){ echo "$".number_format((double) $value->basefonvivienda); }?><br>
                    </div>
                </td>
            </tr>
            <?php } ?>
            <?php if($value->retencionbeneficios != 0){ ?>
            <tr cellpadding="3" style="background-color: #E9E9E9; color: #000; font-size:8px;">
                <td>
                    <div>Intereses Beneficios<br></div>
                </td>
                <td>
                    <div>
                        <?php if($value->retencionbeneficios != 0){ echo "$".number_format((double) $value->retencionbeneficios); }?><br>
                    </div>
                </td>
                <td>
                    <div>
                        <?php if($value->basebeneficios != 0){ echo "$".number_format((double) $value->basebeneficios); }?><br>
                    </div>
                </td>
            </tr>
            <?php } ?>

            <?php $retencion=$retencion+$value->retencionahorros+$value->retencionfv+$value->retencionbeneficios; ?>
            <?php $base=$base+$value->baseahorros+$value->basefonvivienda+$value->basebeneficios; ?>
            <?php } ?>
            <tr cellpadding="3" style="background-color: #E9E9E9; color: #000; font-size:8px;">
                <td>
                    <div><strong>Total</strong><br></div>
                </td>
                <td>
                    <div><strong><?php if($retencion!=0){echo "$".number_format((double) ($retencion));}?></strong><br>
                    </div>
                </td>
                <td>
                    <div><strong><?php if($base!=0){echo "$".number_format((double) ($base));}?></strong><br>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>

    <table class="tabla" cellpadding="0" cellspacing="1.3" align="center" border="0" width="100%"
        style="border-color: #ffffff; font-size:9px">
        
        <tr style="background-color:#1D266C; color: #ffffff; font-size:10px;" width="100%">
            <th width="33.3%">
                <div><strong>Rendimientos No Gravados</strong><br></div>
            </th>
            <th width="33.3%">
                <div><strong>100%</strong><br></div>
            </th>
            <th width="33.3%">
                <?php $porcentaje = 100/100 ?>
                <?php $suma = $porcentaje * $saldopagados ?>
                <div><strong><?php echo number_format((double) ($suma)); ?></strong><br></div>
            </th>
        </tr>
    </table>

    <table class="tabla" cellpadding="0" cellspacing="1.3" align="center" border="0" width="100%"
        style="border-color: #ffffff; font-size:9px">
        
        <tr style="background-color:#1D266C; color: #ffffff; font-size:10px;" width="100%">
            <th width="33.3%">
                <div><strong>Total deducible por vivienda</strong><br></div>
            </th>
            <th width="33.3%">
                <div><strong></strong><br></div>
            </th>
            <th width="33.3%">
            <div><strong>
                <?php echo number_format((double) ($this->sumsaldos)); ?>
            </strong><br></div>
            </th>
        </tr>
    </table>

    <table cellpadding="0" border="0" width="100%" align="justify" style="font-size:8px">
        <p>La presente se expide a solicitud del interesado(a) y en constancia se firma en la ciudad de Bogotá D.C., a los
			<?php echo date('d');?> das del mes de <?php 
			setlocale(LC_TIME, "spanish");
			echo strftime("%B");?> de <?php echo date("Y"); ?>
		</p>
        <p>Por ser impreso por computador no requiere firma autógrafa Art 10 decreto 836 de 1991.</p>
    </table>

</div>