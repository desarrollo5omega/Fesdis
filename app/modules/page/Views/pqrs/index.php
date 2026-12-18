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
                    <?php foreach ($this->contenidos as $rescontenido): ?>
                        <?php foreach ($rescontenido['hijos'] as $resbanner) { ?>
                            <div class="rounded-circle <?php echo $index === 0 ? 'active' : ''; ?>" 
                                data-index="<?php echo $index; ?>">&nbsp;
                            </div>
                            <?php $index++; ?>
                        <?php } ?>
                    <?php endforeach ?>
                </div>
                <?php echo $this->slides; ?>
            </div>

            <div class="d-flex">
                
            <div class="container-fluid body-interno pqrs-seccion-interno">
    <div class="row g-0">
        <div class="col-lg-10 mx-auto">
            <div class="contenido-interno py-2 text-center">
                <div class="container caja-contenido-simple d-inline-block">
                    <h2 class="titulo-principal mb-3 mb-lg-4">pqrf</h2>
                    <div class="col-lg-12 mb-4">
                        <div class="alert alert-info" role="alert">
                            <strong>Sistema PQRSF</strong>
                            <div>El Sistema de Peticiones, Quejas, Reclamos y Sugerencias (PQRSF) es una herramienta que nos permite conocer las inquietudes y manifestaciones que tienen nuestros asociados para que tengamos la oportunidad de fortalecer nuestro servicio y seguir en el camino hacia la excelencia operativa.</div>
                        </div>
                    </div>
                    <div class="row g-3 g-lg-4 justify-content-center">
                        <div class="col-auto">
                            <a href="/page/pqrs/registro"><img src="/corte/BotonRadicar.png" alt="Radicar PQRSF" class="img-fluid" /></a>
                        </div>
                        <div class="col-auto">
                            <a href="/page/pqrs/consulta"><img src="/corte/BotonConsultar.png" alt="Consultar PQRSF" class="img-fluid" /></a>
                        </div>
                    </div>
                    <div class="mt-4 mb-3">
                        <a href="/corte/ACUERDO-004-REGLAMENTO-PQRSF-VS052024-O.F.pdf" target="_blank" class="text-decoration-none">Reglamento y condiciones del sistema PQRSF</a>
                    </div>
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
					
				<!-- Iconos superiores -->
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
                <a class="icon-circle" href="https://web.whatsapp.com/send?phone=<?= $this->infopage->info_pagina_whatsapp ?>" target="_blank">
                    <i class="fa-brands fa-whatsapp"></i>
                </a>
                <a class="icon-circle" href="<?= $this->infopage->info_pagina_instagram ?>" target="_blank">
                    <i class="fa-brands fa-instagram"></i>
                </a>
            </div>
        </div>
		
		<!-- Menú superpuesto que aparece donde está el botón -->
		<div class="overlay-menu" id="side-menu-movil">
			<div class="menu-header <?= ($_GET["kt_m"] == 1) ? 'active' : '' ?>">
				<span>Menú</span>
				<i class="fa-solid fa-xmark" id="close-menu-movil"></i>
			</div>
			<ul class="menu-items">
				<li><a href="/page/somos/" class="<?= ($selected == 17) ? 'active' : '' ?>">Nosotros</a></li>
				<li><a href="/page/ahorro/" class="<?= ($selected == 10) ? 'active' : '' ?>">Ahorros</a></li>
				<li><a href="/page/convenios/" class="<?= ($selected == 14) ? 'active' : '' ?>">Convenios</a></li>
				<li><a href="/page/credito/" class="<?= ($selected == 15) ? 'active' : '' ?>">Créditos</a></li>
				<li><a href="/page/calamidad/" class="<?= ($selected == 12) ? 'active' : '' ?>">Auxilios</a></li>
				<li><a href="/page/clasificados/" class="<?= ($selected == 21) ? 'active' : '' ?>">Clasificados</a></li>
				<li><a href="/page/galeria/" class="<?= ($selected == 22) ? 'active' : '' ?>">Galería</a></li>
				<li><a href="/page/equipo/" class="<?= ($selected == 9) ? 'active' : '' ?>">Nuestro equipo</a></li>
				<li><a href="/page/contacto/" class="<?= ($selected == 23) ? 'active' : '' ?>">Contáctanos</a></li>
				<li><a href="/page/normatividad/" class="<?= ($selected == 24) ? 'active' : '' ?>">Normatividad</a></li>
			</ul>
		</div>

        <div class="custom-panel-home">
            <?php $_GET['kt_m'] = ""; include(APP_PATH."modules/page/Views/template/anglar.php"); ?>
        </div>
        
    </div>
</div>

<script>
// JS para mostrar la web después de la animación (funciona con o sin preloader)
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
