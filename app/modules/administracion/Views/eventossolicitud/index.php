<h1 class="titulo-principal py-2"><i class="fas fa-file-invoice-dollar"></i> <?php echo $this->titlesection; ?></h1>
<div class="container-fluid">
	<form action="<?php echo $this->route; ?>" method="post">
        <div class="content-dashboard">
            <div class="row">
				<div class="col">
					<label class="form-label">Evento</label>
	                <label class="input-group">
						<span class="input-group-text input-icono" ><i class="far fa-list-alt"></i></span>
	                    <select class="form-select" name="eventos_registro_evento">
	                        <option value="">Todas</option>
                            <?php foreach ($this->lista_eventos as $key => $valor): ?>
                            <option value="<?php echo $valor->eventos_id; ?>" <?php if ($this->getObjectVariable($this->filters, 'eventos_registro_evento') ==  $key) { echo "selected";} ?>>
                                <?php echo $valor->eventos_nombre; ?>
                            </option>
                            <?php endforeach ?>                        
	                    </select>
	               </label>
	            </div>
				<div class="col">
		            <label class="form-label">No. Documento Asociado</label>
		            <label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
		                <input type="text" class="form-control" name="eventos_registro_documento" value="<?php echo $this->getObjectVariable($this->filters, 'eventos_registro_documento') ?>"></input>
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
				<div class="col">
                    <label class="form-label" for="">&nbsp;</label>
					<label class="input-group">
                    	<a href="/administracion/eventossolicitud/exportar?excel=1" class="btn w-100 btn-rosado"> <i class="fas fa-file-excel"></i> Exportar Excel</a>
					</label>
                </div>
            </div>
        </div>
    </form>
    <div align="center">
		<ul class="pagination justify-content-center">
			<?php
				$min = $this->page - 10;
				$max = $this->page + 10;

				if ($this->totalpages > 1) {
					if ($this->page != 1) {
						echo '<li class="page-item" ><a class="page-link"  href="'.$url.'?page='.($this->page-1).'">&laquo; Anterior </a></li>';
					}
					for ($i = 1; $i <= $this->totalpages; $i++) {
						if ($this->page == $i) {
							echo '<li class="active page-item"><a class="page-link">' . $this->page . '</a></li>';
						} else {
							if ($i >= $min and $i <= $max) {
								echo '<li class="page-item"><a class="page-link" href="'.$url.'?page='.$i.'">'.$i.'</a></li>';
							}
						}
					}
					if ($this->page != $this->totalpages) {
						echo '<li class="page-item"><a class="page-link" href="'.$url.'?page='.($this->page+1).'">Siguiente &raquo;</a></li>';
					}
				}
			?>
		</ul>
	</div>
	<div class="content-dashboard">
		<div class="franja-paginas">
			<div class="row align-items-center">
				<div class="col-5">
					<div class="titulo-registro">Se encontraron <?php echo $this->register_number; ?> Registros</div>
				</div>
				<div class="col-5 d-flex align-items-center text-end">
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
						<td>No. Documento Asociado</td>
						<td>Usuario</td>
						<td>Evento</td>
						<td>Estado</td>
						<td width="120"></td>
					</tr>
				</thead>
				<tbody>
					<?php foreach($this->lists as $content){ ?>
					<?php $id =  $content->eventos_registro_id; ?>
						<tr>
							<td><?=$content->eventos_registro_documento;?></td>
                            <td><?=$content->eventos_registro_nombre;?></td>
							<td><?=$this->lista_eventos[$content->eventos_registro_evento]->eventos_nombre;?></td>
							<td><?=$this->lista_estados[$content->eventos_registro_estado];?></td>
							<td class="text-right">
								<div>
									<!-- Botón Validar -->
									<span data-bs-toggle="tooltip" data-placement="top" title="Validar">
										<a class="btn btn-azul btn-sm" data-bs-toggle="modal" data-bs-target="#validar<?= $id ?>" >
											<i class="fas fa-check"></i>
										</a>
									</span>
									<!-- Botón Eliminar -->
									<span data-bs-toggle="tooltip" data-placement="top" title="Eliminar">
										<a class="btn btn-rojo btn-sm" data-bs-toggle="modal" data-bs-target="#modal<?= $id ?>" >
											<i class="fas fa-trash-alt"></i>
										</a>
									</span>
								</div>

								<!-- Modal Eliminar -->
								<div class="modal fade text-left" id="modal<?= $id ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabelEliminar<?= $id ?>" aria-hidden="true">
									<div class="modal-dialog" role="document">
										<div class="modal-content">
											<div class="modal-header">
												<h4 class="modal-title" id="myModalLabelEliminar<?= $id ?>">Eliminar Registro</h4>
												<button type="button" class="close btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
											</div>
											<div class="modal-body">
												<div class="">¿Está seguro de eliminar este registro?</div>
											</div>
											<div class="modal-footer">
												<a class="btn btn-danger" href="<?php echo $this->route;?>/delete?id=<?= $id ?>&csrf=<?= $this->csrf;?>">Eliminar</a>
											</div>
										</div>
									</div>
								</div>

								<!-- Modal Validar -->
								<div class="modal modal-lg fade text-left" id="validar<?= $id ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabelValidar<?= $id ?>" aria-hidden="true">
									<div class="modal-dialog" role="document">
										<div class="modal-content">
											<div class="modal-header">
												<h4 class="modal-title" id="myModalLabelValidar<?= $id ?>">Validar Solicitud</h4>
												<button type="button" class="close btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
											</div>
											<div class="modal-body">
												<div class="card-body">
													<div class="row mb-3">
														<div class="col-12">
															<h4>Evento <?= $this->lista_eventos[$content->eventos_registro_evento]->eventos_nombre; ?></h4>
														</div>
													</div>
													<div class="row mb-3 pe-3">
														<div class="col-8">
															<div class="row p-2">
																<div align="left" class="col-12"><strong>No. Documento:</strong> <span class="detail-bol"><?php echo $content->eventos_registro_documento ?></span></div>
																<div align="left" class="col-12"><strong>Nombre Asociado <span class="detail-bol"></strong> <?php echo $content->eventos_registro_nombre ?></span></div>
																<div align="left" class="col-12"><strong>Correo: <span class="detail-bol"></strong> <?php echo $content->eventos_registro_correo ?></span></div>
																<div align="left" class="col-12"><strong>Teléfono:</strong> <span class="detail-bol"><?php echo $content->eventos_registro_celular ?></span></div> </br>
															</div>
														</div>
														<div class="col-4 bck-gris text-start">
															<div class="row p-2">
																<div class="col-12">
																	<div class="border-checkout">
																		<b>Valor de la boleta: </b> $ <?= $content->eventos_registro_precio ?>
																	</div>
																</div>
																<div class="col-12">
																	<div class="border-checkout">
																		<b>Valor a cancelar: </b> $ <?= $content->eventos_registro_precio_total ?>
																	</div>
																</div>
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-12">
															<div class="title-auxilio p-2 text-center mb-4 mt-2" style="text-transform: uppercase;">
																<label class="form-check-label">
																	ESPACIO PARA AGREGAR INVITADOS
																</label>
															</div>
														</div>
														<?php foreach ($this->lista_invitados as $invitados) { ?>
															<?php if ($id == $invitados->eventos_invitados_solicitud) { ?>
															<div class="col-6">
																<div class="card mb-3">
																	<div class="card-body">
																		<div class="row">
																			<div align="left" class="col-12"><strong>Nombres: </strong> <span class="detail-bol"><?php echo $invitados->eventos_invitados_nombre ?></span></div>
																			<div align="left" class="col-12"><strong>No. Documento <span class="detail-bol"></strong> <?php echo $invitados->eventos_invitados_documento ?></span></div>
																			<div align="left" class="col-12"><strong>Correo: <span class="detail-bol"></strong> <?php echo $invitados->eventos_invitados_correo ?></span></div>
																		</div>
																	</div>
																</div>
															</div>
															<?php } ?>
														<?php } ?>
													</div>
													<div class="row">
														<div class="col-12 mb-3 mt-1">
															<div class="row">
																<div class="col-12">
																	<div class="row">
																		<div class="col-12 mb-2 mt-1">
																			<p class="form-label">Observaciones</p>
																			<label class="input-group">
																				<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
																				<input type="text" class="form-control" name="boletas_observaciones" />
																			</label>
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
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
		<input type="hidden" id="csrf" value="<?php echo $this->csrf ?>"><input type="hidden" id="page-route" value="<?php echo $this->route; ?>/changepage">
	</div>
	 <div align="center">
		<ul class="pagination justify-content-center">
			<?php
				$min = $this->page - 10;
				$max = $this->page + 10;

				if ($this->totalpages > 1) {
					if ($this->page != 1) {
						echo '<li class="page-item" ><a class="page-link"  href="'.$url.'?page='.($this->page-1).'">&laquo; Anterior </a></li>';
					}
					for ($i = 1; $i <= $this->totalpages; $i++) {
						if ($this->page == $i) {
							echo '<li class="active page-item"><a class="page-link">' . $this->page . '</a></li>';
						} else {
							if ($i >= $min and $i <= $max) {
								echo '<li class="page-item"><a class="page-link" href="'.$url.'?page='.$i.'">'.$i.'</a></li>';
							}
						}
					}
					if ($this->page != $this->totalpages) {
						echo '<li class="page-item"><a class="page-link" href="'.$url.'?page='.($this->page+1).'">Siguiente &raquo;</a></li>';
					}
				}
			?>
		</ul>
	</div>
</div>