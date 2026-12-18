<h1 class="titulo-principal py-2"><?php echo $this->titlesection; ?></h1>

<div class="container-fluid">
    <div class="content-dashboard">

        <form method="POST" action="<?= $this->route ?>/insert" id="form-ahorros" class="form-custom">

            <?php $fecha = date("m-d-Y H:i:s"); ?>

            <div class="row px-3">

                <div class="col-lg-4 col-12 mb-2">
                    <label for="sol_fecha" class="form-label">Fecha</label>
                    <div class="input-group">
                        <input type="date" name="sol_fecha" class="form-control" required>
                    </div>
                    <div class="help-block with-errors"></div>
                </div>

                <div class="col-md-12 mt-4">
                    <label class="form-label d-block mb-2">Señores</label>
                    <label class="form-label d-block mb-2">FONDO DE EMPLEADOS DE LA SECRETARÍA DISTRITAL DE INTEGRACIÓN SOCIAL - FESDIS</label>
                </div>
                <div class="col-lg-4 col-12 mb-3">
                    <label for="sol_ciudad" class="form-label">Ciudad</label>
                    <div class="input-group">
                        <select name="sol_ciudad" id="sol_ciudad" class="form-select" required>
                            <option value="">Seleccione una opción</option>
                            <option value="11001">BOGOTÁ (Bogotá D.C)</option>
                            <?php foreach ($this->ciudades as $ciudad): ?>
                            <option value="<?php echo $ciudad->CityId; ?>">
                                <?php echo  utf8_encode($ciudad->Municipio)." (".utf8_encode($ciudad->Departamento).")"; ?>
                            </option>
                            <?php endforeach ?>
                        </select>
                    </div>
                    <div class="help-block with-errors"></div>
                </div>
                

                <div class="text-center my-4">
                    <span class="subtitle">REF: RETIRO DEFINITIVO DEL FONDO DE EMPLEADOS - FESDIS</span>
                </div>

                <div class="col-md-12 mb-2">
                    <label class="form-label d-block mb-2">Por medio del presente solicito de manera voluntaria el retiro definitivo del Fondo de Empleados de la Secretaría Distrital de Integración Social - FESDIS</label>
                </div>

                <div class="col-lg-12 col-12 mb-3">
                    <label for="sol_motivo" class="form-label">Motivo</label>
                    <div class="input-group">
                        <select name="sol_motivo" id="sol_motivo" class="form-select" required>
                            <option value="">Seleccione una opción</option>
                            <option value="Voluntario">Voluntario</option>
                            <option value="Personal">Personal</option>
                            <option value="Endeudamiento">Endeudamiento</option>
                            <option value="Mora obligaciones">Mora obligaciones</option>
                            <option value="Retiro SDIS">Retiro SDIS</option>
                            <option value="Adquisición vivienda">Adquisición vivienda</option>
                        </select>
                    </div>
                    <div class="help-block with-errors"></div>
                </div>

                <div class="col-lg-12 col-12 mb-3">
                    <label for="sol_descripcion" class="form-label">Describe en forma breve tu motivo</label>
                    <div class="input-group">
                        <textarea name="sol_descripcion" id="sol_descripcion" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="help-block with-errors"></div>
                </div>
                
                <div class="col-md-12 my-4">
                    <label class="form-label d-block mb-2">Atentamente,</label>
                </div>

                <div class="col-lg-3 col-12 mb-3">
                    <label for="sol_nombre" class="form-label">Nombre Completo</label>
                    <div class="input-group">
                        <input type="text" name="sol_nombre" class="form-control" value="<?= $_SESSION["kt_oficina_login_user"] ?>" readonly>
                    </div>
                    <div class="help-block with-errors"></div>
                </div>

                <div class="col-lg-3 col-12 mb-3">
                    <label for="sol_doc" class="form-label">No. de Documento</label>
                    <div class="input-group">
                        <input type="text" name="sol_doc" class="form-control" value="<?= $_SESSION["kt_oficina_login_user"] ?>" readonly>
                    </div>
                    <div class="help-block with-errors"></div>
                </div>

                <div class="col-lg-3 col-12 mb-3">
                    <label for="sol_correo" class="form-label">Correo</label>
                    <div class="input-group">
                        <input type="text" name="sol_correo" class="form-control" value="<?= $_SESSION["kt_oficina_login_email"] ?>" readonly>
                    </div>
                    <div class="help-block with-errors"></div>
                </div>

                <div class="col-lg-3 col-12 mb-3">
                    <label for="sol_celular" class="form-label">Celular</label>
                    <div class="input-group">
                        <input type="text" name="sol_celular" class="form-control" required>
                    </div>
                    <div class="help-block with-errors"></div>
                </div>

                <div class="col-lg-3 col-12 mb-3">
                    <label for="sol_dependencia" class="form-label">Dependencia</label>
                    <div class="input-group">
                        <input type="text" name="sol_dependencia" class="form-control" value="">
                    </div>
                    <div class="help-block with-errors"></div>
                </div>

                <div class="col-lg-3 col-12 mb-3">
                    <label for="sol_banco" class="form-label">Banco</label>
                    <div class="input-group">
                        <input type="text" name="sol_banco" class="form-control">
                    </div>
                </div>

                <div class="col-lg-3 col-12 mb-3">
                    <label for="sol_nocuenta" class="form-label">No. de cuenta</label>
                    <div class="input-group">
                        <input type="text" name="sol_nocuenta" class="form-control">
                    </div>
                    <div class="help-block with-errors"></div>
                </div>

                <div class="col-lg-3 col-12 mb-3">
                    <label for="sol_tipocuenta" class="form-label">Tipo de cuenta</label>
                    <div class="input-group">
                        <select name="sol_tipocuenta" id="sol_tipocuenta" class="form-select">
                            <option value="">Seleccione una opción</option>
                            <option value="Ahorros">Ahorros</option>
                            <option value="Corriente">Corriente</option>
                        </select>
                    </div>
                    <div class="help-block with-errors"></div>
                </div>
                <div class="col-lg-5"></div>
                <div class="col-lg-7 col-12 p-0 mb-3">
                    <label for="ahorros_celular" class="form-label">&nbsp;</label>
                    <div id="signatureShow" class="d-flex align-items-baseline">
                        <textarea id="font-6r" name="firmacompleta" rows="2" cols="50" class="form-control areaSignature" style="min-height: 31px;max-height: 110px;" readonly></textarea>
                        <input type="hidden" name="firma" id="firma">
                    </div>
                </div>
                <div class="col-12 mt-2 p-0">
                    <div class="d-flex align-items-center justify-content-end g-2 flex-wrap firma-wrapper">
                        <label class="me-3 form-label">Firma del solicitante:</label>
                        <input type="text" class="form-control campo-firma" name="sol_firma" id="signature" placeholder="Ingresa tu nombre aquí" onkeyup="showSignature()" required>
                        <a href="#" class="btn btn-guardar-form ms-2" data-bs-toggle="modal" data-bs-target="#exampleModal">Escoja el estilo de la firma</a>
                    </div>
                </div>

                <input type="hidden" name="csrf" value="<?= $this->csrf ?>">
                <input type="hidden" name="csrf_section" value="<?= $this->csrf_section ?>">
                
                <?php if ($this->existe) { ?>
                    <div class="alert alert-info mt-5 mb-5" role="alert" style="position: sticky; top: 0; bottom: 5px;">
                        Ya cuentas con una solicitud realizada
                    </div>
                <?php } else { ?>
                    <div class="botones-acciones text-center mt-5 mb-0">
                        <button class="btn btn-guardar mt-2" type="button" onclick="envia_form();" id="envia_codigo">Radicar solicitud</button>
                    </div>
                <?php } ?>                
            </div>
        
        </form>

        <div class="row mt-1 d-none" id="verify-code">
            <div class="col-10 mx-auto">
                <div class="card detalles cuadro-validar">
                    <div class="card-header cuadro-validar-text">
						<div class="d-flex justify-content-between align-items-center">
							<div>
								<i class="fas fa-user me-2"></i>
								<span>Antes de enviar tu solicitud, necesitamos validar que realmente eres tú.</span>
							</div>
							<div>
								<button 
									type="button" 
									class="btn btn-sm btn-light"
									title="Cerrar"
									onclick="location.reload();">
									<i class="fas fa-times"></i>
								</button>
							</div>
						</div>
					</div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <form class="form" id="form-verificar">
                                    <div class="info cuadro-validar-text">
                                        <span class="title">Ingresa el código que fue enviado a tu correo</span>
                                        <p class="description">Apreciado(a) asociado(a) para ingresar, por tu seguridad es
                                            necesario ingresar el código que fue enviado a tu correo <strong id="ver_correo"></strong>.
                                        </p>
                                    </div>
                                    <div class="input-fields my-4">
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
                                            <button type="button" class="btn btn-cancelar w-100 p-0 align-items-start" id="vaciar-inputs">Limpiar</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Escoja una fuente</h5>
                <button type="button" class="close btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body radios">
                <div class="row no-gutters">
                    <div class="col-md-4 text-center d-flex justify-content-center align-items-center">
                        <label>
                            <input type="radio" name="font-radio" value="default" id="font1" checked>
                            <h4 id="default">Default</h4>
                        </label>
                    </div>
                    <div class="col-md-4 text-center d-flex justify-content-center align-items-center">
                        <label>
                            <input type="radio" name="font-radio" value="font-2r" id="font2">
                            <h4 id="font-2">Firma</h4>
                        </label>
                    </div>
                    <div class="col-md-4 text-center d-flex justify-content-center align-items-center">
                        <label>
                            <input type="radio" name="font-radio" value="font-3r" id="font3">
                            <h4 id="font-3">Firma</h4>
                        </label>
                    </div>
                    <div class="col-md-4 text-center d-flex justify-content-center align-items-center">
                        <label>
                            <input type="radio" name="font-radio" value="font-4r" id="font4">
                            <h4 id="font-4">Firma</h4>
                        </label>
                    </div>
                    <div class="col-md-4 text-center d-flex justify-content-center align-items-center">
                        <label>
                            <input type="radio" name="font-radio" value="font-5r" id="font5">
                            <h4 id="font-5">Firma</h4>
                        </label>
                    </div>
                    <div class="col-md-4 text-center d-flex justify-content-center align-items-center">
                        <label>
                            <input type="radio" name="font-radio" value="font-6r" id="font6">
                            <h4 id="font-6">Firma</h4>
                        </label>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-center">
                    <button type="button" class="btn btn-cancelar" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>

function showSignature() {
    var signature = $("#signature").val();
    $("#signatureShow textarea").text(signature);
}
$(document).ready(function() {
    $("#firma").val('font-6r');
    $("input[name=font-radio]").click(function() {
        $("#signatureShow textarea").attr('id', $(this).val());
        $("#firma").val($(this).val());
    });
});

</script>

<script>
    function envia_form() {
		
		const form = document.getElementById('form-ahorros');

		
		if (!form.checkValidity()) {
			form.reportValidity(); // Muestra los mensajes "Este campo es obligatorio"
			return;
		}

        const btn = $("#envia_codigo");
        const originalHTML = btn.html(); // Guarda contenido original
        btn.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Enviando...');
        
        var token = "HashOmega";
        $.post("/oficina/ahorros/validar", {
            "token": token
        }, function(res) {

            if (res.codigo){
                
                $("#ver_correo").text(res.correo);
                $("#envia_codigo").addClass("d-none");
                $("#verify-code").removeClass("d-none");

                setTimeout(() => {
                const target = $("#verify-code");
                const scrollY = target.offset().top - ($(window).height() / 2) + (target.outerHeight() / 2);

                $('html, body').animate({
                    scrollTop: scrollY
                }, 900);
                }, 10);
            }

        });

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
        }

        await fetch('/oficina/ahorros/validarcodigo', {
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

                alertaSwal(res)
                if (!res.success) {
                    limpiarInput();
                } else {
                    $("#form-ahorros").submit();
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
                limpiarInput();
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