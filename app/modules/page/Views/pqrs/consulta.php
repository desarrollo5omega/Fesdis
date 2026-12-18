<div class="container-fluid body-index contenido-web">
    <div class="row g-0">
        <div class="col-lg-10 mx-auto">

            <img src="/images/logo_png.png" class="img-logo">

            <div class="linea-arriba-movil" style="display: none;">
                <div class="flechax"></div>
                <div class="flechax-punta"></div>
            </div>

            <?php 
            $index = 0; // índice lineal
            ?>

            <!-- Bloque de círculos -->
            <div class="d-flex">
                <div class="list-circle">
                    <?php if (!empty($this->contenidos)): ?>
                        <?php foreach ($this->contenidos as $rescontenido): ?>
                            <?php foreach ($rescontenido['hijos'] as $resbanner) { ?>
                                <div class="rounded-circle <?php echo $index === 0 ? 'active' : ''; ?>" 
                                    data-index="<?php echo $index; ?>">&nbsp;
                                </div>
                                <?php $index++; ?>
                            <?php } ?>
                        <?php endforeach ?>
                    <?php endif; ?>
                </div>
                <?php echo isset($this->slides) ? $this->slides : ''; ?>
            </div>

            <div class="d-flex">
                <div class="container-fluid body-interno pqrs-seccion-interno pqrs-consulta">
                    <div class="row g-0">
                        <div class="col-lg-10 mx-auto">
                            <div class="contenido-interno py-2">
                                <div class="container caja-contenido-simple">
                                    <h1 class="titulo-principal mb-3 mb-lg-4"><?php echo isset($this->titlesection) ? $this->titlesection : 'Consultar Solicitud PQRSF'; ?></h1>

<form id="formulario_consulta" method="post" action="" class="form-custom">
    <div class="row p-0 mx-0">
        <div class="col-12">
            <div class="row mx-0 p-0">
                <div class="col-lg-4 col-12 mb-3">
                    <div class="card detalles">
                        <div class="card-header d-flex align-items-center">
                            <i class="fas fa-search me-2"></i>
                            <span>Busca por:</span>
                        </div>
                        <div class="card-body">
                            <div class="row mx-0 p-0">
                                <div class="col-lg-12 mb-3">
                                    <label for="consecutivo" class="form-label">N° de radicado</label>
                                    <div class="input-group">
                                        <input type="number" value="<?php echo isset($this->consecutivo) ? htmlspecialchars($this->consecutivo) : ''; ?>" min="0" name="consecutivo" placeholder="Consecutivo de radicado" class="form-control">
                                    </div>
                                    <div class="help-block with-errors"></div>
                                </div>
                                <div class="col-lg-12 mb-3">
                                    <label for="documento" class="form-label">No de documento</label>
                                    <div class="input-group">
                                        <input type="text" value="<?php echo isset($this->documento) ? htmlspecialchars($this->documento) : ''; ?>" name="documento" placeholder="No de documentos" class="form-control">
                                    </div>
                                    <div class="help-block with-errors"></div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-guardar-form w-100 mt-3">CONSULTAR</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8 col-12">
                    <div class="card detalles">
                        <div class="card-header d-flex align-items-center">
                            <i class="fas fa-align-left me-2"></i>
                            <span>Detalle de la Solicitud</span>
                        </div>
                        <div class="card-body">
                            <div class="row mx-0 p-0">
                            <?php if(count($this->solicitudes) > 0){ ?>
                                <?php foreach($this->solicitudes as $pqrs){ ?>
                                    <div class="col-lg-6 col-12 mb-2">
                                        <strong>Documento: </strong>
                                        <span><?= $pqrs->pqr_documento; ?></span>
                                    </div>
                                    <div class="col-lg-6 col-12 mb-2">
                                        <strong>Nombre: </strong>
                                        <span><?= $pqrs->pqr_nombre; ?></span>
                                    </div>
                                    <div class="col-lg-6 col-12 mb-2">
                                        <strong>Dependencia: </strong>
                                        <span><?= $pqrs->pqr_dependencia; ?></span>
                                    </div>
                                    <div class="col-lg-6 col-12 mb-2">
                                        <strong>Correo: </strong>
                                        <span><?= $pqrs->pqr_correo; ?></span>
                                    </div>
                                    <div class="col-lg-6 col-12 mb-2">
                                        <strong>Celular: </strong>
                                        <span><?= $pqrs->pqr_telefono; ?></span>
                                    </div>
                                    <div class="col-lg-6 col-12 mb-2">
                                        <strong>Fecha solicitud: </strong>
                                        <span><?= $pqrs->pqr_fecha; ?></span>
                                    </div>
                                    <div class="col-lg-6 col-12 mb-2">
                                        <strong>Tipo: </strong>
                                        <span><?= $this->list_pqr_tipo[$pqrs->pqr_tipo]; ?></span>
                                    </div>
                                    <div class="col-lg-6 col-12 mb-2">
                                        <strong>Consecutivo: </strong>
                                        <span><?= $pqrs->pqr_id; ?></span>
                                    </div>
                                    <div class="col-12">
                                        <strong>Mensaje: </strong>
                                        <span class="justify-text"><?= $pqrs->pqr_mensaje; ?></span>
                                    </div>
                                    <div class="col-lg-6 col-12 mb-2 mb-3">
                                        <strong>Estado: </strong>
                                        <span><?= $this->list_pqr_estado[$pqrs->pqr_estado]; ?></span>
                                    </div>
                                    <?php if (!empty($pqrs->ultimo) && is_array($pqrs->ultimo)) { ?>
                                    <div class="col-12">
                                        <div class="text-center mb-4">
                                            <span class="subtitle">Trazado de la Solicitud</span>
                                        </div>
                                    </div>
                                    <?php foreach ($pqrs->ultimo as $valor_seguimiento) { ?>
                                        <?php if(isset($valor_seguimiento->seguimiento_enviar) && $valor_seguimiento->seguimiento_enviar == "1"){ ?>
                                            <div class="col-12 mb-3">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <div class="row mx-0 p-0">
                                                            <div class="col-lg-6 col-12">
                                                                <div>
                                                                    <strong>Fecha respuesta: </strong>
                                                                    <span><?= $valor_seguimiento->seguimiento_fecha_envio; ?></span>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-6 col-12 d-flex justify-content-end">
                                                                <div>
                                                                    <strong>Usuario / Área: </strong>
                                                                    <span><?= isset($this->list_pqr_quien[$valor_seguimiento->seguimiento_quien]) ? $this->list_pqr_quien[$valor_seguimiento->seguimiento_quien] : ''; ?></span>
                                                                </div>
                                                            </div>
                                                            <div class="col-12">
                                                                <div>
                                                                    <strong>Respuesta: </strong>
                                                                    <span><?= $valor_seguimiento->seguimiento_seguimiento; ?></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php } ?>
                                    <?php } ?>
                                    <?php } ?>
                                <?php }?>
                            <?php }else{ ?>
                                <?php if(!empty($_POST['documento']) || !empty($_POST['consecutivo'])){ ?>
                                    <div class="col-12 text-center mt-3 mb-3">
                                        <strong>Solicitud no encontrada</strong><br>
                                        <span>Por favor revise el No. de radicado o No. de Documento e intente nuevamente.</span>
                                    </div>
                                <?php } ?>
                            <?php }?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="arrow flecha-y">
                <div class="flechay-punta"></div>
                <div class="flechay-vertical"></div>
                <div class="flechay"></div>
            </div>

            <div class="linea-abajo-movil" style="display: none;">
                <div class="flechay"></div>
                <div class="flechay-punta"></div>
            </div>

            <span class="footer-copy">&copy; Todos los derechos reservados FESDIS - 2025</span>
        </div>
		
		<div class="custom-panel-interno-movil" style="display: none;">
			<div class="container-right">
				<div class="social-icons-interno d-flex gap-custom-1">
					<a href="/page/index/" class="icon-home">
						<i class="fa-solid fa-house <?= ($_GET["kt_m"] == 1) ? '' : 'd-none' ?>"></i>
						<span class="<?= ($_GET["kt_m"] == 1) ? '' : 'd-none' ?>">Home</span>
					</a>
					<div class="icon-circle" id="open-menu-movil">
						<i class="fa-solid fa-bars"></i>
					</div>
				</div>
			</div>
		</div>

        <div class="custom-panel-movil" style="display: none;">
            <div class="row content-list g-0 g-lg-3">
				<div class="btn-content col-12">
					<a href="https://www.fesdis.com.co/oficina" class="btn btn-home btn-custom btn-lg" target="_blank">
						<i class="fa-solid fa-display"></i>
						Oficina Virtual
					</a>
				</div>
                <div class="btn-content col-12">
                    <a href="https://www.fesdis.com.co/page/afiliacion" class="btn btn-home btn-custom btn-lg" target="_blank">
                        <i class="fa-regular fa-circle-check"></i>
                        Vincúlate aquí
                    </a>
                </div>
                <div class="btn-content col-12">
                    <a href="https://www.zonapagos.com/t_fesdisbas/pagos.asp" class="btn btn-home btn-custom btn-lg" target="_blank">
                        <i class="fa-solid fa-credit-card"></i>
                        Pagos PSE
                    </a>
                </div>
                <div class="btn-content col-12">
                    <a href="https://www.fesdis.com.co/page/pqrs/" class="btn btn-home btn-custom btn-lg" target="_blank">
                        <i class="fa-solid fa-credit-card"></i>
                        PQRSF
                    </a>
                </div>
            </div>
        </div>

        <div class="footer-copy-movil" style="display: none;">
            <div class="footer-text-movil">
                <span>&copy; Todos los derechos reservados FESDIS</span>
                <a href="#" class="text-decoration-none fw-bold text-primary">Aviso Legal</a>
                <span> - </span>
                <a href="#" class="text-decoration-none fw-bold text-primary">Política de privacidad</a>
            </div>
            <div class="social-icons-interno-footer d-flex gap-custom-1">
                <a class="icon-circle" href="https://web.whatsapp.com/send?phone=<?= isset($this->infopage->info_pagina_whatsapp) ? $this->infopage->info_pagina_whatsapp : '' ?>" target="_blank">
                    <i class="fa-brands fa-whatsapp"></i>
                </a>
                <a class="icon-circle" href="<?= isset($this->infopage->info_pagina_instagram) ? $this->infopage->info_pagina_instagram : '#' ?>" target="_blank">
                    <i class="fa-brands fa-instagram"></i>
                </a>
            </div>
        </div>
		
		<div class="overlay-menu" id="side-menu-movil">
			<div class="menu-header <?= (isset($_GET["kt_m"]) && $_GET["kt_m"] == 1) ? 'active' : '' ?>">
				<span>Menú</span>
				<i class="fa-solid fa-xmark" id="close-menu-movil"></i>
			</div>
			<ul class="menu-items">
				<li><a href="/page/somos/" class="<?= (isset($selected) && $selected == 17) ? 'active' : '' ?>">Nosotros</a></li>
				<li><a href="/page/ahorro/" class="<?= (isset($selected) && $selected == 10) ? 'active' : '' ?>">Ahorros</a></li>
				<li><a href="/page/convenios/" class="<?= (isset($selected) && $selected == 14) ? 'active' : '' ?>">Convenios</a></li>
				<li><a href="/page/credito/" class="<?= (isset($selected) && $selected == 15) ? 'active' : '' ?>">Créditos</a></li>
				<li><a href="/page/calamidad/" class="<?= (isset($selected) && $selected == 12) ? 'active' : '' ?>">Auxilios</a></li>
				<li><a href="/page/clasificados/" class="<?= (isset($selected) && $selected == 21) ? 'active' : '' ?>">Clasificados</a></li>
				<li><a href="/page/galeria/" class="<?= (isset($selected) && $selected == 22) ? 'active' : '' ?>">Galería</a></li>
				<li><a href="/page/equipo/" class="<?= (isset($selected) && $selected == 9) ? 'active' : '' ?>">Nuestro equipo</a></li>
				<li><a href="/page/contacto/" class="<?= (isset($selected) && $selected == 23) ? 'active' : '' ?>">Contáctanos</a></li>
				<li><a href="/page/normatividad/" class="<?= (isset($selected) && $selected == 24) ? 'active' : '' ?>">Normatividad</a></li>
			</ul>
		</div>

        <div class="custom-panel-home">
            <?php $_GET['kt_m'] = ""; include(APP_PATH."modules/page/Views/template/anglar.php"); ?>
        </div>
        
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const preloader = document.querySelector('.preloader');
  const contenido = document.querySelector('.contenido-web');
  const delay = preloader ? 1500 : 0;
  setTimeout(() => {
    if (preloader) preloader.classList.add('oculto');
    if (contenido) contenido.classList.add('visible');
  }, delay);
});
</script>
