<h1 class="titulo-principal py-2"><?php echo $this->titlesection; ?></h1>

<div class="container-fluid">
    <div class="content-dashboard">
	
		<?php if (!$this->content) { ?>
		
			<div class="aviso-card-container">
				<div class="aviso-card">
					<div class="aviso-icon">
						<svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="currentColor" viewBox="0 0 16 16">
							<path d="M8 1.5a6.5 6.5 0 1 0 0 13 6.5 6.5 0 0 0 0-13zM0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8z"/>
							<path d="M8 12a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm.5-7.5a.5.5 0 0 0-1 0v4a.5.5 0 0 0 1 0v-4z"/>
						</svg>
					</div>
					<div class="aviso-content">
						<h4>¡Tranquilo/a! Todo está bien</h4>
						<p class="mb-3">
							No cuentas con un ahorro registrado, <strong>pero no te preocupes</strong>, esto es completamente normal.
						</p>
						<p class="mb-0">
							Si tienes alguna duda, por favor <strong>contáctanos</strong> y con gusto te ayudamos.
						</p>
					</div>
					<div class="aviso-wave"></div>
				</div>
			</div>

			<style>
			.aviso-card-container {
				padding: 20px;
				display: flex;
				justify-content: center;
				font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
			}

			.aviso-card {
				position: relative;
				background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
				color: white;
				max-width: 480px;
				width: 100%;
				border-radius: 20px;
				overflow: hidden;
				box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
				padding: 30px;
				display: flex;
				align-items: center;
				gap: 20px;
				transition: transform 0.3s ease, box-shadow 0.3s ease;
			}

			.aviso-card:hover {
				transform: translateY(-8px);
				box-shadow: 0 25px 50px rgba(102, 126, 234, 0.5);
			}

			.aviso-icon {
				flex-shrink: 0;
				width: 80px;
				height: 80px;
				background: rgba(255, 255, 255, 0.2);
				border-radius: 50%;
				display: flex;
				align-items: center;
				justify-content: center;
				backdrop-filter: blur(10px);
			}

			.aviso-icon svg {
				color: white;
			}

			.aviso-content h4 {
				margin: 0 0 12px 0;
				font-size: 1.5rem;
				font-weight: 700;
			}

			.aviso-content p {
				margin: 0;
				font-size: 1.1rem;
				line-height: 1.6;
				opacity: 0.95;
			}

			.aviso-wave {
				position: absolute;
				bottom: 0;
				left: 0;
				width: 100%;
				height: 60px;
				background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 320'%3E%3Cpath fill='%23ffffff' fill-opacity='0.15' d='M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,112C672,96,768,96,864,112C960,128,1056,160,1152,160C1248,160,1344,128,1392,112L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z'%3E%3C/path%3E%3C/svg%3E") bottom center no-repeat;
				background-size: cover;
			}

			/* Responsive */
			@media (max-width: 576px) {
				.aviso-card {
					flex-direction: column;
					text-align: center;
					padding: 25px;
				}
				.aviso-content h4 {
					font-size: 1.4rem;
				}
			}
			</style>
		
		<?php } else { ?>

			<form method="POST" action="<?= $this->route ?>/insert" id="form-ahorros" class="form-custom">

				<?php $fecha = date("m-d-Y H:i:s"); ?>

				<div class="row px-3">
				
					<div class="col-12 mb-3">
						<div class="card shadow-sm border-0">
							<div class="card-header fw-semibold colorM">
								<i class="fas fa-user me-2"></i> Información del solicitante
							</div>

							<div class="card-body">
								<div class="row g-3">
									
									<div class="col-6 mb-0">
										<small class="text-colorA">Nombre</small>
										<span><?= $this->content->ahorros_nombre ?></span>
									</div>

									<div class="col-6 mb-0">
										<small class="text-muted">Documento</small>
										<span><?= $this->content->ahorros_documento ?></span>
									</div>
									
									<div class="col-6 mb-0">
										<small class="text-muted">Celular</small>
										<span><?= $this->content->ahorros_celular ?></span>
									</div>
									
									<div class="col-6 mb-0">
										<small class="text-muted">Correo electrónico</small>
										<span><?= $this->content->ahorros_correo ?></span>
									</div>
								</div>
							</div>
						</div>
					</div>
					
					<div class="col-12">
						<div class="card shadow-sm border-0">
							<div class="card-header fw-semibold colorM">
								<i class="fas fa-info me-2"></i> Información de ahorros
							</div>

							<div class="card-body">
								<span>Selecciona el ahorro que deseas retirar, podras seleccionar solo uno</span><br>
								<p><small>A continuación se detallaran solo los ahorros aprobados desde nuestro sistema</small></p>
								<div class="row g-3">
									
									<div class="viewAhorros"></div>
									
								</div>
							</div>
						</div>
					</div>

					<input type="hidden" name="csrf" value="<?= $this->csrf ?>">
					<input type="hidden" name="csrf_section" value="<?= $this->csrf_section ?>">
					<input type="hidden" name="ahorrosretiro_fecha" value="<?= $fecha ?>">
					<input type="hidden" id="ahorrosretiro_id" name="ahorrosretiro_ahorro">

					<div class="botones-acciones text-center mt-5 mb-0">
						<button class="btn btn-guardar mt-2" type="button" onclick="envia_form();" id="envia_codigo">Solicitar Retiro</button>
					</div>
					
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
		
		<?php } ?>
		
    </div>
</div>


<script>
    function envia_form() {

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

	function listarAhorros() {

		var documento = "<?= $this->content->ahorros_documento ?>";

		$.post("/oficina/ahorros/listar", {
			documento: documento
		}, function (res) {
			console.log(res);
			if (!res.listado || res.listado.length === 0) {
				$(".viewAhorros").html(
					`<div class="alert alert-warning mb-0">
						No se encontraron ahorros para este documento.
					 </div>`
				);
				return;
			}

			let html = `
				<div class="cont-table-ahorros">
					<table class="table table-hover table-striped mb-0">
						<thead class="table-light">
							<tr>
								<th style="width:50px"></th>
								<th>No.</th>
								<th>Tipo</th>
								<th>Valor</th>
								<th>Fecha</th>
							</tr>
						</thead>
						<tbody>
			`;

			res.listado.forEach(function (item, index) {

				html += `
					<tr>
						<td class="text-center">
							<input 
								type="radio" 
								name="ahorro_select" 
								value="${item.ahorros_id}"
								${index === 0 ? 'checked' : ''}
							>
						</td>
						<td>${item.ahorros_id}</td>
						<td>${item.ahorrostipo_nombre ?? ''}</td>
						<td>$ ${item.ahorros_valor ?? ''}</td>
						<td>${item.ahorros_fecha ?? ''}</td>
					</tr>
				`;
			});

			html += `
						</tbody>
					</table>
				</div>
			`;

			$(".viewAhorros").html(html);

			// Setear el primero por defecto
			$("#ahorrosretiro_id").val(res.listado[0].ahorros_id);

			// Evento cambio selección
			$("input[name='ahorro_select']").on("change", function () {
				$("#ahorrosretiro_id").val($(this).val());
			});

		}, "json");
	}

	// Cargar automáticamente
	$(document).ready(function () {
		listarAhorros();
	});
</script>