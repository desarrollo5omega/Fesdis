<h1 class="titulo-principal py-2"><i class="fas fa-ticket"></i> <?php echo $this->titlesection; ?></h1>

<div class="container-fluid">

	<form class="text-left" enctype="multipart/form-data" method="post" action="<?php echo $this->routeform;?>" data-bs-toggle="validator">

		<div class="content-dashboard">

			<input type="hidden" name="csrf" id="csrf" value="<?php echo $this->csrf ?>">

			<input type="hidden" name="csrf_section" id="csrf_section" value="<?php echo $this->csrf_section ?>">

			<div class="row">

				<div class="col-2 mb-3">
					<label class="form-label">Estado</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="far fa-list-alt"></i></span>
						<select class="form-select" name="sol_retiromotivo_estado"  required >
							<option value="">Seleccione...</option>
                            <option value="1" <?php if ($this->content->sol_retiromotivo_estado == "1") { echo "selected"; } ?>>Activo</option>
                            <option value="0" <?php if ($this->content->sol_retiromotivo_estado == "0") { echo "selected"; } ?>>Inactivo</option>
						</select>
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-2 mb-3">
					<label for="sol_retiromotivo_name"  class="form-label">Motivo</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<input type="text" value="<?= $this->content->sol_retiromotivo_name; ?>" name="sol_retiromotivo_name" id="sol_retiromotivo_name" class="form-control"  required >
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