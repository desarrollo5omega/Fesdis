<h1 class="titulo-principal py-2"><i class="fas fa-ticket"></i> <?php echo $this->titlesection; ?></h1>
<div class="container-fluid">
	<form class="text-left" enctype="multipart/form-data" method="post" action="<?php echo $this->routeform;?>" data-bs-toggle="validator">
		<div class="content-dashboard">
			<input type="hidden" name="csrf" id="csrf" value="<?php echo $this->csrf ?>">
			<input type="hidden" name="csrf_section" id="csrf_section" value="<?php echo $this->csrf_section ?>">
			<?php if ($this->content->terminos_id) { ?>
				<input type="hidden" name="id" id="id" value="<?= $this->content->terminos_id; ?>" />
			<?php }?>
			<div class="row">
				<div class="col-12 mb-3">
					<label for="terminos_titulo" class="form-label">Titulo</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<input type="text" value="<?= $this->content->terminos_titulo; ?>" name="terminos_titulo" id="terminos_titulo" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 mb-3">
					<label for="terminos_descripcion" class="form-label" >Descripcion</label>
					<textarea name="terminos_descripcion" id="terminos_descripcion"   class="form-control tinyeditor" rows="10"   ><?= $this->content->terminos_descripcion; ?></textarea>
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