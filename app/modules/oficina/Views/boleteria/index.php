<h1 class="titulo-principal py-2"> <?php echo $this->titlesection; ?></h1>


        <form class="form-custom" enctype="multipart/form-data" method="post" action="/oficina/boleteria/insert" data-bs-toggle="validator" onsubmit="handleFormSubmit(this)">
            <div class="row  p-0 mx-0">
                <div class="col-lg-8 col-12">
                    <div class="row  p-0 mx-0">
                        <div class="col-lg-6 col-12 mb-3">
                            <label for="clasificados_documento" class="form-label">Documento</label>
                            <div class="input-group">
                                <input disabled type="text" value="<?= $this->buscar->user_user; ?>"  id="user_cedula" class="form-control"  required >
                            </div>
                            <div class="help-block with-errors"></div>
                            <input type="hidden" name="inscripcionboleteria_documento" value="<?= $this->buscar->user_user; ?>">
                        </div>
                        <div class="col-lg-6 col-12 mb-3">
                            <label for="user_cedula" class="form-label">Nombre Asociado</label>
                            <div class="input-group">
                                <input disabled type="text" value="<?php echo $this->buscar->user_names . " " . $this->buscar->user_lastnames; ?>" id="user_cedula" name="inscripcionboleteria_nombre" class="form-control"  required >
                            </div>
                            <div class="help-block with-errors"></div>
                            <input type="hidden" name="inscripcionboleteria_nombre" value="<?php echo $this->buscar->user_names . " " . $this->buscar->user_lastnames; ?>">
                        </div>
                        <div class="col-lg-6 col-12 mb-3">
                            <label for="user_email"  class="form-label">Correo</label>
                            <div class="input-group">
                                <input type="text" value="<?= $this->buscar->user_email; ?>" name="inscripcionboleteria_correo" id="user_email" class="form-control"  required >
                            </div>
                            <div class="help-block with-errors"></div>
                        </div>
                        <div class="col-lg-6 col-12 mb-3">
                            <label for="clasificados_telefono"  class="form-label">Celular</label>
                            <div class="input-group">
                                <input type="text" value="<?= $this->buscar->user_celular; ?>" name="inscripcionboleteria_telefono" id="clasificados_telefono" class="form-control" required>
                            </div>
                            <div class="help-block with-errors"></div>
                        </div>
                        <div class="col-12 mb-3">
                    
                            <div class="d-flex flex-wrap">
                                
                                <span class="d-block label-boleteria mb-2 me-2">Producto: </span>
                                
                                <div class="form-check me-3">
                                    <input class="form-check-input" type="radio" name="cproducto" id="cproducto1" value="1">
                                    <label class="form-check-label" for="cproducto1">
                                        Boletería
                                    </label>
                                </div>
                
                                <div class="form-check me-3 d-none">
                                    <input class="form-check-input" type="radio" name="cproducto" id="cproducto2" value="2">
                                    <label class="form-check-label" for="cproducto2">
                                        Boletería Física
                                    </label>
                                </div>
                
                                <div class="form-check me-3">
                                    <input class="form-check-input" type="radio" name="cproducto" id="cproducto3" value="3">
                                    <label class="form-check-label" for="cproducto3">
                                        Teatros
                                    </label>
                                </div>
                            </div>

                            <select class="form-select" name="inscripcionboleteria_evento" id="evento" required>
                                
                            </select>
                        </div>
                        <div class="col-12 mb-3">
                            <div class="tipo-bol">
                                <label for="exampleFormControlSelect1" class="form-label">Tipo de Boleta</label>
                                <div class="input-group">
                                    <select class="form-select" name="inscripcionboleteria_tipoboleta" id="boleta" required>
                                        
                                    </select>
                                </div>
                            </div>
                            <small class="" id="detail_boleta"></small>
                        </div>

                        <div class="col-12 info_stock"></div>

                        <div class="col-lg-4 col-12 mb-3 obra-fecha" style="display: none;">
                            <label for="clasificados_documento"  class="form-label">Fecha</label>
                            <div class="input-group">
                                <input type="date" id="inscripcionboleteria_fechaobra" name="inscripcionboleteria_fechaobra" class="form-control"  required >
                            </div>
                            <div class="help-block with-errors"></div>
                        </div>

                        <div class="col-lg-4 col-12 mb-3 obra-obra" style="display: none;">
                            <label for="inscripcionboleteria_obra"  class="form-label">Nombre de la Obra</label>
                            <div class="input-group">
                                <input type="text" id="inscripcionboleteria_obra" name="inscripcionboleteria_obra" class="form-control"  required >
                            </div>
                            <div class="help-block with-errors"></div>
                        </div>

                        <div class="col-lg-4 col-12 mb-3 obra-silla" style="display: none;">
                            <label for="inscripcionboleteria_silla"  class="form-label">Silla</label>
                            <div class="input-group">
                                <input type="text" id="inscripcionboleteria_silla" name="inscripcionboleteria_silla" class="form-control"  required >
                            </div>
                            <div class="help-block with-errors"></div>
                        </div>

                        <div class="col-lg-4 col-12 mb-3 obra-hora" style="display: none;">
                            <label for="inscripcionboleteria_hora"  class="form-label">Hora</label>
                            <div class="input-group">
                                <input type="text" id="inscripcionboleteria_hora" name="inscripcionboleteria_hora" class="form-control"  required >
                            </div>
                            <div class="help-block with-errors"></div>
                        </div>

                        <div class="col-lg-4 col-12 mb-3 obra-periodo" style="display: none;">
                            <label for="inscripcionboleteria_periodo"  class="form-label">Periodo del Día</label>
                            <select class="form-select" name="inscripcionboleteria_periodo" id="inscripcionboleteria_periodo" required>
                                    <option disabled value="">Seleccione...</option>
                                    <option value="1">A.M.</option>
                                    <option value="2">P.M</option>
                            </select>
                            <div class="help-block with-errors"></div>
                        </div>

                        <div class="col-12 mb-3 d-none">
                            <div class=" d-flex ">

                                <span class="me-4 mb-2 label-boleteria">Tipo de Entrega: </span>

                                <div class="form-check rad-1" >
                                    <input class="form-check-input rad-vir" type="radio" name="centrega" id="centrega" value="1">
                                    <label class="form-check-label">
                                        Virtual
                                    </label>
                                </div>

                                <div class="form-check ms-3 rad-2">
                                    <input class="form-check-input rad-ofi" type="radio" name="centrega" id="centrega" value="2">
                                    <label class="form-check-label">
                                        Oficina de FESDIS
                                    </label>
                                </div>
                            </div>

                            <label class="input-group ins-a">
                                <input type="email" name="inscripcionboleteria_email" id="inscripcionboleteria_email" class="form-control"  placeholder="Ingresa aquí tu E-mail" >
                            </label>

                            <label class="input-group ins-b" style="display: none;">
                                <select type="text" name="inscripcionboleteria_oficina" id="inscripcionboleteria_oficina" class="form-select" >
                                    <option value="">Seleccione...</option>
                                    <option value="1">AVENIDA jÍMENEZ No. 7-25, OFICINA 811</option>
                                </select>
                            </label>

                            <div class="help-block with-errors"></div>
                        </div>

                        <div class="col-md-12">
                            <div class="alert-bol mt-3" style="display: none">
                                <div class="alert alert-info" role="alert">
                                    <span>LA BOLETERÍA FÍSICA DEBES RECOGERLA UNICAMENTE EN LA OFICINA DE FESDIS, UBICADA EN AVENIDA jÍMENEZ No. 7-25, OFICINA 811 </span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="col-lg-4 col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row  p-0 mx-0">
                                <div class="col-12 mb-3 obra-valor" style="display: none;">
                                    <label for="inscripcionboleteria_valorboleta "  class="form-label">Valor de la Boleta</label>
                                    <div class="input-group">
                                        <input type="text" id="inscripcionboleteria_valorboleta" name="inscripcionboleteria_valorboleta" class="form-control"  required >
                                    </div>
                                    <div class="help-block with-errors"></div>
                                </div>
                                <input type="hidden" id="inscripcionboleteria_valorboleta2" name="inscripcionboleteria_valorboleta2" class="form-control">
                                <div class="col-12 mb-3">
                                    <label for="exampleFormControlSelect1" class="form-label">Cantidad</label>
                                    <div class="input-group">
                                        <select class="form-select" id="cantidad" name="inscripcionboleteria_cantidad" required>
                                            <option selected value="">Selecciona...</option>  
                                            <?php for ($i=1; $i<=30; $i++) { ?>
                                                <option value="<?php echo $i ?>"><?php echo $i ?></option>  
                                            <?php } ?>
                                        </select>
                                    </div>
									<div class="alert alert-danger alert-stock" style="display:none; margin-top:10px;"></div>
                                </div>

                                <div class="col-12 mb-3">
                                    <label for="exampleFormControlSelect1" class="form-label">Número de Cuotas</label>
                                    <div class="input-group">
                                        <select class="form-select" id="cuotas" name="inscripcionboleteria_cuotas" required>
                                            <option selected value="">Selecciona...</option>
                                            <?php for ($i=1; $i<=6; $i++) { ?>
                                                <option value="<?php echo $i ?>"><?php echo $i ?></option>  
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>

                                <div align="center" class="col-12 mb-1 mt-3 text-center" style="font-size:25px;">
                                    <span class="form-label me-2 grisTitle">Valor a Cancelar:</span>
                                    <div class="grisTitle" id="txttotal"></div>
                                    <input type="hidden" id="input_total" name="inscripcionboleteria_total">
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                

                
                
                <div class="col-md-12 my-4">
                    <div class="text-center mb-4">
                        <input class="form-check-input" type="checkbox" id="bol-radio" required>
                        <span class="subtitle">Aceptación de protección de datos y autorizaciones de descuento.</span>
                    </div>
                </div>                            
               

                
                
                <div class="col-md-12 mb-3 label-terminos form-check auto-boleteria justify-text">
                    <?php foreach ($this->terminosboleteria as $key => $value) { ?>
                        <?php echo $value->terminos_descripcion; ?>
                    <?php } ?>
                </div>

                <div class="row  p-0 mx-0 alert-monto" style="display: none;">
                    <div class="container">
                        <div class="col-md-12 p-0 mt-4 mb-4 ">
                            <div align="center" class="alert-bol-monto" style="padding: 11px 27px !important;">
                                <img src="/skins/page/images/aprobado.png" alt="" style="width: 45px; position: relative; bottom: 2px;">
                                <span>PARA MONTOS MAYORES DE 500.000 PESOS DEBES CONTINUAR TU PROCESO HACIENDO UNA SOLICITUD DE CRÉDITO COMO (CCV) CONSUMO DE CONVENIOS DANDO <button class="" type="submit">AQUÍ</button></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="botones-acciones text-center">
					<button id="btn-comprar" class="btn btn-guardar btn-boleteria" type="submit">Comprar</button>
					<button id="btn-cargando" class="btn btn-guardar btn-boleteria d-none" type="button" disabled>
						<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Procesando...
					</button>
				</div>
            </div>
        </form>


<div class="inscripcion cont-boleteria">
    <div class="container">
    <?php if ($_SESSION['kt_oficina_login_id'] > 0) { ?>           

            
            <?php } else { ?>
            <div class="alert alert-primary" align="center" role="alert">
                Apreciado(a) asociado(a) para solicitar la boletería de nuestros convenios debes iniciar sesión ingresando <a style="cursor: pointer; color:#95C11F;" data-bs-toggle="modal" data-bs-target="#exampleModal">Aquí</a>.
            </div>
        <?php } ?>
    </div>
</div>

<script>

	function handleFormSubmit(form) {
		// Oculta el botón original y muestra el de carga
		document.getElementById('btn-comprar').classList.add('d-none');
		document.getElementById('btn-cargando').classList.remove('d-none');
	}

    function preciosboleteria() {
		var boleta = $("#boleta").val();
		var cantidad = parseInt($("#cantidad").val());

		// ---------------------------
		// VALIDAR SI HAY BOLETA
		// ---------------------------
		if (boleta == "" || boleta == null) {
			$(".alert-stock").hide();
			$(".alert-monto").hide();
			$(".botones-acciones").hide();

			$("#txttotal").html("");
			$("#input_total").val("");

			return; // NO CONTINUAR
		}

		// Validar cantidad vacía
		if (!cantidad || cantidad <= 0) {
			$(".alert-stock").hide();
			$(".alert-monto").hide();
			$(".botones-acciones").hide();

			$("#txttotal").html("");
			$("#input_total").val("");

			return; 
		}

		// ---------------------------
		// CONSULTA AJAX
		// ---------------------------
		$.get("/oficina/boleteria/preciosboleteria?id=" + boleta, function(res) {

			// --- VALIDACIÓN DE STOCK ---
			if (cantidad > res.disponibles) {

				$(".alert-stock").html(
					"Solo hay <b>" + res.disponibles + "</b> boletas disponibles para este evento."
				).show();

				$(".botones-acciones").hide();
				$("#txttotal").html("");
				$("#input_total").val("");

				return; 
			} else {
				$(".alert-stock").hide();
				$(".botones-acciones").show();
			}

			// --- Cálculo normal del total ---
			var total = res.precio * cantidad;

			if (total > 500000) {
				$(".alert-monto").show();
				$(".botones-acciones").hide();
			} else {
				$(".alert-monto").hide();
				$(".botones-acciones").show();
			}

			var k = new Intl.NumberFormat('es-CO', {
				style: 'currency',
				currency: 'COP'
			}).format(total).replace(',00', '');

			$("#txttotal").html(k);
			$("#input_total").val(total);
			$("#inscripcionboleteria_valorboleta2").val(res.precio);
		});
	}

    function preciosobra(){
        var valor = $("#inscripcionboleteria_valorboleta").val();
        var cantidad = $("#cantidad").val();
        
            var total = valor*cantidad;
            console.log(total);
            if(total > 500000){
                //console.log("entro");
                $(".alert-monto").show();
                $(".botones-acciones").hide();
            }else{
                $(".alert-monto").hide();
                $(".botones-acciones").show();
            }
            var k = new Intl.NumberFormat('es-CO', {
                style: 'currency',
                currency: 'COP'
            }).format(total).replace(',00' , '');

           $("#txttotal").html(k+"");
           $("#input_total").val(total);
        
    }



    $(document).ready(function(){
        $("#evento").change(function () {
            var evento = $("#evento").val();
            //alert(evento);
            $.ajax({
                type: "POST",
                url: "/oficina/boleteria/boletas",
                dataType : "json",
                data: {
                    id: evento  
                },
                success: function (res) {
                    //alert(res);
                    $("#boleta").html(res.output);
                }
            });
        });
    });

    $("#boleta").on("change",function(){
        preciosboleteria();
    });

    $("#cantidad").on("change",function(){
        var boleta = $("#boleta").val();
        var valor = $("#inscripcionboleteria_valorboleta").val();
        if(boleta != ""){
            preciosboleteria();
        } else if(valor != ""){
            preciosobra();
        }
    });

    $("#input[name=cproducto]").on("change",function(){
        preciosboleteria();
    });
    


    preciosboleteria();


    $("#boleta").on("change",function(){
        var boleta = $("#boleta").val();
        $.get("/oficina/boleteria/detalleboleteria?id="+boleta, function(res){
            if (res.detalle) {
                $("#detail_boleta").html("<strong>Descripción: </strong> " + res.detalle);
                if (res.disponibles <= 0 ) {
                    $(".info_stock").html("<div class='alert alert-danger'>Este evento no cuenta con boletas disponibles</div>");
                    $(".btn-boleteria").prop("disabled", true);
                } else {
                    $(".info_stock").html("");
                    $(".btn-boleteria").prop("disabled", false);
                }
            }
        });
    });
    
    $(document).ready(function() {
        $('#evento').change(function() {
            if ($(this).val() == '13') { // Valor de la opción "Pollo KFC"
                $('#cuotas').val('1').attr('disabled', true);
            } else {
                $('#cuotas').val('').attr('disabled', false);
            }
        });
    });

</script>


