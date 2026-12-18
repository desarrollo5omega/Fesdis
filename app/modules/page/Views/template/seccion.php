
<?php $selected = $contenedor->contenido_seccion; ?>
<?php $_GET["kt_m"] = 1; ?>
<div class="container-fluid body-interno">
	<div class="custom-pry-header-movil" style="display: none;">
		<div class="custom-pry-body-movil">
			<div class="row gx-0 gy-0 content-list2" id="panel-options">
				<div class="col-12 text-center">
					<?php if($contenedor->contenido_titulo_ver==1){ ?>
						<span class="titulo-principal"><?php echo $contenedor->contenido_titulo; ?></span>
					<?php } ?>
					<?php if($contenedor->contenido_descripcion){ ?>
						<div class="descripcion-seccion"><?php echo $contenedor->contenido_descripcion; ?></div>
					<?php } ?>
				</div>
				<div class="col-12 text-end content-list-container">
					<?php
						$opciones_movil = [];
						foreach ($rescontenido['hijos'] as $key => $rescolumna) {
							foreach ($rescolumna as $info) {
								if ($info->contenido_padre == $contenedor->contenido_id && $info->contenido_estado == 1) {
									$opciones_movil[] = (object)['key' => $key, 'titulo' => $info->contenido_titulo, 'id_btn' => $info->contenido_titulo . '_' . $contenedor->contenido_seccion . '_movil', 'contenido_id' => $info->contenido_id];
								}
							}
						}
						$primera_opcion = $opciones_movil[0] ?? null;
					?>
					<div class="select-menu-movil" id="selectMenuMovil">
						<div class="select-menu-dropdown" id="selectMenuDropdownMovil" role="listbox">
							<button type="button" class="select-menu-trigger" id="selectMenuTriggerMovil" aria-expanded="false" aria-haspopup="listbox" aria-label="Seleccionar sección">
								<span class="select-menu-label"><?= $primera_opcion ? htmlspecialchars(html_entity_decode($primera_opcion->titulo, ENT_QUOTES | ENT_HTML5, 'UTF-8'), ENT_QUOTES, 'UTF-8') : 'Seleccionar' ?></span>
								<span class="select-menu-arrow" aria-hidden="true"><i class="fa-solid fa-chevron-up"></i></span>
							</button>
							<div class="content-list-btn select-menu-options" id="scrollableContentMovil" hidden>
								<?php foreach ($opciones_movil as $opt): ?>
									<button type="button" id="<?= htmlspecialchars($opt->id_btn) ?>" class="select-menu-option btn btn-custom-seccion btn-lg boton-interactivo" data-id="<?= (int)$opt->key ?>" data-contenido-id="<?= $opt->contenido_id ?>">
										<?= htmlspecialchars(html_entity_decode($opt->titulo, ENT_QUOTES | ENT_HTML5, 'UTF-8'), ENT_QUOTES, 'UTF-8') ?>
									</button>
								<?php endforeach; ?>
							</div>
						</div>
					</div>

					<div id="scrollBtnWrapperMovil" class="text-center d-flex justify-content-center gap-2 d-none">
						<button id="scrollUpBtnMovil" class="btn-scroll d-none" title="Subir"><i class="fa-solid fa-chevron-up"></i></button>
						<button id="scrollDownBtnMovil" class="btn-scroll" title="Bajar"><i class="fa-solid fa-chevron-down"></i></button>
					</div>
				</div>
				
			</div>
		</div>
	</div>
    <div class="row g-0">
        <div class="col-lg-10 mx-auto">

            <img src="/images/logo_png.png" class="img-logo">
			
			<div class="linea-arriba-movil" style="display: none;">
                <div class="flechax"></div>
                <div class="flechax-punta"></div>
            </div>
			
			<div class="d-flex">
				<div class="espacio-panel-interno"></div>
				<div class="contenido-interno">
					<?php if($contenedor->contenido_imagen){ ?>
						<img src="/images/<?= $contenedor->contenido_imagen ?>" class="img-inicial-interna" alt="scene layer">
					<?php } ?>
					<?php if( $rescontenido['hijos'] ){ ?>
						<div class="row w-interno <?php if($contenedor->contenido_columna_alineacion == 2){ ?>justify-content-center <?php } else if($contenedor->contenido_columna_alineacion == 3){ ?> justify-content-end  <?php } else { ?> justify-content-start <?php } ?> <?php if($contenedor->contenido_columna_espacios == 2 || $contenedor->contenido_columna_espacios == 4  ){ ?> no-gutters <?php } ?>">

							<?php foreach ($rescontenido['hijos'] as $key => $rescolumna): ?>
								<div class="contenido-dinamico" id="contenido-<?= $key ?>">
									<?php $columna = $rescolumna['detalle']; ?>
									<div class="<?php echo $columna->contenido_columna; ?>">
										<?php if($columna->contenido_tipo == 5){ ?>
											<?php $contenido = $columna; ?>
											<?php if($columna->contenido_disenio == 1){ ?>
												<?php include(APP_PATH."modules/page/Views/template/disenio1.php"); ?>
											<?php } else if($columna->contenido_disenio == 2){ ?>
												<?php include(APP_PATH."modules/page/Views/template/disenio2.php"); ?>
											<?php } else if($columna->contenido_disenio == 3){ ?>
												<?php include(APP_PATH."modules/page/Views/template/disenio3.php"); ?>
											<?php } else if($columna->contenido_disenio == 4){ ?>
												<?php include(APP_PATH."modules/page/Views/template/disenio4.php"); ?>
											<?php } ?>
										<?php } else if($columna->contenido_tipo == 6){ ?>
											<?php $carrousel = $rescolumna['hijos'] ; ?>
											<?php if($columna->contenido_disenio == 1){ ?>
												<?php $disenio = APP_PATH."modules/page/Views/template/disenio1.php"; ?>
											<?php } else if($columna->contenido_disenio == 2){ ?>
												<?php $disenio = APP_PATH."modules/page/Views/template/disenio2.php"; ?>
											<?php } else if($columna->contenido_disenio == 3){ ?>
												<?php $disenio = APP_PATH."modules/page/Views/template/disenio3.php"; ?>
											<?php } else if($columna->contenido_disenio == 4){ ?>
												<?php $disenio = APP_PATH."modules/page/Views/template/disenio4.php"; ?>
											<?php } ?>
											<div class="<?php if($columna->contenido_columna_espacios == 1 || $columna->contenido_columna_espacios == 3  ){ ?>con-espacios<?php } ?>">
												<?php include(APP_PATH."modules/page/Views/template/carrousel.php"); ?>
											</div>
										<?php } else if($columna->contenido_tipo == 9){ ?>
											<?php $acordioncontent = $rescolumna['hijos'] ; ?>
											<?php include(APP_PATH."modules/page/Views/template/acordion.php"); ?>
										<?php } else if($columna->contenido_tipo == 7){ ?>
											<?php $acordioncontent = $rescolumna['hijos'] ; ?>
											<?php include(APP_PATH."modules/page/Views/template/lista.php"); ?>
										<?php } ?>
									</div>
								</div>
							<?php endforeach ?>
						</div>

						<?php
						$botones = [
							12 => 'Adquiere tu auxilio aquí',
							14 => 'Adquiere tu boleta aquí',
							16 => 'Ver más información acá',
							15 => 'Solicita aquí'
						];

						if (isset($botones[$contenedor->contenido_seccion])):
							$urlOficina = (!empty($_SESSION['kt_oficina_login_id']) && (int)$_SESSION['kt_oficina_login_id'] > 0) ? '/oficina/boleteria' : '/oficina';
							$estiloInicial = ($contenedor->contenido_seccion == 14) ? 'style="display: none !important;"' : '';
						?>
						<div class="d-flex justify-content-center" id="contenedor-boton-comprar" <?= $estiloInicial ?>>
							<a href="<?= $urlOficina ?>" id="btn-comprar-oficina" class="btn btn-primary btn-sm btn-comprar">
								<?= $botones[$contenedor->contenido_seccion] ?>
							</a>
						</div>
						<?php endif; ?>

					<?php } ?>
					<?php if($contenedor->contenido_vermas){ ?>
					<div class="d-flex justify-content-center my-5">
						<a class="btn btn-vermas" href="<?php echo $contenedor->contenido_enlace?>"><?php echo $contenedor->contenido_vermas?></a>
					</div>
					<?php } ?>
				</div>
			</div>

            <div class="d-flex panel-iconos-web">
                
                <div class="espacio-panel-interno"></div>
                
                <?php $_GET['kt_a'] = "";?>

                <div class="panel-icons panel-icons-interno">

                    <a href="/page/ahorro/">
                        <div class="item <?= ($selected == 10) ? 'active' : '' ?>">
                            <span class="icon"><i class="fa-regular fa-circle-check"></i></span>
                            <span class="text">Ahorros</span>
                        </div>
                    </a>
                    <a href="/page/convenios/">
                        <div class="item <?= ($selected == 14) ? 'active' : '' ?>">
                            <span class="icon"><i class="fa-regular fa-star"></i></span>
                            <span class="text">Convenios</span>
                        </div>
                    </a>
                    <a href="/page/credito/">
                        <div class="item <?= ($selected == 15) ? 'active' : '' ?>">
                            <span class="icon"><i class="fa-regular fa-credit-card"></i></span>
                            <span class="text">Créditos</span>
                        </div>
                    </a>
                    <a href="/page/calamidad/">
                        <div class="item <?= ($selected == 12) ? 'active' : '' ?>">
                            <span class="icon"><i class="fa-regular fa-thumbs-up"></i></span>
                            <span class="text">Auxilios</span>
                        </div>
                    </a>
                    <a href="/oficina">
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

					</a>
					<div class="icon-circle" id="open-menu-movil">
						<i class="fa-solid fa-bars"></i>
					</div>
				</div>
			</div>
		</div>

        <div class="custom-panel-interno">
            <div class="container-right">
				<div class="flechax"></div>
				<div class="flechax-vertical"></div>
				<div class="flechax-punta"></div>

					
				<!-- Iconos superiores -->
				<div class="social-icons-interno d-flex gap-custom-1">
					<a href="/page/index/" class="icon-home">
						<i class="fa-solid fa-house <?= ($_GET["kt_m"] == 1) ? '' : 'd-none' ?>"></i>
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

				<div class="content-list content-list-interno" id="panel-options">
					<div class="text-end cabecera-interna">
						<?php if($contenedor->contenido_titulo_ver==1){ ?>
							<span class="titulo-principal"><?php echo $contenedor->contenido_titulo; ?></span>
						<?php } ?>
						<?php if($contenedor->contenido_descripcion){ ?>
							<div class="descripcion-seccion"><?php echo $contenedor->contenido_descripcion; ?></div>
						<?php } ?>
					</div>
					<div class="text-end">
						<div class="content-list-btn" id="scrollableContent">
							<?php foreach ($rescontenido['hijos'] as $key => $rescolumna): ?>
								<?php foreach ($rescolumna as $info): ?>
									<?php if ($info->contenido_padre == $contenedor->contenido_id): ?>
										<?php if ($info->contenido_estado == 1): ?>
											<div class="btn-content d-flex align-items-center position-relative">
												<span class="flecha-activa" style="display: none;">
													<i class="fa-solid fa-angle-left"></i>
												</span>
												<button id="<?= $info->contenido_titulo ."_". $contenedor->contenido_seccion ?>" class="btn btn-interno btn-custom-seccion btn-lg boton-interactivo" data-id="<?= $key ?>" data-contenido-id="<?= $info->contenido_id ?>" data-main-menu="true">
													<?= $info->contenido_titulo ?>
												</button>
											</div>
										<?php endif; ?>
									<?php endif; ?>
								<?php endforeach; ?>
							<?php endforeach; ?>
						</div>

						<div id="scrollBtnWrapper" class="text-center d-flex justify-content-center gap-2 d-none">

							<button id="scrollUpBtn" class="btn-scroll d-none" title="Subir">
								<i class="fa-solid fa-chevron-up"></i>
							</button>
							<button id="scrollDownBtn" class="btn-scroll" title="Bajar">
								<i class="fa-solid fa-chevron-down"></i>
							</button>
						</div>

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
        </div>

		<div class="footer-copy-movil" style="display: none;">
            <div class="footer-text-movil">
                <span class="footer-copy-line">&copy; Todos los derechos reservados FESDIS - 2025</span><br>
                <span class="footer-legal-line">
                    <a href="#" class="text-decoration-none fw-bold">Aviso Legal</a>
                    <span> - </span>
                    <a href="#" class="text-decoration-none fw-bold">Política de privacidad</a>
                </span>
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
				<li><a href="/page/contacto/" class="<?= ($selected == 24) ? 'active' : '' ?>">Contáctanos</a></li>
				<li><a href="/page/normatividad/" class="<?= ($selected == 24) ? 'active' : '' ?>">Normatividad</a></li>
			</ul>
		</div>
        
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Botones de sección en desktop (panel lateral) y en responsive (panel móvil)
    const botonesDesktop = document.querySelectorAll('.custom-panel-interno .boton-interactivo[data-id]');
    const botonesMovil = document.querySelectorAll('.custom-pry-header-movil .boton-interactivo[data-id]');
    const botones = document.querySelectorAll('.boton-interactivo[data-id]');
    const parallax = document.querySelector('.img-inicial-interna');

    
	function activarBoton(boton, motivo) {
        if (!boton) return;
        motivo = motivo || 'click';
        const dataId = boton.getAttribute('data-id');

      
        botones.forEach(b => {
            b.classList.remove('active');
            const flecha = b.closest('.btn-content')?.querySelector('.flecha-activa');
            if (flecha) {
                flecha.classList.remove('visible');
                flecha.style.display = 'none';
            }
        });

        botones.forEach(b => {
            if (b.getAttribute('data-id') === dataId) {
                b.classList.add('active');
                const esMovil = b.closest('.custom-pry-header-movil');
                if (!esMovil) {
                    const flecha = b.closest('.btn-content')?.querySelector('.flecha-activa');
                    if (flecha) {
                        flecha.style.display = 'flex';
                        requestAnimationFrame(() => flecha.classList.add('visible'));
                    }
                }
            }
        });


        document.querySelectorAll('.contenido-dinamico').forEach(c => {
            c.classList.remove('visible', 'scroll-in');
        });
        const contenido = document.getElementById('contenido-' + dataId);
        if (contenido) {
            contenido.classList.add('visible');
            contenido.classList.remove('scroll-in');
            var c = contenido;
            setTimeout(function() {
                if (window.revealContenidoObserver) window.revealContenidoObserver.checkView(c);
            }, 80);
        }


        setTimeout(() => {
            controlarBotonCompra(dataId);
        }, 100);

        if (parallax) parallax.classList.add('d-none');
    }


    let idsPermitidos = [];
    
    function controlarBotonCompra(dataId) {
        const contenedorBoton = document.getElementById('contenedor-boton-comprar');
        if (!contenedorBoton) return;

        const seccionActual = <?= $contenedor->contenido_seccion ?>;
        if (seccionActual != 14) {
            contenedorBoton.style.cssText = 'display: flex !important;';
            return;
        }

        if (idsPermitidos.length === 0) {
            document.querySelectorAll('.boton-interactivo[data-contenido-id]').forEach(function(boton) {
                const titulo = boton.textContent.trim().toLowerCase();
                const esRecreacionDeporte = /recreaci[óo]n|deporte|deportiva/i.test(titulo);
                const esComidasRapidas = /comida|restaurante|gastronom[íi]a|alimentaci[óo]n|r[áa]pida/i.test(titulo);
                if (esRecreacionDeporte || esComidasRapidas) {
                    const contenidoId = boton.getAttribute('data-contenido-id');
                    if (contenidoId && !idsPermitidos.includes(contenidoId)) {
                        idsPermitidos.push(contenidoId);
                    }
                }
            });
        }

        const botonActivo = document.querySelector('.boton-interactivo.active');
        if (!botonActivo) {
            contenedorBoton.style.cssText = 'display: none !important;';
            return;
        }

        const contenidoId = botonActivo.getAttribute('data-contenido-id');
        if (!contenidoId) {
            contenedorBoton.style.cssText = 'display: none !important;';
            return;
        }

        if (idsPermitidos.includes(contenidoId)) {
            contenedorBoton.style.cssText = 'display: flex !important;';
        } else {
            contenedorBoton.style.cssText = 'display: none !important;';
        }
    }

    botones.forEach(boton => {
        boton.addEventListener('click', function (e) {
            e.preventDefault();
            activarBoton(this, 'click');
           
            if (this.closest('.select-menu-movil')) {
                const trigger = document.getElementById('selectMenuTriggerMovil');
                const label = trigger?.querySelector('.select-menu-label');
                if (label) label.textContent = this.textContent.trim();
                closeSelectMenuMovil();
            }
        });
    });


    const botonInicial = botonesDesktop.length > 0 ? botonesDesktop[0] : botones[0];
    if (botonInicial) {
        setTimeout(() => {
            activarBoton(botonInicial, 'carga-inicial');
            setTimeout(() => {
                if (!botonInicial.classList.contains('active')) {
                    activarBoton(botonInicial, 'reforzado');
                }

                const dataId = botonInicial.getAttribute('data-id');
                if (dataId) controlarBotonCompra(dataId);
            }, 400);
        }, 100);
    }

    // Revelar contenido dinámico al hacer scroll (aparece mientras se scrollea)
    (function() {
        function checkView(el) {
            if (!el || !el.classList.contains('visible')) return;
            var rect = el.getBoundingClientRect();
            var inView = rect.top < window.innerHeight && rect.bottom > 0;
            if (inView) el.classList.add('scroll-in');
        }
        var observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('scroll-in');
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
        document.querySelectorAll('.contenido-dinamico').forEach(function(el) {
            observer.observe(el);
        });
        document.querySelectorAll('.ahorro .row.w-interno.justify-content-center').forEach(function(el) {
            observer.observe(el);
        });
        window.revealContenidoObserver = {
            checkView: checkView
        };
    })();
});

// Menú select desplegable móvil: abrir/cerrar (opciones dentro del dropdown, trigger fijo arriba)
document.addEventListener('DOMContentLoaded', function () {
    const selectMovil = document.getElementById('selectMenuMovil');
    const triggerMovil = document.getElementById('selectMenuTriggerMovil');
    const optionsList = document.getElementById('scrollableContentMovil');
    if (!selectMovil || !triggerMovil || !optionsList) return;

    function openSelectMenuMovil() {
        optionsList.removeAttribute('hidden');
        triggerMovil.setAttribute('aria-expanded', 'true');
        selectMovil.setAttribute('aria-expanded', 'true');
    }
    function closeSelectMenuMovil() {
        optionsList.setAttribute('hidden', '');
        triggerMovil.setAttribute('aria-expanded', 'false');
        selectMovil.setAttribute('aria-expanded', 'false');
    }
    window.closeSelectMenuMovil = closeSelectMenuMovil;

    triggerMovil.addEventListener('click', function (e) {
        e.preventDefault();
        const isOpen = triggerMovil.getAttribute('aria-expanded') === 'true';
        if (isOpen) closeSelectMenuMovil();
        else openSelectMenuMovil();
    });

    document.addEventListener('click', function (e) {
        if (!selectMovil.contains(e.target)) closeSelectMenuMovil();
    });
});

document.addEventListener('DOMContentLoaded', function () {
	// Configurar scroll de botones en cada panel (desktop y móvil)
	function setupScrollPanel(panel) {
		if (!panel) return;
		const contenedor = panel.querySelector('#scrollableContent, #scrollableContentMovil');
		const scrollUpBtn = panel.querySelector('#scrollUpBtn');
		const scrollDownBtn = panel.querySelector('#scrollDownBtn');
		const btnWrapper = panel.querySelector('#scrollBtnWrapper');
		if (!contenedor || !btnWrapper) return;

		function checkScrollButtonsVisibility() {
			const needsScroll = contenedor.scrollHeight > contenedor.clientHeight;
			btnWrapper.classList.toggle('d-none', !needsScroll);
			toggleUpButton();
		}
		function toggleUpButton() {
			if (scrollUpBtn) scrollUpBtn.classList.toggle('d-none', contenedor.scrollTop <= 10);
		}
		scrollDownBtn?.addEventListener('click', () => {
			contenedor.scrollBy({ top: 60, behavior: 'smooth' });
			setTimeout(toggleUpButton, 300);
		});
		scrollUpBtn?.addEventListener('click', () => {
			contenedor.scrollBy({ top: -60, behavior: 'smooth' });
			setTimeout(toggleUpButton, 300);
		});
		contenedor.addEventListener('scroll', toggleUpButton);
		checkScrollButtonsVisibility();
	}







	const panelDesktop = document.querySelector('.custom-panel-interno');
	const panelMovil = document.querySelector('.custom-pry-header-movil');
	setupScrollPanel(panelDesktop);
	setupScrollPanel(panelMovil);

	window.addEventListener('resize', () => {
		setupScrollPanel(panelDesktop);
		setupScrollPanel(panelMovil);
	});



	// Guardar item seleccionado y reflejarlo en el boton de compra.
	const botonComprarOficina = document.getElementById('btn-comprar-oficina');
	function guardarEventoSeleccionado(item) {
		if (!item) return;
		let itemConId = item.matches('.list-group-item[data-id]') ? item : item.querySelector('.list-group-item[data-id]');
		if (!itemConId) {
			itemConId = item.closest('.list-group-item[data-id]');
		}
		if (!itemConId) return;
		let dataId = (itemConId.getAttribute('data-id') || '').trim();
		const limpio = dataId;
		if (!limpio) return;
		const eventoId = limpio.replace(/^contenido-/, '').trim();
		if (!eventoId) return;
		let tituloEvento = (itemConId.querySelector('.titulo-item')?.textContent || '').trim();
		if (!tituloEvento) {
			tituloEvento = (itemConId.querySelector('img[data-bs-title]')?.getAttribute('data-bs-title') || '').trim();
		}

		document.cookie = "value=" + encodeURIComponent(eventoId) + "; path=/; max-age=1800";
		if (tituloEvento) {
			document.cookie = "value_name=" + encodeURIComponent(tituloEvento) + "; path=/; max-age=1800";
		}

		if (botonComprarOficina && botonComprarOficina.getAttribute('href').indexOf('/oficina/boleteria') === 0) {
			let href = '/oficina/boleteria?evento=' + encodeURIComponent(eventoId);
			if (tituloEvento) {
				href += '&evento_nombre=' + encodeURIComponent(tituloEvento);
			}
			botonComprarOficina.setAttribute('href', href);
		}
	}

	document.addEventListener('click', function (e) {
		const item = e.target.closest('#contenedorLista .list-group-item[data-id], #contenedorLista .item');
		if (!item) return;
		guardarEventoSeleccionado(item);
	});

	const itemActivo = document.querySelector('#contenedorLista .list-group-item.active[data-id]');
	if (itemActivo) {
		guardarEventoSeleccionado(itemActivo);
	}










	
});
</script>

