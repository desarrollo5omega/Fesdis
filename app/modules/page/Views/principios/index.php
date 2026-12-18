<div class="principios">
<?php echo $this->principiosyvalores;?>
<div class="container">
<?php if($this->contenido_principios[0]->contenido_estado == 1){ ?>
  <div id="accordion">
 
     
      
      
                <div id="headingOne" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne" class="titulo-principios mb-3 text-center">
                <h2><?php echo $this->contenido_principios[0]->contenido_titulo; ?><i class="icono-principios fa fa-angle-up"></i></h2>
                </div>
              
     
      
      <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
      <hr> 
        <div class="row">
   
        <?php foreach ($this->principios as $key => $principio){ ?>
            <?php if( $principio->contenido_estado == 1){ ?>
              <div class="col-md-6">
              <div class="contenedor-principios my-5">
              <div class="img-principios">
              <img src="/images/<?php echo $principio->contenido_imagen; ?>" alt="">
              </div>
              <div class="titulo-principio">
              <h4><?php echo $principio->contenido_titulo; ?></h4>
              </div>
              <div class="descripcion-principios">
              <p><?php echo $principio->contenido_descripcion; ?></p>
              </div>
              </div>
              </div>
              <?php } ?>
            <?php } ?>
          </div>
   
        </div>
    </div>
    <?php } ?>
    <?php if($this->contenido_valores[0]->contenido_estado == 1){ ?>
    <div id="accordion2">
        
     
                <div id="headingTwo" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo" class="titulo-principios mb-3 text-center">
                <h2><?php echo $this->contenido_valores[0]->contenido_titulo; ?><i class="icono-principios fa fa-angle-down"></i></h2>
                </div>
              
        
       
        <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion2">
        <hr> 
        <div class="row">
     
        <?php foreach ($this->valores as $key => $valor){ ?>
          <?php if( $valor->contenido_estado == 1){ ?>
            <div class="col-md-6">
            <div class="contenedor-principios my-5">
            <div class="img-principios">
            <img src="/images/<?php echo $valor->contenido_imagen; ?>" alt="">
            </div>
            <div class="titulo-principio">
            <h4><?php echo $valor->contenido_titulo; ?></h4>
            </div>
            <div class="descripcion-principios">
            <p><?php echo $valor->contenido_descripcion; ?></p>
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
