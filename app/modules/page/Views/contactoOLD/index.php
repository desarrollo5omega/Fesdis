<?php if (isset($_GET['envio'])) { ?>
  <?php if (($_GET['envio']) == 2) { ?>
    <script>
      alert("mensaje no enviado");
    </script>
  <?php } ?>
<?php } ?>
<div class="contactenos">

  <div class="fondo-contacto">
    <div class="container">
      <div class="row">
        <div class="col-12 mt-5">
          <h2>Contacto</h2>
        </div>
        <div class="col-md-6 my-5">

          <form class="contacto" method="POST" action="/page/contacto/enviar" onsubmit="return miFuncion(this)">
            <div>

              <div class="mb-3">

                <input type="text" class="form-control contact" name="nombre" placeholder="Nombre" required>
              </div>
              <div class="mb-3 ">

                <input type="email" class="form-control contact" name="email" placeholder="Email" required>
              </div>

              <div style="display:none">
                <input type="text" name="correo" value="">
              </div>

              <div class="mb-3 ">

                <input type="text" class="form-control contact" name="asunto" placeholder="Asunto" required>
              </div>

              <input name="hash" type="hidden" value="<?php echo md5(date("Y-m-d") . "OMEGA"); ?>">

              <div class="mb-3 ">

                <textarea class="form-control contact" style="height:19rem; border-radius:1rem;padding:15px;font-size: 18px;" name="mensaje" rows="7" placeholder="mensaje" required></textarea>
              </div>
            </div>
            <script src='https://www.google.com/recaptcha/api.js'></script>
            <div class="g-recaptcha" data-sitekey="6Lc83NsUAAAAAPBSiks_mvmnl0ou62gyAvjMkdSm"></div>
            <input type="submit" value="Enviar" class="btn btn-vermas mt-3">
          </form>
        </div>

        <div class="col-md-6 contacto-redes my-5">
          <div class="descripcion-contacto">
            <div class="enlacered-cont">
              <div class="container-info">
                <div class="icon-cont"> <span class="red"><i class="fas fa-home"></i> </span></div> <label>
                  <p><?php echo $this->infopage->info_pagina_direccion_contacto; ?></p>
                </label>
              </div>
              <div class="container-info">
                <?php if ($this->infopage->info_pagina_telefono) { ?>
                  <?php $telefono = intval(preg_replace('/[^0-9]+/', '', $this->infopage->info_pagina_telefono), 10);  ?>
                  <div class="icon-cont"> <a class="red" href="tel:<?php echo $telefono; ?>" target="_blank">
                      <i class="fas fa-phone-alt icon-tel"></i> </a> </div><label>
                    <p><?php echo $this->infopage->info_pagina_telefono ?></p>
                  </label>

                <?php } ?>
              </div>
              <div class="container-info">
                <?php if ($this->infopage->info_pagina_whatsapp) { ?>
                  <?php $telefono = intval(preg_replace('/[^0-9]+/', '', $this->infopage->info_pagina_whatsapp), 10);  ?>
                  <div class="icon-cont"> <a class="red" href="tel:<?php echo $telefono; ?>" target="_blank">
                      <i class="fas fa-mobile-alt"></i> </a> </div><label>
                    <p><?php echo $this->infopage->info_pagina_whatsapp ?></p>
                  </label>

                <?php } ?>
              </div>
              <div class="container-info">
                <div class="icon-cont"> <span class="red"><i class="fas fa-envelope"></span></i></div><label>
                  <p><?php echo $this->infopage->info_pagina_correos_contacto; ?></p>
                </label>
              </div>
              <div>
                <div class="container-info">
                  <?php if ($this->infopage->info_pagina_informacion_contacto) { ?>
                    <div class="icon-cont"> <span class="red">
                        <i class="far fa-clock"></i> </span> </div><label><?php echo $this->infopage->info_pagina_informacion_contacto ?></label>

                  <?php } ?>
                </div>
              </div>

            </div>
          </div>
        </div>
        <div class="col-12">
          <iframe src="https://www.google.com/maps/embed?pb=!1m10!1m8!1m3!1d1071.9691596245657!2d-74.05989138650985!3d4.660739525369708!3m2!1i1024!2i768!4f13.1!5e0!3m2!1ses!2sco!4v1550589517407" width=100% height="350" frameborder="0" style="border:2px solid #76bc21; border-radius:25px" allowfullscreen></iframe>
        </div>
        <script async src="https://www.googletagmanager.com/gtag/js?id=UA-123186367-1"></script>
        <script>
          window.dataLayer = window.dataLayer || [];

          function gtag() {
            dataLayer.push(arguments);
          }
          gtag('js', new Date());

          gtag('config', 'UA-123186367-1');
        </script>
      </div>

    </div>
  </div>


  <script>
    function miFuncion(a) {
      var response = grecaptcha.getResponse();

      if (response.length == 0) {
        alert("Captcha no verificado");
        return false;
        event.preventDefault();
      } else {
        return true;
      }
    }
  </script>