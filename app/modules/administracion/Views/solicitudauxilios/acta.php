<h1 class="titulo-principal py-2"><i class="fas fa-history"></i> <?php echo $this->titlesection; ?></h1>
<div class="container-fluid">
	<form class="text-left" enctype="multipart/form-data" method="post" action="<?php echo $this->routeform;?>" data-bs-toggle="validator">
        <div class="content-dashboard">
            <input type="hidden" name="csrf" id="csrf" value="<?php echo $this->csrf ?>">
            <input type="hidden" name="csrf_section" id="csrf_section" value="<?php echo $this->csrf_section ?>">
            <input type="hidden" name="auxiliosacta_solicitud" id="auxiliosacta_solicitud" value="<?= $this->content->aux_id ?>">
            <input type="hidden" name="auxiliosacta_usuario" id="auxiliosacta_usuario" value="<?= $this->list_comite[$user]->comite_id; ?>">
            <?php if ($this->content->aux_id) { ?>
                <input type="hidden" name="id" id="id" value="<?= $this->content->aux_id; ?>" />
            <?php }?>
            <div class="row">
                <div class="col-6">
                    <div class="title-auxilio p-2 text-center">
                        INFORMACIÓN DEL SOLICITANTE
                    </div>
                    <div class="row mt-3">
                        <div class="col-4 mb-2">
                            <label>Nombre</label>
                        </div>
                        <div class="col-8 mb-2"><?= $this->content->aux_nombres ?></div>
                        <div class="col-4 mb-2">
                            <label>No. Identificación</label>
                        </div>
                        <div class="col-8 mb-2"><?= $this->content->aux_identificacion ?></div>
                        <div class="col-4 mb-2">
                            <label>No. Celular</label>
                        </div>
                        <div class="col-8 mb-2"><?= $this->content->aux_celular ?></div>
                        <div class="col-4 mb-2">
                            <label>Correo</label>
                        </div>
                        <div class="col-8 mb-2"><?= $this->content->aux_correoelectronico ?></div>
                        <div class="col-4 mb-2">
                            <label>Fecha de la Solicitud</label>
                        </div>
                        <div class="col-8 mb-2"><?= $this->content->aux_fecha ?></div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="title-auxilio p-2 text-center" style="text-transform: uppercase;">
                        <?= $this->lista_auxilios[$this->content->auxiliosolicitar]->auxilio_nombre; ?>
                    </div>
                    <div class="mt-3">
                        <div class="row">
                            <div class="col-2">
                                <label>Requisitos: </label>
                            </div>
                            <div class="col-10">
                                <span><?= $this->lista_auxilios[$this->content->auxiliosolicitar]->auxilio_requisitos ?></span>
                            </div>
                            <div class="col-2">
                                <label>Plazo: </label>
                            </div>
                            <div class="col-10">
                                <span><?= $this->lista_auxilios[$this->content->auxiliosolicitar]->auxilio_plazo ?></span>
                            </div>
                            <div class="col-2">
                                <label>Nota: </label>
                            </div>
                            <div class="col-10">
                                <span><?= $this->lista_auxilios[$this->content->auxiliosolicitar]->auxilio_observaciones ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="adjunto mt-4">

                        <label>* Documentos adjuntos a la solicitud: </label>
						
						<div class="alert alert-info d-flex justify-content-between align-items-center" role="alert" style="font-size: 14px; padding: 4px;">
							<span>
								Enviar enlace para carga o actualización de Documentos asociados a esta solicitud
							</span>
							<a class="btn btn-azul btn-xs p-1" href="/administracion/solicitudauxilios/reecorreo?id=<?= $this->content->aux_id; ?>" data-toggle="tooltip" data-placement="top" title="Enviar enlace">
								<i class="fas fa-envelope"></i>
							</a>
						</div>


                        <div class="docs row mt-2">
                            <?php foreach ($this->lista_campos as $key => $valores) { ?>
                                <?php if ($valores->auxiliosdocs_auxilio_id == $this->content->auxiliosolicitar) { ?>
                                    <div class="col-8 mb-2 align-self-center">
                                        <span class="color-verde"><i class="fas fa-file-archive icono-azul"></i> <?= $valores->auxiliosdocs_nombre ?></span>
                                    </div>
                                    <div class="col-4 mb-2 d-flex justify-content-end" id="">
                                        <a class="btn btn-primary" href="/files/<?= $this->lista_files[$this->content->aux_id.$valores->auxiliosdocs_id.$this->lista_auxilios[$this->content->auxiliosolicitar]->auxilio_id]->auxiliosfiles_nombre?>"
                                            target="_blank">Ver Documento</a>
                                    </div>
                                <?php } ?>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="title-auxilio p-2 text-center mt-5" style="text-transform: uppercase;">Movimientos del Comite</div>
                        <div class="row mt-3">
                            <?php
                                $nombres_comite_historico = [
                                    5  => 'Yuri Catherine Ipuz Perdomo',
                                    6  => 'Héctor Alfonso Cubides Parada',
                                    7  => 'Leila Ruth López Candia',
                                    8  => 'Norma Lila Martínez Barrios',
                                    9  => 'Maryury Johanna León Castro',
                                    10 => 'Johana Marcela Palacios Díaz'
                                ];
                                if ($this->content->aux_id <= 284) {
                                    $comite_real = array_values($this->list_comite);
                                    $ids_historico = array_keys($nombres_comite_historico);
                                    $nombres_ordenados = array_values($nombres_comite_historico);
                                    $comite_render = [];
                                    foreach ($nombres_ordenados as $i => $nombre_historico) {
                                        if (isset($comite_real[$i])) {
                                            $item = clone $comite_real[$i];
                                            $item->comite_nombres = $nombre_historico;
                                        } else {
                                            $item = new stdClass();
                                            $item->comite_id = $ids_historico[$i];
                                            $item->comite_nombres = $nombre_historico;
                                        }
                                        $comite_render[] = $item;
                                    }
                                } else {
                                    $comite_render = $this->list_comite;
                                }
                            ?>
                            <?php foreach ($comite_render as $valor) { ?>
                                <div class="col-4">
                                    <div class="card mb-4">
                                        <div class="card-body">
                                            <div class="mb-3">
                                                Usuario comite: <?= $valor->comite_nombres; ?>
                                            </div>
                                            <div class="">
                                                <?php $estado = $this->lista_acta[$this->content->aux_id.'_'.$valor->comite_id]->auxiliosacta_estado; ?>
                                                <?php if (!$estado) { $estado = 3; } ?>
                                                Estado revisión: <?= $this->lista_estados[$estado] ?>
                                            </div>
                                            <div class="<?php if ($estado == 3) { echo "d-none"; } ?>">
                                                <?php $fecha = $this->lista_acta[$this->content->aux_id.'_'.$valor->comite_id]->auxiliosacta_fecha; ?>
                                                Fecha revisión: <?= $fecha; ?>
                                            </div>
                                            <div class="<?php if ($estado == 3) { echo "d-none"; } ?>">
                                                <?php $observaciones = $this->lista_acta[$this->content->aux_id.'_'.$valor->comite_id]->auxiliosacta_observacion; ?>
                                                Observaciones: <?= $observaciones; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
		<div class="botones-acciones">
            <a href="/administracion/solicitudauxilios/impresion?id=<?php echo $this->content->aux_id?>" class="btn btn-guardar" target="_blank"> <i class="fas fa-file-pdf"></i> Exportar PDF</a>
			<!--<button class="btn btn-guardar" type="submit">Guardar</button>-->
			<a href="<?php echo $this->route; ?>" class="btn btn-cancelar">Cancelar</a>
		</div>
	</form>
</div>