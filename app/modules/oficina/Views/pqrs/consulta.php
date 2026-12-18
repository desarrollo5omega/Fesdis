<h1 class="titulo-principal py-2"><?php echo $this->titlesection; ?></h1>

        <form id="formulario_consulta" method="post" action="" class="form-custom">
            <div class="row p-0 mx-0">
                <div class="col-lg-12 mb-4">
                    <div class="alert alert-info" role="alert">
                        <strong>Sistema PQRSF</strong>
                        <div>El Sistema de Peticiones, Quejas, Reclamos y Sugerencias (PQRSF) es una herramienta que nos permite conocer las inquietudes y manifestaciones que tienen nuestros asociados para que tengamos la oportunidad de fortalecer nuestro servicio y seguir en el camino hacia la excelencia operativa.</div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="row mx-0 p-0">
                        <div class="col-lg-4 col-12 mb-3">
                            <div class="card detalles">
                                <div class="card-header d-flex align-items-center">
                                    <i class="fas fa-search me-2"></i>
                                    <span>Busca por:</span>
                                </div>
                                <div class="card-body">
                                    <div class="row mx-0 p-0">
                                        <div class="col-lg-12 mb-3">
                                            <label for="pqr_documento" class="form-label">N° de radicado</label>
                                            <div class="input-group">
                                                <input type="number" value="<?php echo $this->consecutivo; ?>" min="0" name="consecutivo" placeholder="Consecutivo de radicado" class="form-control">
                                            </div>
                                            <div class="help-block with-errors"></div>
                                        </div>
                                        <div class="col-lg-12 mb-3">
                                            <label for="pqr_nombre"  class="form-label">No de documento</label>
                                            <div class="input-group">
                                                <input type="text" value="<?php echo $this->documento; ?>" min="0" name="documento" placeholder="No de documentos" class="form-control">
                                            </div>
                                            <div class="help-block with-errors"></div>
                                        </div>
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-guardar-form w-100 mt-3">CONSULTAR</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-8 col-12">
                            <div class="card detalles">
                                <div class="card-header d-flex align-items-center">
                                    <i class="fas fa-align-left me-2"></i>
                                    <span>Detalle de la Solicitud</span>
                                </div>
                                <div class="card-body">
                                    <div class="row mx-0 p-0">
                                    <?php if(count($this->solicitudes)>0){ ?>
                                        <?php foreach($this->solicitudes as $pqrs){ ?>
                                            <div class="col-lg-6 col-12 mb-2">
                                                <strong>Documento: </strong> 
                                                <span><?= $pqrs->pqr_documento; ?></span>
                                            </div>
                                            <div class="col-lg-6 col-12 mb-2">
                                                <strong>Nombre: </strong> 
                                                <span><?= $pqrs->pqr_nombre; ?></span>
                                            </div>
                                            <div class="col-lg-6 col-12 mb-2">
                                                <strong>Dependencia: </strong> 
                                                <span><?= $pqrs->pqr_dependencia; ?></span>
                                            </div>
                                            <div class="col-lg-6 col-12 mb-2">
                                                <strong>Correo: </strong> 
                                                <span><?= $pqrs->pqr_correo; ?></span>
                                            </div>
                                            <div class="col-lg-6 col-12 mb-2">
                                                <strong>Celular: </strong> 
                                                <span><?= $pqrs->pqr_telefono; ?></span>
                                            </div>
                                            <div class="col-lg-6 col-12 mb-2">
                                                <strong>Fecha solicitud: </strong> 
                                                <span><?= $pqrs->pqr_fecha; ?></span>
                                            </div>
                                            <div class="col-lg-6 col-12 mb-2">
                                                <strong>Tipo: </strong> 
                                                <span><?= $this->list_pqr_tipo[$pqrs->pqr_tipo]; ?></span>
                                            </div>
                                            <div class="col-lg-6 col-12 mb-2">
                                                <strong>Consecutivo: </strong> 
                                                <span><?= $pqrs->pqr_id; ?></span>
                                            </div>
                                            <div class="col-12">
                                                <strong>Mensaje: </strong> 
                                                <span class="justify-text"><?= $pqrs->pqr_mensaje; ?></span>
                                            </div>
                                            <div class="col-lg-6 col-12 mb-2 mb-3">
                                                <strong>Estado: </strong> 
                                                <span><?= $this->list_pqr_estado[$pqrs->pqr_estado]; ?></span>
                                            </div>
                                            <?php 
                                                if ($pqrs->ultimo) {
                                            ?>
                                            <div class="col-12">
                                                <div class="text-center mb-4">
                                                    <span class="subtitle">Trazado de la Solicitud</span>
                                                </div>
                                            </div>
                                            <?php
                                                }
                                            ?>
                                            <?php foreach ($pqrs->ultimo as $valor_seguimiento) { ?>
                                                <?php if($valor_seguimiento->seguimiento_enviar == "1"){ ?>
                                                    <div class="col-12 mb-3">
                                                        <div class="card">
                                                            <div class="card-body">
                                                                <div class="row mx-0 p-0">
                                                                    <div class="col-lg-6 col-12">
                                                                        <div>
                                                                            <strong>Fecha respuesta: </strong>
                                                                            <span><?= $valor_seguimiento->seguimiento_fecha_envio; ?></span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-lg-6 col-12 d-flex justify-content-end">
                                                                        <div>
                                                                            <strong>Usuario / &Aacute;rea: </strong>
                                                                            <span><?= $this->list_pqr_quien[$valor_seguimiento->seguimiento_quien]; ?></span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-12">
                                                                        <div>
                                                                            <strong>Respuesta: </strong>
                                                                            <span><?= $valor_seguimiento->seguimiento_seguimiento; ?></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php } ?>
                                            <?php } ?>
                                        <?php }?>
                                    <?php }else{ ?>
                                        <?php if($_POST['documento']!="" or $_POST['consecutivo']!=""){ ?>
                                            <div class="col-12 text-center mt-3 mb-3">
                                                <strong>Solicitud no encontrada</strong><br>
                                                <span>Por favor revise el No. de radicado o No. de Documento e intente nuevamente.</span>
                                            </div>
                                        <?php } ?>
                                    <?php }?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>

<style>
    .campo{
        background:#EAEAEA;
        border:2px solid white;
        border-radius:15px;
        padding:7px;
        min-width: 300px;
        margin:10px;
        -webkit-box-shadow: 0px 2px 5px 0px rgba(0,0,0,0.45);
        -moz-box-shadow: 0px 2px 5px 0px rgba(0,0,0,0.45);
        box-shadow: 0px 2px 5px 0px rgba(0,0,0,0.45);

    }
    .titulo_consulta{
        color:#299BDA;
        font-size:20px;
        font-weight:bold;
    }
    .btn-azul{
        background:#299BDA;
        color:#FFFFFF;
        font-weight:bold;
        border-radius:15px;
    }
    
    .caja_solicitud{
        background:#EAEAEA;
        border:2px solid white;
        border-radius:15px;
        padding:25px;
        margin:10px;
        -webkit-box-shadow: 0px 2px 5px 0px rgba(0,0,0,0.45);
        -moz-box-shadow: 0px 2px 5px 0px rgba(0,0,0,0.45);
        box-shadow: 0px 2px 5px 0px rgba(0,0,0,0.45);
    }  
    
    .titulo_tabla{
        background:#299BDA;
        color: #FFFFFF;
        font-weight:bold;
        line-height:30px;
        padding:5px;
    }
    .titulo_tabla2{
        background:#FFFFFF;
        font-weight:bold;
        line-height:30px;
        padding:5px;
    }    
    
</style>

