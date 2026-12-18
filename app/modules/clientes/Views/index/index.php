<style>
    #resp {
        font-size: 18px;
    }
</style>
  <div class="login-header">
    <img src="/images/logopequenio.png">
  </div>
  <div class="login-caja">
    <div class="login-content">
      <!--<script src="https://www.google.com/recaptcha/api.js" async defer></script>-->
      <form  method="POST" id="formulario">
        <div class="row">
          <div class="col-12">
            <h2>
              <span>REGISTRO DE PROVEEDORES Y CONTRATISTAS</span>
            </h2>
          </div>
          <div class="col-12">
            <div class="mb-3 mt-4">
              <label class="control-label sr-only">Correo</label>
              <div class="input-group">
                <input type="email" class="form-control login-input" id="user" name="user" placeholder="Correo" required>
                <div class="help-block with-errors"></div>
              </div>
            </div>
            <div class="mb-3">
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
          <div class="text-center"><a class="btn btn-azul-login" id="btn-ingresar">Entrar</a></div>
        </div>
      </form>
    </div>
    <div class="login-image">
      <img src="/skins/oficina/images/ImagenOfVirtual.png" alt="">
    </div>
  </div>

  <div class="login-derechos">
    &copy; <?php echo date('Y') ?> Todos los derechos reservados | Diseñado por <a href="https://omegasolucionesweb.com" target="_blank" class="text-decoration-none">OMEGA SOLUCIONES WEB</a>
    <br>
    info@omegawebsystems.com - 310 6671747 - 310 668 6780
  </div>

  <script>

  //6LfJogIbAAAAABtjdeo2VOaLElx5FZ_1qH59ZtCZ
  //6LfJogIbAAAAAPEj2K7MA99N2iOEuYgs38ayVYx

    $('#btn-ingresar').click(function(){
      var obj = document.getElementById('formulario');
      console.log("entro");
        var url = "/cliente/login";
        $.ajax({
            type: "POST",
            url: url,
            data: $("#formulario").serialize(),
            success: function(data)
            {
              console.log(data.error);
              $('#resp').html(data.mensaje);
              if(data.error == false){
                location.href = '/cliente/index/validar';
              }
            }
        });
      
    });
  </script>