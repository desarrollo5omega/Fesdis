
<h1 class="titulo-principal py-2"><i class="fas fa-ticket"></i> <?php echo $this->titlesection; ?></h1>

<div class="container-fluid">
    <div class="content-dashboard">
        <div class="detalle-boleteria">
            <div class="container">
                <div class="row">

                    <div class="col-md-12 p-0">
                        <div align="center" class="alert-bol" style="padding: 11px 0px !important;">
                            <div class="alert alert-info" role="alert">
                                <img src="/skins/page/images/aprobado.png" alt="" style="    width: 45px; position: relative; bottom: 2px;">
                                <span>Apreciado(a) Asociado(a), tu solicitud se encuentra en proceso, pronto recibirás un correo de confirmación. Gracias</span>
                            </div>
                        </div>
                    </div>

                    <div class="col ps-0">
                        <div class="d-flex align-items-center">
                            <div class="card w-100">
                                <div class="card-header d-flex align-items-center">
                                    <i class="fas fa-id-card me-2"></i>
                                    <span>Datos del Asociado</span>
                                </div>
                                <div class="card-body">
                                    <div align="left"><strong>Nombre:</strong> <span class="detail-bol"><?php echo $this->confirmacion3->inscripcionboleteria_nombre ?></span></div>
                                    <div align="left"><strong>Número de Cédula: <span class="detail-bol"></strong> <?php echo $this->confirmacion3->inscripcionboleteria_documento ?></span></div>
                                    <div align="left"><strong>Correo Electrónico: <span class="detail-bol"></strong> <?php echo $this->confirmacion3->inscripcionboleteria_correo ?></span></div>
                                    <div align="left"><strong>Teléfono:</strong> <span class="detail-bol"><?php echo $this->confirmacion3->inscripcionboleteria_telefono ?></span></div> </br>
                                </div>
                            </div>
                            <div>
                                <div align="left" class="d-flex align-items-center"></div>
                                
                            </div>
                        </div>
                    </div>


                    <div class="col pe-0">
                        <div class="d-flex align-items-center">
                            <div class="card w-100">
                                <div class="card-header d-flex align-items-center">
                                    <i class="fas fa-align-left me-2"></i>&nbsp;
                                    <span>Descripción de Solicitud</span>
                                </div>
                                <div class="card-body">
                                    <div><strong>Nombre del Evento:</strong> <span class="detail-bol"><?php echo $this->evento[$this->confirmacion3->inscripcionboleteria_evento] ?></span> </div>	
                                    <div><strong>Boletería:</strong> <span class="detail-bol"><?php if($this->confirmacion3->cproducto == "1" || $this->confirmacion3->cproducto == "3"){ echo "Virtual";} else { echo "Físico";} ?></span> </div>
                                    <div><strong>Cantidad de Boletas: <span class="detail-bol"></strong> <?php echo $this->confirmacion3->inscripcionboleteria_cantidad ?> </div>
                                    <div>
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
                        </div>
                    </div>

                    <div class="col-md-12 text-center" style="border-top: 3px solid #77A53C; margin-top: 25px; padding-top: 30px;">
                        <div class="grisTitle" style="font-size: 18px;">Valor a Cancelar: </div>
                        <span class="grisTitle" style="font-size: 40px;">$ <?php echo number_format($this->confirmacion3->inscripcionboleteria_total) ?> </span>
                    </div>

                    <div class="col-md-12 p-0 mb-1 mt-4">
                        <div class="alert alert-info" role="alert">
                            <div align="center" class="alert-bol">Nota: Entrega boletería virtual en 12 horas y boletería física en 24 horas</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
</div>