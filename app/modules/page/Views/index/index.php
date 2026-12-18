<div class="preloader">
  <h1 class="empresa">fesdis.com.co</h1>
</div>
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
                
                <div class="espacio-panel"></div>

                <div class="panel-icons">

                    <a href="/page/ahorro/">
                        <div class="item <?= ($_GET["kt_a"] == 10) ? 'active' : '' ?>">
                            <span class="icon"><i class="fa-regular fa-circle-check"></i></span>
                            <span class="text">Ahorros</span>
                        </div>
                    </a>
                    <a href="/page/convenios/">
                        <div class="item <?= ($_GET["kt_a"] == 14) ? 'active' : '' ?>">
                            <span class="icon"><i class="fa-regular fa-star"></i></span>
                            <span class="text">Convenios</span>
                        </div>
                    </a>
                    <a href="/page/credito/">
                        <div class="item <?= ($_GET["kt_a"] == 15) ? 'active' : '' ?>">
                            <span class="icon"><i class="fa-regular fa-credit-card"></i></span>
                            <span class="text">Créditos</span>
                        </div>
                    </a>
                    <a href="/page/calamidad/">
                        <div class="item <?= ($_GET["kt_a"] == 12) ? 'active' : '' ?>">
                            <span class="icon"><i class="fa-regular fa-thumbs-up"></i></span>
                            <span class="text">Auxilios</span>
                        </div>
                    </a>
                    <a href="/oficina" target="_blank">
                        <div class="item">
                            <span class="icon"><i class="fa-solid fa-display"></i></span>
                            <span class="text">Oficina Virtual</span>
                        </div>
                    </a>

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
                            <i class="fa-solid fa-headset"></i>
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

<!-- Modal -->
<div class="modal fade" id="modalPolla" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0 bg-transparent position-relative shadow-lg">

            <!-- Botón cerrar -->
            <button type="button"
                    class="btn-close btn-close-white custom-close"
                    data-bs-dismiss="modal"
                    aria-label="Close">
            </button>

            <!-- Imagen Banner -->
            <a href="https://mundial.fesdis.com.co/"
               target="_blank"
               class="text-decoration-none">

                <img src="images/polla3.jpg"
                     alt="Polla Mundialista FESDIS"
                     class="img-fluid rounded-4 shadow-lg banner-modal">
            </a>

        </div>
    </div>
</div>

<style>
    .banner-modal {
        border-radius: 24px;
        overflow: hidden;
        transition: transform 0.3s ease;
        cursor: pointer;
    }

    .banner-modal:hover {
        transform: scale(1.02);
    }

    .custom-close {
        position: absolute;
        top: -12px;
        right: -12px;
        z-index: 10;

        background-color: rgba(0,0,0,0.7);
        border-radius: 50%;

        width: 35px;
        height: 35px;

        opacity: 1;
        padding: 10px;

        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        transition: all 0.3s ease;
    }

    .custom-close:hover {
        background-color: rgba(0,0,0,0.9);
        transform: scale(1.08);
    }

    .modal-content {
        background: transparent !important;
    }

    .modal-backdrop.show {
        opacity: 0.75;
    }
</style>


<script>
    window.addEventListener('load', function () {
        const modal = new bootstrap.Modal(document.getElementById('modalPolla2'));
        modal.show();
    });
</script>

<script>
// JS para mostrar la web después de la animación
document.addEventListener('DOMContentLoaded', () => {
  const preloader = document.querySelector('.preloader');
  const contenido = document.querySelector('.contenido-web');

  // Duración del typing + extra (2s)
  setTimeout(() => {
    preloader.classList.add('oculto');
    contenido.classList.add('visible');
  }, 1500); // 2.5s
});

</script>