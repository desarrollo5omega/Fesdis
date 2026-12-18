<h1 class="titulo-principal py-2"><i class="fas fa-clipboard-list"></i> <?php echo $this->titlesection; ?></h1>
<div class="container-fluid">
	<form class="text-left" enctype="multipart/form-data" method="post" action="<?php echo $this->routeform;?>" data-bs-toggle="validator">
		<div class="content-dashboard">
			<input type="hidden" name="csrf" id="csrf" value="<?php echo $this->csrf ?>">
			<input type="hidden" name="csrf_section" id="csrf_section" value="<?php echo $this->csrf_section ?>">
			<?php if ($this->content->boletaevento_id) { ?>
				<input type="hidden" name="id" id="id" value="<?= $this->content->boletaevento_id; ?>" />
			<?php }?>
			<div class="row">
				<div class="col form-group">
					<label for="boletaevento_tipo"  class="form-label">Nombre</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<input type="text" value="<?= $this->content->boletaevento_tipo; ?>" name="boletaevento_tipo" id="boletaevento_tipo" class="form-control"  required >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col form-group">
					<label for="boletaevento_detalle"  class="form-label">Detalle</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<input type="text" value="<?= $this->content->boletaevento_detalle; ?>" name="boletaevento_detalle" id="boletaevento_detalle" class="form-control"  required >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col form-group">
					<label for="boletaevento_cantidad"  class="form-label">Cantidad</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<input type="text" value="<?= $this->content->boletaevento_cantidad; ?>" name="boletaevento_cantidad" id="boletaevento_cantidad" class="form-control">
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col form-group">
					<label for="boletaevento_precio"  class="form-label">Precio</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<input type="text" value="<?= $this->content->boletaevento_precio; ?>" name="boletaevento_precio" id="boletaevento_precio" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col form-group">
					<label class="form-label">Evento</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="far fa-list-alt"></i></span>
						<select class="form-select" name="boletaevento_evento"  required >
							<option value="">Seleccione...</option>
							<?php foreach ($this->list_boletaevento_evento AS $key => $value ){?>
								<option <?php if($this->getObjectVariable($this->content,"boletaevento_evento") == $key ){ echo "selected"; }?> value="<?php echo $key; ?>" /> <?= $value; ?></option>
							<?php } ?>
						</select>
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