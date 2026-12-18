<div class="caja-solauxilios">
    <div class="container">
        <h3 class="text-center color-verde" style="margin: 50px 0px; font-weight: 600">SOLICITUD DE AUXILIOS</h3>
        <?php if ($_SESSION['kt_login_id'] > 0) { ?>
        <div align="right" class="mt-4 mb-4"><a href="/page/login/logout" class="enlace-salir mt-4 mb-4">Cerrar sesión <i class="fas fa-sign-out-alt"></i></a></i></div>
        
         <?php if ($this->error_olvido && $this->res ==1) { ?>
                    <div class="alert alert-success w-100" role="alert">
                        <?php echo $this->error_olvido; ?>
                    </div>
        <?php } ?>
         <?php if ($this->error_olvido && $this->res ==2) { ?>
                    <div class="alert alert-danger w-100" role="alert">
                        <?php echo $this->error_olvido; ?>
                    </div>
        <?php } ?>
                
        <form action="/page/solicitudauxilios/enviar" enctype="multipart/form-data" method="POST">
            <div class="row">
                <div class="col-md-6 input-sol">
                    <label for="aux_nombres" class="form-label">Nombres y Apellidos</label>
                    <input disabled type="text" class="form-control" id="aux_nombres" value="<?php echo $this->buscar->user_names . " " . $this->buscar->user_lastnames; ?>" required>
                    <input type="hidden" name="aux_nombres" value="<?php echo $this->buscar->user_names . " " . $this->buscar->user_lastnames; ?>">
                </div>

                <div class="col-md-6 input-sol">
                    <label for="aux_identificacion" class="form-label">Identificación</label>
                    <input disabled type="number" class="form-control" id="aux_identificacion" value="<?= $this->buscar->user_user; ?>" required>
                    <input type="hidden" name="aux_identificacion" value="<?= $this->buscar->user_user; ?>">
                </div>

                <div class="col-md-6 input-sol">
                    <label for="aux_celular" class="form-label">Celular</label>
                    <input type="text" class="form-control" id="aux_celular" name="aux_celular" value="<?= $this->buscar->user_celular; ?>" required>
                </div>

                <div class="col-md-6 input-sol">
                    <label for="aux_correoelectronico" class="form-label">Correo Electrónico</label>
                    <input type="email" class="form-control" id="aux_correoelectronico" name="aux_correoelectronico" value="<?= $this->buscar->user_email; ?>" required>
                </div>

                <div style="display:none">
                    <input type="text" name="email" value="">
                </div>

                <div class="col-md-12 input-sol" style="margin-bottom: 30px">
                    <label for="auxilio" class="form-label">Auxilio a solicitar</label>
                    <select class="form-select" id="auxilio" name="auxiliosolicitar" required>
                        <option value="" selected>Seleccione</option>
                        <?php foreach ($this->lista_auxilios as $value) { ?>
                            <option value="<?= $value->auxilio_id ?>"><?= $value->auxilio_nombre ?></option>
                        <?php } ?>
                    </select>
                </div>
                
                <input name="hash" type="hidden" value="<?php echo md5(date("Y-m-d")."OMEGA"); ?>" >

                <div class="row documentacion" style="display: none">
                    <div class="col-md-1 input-sol" id="">
                        <span class="color-verde">Requisitos</span>
                    </div>
                    <div class="col-md-11 input-sol" id="">
                        <span class="color-verde" id="requisitos"><span>
                    </div>

                    <div class="col-md-1 input-sol" id="">
                        <span class="color-verde">Plazo</span>
                    </div>
                    <div class="col-md-11 input-sol" id="">
                        <span class="color-verde" id="plazo"></span>
                    </div>

                    <div class="col-md-1 input-sol" id="">
                        <span class="color-verde"><b>Nota: </b></span>
                    </div>
                    <div class="col-md-11 input-sol" id="">
                        <span class="color-verde"><b id="nota"></b></span>
                    </div>
                    
                    <div class="col-12">
                        <div class="row" id="campos">

                        </div>
                    </div>
                    
                </div>

                <!--<div class="g-recaptcha col-md-12" data-sitekey="6Lc83NsUAAAAAPBSiks_mvmnl0ou62gyAvjMkdSm" style="display: flex; justify-content: center; margin-bottom: 25px"></div>
                    <div class="g-recaptcha" data-sitekey="" align="center"></div>
                </div>-->

                <div class="col-md-12 mb-3 mt-5">
                    <button type="submit" id="btn-solicitud" class="btn btn-solicitud">Solicitar</button>
                </div>

            </div>
        </form>
        <?php } else { ?>
            <div class="alert alert-primary mb-5" align="center" role="alert">
                Apreciado(a) asociado(a) para solicitar tu auxilio de solidaridad debes iniciar sesión ingresando <a style="cursor: pointer; color:#95C11F;" data-bs-toggle="modal" data-bs-target="#exampleModal">Aquí</a>.
            </div>
        <?php } ?>
    </div>
</div>


<style>

    .caja-solauxilios{
        margin-top: 215px;
    }

    .caja-solauxilios label{
        color: #0033a1;
    }

    .btn-solicitud {
        background-color: #8CC63F;
        color: #fff;
        font-weight: bold;
        font-size: 22px;
        padding: 10px 60px;
        border-radius: 25px;
        margin: 0 auto;
        display: flex;
        justify-content: center;
        margin-bottom: 25px;
    }

    .btn-solicitud:hover {
        color: #fff;
        background-color: #0071BC;
        transition: 0.5s;
    }

    .caja-solauxilios .input-sol{
        margin-bottom: 5px;
    }
    
    .documentacion-uno, .documentacion-dos, .documentacion-tres,
    .documentacion-cuatro,.documentacion-cinco,.documentacion-seis,
    .documentacion-siete,.documentacion-ocho{
        margin: 0px 1px;
        padding-bottom: 37px;
    }
</style>

<script>
$(function() {
    $("#auxilio").change(function() {
        var opc = $("#auxilio").val();

        $.post("/page/solicitudauxilios/getDetalles", {
            "id": opc
        }, function(res) {
            $("#requisitos").html(res.auxilio_requisitos);
            $("#plazo").text(res.auxilio_plazo);
            $("#nota").text(res.auxilio_observaciones);
            $("#auxiliosolicitar").val(res.auxilio_nombre);
        });

        $.post("/page/solicitudauxilios/getCampos", {
            "id": opc
        }, function(res) {
            var html = '';
            res.campos.forEach(function(element){
                html += '<div class="col-4 mt-4">';
                html += '<span class="color-verde">'+element.auxiliosdocs_nombre+'</span>';
                html += '</div>';
                html += '<div class="col-8 mt-4">';
                html += '<input type="file" name="docs[]" class="form-control file-document" required>';
                html += '<input type="hidden" name="files[]" class="form-control" value="'+element.auxiliosdocs_id+'">';
                html += '<div class="help-block with-errors"></div>';
                html += '</div>';
            });
            $("#campos").html(html);

            // Inicializar fileinput para los nuevos elementos
            $(".file-document").fileinput({
                maxFileSize: 20480,
                previewFileType: "image",
                browseLabel: "Examinar",
                browseClass: "btn  btn-cafe",
                allowedFileExtensions: ["pdf", "jpg", "jpeg", "gif", "png"],
                showUpload: false,
                showRemove: false,
                browseIcon: '<img src=\"/skins/page/images/corte2/Icono-Examinar.png\">',
                language: "es",
                dropZoneEnabled: false,
            });
        });
        
        $(".documentacion").show();
    });
});
</script>

<script>
    function miFuncion(a) {
        var response = grecaptcha.getResponse();

        if (response.length == 0) {
            alert("Captcha no verificado");
            return false;
            event.preventDefault();
        } else {
            alert("Tu mensaje ha sido recibido con éxito, pronto nos comunicaremos contigo");
            return true;
            
        }
    }
</script>