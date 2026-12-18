<div class="container-right">
    <div class="flechax"></div>
    <div class="flechax-vertical"></div>
    <div class="flechax-punta"></div>

        
    <!-- Iconos superiores -->
    <div class="social-icons-interno d-flex gap-custom-1">
        <a href="/page/index/" class="icon-home">
            <i class="fa-solid fa-house <?= ($_GET["kt_m"] == 1) ? '' : 'd-none' ?>"></i>
            <span class="<?= ($_GET["kt_m"] == 1) ? '' : 'd-none' ?>">Home</span>
        </a>
        <a class="icon-circle" href="https://web.whatsapp.com/send?phone=<?= $this->infopage->info_pagina_whatsapp ?>" target="_blank">
            <i class="fa-brands fa-whatsapp"></i>
        </a>
        <a class="icon-circle" href="<?= $this->infopage->info_pagina_instagram ?>" target="_blank">
            <i class="fa-brands fa-instagram"></i>
        </a>
        <div class="icon-circle" id="open-menu">
            <i class="fa-solid fa-bars"></i>
        </div>
    </div>

    <div class="row content-list">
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
        <div class="btn-content col-12 d-none">
            <a href="https://fesdis.com.co/page/pqrs/" class="btn btn-home btn-custom btn-lg" target="_blank">
                <i class="fa-regular fa-comment-dots"></i>
                PQRS
            </a>
        </div>
    </div>
</div>

<div class="d-flex justify-content-end footer-info">
    <a href="#" class="text-decoration-none fw-bold text-primary">Aviso Legal</a>
    <span> - </span>
    <a href="#" class="text-decoration-none fw-bold text-primary">Política de privacidad</a>
</div>

<!-- Menú superpuesto que aparece donde está el botón -->
<div class="overlay-menu" id="side-menu">
    <div class="menu-header <?= ($_GET["kt_m"] == 1) ? 'active' : '' ?>">
        <span>Menú</span>
        <i class="fa-solid fa-xmark" id="close-menu"></i>
    </div>
    <ul class="menu-items">
        <li><a href="/page/somos/" class="<?= ($_GET["kt_a"] == 17) ? 'active' : '' ?>">Nosotros</a></li>
        <li><a href="/page/ahorro/" class="<?= ($_GET["kt_a"] == 10) ? 'active' : '' ?>">Ahorros</a></li>
        <li><a href="/page/convenios/" class="<?= ($_GET["kt_a"] == 14) ? 'active' : '' ?>">Convenios</a></li>
        <li><a href="/page/credito/" class="<?= ($_GET["kt_a"] == 15) ? 'active' : '' ?>">Créditos</a></li>
        <li><a href="/page/calamidad/" class="<?= ($_GET["kt_a"] == 12) ? 'active' : '' ?>">Auxilios</a></li>
        <li><a href="/page/clasificados/" class="<?= ($_GET["kt_a"] == 21) ? 'active' : '' ?>">Clasificados</a></li>
        <li><a href="/page/galeria/" class="<?= ($_GET["kt_a"] == 22) ? 'active' : '' ?>">Galería</a></li>
        <li><a href="/page/equipo/" class="<?= ($_GET["kt_a"] == 9) ? 'active' : '' ?>">Nuestro equipo</a></li>
        <li><a href="/page/contacto/" class="<?= ($_GET["kt_a"] == 23) ? 'active' : '' ?>">Contáctanos</a></li>
		<li><a href="/page/normatividad/" class="<?= ($_GET["kt_a"] == 24) ? 'active' : '' ?>">Normatividad</a></li>
    </ul>
</div>