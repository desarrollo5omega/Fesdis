<?php if ($_SESSION["codigo_valido"] == "" || $_SESSION["codigo_valido"] == "0") { ?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="card mt-5">
                <div class="card-body">
                    <div class="alert alert-danger d-flex justify-content-center align-items-center" role="alert">
                        <h2><i class="fas fa-exclamation-triangle"></i> PAGINA RESTRINGIDA</h2>
                    </div>
                </div>            
            </div>
        </div>
    </div>
</div>
<?php } else { ?>
    <div class="text-left color-azul-oscuro mb-2 step-bck pb-2 pt-3">
        <div class="container">
            <div class="row">
                <div class="col-6">
                    <span class="font-weight-bold">CÓDIGO: FO-GS/AC-03</span>
                </div>
                <div class="col-6 d-flex justify-content-end">
                    <span class="font-weight-bold">VERSIÓN: 1</span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="container">
    
        <form class="row g-3 needs-validation mt-4" novalidate action="/cliente/registro/insert" method="post" enctype="multipart/form-data" onsubmit="return validarCorreo(),validarDocumento()" id="form">
    
            <input type="hidden" name="id" value="<?php echo $this->cl->id ?>">
            <input type="hidden" name="csrf" value="<?= $this->csrf ?>">
            <input type="hidden" name="csrf_section" value="<?= $this->csrf_section ?>">
    
            <div class="row my-3 pt-3 px-3 caja-form">
                <div class="col-3 mb-3">
                    <label for="cliente_fecha" class="form-label">Fecha</label>
                    <input input type="date" class="form-control" placeholder="yyyy-mm-dd"
                        pattern="(?:19|20)[0-9]{2}-(?:(?:0[1-9]|1[0-2])-(?:0[1-9]|1[0-9]|2[0-9])|(?:(?!02)(?:0[1-9]|1[0-2])-(?:30))|(?:(?:0[13578]|1[02])-31))"
                        id="cliente_fecha" name="cliente_fecha" required oninvalid="invalidInput(this);"  value="<?php echo $this->cl->cliente_fecha ?>">
                </div>
                <div class="col-6 mb-3">
                    <label for="aperturta_solicitud">Tipo de solicitud</label>
                    <div class="d-flex col-9 fondoCampos opcionesRadios">
                        <div class="col-lg-4">
                            <input class="form-check-input" type="radio" value="Ingreso" id="ingreso" name="cliente_ingreso" <?php if($this->for->cliente_ingreso == 'Ingreso'){ echo 'checked'; } ?> required checked>
                            <label class="form-check-label" for="ingreso">Ingreso</label>
                        </div>
    
                        <div class="col-lg-4">
                            <input class="form-check-input" type="radio" value="Actualizacion" id="actualizacion" name="cliente_ingreso" <?php if($this->for->cliente_ingreso == 'Actualizacion'){ echo 'checked'; } ?> disabled>
                            <label class="form-check-label" for="actualizacion">Actualización</label>
                        </div>
                        <div class="col-lg-4"></div>
                    </div>
                </div>
                <div class="col-3"></div>
                <div class="col-4 mb-3 align-self-end">
                    <label for="cliente_departamento" class="form-label">Departamento </label>
                    <select id="cliente_departamento" class="form-select" name="cliente_departamento" required onchange='cambiar_datos();'>
                    <option value="" selected>Departamento</option>
                    <?php foreach ($this->departamentos as $key => $value) { ?>
                        <option value="<?php echo $value->StateId ?>"
                        <?php if ($this->cl->cliente_departamento == $value->StateId) {
                            echo " selected ";
                        } ?>>
                        <?php echo $value->Description ?></option>
                    <?php } ?>
                    </select>
                </div>
                <div class="col-4 mb-3 align-self-end">
                    <label for="cliente_ciudad" class="form-label">Ciudad</label>
                    <select class="form-select" id="cliente_ciudad" name="cliente_ciudad" required oninvalid="invalidInput(this);">
                        <option value="" selected>Seleccione...</option>
                        <?php foreach ($this->ciudades as $ciudad): ?>
                            <option value="<?php echo $ciudad->CityId; ?>"
                            <?php if ($this->cl->cliente_ciudad == $ciudad->CityId) {
                                echo 'selected';
                            } ?>>
                            <?php echo utf8_encode($ciudad->Municipio) . " (" . utf8_encode($ciudad->Departamento) . ")"; ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="col-4 mb-3 align-self-end">
                    <label for="tipo_solicitud" class="form-label">Asesor Comercial</label>
                    <select class="form-select" id="solicitud_asignado" name="solicitud_asignado" required>
                        <option value="16" >Ninguno</option>
                        <?php foreach($this->entrevistadores as $e): ?>
                        <option value="<?php echo $e->user_id ?>" <?php if($this->cl->solicitud_asignado == $e->user_id){ echo 'selected'; } ?>><?php echo $e->user_names ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
    
            <div class="row my-4">
                <div class="col-12 d-flex">
                    <span class="titulo-section">INFORMACIÓN GENERAL</span>
                    <hr class="title-line">
                </div>
            </div>
    
            <div class="row my-3 py-4 px-2 caja-form">
    
                <div class="col-6 mb-3">
                    <label for="cliente_nombre" class="form-label">Nombre o Razon Social</label>
                    <input type="text" class="form-control solotexto" id="cliente_nombre" name="cliente_nombre" required oninvalid="invalidInput(this);" value="<?php echo $this->af->cliente_nombre ?>">
                    <div class="help-block with-errors"></div>
                </div>
                <div class="col-3 mb-3">
                    <label for="cliente_documento" class="form-label">NIT o C.C</label>
                    <input type="number" pattern="[0-9]" class="form-control" id="cliente_documento" name="cliente_documento" onkeyup="valerrores();" required oninvalid="invalidInput(this);" value="<?php echo $this->af->cliente_documento ?>">
                    <small id="" class="errorusuario text-danger d-none pt-2" role="alert">Usted ya ha realizado una solicitud con este número de documento</small>
                </div>
                <div class="col-3 mb-3">
                    <label for="cliente_direccion" class="form-label">Dirección</label>
                    <input type="text" class="form-control" id="cliente_direccion" name="cliente_direccion" required
                        oninvalid="invalidInput(this);" value="<?php echo $this->af->cliente_direccion ?>">
                </div>
                <div class="col-3 mb-3">
                    <label for="cliente_telefono" class="form-label">Teléfono fijo</label>
                    <input type="" class="form-control" id="cliente_telefono" name="cliente_telefono" required
                        pattern="[0-9]{7}" placeholder="Ingrese un número de 7 dígitos" oninvalid="invalidInput(this);" value="<?php echo $this->af->cliente_telefono ?>" maxlength="7" onkeypress="return isNumberKey(event)">
                </div>
                <div class="col-3 mb-3">
                    <label for="celular" class="form-label">Celular</label>
                    <input type="text" class="form-control" id="cliente_celular" name="cliente_celular" pattern="[0-9]{10}"
                        placeholder="Ingrese un número de 10 dígitos" required oninvalid="invalidInput(this);" value="<?php echo $this->af->cliente_celular ?>" maxlength="10" onkeypress="return isNumberKey(event)">
                </div>
                <div class="col-3 mb-3">
                    <label for="cliente_objetivo" class="form-label">Objetivo social</label>
                    <input type="text" class="form-control" id="cliente_objetivo" name="cliente_objetivo" required
                        oninvalid="invalidInput(this);" value="<?php echo $this->af->cliente_objetivo ?>">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="cliente_ciiu" class="form-label">Código CIIU</label>
                    <input type="text" class="form-control" id="cliente_ciiu" name="cliente_ciiu" readonly oninvalid="invalidInput(this);" value="0010">
                </div>
            </div>
    
            <div class="row my-4">
                <div class="col-12 d-flex">
                    <span class="titulo-section">PRODUCTOS Y/O SERVICIOS A SUMINISTRAR</span>
                    <hr class="title-line">
                </div>
            </div>
    
            <div class="row my-3 py-4 px-2 caja-form">
                <div class="col-3">
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="cliente_servicio[]" id="salud_belleza" value="Salud y Belleza">
                        <label class="form-check-label" for="salud_belleza">Salud y Belleza</label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="cliente_servicio[]" id="cultura_recreacion" value="Cultura y Recreación">
                        <label class="form-check-label" for="cultura_recreacion">Cultura y Recreación</label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="cliente_servicio[]" id="electrodomesticos" value="Electrodomésticos">
                        <label class="form-check-label" for="electrodomesticos">Electrodomésticos</label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="cliente_servicio[]" id="telefonia_celular" value="Telefonía Celular">
                        <label class="form-check-label" for="telefonia_celular">Telefonía Celular</label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="cliente_servicio[]" id="turismo" value="Turismo">
                        <label class="form-check-label" for="turismo">Turismo</label>
                    </div>
                </div>
                <div class="col-3">
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="cliente_servicio[]" id="educacion" value="Educación">
                        <label class="form-check-label" for="educacion">Educación</label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="cliente_servicio[]" id="seguros" value="Seguros">
                        <label class="form-check-label" for="seguros">Seguros</label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="cliente_servicio[]" id="medicina_prepagada" value="Medicina Prepagada">
                        <label class="form-check-label" for="medicina_prepagada">Medicina Prepagada</label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="cliente_servicio[]" id="medico_casa" value="Médico en Casa">
                        <label class="form-check-label" for="medico_casa">Médico en Casa</label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="cliente_servicio[]" id="vehiculos" value="Vehículos">
                        <label class="form-check-label" for="vehiculos">Vehículos</label>
                    </div>
                </div>
                <div class="col-3">
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="cliente_servicio[]" id="proyectos_vivienda" value="Proyectos de Vivienda">
                        <label class="form-check-label" for="proyectos_vivienda">Proyectos de Vivienda</label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="cliente_servicio[]" id="plataforma_informacion" value="Plataforma de Información">
                        <label class="form-check-label" for="plataforma_informacion">Plataforma de Información</label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="cliente_servicio[]" id="soporte_tics" value="Soporte Técnico TIC's">
                        <label class="form-check-label" for="soporte_tics">Soporte Técnico TIC's</label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="cliente_servicio[]" id="consultoria" value="Consultoría">
                        <label class="form-check-label" for="consultoria">Consultoría</label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="cliente_servicio[]" id="capacitacion" value="Capacitación">
                        <label class="form-check-label" for="capacitacion">Capacitación</label>
                    </div>
                </div>
                <div class="col-3">
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="cliente_servicio[]" id="auditoria" value="Auditoría">
                        <label class="form-check-label" for="auditoria">Auditoría</label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="cliente_servicio[]" id="cobranzas" value="Cobranzas">
                        <label class="form-check-label" for="cobranzas">Cobranzas</label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="cliente_servicio[]" id="ips" value="IPS">
                        <label class="form-check-label" for="ips">IPS</label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="cliente_servicio[]" id="otro" value="otro">
                        <label class="form-check-label" for="otro">Otro:</label>
                    </div>
                    <div class="form-group d-none" id="otro_texto">
                        <input type="text" class="form-control mt-2" name="cliente_servicio_otro" placeholder="Especifique" value="">
                    </div>
                </div>
                <div class="alert alert-danger" role="alert">
                    Por favor selecciona al menos un servicio.
                </div>
            </div>
            
            <div class="row my-4">
                <div class="col-12 d-flex">
                    <span class="titulo-section">REPRESENTANTE LEGAL</span>
                    <hr class="title-line">
                </div>
            </div>
    
            <div class="row my-3 py-4 px-2 caja-form">
                <div class="col-3 mb-3">
                    <label class="form-label" for="cliente_representante">Nombres</label>
                    <input type="text" class="form-control" id="cliente_representante" name="cliente_representante" required value="<?= $this->af->cliente_representante ?>">
                </div>
                <div class="col-3 mb-3">
                    <label class="form-label" for="cliente_representante_documento">No. Documento</label>
                    <input type="text" class="form-control" id="cliente_representante_documento" name="cliente_representante_documento" required value="<?= $this->af->cliente_representante_documento ?>">
                </div>
                <div class="col-3 mb-3">
                    <label for="cliente_representante_correo" class="form-label">Correo electrónico</label>
                    <input type="email" class="form-control" id="cliente_representante_correo" name="cliente_representante_correo" value="<?php echo $this->af->cliente_representante_correo ?>" required>
                </div>
                <div class="col-3 mb-3">
                    <label for="cliente_representante_celular" class="form-label">Celular</label>
                    <input type="text" class="form-control" id="cliente_representante_celular" name="cliente_representante_celular" pattern="[0-9]{10}"
                        placeholder="Ingrese un número de 10 dígitos" required oninvalid="invalidInput(this);" value="<?php echo $this->af->cliente_representante_celular ?>" maxlength="10" onkeypress="return isNumberKey(event)">
                </div>
            </div>
    
            <div class="row my-4">
                <div class="col-12 d-flex">
                    <span class="titulo-section">CONTACTO PARA LOS PAGOS</span>
                    <hr class="title-line">
                </div>
            </div>
    
            <div class="row my-3 py-4 px-2 caja-form">
                <div class="col-3 mb-3">
                    <label class="form-label" for="cliente_contacto">Nombres</label>
                    <input type="text" class="form-control" id="cliente_contacto" name="cliente_contacto" required value="<?= $this->af->cliente_contacto ?>">
                </div>
                <div class="col-3 mb-3">
                    <label class="form-label" for="cliente_contacto_documento">No. Documento</label>
                    <input type="text" class="form-control" id="cliente_contacto_documento" name="cliente_contacto_documento" required value="<?= $this->af->cliente_contacto_documento ?>">
                </div>
                <div class="col-3 mb-3">
                    <label for="cliente_contacto_correo" class="form-label">Correo electrónico</label>
                    <input type="email" class="form-control" id="cliente_contacto_correo" name="cliente_contacto_correo" value="<?php echo $this->af->cliente_contacto_correo ?>" required>
                </div>
                <div class="col-3 mb-3">
                    <label for="cliente_contacto_celular" class="form-label">Celular</label>
                    <input type="text" class="form-control" id="cliente_contacto_celular" name="cliente_contacto_celular" pattern="[0-9]{10}"
                        placeholder="Ingrese un número de 10 dígitos" required oninvalid="invalidInput(this);" value="<?php echo $this->af->cliente_contacto_celular ?>" maxlength="10" onkeypress="return isNumberKey(event)">
                </div>
            </div>
            
            <div class="row my-4">
                <div class="col-12 d-flex">
                    <span class="titulo-section">INFORMACIÓN TRIBUTARIA</span>
                    <hr class="title-line">
                </div>
            </div>
    
            <div class="row my-3 py-4 px-2 caja-form">
                <div class="col-3 mb-3 align-self-end">
                    <label for="cliente_autoretenedor" class="form-label">Autoretenedor</label>
                    <select class="form-select" id="cliente_autoretenedor" name="cliente_autoretenedor" onchange="pep(this)" required oninvalid="invalidInput(this);">
                    <option value="">Seleccione..</option>
                    <option value="SI" <?php if($this->af->cliente_autoretenedor == 'SI'){ echo 'selected'; } ?> >SI</option>
                    <option value="NO" <?php if($this->af->cliente_autoretenedor == 'NO'){ echo 'selected'; } ?> >NO</option>
                    </select>
                </div>
                <div class="col-3 mb-3">
                    <label class="form-label" for="cliente_autoretenedor_resolucion">Resolución No.</label>
                    <input type="text" class="form-control" id="cliente_autoretenedor_resolucion" name="cliente_autoretenedor_resolucion" required value="<?= $this->af->cliente_autoretenedor_resolucion ?>">
                </div>
                <div class="col-3 mb-3 align-self-end">
                    <label for="cliente_contribuyente" class="form-label">Gran Contribuyente</label>
                    <select class="form-select" id="cliente_contribuyente" name="cliente_contribuyente" onchange="pep(this)" required oninvalid="invalidInput(this);">
                    <option value="">Seleccione..</option>
                    <option value="SI" <?php if($this->af->cliente_contribuyente == 'SI'){ echo 'selected'; } ?> >SI</option>
                    <option value="NO" <?php if($this->af->cliente_contribuyente == 'NO'){ echo 'selected'; } ?> >NO</option>
                    </select>
                </div>
                <div class="col-3 mb-3">
                    <label class="form-label" for="cliente_contribuyente_resolucion">Resolución No.</label>
                    <input type="text" class="form-control" id="cliente_contribuyente_resolucion" name="cliente_contribuyente_resolucion" required value="<?= $this->af->cliente_contribuyente_resolucion ?>">
                </div>
                <div class="col-3 mb-3 align-self-end">
                    <label for="cliente_responsable_ventas" class="form-label">Responsable Impuesto a las Ventas</label>
                    <select class="form-select" id="cliente_responsable_ventas" name="cliente_responsable_ventas" onchange="pep(this)" required oninvalid="invalidInput(this);">
                    <option value="">Seleccione..</option>
                    <option value="SI" <?php if($this->af->cliente_responsable_ventas == 'SI'){ echo 'selected'; } ?> >SI</option>
                    <option value="NO" <?php if($this->af->cliente_responsable_ventas == 'NO'){ echo 'selected'; } ?> >NO</option>
                    </select>
                </div>
                <div class="col-3 mb-3 align-self-end">
                    <label for="cliente_retencion" class="form-label">Sujeto de retencion</label>
                    <select class="form-select" id="cliente_retencion" name="cliente_retencion" onchange="pep(this)" required oninvalid="invalidInput(this);">
                    <option value="">Seleccione..</option>
                    <option value="SI" <?php if($this->af->cliente_retencion == 'SI'){ echo 'selected'; } ?> >SI</option>
                    <option value="NO" <?php if($this->af->cliente_retencion == 'NO'){ echo 'selected'; } ?> >NO</option>
                    </select>
                </div>
                <div class="col-3 mb-3 align-self-end">
                    <label for="cliente_regimen" class="form-label">Régimen Impuesto a las Ventas</label>
                    <select class="form-select" id="cliente_regimen" name="cliente_regimen" onchange="pep(this)" required oninvalid="invalidInput(this);">
                    <option value="">Seleccione..</option>
                    <option value="Simplificado" <?php if($this->af->cliente_regimen == 'Simplificado'){ echo 'selected'; } ?> >Simplificado</option>
                    <option value="Comun" <?php if($this->af->cliente_regimen == 'Comun'){ echo 'selected'; } ?> >Común</option>
                    </select>
                </div>
            </div>
    
            <div class="row my-4">
                <div class="col-12 d-flex">
                    <span class="titulo-section">REFERENCIAS COMERCIALES</span>
                    <hr class="title-line">
                </div>
            </div>
    
            <div class="row my-3 py-4 px-2 caja-form">
                <div class="col-lg-3 my-1">
                    <div class="fondo-gris p-1 text-center">
                        <h6 class="m-0"> <strong>EMPRESA</strong> </h6>
                    </div>
                </div>
                <div class="col-lg-3 my-1">
                    <div class="fondo-gris p-1 text-center">
                        <h6 class="m-0"> <strong>DIRECCIÓN</strong> </h6>
                    </div>
                </div>
                <div class="col-lg-3 my-1">
                    <div class="fondo-gris p-1 text-center">
                        <h6 class="m-0"> <strong>CIUDAD</strong> </h6>
                    </div>
                </div>
                <div class="col-lg-3 my-1">
                    <div class="fondo-gris p-1 text-center">
                        <h6 class="m-0"> <strong>TELÉFONO</strong> </h6>
                    </div>
                </div>
                <?php  for ($i = 0; $i < 2; $i++) { ?>
                <div class="col-lg-3 my-1">
                    <input type="text" class="form-control" id="cliente_referencia_empresa_<?= $i ?>" name="cliente_referencia_empresa[]">
                </div>
                <div class="col-lg-3 my-1">
                    <input type="text" class="form-control" id="cliente_referencia_direccion<?= $i ?>" name="cliente_referencia_direccion[]">
                </div>
                <div class="col-lg-3 my-1">
                    <input type="text" class="form-control" id="cliente_referencia_ciudad<?= $i ?>" name="cliente_referencia_ciudad[]">
                </div>
                <div class="col-lg-3 my-1">
                    <input type="text" class="form-control" id="cliente_referencia_telefono<?= $i ?>" name="cliente_referencia_telefono[]" pattern="[0-9]{10}"
                    placeholder="Ingrese un número de 10 dígitos">
                </div>
                <?php } ?>
            </div>
    
            <div class="row my-4">
                <div class="col-12 d-flex">
                    <span class="titulo-section">FORMA DE PAGO</span>
                    <hr class="title-line">
                </div>
            </div>
    
            <div class="row my-3 py-4 px-2 caja-form">
    
    
                <div class="col-3 mb-3">
                    <label for="aperturta_solicitud">Contado</label>
                    <div class="row opcionesRadios">
                        <div class="col-lg-12">
                            <input class="form-check-input" type="radio" value="Contado" id="contado" name="cliente_pago" <?php if($this->af->cliente_pago == 'Contado'){ echo 'checked'; } ?> required>
                            <label class="form-check-label" for="contado">Contado</label>
                        </div>
                    </div>
                </div>
                <div class="col-5 mb-3">
                    <label for="aperturta_solicitud">Credito</label>
                    <div class="row opcionesRadios">
                        <div class="col-lg-4">
                            <input class="form-check-input" type="radio" value="30 Días" id="30" name="cliente_pago" <?php if($this->af->cliente_pago == '30'){ echo 'checked'; } ?>>
                            <label class="form-check-label" for="30">30 Días</label>
                        </div>
                        <div class="col-lg-4">
                            <input class="form-check-input" type="radio" value="60 Días" id="60" name="cliente_pago" <?php if($this->af->cliente_pago == '60'){ echo 'checked'; } ?>>
                            <label class="form-check-label" for="60">60 Días</label>
                        </div>
                        <div class="col-lg-4">
                            <input class="form-check-input" type="radio" value="90 Días" id="90" name="cliente_pago" <?php if($this->af->cliente_pago == '90'){ echo 'checked'; } ?>>
                            <label class="form-check-label" for="90">90 Días</label>
                        </div>
                    </div>
                </div>
                <div class="col-3 mb-3">
                    <label class="form-label" for="cliente_pago">Otro</label>
                    <input type="text" class="form-control" id="cliente_pago" name="cliente_pago_otro" value="<?= $this->af->cliente_pago ?>">
                </div>
            
            </div>
    
            <div class="row my-4">
                <div class="col-12 d-flex">
                    <span class="titulo-section">INFORMACIÓN BANCARIA</span>
                    <hr class="title-line">
                </div>
            </div>
    
            <div class="row my-3 py-4 px-2 caja-form">
                <div class="col-4 mb-3">
                    <label class="form-label" for="cliente_entidad">Nombre de la Entidad Bancaria</label>
                    <input type="text" class="form-control" id="cliente_entidad" name="cliente_entidad" required value="<?= $this->af->cliente_entidad ?>">
                </div>
                <div class="col-4 mb-3">
                    <label class="form-label" for="cliente_tipo_cuenta">Tipo de Cuenta</label>
                    <input type="text" class="form-control" id="cliente_tipo_cuenta" name="cliente_tipo_cuenta" required value="<?= $this->af->cliente_tipo_cuenta ?>">
                </div>
                <div class="col-4 mb-3">
                    <label class="form-label" for="cliente_no_cuenta">No. de Cuenta</label>
                    <input type="text" class="form-control" id="cliente_no_cuenta" name="cliente_no_cuenta" required value="<?= $this->af->cliente_no_cuenta ?>">
                </div>
            </div>
            <div class="row my-4 py-4 px-2 caja-form">
                <div class="col-md-11 pl-4 mb-3 align-self-end">
                    <div class="col-12 mb-4">
                    <div class="row">
                        <div class="col-4">
                        <label>Documentos Requeridos:</label>
                        <br>
                        <span>* OPCIONALES</span>
                        </div>
                        <div class="col-8">
                        <p>Cámara de Comercio no mayor a 30 días</p>
                        <p>Fotocopia RUT</p>
                        <p>* Fotocopia C.C. Representante Legal / Persona Natural</p>
                        <p>* Balances financieros último año, firmados por Contador Publico</p>
                        <p>* Certificaciones Comerciales</p>
                        <p>Certificación Bancaria</p>
                        </div>
                    </div>
                    </div>
                    <div class="row col-12 mb-3">
                        <div class="col-md-4 text-right">
                            <label for="cliente_archivo_camara">Cámara de Comercio no mayor a 30 días</label>
                        </div>
                        <div class="col-md-8" id="">
                            <input type="file" name="cliente_archivo_camara" id="cliente_archivo_camara" class="form-control  file-document"
                                data-buttonName="btn-primary" 
                                accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint, text/plain, application/pdf"
                                required oninvalid="invalidInput(this);">
                            <div class="help-block with-errors"></div>
                        </div>
                    </div>
                    <div class="row col-12 mb-3">
                        <div class="col-md-4 text-right">
                            <label for="cliente_archivo_rut">Fotocopia RUT</label>
                        </div>
                        <div class="col-md-8" id="">
                            <input type="file" name="cliente_archivo_rut" id="cliente_archivo_rut" class="form-control  file-document"
                                data-buttonName="btn-primary"
                                accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint, text/plain, application/pdf"
                                required oninvalid="invalidInput(this);">
                            <div class="help-block with-errors"></div>
                        </div>
                    </div>
                    <div class="row col-12 mb-3">
                        <div class="col-md-4 text-right">
                            <label for="cliente_archivo_cc">* Fotocopia C.C. Representante Legal / Persona Natural</label>
                        </div>
                        <div class="col-md-8" id="">
                            <input type="file" name="cliente_archivo_cc" id="cliente_archivo_cc" class="form-control  file-document"
                                data-buttonName="btn-primary"
                                accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint, text/plain, application/pdf"
                                oninvalid="invalidInput(this);">
                            <div class="help-block with-errors"></div>
                        </div>
                    </div>
                    <div class="row col-12 mb-3">
                        <div class="col-md-4 text-right">
                            <label for="cliente_archivo_balance">* Balances financieros último año, firmados por Contador Publico</label>
                        </div>
                        <div class="col-md-8" id="">
                            <input type="file" name="cliente_archivo_balance" id="cliente_archivo_balance" class="form-control  file-document"
                                data-buttonName="btn-primary"
                                accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint, text/plain, application/pdf"
                                oninvalid="invalidInput(this);">
                            <div class="help-block with-errors"></div>
                        </div>
                    </div>
                    <div class="row col-12 mb-3">
                        <div class="col-md-4 text-right">
                            <label for="cliente_archivo_certificados">* Certificaciones Comerciales</label>
                        </div>
                        <div class="col-md-8" id="">
                            <input type="file" name="cliente_archivo_certificados" id="cliente_archivo_certificados" class="form-control  file-document"
                                data-buttonName="btn-primary"
                                accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint, text/plain, application/pdf"
                                oninvalid="invalidInput(this);">
                            <div class="help-block with-errors"></div>
                        </div>
                    </div>
                    <div class="row col-12 mb-3">
                        <div class="col-md-4 text-right">
                            <label for="cliente_archivo_certificacion">Certificacion Bancaria</label>
                        </div>
                        <div class="col-md-8" id="">
                            <input type="file" name="cliente_archivo_certificacion" id="cliente_archivo_certificacion" class="form-control  file-document"
                                data-buttonName="btn-primary"
                                accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint, text/plain, application/pdf"
                                required oninvalid="invalidInput(this);">
                            <div class="help-block with-errors"></div>
                        </div>
                    </div>
                    
                </div>
    
            </div>
    
            <div class="row justify-content-center mb-5">
                <button type="submit" id="boton-firma" value="submit" class="btn btn-firma">Guardar</button>
            </div>
    
        </form>
    
    </div>

<?php } ?>

<script>
    cambiar_datos()
    function cambiar_datos() {
        var departamento = $("#cliente_departamento").val();
        console.log(departamento);
        $.post("/cliente/registro/buscarCiudad", {
            "departamento": departamento
        }, function(res) {
            let ciudad_value = '<?php echo $this->cl->cliente_ciudad; ?>';
            arrayCiudades(res, ciudad_value);
        });
    }

    function arrayCiudades(res, selectedValue) {
        $('#cliente_ciudad').empty().append('<option value="">Selecione...</option');

        for (let index = 0; index < res.length; index++) {
        if (typeof res !== 'undefined' && res[index]['Municipio'] !== '') {
            const option = $("<option>", {
            value: res[index]['CityId'],
            text: res[index]['Municipio']
            });

            // Check if the current option's value matches the selectedValue and add the 'selected' attribute
            if (res[index]['CityId'] == selectedValue) {
            option.attr('selected', 'selected');
            }

            $("#cliente_ciudad").append(option);
        }
        }
    }
</script>
<script>
    $(document).ready(function() {
        $('#otro').change(function() {
            if($(this).is(':checked')) {
                $('#otro_texto').removeClass('d-none');
            } else {
                $('#otro_texto').addClass('d-none');
            }
        });
    });
</script>

<script>
    // Example starter JavaScript for disabling form submissions if there are invalid fields
    (() => {
    'use strict'

    // Fetch all the forms we want to apply custom Bootstrap validation styles to
    const forms = document.querySelectorAll('.needs-validation')

    // Loop over them and prevent submission
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
            event.preventDefault()
            event.stopPropagation()
        }

        form.classList.add('was-validated')
        }, false)
    })
    })()
</script>
