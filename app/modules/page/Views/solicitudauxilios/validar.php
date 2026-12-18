<style>
	footer, header, .flotantes{
		display: none !important;
	}
</style>
<div class="container afiliaciones">
	<div class="">
		<div class="row">
			<div class="col-lg-12">
				<img src="/images/logopequenio.png">
			</div>
		</div>
	</div>
    <div class="titulo-principal mt-5 mb-3" style="font-size: 35px !important">
		<?php echo $this->titlesection; ?>
	</div>
    <div class="container mt-2">
        <div class="d-flex justify-content-center pt-3">
            <form class="form shadow mb-3" id="form-verificar">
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

                <div class="d-flex w-100">
                    <input class="btn verify btn-custom w-100" type="submit" value="Verificar" id="btn-ingresar">
                    <button class="btn w-100" id="vaciar-inputs">Limpiar</button>
                </div>

            </form>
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
            solicitud: <?php echo $this->content->aux_id; ?>,
            user: <?php echo $_GET['u']; ?>,
            aux: <?php echo $_GET['aux']; ?>
        }


        await fetch('/page/solicitudauxilios/validarcodigo', {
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
        var solicitud = res.solicitud;
        var user = res.user;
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
                    window.location.href = "/page/solicitudauxilios/detalle?aux="+solicitud+"&u="+user; // Redirige a la página de inicio después de 3 segundos.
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