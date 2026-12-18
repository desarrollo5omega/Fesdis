
<div class="container-fluid body-index">
    <div class="row g-0">
        <div class="col-lg-10 mx-auto">

            <img src="/images/logo_png.png" class="img-logo">

            <div class="linea-arriba-movil" style="display: none;">
                <div class="flechax"></div>
                <div class="flechax-punta"></div>
            </div>
						
			<div class="d-flex">
				<div class="contenido-interno">
					<div class="cuadro">
                        <form  method="POST" id="formulario">
                        <div class="row">
                            <div class="col-12">
                            <span class="title">Bienvenidos a la <br> oficina virtual FESDIS</span>
                            </div>
                            <div class="col-12">
                            <div class="">
                                <label class="control-label sr-only">Correo</label>
                                <input type="email" class="form-control login-input" id="user" name="user" placeholder="Correo" required>
                            </div>
                            <div class="">
                                <div class="g-recaptcha" data-sitekey="6Lc83NsUAAAAAPBSiks_mvmnl0ou62gyAvjMkdSm"></div>

                                <script>
                                    function miFuncion(a) {
                                        var response = grecaptcha.getResponse();

                                        if(response.length == 0){
                                            alert("Captcha no verificado");
                                            return false;
                                            event.preventDefault();
                                        } else {
                                            return true;
                                        }
                                    }
                                </script>

                            </div>
                            </div>
                            <div id="resp" class="p-1 ms-1 mb-2"></div>
                            <?php if ($this->error_login) { ?>
                            <div class="error_login"><?php echo $this->error_login; ?></div>
                            <?php } ?>
                            <input type="hidden" id="csrf" name="csrf" value="" />
                            <input type="hidden" name="email" value="">
                            <div class="text-center">
                                <a class="btn btn-custom w-50" id="btn-ingresar">Entrar</a>
                            </div>
                        </div>
                        </form>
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
						<i class="fa-solid fa-house"></i>
						<span class="">Home</span>
					</a>
					<div class="icon-circle" id="open-menu-movil">
						<i class="fa-solid fa-bars"></i>
					</div>
				</div>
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

        <div class="custom-panel-home">
			<?php $_GET['kt_m'] = ""; include(APP_PATH."modules/page/Views/template/anglar.php"); ?>
        </div>
        
    </div>
</div>

<script>

    $('#btn-ingresar').click(function(){
      var obj = document.getElementById('formulario');
      console.log("entro");
        var url = "/oficina/login";
        $.ajax({
            type: "POST",
            url: url,
            data: $("#formulario").serialize(),
            success: function(data)
            {
              console.log(data.error);
              $('#resp').html(data.mensaje);
              if(data.error == false){
                location.href = '/oficina/index/validar';
              }
            }
        });
      
    });
</script>