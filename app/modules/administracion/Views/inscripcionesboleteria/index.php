<style>
.file-input-new {
	width: 91%;
}
</style>

<h1 class="titulo-principal py-2"><i class="fas fa-ticket"></i> <?php echo $this->titlesection; ?></h1>
<div class="container-fluid">
	<form action="<?php echo $this->route; ?>" method="post">
        <div class="content-dashboard">
            <div class="row">
				<div class="col">
					<label class="form-label">Estado</label>
	                <label class="input-group">
						<span class="input-group-text input-icono" ><i class="far fa-list-alt"></i></span>
	                    <select class="form-select" name="estado_validacion">
							<?php $seleciono = $this->getObjectVariable($this->filters, 'estado_validacion'); ?>
							<?php if ($seleciono == "") { $seleciono = 2; } ?>
	                        <?php foreach ($this->list_inscripcionboleteria_estado as $key => $value) : ?>
	                            <option value="<?= $key; ?>" <?php if ($seleciono ==  $key) { echo "selected";} ?>><?= $value; ?></option>
	                        <?php endforeach ?>
	                    </select>
	               </label>
	            </div>
				<div class="col">
		            <label class="form-label">Documento</label>
		            <label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
		            	<input type="text" class="form-control" name="inscripcionboleteria_documento" value="<?php echo $this->getObjectVariable($this->filters, 'inscripcionboleteria_documento') ?>"></input>
		            </label>
		        </div>
				<div class="col">
		            <label class="form-label">Nombre</label>
		            <label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
		            	<input type="text" class="form-control" name="inscripcionboleteria_nombre" value="<?php echo $this->getObjectVariable($this->filters, 'inscripcionboleteria_nombre') ?>"></input>
		            </label>
		        </div>
				<div class="col">
					<label class="form-label">Evento</label>
	                <label class="input-group">
						<span class="input-group-text input-icono" ><i class="far fa-list-alt"></i></span>
	                    <select class="form-select" name="inscripcionboleteria_evento">
	                        <option value="">Todas</option>
	                        <?php foreach ($this->list_inscripcionboleteria_evento as $key => $value) : ?>
	                            <option value="<?= $key; ?>" <?php if ($this->getObjectVariable($this->filters, 'inscripcionboleteria_evento') ==  $key) { echo "selected";} ?>><?= $value; ?></option>
	                        <?php endforeach ?>
	                    </select>
	               </label>
	            </div>
				<div class="col">
					<label class="form-label">Tipo de boleta</label>
	                <label class="input-group">
						<span class="input-group-text input-icono" ><i class="far fa-list-alt"></i></span>
	                    <select class="form-select" name="inscripcionboleteria_tipoboleta">
	                        <option value="">Todas</option>
	                        <?php foreach ($this->list_inscripcionboleteria_tipoboleta as $key => $value) : ?>
	                            <option value="<?= $key; ?>" <?php if ($this->getObjectVariable($this->filters, 'inscripcionboleteria_tipoboleta') ==  $key) { echo "selected";} ?>><?= $value; ?></option>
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
						<td>Fecha de la solicitud</td>
						<td>Estado</td>
						<td>Documento</td>
						<td>Nombre</td>
						<td>Evento</td>
						<td>Tipo de boleta</td>
						<td width="120"></td>
					</tr>
				</thead>
				<tbody>
					<?php foreach($this->lists as $content){ ?>
					<?php $id =  $content->inscripcionboleteria_id; ?>
						<tr>
							<td><?= $content->inscripcionboleteria_fecha ?></td>
							<td><?= $this->list_inscripcionboleteria_estado[$content->estado_validacion];?>
							<td><?=$content->inscripcionboleteria_documento;?></td>
							<td><?=$content->inscripcionboleteria_nombre;?></td>
							<td><?= $this->list_inscripcionboleteria_evento[$content->inscripcionboleteria_evento];?></td>
							<td><?= $this->list_inscripcionboleteria_tipoboleta[$content->inscripcionboleteria_tipoboleta];?></td>
							<td class="text-right">
								<div>
									<a class="btn btn-azul btn-sm" href="<?php echo $this->route;?>/manage?id=<?= $id ?>" data-bs-toggle="tooltip" data-placement="top" title="Editar"><i class="fas fa-pen-alt"></i></a>
									<?php if ($content->estado_validacion == "2") { ?><span data-bs-toggle="tooltip" data-bs-placement="top" title="Validar"><a class="btn btn-verde btn-sm" data-bs-toggle="modal" data-bs-target="#validar<?= $id ?>"><i class="fas fa-check" ></i></a></span><?php } ?>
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
								<!-- Modal Validar-->
								<div class="modal modal-lg fade text-left" id="validar<?= $id ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
									<div class="modal-dialog" role="document">
										<form method="POST" action="<?php echo $this->route;?>/validar" enctype="multipart/form-data" id="form_<?= $id ?>">
											<div class="modal-content">
												<div class="modal-header">
													<h4 class="modal-title" id="myModalLabel">Aprobación Compra Boletería</h4>
													<button type="button" class="close btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
												</div>
												<div class="modal-body">
													<div class="container">
														<div class="row text-start">
															<div class="col-6 mb-1">
																<b>Documento: </b> <?= $content->inscripcionboleteria_documento ?>
															</div>
															<div class="col-6 mb-1">
																<b>Nombre: </b><?= $content->inscripcionboleteria_nombre; ?>
															</div>
															<div class="col-6 mb-1">
																<b>Correo: </b><?= $content->inscripcionboleteria_correo; ?>
															</div>
															<div class="col-6 mb-1">
																<b>Teléfono: </b><?= $content->inscripcionboleteria_telefono; ?>
															</div>
															<div class="col-6 mb-1">
																<b>Tipo de entrega: </b>
																<?php if(($this->content->cproducto)=="1"){?>Física<?php } ?>
																<?php if(($this->content->cproducto)=="2"){?>Virtual<?php } ?>
																<?php if(($this->content->cproducto)=="3"){?>Oficina<?php } ?>
															</div>
															<div class="col-6 mb-1">
																<b>Email: </b> <?= $content->inscripcionboleteria_email ?>
															</div>
															<div class="col-6 mb-1">
																<b>Oficina: </b><?= $content->inscripcionboleteria_oficina; ?>
															</div>
															<div class="col-6 mb-1">
																<b>Tipo producto: </b>
																<?php if(($this->content->cproducto)=="1"){?>Física<?php } ?>
																<?php if(($this->content->cproducto)=="2"){?>Virtual<?php } ?>
																<?php if(($this->content->cproducto)=="3"){?>Teatro<?php } ?>
															</div>
															<div class="col-6 mb-1">
																<b>Evento: </b>
																<?php foreach ($this->list_inscripcionboleteria_evento as $key => $value) : ?>
																	<?php if ($content->inscripcionboleteria_evento ==  $key) { echo $value; } ?>
																<?php endforeach ?>
															</div>
															<div class="col-6 mb-1">
																<b>Tipo de boleta: </b>
																<?php foreach ($this->list_inscripcionboleteria_tipoboleta as $key => $value) : ?>
																	<?php if ($content->inscripcionboleteria_tipoboleta ==  $key) { $name_evento = $value; echo $value; } ?>
																<?php endforeach ?>
															</div>
															<div class="col-6 mb-1">
																<b>Fecha de la obra: </b> <?= $content->inscripcionboleteria_fechaobra ?>
															</div>
															<div class="col-6 mb-1">
																<b>Nombre de la obra: </b> <?= $content->inscripcionboleteria_obra ?>
															</div>
															<div class="col-6 mb-1">
																<b>Silla: </b> <?= $content->inscripcionboleteria_silla ?>
															</div>
															
															<input type="hidden" name="cantidad_boletas" value="<?= $content->inscripcionboleteria_cantidad ?>">
															<input type="hidden" name="nombre_evento" value="<?= $name_evento ?>">
															<input type="hidden" name="correo" value="<?= $content->inscripcionboleteria_email ?>">
															<input type="hidden" name="id_evento" value="<?= $id ?>">
															<input type="hidden" name="csrf" id="csrf" value="<?php echo $this->csrf ?>">
															<input type="hidden" name="csrf_section" id="csrf_section" value="<?php echo $this->csrf_section ?>">

															<div class="col-12 mb-3 mt-5">
																<div class="row">
																	<div class="col-8">
																		<div class="row">
																			<div class="col-12 mb-2">
																				<p class="form-label">Campo disponible para adjuntar <b><?= $content->inscripcionboleteria_cantidad ?></b> boletas en caso de aprobación</p>
																				<label class="input-group">
																					<span class="input-group-text" ><i class="fas fa-pencil-alt"></i></span>
																					<input type="file" class="form-control file-document mt-2" name="archivo_boletas[]" multiple id="archivo_boletas"/>
																				</label>
																			</div>
																			<div class="col-12 mb-2 mt-3">
																				<p class="form-label">Enlaces (Opcional – puede agregar 1 o varios)</p>
																				<div id="contenedor-enlaces-<?= $id ?>">
																					<div class="input-group mb-2">
																						<span class="input-group-text"><i class="fas fa-link"></i></span>
																						<input type="url" name="enlaces[]" class="form-control" placeholder="https://enlace.com/boleta.pdf">
																						<button type="button" class="btn btn-primary btn-agregar-enlace" data-id="<?= $id ?>">
																							<i class="fas fa-plus"></i>
																						</button>
																					</div>
																				</div>
																			</div>

																			<div class="col-12 mb-2 mt-1">
																				<p class="form-label">Observaciones</p>
																				<label class="input-group">
																					<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
																					<input type="text" class="form-control" name="boletas_observaciones" />
																				</label>
																			</div>
																		</div>
																	</div>
																	<div class="col-4 bck-gris">
																		<div class="row">
																			<div class="col-12">
																				<div class="border-checkout">
																					<b>Cantidad: </b> <?= $content->inscripcionboleteria_cantidad ?>
																				</div>
																			</div>
																			<div class="col-12">
																				<div class="border-checkout">
																					<b>Cuotas: </b> <?= $content->inscripcionboleteria_cuotas ?>
																				</div>
																			</div>
																			<div class="col-12">
																				<div class="border-checkout">
																					<b>Valor de la boleta: </b> $ <?php if($content->inscripcionboleteria_valorboleta) { echo number_format($content->inscripcionboleteria_valorboleta); } ?>
																				</div>
																			</div>
																			<div class="col-12">
																				<div class="border-checkout">
																					<b>Valor a cancelar: </b> $ <?= number_format($content->inscripcionboleteria_total) ?>
																				</div>
																			</div>
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
												<div class="modal-footer">
													<button class="btn btn-guardar" type="submit" onclick="return confirmApprove();" name="validar" value="1">Aprobar</button>
						                            <button class="btn btn-cancelar" type="submit" onclick="return confirmReject();" name="validar" value="0">Negar</button>
						                            <button class="btn btn-azul" type="submit" onclick="return confirmAnular();" name="validar" value="3">Anular</button>
												</div>
											</div>
										</form>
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
  function confirmApprove() {
    return confirm("¿ Estás seguro de que quieres APROBAR esta solicitud ?");
  }

  function confirmReject() {
    return confirm("¿ Estás seguro de que quieres RECHAZAR esta solicitud ?");
  }
  
  function confirmAnular() {
        return confirm("¿ Estás seguro de que quieres ANULAR esta solicitud ?");
  }
</script>
<script>
document.addEventListener("click", function(e){
    if(e.target.closest(".btn-agregar-enlace")){
        let id = e.target.closest(".btn-agregar-enlace").dataset.id;
        let cont = document.getElementById("contenedor-enlaces-" + id);

        let div = document.createElement("div");
        div.classList.add("input-group", "mb-2");

        div.innerHTML = `
            <span class="input-group-text"><i class="fas fa-link"></i></span>
            <input type="url" name="enlaces[]" class="form-control" placeholder="https://enlace.com/boleta.pdf">
            <button type="button" class="btn btn-danger btn-quitar-enlace">
                <i class="fas fa-trash"></i>
            </button>
        `;

        cont.appendChild(div);
    }

    if(e.target.closest(".btn-quitar-enlace")){
        e.target.closest(".input-group").remove();
    }
});
</script>
