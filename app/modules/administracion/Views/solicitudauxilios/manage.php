<h1 class="titulo-principal py-2"><i class="fas fa-hands-helping"></i> <?php echo $this->titlesection; ?></h1>
<div class="container-fluid">
	<form class="text-left" enctype="multipart/form-data" method="post" action="<?php echo $this->routeform;?>" data-bs-toggle="validator">
		<div class="content-dashboard">
			<input type="hidden" name="csrf" id="csrf" value="<?php echo $this->csrf ?>">
			<input type="hidden" name="csrf_section" id="csrf_section" value="<?php echo $this->csrf_section ?>">
			<?php if ($this->content->aux_id) { ?>
				<input type="hidden" name="id" id="id" value="<?= $this->content->aux_id; ?>" />
			<?php }?>
			<div class="row">
				<div class="col-2 mb-3">
					<label for="aux_nombres"  class="form-label">Nombres</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<input type="text" value="<?= $this->content->aux_nombres; ?>" name="aux_nombres" id="aux_nombres" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-2 mb-3">
					<label for="aux_identificacion"  class="form-label">Identificación</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<input type="text" value="<?= $this->content->aux_identificacion; ?>" name="aux_identificacion" id="aux_identificacion" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-2 mb-3">
					<label for="aux_celular"  class="form-label">Celular</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<input type="text" value="<?= $this->content->aux_celular; ?>" name="aux_celular" id="aux_celular" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-2 mb-3">
					<label for="aux_correoelectronico" class="form-label">Correo electrónico</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<input type="email" value="<?= $this->content->aux_correoelectronico; ?>" name="aux_correoelectronico" id="aux_correoelectronico" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-2 mb-3">
					<label for="auxiliosolicitar"  class="form-label">Auxilio</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<input type="text" value="<?= $this->content->auxiliosolicitar; ?>" name="auxiliosolicitar" id="auxiliosolicitar" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<?php if($this->content->archivo_eps_med!=""){ ?>
				<div class="col-2 mb-3">
					<label for="archivo_eps_med"  class="form-label">Incapacidad médica de la eps</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<a class="btn btn-azul" href="/files/<?php echo $this->content->archivo_eps_med?>" target="_blank">Clic para ver el documento</a>
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<?php }?>

				<?php if($this->content->archivo_desastres_cal!=""){ ?>
				<div class="col-2 mb-3">
					<label for="archivo_desastres_cal"  class="form-label">Certificado de la oficina de prevención de desastres, bomberos y/o entidad competente</label>
					<label class="input-group">
						<span class="input-group-text input-icono  fondo-azul " ><i class="fas fa-pencil-alt"></i></span>
						<a class="btn btn-azul" href="/files/<?php echo $this->content->archivo_desastres_cal?>" target="_blank">Clic para ver el documento</a>
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<?php }?>

				<?php if($this->content->archivo_libertad_cal!=""){ ?>
				<div class="col-2 mb-3">
					<label for="archivo_libertad_cal"  class="form-label">Certificado de libertad y tradición del inmueble</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<a class="btn btn-azul" href="/files/<?php echo $this->content->archivo_libertad_cal?>" target="_blank">Clic para ver el documento</a>
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<?php }?>

				<?php if($this->content->archivo_arrendamiento_cal!=""){ ?>
				<div class="col-2 mb-3">
					<label for="archivo_arrendamiento_cal"  class="form-label">Contrato de arrendamiento</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<a class="btn btn-azul" href="/files/<?php echo $this->content->archivo_arrendamiento_cal?>" target="_blank">Clic para ver el documento</a>
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<?php }?>

				<?php if($this->content->archivo_defuncion_mue!=""){ ?>
				<div class="col-2 mb-3">
					<label for="archivo_defuncion_mue"  class="form-label">Certificando de defunción</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<a class="btn btn-azul" href="/files/<?php echo $this->content->archivo_defuncion_mue?>" target="_blank">Clic para ver el documento</a>
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<?php }?>

				<?php if($this->content->archivo_acreditado_mue!=""){ ?>
				<div class="col-2 mb-3">
					<label for="archivo_acreditado_mue"  class="form-label">Documento de identidad que acredite si es beneficiario del asociado fallecido</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<a class="btn btn-azul" href="/files/<?php echo $this->content->archivo_acreditado_mue?>" target="_blank">Clic para ver el documento</a>
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<?php }?>

				<?php if($this->content->archivo_identidad_mue!=""){ ?>
				<div class="col-2 mb-3">
					<label for="archivo_identidad_mue"  class="form-label">Copia del documento de identidad del beneficiario</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<a class="btn btn-azul" href="/files/<?php echo $this->content->archivo_identidad_mue?>" target="_blank">Clic para ver el documento</a>
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<?php }?>

				<?php if($this->content->archivo_defuncion_fun!=""){ ?>
				<div class="col-2 mb-3">
					<label for="archivo_defuncion_fun"  class="form-label">Certificando de defunción</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<a class="btn btn-azul" href="/files/<?php echo $this->content->archivo_defuncion_fun?>" target="_blank">Clic para ver el documento</a>
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<?php }?>

				<?php if($this->content->archivo_his_medico_ai!=""){ ?>
				<div class="col-2 mb-3">
					<label for="archivo_his_medico_ai"  class="form-label">Documento que acredite parentesco con el asociado</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<a class="btn btn-azul" href="/files/<?php echo $this->content->archivo_his_medico_ai?>" target="_blank">Clic para ver el documento</a>
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<?php }?>

				<?php if($this->content->archivo_identidad_fun!=""){ ?>
				<div class="col-2 mb-3">
					<label for="archivo_identidad_fun"  class="form-label">Copia documento de identidad</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<a class="btn btn-azul" href="/files/<?php echo $this->content->archivo_identidad_fun?>" target="_blank">Clic para ver el documento</a>
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<?php }?>
				<div class="col-2 mb-3">
					<label for="aux_fecha"  class="form-label">Fecha de solicitud</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-calendar-alt"></i></span>
						<input type="text" value="<?php if($this->content->aux_fecha){ echo $this->content->aux_fecha; } else { echo date('Y-m-d'); } ?>" name="aux_fecha" id="aux_fecha" class="form-control"   data-provide="datepicker" data-date-format="yyyy-mm-dd" data-date-language="es"  >
					</label>
					<div class="help-block with-errors"></div>
				</div>

			</div>
		</div>
		<div class="botones-acciones">
            <a href="/administracion/solicitudauxilios/impresion?id=<?php echo $this->content->aux_id?>" class="btn btn-guardar" target="_blank"> <i class="fas fa-file-pdf"></i> Exportar PDF</a>
			<button class="btn btn-guardar" type="submit">Guardar</button>
			<a href="<?php echo $this->route; ?>" class="btn btn-cancelar">Cancelar</a>
		</div>
	</form>
</div>