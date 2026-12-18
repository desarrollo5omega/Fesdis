<h1 class="titulo-principal py-2"><i class="fas fa-file-invoice"></i> <?php echo $this->titlesection; ?></h1>
<div class="container-fluid afiliaciones py-4" id="myDiv">
    <div class="content-afiliacion">
        
        <form method="POST" action="<?php echo $this->route;?>/validar" enctype="multipart/form-data">
            
            <div class="row">
                <div class="col-12">
                    <div class="row caja-form mx-0 mt-3 px-2 py-4 ">
                        <div class="col-3 mb-3">
                            <label for="cliente_fecha" class="form-label">Fecha</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-eye"></i></span>
                                <input  type="text" class="form-control" id="cliente_fecha" name="cliente_fecha" value="<?php echo $this->content->cliente_fecha?>" disabled>
                            </label>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="cliente_ingreso" class="form-label">Tipo de solicitud</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-eye"></i></span>
                                <input  type="text" class="form-control" id="cliente_ingreso" name="cliente_ingreso" value="<?php echo $this->content->cliente_ingreso?>" disabled>
                            </label>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="cliente_ingreso" class="form-label">Departamento</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-eye"></i></span>
                                <select id="cliente_departamento" class="form-select" name="cliente_departamento" disabled>
                                <?php foreach ($this->departamentos as $key => $value) { ?>
                                    <option value="<?php echo $value->StateId ?>"
                                    <?php if ($this->content->cliente_departamento == $value->StateId) {
                                        echo " selected ";
                                    } ?>>
                                    <?php echo $value->Description ?></option>
                                <?php } ?>
                                </select>
                            </label>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="cliente_ingreso" class="form-label">Ciudad</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-eye"></i></span>
                                <select class="form-select" id="cliente_ciudad" name="cliente_ciudad" disabled>
                                <?php foreach ($this->ciudades as $ciudad): ?>
                                    <option value="<?php echo $ciudad->CityId; ?>"
                                    <?php if ($this->content->cliente_ciudad == $ciudad->CityId) {
                                        echo 'selected';
                                    } ?>>
                                    <?php echo utf8_encode($ciudad->Municipio) . " (" . utf8_encode($ciudad->Departamento) . ")"; ?>
                                    </option>
                                <?php endforeach ?>
                            </select>
                            </label>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="cliente_ingreso" class="form-label">Asesor Comercial</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-eye"></i></span>
                                <select class="form-select" id="solicitud_asignado" name="solicitud_asignado" disabled>
                                    <?php foreach($this->entrevistadores as $e): ?>
                                    <option value="<?php echo $e->user_id ?>" <?php if($this->content->solicitud_asignado == $e->user_id){ echo 'selected'; } ?>><?php echo $e->user_names ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
    
            <div class="row mt-3">
                <div class="col-12">
                    <div class="bck-green py-2 px-1">
                        <span class="mx-3"><i class="fas fa-id-card"></i> INFORMACIÓN GENERAL</span>
                    </div>
                </div>
            </div>
    
            <div class="row">
                <div class="col-12">
                    <div class="row caja-form mx-0 mt-3 px-2 py-4 ">
                        <div class="col-3 mb-3">
                            <label for="cliente_nombre" class="form-label">Nombre o Razon Social</label>
                            <input type="text" class="form-control" id="cliente_nombre" name="cliente_nombre" value="<?php echo $this->content->cliente_nombre ?>" disabled>
                            <div class="help-block with-errors"></div>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="cliente_documento" class="form-label">NIT o C.C</label>
                            <input type="number" pattern="[0-9]" class="form-control" id="cliente_documento" name="cliente_documento" value="<?php echo $this->content->cliente_documento ?>" disabled>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="cliente_direccion" class="form-label">Dirección</label>
                            <input type="text" class="form-control" id="cliente_direccion" name="cliente_direccion" value="<?php echo $this->content->cliente_direccion ?>" disabled>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="cliente_telefono" class="form-label">Teléfono fijo</label>
                            <input type="" class="form-control" id="cliente_telefono" name="cliente_telefono"
                                pattern="[0-9]{7}" placeholder="Ingrese un número de 7 dígitos" value="<?php echo $this->content->cliente_telefono ?>" maxlength="7" disabled>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="celular" class="form-label">Celular</label>
                            <input type="text" class="form-control" id="cliente_celular" name="cliente_celular" pattern="[0-9]{10}"
                                placeholder="Ingrese un número de 10 dígitos" value="<?php echo $this->content->cliente_celular ?>" maxlength="10" disabled>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="cliente_objetivo" class="form-label">Objetivo social</label>
                            <input type="text" class="form-control" id="cliente_objetivo" name="cliente_objetivo" value="<?php echo $this->content->cliente_objetivo ?>" disabled>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="cliente_ciiu" class="form-label">Código CIIU</label>
                            <input type="text" class="form-control" id="cliente_ciiu" name="cliente_ciiu" value="<?php echo $this->content->cliente_ciiu ?>" disabled>
                        </div>
                    </div>
                </div>
            </div>
    
            <div class="row mt-3">
                <div class="col-12">
                    <div class="bck-green py-2 px-1">
                        <span class="mx-3"><i class="fas fa-id-card"></i> PRODUCTOS Y/O SERVICIOS A SUMINISTRAR</span>
                    </div>
                </div>
            </div>
    
            <div class="row">
                <div class="col-12">
                    <div class="row caja-form mx-0 mt-3 px-2 py-4 ">
                        <?php foreach ($this->servicios as $value) { ?>
                            <div class="col-2">
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" name="cliente_servicio[]" id="salud_belleza" value="<?= $value->cliente_servicios_name; ?>" checked disabled>
                                    <label class="form-check-label" for="salud_belleza"><?= $value->cliente_servicios_name; ?></label>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
    
            <div class="row mt-3">
                <div class="col-12">
                    <div class="bck-green py-2 px-1">
                        <span class="mx-3"><i class="fas fa-id-card"></i> REPRESENTANTE LEGAL</span>
                    </div>
                </div>
            </div>
    
            <div class="row">
                <div class="col-12">
                    <div class="row caja-form mx-0 mt-3 px-2 py-4 ">
                        <div class="col-3 mb-3">
                            <label class="form-label" for="cliente_representante">Nombres</label>
                            <input type="text" class="form-control" id="cliente_representante" name="cliente_representante" disabled value="<?= $this->content->cliente_representante ?>">
                        </div>
                        <div class="col-3 mb-3">
                            <label class="form-label" for="cliente_representante_documento">No. Documento</label>
                            <input type="text" class="form-control" id="cliente_representante_documento" name="cliente_representante_documento" disabled value="<?= $this->content->cliente_representante_documento ?>">
                        </div>
                        <div class="col-3 mb-3">
                            <label for="cliente_representante_correo" class="form-label">Correo electrónico</label>
                            <input type="email" class="form-control" id="cliente_representante_correo" name="cliente_representante_correo" value="<?php echo $this->content->cliente_representante_correo ?>" disabled>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="cliente_representante_celular" class="form-label">Celular</label>
                            <input type="text" class="form-control" id="cliente_representante_celular" name="cliente_representante_celular" disabled value="<?php echo $this->content->cliente_representante_celular ?>">
                        </div>
                    </div>
                </div>
            </div>
    
            <div class="row mt-3">
                <div class="col-12">
                    <div class="bck-green py-2 px-1">
                        <span class="mx-3"><i class="fas fa-id-card"></i> CONTACTO PARA LOS PAGOS</span>
                    </div>
                </div>
            </div>
    
            <div class="row">
                <div class="col-12">
                    <div class="row caja-form mx-0 mt-3 px-2 py-4 ">
                        <div class="col-3 mb-3">
                            <label class="form-label" for="cliente_contacto">Nombres</label>
                            <input type="text" class="form-control" id="cliente_contacto" name="cliente_contacto" disabled value="<?= $this->content->cliente_contacto ?>">
                        </div>
                        <div class="col-3 mb-3">
                            <label class="form-label" for="cliente_contacto_documento">No. Documento</label>
                            <input type="text" class="form-control" id="cliente_contacto_documento" name="cliente_contacto_documento" disabled value="<?= $this->content->cliente_contacto_documento ?>">
                        </div>
                        <div class="col-3 mb-3">
                            <label for="cliente_contacto_correo" class="form-label">Correo electrónico</label>
                            <input type="email" class="form-control" id="cliente_contacto_correo" name="cliente_contacto_correo" value="<?php echo $this->content->cliente_contacto_correo ?>" disabled>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="cliente_contacto_celular" class="form-label">Celular</label>
                            <input type="text" class="form-control" id="cliente_contacto_celular" name="cliente_contacto_celular" disabled value="<?php echo $this->content->cliente_contacto_celular ?>">
                        </div>
                    </div>
                </div>
            </div>
    
            <div class="row mt-3">
                <div class="col-12">
                    <div class="bck-green py-2 px-1">
                        <span class="mx-3"><i class="fas fa-id-card"></i> INFORMACIÓN TRIBUTARIA</span>
                    </div>
                </div>
            </div>
    
            <div class="row">
                <div class="col-12">
                    <div class="row caja-form mx-0 mt-3 px-2 py-4 ">
                        <div class="col-3 mb-3 align-self-end">
                            <label for="cliente_autoretenedor" class="form-label">Autoretenedor</label>
                            <select class="form-select" id="cliente_autoretenedor" name="cliente_autoretenedor" onchange="pep(this)" disabled oninvalid="invalidInput(this);">
                            <option value="">Seleccione..</option>
                            <option value="SI" <?php if($this->content->cliente_autoretenedor == 'SI'){ echo 'selected'; } ?> >SI</option>
                            <option value="NO" <?php if($this->content->cliente_autoretenedor == 'NO'){ echo 'selected'; } ?> >NO</option>
                            </select>
                        </div>
                        <div class="col-3 mb-3">
                            <label class="form-label" for="cliente_autoretenedor_resolucion">Resolución No.</label>
                            <input type="text" class="form-control" id="cliente_autoretenedor_resolucion" name="cliente_autoretenedor_resolucion" disabled value="<?= $this->content->cliente_autoretenedor_resolucion ?>">
                        </div>
                        <div class="col-3 mb-3 align-self-end">
                            <label for="cliente_contribuyente" class="form-label">Gran Contribuyente</label>
                            <select class="form-select" id="cliente_contribuyente" name="cliente_contribuyente" onchange="pep(this)" disabled oninvalid="invalidInput(this);">
                            <option value="">Seleccione..</option>
                            <option value="SI" <?php if($this->content->cliente_contribuyente == 'SI'){ echo 'selected'; } ?> >SI</option>
                            <option value="NO" <?php if($this->content->cliente_contribuyente == 'NO'){ echo 'selected'; } ?> >NO</option>
                            </select>
                        </div>
                        <div class="col-3 mb-3">
                            <label class="form-label" for="cliente_contribuyente_resolucion">Resolución No.</label>
                            <input type="text" class="form-control" id="cliente_contribuyente_resolucion" name="cliente_contribuyente_resolucion" disabled value="<?= $this->content->cliente_contribuyente_resolucion ?>">
                        </div>
                        <div class="col-3 mb-3 align-self-end">
                            <label for="cliente_responsable_ventas" class="form-label">Responsable Impuesto a las Ventas</label>
                            <select class="form-select" id="cliente_responsable_ventas" name="cliente_responsable_ventas" onchange="pep(this)" disabled oninvalid="invalidInput(this);">
                            <option value="">Seleccione..</option>
                            <option value="SI" <?php if($this->content->cliente_responsable_ventas == 'SI'){ echo 'selected'; } ?> >SI</option>
                            <option value="NO" <?php if($this->content->cliente_responsable_ventas == 'NO'){ echo 'selected'; } ?> >NO</option>
                            </select>
                        </div>
                        <div class="col-3 mb-3 align-self-end">
                            <label for="cliente_retencion" class="form-label">Sujeto de retencion</label>
                            <select class="form-select" id="cliente_retencion" name="cliente_retencion" onchange="pep(this)" disabled oninvalid="invalidInput(this);">
                            <option value="">Seleccione..</option>
                            <option value="SI" <?php if($this->content->cliente_retencion == 'SI'){ echo 'selected'; } ?> >SI</option>
                            <option value="NO" <?php if($this->content->cliente_retencion == 'NO'){ echo 'selected'; } ?> >NO</option>
                            </select>
                        </div>
                        <div class="col-3 mb-3 align-self-end">
                            <label for="cliente_regimen" class="form-label">Régimen Impuesto a las Ventas</label>
                            <select class="form-select" id="cliente_regimen" name="cliente_regimen" onchange="pep(this)" disabled oninvalid="invalidInput(this);">
                            <option value="">Seleccione..</option>
                            <option value="Simplificado" <?php if($this->content->cliente_regimen == 'Simplificado'){ echo 'selected'; } ?> >Simplificado</option>
                            <option value="Comun" <?php if($this->content->cliente_regimen == 'Comun'){ echo 'selected'; } ?> >Común</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
    
            <div class="row mt-3">
                <div class="col-12">
                    <div class="bck-green py-2 px-1">
                        <span class="mx-3"><i class="fas fa-id-card"></i> REFERENCIAS COMERCIALES</span>
                    </div>
                </div>
            </div>
    
            <div class="row">
                <div class="col-12">
                    <div class="row caja-form mx-0 mt-3 px-2 py-4 ">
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
                        <?php foreach ($this->referencias as $value) { ?>
                            <div class="col-lg-3 my-1">
                                <input type="text" class="form-control" id="cliente_referencia_empresa_<?= $i ?>" name="cliente_referencia_empresa[]" value="<?= $value->cliente_referencia_empresa ?>" disabled>
                            </div>
                            <div class="col-lg-3 my-1">
                                <input type="text" class="form-control" id="cliente_referencia_direccion<?= $i ?>" name="cliente_referencia_direccion[]" value="<?= $value->cliente_referencia_direccion ?>" disabled>
                            </div>
                            <div class="col-lg-3 my-1">
                                <input type="text" class="form-control" id="cliente_referencia_ciudad<?= $i ?>" name="cliente_referencia_ciudad[]" value="<?= $value->cliente_referencia_ciudad ?>" disabled>
                            </div>
                            <div class="col-lg-3 my-1">
                                <input type="text" class="form-control" id="cliente_referencia_telefono<?= $i ?>" name="cliente_referencia_telefono[]" value="<?= $value->cliente_referencia_telefono ?>" disabled>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
            
    
            <div class="row mt-3">
                <div class="col-12">
                    <div class="bck-green py-2 px-1">
                        <span class="mx-3"><i class="fas fa-id-card"></i> FORMA DE PAGO</span>
                    </div>
                </div>
            </div>
    
            <div class="row">
                <div class="col-12">
                    <div class="row caja-form mx-0 mt-3 px-2 py-4 ">
                        <div class="col-3 mb-3">
                            <label class="form-label" for="cliente_pago">Forma de pago</label>
                            <input type="text" class="form-control" id="cliente_pago" name="cliente_pago" disabled value="<?= $this->content->cliente_pago ?>">
                        </div>
                    </div>
                </div>
            </div>
    
            <div class="row mt-3">
                <div class="col-12">
                    <div class="bck-green py-2 px-1">
                        <span class="mx-3"><i class="fas fa-id-card"></i> INFORMACIÓN BANCARIA</span>
                    </div>
                </div>
            </div>
    
            <div class="row">
                <div class="col-12">
                    <div class="row caja-form mx-0 mt-3 px-2 py-4 ">
                        <div class="col-4 mb-3">
                            <label class="form-label" for="cliente_entidad">Nombre de la Entidad Bancaria</label>
                            <input type="text" class="form-control" id="cliente_entidad" name="cliente_entidad" required value="<?= $this->content->cliente_entidad ?>" disabled>
                        </div>
                        <div class="col-4 mb-3">
                            <label class="form-label" for="cliente_tipo_cuenta">Tipo de Cuenta</label>
                            <input type="text" class="form-control" id="cliente_tipo_cuenta" name="cliente_tipo_cuenta" required value="<?= $this->content->cliente_tipo_cuenta ?>" disabled>
                        </div>
                        <div class="col-4 mb-3">
                            <label class="form-label" for="cliente_no_cuenta">No. de Cuenta</label>
                            <input type="text" class="form-control" id="cliente_no_cuenta" name="cliente_no_cuenta" required value="<?= $this->content->cliente_no_cuenta ?>" disabled>
                        </div>
                    </div>
                </div>
            </div>
    
            <div class="row mt-3">
                <div class="col-12">
                    <div class="bck-green py-2 px-1">
                        <span class="mx-3"><i class="fas fa-id-card"></i> DOCUMENTOS</span>
                    </div>
                </div>
            </div>
    
            <div class="row">
                <div class="col-12">
                    <div class="row caja-form mx-0 mt-3 px-2 py-4 ">
                        
                        <div class="col-6 align-self-center mb-4">
                            <span class="color-verde">Cámara de Comercio no mayor a 30 días</span>
                        </div>
                        <div class="col-6" id="">
                            <a class="btn btn-azul" href="/files/<?php echo $this->content->cliente_archivo_camara?>"
                                target="_blank">Clic para ver el documento</a>
                        </div>
    
                        <div class="col-6 align-self-center mb-4">
                            <span class="color-verde">Fotocopia RUT</span>
                        </div>
                        <div class="col-6" id="">
                            <a class="btn btn-azul" href="/files/<?php echo $this->content->cliente_archivo_rut?>"
                                target="_blank">Clic para ver el documento</a>
                        </div>
    
                        <div class="col-6 align-self-center mb-4">
                            <span class="color-verde">* Fotocopia C.C. Representante Legal / Persona Natural</span>
                        </div>
                        <div class="col-6" id="">
                            <a class="btn btn-azul" href="/files/<?php echo $this->content->cliente_archivo_cc?>"
                                target="_blank">Clic para ver el documento</a>
                        </div>
    
                        <div class="col-6 align-self-center mb-4">
                            <span class="color-verde">* Balances financieros último año, firmados por Contador Publico</span>
                        </div>
                        <div class="col-6" id="">
                            <a class="btn btn-azul" href="/files/<?php echo $this->content->cliente_archivo_balance?>"
                                target="_blank">Clic para ver el documento</a>
                        </div>
    
                        <div class="col-6 align-self-center mb-4">
                            <span class="color-verde">* Certificaciones Comerciales</span>
                        </div>
                        <div class="col-6" id="">
                            <a class="btn btn-azul" href="/files/<?php echo $this->content->cliente_archivo_certificados?>"
                                target="_blank">Clic para ver el documento</a>
                        </div>
    
                        <div class="col-6 align-self-center mb-4">
                            <span class="color-verde">Certificación Bancaria</span>
                        </div>
                        <div class="col-6" id="">
                            <a class="btn btn-azul" href="/files/<?php echo $this->content->cliente_archivo_certificacion?>"
                                target="_blank">Clic para ver el documento</a>
                        </div>
    
    
                    </div>
                </div>
            </div>
            
            <div class="co-12" id="espacio">
                <div class="title-auxilio p-2 text-center mb-4 mt-5" style="text-transform: uppercase;">
                    <label>Espacio para uso exclusivo de FESDIS</label>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-12">
                    <div class="bck-green py-2 px-1">
                        <span class="mx-3"><i class="fas fa-id-card"></i> VERIFICACIÓN DE REFERENCIAS</span>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-12">
                    <div class="row caja-form mx-0 mt-3 px-2 py-4 ">
                        <div class="col-12 mb-3 mt-3">
                            <div class="content-table m-0">
                                <table class="table table-striped table-hover table-administrator">
                                    <thead>
                                        <tr>
                                            <td>Empresa</td>
                                            <td>Conforme</td>
                                            <td>Confirmación</td>
                                            <td>
                                                <button id="add-row" class="btn btn-primary btn-sm" type="button">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </thead>
                                    <tbody id="table-body">
                                        <tr>
                                            <td>
                                                <label class="input-group">
                                                    <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                                    <input type="text" name="cliente_verifica_empresa[]" class="form-control">
                                                </label>
                                                <div class="help-block with-errors"></div>
                                            </td>
                                            <td>
                                                <label class="input-group">
                                                    <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                                    <select class="form-select" id="cliente_verifica_conforme" name="cliente_verifica_conforme[]">
                                                        <option value="">Seleccione..</option>
                                                        <option value="SI">SI</option>
                                                        <option value="NO">NO</option>
                                                    </select>
                                                </label>
                                                <div class="help-block with-errors"></div>
                                            </td>
                                            <td>
                                                <label class="input-group">
                                                    <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                                    <input type="text" id="cliente_verifica_info" name="cliente_verifica_info[]" class="form-control">
                                                </label>
                                                <div class="help-block with-errors"></div>
                                            </td>
                                            <td>
                                                <button class="btn btn-danger btn-sm btn-delete"><i class="fas fa-minus"></i></button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label" for="cliente_observaciones">Observaciones</label>
                            <input type="text" class="form-control" id="cliente_observaciones" name="cliente_observaciones" value="<?= $this->content->cliente_observaciones ?>">
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-12">
                    <div class="row caja-form mx-0 mt-3 px-2 py-4 ">
                        <div class="col-6 mb-3">
                            <label class="form-label" for="cliente_verifica">Verificado por: </label>
                            <input type="text" class="form-control" id="cliente_verifica" name="cliente_verifica" required value="<?= $_SESSION["kt_login_name"] ?>">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label" for="cliente_aprueba">Aprobado por: </label>
                            <input type="text" class="form-control" id="cliente_aprueba" name="cliente_aprueba" required value="<?= $_SESSION["kt_login_name"] ?>">
                        </div>
                    </div>
                </div>
            </div>
            

            <input type="hidden" name="csrf" value="<?= $this->csrf ?>">
            <input type="hidden" name="csrf_section" value="<?= $this->csrf_section ?>">
            <input type="hidden" name="clientes_id" value="<?= $_GET["id"] ?>">
            
            <div class="botones-acciones text-center mt-5 mb-0">
                <button class="btn btn-guardar" type="submit" onclick="return confirmApprove();" name="validar" value="1">Aprobar</button>
                <button class="btn btn-cancelar" type="submit" onclick="return confirmReject();" name="validar" value="2">Negar</button>
                <button class="btn btn-azul" type="submit" onclick="return confirmAnular();" name="validar" value="3">Anular</button>
            </div>
        
        </form>
        

    </div>
</div>


<script>
  function confirmApprove() {
    return confirm("¿ Estás seguro de que quieres APROBAR esta solicitud ?");
  }

  function confirmReject() {
    return confirm("¿ Estás seguro de que quieres NEGAR esta solicitud ?");
  }
  
  function confirmAnular() {
        return confirm("¿ Estás seguro de que quieres ANULAR esta solicitud ?");
  }
</script>

<script>
    $(document).ready(function() {
        $('#add-row').on('click', function() {
            var newRow = `
                <tr>
                    <td>
                        <label class="input-group">
                            <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                            <input type="text" name="cliente_verifica_empresa[]" class="form-control">
                        </label>
                        <div class="help-block with-errors"></div>
                    </td>
                    <td>
                        <label class="input-group">
                            <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                            <select class="form-select" id="cliente_verifica_conforme" name="cliente_verifica_conforme[]">
                                <option value="">Seleccione..</option>
                                <option value="SI">SI</option>
                                <option value="NO">NO</option>
                            </select>
                        </label>
                        <div class="help-block with-errors"></div>
                    </td>
                    <td>
                        <label class="input-group">
                            <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                            <input type="text" id="cliente_verifica_info" name="cliente_verifica_info[]" class="form-control">
                        </label>
                        <div class="help-block with-errors"></div>
                    </td>
                    <td>
                        <button class="btn btn-danger btn-sm btn-delete"><i class="fas fa-minus"></i></button>
                    </td>
                </tr>
            `;
            $('#table-body').append(newRow);
        });

        // Función para eliminar una fila
        $('#table-body').on('click', '.btn-delete', function() {
            $(this).closest('tr').remove();
        });
    });
</script>