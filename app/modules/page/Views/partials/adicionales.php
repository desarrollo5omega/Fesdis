<div class="adicionales">
  <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Iniciar Sesión</h5>
          <button type="button" class="close btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <script src="https://www.google.com/recaptcha/api.js" async defer></script>
          <form  method="POST" id="formulario">
            <div class="mb-3">
              <label for="exampleInputEmail1" class="form-label">Usuario</label>
              <input type="text" name="user"class="form-control" placeholder="Número de Documento" required>
            </div>
            <div class="mb-3 d-none">
              <label for="exampleInputPassword1"></label>
              <input type="hidden" name="email" value="">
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
            <div id="resp"  align="center"></div>
            <div class="text-center d-none"><a href="/page/index/olvido" class="olvido-contrasena">¿Haz olvidado tu contraseña?</a></div> </br>
            <div align=center><a id="btn-ingresar" style="color:#ffffff;" class="btn btn-primary">Ingresar</a></div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<script>

//6LfJogIbAAAAABtjdeo2VOaLElx5FZ_1qH59ZtCZ
//6LfJogIbAAAAAPEj2K7MA99N2iOEuYgs38ayVYx

  $('#btn-ingresar').click(function(){
    var obj = document.getElementById('formulario');
    if(miFuncion(obj)){

      console.log("entro");
        var url = "/page/login";
        $.ajax({
            type: "POST",
            url: url,
            data: $("#formulario").serialize(),
            success: function(data)
            {
            console.log(data);
              $('#resp').html(data.mensaje);
              if(data.error == false){
                <?php if(strpos($_SERVER['REQUEST_URI'],"/micuenta/login")==false and strpos($_SERVER['REQUEST_URI'],"/micuenta/validar")==false){ ?>
                location.reload();
                <?php }else{ ?>
                location = '/page/micuenta/validar';
                <?php } ?>
              }
            }
        });
    }
  });


</script>