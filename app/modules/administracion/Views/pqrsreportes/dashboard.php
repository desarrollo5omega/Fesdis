<h1 class="titulo-principal py-2"><i class="fas fa-chart-bar"></i> <?php echo $this->titlesection; ?></h1>
<div class="container-fluid">
    <div class="content-dashboard">
        <div class="row mt-2">
            <div class="col-lg-3">
                <div class="caja alert alert-info text-center">
                    <div><i class="fas fa-chart-bar"></i> PQRSF Recibidas</div>
                    <hr class="hr_blanca">
                    <h1><?php echo (int)$this->totales['recibidas']; ?></h1>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="caja alert alert-success text-center">
                    <div><i class="fas fa-chart-bar"></i> PQRSF Atendidas</div>
                    <hr class="hr_blanca">
                    <h1><?php echo (int)$this->totales['atendidas']; ?></h1>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="caja alert alert-warning text-center">
                    <div><i class="fas fa-chart-bar"></i> PQRSF Sin Respuesta</div>
                    <hr class="hr_blanca">
                    <h1><?php echo (int)$this->totales['sin_respuesta']; ?></h1>
                    
                </div>
            </div>
            <div class="col-lg-3">
                <div class="caja alert alert-danger text-center">
                    <div><i class="fas fa-chart-bar"></i> PQRSF Pendientes</div>
                    <hr class="hr_blanca">
                    <h1><?php echo (int)$this->totales['pendientes']; ?></h1>
                </div>
            </div>        
            
        </div>
        
        <div class="row mt-4">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-title">
                        <div class="title-auxilio p-2">Semáforo</div>
                    </div>
                    <div class="card-body">                        
                        <div class="row">
                            <div class="col-lg-3 convenciones">
                                <div class="cuadrito" style="background:<?php echo $this->colores[1]; ?>"></div> 0-5 Días
                            </div>
                            <div class="col-lg-3 convenciones">
                                <div class="cuadrito" style="background:<?php echo $this->colores[2]; ?>"></div> 6-10 Días
                            </div>                
                            <div class="col-lg-3 convenciones">
                                <div class="cuadrito" style="background:<?php echo $this->colores[3]; ?>"></div> 11-15 Días
                            </div>
                            <div class="col-lg-3 convenciones">
                                <div class="cuadrito" style="background:<?php echo $this->colores[4]; ?>"></div> Más de 15 Días
                            </div>                
                            
                        </div>
                        
                        <div class="content-table mt-4 mx-0">
                            <table class=" table table-striped  table-hover table-administrator text-left">
                                <thead>
                                    <tr>
                                        <td>Consecutivo</td>
                                        <td>Nombre</td>
                                        <td>Correo</td>
                                        <td>Fecha radicado</td>
                                        <td>Dias sin respuesta</td>
                                    </tr>
                                </thead>
                                <tbody>           
                                    <?php foreach($this->listado as $value){ ?>
                                        <?php if($value->semaforo!=""){ ?>
                                        <tr>
                                            <td align="center"><a href="/administracion/pqrs/manage/?id=<?php echo $value->pqr_id;?>"><?php echo $value->pqr_id;?></a></td>
                                            <td><?php echo $value->pqr_nombre;?></td>
                                            <td><div style="word-wrap: break-word; max-width:100px"><?php echo $value->pqr_correo;?></div></td>
                                            <td><?php echo $value->pqr_fecha;?></td>
                                            <td align="center" style="background:<?php echo $this->colores[$value->semaforo]; ?>"><?php echo $value->dias;?></td>
                                        </tr>
                                        <?php } ?>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-title">
                        <div class="title-auxilio p-2">Gráfica PQRSF por Tipo</div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 col-lg-12 d-none">
                                <table width="100%" border="1" cellpadding="5" cellspacing="0" class="tablaGris2 tablesorter sombra" id="myTable">
                    
                                <thead>
                                <tr class="fondo3">
                                    <th><div align="left">Tipos</div></th>
                                    <th><div align="center">Cantidad</div></th>
                                    <th><div align="center">Porcentaje</div></td>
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
                            <div class="col-md-12 col-lg-12">
                                <script type="text/javascript" src="https://www.google.com/jsapi"></script>
                                <script type="text/javascript">
                                google.load("visualization", "1", {packages:["corechart"]});
                                google.setOnLoadCallback(drawChart);
                                function drawChart() {
                    
                                    var data = google.visualization.arrayToDataTable([
                                    ['Task', ''],
                    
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
                                    colors: ['#cff4fc'],
                                    legend: {position: 'none'}
                                    };
                    
                                    var chart = new google.visualization.ColumnChart(document.getElementById('piechart'));
                    
                                    chart.draw(data, options);
                                }
                                </script>
                    
                                <div id="piechart" class="" style="height:400px"></div>
                    
                            </div>
                        </div>
                    </div>
                </div>
            </div>        
        </div>
        <div class="row mb-5"></div>
    </div>
</div>