<style>
	footer, header, .flotantes{
		display: none !important;
	}
	* {
		font-size: 15px !important;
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
					<b class="title-firma-asociado">404 | URL no disponible</b>
				<?php } else { ?>
					<b class="title-firma-asociado"><?= $this->lista_auxilios[$this->content->auxiliosolicitar]->auxilio_nombre; ?>
						<p class="d-flex justify-content-end" style="font-size: 15px">Carga / Actualización de Documentos</p>
					</b>
				<?php } ?>
			</div>
		</div>
	</div>
	<?php if ($this->existe > 0) { ?>
		<div class="row">
			<div class="col-3"></div>
			<div class="col-6">
				<div class="card card-false">
					<div class="card-body">
						<div class="text-center d-flex justify-content-center align-self-end">
							<div class="title-firma-asociado titulo mt-5">
								404 | URL NO DISPONIBLE
								<br>
								<p>Esta URL ya no se encuentra diisponible, vuelva a solicitar una liga nueva</p>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-3"></div>
		</div>
	<?php } else { ?>
	<h1 class="titulo-principal py-2" style="font-size: 30px !important"><i class="fas fa-info-circle" style="font-size: 30px !important"></i> <?php echo $this->titlesection; ?></h1>
	<div class="container-fluid mt-2">
		<div class="caja-form">
			<div class="m-4">
				<form class="text-left" enctype="multipart/form-data" method="post" action="/page/solicitudauxilios/actdocs?debug=1" >
					<div class="content-dashboard">
						<input type="hidden" name="csrf" id="csrf" value="<?php echo $this->csrf ?>">
						<input type="hidden" name="csrf_section" id="csrf_section" value="<?php echo $this->csrf_section ?>">
						<input type="hidden" name="auxiliosacta_solicitud" id="auxiliosacta_solicitud" value="<?= $this->content->aux_id ?>">
						<input type="hidden" name="auxiliosacta_usuario" id="auxiliosacta_usuario" value="<?= $this->list_comite[$user]->comite_id; ?>">
						<?php if ($this->content->aux_id) { ?>
							<input type="hidden" name="id" id="id" value="<?= $this->content->aux_id; ?>" />
						<?php }?>
						<div class="row">
							<div class="col-12 p-2">
								<div class="alert alert-info p-2" role="alert">
									* Por favor verifique los documentos, si es el caso adjunte un nuevo documento.
								</div>
							</div>
							<div class="col-4">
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
							<div class="col-8">
								<div class="title-auxilio p-2 text-center" style="text-transform: uppercase;">
									<?= $this->lista_auxilios[$this->content->auxiliosolicitar]->auxilio_nombre; ?>
								</div>
								<div class="mt-3">
									<div class="row">
										<div class="col-3">
											<label>Requisitos: </label>
										</div>
										<div class="col-9">
											<?= $this->lista_auxilios[$this->content->auxiliosolicitar]->auxilio_requisitos ?>
										</div>
										<div class="col-3">
											<label>Plazo: </label>
										</div>
										<div class="col-9">
											<?= $this->lista_auxilios[$this->content->auxiliosolicitar]->auxilio_plazo ?>
										</div>
										<div class="col-3">
											<label>Nota: </label>
										</div>
										<div class="col-9">
											<?= $this->lista_auxilios[$this->content->auxiliosolicitar]->auxilio_observaciones ?>
										</div>
									</div>
								</div>
								<div class="adjunto mt-4">

									<label>* Documentos adjuntos a la solicitud: </label>

									<div class="docs row mt-2">
										<?php foreach ($this->lista_campos as $key => $valores) { ?>
											<?php if ($valores->auxiliosdocs_auxilio_id == $this->content->auxiliosolicitar) { ?>
												<div class="d-flex justify-content-between align-items-center">
													<div class="col-7 mb-2 align-self-center">
														<span class="color-verde"><i class="fas fa-file-archive icono-azul"></i> <?= $valores->auxiliosdocs_nombre ?></span>
													</div>
													<div class="col-5 mb-2 d-flex align-items-center">
														<input type="file" name="docs[]" class="form-control file-document" required style="height: 38px;">
														<input type="hidden" name="files[]" class="form-control" value="<?= $valores->auxiliosdocs_id ?>">
														<input type="hidden" name="auxiliosolicitar" class="form-control" value="<?= $this->content->auxiliosolicitar ?>">
														<a class="btn btn-primary ms-2" href="/files/<?= $this->lista_files[$this->content->aux_id.$valores->auxiliosdocs_id.$this->lista_auxilios[$this->content->auxiliosolicitar]->auxilio_id]->auxiliosfiles_nombre?>"
															target="_blank" style="height: 38px; display: flex; align-items: center; justify-content: center;">
															<i class="fas fa-eye"></i>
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
					<div class="botones-acciones mb-0">
						<button class="btn btn-guardar" type="submit" onclick="return confirmApprove();">Actualizar</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<?php } ?>
</div>

<script>
  function confirmApprove() {
    return confirm("¿ Estás seguro de que quieres enviar esta solicitud ?");
  }
</script>