<h1 class="titulo-principal py-2"><i class="fas fa-ticket"></i> <?php echo $this->titlesection; ?></h1>

<div class="container-fluid">

	<form class="text-left" enctype="multipart/form-data" method="post" action="<?php echo $this->routeform;?>" data-bs-toggle="validator">

		<div class="content-dashboard">

			<input type="hidden" name="csrf" id="csrf" value="<?php echo $this->csrf ?>">

			<input type="hidden" name="csrf_section" id="csrf_section" value="<?php echo $this->csrf_section ?>">

			<?php if ($this->content->inscripcionboleteria_id) { ?>

				<input type="hidden" name="id" id="id" value="<?= $this->content->inscripcionboleteria_id; ?>" />

			<?php }?>

			<div class="row">

				<div class="col-2 mb-3">
					<label class="form-label">Estado</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="far fa-list-alt"></i></span>
						<select class="form-select" name="inscripcionboleteria_estado"  required >
							<option value="">Seleccione...</option>
							<?php foreach ($this->list_inscripcionboleteria_estado AS $key => $value ){?>
								<option <?php if($this->getObjectVariable($this->content,"inscripcionboleteria_estado") == $key ){ echo "selected"; }?> value="<?php echo $key; ?>" /> <?= $value; ?></option>
							<?php } ?>
						</select>
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-2 mb-3">
					<label for="inscripcionboleteria_documento"  class="form-label">Documento</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<input type="text" value="<?= $this->content->inscripcionboleteria_documento; ?>" name="inscripcionboleteria_documento" id="inscripcionboleteria_documento" class="form-control"  required >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-2 mb-3">
					<label for="inscripcionboleteria_nombre"  class="form-label">Nombre</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<input type="text" value="<?= $this->content->inscripcionboleteria_nombre; ?>" name="inscripcionboleteria_nombre" id="inscripcionboleteria_nombre" class="form-control"  required >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-2 mb-3">
					<label for="inscripcionboleteria_correo"  class="form-label">Correo</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<input type="email" value="<?= $this->content->inscripcionboleteria_correo; ?>" name="inscripcionboleteria_correo" id="inscripcionboleteria_correo" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-2 mb-3">
					<label for="inscripcionboleteria_telefono"  class="form-label">Teléfono</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<input type="text" value="<?= $this->content->inscripcionboleteria_telefono; ?>" name="inscripcionboleteria_telefono" id="inscripcionboleteria_telefono" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-2 mb-3">
					<label for="cproducto"  class="form-label">Tipo de entrega</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<select class="form-select" name="boleteriaevento_categoria"  required >
							<option value="">Seleccione...</option>
							<option <?php if(($this->content->cproducto)=="1"){?>selected<?php } ?> value="1">Física</option>
							<option <?php if(($this->content->cproducto)=="2"){?>selected<?php } ?> value="2">Virtual</option>
							<option <?php if(($this->content->cproducto)=="3"){?>selected<?php } ?> value="3">Oficina</option>
						</select>
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-2 mb-3">
					<label for="inscripcionboleteria_email"  class="form-label">Email</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<input type="email" value="<?= $this->content->inscripcionboleteria_email; ?>" name="inscripcionboleteria_email" id="inscripcionboleteria_email" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-2 mb-3">
					<label for="inscripcionboleteria_oficina"  class="form-label">Oficina</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<input type="text" value="<?= $this->content->inscripcionboleteria_oficina; ?>" name="inscripcionboleteria_oficina" id="inscripcionboleteria_oficina" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-2 mb-3">
					<label for="cproducto"  class="form-label">Tipo producto</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<select class="form-select" name="boleteriaevento_categoria"  required >
							<option value="">Seleccione...</option>
							<option <?php if(($this->content->cproducto)=="1"){?>selected<?php } ?> value="1">Física</option>
							<option <?php if(($this->content->cproducto)=="2"){?>selected<?php } ?> value="2">Virtual</option>
							<option <?php if(($this->content->cproducto)=="3"){?>selected<?php } ?> value="3">Teatro</option>
						</select>
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-2 mb-3">
					<label class="form-label">Evento</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="far fa-list-alt"></i></span>
						<select class="form-select" name="inscripcionboleteria_evento"  required >
							<option value="">Seleccione...</option>
							<?php foreach ($this->list_inscripcionboleteria_evento AS $key => $value ){?>
								<option <?php if($this->getObjectVariable($this->content,"inscripcionboleteria_evento") == $key ){ echo "selected"; }?> value="<?php echo $key; ?>" /> <?= $value; ?></option>
							<?php } ?>
						</select>
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-2 mb-3">
					<label class="form-label">Tipo de boleta</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="far fa-list-alt"></i></span>
						<select class="form-select" name="inscripcionboleteria_tipoboleta"  required >
							<option value="">Seleccione...</option>
							<?php foreach ($this->list_inscripcionboleteria_tipoboleta AS $key => $value ){?>
								<option <?php if($this->getObjectVariable($this->content,"inscripcionboleteria_tipoboleta") == $key ){ echo "selected"; }?> value="<?php echo $key; ?>" /> <?= $value; ?></option>
							<?php } ?>
						</select>
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-2 mb-3">
					<label for="inscripcionboleteria_fechaobra"  class="form-label">Fecha de la obra</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<input type="text" value="<?= $this->content->inscripcionboleteria_fechaobra; ?>" name="inscripcionboleteria_fechaobra" id="inscripcionboleteria_fechaobra" class="form-control"  >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-2 mb-3">
					<label for="inscripcionboleteria_obra"  class="form-label">Nombre de la obra</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<input type="text" value="<?= $this->content->inscripcionboleteria_obra; ?>" name="inscripcionboleteria_obra" id="inscripcionboleteria_obra" class="form-control"  >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-2 mb-3">
					<label for="inscripcionboleteria_silla"  class="form-label">Silla</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<input type="text" value="<?= $this->content->inscripcionboleteria_silla; ?>" name="inscripcionboleteria_silla" id="inscripcionboleteria_silla" class="form-control"  >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-2 mb-3">
					<label for="inscripcionboleteria_valorboleta"  class="form-label">Valor de la boleta</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<input type="text" value="<?= $this->content->inscripcionboleteria_valorboleta; ?>" name="inscripcionboleteria_valorboleta" id="inscripcionboleteria_valorboleta" class="form-control"  >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-2 mb-3">
					<label for="inscripcionboleteria_cantidad"  class="form-label">Cantidad</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<input type="text" value="<?= $this->content->inscripcionboleteria_cantidad; ?>" name="inscripcionboleteria_cantidad" id="inscripcionboleteria_cantidad" class="form-control"  required >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-2 mb-3">
					<label for="inscripcionboleteria_cuotas"  class="form-label">Cuotas</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<input type="text" value="<?= $this->content->inscripcionboleteria_cuotas; ?>" name="inscripcionboleteria_cuotas" id="inscripcionboleteria_cuotas" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-2 mb-3">
					<label for="inscripcionboleteria_total"  class="form-label">Valor a cancelar</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<input type="text" value="<?= $this->content->inscripcionboleteria_total; ?>" name="inscripcionboleteria_total" id="inscripcionboleteria_total" class="form-control" >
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