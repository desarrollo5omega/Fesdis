<h1 class="titulo-principal py-2"><i class="fas fa-file-invoice-dollar"></i> <?php echo $this->titlesection; ?></h1>
<div class="container-fluid">
	<form action="<?php echo $this->route; ?>" method="post">
        <div class="content-dashboard">
            <div class="row">
				<div class="col">
					<label class="form-label">Tipo Solicitud</label>
	                <label class="input-group">
						<span class="input-group-text input-icono" ><i class="far fa-list-alt"></i></span>
	                    <select class="form-select" name="ahorros_solicitud">
	                        <option value="">Todas</option>
                            <?php foreach ($this->lista_tipo_solicitud as $key => $valor): ?>
                            <option value="<?php echo $key; ?>" <?php if ($this->getObjectVariable($this->filters, 'ahorros_solicitud') ==  $key) { echo "selected";} ?>>
                                <?php echo $valor; ?>
                            </option>
                            <?php endforeach ?> 
	                    </select>
	               </label>
	            </div>
                <div class="col">
					<label class="form-label">Tipo de Ahorro</label>
	                <label class="input-group">
						<span class="input-group-text input-icono" ><i class="far fa-list-alt"></i></span>
	                    <select class="form-select" name="ahorros_tipo">
	                        <option value="">Todas</option>
                            <?php foreach ($this->lista_tipos as $key => $valor): ?>
                            <option value="<?php echo $valor->ahorrostipo_id; ?>" <?php if ($this->getObjectVariable($this->filters, 'ahorros_tipo') ==  $key) { echo "selected";} ?>>
                                <?php echo $valor->ahorrostipo_nombre; ?>
                            </option>
                            <?php endforeach ?>                        
	                    </select>
	               </label>
	            </div>
				<div class="col">
					<label class="form-label">Estado</label>
	                <label class="input-group">
						<span class="input-group-text input-icono" ><i class="far fa-list-alt"></i></span>
	                    <select class="form-select" name="ahorros_validacion">
	                        <option value="">Todas</option>
                            <?php foreach ($this->lista_validacion as $key => $valor): ?>
                            <option value="<?php echo $key; ?>" <?php if ($this->getObjectVariable($this->filters, 'ahorros_validacion') ==  $key) { echo "selected";} ?>>
                                <?php echo $valor; ?>
                            </option>
                            <?php endforeach ?>                        
	                    </select>
	               </label>
	            </div>
				<div class="col">
		            <label class="form-label">No. Documento</label>
		            <label class="input-group">
							<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
		            <input type="text" class="form-control" name="ahorros_documento" value="<?php echo $this->getObjectVariable($this->filters, 'ahorros_documento') ?>"></input>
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
						<td>Tipo de Solicitud</td>
						<td>Tipo de Ahorro</td>
						<td>Nombres</td>
						<td>No. Documento</td>
                        <td>Estado</td>
						<td width="120"></td>
					</tr>
				</thead>
				<tbody>
					<?php foreach($this->lists as $content){ ?>
					<?php $id =  $content->ahorros_id; ?>
						<tr>
							<td><?= $this->lista_tipo_solicitud[$content->ahorros_solicitud];?></td>
                            <td><?= $this->lista_tipos[$content->ahorros_tipo]->ahorrostipo_nombre;?></td>
							<td><?=$content->ahorros_nombre;?></td>
							<td><?=$content->ahorros_documento;?></td>
                            <td><?=$this->lista_validacion[$content->ahorros_validacion];?></td>
							<td class="text-right">
								<div>
									<a class="btn btn-azul btn-sm" href="<?php echo $this->route;?>/manage?id=<?= $id ?>" data-bs-toggle="tooltip" data-placement="top" title="Ver"><i class="fas fa-check"></i></a>
									<span data-bs-toggle="tooltip" data-placement="top" title="Eliminar"><a class="btn btn-rojo btn-sm" data-bs-toggle="modal" data-bs-target="#modal<?= $id ?>"  ><i class="fas fa-trash-alt" ></i></a></span>
								</div>
								<!-- Modal Eliminar-->
								<div class="modal fade text-left" id="modal<?= $id ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
									<div class="modal-dialog" role="document">
										<div class="modal-content">
											<div class="modal-header">
												<h4 class="modal-title" id="myModalLabel">Eliminar Registro</h4>
												<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
										</div>
										<div class="modal-body">
											<div class="">¿Esta seguro de eliminar este registro?</div>
										</div>
										<div class="modal-footer">
												<button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
												<a class="btn btn-danger" href="<?php echo $this->route;?>/delete?id=<?= $id ?>&csrf=<?= $this->csrf;?><?php echo ''; ?>" >Eliminar</a>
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