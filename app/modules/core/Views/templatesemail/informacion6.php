<div style="background: #0033a1; padding: 45px 0px;" align="center">
    <table  style="background: #FFFFFF;color:#000000; font-size:12px; font-family:Arial; padding:20px; width: 600px; table-layout: fixed;">
    <tbody>
        <tr>
            <td style="width: 250px; padding: 10px 30px 10px 30px; border-right: 3px solid #77A53C;">
                <table border="0" cellpadding="2" cellspacing="0" width="100%" style="">
                    <tr>
                        <td>
                            <!--<img src="http://<?php echo $_SERVER['HTTP_HOST']; ?>/skins/page/images/logo3.png" alt="Logo CBC" style="width: 170px; display: block; margin: auto;"> -->
                        </td>
                    </tr>
                    <tr>
                        <td style="display: flex;">
                            <img src="http://<?php echo $_SERVER['HTTP_HOST']; ?>/skins/page/images/datos.png" style="width: 50px;margin-left: -10px" alt="Imagen de datos">
                            <span style="color: #95C11F; display:flex;justify-content: center;align-items: center;font-size: 14px">Datos del Asociado</span>
                        </td>
                    </tr>
                    <tr align="left">
                        <td>
                            <strong style="color: #1D1D1B">Nombre: </strong><span style="color: #616160"><?php echo $this->data["inscripcionboleteria_nombre"]; ?></span>
                        </td>
                    </tr>
                    <tr align="left">
                        <td>
                            <strong style="color: #1D1D1B">N&#250;mero de c&#233;dula:</strong><span style="color: #616160"><?php echo $this->data["inscripcionboleteria_documento"]; ?></span>
                        </td>
                    </tr>
                    <tr align="left">
                        <td>
                            <strong style="color: #1D1D1B">Correo electr&#243;nico:</strong><span style="color: #616160"><?php echo $this->data["inscripcionboleteria_correo"]; ?></span>
                        </td>
                    </tr>
                    <tr align="left">
                        <td>
                            <strong style="color: #1D1D1B">Tel&#233;fono:</strong><span style="color: #616160"><?php echo $this->data["inscripcionboleteria_telefono"]; ?></span>
                        </td>
                    </tr>
                    <?php if ($this->data['asociado'] == "") { ?>
                        <tr align="center">
                            <td style="display: flex;width: 100%;">
                                <button style="background-color: #0033a1;color: white;border-radius: 5px;padding: 10px 20px;border: none;width: 100%;cursor: pointer;">
                                    <a href="https://fesdis.com.co/administracion/inscripcionesboleteria/" style="text-decoration: none;color: white;"> Aprobar o anular solicitud</a>
                                </button>
                            </td>
                        </tr>
                    <?php } ?>
                </table>
            </td>

            <td style="width: 250px; padding: 10px 30px 10px 30px;">
                
                <table border="0" cellpadding="2" cellspacing="0" width="100%" style="">
                    <tr>
                        <td style="display: flex;">
                            <img src="http://<?php echo $_SERVER['HTTP_HOST']; ?>/skins/page/images/descripcion.png" style="width: 50px;margin-left: -12px" alt="Imagen de descripcion">
                            <span style="color: #95C11F;display:flex;justify-content: center;align-items: center;font-size: 14px">Descripci&#243;n de solicitud</span>
                        </td>
                    </tr>
                    <tr align="left">
                        <td>
                        <strong style="color: #1D1D1B">Nombre del Evento:</strong><span style="color: #616160"><?php echo $this->evento[$this->data["inscripcionboleteria_evento"]]; ?></span>
                        </td>
                    </tr>
					<tr align="left">
                        <td>
                            <strong style="color: #1D1D1B">Fecha de la solicitud:</strong>
                            <span style="color: #616160">
                                <?php echo $this->data["inscripcionboleteria_fecha"]; ?>
                            </span>
                        </td>
                    </tr>
					<?php if ($this->data["inscripcionboleteria_obra"]) { ?>
						<tr align="left">
							<td>
							<strong style="color: #1D1D1B">Nombre de la obra:</strong><span style="color: #616160"><?php echo $this->data["inscripcionboleteria_obra"]; ?></span>
							</td>
						</tr>
						<tr align="left">
							<td>
								<strong style="color: #1D1D1B">Fecha de la obra:</strong>
								<span style="color: #616160">
									<?php echo $this->data["inscripcionboleteria_fechaobra"]; ?>
								</span>
							</td>
						</tr>
						<tr align="left">
							<td>
								<strong style="color: #1D1D1B">Hora de la obra:</strong>
								<span style="color: #616160">
									<?php
										if ($this->data["inscripcionboleteria_periodo"] == 1) {
											$periodo = "AM";
										} else {
											$periodo = "PM";
										}
									?>
									<?php echo $this->data["inscripcionboleteria_hora"] . " " . $periodo; ?>
								</span>
							</td>
						</tr>
						<tr align="left">
							<td>
							<strong style="color: #1D1D1B">Silla:</strong><span style="color: #616160"><?php echo $this->data["inscripcionboleteria_silla"]; ?></span>
							</td>
						</tr>
					<?php } ?>
                    <tr align="left">
                        <td>
                        <strong style="color: #1D1D1B">Boleter&#237;a:</strong><span style="color: #616160"><?php if($this->data["cproducto"] == "1" || $this->data["cproducto"] == "3"){ echo "Virtual"; } else { echo "Físico"; } ?></span>
                        </td>
                    </tr>
                    <tr align="left">
                        <td>
                        <strong style="color: #1D1D1B">Cantidad de boletas:</strong><span style="color: #616160"><?php echo $this->data["inscripcionboleteria_cantidad"]; ?></span>
                        </td>
                    </tr>
                    <tr align="left">
                        <td>
                            <strong style="color: #1D1D1B">Tipo de boleta:</strong>
                            <span style="color: #616160">
                                <?php 
                                    $tipo_boleta_bd = $this->boleta[$this->data["inscripcionboleteria_tipoboleta"]];

                                    if ($tipo_boleta_bd) {
                                        echo $tipo_boleta_bd;
                                    } else {
                                        if($this->data["cproducto"] == "3"){
                                            echo "Teatro";
                                        }
                                    }
                                ?>
                            </span>
                        </td>
                    </tr> 
                    <tr align="left">
                        <td>
                        <strong style="color: #1D1D1B">N&#250;mero de cuotas:</strong><span style="color: #616160"><?php echo $this->data["inscripcionboleteria_cuotas"]; ?></span>
                        </td>
                    </tr>        
                    <tr align="left">
                        <td>
                        <strong style="color: #1D1D1B">Tipo de entrega:</strong><span style="color: #616160"><?php if($this->data["centrega"] == "1"){ echo "Virtual"; } else if($this->data["centrega"] == "2"){ echo "Física"; } else if($this->data["centrega"] == "3") {echo "Teatro"; }; ?></span>
                        </td>
                    </tr>  
                    <?php if($this->data["inscripcionboleteria_email"]){?>
                        <tr align="left">
                        <td>
                            <strong style="color: #1D1D1B">Correo electr&#243;nico:</strong><div><span style="color: #616160"><?php echo $this->data["inscripcionboleteria_email"] ?></span></div>
                        </td>
                        </tr>
                    <?php } ?>
                    <?php if($this->data["inscripcionboleteria_oficina"]){?>
                        <tr align="left">
                        <td>
                            <strong style="color: #1D1D1B">Oficina:</strong> <span style="color: #616160"><?php if($this->data["inscripcionboleteria_oficina"] == "1"){ echo "AVENIDA jÍMENEZ No. 7-25, OFICINA 811"; } ?></span>
                        </td>
                        </tr>
                    <?php } ?>
                    <tr align="left">
                        <td>
                        <strong style="color: #1D1D1B">Aceptaci&#243;n de protecci&#243;n de datos y autorizaciones de descuento: </strong><span style="color: #616160">SI</span>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td align="center" colspan="2" style="border-top: 3px solid #77A53C;">
                <div style="color: #95C11F; margin-top: 27px">RESUMEN DE COMPRA</div>
            </td> 
        </tr>
        <tr>
            <td align="center" colspan="2">
                <span style="color: #95C11F">Valor a Cancelar: $<?php echo number_format($this->data["inscripcionboleteria_total"]) ?> Pesos</span>
            </td> 
        </tr>
        <tr>
            <td align="center" colspan="2">
            <div style="background: #FFFFFF;color:#000000; font-size:12px; font-family:Arial; padding:27px;">
                <span>✓</span><strong>  Aceptaci&#243;n de protecci&#243;n de datos y autorizaciones de descuento</strong><br><br>
                <span><strong>PROTECCI&#211;N DE DATOS</strong><br>Autorizo a FESDIS para que los datos personales recolectados sean tratados dentro de las políticas y procedimientos de “Protección de Datos Personales” del Fondo de Empleados y de conformidad con la ley 1581 de 2012 y Decreto 1377 de 2013. La información de datos personales se almacenará en la base de datos para propósitos comerciales de otorgamiento de crédito y actividades de Convenios y Servicios en beneficio de los asociados. FESDIS ha dispuesto de los siguientes canales de comunicación para recibir solicitudes, para conocer, actualizar, rectificar o suprimir la información suministrada en la oficina ubicada en la AV. JIMÉNEZ 7 25 OF 811, en nuestra página web www.fesdis.com.co y en el correo electrónico info@fesdis.com.co.</span> <br><br>
                <span><strong>AUTORIZACIONES</strong></span><br>
                <span>
                    1. Autorizo a mi empleador y/o FESDIS para que descuenten y soliciten el descuento respectivamente, de cualquier suma de dinero aquí aprobada para la adquisición de los bienes y/o servicios objeto de esta solicitud, de cualquiera de mis ingresos pagados por nómina, incluidos sin limitarse mi salario, prestaciones sociales, pago vacaciones, bonos de mera liberalidad y/o pagos de incapacidades laborales que como empleado tenga derecho a percibir.<br>
                    2. En caso de que se termine mi relación laboral con la SDIS  y/o que me retire de FESDIS autorizo a mi empleador y/o FESDIS para que descuenten y soliciten el descuento respectivamente, del saldo de cualquiera de mis obligaciones con FESDIS tanto de mis aportes, como de cualquiera de los sumas de dinero a las que tenga derecho relacionada con la terminación de mi relación laboral, incluyendo sin limitarse a salario, prestaciones sociales, pago vacaciones, bonos de mera liberalidad y/o pagos de incapacidades laborales que como empleado tenga derecho a percibir en mi liquidación.<br>
                    3. Autorizo a FESDIS para que el dinero descontado por los bienes y servicios precitados sea pagado al proveedor o prestador del servicio, en los plazos pactados con este último.<br>
                    4. Autorizo a FESDIS en caso de presentarse mora superior a 30 días en cualquiera de mis obligaciones pueda cancelar o suspender la prestación del servicio contratado de forma automática y sin que recaiga en FESDIS ningún tipo de responsabilidad.<br>
                    5. Expresamente autorizo a FESDIS y/o a quien en el futuro ostente la calidad de acreedor de la (s) obligación (es) por mí contraídas con FESDIS, para que consulte y reporte con fines estadísticos, de control, supervisión y de información comercial a otras entidades, a cualquier central de riesgos las referencias relativas a mi nombre y documento de identificación, a mi comportamiento y crédito comercial, hábitos de pago, y en general al cumplimiento de mis obligaciones.<br>
                    6. Declaro (amos) que la información suministrada en esta solicitud concuerda con la realidad y que mis ingresos provienen de actividades lícitas y asumo plena responsabilidad por la veracidad de esta.<br>
                </span>
            </div>
            </td>
        </tr>
    </tbody>
    
    </table>
</div>