<h1 class="titulo-principal py-2"><i class="fas fa-pen-alt"></i> <?php echo $this->titlesection; ?></h1>
<div class="container-fluid">
	<form class="text-left" enctype="multipart/form-data" method="post" action="<?php echo $this->routeform;?>" data-bs-toggle="validator">
		<div class="content-dashboard">
			<input type="hidden" name="csrf" id="csrf" value="<?php echo $this->csrf ?>">
			<input type="hidden" name="csrf_section" id="csrf_section" value="<?php echo $this->csrf_section ?>">
			<?php if ($this->content->tipo_id) { ?>
				<input type="hidden" name="id" id="id" value="<?= $this->content->tipo_id; ?>" />
			<?php }?>
			<div class="row">
				<div class="col-10 mb-3">
					<label for="tipo_nombre"  class="form-label">Nombre</label>
					<label class="input-group">
						<span class="input-group-text input-icono " ><i class="fas fa-pencil-alt"></i></span>
						<input type="text" value="<?= $this->content->tipo_nombre; ?>" name="tipo_nombre" id="tipo_nombre" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-2 mb-3">
					<label class="form-label">Estado</label>
					<label class="input-group">
						<select class="form-select" name="tipo_activo">
							<option value="">Seleccione...</option>
							<?php foreach ($this->list_tipo_estado AS $key => $value ){?>
								<option <?php if($this->getObjectVariable($this->content,"tipo_activo") == $key ){ echo "selected"; }?> value="<?php echo $key; ?>"> <?= $value; ?></option>
							<?php } ?>
						</select>
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 mb-3">
					<label for="tipo_descripcion" class="form-label">Descripción</label>
					<textarea name="tipo_descripcion" id="tipo_descripcion"   class="form-control tinyeditor" rows="10"   ><?= $this->content->tipo_descripcion; ?></textarea>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 mb-3">
					<label for="tipo_destinatarios"  class="form-label">Destinatarios (separados por coma)</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<input type="text" value="<?= $this->content->tipo_destinatarios; ?>" name="tipo_destinatarios" id="tipo_destinatarios" class="form-control"   >
					</label>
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