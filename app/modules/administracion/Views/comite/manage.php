<h1 class="titulo-principal py-2"><i class="fas fa-chalkboard-teacher"></i> <?php echo $this->titlesection; ?></h1>
<div class="container-fluid">
	<form class="text-left" enctype="multipart/form-data" method="post" action="<?php echo $this->routeform;?>">
		<div class="content-dashboard">

			<input type="hidden" name="csrf" id="csrf" value="<?php echo $this->csrf ?>">
			<input type="hidden" name="csrf_section" id="csrf_section" value="<?php echo $this->csrf_section ?>">
            <input type="hidden" name="comite_id" id="comite_id" value="<?php echo $this->content->comite_id ?>">

			<div class="row">
                <div class="col mb-3">
                    <label for="comite_nombres"  class="form-label">Nombres</label>
                    <label class="input-group">
                        <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                        <input type="text" value="<?= $this->content->comite_nombres; ?>" name="comite_nombres" id="auxilio_nombre" class="form-control" required>
                    </label>
                    <div class="help-block with-errors"></div>
                </div>
                <div class="col mb-3">
                    <label for="comite_correo"  class="form-label">Correo</label>
                    <label class="input-group">
                        <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                        <input type="email" value="<?= $this->content->comite_correo; ?>" name="comite_correo" id="comite_correo" class="form-control" required>
                    </label>
                    <div class="help-block with-errors"></div>
                </div>
                <div class="col mb-3">
					<label class="form-label">Estado</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-clipboard-check"></i></span>
						<select class="form-select" name="comite_estado" required>
							<option value="">Seleccione...</option>
							<?php foreach ($this->comite_estado AS $key => $value ){?>
								<option <?php if($this->content->comite_estado == $key){ echo "selected"; }?> value="<?php echo $key; ?>"><?= $value; ?></option>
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
