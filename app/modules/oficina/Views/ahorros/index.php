<h1 class="titulo-principal py-2"><?php echo $this->titlesection; ?></h1>

<div class="container-fluid">
    <div class="content-dashboard">

        <form method="POST" action="<?= $this->route ?>/insert?debug=1" id="form-ahorros" class="form-custom">

            <div class="row">
                <?php if (!$this->content->ahorros_fecha) { $fecha = date("d-m-Y H:i:s"); } else { $fecha = $this->content->ahorros_fecha; } ?>        
                <?php if (!$this->content->ahorros_ano) { $ano = date("Y"); } else { $ano = $this->content->ahorros_ano; } ?> 
                <?php $mes = date("m"); ?> 
                <div class="text-center mb-4">
                    <span class="subtitle">Creación o modificación de ahorros</span>
                </div>

                <div class="col-lg-3 col-12 mb-3">
                    <label for="ahorros_fecha" class="form-label">Fecha</label>
                    <div class="input-group">
                        <input type="text" name="ahorros_fecha" id="ahorros_fecha" class="form-control fondo-disabled" value="<?= $fecha; ?>" required readonly>
                    </div>
                    <div class="help-block with-errors"></div>
                </div>

                <div class="col-lg-3 col-12 mb-3">
                    <label for="ahorros_ciudad" class="form-label">Ciudad</label>
                    <div class="input-group">
                        <select class="form-select" id="ahorros_ciudad" name="ahorros_ciudad" required>
                            <option value="" selected>Seleccione...</option>
                            <?php foreach ($this->ciudades as $ciudad): ?>
                            <option value="<?php echo $ciudad->CityId; ?>">
                                <?php echo $ciudad->Municipio." (".$ciudad->Departamento.")"; ?>
                            </option>
                            <?php endforeach ?>
                        </select>
                    </div>
                    <div class="help-block with-errors"></div>
                </div>

                <div class="col-lg-3 col-12 mb-3">
                    <label for="ahorros_solicitud" class="form-label">Tipo de Solicitud</label>
                    <div class="input-group">
                        <select class="form-select" id="ahorros_solicitud" name="ahorros_solicitud" required>
                            <option value="" selected>Seleccione...</option>
                            <option value="1" <?php if ($this->ahorrostipo_id){ echo "selected"; } ?>>Creación</option>
                            <option value="2">Modificación</option>
                        </select>
                    </div>
                </div>

                <div class="col-lg-3 col-12 mb-3">
                    <label for="ahorros_tipo" class="form-label">Tipo de Ahorro</label>
                    <div class="input-group">
                        <select class="form-select" id="ahorros_tipo" name="ahorros_tipo" required onchange="vermas(this);">
                            <option value="0" selected>Seleccione...</option>
                            <?php foreach ($this->lista_tipos as $valor): ?>
                            <option value="<?php echo $valor->ahorrostipo_id; ?>" <?php if ($this->ahorrostipo_id == $valor->ahorrostipo_id){ echo "selected"; } ?>>
                                <?php echo $valor->ahorrostipo_nombre; ?>
                            </option>
                            <?php endforeach ?>
                        </select>
                    </div>
                </div>

                <div class="col-12">
                    <div id="texto_tipo" class="justify-text"></div>
                </div>

                <div class="col-lg-3 col-12 mb-3">
                    <label for="ahorros_valor" class="form-label">Valor</label>
                    <div class="input-group">
                        <input type="tel" name="ahorros_valor" id="ahorros_valor" value="<?= $this->inv_valor ?>" class="form-control" required onkeyup="puntitos(this); vsalario();">
                    </div>
                    <div class="help-block with-errors"></div>
                </div>

                <div class="col-lg-3 col-12 mb-3">
                    <label for="ahorros_descuento" class="form-label">Tipo de Descuento</label>
                    <div class="input-group">
                        <select class="form-select" id="ahorros_descuento1" name="ahorros_descuento1">
                            <option value="0" selected>Seleccione...</option>
                            <option <?php if ($this->ahorros_descuento1 == "nomina"){ echo "selected"; } ?> value="nomina">Nómina</option>
                            <option <?php if ($this->ahorros_descuento1 == "caja"){ echo "selected"; } ?> value="caja">Caja</option>
                            <option <?php if ($this->ahorros_descuento1 == "debito"){ echo "selected"; } ?> value="debito">Débito</option>
                        </select>
                    </div>
                </div>
                
                <div class="col-lg-3 col-12 mb-3">
                    <label for="ahorros_mes" class="form-label">Mes de Descuento</label>
                    <div class="input-group">
                        <select class="form-select" id="ahorros_mes" name="ahorros_mes" required>
                            <option value="" selected>Seleccione...</option>
                            <option value="Enero" <?php if ($this->ahorrostipo_id && $mes == "01"){ echo "selected"; } ?>>Enero</option>
                            <option value="Febrero" <?php if ($this->ahorrostipo_id && $mes == "02"){ echo "selected"; } ?>>Febrero</option>
                            <option value="Marzo" <?php if ($this->ahorrostipo_id && $mes == "03"){ echo "selected"; } ?>>Marzo</option>
                            <option value="Abril" <?php if ($this->ahorrostipo_id && $mes == "04"){ echo "selected"; } ?>>Abril</option>
                            <option value="Mayo" <?php if ($this->ahorrostipo_id && $mes == "05"){ echo "selected"; } ?>>Mayo</option>
                            <option value="Junio" <?php if ($this->ahorrostipo_id && $mes == "06"){ echo "selected"; } ?>>Junio</option>
                            <option value="Julio" <?php if ($this->ahorrostipo_id && $mes == "07"){ echo "selected"; } ?>>Julio</option>
                            <option value="Agosto" <?php if ($this->ahorrostipo_id && $mes == "08"){ echo "selected"; } ?>>Agosto</option>
                            <option value="Septiembre" <?php if ($this->ahorrostipo_id && $mes == "09"){ echo "selected"; } ?>>Septiembre</option>
                            <option value="Octubre" <?php if ($this->ahorrostipo_id && $mes == "10"){ echo "selected"; } ?>>Octubre</option>
                            <option value="Noviembre" <?php if ($this->ahorrostipo_id && $mes == "11"){ echo "selected"; } ?>>Noviembre</option>
                            <option value="Diciembre" <?php if ($this->ahorrostipo_id && $mes == "12"){ echo "selected"; } ?>>Diciembre</option>
                        </select>
                    </div>
                </div>

                <div class="col-lg-3 col-12 mb-3">
                    <label for="ahorros_ano" class="form-label">A Partir del Año</label>
                    <div class="input-group">
                        <input type="text" name="ahorros_ano" id="ahorros_ano" class="form-control fondo-disabled" value="<?= date("Y"); ?>" required readonly>
                    </div>
                    <div class="help-block with-errors"></div>
                </div>

                <div class="col-12">
                    <div id="alert_valor" class="justify-text"></div>
                </div>

                <div class="col-lg-3 col-12 mb-3">
                    <label for="ahorros_detalle" class="form-label">Origen de Recursos</label>
                    <div class="input-group">
                        <select class="form-select" id="ahorros_detalle" name="ahorros_detalle" required>
                            <option value="" selected>Seleccione...</option>
                            <option value="Ahorro">Ahorro</option>
                            <option value="Salario">Salario</option>
                        </select>
                    </div>
                    <div class="help-block with-errors"></div>
                </div>

                <div class="col-md-12 mb-4 mt-4">
                    <label class="form-label d-block mb-2"> Autorizo a FESDIS para tomar las medidas correspondientes, en caso de detectar cualquier inconsistencia en la información consignada en esta declaración, eximiendo al Fondo de Empleados de toda responsabilidad que se derive de ello. </label>
                    <div class="d-flex gap-3">
                        <input type="radio" name="ahorros_autoriza" id="autoriza_si" value="1" required hidden>
                        <label for="autoriza_si" class="circle-option">Sí</label>

                        <input type="radio" name="ahorros_autoriza" id="autoriza_no" value="0" hidden>
                        <label for="autoriza_no" class="circle-option">No</label>
                    </div>
                </div>
                
                <div class="col-lg-6 col-12 mx-0 p-0">
                    <div class="row mx-0 p-0">
                        <div class="col-lg-6 col-12 mb-3">
                            <label for="ahorros_nombre" class="form-label">Nombre Completo</label>
                            <div class="input-group">
                                <input type="text" name="ahorros_nombre" id="ahorros_nombre" class="form-control fondo-disabled" value="<?= $_SESSION['kt_oficina_login_name'] ?>" required>
                            </div>
                            <div class="help-block with-errors"></div>
                        </div>

                        <div class="col-lg-6 col-12 mb-3">
                            <label for="ahorros_documento" class="form-label">No. de Documento</label>
                            <div class="input-group">
                                <input type="text" name="ahorros_documento" id="ahorros_documento" class="form-control fondo-disabled" value="<?= $_SESSION['kt_oficina_login_user'] ?>" required>
                            </div>
                            <div class="help-block with-errors"></div>
                        </div>

                        <div class="col-lg-6 col-12 mb-3">
                            <label for="ahorros_correo" class="form-label">Correo</label>
                            <div class="input-group">
                                <input type="text" name="ahorros_correo" id="ahorros_correo" class="form-control fondo-disabled" value="<?= $_SESSION['kt_oficina_login_email'] ?>" required>
                            </div>
                            <div class="help-block with-errors"></div>
                        </div>

                        <div class="col-lg-6 col-12 mb-3">
                            <label for="ahorros_celular" class="form-label">Celular</label>
                            <div class="input-group">
                                <input type="text" name="ahorros_celular" id="ahorros_celular" class="form-control fondo-disabled" value="<?= $_SESSION['kt_oficina_login_celular'] ?>" required>
                            </div>
                            <div class="help-block with-errors"></div>
                        </div>
                    </div>
                </div>
                
                
                <div class="col-lg-6 col-12 p-0 mb-3">
                    <label for="ahorros_celular" class="form-label">&nbsp;</label>
                    <div id="signatureShow" class="d-flex align-items-baseline">
                        <textarea id="font-6r" name="firma" rows="2" cols="50" class="form-control areaSignature" style="min-height: 31px;max-height: 110px;" readonly></textarea>
                        <input type="hidden" name="font-input" id="font-input">
                    </div>
                </div>
                <div class="col-12 mt-2 p-0">
                    <div class="d-flex align-items-center justify-content-end g-2 flex-wrap firma-wrapper">
                        <label class="me-3 form-label">Firma del solicitante:</label>
                        <input type="text" class="form-control campo-firma" name="ahorros_firma" id="signature" placeholder="Ingresa tu nombre aquí" onkeyup="showSignature()" required>
                        <a href="#" class="btn btn-guardar-form ms-2" data-bs-toggle="modal" data-bs-target="#exampleModal">Escoja el estilo de la firma</a>
                    </div>
                </div>
                
                <input type="hidden" name="csrf" value="<?= $this->csrf ?>">
                <input type="hidden" name="csrf_section" value="<?= $this->csrf_section ?>">
                <input type="hidden" name="ahorros_user" value="<?= $_SESSION['kt_oficina_login_id'] ?>">
                <input type="hidden" name="ahorros_salario" id="ahorros_salario" value="<?= $_SESSION['kt_oficina_login_salario'] ?>">
                <input type="hidden" name="ahorrostipo_tipovalor" id="ahorrostipo_tipovalor">
                <input type="hidden" name="ahorrostipo_minimo" id="ahorrostipo_minimo">
                <input type="hidden" name="ahorrostipo_porcentaje" id="ahorrostipo_porcentaje">
                <input type="hidden" name="ahorros_duracion" id="ahorros_duracion" value="<?= $this->ahorros_duracion ?>">
            </div>

            <div class="botones-acciones text-center mt-5 mb-0">
                <button class="btn btn-guardar mt-2" type="submit" onclick="envia_form();" id="envia_codigo">Radicar</button>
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
                <div class="row g-0">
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
            </div>
			<div class="modal-footer d-flex justify-content-center">
				<button type="button" class="btn btn-cancelar" data-bs-dismiss="modal">Cerrar</button>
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
    $("#font-input").val('font-6r');
    $("input[name=font-radio]").click(function() {
        $("#signatureShow textarea").attr('id', $(this).val());
        $("#font-input").val($(this).val());
    });
});

</script>

<script>

function vermas() {
    
    var ahorrostipo_id = $("#ahorros_tipo").val();

    $.post("/oficina/ahorros/vermas", {
        "ahorrostipo_id": ahorrostipo_id
    }, function(res) {
        if (res.mas) {
            $('#texto_tipo').html('<div class="alert alert-success mt-2"><strong  style="text-transform: uppercase;">Caracteristicas de '+res.tipo+'</strong> '+res.mas+'</div>');
            $('#ahorrostipo_tipovalor').val(res.ahorrostipo_tipovalor);
            $('#ahorrostipo_minimo').val(res.ahorrostipo_minimo);
            $('#ahorrostipo_porcentaje').val(res.ahorrostipo_porcentaje);
            vsalario();
        } else {
            $('#texto_tipo').html('');
            $('#ahorrostipo_tipovalor').val('');
            $('#ahorrostipo_minimo').val('');
            $('#ahorrostipo_porcentaje').val('');
            vsalario();
        }
    });
    
}

function vsalario(){
    
    var salario = parseFloat($("#ahorros_salario").val());
    var valor = $("#ahorros_valor").val();

    var tipo_ahorro = $("#ahorrostipo_tipovalor").val();
    
    if (tipo_ahorro == "") {
        $('#alert_valor').html('');
    }

    if (tipo_ahorro == 1) {
        // Metodo por porcentaje
        var ahorrostipo_porcentaje = parseFloat($("#ahorrostipo_porcentaje").val());
        var minimo = ( salario * ahorrostipo_porcentaje ) / 100;
        var num2 = parseFloat(valor.replace(/\./g,''));

        $('#alert_valor').html('');

        if (num2 < minimo) {
            $('#alert_valor').html('<div class="alert alert-warning mt-2">El valor ingresado no debe ser inferior al valor permitido: <strong>'+ minimo.toLocaleString('es-CO', { style: 'currency', currency: 'COP', maximumFractionDigits: 0 }) +'</strong></div>');
        } else {
            $('#alert_valor').html('');
        }

    }

    if (tipo_ahorro == 2) {
        // Metodo por valor minimo
        var ahorrostipo_minimo = $("#ahorrostipo_minimo").val();
        var num1 = parseFloat(ahorrostipo_minimo.replace(/\./g,''));
        var num2 = parseFloat(valor.replace(/\./g,''));

        $('#alert_valor').html('');

        if (num1 > num2) {
            $('#alert_valor').html('<div class="alert alert-warning mt-2">El valor ingresado no debe ser inferior al valor permitido: <strong>$ '+ ahorrostipo_minimo.toLocaleString('es-CO', { style: 'currency', currency: 'COP', maximumFractionDigits: 0 }) +'</strong></div>');
        } else {
            $('#alert_valor').html('');
        }
    }

}

$(document).ready(function(){
    vermas();
});

</script>

<script>

function envia_form() {
 
    var form = true;

    $("#form-ahorros [required]").each(function(){
        if ($(this).val() === ""){
            form = false;
        }
    });

    if (form){

        const btn = $("#envia_codigo");
        const originalHTML = btn.html(); // Guarda contenido original
        btn.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Enviando...');

        
        event.preventDefault();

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

}


</script>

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
                    // Envia el formulario de ahorros despues de validar el codigo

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
    
    $(document).ready(function() {
        $('.tipo-descuento input[type="checkbox"]').on('change', function() {
            $('.tipo-descuento input[type="checkbox"]').not(this).prop('checked', false);
        });
    });


</script>

