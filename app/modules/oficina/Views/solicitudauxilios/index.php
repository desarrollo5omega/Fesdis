<h1 class="titulo-principal py-2"><?php echo $this->titlesection; ?></h1>


        <form action="/oficina/solicitudauxilios/enviar" enctype="multipart/form-data" method="POST" class="form-custom">
            <div class="row mx-0 p-0">
                <div class="col-md-6 input-sol mb-3">
                    <label for="aux_nombres" class="form-label">Nombres y Apellidos</label>
                    <input readonly type="text" class="form-control fondo-disabled" id="aux_nombres" value="<?php echo $this->buscar->user_names . " " . $this->buscar->user_lastnames; ?>" required>
                    <input type="hidden" name="aux_nombres" value="<?php echo $this->buscar->user_names . " " . $this->buscar->user_lastnames; ?>">
                </div>

                <div class="col-md-6 input-sol mb-3">
                    <label for="aux_identificacion" class="form-label">Identificación</label>
                    <input readonly type="text" class="form-control fondo-disabled" id="aux_identificacion" value="<?= $this->buscar->user_user; ?>" required>
                    <input type="hidden" name="aux_identificacion" value="<?= $this->buscar->user_user; ?>">
                </div>

                <div class="col-md-6 input-sol mb-3">
                    <label for="aux_celular" class="form-label">Celular</label>
                    <input readonly type="text" class="form-control fondo-disabled" id="aux_celular" name="aux_celular" value="<?= $this->buscar->user_celular; ?>" required>
                </div>

                <div class="col-md-6 input-sol mb-3">
                    <label for="aux_correoelectronico" class="form-label">Correo Electrónico</label>
                    <input readonly type="email" class="form-control fondo-disabled" id="aux_correoelectronico" name="aux_correoelectronico" value="<?= $this->buscar->user_email; ?>" required>
                </div>

                <div style="display:none">
                    <input type="text" name="email" value="">
                </div>

                <div class="col-md-12 input-sol mb-3" style="margin-bottom: 30px">
                    <label for="auxilio" class="form-label">Auxilio a Solicitar</label>
                    <select class="form-select" id="auxilio" name="auxiliosolicitar" required>
                        <option value="" selected>Seleccione</option>
                        <?php foreach ($this->lista_auxilios as $value) { ?>
                            <option value="<?= $value->auxilio_id ?>"><?= $value->auxilio_nombre ?></option>
                        <?php } ?>
                    </select>
                </div>
                
                <input name="hash" type="hidden" value="<?php echo md5(date("Y-m-d")."OMEGA"); ?>" >

                <div class="row mx-0 p-0 documentacion" style="display: none">
                    <div class="col-md-2 input-sol" id="">
                        <span class="color-verde">Requisitos</span>
                    </div>
                    <div class="col-md-10 input-sol" id="">
                        <span class="color-verde" id="requisitos"><span>
                    </div>

                    <div class="col-md-2 input-sol" id="">
                        <span class="color-verde">Plazo</span>
                    </div>
                    <div class="col-md-10 input-sol" id="">
                        <span class="color-verde" id="plazo"></span>
                    </div>

                    <div class="col-md-2 input-sol" id="">
                        <span class="color-verde"><b>Nota: </b></span>
                    </div>
                    <div class="col-md-10 input-sol" id="">
                        <span class="color-verde"><b id="nota"></b></span>
                    </div>
                    
                    <div class="col-12">
                        <div class="row mx-0 p-0" id="campos">

                        </div>
                    </div>
                    
                </div>

                <!--<div class="g-recaptcha col-md-12" data-sitekey="6Lc83NsUAAAAAPBSiks_mvmnl0ou62gyAvjMkdSm" style="display: flex; justify-content: center; margin-bottom: 25px"></div>
                    <div class="g-recaptcha" data-sitekey="" align="center"></div>
                </div>-->
                
                <div class="botones-acciones text-center mb-3">
                    <?php if ($this->existe) { ?>
                        <div class="alert alert-danger mt-3" role="alert">
                            Tienes auxilios en estado pendiente, por lo cual no puedes radicar nuevas solicitudes.
                        </div>
                    <?php } ?>
                    <button class="btn btn-guardar btn-boleteria" type="submit" id="btnEnviar" <?php if ($this->existe) { echo 'disabled'; } ?>>Radicar auxilio</button>
                    <div id="mensajeEnviando" class="mt-3 d-none btn-guardar">
                        <span class="spinner-border spinner-border-sm"></span> Enviando...
                    </div>
                </div>
            </div>
        </form>

<style>    
    .documentacion-uno, .documentacion-dos, .documentacion-tres,
    .documentacion-cuatro,.documentacion-cinco,.documentacion-seis,
    .documentacion-siete,.documentacion-ocho{
        margin: 0px 1px;
        padding-bottom: 37px;
    }
    /* Estilo especial para el selector de documentos */
    .file-preview {
        width: 210px !important;
        float: right;
    }
    .file-caption-main {
        width: 100% !important;
        top: 0;
        position: absolute;
    }

    .file-preview .fileinput-remove {
        background: transparent;
        border: none;
        font-size: 20px;
    }

    .krajee-default.file-preview-frame .kv-file-content {
        width: 160px !important;
        height: 100px !important;
    }

    .krajee-default.file-preview-frame .kv-file-content embed {
        width: 160px !important;
        height: 100px !important;
    }

    .file-upload-indicator {
        display: none;
    }

    .krajee-default.file-preview-frame .file-thumbnail-footer {
        height: auto;
    }

    .file-actions {
        display: none;
    }
    /* Fin */
</style>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector(".form-custom");
    const btn = document.getElementById("btnEnviar");
    const mensaje = document.getElementById("mensajeEnviando");

    form.addEventListener("submit", function () {
        // Deshabilita el botón y oculta su texto
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Enviando...';

        // Muestra mensaje aparte si lo usas
        if (mensaje) mensaje.classList.remove("d-none");
    });
});

$(document).ready(function () {

    // 🔹 Función para obtener una cookie por nombre
    function getCookie(nombre) {
        const valor = `; ${document.cookie}`;
        const partes = valor.split(`; ${nombre}=`);
        if (partes.length === 2) return decodeURIComponent(partes.pop().split(';').shift());
    }

    // 🔹 Función para normalizar texto: minúsculas, sin tildes ni signos
    function normalizar(texto) {
        return texto.toLowerCase()
                    .normalize("NFD")
                    .replace(/[\u0300-\u036f]/g, "") // quitar tildes
                    .replace(/[^\w\s]/gi, '')        // quitar signos
                    .trim();
    }

    // 🔹 Ejecutar lógica cuando cambia el select
    $("#auxilio").change(function () {
        var opc = $("#auxilio").val();
        console.log("ID del auxilio seleccionado:", opc);

        if (!opc) return;

        // Primer POST: obtener detalles
        $.post("/page/solicitudauxilios/getDetalles", { id: opc }, function(res) {
            $("#requisitos").html(res.auxilio_requisitos);
            $("#plazo").text(res.auxilio_plazo);
            $("#nota").text(res.auxilio_observaciones);
            $("#auxiliosolicitar").val(res.auxilio_nombre);
        });

        // Segundo POST: obtener campos requeridos
        $.post("/page/solicitudauxilios/getCampos", { id: opc }, function(res) {
            var html = '';

            res.campos.forEach(function(element) {
                html += '<div class="col-7 mt-4 mb-lg-2 mb-1 mx-0 p-0">';
                html += '<span class="color-verde">' + element.auxiliosdocs_nombre + '</span>';
                html += '</div>';
                html += '<div class="col-5 mt-lg-4 mt-1 mb-5 mb-lg-2 mx-0 p-0">';
                html += '<input type="file" name="docs[]" class="form-control file-document" required>';
                html += '<input type="hidden" name="files[]" class="form-control" value="' + element.auxiliosdocs_id + '">';
                html += '<div class="help-block with-errors"></div>';
                html += '</div>';
            });

            html += '<div class="mb-4"></div>';
            $("#campos").html(html);

            // Inicializar fileinput
            $(".file-document").fileinput({
                maxFileSize: 20480,
                previewFileType: "image",
                browseLabel: "Examinar",
                browseClass: "btn btn-examinar",
                allowedFileExtensions: ["pdf", "jpg", "jpeg", "gif", "png"],
                showUpload: false,
                showRemove: false,
                browseIcon: '<i class="fas fa-folder-open icono-examinar"></i>',
                language: "es",
                dropZoneEnabled: false,
            });
        });

        $(".documentacion").show();
    });

    // 🔹 Al cargar la página: seleccionar opción automáticamente según cookie
    const cookieTexto = getCookie('value');

    if (cookieTexto) {
        const cookieNormalizada = normalizar(cookieTexto);
        console.log("Cookie encontrada:", cookieTexto);
        console.log("Buscando coincidencia...");

        let encontrado = false;

        $('#auxilio option').each(function () {
            const textoOpcion = $(this).text();
            const textoNormalizado = normalizar(textoOpcion);

            if (textoNormalizado.includes(cookieNormalizada) || cookieNormalizada.includes(textoNormalizado)) {
                $(this).prop('selected', true);
                $('#auxilio').trigger('change'); // activa tu lógica de carga
                encontrado = true;
                console.log("Coincidencia con:", textoOpcion);
                return false;
            }
        });

        if (!encontrado) {
            console.warn('No se encontró coincidencia para la cookie: ' + cookieTexto);
        }
    }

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