<style>
	footer, header, .flotantes{
		display: none !important;
	}
</style>


<div class="container-fluid afiliaciones">
	<div class="">
		<div class="row">
			<div class="col-lg-3">
				<img src="/images/logopequenio.png">
			</div>
			<div class="col-lg-9 d-flex justify-content-end align-items-center">
				<?php if ($this->existe > 0) { ?>
					<b class="title-firma-asociado">Contenido no disponible</b>
				<?php } else { ?>
					<b class="title-firma-asociado"><?= $this->lista_auxilios[$this->content->auxiliosolicitar]->auxilio_nombre; ?>
						<p class="d-flex justify-content-end" style="font-size: 15px">Usuario Comite: <?php $user = $_GET['u']; ?><?= $this->list_comite[$user]->comite_nombres; ?></p>
					</b>
				<?php } ?>
			</div>
		</div>
	</div>
	<?php if ($this->existe > 0) { ?>
		<div class="row">
		  <div class="col-12 col-md-8 offset-md-2">
			<div class="alert alert-info text-center mt-5" role="alert">
			  <strong>Aprobación registrada</strong><br>
			  El usuario ya ha otorgado previamente su aprobación para el auxilio en cuestión, por lo cual esta acción no puede realizarse nuevamente.
			</div>
		  </div>
		</div>

	<?php } else { ?>
	<style>
		:root {
		  --primary-soft: #f8f9fa;
		  --border-color: #dee2e6;
		  --text-muted: #6c757d;
		}

		.card {
		  border: 1px solid var(--border-color);
		  box-shadow: 0 1px 3px rgba(0,0,0,0.05);
		}

		.card-header {
		  background-color: #f1f3f5;
		  font-weight: 600;
		  font-size: 1.1rem;
		  text-transform: uppercase;
		  letter-spacing: 0.5px;
		  border-bottom: 1px solid var(--border-color);
		}

		.form-label {
		  font-weight: 500;
		  color: #495057;
		}

		.info-label {
		  font-weight: 500;
		  color: #212529;
		  font-size: 0.925rem;
		}

		.info-value {
		  color: #495057;
		  font-size: 0.95rem;
		}

		.btn-guardar {
		  background-color: #0d6efd;
		  border: none;
		  padding: 0.5rem 1.5rem;
		  font-weight: 500;
		}

		.btn-guardar:hover {
		  background-color: #0b5ed7;
		}

		.btn-cancelar {
		  background-color: #dc3545;
		  border: none;
		  padding: 0.5rem 1.5rem;
		  font-weight: 500;
		}

		.btn-cancelar:hover {
		  background-color: #bb2d3b;
		}

		.docs .row > div {
		  padding-top: 0.5rem;
		  padding-bottom: 0.5rem;
		  border-bottom: 1px dashed #e9ecef;
		}

		.docs .row > div:last-child {
		  border-bottom: none;
		}

		.icon-azul {
		  color: #0d6efd;
		}

		.input-icono {
		  background-color: #f8f9fa;
		  border-right: none;
		}

		.form-control:focus {
		  box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
		}

		@media (max-width: 768px) {
		  .botones-acciones {
			flex-direction: column;
		  }
		  .botones-acciones .btn {
			width: 100%;
			margin-bottom: 0.5rem;
		  }
		}
	</style>
    <h1 class="h3 mb-4 text-center text-dark fw-bold">
      <i class="fas fa-info-circle text-primary me-2"></i>
      <?php echo $this->titlesection; ?>
    </h1>

    <div class="row justify-content-center">
      <div class="col-lg-11 col-xl-10">
        <div class="card shadow-sm">
          <div class="card-body p-4 p-md-5">
            <form class="text-left" enctype="multipart/form-data" method="post" action="/page/solicitudauxilios/aprobar/">
              <input type="hidden" name="csrf" id="csrf" value="<?php echo $this->csrf ?>">
              <input type="hidden" name="csrf_section" id="csrf_section" value="<?php echo $this->csrf_section ?>">
              <input type="hidden" name="auxiliosacta_solicitud" id="auxiliosacta_solicitud" value="<?= $this->content->aux_id ?>">
              <input type="hidden" name="auxiliosacta_usuario" id="auxiliosacta_usuario" value="<?= $this->list_comite[$user]->comite_id; ?>">
              <?php if ($this->content->aux_id) { ?>
                <input type="hidden" name="id" id="id" value="<?= $this->content->aux_id; ?>" />
              <?php } ?>

              <div class="row g-4">
                <!-- Información del Solicitante -->
                <div class="col-lg-6">
                  <div class="card h-100">
                    <div class="card-header text-center">
                      Información del Solicitante
                    </div>
                    <div class="card-body">
                      <div class="row g-3">
                        <div class="col-sm-5"><span class="info-label">Nombre</span></div>
                        <div class="col-sm-7"><span class="info-value"><?= $this->content->aux_nombres ?></span></div>

                        <div class="col-sm-5"><span class="info-label">No. Identificación</span></div>
                        <div class="col-sm-7"><span class="info-value"><?= $this->content->aux_identificacion ?></span></div>

                        <div class="col-sm-5"><span class="info-label">No. Celular</span></div>
                        <div class="col-sm-7"><span class="info-value"><?= $this->content->aux_celular ?></span></div>

                        <div class="col-sm-5"><span class="info-label">Correo</span></div>
                        <div class="col-sm-7"><span class="info-value"><?= $this->content->aux_correoelectronico ?></span></div>

                        <div class="col-sm-5"><span class="info-label">Fecha de la Solicitud</span></div>
                        <div class="col-sm-7"><span class="info-value"><?= $this->content->aux_fecha ?></span></div>
                      </div>

                      <div class="mt-4">
                        <label for="auxiliosacta_observacion" class="form-label text-center d-block">
                          Comentario adicional (opcional)
                        </label>
                        <div class="input-group">
                          <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                          <input type="text" name="auxiliosacta_observacion" id="auxiliosacta_observacion" class="form-control" placeholder="Escriba aquí si desea dejar un comentario...">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Detalle del Auxilio -->
                <div class="col-lg-6">
                  <div class="card h-100">
                    <div class="card-header text-center">
                      <?= $this->lista_auxilios[$this->content->auxiliosolicitar]->auxilio_nombre; ?>
                    </div>
                    <div class="card-body">
                      <div class="row g-3 mb-3">
                        <div class="col-sm-4"><strong>Requisitos:</strong></div>
                        <div class="col-sm-8 small"><?= $this->lista_auxilios[$this->content->auxiliosolicitar]->auxilio_requisitos ?></div>

                        <div class="col-sm-4"><strong>Plazo:</strong></div>
                        <div class="col-sm-8 small"><?= $this->lista_auxilios[$this->content->auxiliosolicitar]->auxilio_plazo ?></div>

                        <div class="col-sm-4"><strong>Nota:</strong></div>
                        <div class="col-sm-8 small"><?= $this->lista_auxilios[$this->content->auxiliosolicitar]->auxilio_observaciones ?></div>
                      </div>

                      <hr class="my-3">

                      <div>
                        <strong class="d-block mb-2">* Documentos adjuntos:</strong>
                        <div class="docs">
                          <?php foreach ($this->lista_campos as $key => $valores) { ?>
                            <?php if ($valores->auxiliosdocs_auxilio_id == $this->content->auxiliosolicitar) { ?>
                              <div class="row align-items-center">
                                <div class="col-md-8">
                                  <small>
                                    <i class="fas fa-file-archive icon-azul me-1"></i>
                                    <span class="text-success"><?= $valores->auxiliosdocs_nombre ?></span>
                                  </small>
                                </div>
                                <div class="col-md-4 text-md-end mt-1 mt-md-0">
                                  <a href="/files/<?= $this->lista_files[$this->content->aux_id.$valores->auxiliosdocs_id.$this->lista_auxilios[$this->content->auxiliosolicitar]->auxilio_id]->auxiliosfiles_nombre ?>"
                                     target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye me-1"></i> Ver
                                  </a>
                                </div>
                              </div>
                            <?php } ?>
                          <?php } ?>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Comentario Fesdis -->
              <div class="row mt-4">
                <div class="col-12">
                  <div class="card">
                    <div class="card-header text-center">
                      Comentarios Adicionales Fesdis
                    </div>
                    <div class="card-body bg-light">
                      <p class="mb-0 small text-muted">
                        <?= $this->comite->comite_auxilios_comen ?: 'Sin comentarios adicionales.' ?>
                      </p>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Botones de acción -->
              <div class="botones-acciones d-flex justify-content-center gap-3 mt-4 flex-wrap">
                <button class="btn btn-guardar text-white" type="submit" onclick="return confirmApprove();" name="estado" value="1">
                  <i class="fas fa-check me-1"></i> Aprobar Solicitud
                </button>
                <button class="btn btn-cancelar text-white" type="submit" onclick="return confirmReject();" name="estado" value="2">
                  <i class="fas fa-times me-1"></i> Negar Solicitud
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
	<?php } ?>
</div>

<script>
  function confirmApprove() {
    return confirm("¿ Estás seguro de que quieres APROBAR esta solicitud ?");
  }

  function confirmReject() {
    return confirm("¿ Estás seguro de que quieres RECHAZAR esta solicitud ?");
  }
</script>