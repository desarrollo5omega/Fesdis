<h1 class="titulo-principal py-2"><i class="fas fa-file-invoice"></i> <?php echo $this->titlesection; ?></h1>
<div class="container-fluid">
	<form action="<?php echo $this->route; ?>" method="post">
        <div class="content-dashboard">
            <div class="row">
				<div class="col">
		            <label for="" class="form-label">Nombres</label>
		            <label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
		            	<input type="text" class="form-control" name="nombres" value="<?php echo $this->getObjectVariable($this->filters, 'nombres') ?>"></input>
		            </label>
		        </div>
				<div class="col">
		            <label for="" class="form-label">Apellidos</label>
		            <label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
		            	<input type="text" class="form-control" name="apellidos" value="<?php echo $this->getObjectVariable($this->filters, 'apellidos') ?>"></input>
		            </label>
		        </div>
				<div class="col d-none">
		            <label for="" class="form-label">Fecha Nacimiento</label>
		            <label class="input-group">
							<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
		            <input type="text" class="form-control" name="fecha_nacimiento" value="<?php echo $this->getObjectVariable($this->filters, 'fecha_nacimiento') ?>"></input>
		            </label>
		        </div>
		
				<div class="col">
		            <label for="" class="form-label">Documento</label>
		            <label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
		            	<input type="text" class="form-control" name="documento" value="<?php echo $this->getObjectVariable($this->filters, 'documento') ?>"></input>
		            </label>
		        </div>
			
				<div class="col d-none">
		            <label for="" class="form-label">Nivel de Estudios</label>
		            <label class="input-group">
							<span class="input-group-text input-icono " ><i class="fas fa-pencil-alt"></i></span>
		            <input type="text" class="form-control" name="nivel_estudios" value="<?php echo $this->getObjectVariable($this->filters, 'nivel_estudios') ?>"></input>
		            </label>
		        </div>
				
				<div class="col">
		            <label for="" class="form-label">Fecha de la Solicitud</label>
		            <label class="input-group">
							<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
		            <input type="text" class="form-control" name="fecha_solicitud" value="<?php echo $this->getObjectVariable($this->filters, 'fecha_solicitud') ?>"></input>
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
				<div class="col-7 d-flex align-items-center justify-content-end">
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
						<td>nombres completos</td>
						<td>celular</td>
						<!-- <td>fecha_nacimiento</td>
						<td>lugar_nacimiento</td> -->
						<td>documento</td>
						<td>tipo de identificación</td>
						<td>correo</td>
						<!--<td>genero</td>
						<td>estado_civil</td>
						<td>mujer_cabeza_familia</td>
						<td>personas_cargo</td>
						<td>direccion_residencia</td>
						<td>barrio</td>
						<td>ciudad</td>
						<td>celular</td>
						<td>reside_vivienda</td>
						<td>estrato</td>
						<td>nivel_estudios</td>
						<td>correo</td>
						<td>profesion</td>
						<td>envio_correspondencia</td>
						<td>tipo_vinculacion</td>
						<td>subdireccion_trabajo</td>
						<td>dependencia_trabajo</td>
						<td>fecha_ingreso</td>
						<td>cargo</td>
						<td>sueldo_basico</td>
						<td>telefono</td>
						<td>extension</td>
						<td>porcentaje_aporteahorro</td>
						<td>suma_aporteahorro</td>
						<td>mes_aporteahorro</td>
						<td>suma_ahorrovol</td>
						<td>mes_ahorrovol</td>
						<td>cuenta_nomina</td>
						<td>banco</td>
						<td>tipo_cuenta</td>
						<td>total_activos</td>
						<td>total_pasivos</td>
						<td>total_patrimonio</td>
						<td>ingresos_mensuales</td>
						<td>otros_ingresos</td>
						<td>egresos_mensuales</td>
						<td>descripcion_otros_ingresos</td>
						<td>poder_publico</td>
						<td>recursos_publicos</td>
						<td>reconocimiento_publico</td>
						<td>familiares</td>
						<td>operaciones_moneda_extranjera</td>
						<td>cuentas_moneda_extranjera</td>
						<td>banco_pep</td>
						<td>cuenta_pep</td>
						<td>moneda</td>
						<td>ciudad_pep</td>
						<td>pais_pep</td>
						<td>nombres_referencias_familiares</td>
						<td>apellidos_referencias_familiares</td>
						<td>celular_referencias_familiares</td>
						<td>parentesco_referencias_familiares</td>
						<td>nombres_referencias_personales</td>
						<td>apellidos_referencias_personales</td>
						<td>celular_referencias_personales</td>
						<td>parentesco_referencias_personales</td>-->
						<td>fecha de la solicitud</td>
						<!-- <td>autorizacion_nombres</td>
						<td>autorizacion_cedula</td>
						<td>autorizacion_expedicion</td>
						<td>archivo_cedula</td>
						<td>archivo_desprendible</td>
						<td>archivo_contrato</td>
						<td>vaildacion</td>
						<td>fecha_validacion</td> -->
						<td width="115"></td>
					</tr>
				</thead>
				<tbody>
					<?php foreach($this->lists as $content){ ?>
					<?php $id =  $content->id; ?>
						<tr>
							<td><?= $content->nombres ." ".$content->apellidos;?></td>
							<td><?=$content->celular;?></td>
							<!-- <td><?=$content->fecha_nacimiento;?></td>
							<td><?=$content->lugar_nacimiento;?></td> -->
							<td><?=$content->documento;?></td>
							<td><?=$content->tipo_identificacion;?></td>
							<td><?=$content->correo;?></td>
							<!-- <td><?=$content->genero;?></td>
							<td><?=$content->estado_civil;?></td>
							<td><?=$content->mujer_cabeza_familia;?></td>
							<td><?=$content->personas_cargo;?></td>
							<td><?=$content->direccion_residencia;?></td>
							<td><?=$content->barrio;?></td>
							<td><?=$content->ciudad;?></td>
							<td><?=$content->celular;?></td>
							<td><?=$content->reside_vivienda;?></td>
							<td><?=$content->estrato;?></td>
							<td><?=$content->nivel_estudios;?></td>
							<td><?=$content->correo;?></td>
							<td><?=$content->profesion;?></td>
							<td><?=$content->envio_correspondencia;?></td>
							<td><?=$content->tipo_vinculacion;?></td>
							<td><?=$content->subdireccion_trabajo;?></td>
							<td><?=$content->dependencia_trabajo;?></td>
							<td><?=$content->fecha_ingreso;?></td>
							<td><?=$content->cargo;?></td>
							<td><?=$content->sueldo_basico;?></td>
							<td><?=$content->telefono;?></td>
							<td><?=$content->extension;?></td>
							<td><?=$content->porcentaje_aporteahorro;?></td>
							<td><?=$content->suma_aporteahorro;?></td>
							<td><?=$content->mes_aporteahorro;?></td>
							<td><?=$content->suma_ahorrovol;?></td>
							<td><?=$content->mes_ahorrovol;?></td>
							<td><?=$content->cuenta_nomina;?></td>
							<td><?=$content->banco;?></td>
							<td><?=$content->tipo_cuenta;?></td>
							<td><?=$content->total_activos;?></td>
							<td><?=$content->total_pasivos;?></td>
							<td><?=$content->total_patrimonio;?></td>
							<td><?=$content->ingresos_mensuales;?></td>
							<td><?=$content->otros_ingresos;?></td>
							<td><?=$content->egresos_mensuales;?></td>
							<td><?=$content->descripcion_otros_ingresos;?></td>
							<td><?=$content->poder_publico;?></td>
							<td><?=$content->recursos_publicos;?></td>
							<td><?=$content->reconocimiento_publico;?></td>
							<td><?=$content->familiares;?></td>
							<td><?=$content->operaciones_moneda_extranjera;?></td>
							<td><?=$content->cuentas_moneda_extranjera;?></td>
							<td><?=$content->banco_pep;?></td>
							<td><?=$content->cuenta_pep;?></td>
							<td><?=$content->moneda;?></td>
							<td><?=$content->ciudad_pep;?></td>
							<td><?=$content->pais_pep;?></td>
							<td><?=$content->nombres_referencias_familiares;?></td>
							<td><?=$content->apellidos_referencias_familiares;?></td>
							<td><?=$content->celular_referencias_familiares;?></td>
							<td><?=$content->parentesco_referencias_familiares;?></td>
							<td><?=$content->nombres_referencias_personales;?></td>
							<td><?=$content->apellidos_referencias_personales;?></td>
							<td><?=$content->celular_referencias_personales;?></td>
							<td><?=$content->parentesco_referencias_personales;?></td> -->
							<td><?=$content->fecha_solicitud;?></td>
							<!-- <td><?=$content->autorizacion_nombres;?></td>
							<td><?=$content->autorizacion_cedula;?></td>
							<td><?=$content->autorizacion_expedicion;?></td>
							<td><?=$content->archivo_cedula;?></td>
							<td><?=$content->archivo_desprendible;?></td>
							<td><?=$content->archivo_contrato;?></td>
							<td><?=$content->vaildacion;?></td>
							<td><?=$content->fecha_validacion;?></td> -->
							<td class="text-right">
								<div>
									<a class="btn btn-azul btn-sm" href="<?php echo $this->route;?>/manage?id=<?= $id ?>" data-bs-toggle="tooltip" data-placement="top" title="Editar"><i class="fas fa-pen-alt"></i></a>
									<a class="btn btn-warning btn-sm" href="<?php echo $this->route;?>/reenviarCorreo?id=<?= $id ?>" data-bs-toggle="tooltip" data-placement="top" title="Reenviar correo"><i class="far fa-envelope"></i></a>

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