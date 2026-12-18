<div class="titulo-internas" style="background-image:url(/skins/page/images/fondo-naranja.jpg)">
    <div align="center"><h2>Confirmación de Solicitud de Boletería</h2></div>
</div>
<div class="detalle-boleteria">
    <div class="container">


        <div align="right" class="mt-4 mb-4"><a href="/page/login/logout" class="enlace-salir">Cerrar sesión <i class="fas fa-sign-out-alt"></i></a></i></div>

        <div class="row">
            <div class="col-md-12 p-0">
                <div align="center" class="alert-bol" style="padding: 11px 0px !important;">
                    <img src="/skins/page/images/aprobado.png" alt="" style="    width: 45px; position: relative; bottom: 2px;">
                    <span>Apreciado(a) Asociado(a), tu solicitud se encuentra en proceso, pronto recibirás un correo de confirmación. Gracias</span></div>
            </div>
        </div>

        <div class="row caja-bol-detail mt-4 mb-4">

        <div class="col-md-6 d-flex align-items-center borde-verde">
            <div>
            <div align="left" class="d-flex align-items-center"><img class="img-datos" src="/skins/page/images/datos.png" alt=""><h2>Datos del Asociado</h2></div>
            <div align="left"><strong>Nombre:</strong> <span class="detail-bol"><?php echo $this->confirmacion3->inscripcionboleteria_nombre ?></span></div>
            <div align="left"><strong>Número de Cédula: <span class="detail-bol"></strong> <?php echo $this->confirmacion3->inscripcionboleteria_documento ?></span></div>
            <div align="left"><strong>Correo Electrónico: <span class="detail-bol"></strong> <?php echo $this->confirmacion3->inscripcionboleteria_correo ?></span></div>
            <div align="left"><strong>Teléfono:</strong> <span class="detail-bol"><?php echo $this->confirmacion3->inscripcionboleteria_telefono ?></span></div> </br>
            </div>
        </div>


        <div class="col-md-6 d-flex align-items-center ps-3">
            <div>
            <div align="left" class="d-flex align-items-center"><img class="img-descrip" src="/skins/page/images/descripcion.png" alt=""><h2>Descripción de Solicitud</h2></div>
            <div align="left"><strong>Nombre del Evento:</strong> <span class="detail-bol"><?php echo $this->evento[$this->confirmacion3->inscripcionboleteria_evento] ?></span> </div>	
            <div align="left"><strong>Boletería:</strong> <span class="detail-bol"><?php if($this->confirmacion3->cproducto == "1" || $this->confirmacion3->cproducto == "3"){ echo "Virtual";} else { echo "Físico";} ?></span> </div>
            <div align="left"><strong>Cantidad de Boletas: <span class="detail-bol"></strong> <?php echo $this->confirmacion3->inscripcionboleteria_cantidad ?> </div>
            <div align="left">
                <strong>Tipo de boleta:</strong>
                <span class="detail-bol">
                    <?php
                        $tipo_boleta_bd = $this->boleta[$this->confirmacion3->inscripcionboleteria_tipoboleta];
                        if ($tipo_boleta_bd) {
                            echo $tipo_boleta_bd;
                        } else {
                            if($this->confirmacion3->cproducto == "3"){
                                echo "Teatro";
                            }
                        }
                    ?>
                </span>
            </div>
            <?php if($this->confirmacion3->inscripcionboleteria_fechaobra != "0000-00-00"){?>
                <div align="left"><strong>Fecha de la obra:</strong> <span class="detail-bol"><?php echo $this->confirmacion3->inscripcionboleteria_fechaobra ?></span></div>
            <?php } ?>
            <?php if($this->confirmacion3->inscripcionboleteria_hora){?>
                <div align="left">
                    <strong>Hora de la obra:</strong>
                    <span class="detail-bol">
                        <?php
                            if ($this->confirmacion3->inscripcionboleteria_periodo == 1) {
                                $periodo = "AM";
                            } else {
                                $periodo = "PM";
                            }
                        ?>
                        <?php echo $this->confirmacion3->inscripcionboleteria_hora ." ". $periodo;  ?>
                    </span>
                </div>
            <?php } ?>
            <?php if($this->confirmacion3->inscripcionboleteria_obra){?>
                <div align="left"><strong>Nombre de la obra:</strong> <span class="detail-bol"><?php echo $this->confirmacion3->inscripcionboleteria_obra ?></span></div>
            <?php } ?>
            <?php if($this->confirmacion3->inscripcionboleteria_silla){?>
                <div align="left"><strong>Silla:</strong> <span class="detail-bol"><?php echo $this->confirmacion3->inscripcionboleteria_silla ?></span></div>
            <?php } ?>
            <?php if($this->confirmacion3->	inscripcionboleteria_valorboleta){?>
                <div align="left"><strong>Valor de la boleta:</strong> <span class="detail-bol">$ <?php echo number_format($this->confirmacion3->inscripcionboleteria_valorboleta) ?></span></div>
            <?php } ?>
            <div align="left"><strong>Número de Cuotas:</strong> <span class="detail-bol"><?php echo $this->confirmacion3->inscripcionboleteria_cuotas ?></span></div>
            <div align="left"><strong>Tipo de Entrega:</strong> <span class="detail-bol"><?php if($this->confirmacion3->centrega == "1"){echo "Virtual";} else if ($this->confirmacion3->centrega == "2"){echo "Física";} else { echo "Teatro"; } ?></span></div>
            <?php if($this->confirmacion3->inscripcionboleteria_email){?>
                <div align="left"><strong>Correo electrónico:</strong> <span class="detail-bol"><?php echo $this->confirmacion3->inscripcionboleteria_email ?></span></div>
            <?php } ?>
            <?php if($this->confirmacion3->inscripcionboleteria_oficina){?>
                <div align="left"><strong>Oficina:</strong> <span class="detail-bol"><span style="color: #616160"><?php if($this->confirmacion3->inscripcionboleteria_oficina == "1"){ echo "AVENIDA jÍMENEZ No. 7-25, OFICINA 811"; } ?></span></div>
            <?php } ?>
            </div>
        </div>

        <div class="col-md-12 text-center" style="border-top: 3px solid #77A53C; margin-top: 25px; padding-top: 30px;">
                <div style="color: #95C11F; font-weight:600; margin-bottom: 7px;">RESUMEN DE COMPRA</div>
                <div style="color: #95C11F; font-weight:600">Valor a Cancelar: $<?php echo number_format($this->confirmacion3->inscripcionboleteria_total) ?> Pesos</div>
        </div>

        </div>

        <div class="row">
            <div class="col-md-12 p-0 mb-5">
                <div align="center" class="alert-bol">Nota: Entrega boletería virtual en 12 horas y boletería física en 24 horas</div>
            </div>
        </div>
    </div>
</div>