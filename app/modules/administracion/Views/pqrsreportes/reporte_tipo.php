<style>
    .fondo3{
        background:#269CD9;
        color:#FFFFFF;
    }
    #myTable{
        background:#FFFFFF;
    }

    .sombra{
        -webkit-box-shadow: 2px 5px 5px 0px rgba(0,0,0,0.3);
        -moz-box-shadow: 2px 5px 5px 0px rgba(0,0,0,0.3);
        box-shadow: 2px 5px 5px 0px rgba(0,0,0,0.3);   
        
        border-bottom-left-radius:10px;
        border-bottom-right-radius:10px;
        padding:10px;
        background:#FFFFFF;
    } 
    
    .titulo_dash{
        background:#269CD9;
        color:#FFFFFF;
        padding: 5px 10px;
    }    
</style>

<h1 class="titulo-principal py-2"><i class="fas fa-chart-bar"></i> Reporte por tipo de PQRSF</h1>

<div class="container-fluid">

	<div class="content-dashboard">
		<form id="form1" name="form1" method="get" action="">
			<div class="row">
				<?php echo $this->getRoutPHP('modules/administracion/Views/pqrsreportes/filtro.php'); ?>
				<div class="col-2">
					<label class="form-label">&nbsp;</label>
					<label class="input-group me-2">
						<a href="/administracion/pqrs/exportar/?excel=1&fecha1=<?php echo $_GET['fecha1']; ?>&fecha2=<?php echo $_GET['fecha2']; ?>" target="_blank" class="btn w-100 btn-primary">Exportar</a>
					</label>
				</div>
			</div>
		</form>
	</div>

	<div class="content-dashboard">
		<div class="row">
			<div class="col-md-12 col-lg-6 ">
				<div class="card">
					<div class="card-title">
						<div class="title-auxilio p-2">Tipos PQRSF</div>
					</div>
					<div class="card-body">
						<div class="content-table mx-0 mb-4">
							<table class="table table-striped table-hover table-administrator" id="myTable">				
								<thead>
									<tr>
										<td>Tipos</td>
										<td>Cantidad</td>
										<td>Porcentaje</td>
									</tr>
								</thead>
								<tbody>
								<?php foreach($this->validaciones as $key => $value) { ?>
									<?php $i = $key; ?>
									<?php $titulo = $value; ?>
									<tr>
										<td><?php echo $titulo; ?></td>
										<td>
											<div align="center">
												<a href="/administracion/pqrs/exportar/?excel=1&fecha1=<?php echo $_GET['fecha1']; ?>&fecha2=<?php echo $_GET['fecha2']; ?>&tipo=<?php echo $i; ?>" target="_blank">
												<?php
													$calificaciones[$i]=html_entity_decode($titulo);
													$valores[$i]= $total = (int)$this->totales[$i];
													echo $total;
												?>
												</a>
											</div>
										</td>
										<td>
											<div align="right">
											<?php
												$porcentaje = number_format($total/$this->total_solicitudes*100,1);
												$total_porcentaje+=$porcentaje;
												echo $porcentaje."%";
												?></div>
											</td>
									</tr>
									<?php }?>
								</tbody>
								<tr>
									<td><div align="right"><strong>TOTAL</strong></div></td>
									<td><div align="center"><strong><?php echo $this->total_solicitudes; ?></strong></div></td>
									<td><div align="right">
										<?php
										if($total_porcentaje>100){
											$total_porcentaje=100;
										}
										echo $total_porcentaje; ?>%</div>
									</td>
					
								</tr>
							</table>
						</div>
					</div>
				</div>
			</div>
			<div class="col-md-12 col-lg-6">

				<script type="text/javascript" src="https://www.google.com/jsapi"></script>
				<script type="text/javascript">
				google.load("visualization", "1", {packages:["corechart"]});
				google.setOnLoadCallback(drawChart);
				function drawChart() {

					var data = google.visualization.arrayToDataTable([
					['Task', 'Hours per Day'],

					<?php foreach($this->validaciones as $key => $value) { ?>
					<?php $x=$key; ?>
					<?php if($valores[$x]>0){ ?>
					[
					'<?php echo $calificaciones[$x]; ?>',<?php echo $valores[$x]; ?>
					],
					<?php }?>
					<?php }//for?>

					]);

					var options = {
					title: '',
					colors: ['#4BC8E4','#95C45C','#F1371E','#FF9C2A']
					};

					var chart = new google.visualization.PieChart(document.getElementById('piechart'));

					chart.draw(data, options);
				}
				</script>

				<div class="card">
					<div class="title-auxilio p-2">Gráfica</div>
					<div id="piechart"></div>
				</div>
			</div>
		</div>
	</div>
</div>