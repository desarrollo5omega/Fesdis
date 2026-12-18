<h1 class="titulo-principal py-2"><i class="fas fa-ellipsis-v"></i> <?php echo $this->titlesection; ?></h1>
<div class="container-fluid">
	<form enctype="multipart/form-data" method="post" action="<?php echo $this->routeform;?>">
		<div class="content-dashboard">
			<input type="hidden" name="csrf" id="csrf" value="<?php echo $this->csrf ?>">
			<input type="hidden" name="csrf_section" id="csrf_section" value="<?php echo $this->csrf_section ?>">
			<?php if ($this->content->modulos_id) { ?>
				<input type="hidden" name="id" id="id" value="<?= $this->content->modulos_id; ?>" />
			<?php }?>
			<div class="row">
				
				<div class="col mb-3">
					<label for="modulos_nombre"  class="form-label">Módulo</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<input type="text" value="<?= $this->content->modulos_nombre; ?>" name="modulos_nombre" id="modulos_nombre" class="form-control"  required minlength="3" pattern="[^\d]*" title="No se permiten números, y debe contener minimo 3 caracteres">
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col mb-3">
					<label class="form-label">Estado</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="far fa-list-alt"></i></span>
						<select class="form-select" name="modulos_estado"  required >
							<option value="">Seleccione...</option>
							<?php foreach ($this->lista_estado AS $key => $value ){?>
								<option <?php if($this->getObjectVariable($this->content,"modulos_estado") == $key ){ echo "selected"; }?> value="<?php echo $key; ?>" > <?= $value; ?></option>
							<?php } ?>
						</select>
					</label>
					<div class="help-block with-errors"></div>
				</div>
			</div>
		</div>
        <div class="content-dashboard">
            <div class="row">
                <div class="col-12">
                    <div class="title-auxilio p-2 text-center mt-2" style="text-transform: uppercase;">Niveles de Usuarios</div>

					<label class="mt-4">A continuación seleccione los Niveles de Usuarios los cuales tendran acceso a este Módulo: </label>

					<div class="content-table mx-0">
						<table class="table table-striped table-hover table-administrator">
							<thead>
								<tr>
									<td>Nivel de Usuario</td>
									<td width="200">Seleccione</td>
								</tr>
							</thead>
							<tbody>
								<?php foreach($this->lista_niveles as $key => $content){ ?>
									<tr class="texto-log">
										<td><?=$content?></td>
										<td>
											<div class="form-check">
												<input class="form-check-input fl-center" type="checkbox" value="" id="flexCheckCheckedDisabled">
											</div>
										</td>
									</tr>
								<?php } ?>
							</tbody>
						</table>
					</div>
				</div>
            </div>
        </div>
		<div class="botones-acciones">
			<button class="btn btn-guardar" type="submit">Guardar</button>
			<a href="<?php echo $this->route; ?>" class="btn btn-cancelar">Cancelar</a>
		</div>
	</form>
</div>
