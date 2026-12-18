<style>
    .panel-icons {
        margin: auto !important;
    }
</style>
   
   <!-- wrapper -->
    <div id="smooth-wrapper" class="mil-page-wrapper">

        <div id="swup-opm"></div>

        <!-- cursor -->
        <div class="mil-cursor-follower d-none"></div>
        <!-- cursor end -->

        <!-- preloader -->
        <div class="mil-preloader d-none">
            <div class="mil-preloader-animation">
                <div class="mil-pos-abs mil-animation-2">
                    <div class="mil-reveal-frame">
                        <p class="mil-reveal-box"></p>
                        <p class="mil-head1 mil-m1">Fesdis.com.co</p>
                    </div>
                </div>
            </div>
        </div>
        <!-- preloader end -->

        <!-- scroll progress -->
        <div class="mil-progress-track">
            <div class="mil-progress"></div>
        </div>
        <!-- scroll progress end -->

        <!-- page transition -->
        <div class="mil-transition-fade" id="swup">
            <div class="mil-transition-frame">

                <!-- content -->
                <div id="smooth-content" class="mil-content">

                    <!-- hero -->
                    <div class="mil-hero-3 mil-up" id="top">
                        <div class="mil-hero-main">
                            <div class="row contenido-vh g-0">
                                <div class="col-lg-8 col-6">
                                    <div class="one-content">
                                        <div class="">
                                            <img src="/images/logo_png.png" class="img-logo">
                                        </div>

                                        <?php 
                                        $index = 0; // índice lineal
                                        ?>

                                        <!-- Bloque de círculos -->
                                        <div class="list-circle">
                                            <?php foreach ($this->contenidos as $rescontenido): ?>
                                                <?php foreach ($rescontenido['hijos'] as $resbanner) { ?>
                                                    <div class="rounded-circle mb-2 <?php echo $index === 0 ? 'active' : ''; ?>" 
                                                        data-index="<?php echo $index; ?>">&nbsp;
                                                    </div>
                                                    <?php $index++; ?>
                                                <?php } ?>
                                            <?php endforeach ?>
                                        </div>
                                    
                                        <div class="mil-image-half">
                                            <div class="mil-image-frame">
                                                <div class="mil-scene-frame">
                                                    <div id="scene" class="mil-scene">
                                                        <div class="mil-image-wrap" data-depth="0.25">
                                                            <?php echo $this->slides; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <?php $_GET['kt_a'] = ""; include(APP_PATH."modules/page/Views/template/anglar1.php"); ?>
                                        
                                        <div class="custom-panel2 text-center">

                                            <div class="text-content-res">
                                                <div class="row content-list" id="panel-options">
                                                    <div class="btn-content col-12 mb-1">
                                                        <button class="btn btn-custom btn-lg d-flex align-items-center">
                                                            <i class="fa-regular fa-circle-check me-3"></i>
                                                            Vincúlate aquí
                                                        </button>
                                                    </div>
                                                    <div class="btn-content col-12 mb-1">
                                                        <button class="btn btn-custom btn-lg d-flex align-items-center">
                                                            <i class="fa-solid fa-credit-card me-3"></i>
                                                            Pagos PSE
                                                        </button>
                                                    </div>
                                                    <div class="btn-content col-12">
                                                        <button class="btn btn-custom btn-lg d-flex align-items-center">
                                                            <i class="fa-regular fa-comment-dots me-3"></i>
                                                            PQRS
                                                        </button>
                                                    </div>                     
                                                    
                                                </div>    
                                                <div class="d-flex justify-content-end">
                                                    
                                                    <div class="copy-info2">
                                                        <div class="text-info-copy d-flex justify-content-between">
                                                            <div class="info-text">
                                                                <span>&copy; Todos los derechos reservados FESDIS</span>
                                                                <div>
                                                                    <a href="#" class="text-decoration-none fw-bold text-primary">Aviso Legal</a>
                                                                    <span>-</span>
                                                                    <a href="#" class="text-decoration-none fw-bold text-primary">Política de privacidad</a>
                                                                </div>
                                                            </div>
                                                            <div class="social-icons">
                                                                <a class="icon-circle" href="https://web.whatsapp.com/send?phone=<?= htmlspecialchars($this->infopage->info_pagina_whatsapp) ?>" target="_blank">
                                                                    <i class="fa-brands fa-whatsapp"></i>
                                                                </a>
                                                                <a class="icon-circle" href="<?= htmlspecialchars($this->infopage->info_pagina_instagram) ?>" target="_blank">
                                                                    <i class="fa-brands fa-instagram"></i>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>                                   
                                            </div>

                                            <div class="flechay"></div>
                                            <div class="flechay-vertical"></div>
                                            <div class="flechay-punta"></div>
                                            
                                        </div>
                                    </div>

                                    
                                    
                                </div>
                                <div class="col-lg-4 col-6">
                                    <div class="custom-panel text-center" id="custom-panel">
                                    
                                        <?php $_GET['kt_m'] = ""; include(APP_PATH."modules/page/Views/template/anglar.php"); ?>

                                        <!-- Botones principales -->
                                        
                                        <div class="row content-list" id="panel-options">
                                            <div class="btn-content col-12 mb-3">
                                                <button class="btn btn-custom btn-lg d-flex align-items-center">
                                                    <i class="fa-regular fa-circle-check me-3"></i>
                                                    Vincúlate aquí
                                                </button>
                                            </div>
                                            <div class="btn-content col-12 mb-3">
                                                <button class="btn btn-custom btn-lg d-flex align-items-center">
                                                    <i class="fa-solid fa-credit-card me-3"></i>
                                                    Pagos PSE
                                                </button>
                                            </div>
                                            <div class="btn-content col-12 mb-4">
                                                <button class="btn btn-custom btn-lg d-flex align-items-center">
                                                    <i class="fa-regular fa-comment-dots me-3"></i>
                                                    PQRS
                                                </button>
                                            </div>
                                            <div class="col-12 text-end d-flex justify-content-end mb-3 d-none">
                                                <div style="width: 92%;">
                                                    <span class="text-content">
                                                        El Fondo de Empleados de la Secretaría Distrital de Integración Social FESDIS, es una entidad del Sector Solidario, fundada en 1988 bajo la razón social de Fondo de Empleados de Bienestar Social con la sigla FEDABS...
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="d-flex justify-content-end mb-5 d-none">
                                                <button class="btn btn-primary btn-sm btn-mas">ver más</button>
                                            </div>
                                        
                                        </div>

                                    </div>

                                    <!-- Línea decorativa con flecha -->
                                    <div class="d-flex justify-content-end" style="height: 280px;">
                                        <div class="flechax mb-3">
                                            <!-- Iconos superiores -->
                                            <div class="social-icons-interno me-3 mb-3 d-flex gap-1">
                                                <div class="icon-circle" id="open-menu2">
                                                    <i class="fa-solid fa-bars"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flechax-vertical"></div>
                                        <div class="flechax-punta"></div>
                                    </div>

                                    <div class="overlay-menu2" id="side-menu2">
                                        <div class="menu-header2 <?= ($_GET["kt_m"] == 1) ? 'active' : '' ?>">
                                            <span class="me-2">Menú</span>
                                            <i class="fa-solid fa-xmark" id="close-menu2"></i>
                                        </div>
                                        <ul class="menu-items2">
                                            <li><a href="/page/somos/" class="<?= ($_GET["kt_a"] == 17) ? 'active' : '' ?>">Nosotros</a></li>
                                            <li><a href="/page/ahorro/" class="<?= ($_GET["kt_a"] == 10) ? 'active' : '' ?>">Ahorro</a></li>
                                            <li><a href="/page/convenios/" class="<?= ($_GET["kt_a"] == 14) ? 'active' : '' ?>">Convenio</a></li>
                                            <li><a href="/page/credito/" class="<?= ($_GET["kt_a"] == 15) ? 'active' : '' ?>">Créditos</a></li>
                                            <li><a href="/page/calamidad/" class="<?= ($_GET["kt_a"] == 12) ? 'active' : '' ?>">Auxilios</a></li>
                                            <li><a href="/page/clasificados/" class="<?= ($_GET["kt_a"] == 21) ? 'active' : '' ?>">Clasificados</a></li>
                                            <li><a href="/page/galeria/" class="<?= ($_GET["kt_a"] == 22) ? 'active' : '' ?>">Galería</a></li>
                                            <li><a href="/page/equipo/" class="<?= ($_GET["kt_a"] == 9) ? 'active' : '' ?>">Nuestro equipo</a></li>
                                            <li><a href="/page/contacto/" class="<?= ($_GET["kt_a"] == 24) ? 'active' : '' ?>">Contáctanos</a></li>
                                        </ul>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- hero end -->

                </div>
                <!-- content -->

            </div>
        </div>
        <!-- page transition -->

    </div>
    <!-- wrapper end -->
