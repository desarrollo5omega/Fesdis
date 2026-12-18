<h1 class="titulo-principal py-2"><i class="fas fa-hands-helping"></i> <?php echo $this->titlesection; ?></h1>
<div class="container-fluid">
	<form action="<?php echo $this->route; ?>" method="post">
        <div class="content-dashboard">
            <div class="row">
				<div class="col">
		            <label class="form-label">Nombres</label>
		            <label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
		            	<input type="text" class="form-control" name="aux_nombres" value="<?php echo $this->getObjectVariable($this->filters, 'aux_nombres') ?>"></input>
		            </label>
		        </div>
				<div class="col">
		            <label class="form-label">Identificación</label>
		            <label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
		            	<input type="text" class="form-control" name="aux_identificacion" value="<?php echo $this->getObjectVariable($this->filters, 'aux_identificacion') ?>"></input>
		            </label>
		        </div>
				<div class="col">
		            <label class="form-label">Celular</label>
		            <label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
		            	<input type="text" class="form-control" name="aux_celular" value="<?php echo $this->getObjectVariable($this->filters, 'aux_celular') ?>"></input>
		            </label>
		        </div>
				<div class="col">
		            <label class="form-label">Auxilio</label>
		            <label class="input-group">
						<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
		            	<input type="text" class="form-control" name="auxiliosolicitar" value="<?php echo $this->getObjectVariable($this->filters, 'auxiliosolicitar') ?>"></input>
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
				$url = $this->route;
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
						<td>Identificación</td>
						<td>Nombres</td>
						<td>Celular</td>
						<td>Auxilio</td>
						<td>Estado</td>
						<td width="200"></td>
					</tr>
				</thead>
				<tbody>
					<?php foreach($this->lists as $content){ ?>
					<?php $id =  $content->aux_id; ?>
						<tr>
							<td><?=$content->aux_identificacion;?></td>
							<td><?=$content->aux_nombres;?></td>
							<td><?=$content->aux_celular;?></td>
							<td><?=$this->lista_auxilios[$content->auxiliosolicitar]->auxilio_nombre;?></td>
							<td><?=$this->estado[$content->auxilio_estado];?></td>
							<td class="text-right">
								<div>
									<?php if ($content->auxilio_estado == 0 || 1 == 1) { ?>
										<span data-bs-toggle="tooltip" data-placement="top" title="Comite"><a class="btn btn-azul btn-sm" data-bs-toggle="modal" data-bs-target="#comite<?= $id ?>"  ><i class="fas fa-users" ></i></a></span>
									<?php } ?>
									
									<?php if ($content->auxilio_estado == 3) { ?>
										<span data-bs-toggle="tooltip" title="Ver Tokens Comité">
											<a class="btn btn-verde btn-sm" data-bs-toggle="modal" data-bs-target="#comite_review_<?= $id ?>" onclick="buscarToken(<?= $id ?>)">
												<i class="fa fa-retweet"></i>
											</a>
										</span>
									<?php } ?>
									<a class="btn btn-morado btn-sm" href="<?php echo $this->route;?>/acta?id=<?= $id ?>" data-bs-toggle="tooltip" data-placement="top" title="Acta"><i class="fas fa-history"></i></a>									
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
								<!-- Comite -->
								<div class="modal fade text-left" id="comite<?= $id ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
									<div class="modal-dialog" role="document">
										<div class="modal-content">
											<form action="<?= $this->route; ?>/liberar" method="POST">
												<div class="modal-header">
													<h4 class="modal-title" id="myModalLabel">Liberar Auxilio a Comité</h4>
													<button type="button" class="close btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
												</div>
												<div class="modal-body">
													<div class="alert alert-info" role="alert">
														Este auxilio será enviado al Comité para su evaluación correspondiente.
													</div>
													<div class="mb-3 mt-3">
														<label for="comite_auxilios_comen" class="form-label">Comentarios adicionales:</label>
														<textarea class="form-control" id="comite_auxilios_comen" name="comite_auxilios_comen" rows="1"></textarea>
													</div>
												</div>
												<input type="hidden" name="comite_auxilios_aux" value="<?= $id ?>">
												<div class="modal-footer">
													<button type="button" class="btn btn-default" data-bs-dismiss="modal">Cancelar</button>
													<button type="submit" class="btn btn-success">Enviar</button>
												</div>
											</form>
										</div>
									</div>
								</div>
								
								
								<!-- Modal Tokens -->
								<div class="modal fade text-left" id="comite_review_<?= $id ?>" tabindex="-1" role="dialog" aria-labelledby="modalLabel_<?= $id ?>">
									<div class="modal-dialog modal-lg token-modal-dialog" role="document">
										<div class="modal-content border-0 shadow">
											<div class="modal-header bg-primary text-white">
												<h5 class="modal-title" id="modalLabel_<?= $id ?>">Tokens del Comité - Solicitud #<?= $id ?></h5>
												<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
											</div>

											<div class="modal-body token-modal-body">
												<div id="tokenInfo_<?= $id ?>" class="p-2 text-center">
													<div class="spinner-border text-primary" role="status"></div>
													<p class="mt-2">Cargando información...</p>
												</div>
											</div>

											<div class="modal-footer">
												<form action="<?= $this->route; ?>/liberar" method="POST" class="m-0">
													<input type="hidden" name="comite_auxilios_aux" value="<?= $id ?>">
													<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
													<button type="submit" class="btn btn-success d-none" id="btnLiberar_<?= $id ?>" disabled>Generar nuevos tokens</button>
												</form>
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


<style>
/* Estilos exclusivos del modal "Tokens del Comité" (solicitudauxilios/index.php) */
.token-modal-dialog {
  max-width: 920px;
}
.token-modal-body {
  padding: 20px 22px;
}
.token-modal-body .token-table,
.token-modal-body .log-table {
  width: 100%;
  border-collapse: collapse;
  font-size: .87rem;
}
.token-modal-body .token-table thead th,
.token-modal-body .log-table thead th {
  background: #eef1f4;
  color: #3f4a58;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: .03em;
  font-size: .7rem;
  padding: 11px 14px;
  border-bottom: 1px solid #dfe3e8;
  text-align: left;
  white-space: nowrap;
}
.token-modal-body .token-table tbody td,
.token-modal-body .log-table tbody td {
  padding: 11px 14px;
  border-bottom: 1px solid #edf0f3;
  color: #1f2937;
  vertical-align: middle;
}
.token-modal-body .token-table tbody tr:last-child td,
.token-modal-body .log-table tbody tr:last-child td {
  border-bottom: none;
}
.token-modal-body .token-table tbody tr:hover,
.token-modal-body .log-table tbody tr:hover {
  background: #f7f9fa;
}
.token-modal-body .token-table-wrap {
  border: 1px solid #e3e6ea;
  border-radius: 10px;
  overflow: hidden;
  margin-top: 4px;
}

.token-modal-body .token-tabs {
  display: flex;
  align-items: center;
  gap: 26px;
  border-bottom: 1px solid #e3e6ea;
  margin: 4px 0 16px;
}
.token-modal-body .token-tab {
  appearance: none;
  background: transparent;
  border: none;
  padding: 10px 2px;
  font-size: .87rem;
  font-weight: 600;
  color: #5a6472;
  cursor: pointer;
  display: flex;
  align-items: center;
  gap: 8px;
  position: relative;
  transition: color .15s ease;
}
.token-modal-body .token-tab:hover {
  color: #28313c;
}
.token-modal-body .token-tab.active {
  color: #0d3a58;
}
.token-modal-body .token-tab.active::after {
  content: '';
  position: absolute;
  left: 0;
  right: 0;
  bottom: -1px;
  height: 2px;
  border-radius: 2px;
  background: #0d3a58;
}
.token-modal-body .token-tab-count {
  font-size: .68rem;
  font-weight: 700;
  color: #5a6472;
  background: #eef0f2;
  border-radius: 20px;
  padding: 1px 8px;
  transition: background .15s ease, color .15s ease;
}
.token-modal-body .token-tab.active .token-tab-count {
  background: #dbe7ef;
  color: #0d3a58;
}
.token-modal-body .token-tab-panel {
  display: none;
  animation: tokenTabFadeIn .18s ease;
}
.token-modal-body .token-tab-panel.active {
  display: block;
}
@keyframes tokenTabFadeIn {
  from { opacity: 0; transform: translateY(3px); }
  to { opacity: 1; transform: none; }
}

.token-modal-body .log-badge {
  display: inline-block;
  padding: 4px 11px;
  border-radius: 20px;
  font-size: .72rem;
  font-weight: 700;
  letter-spacing: .02em;
}
.token-modal-body .log-badge-success { background: #d9f2e3; color: #0f6b38; }
.token-modal-body .log-badge-danger  { background: #f8dbdd; color: #8f1c17; }
.token-modal-body .log-badge-warning { background: #fbebc7; color: #6b4600; }
.token-modal-body .log-badge-muted   { background: #e4e7eb; color: #46505c; }

.token-modal-body .log-empty {
  padding: 26px;
  text-align: center;
  color: #6b7280;
  font-size: .87rem;
}
.token-modal-body .log-code {
  font-family: 'SFMono-Regular', Consolas, monospace;
  background: #eef0f2;
  padding: 2px 6px;
  border-radius: 4px;
  font-size: .8rem;
  color: #1f2937;
}
.token-modal-body .log-muted { color: #6b7280; }
</style>

<script>
function buscarToken(id) {
  console.log(id);
  const contenedor = $("#tokenInfo_" + id);
  const botonLiberar = $("#btnLiberar_" + id);

  // Mostrar loader
  contenedor.html(`
      <div class="spinner-border text-primary" role="status"></div>
      <p class="mt-2">Cargando información...</p>
  `);
  botonLiberar.prop("disabled", true);

  // Petición AJAX
  $.post("/administracion/solicitudauxilios/buscarToken", { id: id }, function(res) {
    console.log(res);

    try {
      const tokens = (res && Array.isArray(res.tokens)) ? res.tokens : [];
      const logs = (res && Array.isArray(res.logs)) ? res.logs : [];
      const logsAprobacion = (res && Array.isArray(res.logsAprobacion)) ? res.logsAprobacion : [];

      if (tokens.length === 0) {
        botonLiberar.prop("disabled", false);
      }

      // --- Tab: miembros del comité y su token vigente ---
      let tabComite = '';
      if (tokens.length > 0) {
        tabComite += `<div class="token-table-wrap"><table class="token-table"><thead><tr>
                <th>Nombre</th><th>Correo</th><th>Token</th><th>Revisión</th>
              </tr></thead><tbody>`;

        tokens.forEach(item => {
          let revision = '<span class="log-badge log-badge-muted">Pendiente</span>';

          if (item.reviso) {
            if (item.estado == 1) {
              revision = '<span class="log-badge log-badge-success">Aprobado</span>';
            } else if (item.estado == 2) {
              revision = '<span class="log-badge log-badge-danger">Rechazado</span>';
            }
            revision += `<div class="small log-muted mt-1">Fecha: ${item.fecha ?? '-'}</div>`;
            if (item.observaciones) {
              revision += `<div class="small log-muted">Obs: ${item.observaciones}</div>`;
            }
          }

          tabComite += `
            <tr>
              <td>${item.nombre}</td>
              <td>${item.correo}</td>
              <td><span class="log-code">${item.token}</span></td>
              <td>${revision}</td>
            </tr>
          `;
        });

        tabComite += `</tbody></table></div>`;
      } else {
        tabComite = `<div class="log-empty">No se encontraron tokens generados para este auxilio.</div>`;
      }

      // --- Tab: historial de intentos de validación ---
      let tabIntentos = '';
      if (logs.length > 0) {
        tabIntentos += `<table class="log-table"><thead><tr>
                <th>Comité</th><th>Resultado</th><th>Código ingresado</th><th>Token esperado</th><th>IP</th><th>Fecha</th>
              </tr></thead><tbody>`;

        logs.forEach(log => {
          let badge = 'log-badge-muted';
          if (log.tipo === 'EXITOSO') badge = 'log-badge-success';
          else if (log.tipo === 'FALLIDO') badge = 'log-badge-danger';
          else if (log.tipo === 'BLOQUEADO') badge = 'log-badge-warning';

          tabIntentos += `
            <tr>
              <td>${log.usuario}</td>
              <td><span class="log-badge ${badge}">${log.tipo}</span></td>
              <td><span class="log-code">${log.codigoIngresado ?? '-'}</span></td>
              <td><span class="log-code">${log.tokenEsperado ?? '-'}</span></td>
              <td>${log.ip ?? '-'}</td>
              <td>${log.fecha}</td>
            </tr>
          `;
        });

        tabIntentos += `</tbody></table>`;
      } else {
        tabIntentos = `<div class="log-empty">Sin intentos de validación registrados.</div>`;
      }

      // --- Tab: historial de aprobaciones/rechazos ---
      let tabAprobacion = '';
      if (logsAprobacion.length > 0) {
        tabAprobacion += `<table class="log-table"><thead><tr>
                <th>Comité</th><th>Decisión</th><th>Observación</th><th>Firmas Aprob./Rech.</th><th>Decisión final</th><th>IP</th><th>Fecha</th>
              </tr></thead><tbody>`;

        logsAprobacion.forEach(log => {
          let badge = 'log-badge-muted';
          if (log.estado === 'APROBADO') badge = 'log-badge-success';
          else if (log.estado === 'RECHAZADO') badge = 'log-badge-danger';

          let badgeFinal = '<span class="log-muted">-</span>';
          if (log.decisionFinal === 'APROBADO') badgeFinal = '<span class="log-badge log-badge-success">APROBADO</span>';
          else if (log.decisionFinal === 'RECHAZADO') badgeFinal = '<span class="log-badge log-badge-danger">RECHAZADO</span>';

          tabAprobacion += `
            <tr>
              <td>${log.usuario}</td>
              <td><span class="log-badge ${badge}">${log.estado}</span></td>
              <td>${log.observacion ? log.observacion : '<span class="log-muted">-</span>'}</td>
              <td>${log.numFirmas ?? 0} / ${log.numFirmasRechazo ?? 0}</td>
              <td>${badgeFinal}</td>
              <td>${log.ip ?? '-'}</td>
              <td>${log.fecha}</td>
            </tr>
          `;
        });

        tabAprobacion += `</tbody></table>`;
      } else {
        tabAprobacion = `<div class="log-empty">Sin aprobaciones o rechazos registrados.</div>`;
      }

      const html = `
        <div class="token-tabs">
          <button type="button" class="token-tab active" data-tab="comite_${id}">
            <i class="fas fa-users"></i> Comité <span class="token-tab-count">${tokens.length}</span>
          </button>
          <button type="button" class="token-tab" data-tab="intentos_${id}">
            <i class="fas fa-history"></i> Intentos <span class="token-tab-count">${logs.length}</span>
          </button>
          <button type="button" class="token-tab" data-tab="aprobacion_${id}">
            <i class="fas fa-clipboard-check"></i> Aprobaciones <span class="token-tab-count">${logsAprobacion.length}</span>
          </button>
        </div>
        <div class="token-tab-panel active" data-panel="comite_${id}">${tabComite}</div>
        <div class="token-tab-panel" data-panel="intentos_${id}">${tabIntentos}</div>
        <div class="token-tab-panel" data-panel="aprobacion_${id}">${tabAprobacion}</div>
      `;

      contenedor.html(html);

      contenedor.find(".token-tab").on("click", function () {
        const tab = $(this).data("tab");
        contenedor.find(".token-tab").removeClass("active");
        contenedor.find(".token-tab-panel").removeClass("active");
        $(this).addClass("active");
        contenedor.find(`.token-tab-panel[data-panel="${tab}"]`).addClass("active");
      });
    } catch (error) {
      console.error(error);
      contenedor.html(`
        <div class="alert alert-danger mt-2">
          Ocurrió un error al obtener la información.
        </div>
      `);
      botonLiberar.prop("disabled", false);
    }
  }, "json") // ✅ fuerza el tipo de dato a JSON
  .fail(() => {
    contenedor.html(`
      <div class="alert alert-danger mt-2">
        Error de conexión con el servidor.
      </div>
    `);
    botonLiberar.prop("disabled", false);
  });
}
</script>

