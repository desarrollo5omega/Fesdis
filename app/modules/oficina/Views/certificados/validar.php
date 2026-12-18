<h1 class="titulo-principal py-2"><i class="fas fa-key"></i> <?php echo $this->titlesection; ?></h1>

        <form id="form-verificar" class="mb-5">
            <div class="row">
                <div class="col-12">
                    <div class="card cuadro-validar">
                        <div class="card-header d-flex align-items-center cuadro-validar-text">
                            <i class="fas fa-key me-2"></i>
                            <span>Token de Seguridad</span>
                        </div>
                        <div class="card-body form">
                            <div class="info cuadro-validar-text">
                                <span class="title title-movil-code">Ingresa el código que fue enviado a tu correo</span>
                                <p class="description description-movil-code">Apreciado(a) asociado(a) para descargar un certificado, por tu seguridad es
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
                            <div class="row mt-4 mb-0">
                                <div class="col">
                                    <input class="btn btn-guardar verify w-100" type="submit" value="Verificar">
                                </div>
                                <div class="col">
                                    <button type="button" class="btn btn-cancelar w-100" id="vaciar-inputs">Limpiar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>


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
            id_usuario: <?php echo $_SESSION['kt_oficina_login_id']; ?>,
			tipo: 1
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
                window.open("/oficina/certificados/getcertificado?certificado=" + res.certificado, '_blank');
                setTimeout(() => {
                    window.location.href = "/oficina/certificados"; // Redirige a la página de inicio después de 3 segundos.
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