<h1 class="titulo-principal py-2"><i class="fas fa-file-invoice"></i> <?php echo $this->titlesection; ?></h1>

<div class="container-fluid">

	<form action="<?php echo $this->route; ?>" method="post">
        <div class="content-dashboard">
            <div class="row">
				<div class="col">
		            <label class="form-label" for="">Número de Afiliación</label>
		            <label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
		            	<input type="text" class="form-control" name="afiliacion" value="<?php echo $this->getObjectVariable($this->filters, 'afiliacion') ?>"></input>
		            </label>
		        </div>
		        <div class="col">
		            <label class="form-label" for="">Tipo de Afiliación</label>
		            <label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
			            <select class="form-select" id="tipo_solicitud" name="tipo_solicitud">
		                    <option value="">Seleccione...</option>
		                    <option value="Afiliacion" <?php if ($this->getObjectVariable($this->filters, 'tipo_solicitud') ==  "Afiliacion") { echo "selected";} ?>>Afiliacion</option>
		                    <option value="Reingreso" <?php if ($this->getObjectVariable($this->filters, 'tipo_solicitud') ==  "Reingreso") { echo "selected";} ?>>Reingreso</option>
		                    <option value="Actualizacion de datos" <?php if ($this->getObjectVariable($this->filters, 'tipo_solicitud') ==  "Actualizacion de datos") { echo "selected";} ?>>Actualizacion de datos</option>
		                </select>
		            </label>

		        </div>
				<div class="col">
		            <label class="form-label" for="">Fecha de la Firma</label>
		            <label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<input type="text" class="form-control" name="fecha_firma" value="<?php echo $this->getObjectVariable($this->filters, 'fecha_firma') ?>"></input>
		            </label>
		        </div>
				<div class="col d-none">
		            <label>ip</label>
		            <label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<input type="text" class="form-control" name="ip" value="<?php echo $this->getObjectVariable($this->filters, 'ip') ?>"></input>
		            </label>
		        </div>
				<div class="col">
		            <label class="form-label" for="">Firma</label>
		            <label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<input type="text" class="form-control" name="firma" value="<?php echo $this->getObjectVariable($this->filters, 'firma') ?>"></input>
		            </label>

		        </div>
				<div class="col">
		            <label class="form-label" for="">Estado</label>
		            <label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<select class="form-select" name="estado">
	                        <option value="">Seleccione...</option>
							<option value="1" <?php if ($this->getObjectVariable($this->filters, 'estado') ==  "1") { echo "selected";} ?>>Aprobado</option>
							<option value="4" <?php if ($this->getObjectVariable($this->filters, 'estado') ==  "4") { echo "selected";} ?>>Rechazado</option>
	                        <option value="0" <?php if ($this->getObjectVariable($this->filters, 'estado') ==  "0") { echo "selected";} ?>>En estudio</option>
	                    </select>
		            </label>
		        </div>
				<div class="col">
		            <label class="form-label" for="">Cédula</label>
		            <label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						<input type="text" class="form-control" name="cedula" value="<?php echo $this->getObjectVariable($this->filters, 'cedula') ?>"></input>
		            </label>
		        </div>
			</div>
			<div class="row">
                <div class="col">
                    <label class="form-label" for="">&nbsp;</label>
					<label class="input-group">
                    	<button type="submit" class="btn w-100 btn-azul"> <i class="fas fa-filter"></i> Filtrar</button>
					</label>
                </div>
                <div class="col">
                    <label class="form-label" for="">&nbsp;</label>
					<label class="input-group">
                    	<a class="btn w-100 btn-azul-claro " href="<?php echo $this->route; ?>?cleanfilter=1" > <i class="fas fa-eraser"></i> Limpiar Filtro</a>
					</label>
                </div>
                <div class="col">
                    <label class="form-label" for="">&nbsp;</label>
					<label class="input-group">
                    	<a href="/administracion/firmas/exportar?excel=1" class="btn w-100 btn-rosado"> <i class="fas fa-file-excel"></i> Exportar Excel</a>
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
				<div class="col-6">
					<div class="titulo-registro">Se encontraron <?php echo $this->register_number; ?> Registros</div>
				</div>
				<div class="col-6 d-flex align-items-center justify-content-end text-end">
					<div class="texto-paginas me-2">Registros por página:</div>
					<select class="form-select form-select-sm selectpagination" style="width: auto;">
						<option value="20" <?php if($this->pages == 20){ echo 'selected'; } ?>>20</option>
						<option value="30" <?php if($this->pages == 30){ echo 'selected'; } ?>>30</option>
						<option value="50" <?php if($this->pages == 50){ echo 'selected'; } ?>>50</option>
						<option value="100" <?php if($this->pages == 100){ echo 'selected'; } ?>>100</option>
					</select>
				</div>
				<div class="col-2 text-end d-none">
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
						<td>afiliación</td>
						<td>fecha firma</td>
						<td>ip</td>
						<td>firma</td>
						<td>Tipo</td>
						<td>Estado</td>
						<td width="270"></td>
					</tr>
				</thead>
				<tbody>

					<?php foreach($this->lists as $content){ ?>
					<?php $id =  $content->id; ?>
						<tr>
							<td><?=$content->afiliacion;?></td>
							<td><?=$content->fecha_firma;?></td>
							<td><?=$content->ip;?></td>
							<td><?=$content->firma;?></td>
							<td><?=$content->tipo_solicitud;?></td>
							<td>
								<?php 

									if($content->validacion == 1){
										echo 'Radicado';
									}elseif ($content->validacion == 4) {

										echo 'Aprobado';

									}elseif ($content->validacion == 5) {

										echo 'Rechazado';

									}else{

										echo 'En estudio';

									}

								?>
							</td>

							<td class="text-right">

								<div>
									<a class="btn btn-azul btn-sm" href="/administracion/afiliacion/manage?id=<?= $id ?>&log=1" data-bs-toggle="tooltip" data-placement="top" title="Editar"><i class="fas fa-pen-alt"></i></a>
									<a class="btn btn-azul btn-sm" href="<?php echo $this->route;?>/manage?id=<?= $id ?>" data-bs-toggle="tooltip" data-placement="top" title="Ver"><i class="fas fa-eye"></i></a>
									<?php if($content->validacion != 4 || $content->validacion != 5){ ?>
										<a class="btn btn-success btn-sm" href="<?php echo $this->route;?>/enviarageneral/?id=<?= $id ?>" data-bs-toggle="tooltip" data-placement="top" title="Enviar a Asistente administrativo"><i class="fas fa-users"></i></a>
									<?php } ?>
									<?php if($content->validacion != 4 || $content->validacion != 5){ ?>
										<a class="btn btn-cafe btn-sm" href="<?php echo $this->route;?>/enviarageneral3/?id=<?= $id ?>" data-bs-toggle="tooltip" data-placement="top" title="Enviar a oficial de cumplimiento"><i class="fas fa-users"></i></a>
									<?php } ?>
									<?php if($content->validacion != 4 || $content->validacion != 5){ ?>
										<a class="btn btn-primary btn-sm" href="<?php echo $this->route;?>/enviaragerencia/?id=<?= $id ?>" data-bs-toggle="tooltip" data-placement="top" title="Enviar a gerencia"><i class="fas fa-users"></i></a>
									<?php } ?>
									<!--<span data-bs-toggle="tooltip" data-placement="top" title="Eliminar"><a class="btn btn-rojo btn-sm" data-bs-toggle="modal" data-bs-target="#modal<?= $id ?>"  ><i class="fas fa-trash-alt" ></i></a></span>-->
								</div>

								<!-- Modal Eliminar -->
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
								<!-- Modal Eliminar -->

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