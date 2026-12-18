<h1 class="titulo-principal py-2"><i class="fas fa-file-alt"></i> <?php echo $this->titlesection; ?></h1>
<div class="container-fluid">
	<form action="<?php echo $this->route; ?>" method="post">
        <div class="content-dashboard">
            <div class="row">
				<div class="col">
		            <label for="" class="form-label">Nombre del Documento</label>
		            <label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
		            	<input type="text" class="form-control" name="log_usuario" value="<?php echo $this->getObjectVariable($this->filters, 'log_usuario') ?>"></input>
		            </label>
		        </div>
                <div class="col">
                    <label for="" class="form-label">&nbsp;</label>
					<label class="input-group">
                    	<button type="submit" class="btn w-100 btn-azul"> <i class="fas fa-filter"></i> Filtrar</button>
					</label>
                </div>
                <div class="col">
                    <label for="" class="form-label">&nbsp;</label>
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
                    <span data-bs-toggle="tooltip" data-placement="top" title="Eliminar">
                        <a class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#nuevo">
                            <i class="fas fa-plus-square"></i> Crear Nuevo
                        </a>
                    </span>
				</div>
                <!-- Modal -->
                <div class="modal fade modal-lg text-left" id="nuevo" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                    <div class="modal-dialog" role="document">
                        <form method="POST" action="<?php echo $this->route;?>/insert" enctype="multipart/form-data">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title" id="myModalLabel">Documentos</h4>
                                    <button type="button" class="close btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <label class="form-label">Nombre del Documento</label>
                                            <label class="input-group">
                                                <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                                <input type="text" class="form-control" name="documentos_name">
                                            </label>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label">Fecha de Carga</label>
                                            <label class="input-group">
                                                <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                                <input type="text" class="form-control" name="documentos_fecha" disabled value="<?= date("Y-m-d") ?>">
                                            </label>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label">Categoría</label>
                                            <label class="input-group">
                                                <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                                <select class="form-select" name="documentos_categoria">
                                                    <option value="">Seleccione</option>
                                                    <?php foreach($this->getCategoria as $valor) { ?>
                                                        <option value=<?= $valor->categoriadocs_id ?>><?= $valor->categoriadocs_name ?></option>
                                                    <?php } ?>
                                                </select>
                                            </label>
                                        </div>
                                    </div>
                                    <input type="file" name="documentos_archivo" id="documentos_archivo" class="form-control file-image" data-buttonName="btn-primary" accept=".pdf, image/*">
                                </div>
                                <input type="hidden" name="csrf" id="csrf" value="<?php echo $this->csrf ?>">
			                    <input type="hidden" name="csrf_section" id="csrf_section" value="<?php echo $this->csrf_section ?>">
                                <div class="modal-footer">
                                    <button class="btn btn-success" type="submit">Guardar</button>
                                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Cancelar</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
			</div>
		</div>
		<div class="content-table">
		<table class=" table table-striped  table-hover table-administrator text-left">
			<thead>
				<tr>
					<td>Documento</td>
                    <td>Fecha</td>
					<td>Adjunto</td>
					<td>categoría</td>
					<td width="100"></td>
				</tr>
			</thead>
			<tbody>
				<?php foreach($this->lists as $content){ ?>
				<?php $id =  $content->documentos_id; ?>
					<tr class="texto-log">
						<td><?=$content->documentos_name;?></td>
						<td><?=$content->documentos_fecha;?>
						<td>
                            <a href="/files/<?=$content->documentos_archivo;?>" target="_blank">
                                <?=$content->documentos_archivo;?>
                            </a>
                        </td>
                        <td><?=$content->documentos_categoria;?></td>
						<td class="text-right">
							<div>
								<span data-bs-toggle="tooltip" data-placement="top" title="Eliminar"><a class="btn btn-rojo btn-sm" data-bs-toggle="modal" data-bs-target="#modal<?= $id ?>"  ><i class="fas fa-trash-alt" ></i></a></span>
							</div>
							<!-- Modal -->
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