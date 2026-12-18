<h1 class="titulo-principal py-2"><i class="fas fa-clipboard-list"></i> <?php echo $this->titlesection; ?></h1>
<div class="container-fluid">
	<form action="<?php echo $this->route; ?>" method="post">
        <div class="content-dashboard">
            <div class="row">
				<div class="col">
		            <label class="form-label">Nombre</label>
		            <label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
		            	<input type="text" class="form-control" name="boletaevento_tipo" value="<?php echo $this->getObjectVariable($this->filters, 'boletaevento_tipo') ?>"></input>
		            </label>
		        </div>
				<div class="col">
		            <label class="form-label">Cantidad</label>
		            <label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
		            	<input type="text" class="form-control" name="boletaevento_cantidad" value="<?php echo $this->getObjectVariable($this->filters, 'boletaevento_cantidad') ?>"></input>
		            </label>
		        </div>
				<div class="col">
		            <label class="form-label">Precio</label>
		            <label class="input-group">
							<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
		            <input type="text" class="form-control" name="boletaevento_precio" value="<?php echo $this->getObjectVariable($this->filters, 'boletaevento_precio') ?>"></input>
		            </label>
		        </div>
				<div class="col">
					<label class="form-label">Evento</label>
	                <label class="input-group">
						<span class="input-group-text input-icono" ><i class="far fa-list-alt"></i></span>
	                    <select class="form-control" name="boletaevento_evento">
	                        <option value="">Todas</option>
	                        <?php foreach ($this->list_boletaevento_evento as $key => $value) : ?>
	                            <option value="<?= $key; ?>" <?php if ($this->getObjectVariable($this->filters, 'boletaevento_evento') ==  $key) { echo "selected";} ?>><?= $value; ?></option>
	                        <?php endforeach ?>
	                    </select>
	               </label>
	            </div>
                <div class="col">
                    <label class="form-label">&nbsp;</label>
					<label class="input-group">
                    	<button type="submit" class="btn w-100 btn-azul"> <i class="fas fa-filter"></i> Filtrar</button>
					</label>
                </div>
                <div class="col">
                    <label class="form-label">&nbsp;</label>
					<label class="input-group">
                    	<a class="btn w-100 btn-azul-claro " href="<?php echo $this->route; ?>?cleanfilter=1" > <i class="fas fa-eraser"></i> Limpiar Filtro</a>
					</label>
                </div>
            </div>
        </div>
    </form>
	<?php if ($this->totalpages > 1) { ?>
    <div align="center">
		<ul class="pagination justify-content-center">
			<?php
				$user = $_GET['log_usuario'];
				$min = $this->page - 10;
				$max = $this->page + 10;

				if ($this->totalpages > 1) {
					if ($this->page != 1) {
						echo '<li class="page-item" ><a class="page-link"  href="'.$url.'?log_usuario='.$user.'&page='.($this->page-1).'">&laquo; Anterior </a></li>';
					}
					for ($i = 1; $i <= $this->totalpages; $i++) {
						if ($this->page == $i) {
							echo '<li class="active page-item"><a class="page-link">' . $this->page . '</a></li>';
						} else {
							if ($i >= $min and $i <= $max) {
								echo '<li class="page-item"><a class="page-link" href="'.$url.'?log_usuario='.$user.'&page='.$i.'">'.$i.'</a></li>';
							}
						}
					}
					if ($this->page != $this->totalpages) {
						echo '<li class="page-item"><a class="page-link" href="'.$url.'?log_usuario='.$user.'&page='.($this->page+1).'">Siguiente &raquo;</a></li>';
					}
				}
			?>
		</ul>
	</div>
	<?php } ?>
	<div class="content-dashboard">
		<div class="franja-paginas">
			<div class="row align-items-center">
				<div class="col-5">
					<div class="titulo-registro">Se encontraron <?php echo $this->register_number; ?> Registros</div>
				</div>
				<div class="col-5 d-flex align-items-center">
					<div class="texto-paginas me-2">Registros por página:</div>
					<select class="form-select form-select-sm selectpagination" style="width: auto;">
						<option value="20" <?php if($this->pages == 20){ echo 'selected'; } ?>>20</option>
						<option value="30" <?php if($this->pages == 30){ echo 'selected'; } ?>>30</option>
						<option value="50" <?php if($this->pages == 50){ echo 'selected'; } ?>>50</option>
						<option value="100" <?php if($this->pages == 100){ echo 'selected'; } ?>>100</option>
					</select>
				</div>
				<div class="col-2 text-end">
					<a class="btn btn-sm btn-success" href="<?php echo $this->route."\manage"; ?><?php if($this->padre){ echo "?padre=".$this->padre; } ?>">
						<i class="fas fa-plus-square"></i> Crear Nuevo
					</a>
				</div>
			</div>
		</div>
		<div class="content-table">
			<table class=" table table-striped  table-hover table-administrator text-left">
				<thead>
					<tr>
						<td>Nombre</td>
						<td>Evento</td>
						<td>Cantidad</td>
						<td>Compradas</td>
						<td>Disponibles</td>
						<td>Precio</td>
						<td width="100"></td>
						<td width="180"></td>
					</tr>
				</thead>
				<?php //print_r($this->list_inscripcionboletas) ?>
				<tbody>
					<?php foreach($this->lists as $content){ ?>
						<?php $id = $content->boletaevento_id; ?>

						<?php
							// ==========================================
							//   SUMAR TODAS LAS BOLETAS COMPRADAS
							// ==========================================
							$cantidad_compradas = 0;

							if ($this->list_inscripcionboletas[$id]) {
								foreach ($this->list_inscripcionboletas[$id] as $value) {
									// Sumar todas las compras de esta boleta
									$cantidad_compradas += intval($value->inscripcionboleteria_cantidad);
								}
							}

							// ==========================================
							//         SUMAR RECARGAS PARA LA BOLETA
							// ==========================================
							$boletas_num = 0;

							foreach ($this->list_recargas as $valor) {
								if ($id == $valor->recarga_evento) {
									$boletas_num += intval($valor->recarga_cantidad);
								}
							}

							// ==========================================
							//          CÁLCULO DE STOCK TOTAL
							// ==========================================
							$cantidad_boletas_limite = is_numeric($content->boletaevento_cantidad)
								? intval($content->boletaevento_cantidad)
								: 0;

							$boletas_num = is_numeric($boletas_num) ? $boletas_num : 0;

							// Total disponible = límite inicial + recargas
							$cantidad_boletas = $cantidad_boletas_limite + $boletas_num;

							// Disponibles reales
							$disponibles = $cantidad_boletas - $cantidad_compradas;

							// ==========================================
							//               PORCENTAJE
							// ==========================================
							if ($disponibles > 0 && $cantidad_boletas_limite > 0) {
								$porcentaje = ($disponibles / $cantidad_boletas_limite) * 100;
								$porcentaje = number_format($porcentaje, 2);
							} else {
								$porcentaje = 0;
							}
						?>

						<tr>
							<td><?= $content->boletaevento_tipo; ?></td>
							<td><?= $this->list_boletaevento_evento[$content->boletaevento_evento]; ?></td>
							<td><?= $cantidad_boletas_limite; ?></td>
							<td><b><?= $cantidad_compradas; ?></b></td>
							<td><b><?= $disponibles; ?></b></td>
							<td>$ <?= number_format($content->boletaevento_precio); ?></td>
							<td>
								<?php if ($porcentaje >= 50) { ?>
									<div class="progress" role="progressbar" aria-label="Ejemplo de éxito" aria-valuenow="<?= $porcentaje ?>" aria-valuemin="0" aria-valuemax="100">
										<div class="progress-bar bg-success" style="width: <?= $porcentaje ?>%"><?= $porcentaje ?>%</div>
									</div>
								<?php } elseif ($porcentaje < 50 && $porcentaje > 20) { ?>
									<div class="progress" role="progressbar" aria-label="Ejemplo de éxito" aria-valuenow="<?= $porcentaje ?>" aria-valuemin="0" aria-valuemax="100">
										<div class="progress-bar bg-warning" style="width: <?= $porcentaje ?>%"><?= $porcentaje ?>%</div>
									</div>
								<?php } elseif ($porcentaje <= 20) { ?>
									<?php if ($porcentaje < 1) { $porcentaje_0 = 100; } else { $porcentaje_0 = $porcentaje; } ?>
									<div class="progress" role="progressbar" aria-label="Ejemplo de éxito" aria-valuenow="<?= $porcentaje ?>" aria-valuemin="0" aria-valuemax="100">
										<div class="progress-bar bg-danger" style="width: <?= $porcentaje_0 ?>%"><?= $porcentaje ?>%</div>
									</div>
								<?php } ?>

							</td>
							<td class="text-right">
								<div>
									<a class="btn btn-azul btn-sm" href="<?php echo $this->route;?>/manage?id=<?= $id ?>" data-bs-toggle="tooltip" data-placement="top" title="Editar"><i class="fas fa-pen-alt"></i></a>
									<span data-bs-toggle="tooltip" data-bs-placement="top" title="Recargar"><a class="btn fondo-morado btn-sm" data-bs-toggle="modal" data-bs-target="#recargar<?= $id ?>"  ><i class="fas fa-spinner" ></i></a></span>
									<span data-bs-toggle="tooltip" data-bs-placement="top" title="Historial"><a class="btn fondo-verde btn-sm" data-bs-toggle="modal" data-bs-target="#historial<?= $id ?>"  ><i class="fas fa-eye" ></i></a></span>
									<?php if ($_SESSION['kt_login_level'] == 1) { ?><span data-bs-toggle="tooltip" data-placement="top" title="Eliminar"><a class="btn btn-rojo btn-sm" data-bs-toggle="modal" data-bs-target="#modal<?= $id ?>"  ><i class="fas fa-trash-alt" ></i></a></span><?php } ?>
								</div>
								<!-- Modal Eliminar-->
								<div class="modal fade text-left" id="modal<?= $id ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
									<div class="modal-dialog" role="document">
										<div class="modal-content">
											<div class="modal-header">
												<h4 class="modal-title" id="myModalLabel">Eliminar Registro</h4>
												<button type="button" class="close btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
										</div>
										<div class="modal-body">
											<div class="">¿Esta seguro de eliminar este registro?</div>
										</div>
										<div class="modal-footer">
												<button type="button" class="btn btn-default" data-bs-dismiss="modal">Cancelar</button>
												<a class="btn btn-danger" href="<?php echo $this->route;?>/delete?id=<?= $id ?>&csrf=<?= $this->csrf;?><?php echo ''; ?>" >Eliminar</a>
										</div>
										</div>
									</div>
								</div>
								<!-- Modal Recargar -->
								<div class="modal fade text-left" id="recargar<?= $id ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
									<div class="modal-dialog" role="document">
										<form method="POST" action="<?php echo $this->route;?>/recargar" id="recargar_form_<?= $id ?>" onsubmit="return seguroRecargar('recargar_form_<?= $id ?>');">
											<div class="modal-content">
												<div class="modal-header">
													<h4 class="modal-title" id="myModalLabel">Recargar boletería</h4>
													<button type="button" class="close btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
												</div>
												<div class="modal-body text-start">
													<div class="row">
														<label><b>Evento: </b> <?= $this->list_boletaevento_evento[$content->boletaevento_evento];?></label><br>
														<label><b>Boletería: </b> <?=$content->boletaevento_tipo;?></label>
														<label><b>Boletería Disponible: </b> <?= $disponibles ?></label>

														<input type="hidden" value="<?= $id ?>" name="recarga_evento">
														<input type="hidden" value="<?= date("Y-m-d H:i:s"); ?>" name="recarga_fecha">
														<input type="hidden" value="<?= $_SESSION['kt_login_id'] ?>" name="recarga_user">
														<input type="hidden" value="<?= $disponibles ?>" id="valida_disponibles_<?= $id ?>">
														<input type="hidden" value="<?= $this->csrf;?>" name="csrf">
														<input type="hidden" name="csrf_section" id="csrf_section" value="<?php echo $this->csrf_section ?>">

														<div class="col my-3">
															<label class="form-label text-center d-flex justify-content-center align-items-center">
																<strong>Boletas a recargar</strong>
															</label>
															<label class="input-group">
																<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
																<input type="number" class="form-control" name="recarga_cantidad" id="recargar_cantidad_<?= $id ?>" min="1" max="200" onkeyup="validaCantidad(<?= $id ?>)" onchange="validaCantidad(<?= $id ?>)"/>
															</label>
														</div>
														<div class="alert alert-danger d-none" id="alerta_boletas_<?= $id ?>" role="alert">
															Despues de recargar contarás con: <b id="total_disponibles_<?= $id ?>"></b> boletas.
														</div>
													</div>
												</div>
												<div class="modal-footer">
													<button type="button" class="btn btn-default" data-bs-dismiss="modal">Cancelar</button>
													<button class="btn btn-success" type="submit">Recargar</button>
												</div>
											</div>
										</form>
									</div>
								</div>
								<!-- Modal Historico -->
								<div class="modal fade text-left" id="historial<?= $id ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
									<div class="modal-dialog" role="document">
										<div class="modal-content">
											<div class="modal-header">
												<h4 class="modal-title" id="myModalLabel">Historial boletería</h4>
												<button type="button" class="close btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
											</div>
											<div class="modal-body text-start">
												<div class="row">
													<label><b>Evento: </b> <?= $this->list_boletaevento_evento[$content->boletaevento_evento];?></label><br>
													<label><b>Boletería: </b> <?=$content->boletaevento_tipo;?></label>
													<div class="row">
														<div class="content-table p-0 content-table-recargas" style="margin-left: 12px">
															<table class="table table-striped table-hover table-administrator text-center tabla-recargas">
																<thead style="font-size: 12px !important;">
																	<tr>
																		<td>Fecha de Recarga</td>
																		<td>Cantidad de Recarga</td>
																		<td>Usuario que Recarga</td>
																	</tr>
																</thead>
																<tbody style="font-size: 12px !important;">
																<?php foreach ($this->list_recargas as $valor) { ?>
																	<?php if ($id == $valor->recarga_evento) { ?>		
																		<tr>
																			<td><?= $valor->recarga_fecha; ?></td>
																			<td><?= $valor->recarga_cantidad; ?></td>
																			<td><?= $this->list_user[$valor->recarga_user]; ?></td>
																		</tr>
																	<?php } ?>
																<?php } ?>
																</tbody>
															</table>
														</div>
													</div>
												</div>
											</div>
											<div class="modal-footer">
												<button type="button" class="btn btn-default" data-bs-dismiss="modal">Cancelar</button>
											</div>
										</div>
									</div>
								</div>
							</td>
						</tr>
					<?php } ?>
				</tbody>
			</table>
		</div>
		<input type="hidden" id="csrf" value="<?php echo $this->csrf ?>"><input type="hidden" id="order-route" value="<?php echo $this->route; ?>/order"><input type="hidden" id="page-route" value="<?php echo $this->route; ?>/changepage">
	</div>
	 <div align="center">
		<ul class="pagination justify-content-center">
	    <?php
	    	$url = $this->route;
	        if ($this->totalpages > 1) {
	            if ($this->page != 1)
	                echo '<li class="page-item"><a class="page-link" href="'.$url.'?page='.($this->page-1).'"> &laquo; Anterior </a></li>';
	            for ($i=1;$i<=$this->totalpages;$i++) {
	                if ($this->page == $i)
	                    echo '<li class="active page-item"><a class="page-link">'.$this->page.'</a></li>';
	                else
	                    echo '<li class="page-item"><a class="page-link" href="'.$url.'?page='.$i.'">'.$i.'</a></li>  ';
	            }
	            if ($this->page != $this->totalpages)
	                echo '<li class="page-item"><a class="page-link" href="'.$url.'?page='.($this->page+1).'">Siguiente &raquo;</a></li>';
	        }
	  	?>
	  	</ul>
	</div>
</div>

<script>
function validaCantidad(id) {
    var disponibles = parseInt($('#valida_disponibles_'+id).val());

	var recargarCantidad = parseInt($('#recargar_cantidad_'+id).val()) || 0;
	var total = disponibles + recargarCantidad;

	$('#total_disponibles_'+id).text(total);

	if (recargarCantidad > 0) {
	$('#alerta_boletas_'+id).removeClass('d-none');
	} else {
	$('#alerta_boletas_'+id).addClass('d-none');
	}

}

function seguroRecargar(formId){
	
	return confirm('¿ Estás seguro de recargar esta cantidad de boletas ?');
}
</script>