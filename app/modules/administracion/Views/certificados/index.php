<h1 class="titulo-principal py-2"><i class="fas fa-file-invoice-dollar"></i> <?php echo $this->titlesection; ?></h1>
<div class="container-fluid">
	<form action="<?php echo $this->route; ?>" method="post">
        <div class="content-dashboard">
            <div class="row">
                <div class="col-3">
					<label class="form-label">Usuario</label>
	                <label class="input-group">
						<span class="input-group-text input-icono" ><i class="far fa-list-alt"></i></span>
	                    <select class="form-select" name="certificadoslog_user" id="certificadoslog_user">
	                        <option value="">Todas</option>
                            <?php foreach ($this->usuarios as $key => $valor): ?>
                            <option value="<?php echo $key; ?>" <?php if ($this->getObjectVariable($this->filters, 'certificadoslog_user') ==  $key) { echo "selected";} ?>>
                                <?php echo $valor->user_names; ?>
                            </option>
                            <?php endforeach ?>                        
	                    </select>
	               </label>
	            </div>
				<div class="col-3">
					<label class="form-label">Certificado</label>
	                <label class="input-group">
						<span class="input-group-text input-icono" ><i class="far fa-list-alt"></i></span>
	                    <select class="form-select" name="certificadoslog_certificado" id="certificadoslog_certificado">
	                        <option value="">Todas</option>
                            <?php foreach ($this->certificados as $key => $valor): ?>
                            <option value="<?php echo $key; ?>" <?php if ($this->getObjectVariable($this->filters, 'certificadoslog_certificado') ==  $key) { echo "selected";} ?>>
                                <?php echo $valor; ?>
                            </option>
                            <?php endforeach ?>                        
	                    </select>
	               </label>
	            </div>
                <div class="col-2 align-items-end">
                    <label class="form-label">&nbsp;</label>
					<label class="input-group">
                    	<button type="submit" class="btn w-100 btn-azul"> <i class="fas fa-filter"></i> Filtrar</button>
					</label>
                </div>
                <div class="col-2 align-items-end">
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
		<div class="row">
			<div class="col-12">
				<div class="row">
					<div class="col-6">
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
										<td>Usuario</td>
										<td>Certificado</td>
										<td>No. Documento</td>
										<td>Fecha</td>
									</tr>
								</thead>
								<tbody>
									<?php foreach($this->lists as $content){ ?>
									<?php $id =  $content->certificadoslog_id; ?>
										<tr>
											<td><?= $this->usuarios[$content->certificadoslog_user]->user_names;?></td>
											<td><?= $this->certificados[$content->certificadoslog_certificado]; ?></td>
											<td><?= $this->usuarios[$content->certificadoslog_user]->user_user;?></td>
											<td><?= $content->certificadoslog_fecha;?></td>
										</tr>
									<?php } ?>
								</tbody>
							</table>
						</div>
						<input type="hidden" id="csrf" value="<?php echo $this->csrf ?>"><input type="hidden" id="page-route" value="<?php echo $this->route; ?>/changepage">
					</div>
					<div class="col-6">
						<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
						<div class="card">
							<div class="title-auxilio p-2">Gráfica</div>
							<div class="card-body">
								<?php $mes = date("m"); ?>
								<div class="col">
									<label class="form-label">Filtro por Mes</label>
									<label class="input-group">
										<span class="input-group-text input-icono" ><i class="far fa-list-alt"></i></span>
										<select class="form-select" id="filto_mes" name="filto_mes" onchange="consulta();">
											<option value="" selected>Seleccione...</option>
											<option value="01" <?php if ($mes == "01") { echo "selected"; } ?> >Enero</option>
											<option value="02" <?php if ($mes == "02") { echo "selected"; } ?> >Febrero</option>
											<option value="03" <?php if ($mes == "03") { echo "selected"; } ?> >Marzo</option>
											<option value="04" <?php if ($mes == "04") { echo "selected"; } ?> >Abril</option>
											<option value="05" <?php if ($mes == "05") { echo "selected"; } ?> >Mayo</option>
											<option value="06" <?php if ($mes == "06") { echo "selected"; } ?> >Junio</option>
											<option value="07" <?php if ($mes == "07") { echo "selected"; } ?> >Julio</option>
											<option value="08" <?php if ($mes == "08") { echo "selected"; } ?> >Agosto</option>
											<option value="09" <?php if ($mes == "09") { echo "selected"; } ?> >Septiembre</option>
											<option value="10" <?php if ($mes == "10") { echo "selected"; } ?> >Octubre</option>
											<option value="11" <?php if ($mes == "11") { echo "selected"; } ?> >Noviembre</option>
											<option value="12" <?php if ($mes == "12") { echo "selected"; } ?> >Diciembre</option>
										</select>
									</label>
								</div>
								<canvas id="myChart" width="400" height="200"></canvas>
							</div>
						</div>

					</div>
				</div>
			</div>
			
		</div>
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

<script>
	function consulta() {
		var filto_mes = $("#filto_mes").val();
		var certificadoslog_user = $("#certificadoslog_user").val();
		var certificadoslog_certificado = $("#certificadoslog_certificado").val();

		$.post("/administracion/certificados/consultar", {
			"mes": filto_mes,
			"user": certificadoslog_user,
			"tipo": certificadoslog_certificado
		}, function(res) {

			// Procesar la respuesta para extraer los datos de interés
			let labels = [];
			let values = [];

			const monthNames = {
				"01": "Enero",
				"02": "Febrero",
				"03": "Marzo",
				"04": "Abril",
				"05": "Mayo",
				"06": "Junio",
				"07": "Julio",
				"08": "Agosto",
				"09": "Septiembre",
				"10": "Octubre",
				"11": "Noviembre",
				"12": "Diciembre"
			};

			res.arreglo.forEach(item => {
				if (item.nombre) {
					labels.push(item.nombre); // Usamos el nombre como etiqueta
				}
				if (item.valor !== undefined) {
					values.push(item.valor); // Usamos el valor como dato
				}
			});

			// Actualizar la gráfica
			actualizarGrafica(labels, values);
		});
	}

	// Función para actualizar la gráfica
	function actualizarGrafica(labels, values) {
		myChart.data.labels = labels;
		myChart.data.datasets[0].data = values;
		myChart.update();
	}

	const ctx = document.getElementById('myChart').getContext('2d');
	let myChart = new Chart(ctx, {
		type: 'bar',
		data: {
			labels: [], // Inicialmente vacío
			datasets: [{
				label: 'Certificados',
				data: [], // Inicialmente vacío
				backgroundColor: ['rgba(75, 192, 192, 0.2)','rgba(255, 99, 132, 0.2)','rgba(54, 162, 235, 0.2)'],
				borderColor: ['rgba(75, 192, 192, 0.2)','rgba(255, 99, 132, 0.2)','rgba(54, 162, 235, 0.2)'],
				borderWidth: 1
			}]
		},
		options: {
			scales: {
				y: {
					beginAtZero: true
				}
			}
		}
	});


	consulta();
</script>