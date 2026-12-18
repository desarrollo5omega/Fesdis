<h1 class="titulo-principal py-2"><i class="fas fa-hands-helping"></i> <?php echo $this->titlesection; ?></h1>
<div class="container-fluid">
	<form class="text-left" enctype="multipart/form-data" method="post" action="<?php echo $this->routeform;?>">
		<div class="content-dashboard">

			<input type="hidden" name="csrf" id="csrf" value="<?php echo $this->csrf ?>">
			<input type="hidden" name="csrf_section" id="csrf_section" value="<?php echo $this->csrf_section ?>">
            <input type="hidden" name="auxilio_id" id="auxilio_id" value="<?php echo $this->content->auxilio_id ?>">

			<div class="row">
                <div class="col-6">
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label for="auxilio_nombre"  class="form-label">Nombre del Auxilio</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                <input type="text" value="<?= $this->content->auxilio_nombre; ?>" name="auxilio_nombre" id="auxilio_nombre" class="form-control" required>
                            </label>
                            <div class="help-block with-errors"></div>
                        </div>
                        <div class="col-6 mb-3">
                            <label for="auxilio_plazo"  class="form-label">Plazo del Auxilio</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                <input type="text" value="<?= $this->content->auxilio_plazo; ?>" name="auxilio_plazo" id="auxilio_plazo" class="form-control" required placeholder="eje. 30 días calendario">
                            </label>
                            <div class="help-block with-errors"></div>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="auxilio_plazo"  class="form-label">Nota / Observación del Auxilio</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                <input type="text" value="<?= $this->content->auxilio_observaciones; ?>" name="auxilio_observaciones" id="auxilio_observaciones" class="form-control">
                            </label>
                            <div class="help-block with-errors"></div>
                        </div>
                        <div class="col-12 mt-3">
                            <div class="content-table m-0">
                                <table class="table table-striped table-hover table-administrator">
                                    <thead>
                                        <tr>
                                            <td>Nombre del Documento</td>
                                            <td>Tipo del campo</td>
                                            <td>
                                                <button id="add-row" class="btn btn-primary btn-sm" type="button">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </thead>
                                    <tbody id="table-body">
                                        <?php 
                                            if ($this->listaCampos) {
                                                foreach ($this->listaCampos as $value) {
                                        ?>
                                        <tr>
                                            <td>
                                                <label class="input-group">
                                                    <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                                    <input type="hidden" value="<?= $value->auxiliosdocs_id ?>" name="auxiliosdocs_id[]">
                                                    <input type="text" value="<?= $value->auxiliosdocs_nombre ?>" name="auxilios_docs[]" class="form-control" required>
                                                </label>
                                                <div class="help-block with-errors"></div>
                                            </td>
                                            <td style="vertical-align: middle;">Campo para adjuntar archivos</td>
                                            <td>
                                                <button class="btn btn-danger btn-sm btn-delete"><i class="fas fa-minus"></i></button>
                                            </td>
                                        </tr>
                                        <?php 
                                                } 
                                            }
                                        ?>
                                        <tr>
                                            <td>
                                                <label class="input-group">
                                                    <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                                    <input type="text" name="auxilios_docs[]" class="form-control" required>
                                                </label>
                                                <div class="help-block with-errors"></div>
                                            </td>
                                            <td style="vertical-align: middle;">Campo para adjuntar archivos</td>
                                            <td>
                                                <button class="btn btn-danger btn-sm btn-delete"><i class="fas fa-minus"></i></button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 mb-3">
                    <label for="auxilio_requisitos" class="form-label">Requisitos del Auxilio</label>
                    <textarea name="auxilio_requisitos" id="auxilio_requisitos" class="form-control tinyeditor" rows="10"><?= $this->content->auxilio_requisitos; ?></textarea>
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
    $(document).ready(function() {
        $('#add-row').on('click', function() {
            var newRow = `
                <tr>
                    <td>
                        <label class="input-group">
                            <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                            <input type="text" name="auxilios_docs[]" class="form-control" required>
                        </label>
                        <div class="help-block with-errors"></div>
                    </td>
                    <td style="vertical-align: middle;">Campo para adjuntar archivos</td>
                    <td>
                        <button class="btn btn-danger btn-sm btn-delete"><i class="fas fa-minus"></i></button>
                    </td>
                </tr>
            `;
            $('#table-body').append(newRow);
        });

        // Función para eliminar una fila
        $('#table-body').on('click', '.btn-delete', function() {
            $(this).closest('tr').remove();
        });
    });
</script>