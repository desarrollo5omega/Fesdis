<h1 class="titulo-principal py-2"><i class="fas fa-piggy-bank"></i> <?php echo $this->titlesection; ?></h1>

<div class="container-fluid">
    <div class="content-dashboard">

        <form id="formValidarAhorro" onsubmit="return false;">

            <?php $fecha = date("m-d-Y H:i:s"); ?>

            <div class="row px-3">

                <div class="text-center mb-4">
                    <strong>SOLICITUD RETIRO DE AHORROS</strong>
                </div>

                
                <div class="col-3 mb-3">
                    <label for="ahorros_nombre" class="form-label">Nombre Completo</label>
                    <div class="input-group">
                        <input type="text" class="form-control" value="<?= $this->content->ahorros_nombre ?>" disabled>
                    </div>
                    <div class="help-block with-errors"></div>
                </div>

                <div class="col-3 mb-3">
                    <label for="ahorros_documento" class="form-label">No. de Documento</label>
                    <div class="input-group">
                        <input type="text" class="form-control" value="<?= $this->content->ahorros_documento ?>" disabled>
                    </div>
                    <div class="help-block with-errors"></div>
                </div>

                <div class="col-3 mb-3">
                    <label for="ahorros_correo" class="form-label">Correo</label>
                    <div class="input-group">
                        <input type="text" class="form-control" value="<?= $this->content->ahorros_correo ?>" disabled>
                    </div>
                    <div class="help-block with-errors"></div>
                </div>

                <div class="col-3 mb-3">
                    <label for="ahorros_celular" class="form-label">Celular</label>
                    <div class="input-group">
                        <input type="text" class="form-control" value="<?= $this->content->ahorros_celular ?>" disabled>
                    </div>
                    <div class="help-block with-errors"></div>
                </div>

                <div class="col-3 mb-3">
                    <label for="ahorros_fecha" class="form-label">Fecha del Ahorro</label>
                    <div class="input-group">
                        <input type="text" class="form-control" value="<?= $this->content->ahorros_fecha; ?>" disabled>
                    </div>
                    <div class="help-block with-errors"></div>
                </div>

                <div class="col-3 mb-3">
                    <label for="ahorros_tipo" class="form-label">Tipo de Ahorro</label>
                    <div class="input-group">
                        <input type="text" class="form-control" value="<?= $this->lista_tipos[$this->content->ahorros_tipo]->ahorrostipo_nombre; ?>" disabled>
                    </div>
                </div>

                <div class="col-3 mb-3">
                    <label for="ahorros_valor" class="form-label">Valor</label>
                    <div class="input-group">
                        <input type="text" class="form-control" value="<?= $this->content->ahorros_valor ?>" disabled>
                    </div>
                    <div class="help-block with-errors"></div>
                </div>

                <input type="hidden" name="csrf" value="<?= $this->csrf ?>">
                <input type="hidden" name="csrf_section" value="<?= $this->csrf_section ?>">
                <input type="hidden" name="ahorrosretiro_ahorro" id="ahorrosretiro_ahorro" value="<?= $this->content->ahorros_id ?>">
                <input type="hidden" name="ahorrosretiro_fecha" value="<?= $fecha ?>">
				
				<?php if ($this->content_r->ahorrosretiro_estado == 1) { ?>

					<div class="botones-acciones text-center mt-5">
						<button class="btn btn-guardar" onclick="validarAhorro('aprobar')">
							Aprobar
						</button>
						<button class="btn btn-cancelar" onclick="validarAhorro('rechazar')">
							Rechazar
						</button>
					</div>

				<?php } else { ?>

					<div class="alert alert-info mt-4 text-center" role="alert">
						<i class="fas fa-info-circle me-2"></i>
						Esta solicitud ya fue respondida con fecha <?= $this->content_r->ahorrosretiro_fecharta ?>, y actualmente se encuentra en estado
						<strong><?= $this->lista_validacion[$this->content_r->ahorrosretiro_estado] ?></strong>.
					</div>

				<?php } ?>

                
            </div>
        
        </form>

        
    </div>
</div>


<script>
function validarAhorro(accion) {

    const idahorro = document.getElementById('ahorrosretiro_ahorro').value;
    const texto = accion === 'aprobar'
        ? '¿Deseas aprobar esta solicitud de retiro?'
        : '¿Deseas rechazar esta solicitud de retiro?';

    Swal.fire({
        title: 'Confirmar acción',
        text: texto,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, continuar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {

        if (result.isConfirmed) {

            $.post('/administracion/ahorrosretiro/validar', {
                ahorrosretiro_ahorro: idahorro,
                accion: accion
            }, function(res) {

                if (res.status) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Proceso exitoso',
                        text: res.message
                    }).then(() => {
                        window.location.href = '/administracion/ahorrosretiro';
                    });
                } else {
                    Swal.fire('Error', res.message, 'error');
                }

            }, 'json');
        }
    });
}
</script>
