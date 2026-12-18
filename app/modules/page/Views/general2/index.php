<?php echo $this->afiliacion->validacion ?>
<?php if(($this->aprobador->user_id>0) and ($this->afiliacion->validacion=="0" || $this->afiliacion->validacion=="")){ ?>
<div class="container afiliaciones">
    <div class="row">
        <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill">
            <h4 class="m-0"> <strong>DATOS E INFORMACIÓN DEL SOLICITANTE</strong> </h4>
        </div>
    </div>
    <div class="row my-4 py-4 px-2 caja-form">

        <div class="col-md-6 mb-3 align-self-end">
            <label for="nombres">Nombres</label>
            <input disabled type="text" class="form-control" id="nombres" name="nombres"
                value="<?php echo $this->afiliacion->nombres?>">
        </div>
        <div class="col-md-6 mb-3 align-self-end">
            <label for="apellidos">Apellidos</label>
            <input disabled type="text" class="form-control" id="apellidos" name="apellidos"
                value="<?php echo $this->afiliacion->apellidos?>">
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="fecha_nacimiento">Fecha de nacimiento</label>
            <input disabled type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento"
                max="<?php echo (date("Y")-18).date("-m-d"); ?>"
                value="<?php echo $this->afiliacion->fecha_nacimiento?>">
        </div>

        <div class="col-md-3 mb-3 align-self-end">
            <label for="lugar_nacimiento">Lugar de nacimiento</label>
            <select disabled class="form-control" id="lugar_nacimiento" name="lugar_nacimiento">
                <?php foreach ($this->ciudades as $ciudad): ?>
                <?php if($this->afiliacion->lugar_nacimiento==$ciudad->codigo){?> <option selected
                    value="<?php echo $ciudad->codigo; ?>"
                    <?php if($this->ciudad_documento==$ciudad->codigo){ echo 'selected'; } ?>>
                    <?php echo  utf8_encode($ciudad->nombre)." (".utf8_encode($ciudad->departamento).")"; ?></option>
                <?php }?>
                <?php endforeach ?>
            </select>
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="documento">Documento</label>
            <input disabled type="text" class="form-control" id="documento" name="documento"
                value="<?php echo $this->afiliacion->documento?>">
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="tipo_identificacion">Tipo de identificación</label>
            <select disabled class="form-control" id="tipo_identificacion" name="tipo_identificacion" required>
                <option value="<?php echo $this->afiliacion->tipo_identificacion?>">
                    <?php echo $this->afiliacion->tipo_identificacion?></option>
            </select>
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="genero">Género</label>
            <select disabled class="form-control" id="genero" name="genero" required>
                <option value="<?php echo $this->afiliacion->genero?>">
                    <?php if($this->afiliacion->genero=="M"){echo "Masculino";}else{ echo "Femenino";}?></option>

            </select>
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="estado_civil">Estado civil</label>
            <select disabled class="form-control" id="estado_civil" name="estado_civil" required>
                <option value="<?php echo $this->afiliacion->estado_civil?>">
                    <?php echo $this->afiliacion->estado_civil?></option>

            </select>
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="mujer_cabeza_familia">Mujer cabeza de familia</label>
            <select disabled class="form-control" id="mujer_cabeza_familia" name="mujer_cabeza_familia" required>
                <option value="<?php echo $this->afiliacion->mujer_cabeza_familia?>">
                    <?php echo $this->afiliacion->mujer_cabeza_familia?></option>

            </select>
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="personas_cargo">Nº de personas a cargo</label>
            <input disabled type="number" class="form-control" id="personas_cargo" name="personas_cargo"
                value="<?php echo $this->afiliacion->personas_cargo?>">
        </div>
        <div class="col-md-4 mb-3 align-self-end">
            <label for="direccion_residencia">Dirección de residencia</label>
            <input disabled type="text" class="form-control" id="direccion_residencia" name="direccion_residencia"
                value="<?php echo $this->afiliacion->direccion_residencia?>">
        </div>
        <div class="col-md-4 mb-3 align-self-end">
            <label for="barrio">Barrio</label>
            <input disabled type="text" class="form-control" id="barrio" name="barrio"
                value="<?php echo $this->afiliacion->barrio?>">
        </div>
        <div class="col-md-4 mb-3 align-self-end">
            <label for="ciudad">Ciudad</label>
            <select disabled class="form-control" id="ciudad" name="ciudad" required>
                <option value="" selected>Seleccione...</option>
                <?php foreach ($this->ciudades as $ciudad): ?>
                <?php if($this->afiliacion->ciudad==$ciudad->codigo){?> <option selected
                    value="<?php echo $ciudad->codigo; ?>"
                    <?php if($this->ciudad_documento==$ciudad->codigo){ echo 'selected'; } ?>>
                    <?php echo  utf8_encode($ciudad->nombre)." (".utf8_encode($ciudad->departamento).")"; ?></option>
                <?php }?>
                <?php endforeach ?>
            </select>
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="celular">Celular</label>
            <input disabled type="text" class="form-control" id="celular" name="celular"
                value="<?php echo $this->afiliacion->celular?>">
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="reside_vivienda">¿Reside en vivienda?</label>
            <select disabled class="form-control" id="reside_vivienda" name="reside_vivienda">
                <option value="<?php echo $this->afiliacion->reside_vivienda?>">
                    <?php echo $this->afiliacion->reside_vivienda?></option>

            </select>
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="estrato">Estrato</label>
            <select disabled class="form-control" id="estrato" name="estrato">
                <option value="<?php echo $this->afiliacion->estrato?>"><?php echo $this->afiliacion->estrato?></option>

            </select>
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="nivel_estudios">Nivel de estudios</label>
            <select disabled class="form-control" id="nivel_estudios" name="nivel_estudios">
                <option value="<?php echo $this->afiliacion->nivel_estudios?>">
                    <?php echo $this->afiliacion->nivel_estudios?></option>

            </select>
        </div>

        <div class="col-md-4 mb-3 align-self-end">
            <label for="correo">Correo electrónico personal</label>
            <input disabled type="email" class="form-control" id="correo" name="correo"
                value="<?php echo $this->afiliacion->correo?>">
        </div>
        <div class="col-md-4 mb-3 align-self-end">
            <label for="profesion">Profesión</label>
            <input disabled type="text" class="form-control" id="profesion" name="profesion"
                value="<?php echo $this->afiliacion->profesion?>">
        </div>
        <div class="col-md-4 mb-3 align-self-end d-none">
            <label for="envio_correspondencia">Envío de correspondencia</label>
            <input disabled type="text" class="form-control" id="envio_correspondencia" name="envio_correspondencia"
                value="<?php echo $this->afiliacion->envio_correspondencia?>">
        </div>
        <div class="col-md-4 mb-3 align-self-end">
            <label for="referido_nombre">Referido por</label>
            <input disabled type="text" class="form-control" id="referido_nombre" name="referido_nombre"
                value="<?php echo $this->afiliacion->referido_nombre?>">
        </div>
        <div class="col-md-4 mb-3 align-self-end">
            <label for="referido_documento">Documento del referido</label>
            <input disabled type="text" class="form-control" id="referido_documento" name="referido_documento"
                value="<?php echo $this->afiliacion->referido_documento?>">
        </div>

    </div>
    <div class="row">
        <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
            <h4 class="m-0"> <strong>INFORMACIÓN LABORAL</strong> </h4>
        </div>
    </div>
    <div class="row my-4 py-4 px-2 caja-form">

        <div class="col-md-3 mb-3 align-self-end">
            <label for="tipo_vinculacion">Tipo de vinculación</label>
            <select disabled class="form-control" id="tipo_vinculacion" name="tipo_vinculacion">
                <option value="<?php echo $this->afiliacion->tipo_vinculacion?>">
                    <?php echo $this->afiliacion->tipo_vinculacion?></option>

            </select>
            <div class="d-none" id="campo_otro">
                <label>¿Cuál?</label>
                <input disabled type="text" class="form-control" value="">

            </div>
        </div>
        <div class="col-md-3 mb-3 align-self-start">
            <label for="subdireccion_trabajo">Subdirección donde labora</label>
            <input disabled type="text" class="form-control" id="subdireccion_trabajo" name="subdireccion_trabajo"
                value="<?php echo $this->afiliacion->subdireccion_trabajo?>">
        </div>

        <div class="col-md-3 mb-3 align-self-start">
            <label for="dependencia_trabajo">Dependencia donde labora</label>
            <input disabled type="text" class="form-control" id="dependencia_trabajo" name="dependencia_trabajo"
                value="<?php echo $this->afiliacion->dependencia_trabajo?>">
        </div>
        <div class="col-md-3 mb-3 align-self-start">
            <label for="fecha_ingreso">Fecha de ingreso a la entidad</label>
            <input disabled type="date" class="form-control" id="fecha_ingreso" name="fecha_ingreso"
                value="<?php echo $this->afiliacion->fecha_ingreso?>">
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="cargo">Cargo</label>
            <input disabled type="text" class="form-control" id="cargo" name="cargo"
                value="<?php echo $this->afiliacion->cargo?>">
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="sueldo_basico">Sueldo basico</label>
            <input disabled type="number" class="form-control" id="sueldo_basico" name="sueldo_basico"
                value="<?php echo $this->afiliacion->sueldo_basico?>">
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="telefono">Teléfono</label>
            <input disabled type="number" class="form-control" id="telefono" name="telefono"
                value="<?php echo $this->afiliacion->telefono?>">
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="extension">Extensión</label>
            <input disabled type="number" class="form-control" id="extension" name="extension"
                value="<?php echo $this->afiliacion->extension?>">
        </div>
        <div class="col-md-3 mb-3 align-self-end">
                <label for="correo_laboral">Correo electrónico laboral</label>
                <input type="email" class="form-control" id="correo_laboral" name="correo_laboral" value="<?php echo $this->afiliacion->correo_laboral?>">
            </div>
    </div>
    <div class="row">
        <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
            <h4 class="m-0"> <strong>APORTE Y AHORRO MENSUAL </strong> </h4>
        </div>
    </div>
    <div class="row my-4 py-4 px-2 caja-form">
        <div class="col-12">
            <span class="texto-azul2">Autorizo a mi empleador y/o pagador, para que me sea descontado por concepto de
                aporte y ahorro
                permanente, la suma de:</span>
        </div>

        <div class="col-md-12 mb-3 align-self-end d-flex align-items-center mt-2">
            <input disabled type="number" class="form-control col-md-2 me-1" id="suma_aporteahorro"
                name="suma_aporteahorro" value="<?php echo $this->afiliacion->suma_aporteahorro?>"><span
                class="texto-azul2">Correspondiente al (minimo el 3% maximo el 10%) </span><input disabled type="number"
                class="form-control  mx-2 col-md-2" id="porcentaje_aporteahorro" name="porcentaje_aporteahorro" min="3"
                max="10" value="<?php echo $this->afiliacion->porcentaje_aporteahorro?>"> <span class="texto-azul2">de
                mi sueldo básico a partir del mes
                de</span>
        </div>
        <div class="col-md-12 mb-3 align-self-end d-flex align-items-center mt-2">
            <select disabled class="form-control col-md-2 me-1" id="mes_aporteahorro" name="mes_aporteahorro">
                <option value="<?php echo $this->afiliacion->mes_aporteahorro?>">
                    <?php echo $this->afiliacion->mes_aporteahorro?></option>

            </select><span class="texto-azul2">del año en vigencia y sea ajustado anualmente el valor de acuerdo al
                porcentaje autorizado por mí y así dar cumplimiento al Estatuto vigente.</span>
        </div>
    </div>
    <div class="row">
        <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
            <h4 class="m-0"> <strong>AHORRO VOLUNTARIO </strong> </h4>
        </div>
    </div>
    <div class="row my-4 py-4 px-2 caja-form">
        <div class="col-12">
            <span class="texto-azul2">Autorizo a mi empleador y/o pagador, para que me sea descontado por concepto de
                ahorro
                voluntario, la suma de:</span>
        </div>

        <div class="col-md-12 mb-3 align-self-end d-flex align-items-center mt-2">
            <input disabled type="number" class="form-control col-md-2 me-2" id="suma_ahorrovol" name="suma_ahorrovol"
                value="<?php echo $this->afiliacion->suma_ahorrovol?>"><span class="texto-azul2">pesos, a partir del mes
                de </span><select disabled class="form-control col-md-2 mx-2" id="mes_ahorrovol" name="mes_ahorrovol">
                <option value="<?php echo $this->afiliacion->mes_ahorrovol?>">
                    <?php echo $this->afiliacion->mes_ahorrovol?></option>

            </select> <span class="texto-azul2">del año en vigencia.</span>
        </div>

    </div>
    <div class="row">
        <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
            <h4 class="m-0"> <strong>REGISTRO CUENTA DÉBITO AUTOMÁTICO</strong> </h4>
        </div>
    </div>
    <div class="row my-4 py-4 px-2 caja-form">
        <div class="col-md-4 mb-3 align-self-end">
            <label for="cuenta_nomina">Cuenta de nómina Nº</label>
            <input disabled type="text" class="form-control" id="cuenta_nomina" name="cuenta_nomina"
                value="<?php echo $this->afiliacion->cuenta_nomina?>">
        </div>

        <div class="col-md-4 mb-3 align-self-end">
            <label for="banco">Banco</label>
            <input disabled type="text" class="form-control" id="banco" name="banco"
                value="<?php echo $this->afiliacion->banco?>">
        </div>
        <div class="col-md-4 mb-3 align-self-end">
            <label for="tipo_cuenta">Tipo de cuenta</label>
            <select disabled class="form-control" id="tipo_cuenta" name="tipo_cuenta">
                <option value="<?php echo $this->afiliacion->tipo_cuenta?>"><?php echo $this->afiliacion->tipo_cuenta?>
                </option>

            </select>
        </div>
    </div>
    <div class="row">
        <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
            <h4 class="m-0"> <strong>INFORMACIÓN FINANCIERA</strong> </h4>
        </div>
    </div>
    <div class="row my-4 py-4 px-2 caja-form">


        <div class="col-md-4 mb-3 align-self-end">
            <label for="total_activos">Total activos</label>
            <input disabled type="number" class="form-control" id="total_activos" name="total_activos"
                value="<?php echo $this->afiliacion->total_activos?>">
        </div>

        <div class="col-md-4 mb-3 align-self-end">
            <label for="total_pasivos">Total pasivos</label>
            <input disabled type="number" class="form-control" id="total_pasivos" name="total_pasivos"
                value="<?php echo $this->afiliacion->total_pasivos?>">
        </div>
        <div class="col-md-4 mb-3 align-self-end">
            <label for="total_patrimonio">Total patrimonio</label>
            <input disabled type="number" class="form-control" id="total_patrimonio" name="total_patrimonio"
                value="<?php echo $this->afiliacion->total_patrimonio?>">
        </div>
        <div class="col-md-4 mb-3 align-self-end">
            <label for="ingresos_mensuales">Ingresos mensuales (Actividad principal)</label>
            <input disabled type="number" class="form-control" id="ingresos_mensuales" name="ingresos_mensuales"
                value="<?php echo $this->afiliacion->ingresos_mensuales?>">
        </div>
        <div class="col-md-4 mb-3 align-self-end">
            <label for="otros_ingresos">Otros ingresos mensuales</label>
            <input disabled type="number" class="form-control" id="otros_ingresos" name="otros_ingresos"
                value="<?php echo $this->afiliacion->otros_ingresos?>">
        </div>
        <div class="col-md-4 mb-3 align-self-end">
            <label for="egresos_mensuales">Egresos (Gastos) mensuales</label>
            <input disabled type="number" class="form-control" id="egresos_mensuales" name="egresos_mensuales"
                value="<?php echo $this->afiliacion->egresos_mensuales?>">
        </div>
        <div class="col-md-12 d-flex mb-3 align-self-end">
            <label for="descripcion_otros_ingresos" class="col-3">Descripción otros ingresos</label>
            <input disabled type="text" class="form-control" id="descripcion_otros_ingresos"
                value="<?php echo $this->afiliacion->descripcion_otros_ingresos?>">
        </div>
    </div>
    <div class="row">
        <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
            <h4 class="m-0"> <strong>PEP Y OPERACIONES EN MONEDA EXTRANJERA</strong> </h4>
        </div>
    </div>
    <div class="row my-4 py-4 px-2 caja-form">

        <div class="col-md-6 mb-3 align-self-end">
            <label for="poder_publico">¿Por su cargo o actividad ejerce algún grado de poder público?</label>
            <select disabled class="form-control" id="poder_publico" name="poder_publico" required>
                <option value="<?php echo $this->afiliacion->tipo_cuenta?>"><?php echo $this->afiliacion->tipo_cuenta?>
                </option>

            </select>
        </div>
        <div class="col-md-6 mb-3 align-self-end">
            <label for="recursos_publicos">¿Maneja recursos públicos?</label>
            <select disabled class="form-control" id="recursos_publicos" name="recursos_publicos" required>
                <option value="<?php echo $this->afiliacion->recursos_publicos?>">
                    <?php echo $this->afiliacion->recursos_publicos?></option>
            </select>
        </div>
        <div class="col-md-6 mb-3 align-self-end align-self-end">
            <label for="reconocimiento_publico">¿Goza de reconocimiento público?</label>
            <select disabled class="form-control" id="reconocimiento_publico" name="reconocimiento_publico" required>
                <option value="<?php echo $this->afiliacion->reconocimiento_publico?>">
                    <?php echo $this->afiliacion->reconocimiento_publico?></option>
            </select>
        </div>
        <div class="col-md-6 mb-3 align-self-end">
            <label for="familiares">¿Tiene familiares hasta el segundo grado de consanguinidad y afinidad que encajen
                en los escenarios descritos previamente?</label>
            <select disabled class="form-control" id="familiares" name="familiares" required>
                <option value="<?php echo $this->afiliacion->familiares?>"><?php echo $this->afiliacion->familiares?>
                </option>
            </select>
        </div>
        <div class="col-md-6 mb-3 align-self-end">
            <label for="operaciones_moneda_extranjera">¿Realiza operaciones en moneda extranjera?</label>
            <select disabled class="form-control" id="operaciones_moneda_extranjera"
                name="operaciones_moneda_extranjera" required>
                <option value="<?php echo $this->afiliacion->operaciones_moneda_extranjera?>">
                    <?php echo $this->afiliacion->operaciones_moneda_extranjera?></option>
            </select>
        </div>
        <div class="col-md-6 mb-3 align-self-end">
            <label for="cuentas_moneda_extranjera">¿Posee cuentas en moneda extranjera?</label>
            <select disabled class="form-control" id="cuentas_moneda_extranjera" name="cuentas_moneda_extranjera"
                required>
                <option value="<?php echo $this->afiliacion->cuentas_moneda_extranjera?>">
                    <?php echo $this->afiliacion->cuentas_moneda_extranjera?></option>
            </select>
        </div>
        <div class="col-md-p mb-3 align-self-end">
            <label for="banco_pep">Banco</label>
            <input disabled type="text" class="form-control" id="banco_pep" name="banco_pep"
                value="<?php echo $this->afiliacion->banco_pep?>">
        </div>
        <div class="col-md-p mb-3 align-self-end">
            <label for="cuenta_pep">Nº de cuenta</label>
            <input disabled type="text" class="form-control" id="cuenta_pep" name="cuenta_pep"
                value="<?php echo $this->afiliacion->cuenta_pep?>">
        </div>
        <div class="col-md-p mb-3 align-self-end">
            <label for="moneda">Moneda</label>
            <input disabled type="text" class="form-control" id="moneda" name="moneda"
                value="<?php echo $this->afiliacion->moneda?>">
        </div>
        <div class="col-md-p mb-3 align-self-end">
            <label for="ciudad_pep">Ciudad</label>
            <input disabled type="text" class="form-control" id="ciudad_pep" name="ciudad_pep"
                value="<?php echo $this->afiliacion->ciudad_pep?>">
        </div>
        <div class="col-md-p mb-3 align-self-end">
            <label for="pais">País</label>
            <input disabled type="text" class="form-control" id="pais_pep" name="pais_pep"
                value="<?php echo $this->afiliacion->pais_pep?>">
        </div>
    </div>
    <div class="row">
        <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
            <h4 class="m-0"> <strong>DESCRIPCIÓN DEL GRUPO FAMILIAR</strong> </h4>
        </div>
    </div>
    <?php foreach($this->afiliacionGf as $key =>$value){?>
    <div class="row my-4 py-4 px-2 caja-form">
        <div class="col-md-6 mb-3 align-self-end">
            <label for="nombres_familia">Nombres</label>
            <input disabled type="text" class="form-control" id="nombres_familia" name="nombres_familia"
                value="<?php echo $value->nombres_familia?>">
        </div>

        <div class="col-md-6 mb-3 align-self-end">
            <label for="apellidos_familia">Apellidos</label>
            <input disabled type="text" class="form-control" id="apellidos_familia" name="apellidos_familia"
                value="<?php echo $value->apellidos_familia?>">
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="fecha_nacimiento_familia">Fecha de nacimiento</label>
            <input disabled type="date" class="form-control" id="fecha_nacimiento_familia"
                name="fecha_nacimiento_familia" value="<?php echo $value->fecha_nacimiento_familia?>">
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="lugar_nacimiento_familia">Lugar de nacimiento</label>
            <select disabled class="form-control" id="lugar_nacimiento_familia" name="lugar_nacimiento_familia"
                required>
                <option value="" selected>Seleccione...</option>
                <?php foreach ($this->ciudades as $ciudad): ?>
                <?php if($value->lugar_nacimiento_familia==$ciudad->codigo){?> <option selected
                    value="<?php echo $ciudad->codigo; ?>"
                    <?php if($this->ciudad_documento==$ciudad->codigo){ echo 'selected'; } ?>>
                    <?php echo  utf8_encode($ciudad->nombre)." (".utf8_encode($ciudad->departamento).")"; ?></option>
                <?php }?>
                <?php endforeach ?>
            </select>
        </div>

        <div class="col-md-3 mb-3 align-self-end">
            <label for="documento_familia">Documento</label>
            <input disabled type="text" class="form-control" id="documento_familia" name="documento_familia"
                value="<?php echo $value->documento_familia?>">
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="tipo_identificacion_familia">Tipo de identificación</label>
            <select disabled class="form-control" id="tipo_identificacion_familia" name="tipo_identificacion_familia">
                <option value="<?php echo $value->tipo_identificacion_familia?>">
                    <?php echo $value->tipo_identificacion_familia?></option>

            </select>
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="parentesco_familia">Parentesco</label>
            <input disabled type="text" class="form-control" id="parentesco_familia" name="parentesco_familia"
                value="<?php echo $value->parentesco_familia?>">
        </div>
        <div class="col-md-5 mb-3 align-self-end">
            <label for="devolucion_fallecimiento">% devolución aportes y ahorro en caso de fallecimiento</label>
            <input disabled type="number" class="form-control" id="devolucion_fallecimiento"
                name="devolucion_fallecimiento" value="<?php echo $value->devolucion_fallecimiento?>">
        </div>

    </div>
    <?php } ?>
    <div class="row">
        <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
            <h4 class="m-0"> <strong>REFERENCIAS FAMILIARES</strong> </h4>
        </div>
    </div>
    <div class="row my-4 py-4 px-2 caja-form">
        <div class="col-md-6 mb-3 align-self-end">
            <label for="nombres_referencias_familiares">Nombres</label>
            <input disabled type="text" class="form-control" id="nombres_referencias_familiares"
                name="nombres_referencias_familiares"
                value="<?php echo $this->afiliacion->nombres_referencias_familiares?>">
        </div>
        <div class="col-md-6 mb-3 align-self-end">
            <label for="apellidos_referencias_familiares">Apellidos</label>
            <input disabled type="text" class="form-control" id="apellidos_referencias_familiares"
                name="apellidos_referencias_familiares"
                value="<?php echo $this->afiliacion->apellidos_referencias_familiares?>">
        </div>
        <div class="col-md-6 mb-3 align-self-end">
            <label for="celular_referencias_familiares">Celular</label>
            <input disabled type="text" class="form-control" id="celular_referencias_familiares"
                name="celular_referencias_familiares"
                value="<?php echo $this->afiliacion->celular_referencias_familiares?>">
        </div>
        <div class="col-md-6 mb-3 align-self-end">
            <label for="parentesco_referencias_familiares">Parentesco</label>
            <input disabled type="text" class="form-control" id="parentesco_referencias_familiares"
                name="parentesco_referencias_familiares"
                value="<?php echo $this->afiliacion->parentesco_referencias_familiares?>">
        </div>
    </div>
    <div class="row">
        <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
            <h4 class="m-0"> <strong>REFERENCIAS PERSONALES</strong> </h4>
        </div>
    </div>
    <div class="row my-4 py-4 px-2 caja-form">
        <div class="col-md-6 mb-3 align-self-end">
            <label for="nombres_referencias_personales">Nombres</label>
            <input disabled type="text" class="form-control" id="nombres_referencias_personales"
                name="nombres_referencias_personales"
                value="<?php echo $this->afiliacion->nombres_referencias_personales?>">
        </div>
        <div class="col-md-6 mb-3 align-self-end">
            <label for="apellidos_referencias_personales">Apellidos</label>
            <input disabled type="text" class="form-control" id="apellidos_referencias_personales"
                name="apellidos_referencias_personales"
                value="<?php echo $this->afiliacion->apellidos_referencias_personales?>">
        </div>
        <div class="col-md-6 mb-3 align-self-end">
            <label for="celular_referencias_personales">Celular</label>
            <input disabled type="text" class="form-control" id="celular_referencias_personales"
                name="celular_referencias_personales"
                value="<?php echo $this->afiliacion->celular_referencias_personales?>">
        </div>
        <div class="col-md-6 mb-3 align-self-end">
            <label for="parentesco_referencias_personales">Parentesco</label>
            <input disabled type="text" class="form-control" id="parentesco_referencias_personales"
                name="parentesco_referencias_personales"
                value="<?php echo $this->afiliacion->parentesco_referencias_personales?>">
        </div>
    </div>
    <div class="row">
        <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
            <h4 class="m-0"> <strong>AUTORIZACIONES</strong> </h4>
        </div>
    </div>
    <div class="row my-4 py-4 px-2 caja-form">
        <div class="col-md-12 mb-3">
            <span class="texto-azul2">AL EMPLEADOR Y/O PAGADOR: Autorizo a mi actual o futuro empleador y/o pagador,
                para que descuente
                periódicamente, de los derechos económicos que resulten a mi favor y transfiera al Fondo de
                Empleados
                FESDIS las sumas de dinero qu adeude a este por conceptos de aportes sociales, ahorros,
                contribuciones
                ordinarias y extraordinarias y demás obligaciones a que haya lugar en razón al vínculo de asociación
                así
                surgido. En el evento de no verificarse el descuento acá</span>
        </div>
        <div class="form-check checkbox col-md-12  mb-3 d-flex justify-content-center mt-2">
            <label class="container-radio">Autorizo
                <input disabled checked type="checkbox" class="form-check-input" name="autorizaciones" value="0"
                    id="autorizaciones" required>
                <span class="checkmark"></span>
            </label>
        </div>
    </div>
    <div class="row">
        <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
            <h4 class="m-0"> <strong>DECLARACIÓN VOLUNTARIA DE ORIGEN DE FONDOS Y ACTIVIDADES LÍCITAS</strong> </h4>
        </div>
    </div>
    <div class="row my-4 py-4 px-2 caja-form">
        <div class="col-md-12 mb-3">
            <span class="texto-azul2">1. Declaro que los recursos o bienes descritos en el formato de vinculación
                y/o
                actualizacion de datos del Fondo de empleados FESDIS, proviene de actividades lícitas, de
                conformidad
                con la normatividad colombiana. 2. Que no admitiré que tercerso efectúen depósitos en mis cuentas de
                fondos, provenientes de las actividades</span>
        </div>
        <div class="form-check checkbox col-md-12  mb-3 d-flex justify-content-center mt-2">
            <label class="container-radio">Autorizo
                <input disabled checked type="checkbox" class="form-check-input" name="declaracion" value="0"
                    id="declaracion" required>
                <span class="checkmark"></span>
            </label>
        </div>
    </div>
    <div class="row my-4 py-4 px-2 caja-form">
        <div class="col-12">
            <p class="color-verde">Como constancia de haber leído y aceptado lo anterior, declaro que la informacion
                que he suministrado es exacta en todas sus partes y me obligo a confirmar los datos suministrados y
                actualizarlo anualmente</p>
        </div>
        <div class="col-md-6 mb-3 align-self-end">
            <label for="autorizacion_nombres">Nombres</label>
            <input disabled type="text" class="form-control" id="autorizacion_nombres" name="autorizacion_nombres"
                value="<?php echo $this->afiliacion->autorizacion_nombres?>" required>
        </div>
        <div class="col-md-6 mb-3 align-self-end">
            <label for="autorizacion_cedula">CC</label>
            <input disabled type="text" class="form-control" id="autorizacion_cedula" name="autorizacion_cedula"
                value="<?php echo $this->afiliacion->autorizacion_cedula?>" required>
        </div>
        <div class="col-md-6 mb-3 align-self-end">
            <label for="autorizacion_expedicion">Lugar de expedición</label>
            <input disabled type="text" class="form-control" id="autorizacion_expedicion" name="autorizacion_expedicion"
                value="<?php echo $this->afiliacion->autorizacion_expedicion?>" required>
        </div>
        <div class="form-check checkbox col-md-6 d-flex mb-3 justify-content-end mt-2 align-self-end">
            <label class="container-radio">Autorizo
                <input disabled checked type="checkbox" class="form-check-input" name="declaracion" value="0"
                    id="declaracion" required>
                <span class="checkmark"></span>
            </label>
        </div>
    </div>
    <div class="row">
        <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
            <h4 class="m-0"> <strong>DOCUMENTOS</strong> </h4>
        </div>
    </div>
    <div class="row my-4 py-4 px-2 caja-form">

        <div class="col-md-1 mb-3 align-self-start">
            <span class="color-verde">Requisitos:</span>
        </div>
        <div class="col-md-11 ps-4 mb-3 align-self-end">
            <div class="col-12">
                <p class="color-verde">* Funcionarios de Planta: Fotocopia legible al 150 % del documento de identidad y certificación laboral.<br>
                    * Contratistas: Fotocopia legible al 150 % del documento de identidad y contrato con registro de firmas digitales.
                </p>
            </div>
               <?php if($this->afiliacion->archivo_cedula!=""){ ?>
            <div class="row col-12 mb-3">
                <div class="col-md-3 align-self-center">
                    <span class="color-verde">Documento de identidad</span>
                </div>
                <div class="col-md-9" id="">
                    <a class="btn btn-azul" href="/files/<?php echo $this->afiliacion->archivo_cedula?>"
                        target="_blank">Clic para ver el documento</a>
                </div>
            </div>
            <?php }?>
              <?php if($this->afiliacion->archivo_desprendible!=""){ ?>
            <div class="row col-12 mb-3">
                <div class="col-md-3 align-self-center">
                    <span class="color-verde">Certificación laboral (funcionarios de Planta) - Contrato con registro de firmas digitales (Contratistas)</span>
                </div>
                <div class="col-md-9" id="">
                    <a class="btn btn-azul" href="/files/<?php echo $this->afiliacion->archivo_desprendible?>"
                        target="_blank">Clic para ver el documento</a>
                </div>
            </div>
               <?php }?>
               <?php if($this->afiliacion->archivo_contrato!=""){ ?>
            <div class="row col-12 mb-3">
                <div class="col-md-3 align-self-center">
                    <span class="color-verde">Último desprendible de pago</span>
                </div>
                <div class="col-md-9" id="">
                    <a class="btn btn-azul" href="/files/<?php echo $this->afiliacion->archivo_contrato?>"
                        target="_blank">Clic para ver el documento</a>

                </div>
            </div>
             <?php }?>
        </div>
    </div>
    <?php if(count($this->existe) == 0){ ?>
    <form class="mt-4" method="post" action="/page/general2/guardar">
        <?php if($this->aprobador->user_level==13){?>
            <div id="signatureShow" class="d-flex align-items-baseline">
                <span class="me-2 font-weight-bold">Firma: </span>
                <h1 id="default"></h1>
            </div>
            <div class="fecha_firma mb-3">
                <span class="font-weight-bold">Fecha: </span><span> <?php echo date("Y-m-d");  ?></span>
            </div>
            <div class="form-group row align-items-center">
                <label for="signature" class="mb-0 me-2">Nombre</label>
                <input type="text" class="form-control col-md-4" name="firma" id="signature"
                    placeholder="Ingrese su nombre" onkeyup="showSignature()" required>
                <a href="#" class="col-md-3 btn btn-font" data-bs-toggle="modal" data-bs-target="#exampleModal">Escoja el
                    estilo
                    de la firma</a>
            </div>
        
        <div class="row form-group formulario caja-formulario">
            <div class="col-md-6 col-lg-3"><label>Validador:</label><br><span
                    class="negro"><?php echo $this->aprobador->user_names; ?></span></div>
            <div class="col-md-6 col-lg-3"><label>Revisado</label>
                <select name="aprobacion" class="form-control" required>
                    <option value="" <?php if($this->aprobacion==""){ echo 'selected';} ?>></option>
                    <option value="1" <?php if($this->aprobacion=="1"){ echo 'selected';} ?>>SI</option>
                </select>
            </div>
           
        </div>
      
        <?php } ?>
        <input type="hidden" name="font" id="font-input" value="default">
        <input type="hidden" name="id" value="<?php echo $_GET["id"]?>">
        <input type="hidden" name="f" value="<?php echo $_GET["f"]?>">
        <input name="fecha" type="hidden" value="<?php echo date("Y-m-d H:i:s") ?>" />
        <input name="usuario" type="hidden" value="<?php echo $this->aprobador->user_id; ?>" />
        <div class="text-center my-5">
            <button type="submit" name="submit" value="aprobar" class="btn btn-send-signature">Enviar</button>
        </div>
    </form>
    <?php } else {?>
    <div class="col-12 text-center">Usted ya dio su opinión respecto al crédito</div>
    <?php } ?>

    <?php } else { ?>
    <?php if($this->afiliacion->validacion=="1" or $this->afiliacion->validacion=="4"){ ?>
    <div class="col-lg-12">

        <div align="center"><?php echo $this->tabla; ?></div>
        <br>
        <p align="center">La solicitud cambió de estado a:
            <b><?php echo $this->validaciones[$this->afiliacion->validacion]; ?></b> el
            <b><?php echo $this->afiliacion->fecha_validacion; ?></b>
        </p>
    </div>
    <?php } ?>
    <?php } ?>
</div>
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Font</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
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
                    <button type="button" class="btn btn-primary" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function showSignature() {
    var signature = $("#signature").val();
    $("#signatureShow h1").text(signature);
}
</script>
<script type="text/javascript">
$(document).ready(function() {
    $("input[name=font-radio]").click(function() {
        $("#signatureShow h1").attr('id', $(this).val());
        $("#font-input").val($(this).val());
    });
});
</script>