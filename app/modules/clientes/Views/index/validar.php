<div class="login-header">
    <img src="/images/logopequenio.png">
</div>
<div class="login-caja">
    <div class="login-content ps-0 pe-0">
        <div class="row">
            <div class="col-12">
                <h2>
                    <span>VERIFICAR CÓDIGO</span>
                </h2>
            </div>
            <div class="col-12">
                <form class="form" id="form-verificar">
                    <div class="info">
                        <span class="title">Ingresa el código que fue enviado a tu correo</span>
                        <p class="description">Apreciado(a) asociado(a) para ingresar, por tu seguridad es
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
                    <div class="row mt-4">
                        <div class="col">
                            <input class="btn btn-azul-login verify w-100" type="submit" value="Verificar">
                        </div>
                        <div class="col">
                            <button type="button" class="btn btn-success w-100" id="vaciar-inputs">Limpiar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="login-image">
        <img src="/skins/administracion/images/ilustracion-login.png" alt="">
    </div>
</div>

<div class="login-derechos">
&copy; <?php echo date('Y') ?> Todos los derechos reservados | Diseñado por <a href="https://omegasolucionesweb.com" target="_blank" class="text-decoration-none">OMEGA SOLUCIONES WEB</a>
<br>
info@omegawebsystems.com - 310 6671747 - 310 668 6780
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
            id_usuario: <?php echo $_SESSION['kt_cliente_login_id']; ?>,
        }

        await fetch('/cliente/index/validarcodigo', {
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
                    window.location.href = "/cliente/index/codigovalido"; // Redirige a la página de inicio después de 3 segundos.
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