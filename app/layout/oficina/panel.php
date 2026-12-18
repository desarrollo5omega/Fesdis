<!doctype html>
<html>

<head>
    <?php $infopageModel = new Page_Model_DbTable_Informacion();
    $infopage = $infopageModel->getById(1);
    ?>
    <meta charset="utf-8">
    <meta name=viewport content="width=device-width, initial-scale=1.0">
    <title>
        <?= $this->_titlepage ?>
    </title>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBWYVxdF4VwIPfmB65X2kMt342GbUXApwQ&sensor=true">
    </script>
    <link rel="stylesheet" href="/components/bootstrap/dist/css/bootstrap.min.css">
    <link href='https://fonts.googleapis.com/css?family=Arizonia' rel='stylesheet' type='text/css'>
    <link href='https://fonts.googleapis.com/css?family=Great+Vibes' rel='stylesheet' type='text/css'>
    <link href="https://fonts.googleapis.com/css2?family=Euphoria+Script&family=Homemade+Apple&family=Miss+Fajardose&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/components/bootstrap-datepicker/dist/css/bootstrap-datepicker3.standalone.min.css">
    <link rel="stylesheet" href="/components/bootstrap-fileinput/css/fileinput.css">
    <link rel="stylesheet" href="/components/Font-Awesome/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link href="/components/bootstrap-toggle/css/bootstrap-toggle.min.css" rel="stylesheet">
    <link href="/components/bootstrap-colorpicker/dist/css/bootstrap-colorpicker.css" rel="stylesheet">
    <style>
    :root {
    --azulOscuro: <?= $infopage->info_pagina_color ?? '#1f3d82' ?>;
    --morado: <?= $infopage->info_pagina_color1 ?? '#670081' ?>;
    --azul: <?= $infopage->info_pagina_color2 ?? '#0094ff' ?>;
    --moradoClaro: <?= $infopage->info_pagina_color3 ?? '#735ca3' ?>;
    --gris: <?= $infopage->info_pagina_color4 ?? '#666768' ?>;
    --degrade: <?= $infopage->info_pagina_color5 ?? 'linear-gradient(to right, #60db3e, #beea06)' ?>;
    }
    </style>
    <link rel="stylesheet" href="/skins/oficina/css/global.css?v=2.1">
    
    <script src="/components/jquery/dist/jquery.min.js"></script>
    <script src="/scripts/popper.min.js"></script>
    <script src="/components/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>
    <script src="/components/bootstrap-datepicker/dist/locales/bootstrap-datepicker.es.min.js"></script>
    <script src="/components/bootstrap-validator/dist/validator.min.js"></script>
    <script src="/components/bootstrap-fileinput/js/fileinput.min.js"></script>
    <script src="/components/bootstrap-fileinput/js/locales/es.js"></script>
    <script src="/components/tinymce/tinymce.min.js"></script>
    <script src="/components/bootstrap-colorpicker/dist/js/bootstrap-colorpicker.min.js"></script>
    <script src="/components/bootstrap-toggle/js/bootstrap-toggle.min.js"></script>
    <script src="/skins/oficina/js/main.js?v=2.1"></script>

    <!-- SweetAlert -->
	  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="body-panel">
  <div class="container-fluid">
    <div class="row g-0">
      <div class="col-lg-10 mx-auto">

        <img src="/images/logo_png.png" class="img-logo">

        <div class="linea-arriba-movil" style="display: none;">
            <div class="flechax"></div>
            <div class="flechax-punta"></div>
        </div>
        
        <!--<div class="d-flex" style="z-index: -100; position: absolute">-->
		<div class="d-flex">
          <div class="contenido-interno contenido-interno-home">
            <div class="row">
                <div class="col-lg-3 col-12">
                  <nav id="panel-botones">
                    <?= $this->_data['panel_botones']; ?>
                  </nav>
                </div>
                <div class="col-lg-9 col-12">
                  <article id="contenido_panel" class="col-12">
                    <section id="contenido_general">
                      <?= $this->_content ?>
                    </section>
                  </article>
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
    
    <div class="custom-panel-oficina">
			<div class="container-right">
        <div class="flechax"></div>
        <div class="flechax-vertical"></div>
        <div class="flechax-punta">
        </div>

              
        <!-- Iconos superiores -->
        <div class="social-icons-interno d-flex gap-custom-1">
          <a class="icon-circle" href="https://web.whatsapp.com/send?phone=<?= $this->infopage->info_pagina_whatsapp ?>" target="_blank">
              <i class="fa-brands fa-whatsapp"></i>
          </a>
          <a class="icon-circle" href="<?= $this->infopage->info_pagina_instagram ?>" target="_blank">
              <i class="fa-brands fa-instagram"></i>
          </a>
            <a href="/oficina/login/logout" class="enlace-salir icon-circle">
              <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
      </div>

      <div class="d-flex justify-content-end footer-info">
          <a href="#" class="text-decoration-none fw-bold text-primary">Aviso Legal</a>
          <span> - </span>
          <a href="#" class="text-decoration-none fw-bold text-primary">Política de privacidad</a>
      </div>
    </div>

    <div class="custom-panel-oficina-movil" style="display: none;">
      <div class="container-right">
              
        <!-- Iconos superiores -->
        <div class="social-icons-interno d-flex gap-custom-1">
          <div class="icon-circle" id="open-menu" style="display: none;">
              <i class="fa-solid fa-bars"></i>
          </div>
          <div class="icon-circle">
            <a href="/oficina/login/logout" class="enlace-salir">
              <i class="fas fa-sign-out-alt"></i>
            </a>
          </div>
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

  </div>

</body>

</html>