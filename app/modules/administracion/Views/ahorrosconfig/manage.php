<h1 class="titulo-principal py-2"><i class="fas fa-file-invoice-dollar"></i> <?php echo $this->titlesection; ?></h1>
<div class="container-fluid">
	<form class="text-left" enctype="multipart/form-data" method="post" action="<?php echo $this->routeform;?>">
		<div class="content-dashboard">

			<input type="hidden" name="csrf" id="csrf" value="<?php echo $this->csrf ?>">
			<input type="hidden" name="csrf_section" id="csrf_section" value="<?php echo $this->csrf_section ?>">
            <input type="hidden" name="id" id="id" value="<?php echo $this->content->ahorrostipo_id ?>">

			<div class="row">
                <div class="col-2 mb-3">
					<label class="form-label">Estado</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-clipboard-check"></i></span>
						<select class="form-select" name="ahorrostipo_estado" id="ahorrostipo_estado" required>
							<option value="">Seleccione...</option>
                            <?php foreach ($this->lista_estado as $key => $valor): ?>
                            <option value="<?php echo $key; ?>" <?php if ($this->content->ahorrostipo_estado ==  $key) { echo "selected";} ?>>
                                <?php echo $valor; ?>
                            </option>
                            <?php endforeach ?> 
						</select>
					</label>
					<div class="help-block with-errors"></div>
				</div>
                <div class="col-3 mb-3">
                    <label for="ahorrostipo_nombre"  class="form-label">Nombres</label>
                    <label class="input-group">
                        <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                        <input type="text" value="<?= $this->content->ahorrostipo_nombre; ?>" name="ahorrostipo_nombre" id="ahorrostipo_nombre" class="form-control" required>
                    </label>
                    <div class="help-block with-errors"></div>
                </div>
                <div class="col-2 mb-3">
                    <label for="ahorrostipo_interes"  class="form-label">Interes - Rentabilidad</label>
                    <label class="input-group">
                        <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                        <input type="tel" value="<?= $this->content->ahorrostipo_interes; ?>" name="ahorrostipo_interes" id="ahorrostipo_interes" class="form-control" required>
                    </label>
                    <div class="help-block with-errors"></div>
                </div>
                <div class="col-2 mb-3">
					<label class="form-label">Tipo de Valor Mínimo</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-clipboard-check"></i></span>
						<select class="form-select" name="ahorrostipo_tipovalor" id="ahorrostipo_tipovalor" onchange="tipovalor();" required>
							<option value="">Seleccione...</option>
                            <option value="1" <?php if ($this->content->ahorrostipo_tipovalor == "1") { echo "selected"; } ?>>En %</option>
                            <option value="2" <?php if ($this->content->ahorrostipo_tipovalor == "2") { echo "selected"; } ?>>Establecer un valor</option>
						</select>
					</label>
					<div class="help-block with-errors"></div>
				</div>
                <div class="col-3 mb-3">
                    <div class="d-none" id="porcentaje">
                        <label for="ahorrostipo_porcentaje"  class="form-label">Porcentaje</label>
                        <label class="input-group">
                            <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                            <input type="number" value="<?= $this->content->ahorrostipo_porcentaje; ?>" name="ahorrostipo_porcentaje" id="ahorrostipo_porcentaje" class="form-control">
                        </label>
                        <div class="help-block with-errors"></div>
                    </div>
                    <div class="d-none" id="valor">
                        <label for="ahorrostipo_minimo"  class="form-label">Valor Mínimo</label>
                        <label class="input-group">
                            <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                            <input type="tel" value="<?= $this->content->ahorrostipo_minimo; ?>" name="ahorrostipo_minimo" id="ahorrostipo_minimo" class="form-control" onkeyup="puntitos(this);">
                        </label>
                        <div class="help-block with-errors"></div>
                    </div>
                </div>
                <div class="col-2 mb-3">
					<label class="form-label">Duración de la Inversión</label>
					<label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-clipboard-check"></i></span>
						<select class="form-select" name="ahorrostipo_duracion" id="ahorrostipo_duracion" onchange="tipovalor();" required>
							<option value="">Seleccione...</option>
                            <option value="1" <?php if ($this->content->ahorrostipo_duracion == "1") { echo "selected"; } ?>>Fin de año vigente</option>
                            <option value="2" <?php if ($this->content->ahorrostipo_duracion == "2") { echo "selected"; } ?>>Cualquier momento</option>
						</select>
					</label>
					<div class="help-block with-errors"></div>
				</div>
                <div class="col-12 mb-3">
                    <label for="ahorrostipo_descripcion" class="form-label">Descripción del Ahorro</label>
                    <textarea name="ahorrostipo_descripcion" id="ahorrostipo_descripcion" class="form-control tinyeditor"
                        rows="10"><?= $this->content->ahorrostipo_descripcion; ?></textarea>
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

<script>

    function tipovalor() {
        var tipo = $("#ahorrostipo_tipovalor").val();
        
        if (tipo == 1){
            $("#porcentaje").removeClass("d-none");
            $("#valor").addClass("d-none");
            $("#valor").val();
            $("#ahorrostipo_porcentaje").prop("required",true);
            $("#ahorrostipo_minimo").prop("required",false);
        } else if (tipo == 2){
            $("#valor").removeClass("d-none");
            $("#porcentaje").addClass("d-none");
            $("#porcentaje").val();
            $("#ahorrostipo_porcentaje").prop("required",false);
            $("#ahorrostipo_minimo").prop("required",true);
        } else {
            $("#porcentaje").addClass("d-none");
            $("#valor").addClass("d-none");
            $("#valor").val();
            $("#porcentaje").val();
            $("#ahorrostipo_porcentaje").prop("required",false);
            $("#ahorrostipo_minimo").prop("required",false);
        }

    }

    tipovalor();

</script>
