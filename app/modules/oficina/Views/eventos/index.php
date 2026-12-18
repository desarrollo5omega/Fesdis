<h1 class="titulo-principal py-2"><?php echo $this->titlesection; ?></h1>
		<div class="row mx-0 p-0">
			<!-- Contenido de eventos -->
			<div class="col-lg-10 col-12">
				<?php foreach ($this->lista_meses as $mes => $nombreMes): ?>
					<div class="eventos-mes" id="mes_<?= $mes ?>" style="display: none;">
						<div class="row mx-0 p-0">
							<?php
							// print_r($this->lists);
							usort($this->lists, function($a, $b) {
								return strtotime($a->eventos_inicio) - strtotime($b->eventos_inicio);
							});
							$hayEventos = false;
							foreach ($this->lists as $evento):
								if (strpos($evento->eventos_inicio, date("Y") . '-' . $mes . '-') !== false):
									$hayEventos = true;
									?>
									<div class="col-md-12 mb-4">
										<div class="ticket-evento d-flex align-items-stretch shadow-sm rounded overflow-hidden">
											
											<!-- Imagen -->
											<div class="evento-img-wrapper">
												<img src="/files/<?= $evento->eventos_img ?: 'avatar.jpg' ?>" alt="Evento" class="img-fluid img-evento-ticket">
											</div>

											<!-- Contenido -->
											<div class="contenido-ticket p-3 d-flex flex-column justify-content-between flex-grow-1">
												<div>
													<div class="d-flex justify-content-between">
														<h6 class="mb-2 text-uppercase"><?= $evento->eventos_nombre ?></h6>
														<h4>$<?= $evento->eventos_precio ?></h4>
													</div>
													<div class="mb-1">
														<i class="fas fa-calendar-alt text-morado me-2"></i>
														<strong>Inicio:</strong>
														<?= date('d-m-Y', strtotime($evento->eventos_inicio)) ?>
														<?= date("h:i A", strtotime($evento->eventos_inicio)) ?>
													</div>

													<div class="mb-2">
														<i class="fas fa-calendar-check text-morado me-2"></i>
														<strong>Final:</strong>
														<?= date('d-m-Y', strtotime($evento->eventos_final)) ?>
														<?= date("h:i A", strtotime($evento->eventos_final)) ?>
													</div>

													<div>
														<i class="fas fa-map-marker-alt text-morado me-2"></i>
														<?= $evento->eventos_lugar ?>
													</div>
												</div>

												<?php if (strtotime($evento->eventos_final) >= strtotime(date('Y-m-d'))) { ?>
													<div class="mt-3 text-end">
														<a href="/oficina/eventos/manage?id=<?= $evento->eventos_id ?>" class="btn btn-sm btn-guardar-form w-50">
															Me interesa
														</a>
													</div>
												<?php } ?>
											</div>

											<!-- Fecha Lateral -->
											<div class="fecha-ticket d-flex flex-column justify-content-center text-center p-2">
												<div class="dia"><?= date("d", strtotime($evento->eventos_inicio)) ?></div>
												<div class="mes"><?= strtoupper(strftime('%b', strtotime($evento->eventos_inicio))) ?></div>
											</div>

										</div>
									</div>

								<?php endif;
							endforeach;
							if (!$hayEventos): ?>
								<div class="alert alert-info">No hay eventos para este mes.</div>
							<?php endif; ?>
						</div>
					</div>
				<?php endforeach; ?>

			</div>
			<!-- Timeline vertical de meses -->
			<div class="col-lg-2 col-12 linea-primero">
				<ul class="timeline-meses list-unstyled">
				<?php foreach ($this->lista_meses as $mes => $nombreMes): ?>
					<?php
					$mesTieneEvento = false;
					foreach ($this->lists as $evento) {
						if (strpos($evento->eventos_inicio, date("Y") . '-' . $mes . '-') !== false) {
							$mesTieneEvento = true;
							break;
						}
					}
					?>
					<li class="mes-timeline <?= $mesTieneEvento ? 'con-evento' : 'sin-evento' ?>" data-mes="<?= $mes ?>">
					<?= strtoupper($nombreMes) ?>
					</li>
				<?php endforeach; ?>
				</ul>
			</div>
		</div>


		
<script>
document.addEventListener("DOMContentLoaded", function () {

    const meses = document.querySelectorAll('.mes-timeline');
    const contenedores = document.querySelectorAll('.eventos-mes');

    function activarMes(item){
        contenedores.forEach(div => div.style.display = 'none');
        meses.forEach(m => m.classList.remove('mes-activo'));

        const mes = item.dataset.mes;
        const target = document.getElementById('mes_' + mes);

        if(target){
            target.style.display = 'block';
        }

        item.classList.add('mes-activo');
    }

    meses.forEach(item => {
        item.addEventListener('click', function(){
            activarMes(this);
        });
    });

    // Junio = "06"
    const mesActual = String(new Date().getMonth() + 1).padStart(2,'0');

    let actual = document.querySelector(`.mes-timeline[data-mes="${mesActual}"]`);

    if(actual){
        activarMes(actual);
    }else{
        const primero = document.querySelector('.mes-timeline.con-evento');
        if(primero){
            activarMes(primero);
        }
    }

});
</script>
