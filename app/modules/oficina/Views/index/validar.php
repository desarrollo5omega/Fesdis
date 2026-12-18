<div class="container-fluid body-index">
    <div class="row g-0">
        <div class="col-lg-10 mx-auto">

            <img src="/images/logo_png.png" class="img-logo">

            <div class="linea-arriba-movil" style="display: none;">
                <div class="flechax"></div>
                <div class="flechax-punta"></div>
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

            <div class="d-flex">
				<div class="contenido-interno">
                    <div class="cuadro cuadro-validar-custom">
                        <form class="form" id="form-verificar">
                        <div class="row">
                            <div class="col-12">
                            <span class="title-validar">Ingresa el código que fue enviado a tu correo</span>
                            <p class="description-validar">Apreciado(a) asociado(a) para ingresar, por tu seguridad es
                                necesario ingresar el código que fue enviado a tu correo <strong>
                                    <?php echo $this->email ?>
                                </strong>.
                            </p>
                            </div>
                            <div class="input-fields">
                                <input class="input-field" placeholder="" type="tel" maxlength="1" required>
                                <input class="input-field" placeholder="" type="tel" maxlength="1" required>
                                <input class="input-field" placeholder="" type="tel" maxlength="1" required>
                                <input class="input-field" placeholder="" type="tel" maxlength="1" required>
                                <input class="input-field" placeholder="" type="tel" maxlength="1" required>
                                <input class="input-field" placeholder="" type="tel" maxlength="1" required>
                            </div>
                            <div id="resp" class="p-1 ms-1 mb-2"></div>
                            <?php if ($this->error_login) { ?>
                                <div class="error_login"><?php echo $this->error_login; ?></div>
                            <?php } ?>
                            <input type="hidden" id="csrf" name="csrf" value="" />
                            <input type="hidden" name="email" value="">
                            <div class="d-flex" style="gap: 2vw">
                                    <input class="btn btn-custom verify w-100" type="submit" value="Verificar" id="btn-ingresar">
                                
                                    <button type="button" class="btn btn-custom verify w-100" id="vaciar-inputs">Limpiar</button>
                                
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

    $("#vaciar-inputs").click(function () {
        $(".input-field").val(""); // Establece el valor de todos los inputs con la clase "input-vaciar" en vacío
    });

    const formulario = document.getElementById('form-verificar');
    formulario.addEventListener('submit', async function (event) {
        event.preventDefault();
        const inputs = formulario.querySelectorAll('input');
        const codigo = inputs[0].value + inputs[1].value + inputs[2].value + inputs[3].value + inputs[4].value + inputs[5].value;
        const data = {
            codigo: codigo,
            id_usuario: <?php echo $_SESSION['kt_oficina_login_id']; ?>,
        }

        await fetch('/page/certificados/validarcodigo', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Error en la solicitud');
                }
                return response.json(); // Parseamos la respuesta como JSON
            })
            .then(res => {

                console.log(res);
                alertaSwal(res)
                if (!res.success) {
                    limpiarInput()
                }

            })
            .catch(error => {
                console.log('Error:', error); // Manejamos errores de red u otros errores
            });
    })

    function limpiarInput () {
        $(".input-field").val("")
    }

    function alertaSwal (res) {
        if (res.success) {
            Swal.fire({
                icon: 'success',
                title: res.titulo,
                text: res.msg,
                confirmButtonColor: "#269cd8",
                confirmButtonText: "Continuar",
            }).then((result) => {
                limpiarInput()
                //window.open("/page/certificados/getcertificado?certificado=" + res.certificado, '_blank');
                setTimeout(() => {
                    window.location.href = "/page/micuenta/codigovalido"; // Redirige a la página de inicio después de 3 segundos.
                }, 400);

            });
        } else {

            Swal.fire({
                icon: 'error',
                title: res.titulo,
                text: res.msg,
                confirmButtonColor: "#269cd8",
                confirmButtonText: "Continuar",

            })
        }
    }
    const inputs = document.querySelectorAll('.input-field');

    inputs.forEach((input, index) => {
        input.addEventListener('input', function () {
            if (this.value.length >= 1) {
                if (index < inputs.length - 1) {
                    inputs[index + 1].focus();
                } else {
                    // Enfoque en el primer campo si estás en el último
                    inputs[0].focus();
                }
            }
        });
        input.addEventListener('focus', function() {
            this.select();
        });
    });
</script>