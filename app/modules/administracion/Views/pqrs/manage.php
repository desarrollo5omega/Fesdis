<h1 class="titulo-principal py-2"><i class="fas fa-pen-alt"></i> <?php echo $this->titlesection; ?></h1>

<div class="container-fluid">
	<form class="text-left" enctype="multipart/form-data" method="post" action="<?php echo $this->routeform;?>" data-bs-toggle="validator">
		<div class="content-dashboard">
			<input type="hidden" name="csrf" id="csrf" value="<?php echo $this->csrf ?>">
			<input type="hidden" name="csrf_section" id="csrf_section" value="<?php echo $this->csrf_section ?>">
			<?php if ($this->content->pqr_id) { ?>
				<input type="hidden" name="id" id="id" value="<?= $this->content->pqr_id; ?>" />
			<?php }?>
			<div class="row">
				<div class="col-12 text-end mb-3" align="right">
					<a href="/administracion/pqrsseguimiento/manage?pqr_id=<?php echo $this->content->pqr_id; ?>" class="custom-btn-home me-2">
						<span class="add-button-home lf-part">Crear respuesta o seguimiento</span>
						<span class="rg-part"><i class="fas fa-plus"></i></span>
					</a>
				</div>
				<div class="col-2 mb-3">
					<label for="pqr_documento"  class="form-label">Documento</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<input type="text" value="<?= $this->content->pqr_documento; ?>" name="pqr_documento" id="pqr_documento" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-2 mb-3">
					<label for="pqr_nombre"  class="form-label">Nombre</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<input type="text" value="<?= $this->content->pqr_nombre; ?>" name="pqr_nombre" id="pqr_nombre" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>

				<div class="col-2 mb-3">
					<label for="pqr_dependencia"  class="form-label">Dependencia</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<input type="text" value="<?= $this->content->pqr_dependencia; ?>" name="pqr_dependencia" id="pqr_dependencia" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>

				<div class="col-2 mb-3">
					<label for="pqr_correo"  class="form-label">Correo</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<input type="email" value="<?= $this->content->pqr_correo; ?>" name="pqr_correo" id="pqr_correo" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-2 mb-3">
					<label for="pqr_telefono"  class="form-label">Celular</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<input type="text" value="<?= $this->content->pqr_telefono; ?>" name="pqr_telefono" id="pqr_telefono" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-2 mb-3">
					<label for="pqr_fecha"  class="form-label">Fecha</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<input type="text" value="<?= $this->content->pqr_fecha; ?>" name="pqr_fecha" id="pqr_fecha" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-2 mb-3">
					<label class="form-label">Tipo</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="far fa-list-alt"></i></span>
						<select class="form-select" name="pqr_tipo"   >
							<option value="">Seleccione...</option>
							<?php foreach ($this->list_pqr_tipo AS $key => $value ){?>
								<option <?php if($this->getObjectVariable($this->content,"pqr_tipo") == $key ){ echo "selected"; }?> value="<?php echo $key; ?>" /> <?= $value; ?></option>
							<?php } ?>
						</select>
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-2 mb-3">
					<label class="form-label">Estado</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="far fa-list-alt"></i></span>
						<select class="form-select" name="pqr_estado"   >
							<option value="">Seleccione...</option>
							<?php foreach ($this->list_pqr_estado AS $key => $value ){?>
								<option <?php if($this->getObjectVariable($this->content,"pqr_estado") == $key ){ echo "selected"; }?> value="<?php echo $key; ?>" /> <?= $value; ?></option>
							<?php } ?>
						</select>
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-2 mb-3">
					<label class="form-label">Gestor asignado</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="far fa-list-alt"></i></span>
						<select class="form-select" name="pqr_quien"   >
							<option value="">Seleccione...</option>
							<?php foreach ($this->list_pqr_quien AS $key => $value ){?>
								<option <?php if($this->getObjectVariable($this->content,"pqr_quien") == $key ){ echo "selected"; }?> value="<?php echo $key; ?>" /> <?= $value; ?></option>
							<?php } ?>
						</select>
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<input type="hidden" name="pqr_fecha_estado"  value="<?php echo $this->content->pqr_fecha_estado ?>">
				<div class="col-lg-12 mb-3">
					<label for="pqr_mensaje" class="form-label" >Mensaje</label>
					<textarea name="pqr_mensaje" id="pqr_mensaje"   class="form-control tinyeditor" rows="10"   ><?= $this->content->pqr_mensaje; ?></textarea>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-6 mb-3">
					<label for="pqr_adjunto" >Adjunto</label>
					<input type="file" name="pqr_adjunto" id="pqr_adjunto" class="form-control  file-document" data-buttonName="btn-primary" onchange="validardocumento('pqr_adjunto');" accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint, text/plain, application/pdf,image/*" >
					
					<?php if($this->content->pqr_adjunto!=""){ ?>
					<div class="mt-2"><a target="_blank" href="/files/<?php echo $this->content->pqr_adjunto; ?>">Descargar</a></div>
					<?php } ?>
					
					<div class="help-block with-errors"></div>
				</div>
			</div>
		</div>
		<div class="botones-acciones">
			<button class="btn btn-guardar" type="submit">Guardar</button>
			<a href="<?php echo $this->route; ?>" class="btn btn-cancelar">Cancelar</a>
		</div>
	</form>
</div>