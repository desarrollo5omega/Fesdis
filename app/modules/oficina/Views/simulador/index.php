<h1 class="titulo-principal py-2"><?php echo $this->titlesection; ?></h1>



            <?php if (!$this->content->ahorros_fecha) { $fecha = date("d-m-Y H:i:s"); } else { $fecha = $this->content->ahorros_fecha; } ?>        
            <?php if (!$this->content->ahorros_ano) { $ano = date("Y"); } else { $ano = $this->content->ahorros_ano; } ?> 
                <div class="text-center mb-4">
                    <span class="subtitle">Simulador de ahorros</span>
                </div>

                <div class="row mx-0">
                    <div class="col-lg-6 col-12 mb-3">
                        <div class="card">
                            <div class="card-header">
                                <span>Ahorra y genera rentabilidad</span>
                            </div>
                            <div class="card-body">
                                <div class="row form-custom">
                                    <div class="col-12 mb-3">
                                        <label for="ahorros_fecha" class="form-label">Fecha</label>
                                        <div class="input-group">
                                            <input type="text" name="ahorros_fecha" id="ahorros_fecha" class="form-control fondo-disabled" value="<?= $fecha; ?>" required readonly>
                                        </div>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="col-12 mb-3">
                                        <label for="ahorros_tipo" class="form-label">Tipo de Ahorro</label>
                                        <div class="input-group">
                                            <select class="form-select" id="ahorros_tipo" name="ahorros_tipo" required onchange="vermas(this);">
                                                <option value="0" selected>Seleccione...</option>
                                                <?php foreach ($this->lista_tipos as $valor): ?>
                                                <option value="<?php echo $valor->ahorrostipo_id; ?>">
                                                    <?php echo $valor->ahorrostipo_nombre; ?>
                                                </option>
                                                <?php endforeach ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-12 mb-3">
                                        <label for="ahorros_duracion" class="form-label">Duración de la Inversión</label>
                                        <div class="input-group">
                                            <select class="form-select" id="ahorros_duracion" name="ahorros_duracion" required>
                                                <option value="" selected>Seleccione...</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-12 mb-3">
                                        <label for="ahorros_valor" class="form-label">Valor</label>
                                        <div class="input-group">
                                            <input type="tel" name="ahorros_valor" id="ahorros_valor" class="form-control" required onkeyup="puntitos(this); vsalario();">
                                        </div>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <input type="hidden" name="csrf" value="<?= $this->csrf ?>">
                                    <input type="hidden" name="csrf_section" value="<?= $this->csrf_section ?>">
                                    <input type="hidden" name="ahorros_user" value="<?= $_SESSION['kt_oficina_login_id'] ?>">

                                    <div class="col-12">
                                        <div id="alert_valor" class="justify-text"></div>
                                    </div>

                                    <div class="botones-acciones text-center mt-1 mb-0">
                                        <button class="btn btn-guardar mt-2" type="button" id="calcular" onclick="calculo();">Calcular</button>
                                    </div>

                                    <div class="col-12 m-0">
                                        <div id="texto_tipo" class="justify-text"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-12">
                        <div class="card detalles">
                            <div class="card-header">
                                <span>Resultado de tu cálculo</span>
                            </div>
                            <div class="card-body d-none" id="btn_continuar">
                                <form method="POST" action="/oficina/ahorros">
                                    <div class="row mb-3">
                                        <div align="left"><strong>Monto de Ahorro: </strong><span class="detail-bol" id="inv_valor"></span></div>
                                        <div align="left"><strong>Fecha de Ahorro: </strong><span class="detail-bol" id="inv_fecha"></span></div>
                                        <div align="left"><strong>Rentabilidad Mensual: </strong><span class="detail-bol" id="inv_interes"></span></div>
                                        <div align="left"><strong>Días: </strong><span class="detail-bol" id="inv_dias"></span></div>
                                        <div align="left" class="mt-3" style="font-size: 20px;"><strong>Rendimiento de la inversión: </strong><span class="detail-bol" id="inv_rentable"></span></div>
                                        <div align="center" class="col-12 mb-1 mt-3 text-center verdeTitle" style="font-size:25px;height: 130px;">
                                            <span class="form-label me-2">INVERSIÓN A RECIBIR:</span>
                                            <div class="verdeTitle" id="inv_final" style="font-size: 50px;"></div>
                                        </div>
                                    </div>
                                    <div class="botones-acciones text-center mb-0">
                                        <input type="hidden" name="inv_valor" id="inv_valor2">
                                        <input type="hidden" name="ahorros_salario" id="ahorros_salario" value="<?= $_SESSION['kt_oficina_login_salario'] ?>">
                                        <input type="hidden" name="ahorrostipo_id" id="ahorrostipo_id">
                                        <input type="hidden" name="ahorrostipo_tipovalor" id="ahorrostipo_tipovalor">
                                        <input type="hidden" name="ahorrostipo_minimo" id="ahorrostipo_minimo">
                                        <input type="hidden" name="ahorrostipo_porcentaje" id="ahorrostipo_porcentaje">
                                        <input type="hidden" name="ahorrostipo_interes" id="ahorrostipo_interes">
                                        <input type="hidden" name="ahorrostipo_duracion" id="ahorrostipo_duracion">
                                        <input type="hidden" name="inv_dias" id="inv_dias2">
                                        <button class="btn btn-guardar w-100 mt-2" type="submit">Empezar Solicitud</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>



<script>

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
            $('#alert_valor').html('<div class="alert alert-warning mt-2">El valor ingresado no debe ser inferior al valor permitido: <strong>$ '+minimo.toLocaleString()+'</strong></div>');
            $("#calcular").prop("disabled", true);
        } else {
            $('#alert_valor').html('');
            $("#calcular").prop("disabled", false);
        }

    }

    if (tipo_ahorro == 2) {
        // Metodo por valor minimo
        var ahorrostipo_minimo = $("#ahorrostipo_minimo").val();
        var num1 = parseFloat(ahorrostipo_minimo.replace(/\./g,''));
        var num2 = parseFloat(valor.replace(/\./g,''));

        $('#alert_valor').html('');

        if (num1 > num2) {
            $('#alert_valor').html('<div class="alert alert-warning mt-2">El valor ingresado no debe ser inferior al valor permitido: <strong>$ '+ahorrostipo_minimo.toLocaleString()+'</strong></div>');
            $("#calcular").prop("disabled", true);
        } else {
            $('#alert_valor').html('');
            $("#calcular").prop("disabled", false);
        }
    }

}

function calculo() {

    var meses = parseInt($('#ahorros_duracion').val());
    var capital = parseFloat($("#ahorros_valor").val().replace(/\./g,''));
    var tasa = parseFloat($('#ahorrostipo_interes').val());
    var fecha = $('#ahorros_fecha').val();

    if (!isNaN(meses) && !isNaN(capital) && !isNaN(tasa)) {
        
        var rentabilidadTotal = ( (capital * tasa) / 100 ) * meses;
        var total = capital + rentabilidadTotal;
        
        $("#inv_valor").text("$" + numberF(capital));
        $("#inv_fecha").text(fecha);
        $("#inv_interes").text(tasa+"%");
        $("#inv_dias").text(meses + " Días");
        $("#inv_rentable").text("$" + numberF(rentabilidadTotal));
        $("#inv_final").text("$" + numberF(total));

        $("#inv_valor2").val(numberF(capital));
        $("#inv_dias2").val(meses);

        $("#btn_continuar").removeClass("d-none");

    } else {
        console.log("Por favor, ingresa valores válidos.");
    }
}

function numberF(num) {
    return num.toLocaleString('en-US').replace(/,/g,".");
}

function actualizarOpciones() {
    
    var opcionSeleccionada = $('#ahorrostipo_duracion').val();
    var selectOpciones = $('#ahorros_duracion');
    selectOpciones.empty(); // Limpiar opciones actuales

    if (opcionSeleccionada === '1') {
        var fechaActual = new Date();
        var mesActual = fechaActual.getMonth(); // Mes actual
        var diaActual = fechaActual.getDate(); // Día actual

        // Calcular días restantes del mes actual
        var diasEnMesActual = new Date(fechaActual.getFullYear(), mesActual + 1, 0).getDate();
        var diasRestantes = diasEnMesActual - diaActual + 1;

        // Calcular días restantes del año desde el próximo mes
        var suma = diasRestantes;
        var numMes = 1; // Contador de meses restantes

        for (var m = mesActual + 1; m < 12; m++) {
            numMes++;
            var diasEnMes = new Date(fechaActual.getFullYear(), m + 1, 0).getDate();
            suma += diasEnMes;
        }
        selectOpciones.append('<option value="' + suma + '">' + numMes + (numMes > 1 ? ' meses' : ' mes') + ' (total de días: ' + suma + ')</option>');
    } else if (opcionSeleccionada === '2') {
        var diasPorMes = [
            { valor: 30, mes: 'Enero' },
            { valor: 30, mes: 'Febrero' }, // Ajustar para años bisiestos si es necesario
            { valor: 30, mes: 'Marzo' },
            { valor: 30, mes: 'Abril' },
            { valor: 30, mes: 'Mayo' },
            { valor: 30, mes: 'Junio' },
            { valor: 30, mes: 'Julio' },
            { valor: 30, mes: 'Agosto' },
            { valor: 30, mes: 'Septiembre' },
            { valor: 30, mes: 'Octubre' },
            { valor: 30, mes: 'Noviembre' },
            { valor: 30, mes: 'Diciembre' }
        ];

        var totalDias = 0;
        var numMes = 0;

        // Agregar todas las opciones de días por mes
        $.each(diasPorMes, function(index, mes) {
            numMes++;
            totalDias += mes.valor;
            selectOpciones.append('<option value="' + totalDias + '">' + numMes + (numMes > 1 ? ' meses' : ' mes') + ' (' + totalDias + ' días)</option>');
        });
    }
}

actualizarOpciones();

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
            $('#ahorrostipo_interes').val(res.ahorrostipo_interes);
            $('#ahorrostipo_id').val(res.ahorrostipo_id);
            $('#ahorrostipo_duracion').val(res.ahorrostipo_duracion);               
            vsalario();
            actualizarOpciones();
            $("#btn_continuar").addClass("d-none");
        } else {
            $('#texto_tipo').html('');
            $('#ahorrostipo_tipovalor').val('');
            $('#ahorrostipo_minimo').val('');
            $('#ahorrostipo_porcentaje').val('');
            $('#ahorrostipo_interes').val('');
            $('#ahorrostipo_id').val('');
            $('#ahorrostipo_duracion').val('');
            vsalario();
            actualizarOpciones();
        }
    });
    
}


</script>
