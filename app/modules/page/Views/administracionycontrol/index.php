<div class="administracion">
<?php echo $this->administracion?>
  <div class="container">
                  <?php if($this->contenido_comite[0]->contenido_estado == 1){ ?>
        <div id="accordion3">
      
                <div  id="headingThree" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="true" aria-controls="collapseThree" class="titulo-principios mb-3 text-center">
                <h2><?php echo $this->contenido_comite[0]->contenido_titulo; ?><i class="icono-principios fa fa-angle-down"></i></h2>
                </div>
              
    
        <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordion3">
        <hr> 
        <div class="row">
        
        <?php foreach ($this->comites2 as $key => $comite2){ ?>
          <?php if( $comite2->contenido_estado == 1){ ?>
            <div class="col-md-12">
            <div class="contenedor-principios my-3">
            <?php if ($comite2->contenido_imagen!=null){ ?>
            <div class="img-principios">          
            <img src="/images/<?php echo $comite2->contenido_imagen; ?>" alt="">     
            </div>
            <?php } ?>
            <div class="titulo-principio">
            <h4><?php echo $comite2->contenido_titulo; ?></h4>
            </div>
            <div class="descripcion-principios">
            <p><?php echo $comite2->contenido_descripcion; ?></p>
            </div>
            </div>
            </div>
            <?php } ?>
            <?php } ?>
        </div>
        </div>
     </div>
     <?php } ?>
     
  <?php if($this->contenido_comites[0]->contenido_estado == 1){ ?>
     <div id="accordion">
      
                <div  id="headingOne" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne" class="titulo-principios mb-3 text-center">
                <h2><?php echo $this->contenido_comites[0]->contenido_titulo; ?><i class="icono-principios fa fa-angle-down"></i></h2>
                </div>
              
     <div id="collapseOne" class="collapse" aria-labelledby="headingOne" data-parent="#accordion">
      <hr>
        <div class="row">
        
        <?php foreach ($this->comites as $key => $comite){ ?>
          <?php if( $comite->contenido_estado == 1){ ?>
            <div class="col-md-6">
            <div class="contenedor-principios my-5">
            <?php if ($equipo->contenido_imagen!=null){ ?>
            <div class="img-principios">
            <img src="/images/<?php echo $comite->contenido_imagen; ?>" alt="">
            </div>
            <?php } ?>
    
            <div class="titulo-principio">
            <h4><?php echo $comite->contenido_titulo; ?></h4>
            </div>
            <div class="descripcion-principios">
            <p><?php echo $comite->contenido_descripcion; ?></p>
            </div>
            </div>
            </div>
            <?php } ?>
            <?php } ?>
            </div>
         </div>
        </div>
        <?php } ?>
       <?php if($this->contenido_equipos[0]->contenido_estado == 1){ ?>
        <div id="accordion2">
      
                <div  id="headingTwo" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo" class="titulo-principios mb-3 text-center">
                <h2><?php echo $this->contenido_equipos[0]->contenido_titulo; ?><i class="icono-principios fa fa-angle-down"></i></h2>
                </div>
              
    
        <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion2">
        <hr> 
        <div class="row">
        
        <?php foreach ($this->equipos as $key => $equipo){ ?>
          <?php if( $equipo->contenido_estado == 1){ ?>
            <div class="col-md-12">
            <div class="contenedor-principios my-3">
            <?php if ($equipo->contenido_imagen!=null){ ?>
            <div class="img-principios">          
            <img src="/images/<?php echo $equipo->contenido_imagen; ?>" alt="">     
            </div>
            <?php } ?>
            <div class="titulo-principio">
            <h4><?php echo $equipo->contenido_titulo; ?></h4>
            </div>
            <div class="descripcion-principios">
            <p><?php echo $equipo->contenido_descripcion; ?></p>
            </div>
            </div>
            </div>
            <?php } ?>
            <?php } ?>
        </div>
        </div>
     </div>
     <?php } ?>
     
     

     
     
    </div>          
</div>