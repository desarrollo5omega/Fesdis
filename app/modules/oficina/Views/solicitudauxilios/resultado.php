
<!-- N. de solicitud de Auxilios -->
<?php if ($this->tp == 1) { ?>
    <?php if ($this->res == 1) { ?> 
        <div class="container d-flex justify-content-center align-items-center mt-5 mb-5 hv-100">
            <div class="position-relative d-flex justify-content-center">
                <div class="icon-container">
                    <i class="fas fa-check fa-3x text-success"></i>
                </div>
                <div class="card card-succes text-center">
                    <div class="card-body">
                        <h3 class="card-title">Notificación Auxilios</h3>
                        <p class="card-text">Solicitud generada con éxito.</p>
                        <a href="/oficina/solicitudauxilios/" class="btn btn-success-card btn-succes mb-2">Finalizar</a>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
    <?php if ($this->res == 2) { ?> 
        <div class="container d-flex justify-content-center align-items-center mt-5 mb-5 hv-100">
            <div class="position-relative d-flex justify-content-center">
                <div class="icon-container">
                    <i class="fas fa-check fa-3x text-success"></i>
                </div>
                <div class="card card-succes text-center">
                    <div class="card-body">
                        <h3 class="card-title">Notificación Sistema FESDIS</h3>
                        <p class="card-text"><b>Advertencia:</b> Cualquier acción no legal puede ser perjudicial. Asegúrese de estar accediendo de manera correcta.</p>
                        <a href="/oficina/solicitudauxilios/" class="btn btn-success-card btn-succes mb-2">Finalizar</a>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
<?php } ?>


<!-- N. de solicitud de Ahorros -->
<?php if ($this->tp == 2) { ?>
    <?php if ($this->res == 1) { ?> 
        <div class="container d-flex justify-content-center align-items-center mt-5 mb-5 hv-100">
            <div class="position-relative d-flex justify-content-center">
                <div class="icon-container">
                    <i class="fas fa-check fa-3x text-success"></i>
                </div>
                <div class="card card-succes text-center">
                    <div class="card-body">
                        <h3 class="card-title">Notificación Ahorros</h3>
                        <p class="card-text">Solicitud generada con éxito.</p>
                        <a href="/oficina/ahorros" class="btn btn-success-card btn-succes mb-2">Finalizar</a>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
    <?php if ($this->res == 2) { ?> 
        <div class="container d-flex justify-content-center align-items-center mt-5 mb-5 hv-100">
            <div class="position-relative d-flex justify-content-center">
                <div class="icon-container">
                    <i class="fas fa-check fa-3x text-success"></i>
                </div>
                <div class="card card-succes text-center">
                    <div class="card-body">
                        <h3 class="card-title">Notificación Sistema FESDIS</h3>
                        <p class="card-text"><b>Advertencia:</b> Cualquier acción no legal puede ser perjudicial. Asegúrese de estar accediendo de manera correcta.</p>
                        <a href="/oficina/ahorros" class="btn btn-success-card btn-succes mb-2">Finalizar</a>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
    <?php if ($this->res == 3) { ?> 
        <div class="container d-flex justify-content-center align-items-center mt-5 mb-5 hv-100">
            <div class="position-relative d-flex justify-content-center">
                <div class="icon-container">
                    <i class="fas fa-check fa-3x text-success"></i>
                </div>
                <div class="card card-succes text-center">
                    <div class="card-body">
                        <h3 class="card-title">Notificación Ahorros</h3>
                        <p class="card-text">Solicitud generada con éxito.</p>
                        <a href="/oficina/retiro" class="btn btn-success-card btn-succes mb-2">Finalizar</a>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
<?php } ?>

<!-- PQRS -->
<?php if ($this->tp == 3) { ?>
    <?php if ($this->res == 1) { ?> 
        <div class="container d-flex justify-content-center align-items-center mt-5 mb-5 hv-100">
            <div class="position-relative d-flex justify-content-center">
                <div class="icon-container text-center mb-3">
                    <i class="fas fa-check fa-3x text-success"></i>
                </div>
                <div class="card card-succes text-center">
                    <div class="card-body">
                        <h3 class="card-title">Notificación Sistema PQRSF</h3>
                        <p class="card-text">
                            Tu solicitud con el<br>
                            consecutivo <b>N° <?php echo $this->id; ?></b> fue enviada.
                            <br><br>
                            Te daremos respuesta lo más pronto posible en un periodo no mayor a 15 días hábiles.
                        </p>
                        <a href="/oficina/retiro" class="btn btn-success-card btn-succes mb-2">Finalizar</a>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
<?php } ?>

<!-- Retiro -->
<?php if ($this->tp == 4) { ?>
    <?php if ($this->res == 2) { ?> 
        <div class="container d-flex justify-content-center align-items-center mt-5 mb-5 hv-100">
            <div class="position-relative d-flex justify-content-center">
                <div class="icon-container text-center mb-3">
                    <i class="fas fa-check fa-3x text-success"></i>
                </div>
                <div class="card card-succes text-center">
                    <div class="card-body">
                        <h3 class="card-title">Notificación retiro definitivo</h3>
                        <p class="card-text">
                            Tu solicitud con el fue enviada.
                            <br>
                            Te daremos respuesta lo más pronto posible en un periodo no mayor a 15 días hábiles.
                        </p>
                        <a href="/oficina/solretiro" class="btn btn-success-card btn-succes mb-2">Finalizar</a>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
<?php } ?>