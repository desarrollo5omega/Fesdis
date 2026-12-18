<div class="caja-solauxilios">
    <div class="container">
        <h1 class="text-center titulo-principal" style="margin: 20px 0px; font-weight: 600">CERTIFICADOS</h1>


        <?php if ($_SESSION['kt_login_id'] > 0) { ?>
            <div align="right" class="mt-1 mb-1"><a href="/page/login/logout"
                    class="btn btn-outline-danger mt-2 mb-2">Cerrar sesión <i class="fas fa-sign-out-alt"></i></a></i></div>
            <?php if ($this->error_data) { ?>
                <div class="alert alert-danger w-50  m-auto text-center" role="alert">
                    <?php echo $this->error_data; ?>
                </div>
            <?php } ?>
            <div class="d-flex justify-content-center pb-5">
                <form class="form shadow" id="form-verificar">


                    <div class="info">
                        <span class="title">Ingresa el código que fue enviado a tu correo</span>
                        <p class="description">Apreciado(a) asociado(a) para descargar un certificado, por tu seguridad es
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

                    <div class="action-btns">
                        <input class="verify" type="submit" value="Verificar">
                        <button class="btn btn-outline-danger" id="vaciar-inputs">Limpiar</button>
                    </div>

                </form>
            </div>

        <?php } else { ?>
            <div class="alert alert-primary mb-5" align="center" role="alert">
                Apreciado(a) asociado(a) para solicitarun certificado debes iniciar sesión ingresando <a
                    style="cursor: pointer; color:#95C11F;" data-bs-toggle="modal" data-bs-target="#exampleModal">Aquí</a>.
            </div>
        <?php } ?>
    </div>
</div>

<style>

</style>
<script>
    function miFuncion (a) {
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
            id_usuario: <?php echo $_SESSION['kt_login_id']; ?>,
        }
        console.log(data);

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
                window.open("/page/certificados/getcertificado?certificado=" + res.certificado, '_blank');
                setTimeout(() => {
                    window.location.href = "/page/certificados"; // Redirige a la página de inicio después de 3 segundos.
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