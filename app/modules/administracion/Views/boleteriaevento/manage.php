<h1 class="titulo-principal py-2"><i class="fas fa-ticket"></i> <?php echo $this->titlesection; ?></h1>

<div class="container-fluid">

	<form class="text-left" enctype="multipart/form-data" method="post" action="<?php echo $this->routeform;?>" data-bs-toggle="validator">

		<div class="content-dashboard">

			<input type="hidden" name="csrf" id="csrf" value="<?php echo $this->csrf ?>">

			<input type="hidden" name="csrf_section" id="csrf_section" value="<?php echo $this->csrf_section ?>">

			<?php if ($this->content->boleteriaevento_id) { ?>

				<input type="hidden" name="id" id="id" value="<?= $this->content->boleteriaevento_id; ?>" />

			<?php }?>

			<div class="row">

				<!--
				<div class="col-2 form-group">
					<label   class="control-label" for="boleteriaevento_teatro">¿Es Teatro?</label><br>
					<input type="checkbox" name="boleteriaevento_teatro"  id="boleteriaevento_teatro" value="1" data-bs-toggle="toggle" class="form-control"  data-onstyle="success" <?php if ($this->getObjectVariable($this->content, 'boleteriaevento_teatro') == 1) { echo "checked";} ?>  data-on="Activado" data-off="Desactivado" data-offstyle="danger"  ></input>
					<div class="help-block with-errors"></div>
				</div>
				-->

				<div class="col form-group">

					<label for="boleteriaevento_nombre"  class="form-label">Nombre</label>

					<label class="input-group">

						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>

						<input type="text" value="<?= $this->content->boleteriaevento_nombre; ?>" name="boleteriaevento_nombre" id="boleteriaevento_nombre" class="form-control"  required >

					</label>

					<div class="help-block with-errors"></div>

				</div>

				<div class="col form-group">

					<label for="boleteriaevento_fechalimite"  class="form-label">Fecha limite</label>

					<label class="input-group">

						<span class="input-group-text input-icono" ><i class="fas fa-calendar-alt"></i></span>

						<input type="text" value="<?php if($this->content->boleteriaevento_fechalimite){ echo $this->content->boleteriaevento_fechalimite; } else { echo date('Y-m-d'); } ?>" name="boleteriaevento_fechalimite" id="boleteriaevento_fechalimite" class="form-control"   data-provide="datepicker" data-date-format="yyyy-mm-dd" data-date-language="es"  >

					</label>

					<div class="help-block with-errors"></div>

				</div>

				<div class="col form-group">

					<label class="form-label">Tipo de producto</label>

					<label class="input-group">

						<span class="input-group-text input-icono" ><i class="far fa-list-alt"></i></span>

						<select class="form-select" name="boleteriaevento_categoria" id="boleteriaevento_categoria" required >

							<option value="">Seleccione...</option>

							<option <?php if(($this->content->boleteriaevento_categoria)=="1"){?>selected<?php } ?> value="1">Virtual</option>

							<option <?php if(($this->content->boleteriaevento_categoria)=="2"){?>selected<?php } ?> value="2">Física</option>

							<option <?php if(($this->content->boleteriaevento_categoria)=="3"){?>selected<?php } ?> value="3">Teatro</option>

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