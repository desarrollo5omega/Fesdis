<h1 class="titulo-principal py-2"><i class="fas fa-file-invoice"></i> <?php echo $this->titlesection; ?></h1>
<form action="/administracion/firmas/update" method="post" enctype="multipart/form-data" >
    <div class="container-fluid afiliaciones py-4">
        <div class="content-afiliacion">
            <div class="row mt-3">
                <div class="col-12">
                    <div class="bck-green py-2 px-1">
                        <span class="mx-3"><i class="fas fa-id-card"></i> DATOS E INFORMACIÓN DEL SOLICITANTE</span>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="row caja-form mx-0 mt-3 px-2 py-4 ">
                        <div class="col-3 mb-3">
                            <label for="tipo_solicitud" class="form-label">Tipo de solicitud</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                <select class="form-select" id="tipo_solicitud" name="tipo_solicitud" >
                                    <option value="" selected >Seleccione...</option>
                                    <option <?php if($this->afiliacion->tipo_solicitud =="Afiliacion"){echo " selected ";}?> value="Afiliacion">Afiliación</option>
                                    <option <?php if($this->afiliacion->tipo_solicitud =="Reingreso"){echo " selected ";}?> value="Reingreso">Reingreso</option>
                                    <option <?php if($this->afiliacion->tipo_solicitud =="Actualizacion de datos"){echo " selected ";}?> value="Actualizacion de datos">Actualización de datos</option>
                                </select>
                            </label>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="nombres" class="form-label">Nombres</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                <input  type="text" class="form-control" id="nombres" name="nombres" value="<?php echo $this->afiliacion->nombres?>">
                            </label>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="apellidos" class="form-label">Apellidos</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                <input  type="text" class="form-control" id="apellidos" name="apellidos" value="<?php echo $this->afiliacion->apellidos?>">
                            </label>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="fecha_nacimiento" class="form-label">Fecha de nacimiento</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                <input  type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" max="<?php echo (date("Y")-18).date("-m-d"); ?>"
                                value="<?php echo $this->afiliacion->fecha_nacimiento?>">
                            </label>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="lugar_nacimiento" class="form-label">Lugar de nacimiento</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                <select  class="form-select" id="lugar_nacimiento" name="lugar_nacimiento">
                                    <option value="" selected></option>
                                    <?php foreach ($this->ciudades as $ciudad): ?>
                                    <option 
                                        value="<?php echo $ciudad->codigo; ?>"
                                        <?php if($this->afiliacion->lugar_nacimiento==$ciudad->codigo){ echo 'selected'; } ?>>
                                        <?php echo  $ciudad->nombre." (".$ciudad->departamento.")"; ?></option>
                                
                                    <?php endforeach ?>
                                </select>
                            </label>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="tipo_identificacion" class="form-label">Tipo de identificación</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                <select class="form-select" id="tipo_identificacion" name="tipo_identificacion" >
                                    <option value="">Seleccione</option>
                                    <option <?php if($this->afiliacion->tipo_identificacion=="CC"){echo "selected";}?> value="CC">CC</option>
                                    <option <?php if($this->afiliacion->tipo_identificacion=="CE"){echo "selected";}?>  value="CE">CE</option>
                                    <option <?php if($this->afiliacion->tipo_identificacion=="Pasaporte"){echo "selected";}?>  value="Pasaporte">Pasaporte</option>
                                    <option <?php if($this->afiliacion->tipo_identificacion=="Otro"){echo "selected";}?>  value="Otro">Otro</option>
                                </select>
                            </label>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="documento" class="form-label">Documento</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                <input  type="text" class="form-control" id="documento" name="documento" value="<?php echo $this->afiliacion->documento?>">
                            </label>
                        </div>

                        <div class="col-3 mb-3">
                            <label for="genero" class="form-label">Género</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                <select class="form-select" id="genero" name="genero" >
                                    <option value="" selected>Seleccione...</option>
                                    <option <?php if($this->afiliacion->genero=="F"){echo "selected";}?>   value="F">Femenino</option>
                                    <option <?php if($this->afiliacion->genero=="M"){echo "selected";}?>   value="M">Masculino</option>
                                </select>
                            </label>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="estado_civil" class="form-label">Estado civil</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                <select class="form-select" id="estado_civil" name="estado_civil" >
                                    <option value="" >Seleccione...</option>
                                    <option <?php if($this->afiliacion->estado_civil=="SOLTERO"){echo "selected";}?> value="SOLTERO">Soltero(a)</option>
                                    <option <?php if($this->afiliacion->estado_civil=="CASADO"){echo "selected";}?> value="CASADO">Casado(a)</option>
                                    <option <?php if($this->afiliacion->estado_civil=="DIVORCIADO"){echo "selected";}?> value="DIVORCIADO">Separado(a)</option>
                                    <option <?php if($this->afiliacion->estado_civil=="VIUDO"){echo "selected";}?> value="VIUDO">Viudo(a)</option>
                                    <option <?php if($this->afiliacion->estado_civil=="UNION LIBRE"){echo "selected";}?> value="UNION LIBRE">Unión libre</option>
                                </select>
                            </label>       
                        </div>
                        <div class="col-3 mb-3">
                            <label for="mujer_cabeza_familia" class="form-label">Mujer cabeza de familia</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                <select class="form-control" id="mujer_cabeza_familia" name="mujer_cabeza_familia" >
                                    <option value="" selected>Seleccione...</option>
                                    <option <?php if($this->afiliacion->mujer_cabeza_familia=="SI"){echo "selected";}?>  value="SI">SI</option>
                                    <option <?php if($this->afiliacion->mujer_cabeza_familia=="NO"){echo "selected";}?>  value="NO">NO</option>
                                </select>
                            </label>   
                        </div>
                        <div class="col-3 mb-3">
                            <label for="personas_cargo" class="form-label">Nº de personas a cargo</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                <input  type="number" class="form-control" id="personas_cargo" name="personas_cargo" value="<?php echo $this->afiliacion->personas_cargo?>">
                            </label>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="direccion_residencia" class="form-label">Dirección de residencia</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                <input  type="text" class="form-control" id="direccion_residencia" name="direccion_residencia" value="<?php echo $this->afiliacion->direccion_residencia?>">
                            </label>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="barrio" class="form-label">Barrio</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                <input  type="text" class="form-control" id="barrio" name="barrio" value="<?php echo $this->afiliacion->barrio?>">
                            </label>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="ciudad" class="form-label">Ciudad</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                <select  class="form-select" id="ciudad" name="ciudad" >
                                    <option value="" selected>Seleccione...</option>
                                    <?php foreach ($this->ciudades as $ciudad): ?>
                                    <?php if($this->afiliacion->ciudad==$ciudad->codigo){?> <option selected
                                        value="<?php echo $ciudad->codigo; ?>"
                                        <?php if($this->ciudad_documento==$ciudad->codigo){ echo 'selected'; } ?>>
                                        <?php echo  $ciudad->nombre." (".$ciudad->departamento.")"; ?></option>
                                    <?php }?>
                                    <?php endforeach ?>
                                </select>
                            </label>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="celular" class="form-label">Celular</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                <input  type="text" class="form-control" id="celular" name="celular" value="<?php echo $this->afiliacion->celular?>">
                            </label>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="reside_vivienda" class="form-label">¿Reside en vivienda?</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                <select class="form-select" id="reside_vivienda" name="reside_vivienda">
                                    <option value="">Seleccione</option>
                                    <option <?php if($this->afiliacion->reside_vivienda=="Privada"){echo "selected";}?>  value="Privada">Propia</option>
                                    <option <?php if($this->afiliacion->reside_vivienda=="Familiar"){echo "selected";}?>  value="Familiar">Familiar</option>
                                    <option <?php if($this->afiliacion->reside_vivienda=="Arrendado"){echo "selected";}?>  value="Arrendado">Arrendado</option>
                                </select>
                            </label>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="estrato" class="form-label">Estrato</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                <select  class="form-control" id="estrato" name="estrato">
                                    <option value="<?php echo $this->afiliacion->estrato?>"><?php echo $this->afiliacion->estrato?></option>
                                </select>
                            </label>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="nivel_estudios" class="form-label">Nivel de estudios</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                <select class="form-select" id="nivel_estudios" name="nivel_estudios">
                                    <option  value="" >Seleccione...</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->nivel_estudios))=="Ninguno"){echo "selected";}?>  value="Ninguno">Ninguno</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->nivel_estudios))=="Primaria"){echo "selected";}?>  value="Primaria">Primaria</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->nivel_estudios))=="Bachillerato"){echo "selected";}?>  value="Bachillerato">Bachillerato</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->nivel_estudios))=="Técnico"){echo "selected";}?>  value="Técnico">Técnico</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->nivel_estudios))=="Tecnología"){echo "selected";}?>  value="Tecnología">Tecnología</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->nivel_estudios))=="Universitario"){echo "selected";}?>  value="Universitario">Universitario</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->nivel_estudios))=="Especialización"){echo "selected";}?>  value="Especialización">Especialización</option>
                                </select>
                            </label>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="correo" class="form-label">Correo electrónico personal</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                <input  type="email" class="form-control" id="correo" name="correo" value="<?php echo $this->afiliacion->correo?>">
                            </label>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="profesion" class="form-label">Profesión</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                <input  type="text" class="form-control" id="profesion" name="profesion" value="<?php echo $this->afiliacion->profesion?>">
                            </label>
                        </div>
                        <div class="col-3 mb-3 d-none">
                            <label for="envio_correspondencia">Envío de correspondencia</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                <input type="text" class="form-control" id="envio_correspondencia" name="envio_correspondencia" value="<?php echo $this->afiliacion->envio_correspondencia?>">
                            </label>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="referido_nombre" class="form-label">Referido por</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                <input  type="text" class="form-control" id="referido_nombre" name="referido_nombre" value="<?php echo $this->afiliacion->referido_nombre?>">
                            </label>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="referido_documento" class="form-label">Documento del referido</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                <input  type="text" class="form-control" id="referido_documento" name="referido_documento" value="<?php echo $this->afiliacion->referido_documento?>">
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-12">
                    <div class="bck-green py-2 px-1">
                        <span class="mx-3"><i class="fas fa-briefcase"></i> INFORMACIÓN LABORAL</span>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="row caja-form mx-0 mt-3 px-2 py-4 ">
                        <div class="col-3 mb-3">
                            <label for="tipo_vinculacion" class="form-label">Tipo de vinculación</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                <select  class="form-control" id="tipo_vinculacion" name="tipo_vinculacion">
                                    <option value="<?php echo $this->afiliacion->tipo_vinculacion?>">
                                        <?php echo $this->afiliacion->tipo_vinculacion?></option>

                                </select>
                                <div class="d-none" id="campo_otro">
                                    <label>¿Cuál?</label>
                                    <input  type="text" class="form-control" value="">
                                </div>
                            </label>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="subdireccion_trabajo" class="form-label">Subdirección donde labora</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                <input  type="text" class="form-control" id="subdireccion_trabajo" name="subdireccion_trabajo" value="<?php echo $this->afiliacion->subdireccion_trabajo?>">
                            </label>
                        </div>

                        <div class="col-3 mb-3">
                            <label for="dependencia_trabajo" class="form-label">Área o unidad operativa</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                <input  type="text" class="form-control" id="dependencia_trabajo" name="dependencia_trabajo" value="<?php echo $this->afiliacion->dependencia_trabajo?>">
                            </label>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="fecha_ingreso" class="form-label">Fecha de ingreso a la entidad</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                <input  type="date" class="form-control" id="fecha_ingreso" name="fecha_ingreso" value="<?php echo $this->afiliacion->fecha_ingreso?>">
                            </label>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="cargo" class="form-label">Cargo</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                <input  type="text" class="form-control" id="cargo" name="cargo" value="<?php echo $this->afiliacion->cargo?>">
                            </label>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="sueldo_basico" class="form-label">Sueldo basico</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                <input  type="number" class="form-control" id="sueldo_basico" name="sueldo_basico" value="<?php echo $this->afiliacion->sueldo_basico?>">
                            </label>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                <input  type="number" class="form-control" id="telefono" name="telefono" value="<?php echo $this->afiliacion->telefono?>">
                            </label>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="extension" class="form-label">Extensión</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                <input  type="number" class="form-control" id="extension" name="extension" value="<?php echo $this->afiliacion->extension?>">
                            </label>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="correo_laboral" class="form-label">Correo electrónico laboral</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
                                <input type="email" class="form-control" id="correo_laboral" name="correo_laboral" value="<?php echo $this->afiliacion->correo_laboral?>">
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-12">
                    <div class="bck-green py-2 px-1">
                        <span class="mx-3"><i class="fas fa-hand-holding-usd"></i> APORTE Y AHORRO MENSUAL</span>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="row caja-form mx-0 mt-3 px-2 py-4 ">
                        <div class="col-12 align-self-end d-flex align-items-center">
                            <span class="texto-azul2">Autorizo a mi empleador y/o pagador, para que me sea descontado por concepto de aporte y ahorro permanente, la suma de:&nbsp;</span>
                            <label class="input-group col me-1">
                                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                <input type="number" class="form-control" id="suma_aporteahorro" name="suma_aporteahorro" value="<?php echo $this->afiliacion->suma_aporteahorro?>">
                            </label>
                        </div>
                        <div class="col-md-12 mb-3 align-self-end d-flex align-items-center mt-2">
                            
                            <span class="texto-azul2">Correspondiente al (mínimo el 3% máximo el 10%) </span>
                            <label class="input-group mx-2 col">
                                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                <input type="number" class="form-control col" id="porcentaje_aporteahorro" name="porcentaje_aporteahorro" min="3" max="10" value="<?php echo $this->afiliacion->porcentaje_aporteahorro?>">
                            </label>
                            <span class="texto-azul2">de mi sueldo básico a partir del mes de &nbsp;</span>
                            <label class="input-group col">
                                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                <select class="form-select me-1" id="mes_aporteahorro" name="mes_aporteahorro" >
                                    <option value="selected">Seleccione...</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->mes_aporteahorro))=="Enero"){echo "selected";}?> value="Enero">Enero</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->mes_aporteahorro))=="Febrero"){echo "selected";}?> value="Febrero">Febrero</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->mes_aporteahorro))=="Marzo"){echo "selected";}?> value="Marzo">Marzo</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->mes_aporteahorro))=="Abril"){echo "selected";}?> value="Abril">Abril</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->mes_aporteahorro))=="Mayo"){echo "selected";}?> value="Mayo">Mayo</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->mes_aporteahorro))=="Junio"){echo "selected";}?> value="Junio">Junio</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->mes_aporteahorro))=="Julio"){echo "selected";}?> value="Julio">Julio</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->mes_aporteahorro))=="Agosto"){echo "selected";}?> value="Agosto">Agosto</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->mes_aporteahorro))=="Septiembre"){echo "selected";}?> value="Septiembre">Septiembre</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->mes_aporteahorro))=="Octubre"){echo "selected";}?> value="Octubre">Octubre</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->mes_aporteahorro))=="Noviembre"){echo "selected";}?> value="Noviembre">Noviembre</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->mes_aporteahorro))=="Diciembre"){echo "selected";}?> value="Diciembre">Diciembre</option>
                                </select>
                            </label>
                        </div>
                        <div>
                            <span class="texto-azul2 col-10">del año en vigencia y sea ajustado anualmente el valor de acuerdo al
                                porcentaje autorizado por mí y así dar cumplimiento al Estatuto vigente.</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-12">
                    <div class="bck-green py-2 px-1">
                        <span class="mx-3"><i class="fas fa-donate"></i> AHORRO VOLUNTARIO</span>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="row caja-form mx-0 mt-3 px-2 py-4 ">
                        <div class="col-12 align-self-end d-flex align-items-center">
                            <span class="texto-azul2">Autorizo a mi empleador y/o pagador, para que me sea descontado por concepto de ahorro voluntario, la suma de:&nbsp;</span>
                            <label class="input-group col">
                                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                <input type="number" class="form-control col me-2" id="suma_ahorrovol" name="suma_ahorrovol" value="<?php echo $this->afiliacion->suma_ahorrovol?>">
                            </label>
                            <span class="texto-azul2 col">pesos, a partir del mes de</span>
                        </div>
                        <div class="col-12 align-self-end d-flex align-items-center mt-2">
                            <label class="input-group col">
                                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                <select class="form-select" id="mes_ahorrovol" name="mes_ahorrovol" >
                                    <option value="selected">Seleccione...</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->mes_ahorrovol))=="Enero"){echo "selected";}?> value="Enero">Enero</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->mes_ahorrovol))=="Febrero"){echo "selected";}?> value="Febrero">Febrero</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->mes_ahorrovol))=="Marzo"){echo "selected";}?> value="Marzo">Marzo</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->mes_ahorrovol))=="Abril"){echo "selected";}?> value="Abril">Abril</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->mes_ahorrovol))=="Mayo"){echo "selected";}?> value="Mayo">Mayo</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->mes_ahorrovol))=="Junio"){echo "selected";}?> value="Junio">Junio</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->mes_ahorrovol))=="Julio"){echo "selected";}?> value="Julio">Julio</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->mes_ahorrovol))=="Agosto"){echo "selected";}?> value="Agosto">Agosto</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->mes_ahorrovol))=="Septiembre"){echo "selected";}?> value="Septiembre">Septiembre</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->mes_ahorrovol))=="Octubre"){echo "selected";}?> value="Octubre">Octubre</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->mes_ahorrovol))=="Noviembre"){echo "selected";}?> value="Noviembre">Noviembre</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->mes_ahorrovol))=="Diciembre"){echo "selected";}?> value="Diciembre">Diciembre</option>
                                </select>
                            </label>
                            <span class="texto-azul2 col-10">&nbsp; del año en vigencia.</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-12">
                    <div class="bck-green py-2 px-1">
                        <span class="mx-3"><i class="fas fa-wallet"></i> REGISTRO CUENTA DÉBITO AUTOMÁTICO</span>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="row caja-form mx-0 mt-3 px-2 py-4 ">
                        <div class="col-md-4 mb-3 align-self-end">
                            <label for="cuenta_nomina" class="form-label">Cuenta de nómina Nº</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                <input  type="text" class="form-control" id="cuenta_nomina" name="cuenta_nomina" value="<?php echo $this->afiliacion->cuenta_nomina?>">
                            </label>
                        </div>
                        <div class="col-md-4 mb-3 align-self-end">
                            <label for="banco" class="form-label">Banco</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                <input  type="text" class="form-control" id="banco" name="banco" value="<?php echo $this->afiliacion->banco?>">
                            </label>
                        </div>
                        <div class="col-md-4 mb-3 align-self-end">
                            <label for="tipo_cuenta" class="form-label">Tipo de cuenta</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                <select class="form-select taf" id="tipo_cuenta" name="tipo_cuenta" >
                                    <option value="" selected>Seleccione..</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->tipo_cuenta))=="AHORROS"){echo "selected";}?>  value="AHORROS">AHORROS</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->tipo_cuenta))=="CORRIENTE"){echo "selected";}?>  value="CORRIENTE">CORRIENTE</option>
                                </select>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-12">
                    <div class="bck-green py-2 px-1">
                        <span class="mx-3"><i class="fas fa-money-bill-wave"></i> INFORMACIÓN FINANCIERA</span>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="row caja-form mx-0 mt-3 px-2 py-4 ">
                        <div class="col-3 mb-3">
                            <label for="total_activos" class="form-label">Total activos</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                <input  type="number" class="form-control" id="total_activos" name="total_activos" value="<?php echo $this->afiliacion->total_activos?>">
                            </label>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="total_pasivos" class="form-label">Total pasivos</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                <input  type="number" class="form-control" id="total_pasivos" name="total_pasivos" value="<?php echo $this->afiliacion->total_pasivos?>">
                            </label>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="total_patrimonio" class="form-label">Total patrimonio</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                <input  type="number" class="form-control" id="total_patrimonio" name="total_patrimonio" value="<?php echo $this->afiliacion->total_patrimonio?>">
                            </label>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="ingresos_mensuales" class="form-label">Ingresos mensuales (Actividad principal)</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                <input  type="number" class="form-control" id="ingresos_mensuales" name="ingresos_mensuales" value="<?php echo $this->afiliacion->ingresos_mensuales?>">
                            </label>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="otros_ingresos" class="form-label">Otros ingresos mensuales</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                <input  type="number" class="form-control" id="otros_ingresos" name="otros_ingresos" value="<?php echo $this->afiliacion->otros_ingresos?>">
                            </label>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="egresos_mensuales" class="form-label">Egresos (Gastos) mensuales</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                <input  type="number" class="form-control" id="egresos_mensuales" name="egresos_mensuales" value="<?php echo $this->afiliacion->egresos_mensuales?>">
                            </label>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="descripcion_otros_ingresos" class="form-label">Descripción otros ingresos</label>
                            <label class="input-group col">
                                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                <input  type="text" class="form-control" id="descripcion_otros_ingresos" value="<?php echo $this->afiliacion->descripcion_otros_ingresos?>" >
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-12">
                    <div class="bck-green py-2 px-1">
                        <span class="mx-3"><i class="fas fa-globe"></i> PEP Y OPERACIONES EN MONEDA EXTRANJERA</span>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="row caja-form mx-0 mt-3 px-2 py-4 ">
                        <div class="col-md-6 mb-3 align-self-end">
                            <label for="poder_publico" class="form-label">¿Por su cargo o actividad ejerce algún grado de poder público?</label>
                            <label class="input-group col">
                                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                <select class="form-select" id="poder_publico" name="poder_publico" >
                                    <option value="">Seleccione..</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->poder_publico))=="SI"){echo "selected";}?> value="SI">SI</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->poder_publico))=="NO"){echo "selected";}?> value="NO">NO</option>
                                </select>
                            </label>
                        </div>
                        <div class="col-md-6 mb-3 align-self-end">
                            <label for="recursos_publicos" class="form-label">¿Maneja recursos públicos?</label>
                            <label class="input-group col">
                                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                <select class="form-select" id="recursos_publicos" name="recursos_publicos" >
                                    <option value="">Seleccione..</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->recursos_publicos))=="SI"){echo "selected";}?> value="SI">SI</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->recursos_publicos))=="NO"){echo "selected";}?> value="NO">NO</option>
                                </select>
                            </label>
                        </div>
                        <div class="col-md-6 mb-3 align-self-end align-self-end">
                            <label for="reconocimiento_publico" class="form-label">¿Goza de reconocimiento público?</label>
                            <label class="input-group col">
                                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                <select class="form-select" id="reconocimiento_publico" name="reconocimiento_publico" >
                                    <option value="">Seleccione..</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->reconocimiento_publico))=="SI"){echo "selected";}?> value="SI">SI</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->reconocimiento_publico))=="NO"){echo "selected";}?> value="NO">NO</option>
                                </select>
                            </label>
                        </div>
                        <div class="col-md-6 mb-3 align-self-end">
                            <label for="familiares" class="form-label">¿Tiene familiares hasta el segundo grado de consanguinidad y afinidad que encajen
                                en los escenarios descritos previamente?</label>
                            <label class="input-group col">
                                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                <select class="form-select" id="familiares" name="familiares" >
                                    <option value="">Seleccione..</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->familiares))=="SI"){echo "selected";}?> value="SI">SI</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->familiares))=="NO"){echo "selected";}?> value="NO">NO</option>
                                </select>
                            </label>
                        </div>
                        <div class="col-md-6 mb-3 align-self-end">
                            <label for="operaciones_moneda_extranjera" class="form-label">¿Realiza operaciones en moneda extranjera?</label>
                            <label class="input-group col">
                                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                <select class="form-select" id="operaciones_moneda_extranjera" name="operaciones_moneda_extranjera" >
                                    <option value="">Seleccione..</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->operaciones_moneda_extranjera))=="SI"){echo "selected";}?> value="SI">SI</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->operaciones_moneda_extranjera))=="NO"){echo "selected";}?> value="NO">NO</option>
                                </select>
                            </label>
                        </div>
                        <div class="col-md-6 mb-3 align-self-end">
                            <label for="cuentas_moneda_extranjera" class="form-label">¿Posee cuentas en moneda extranjera?</label>
                            <label class="input-group col">
                                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                <select class="form-select" id="cuentas_moneda_extranjera" name="cuentas_moneda_extranjera" >
                                    <option value="">Seleccione..</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->cuentas_moneda_extranjera))=="SI"){echo "selected";}?> value="SI">SI</option>
                                    <option <?php if(html_entity_decode(str_replace(" ","",$this->afiliacion->cuentas_moneda_extranjera))=="NO"){echo "selected";}?> value="NO">NO</option>
                                </select>
                            </label>
                        </div>
                        <div class="col-md-p mb-3 align-self-end">
                            <label for="banco_pep" class="form-label">Banco</label>
                            <label class="input-group col">
                                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                <input  type="text" class="form-control" id="banco_pep" name="banco_pep" value="<?php echo $this->afiliacion->banco_pep?>">
                            </label>
                        </div>
                        <div class="col-md-p mb-3 align-self-end">
                            <label for="cuenta_pep" class="form-label">Nº de cuenta</label>
                            <label class="input-group col">
                                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                <input  type="text" class="form-control" id="cuenta_pep" name="cuenta_pep" value="<?php echo $this->afiliacion->cuenta_pep?>">
                            </label>
                        </div>
                        <div class="col-md-p mb-3 align-self-end">
                            <label for="moneda" class="form-label">Moneda</label>
                            <label class="input-group col">
                                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                <input  type="text" class="form-control" id="moneda" name="moneda" value="<?php echo $this->afiliacion->moneda?>">
                            </label>
                        </div>
                        <div class="col-md-p mb-3 align-self-end">
                            <label for="ciudad_pep" class="form-label">Ciudad</label>
                            <label class="input-group col">
                                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                <input  type="text" class="form-control" id="ciudad_pep" name="ciudad_pep" value="<?php echo $this->afiliacion->ciudad_pep?>">
                            </label>
                        </div>
                        <div class="col-md-p mb-3 align-self-end">
                            <label for="pais" class="form-label">País</label>
                            <label class="input-group col">
                                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                <input  type="text" class="form-control" id="pais_pep" name="pais_pep" value="<?php echo $this->afiliacion->pais_pep?>">
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-12">
                    <div class="bck-green py-2 px-1">
                        <span class="mx-3"><i class="fas fa-user-group"></i> DESCRIPCIÓN DEL GRUPO FAMILIAR BÁSICO</span>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="row caja-form mx-0 mt-3 px-2 py-4 ">
                        <?php if ($this->afiliacionGf) { $count = 1;?>
                            <?php foreach($this->afiliacionGf as $key =>$value){?>
                            <div class="col-3 mb-3 align-self-end">
                                <label for="nombres_familia" class="form-label">Nombres</label>
                                <label class="input-group col">
                                    <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                    <input  type="text" class="form-control" id="nombres_familia" name="familia[<?php echo $value->id?>][nombres_familia]" value="<?php echo $value->nombres_familia?>">
                                </label>
                            </div>

                            <div class="col-3 mb-3 align-self-end">
                                <label for="apellidos_familia" class="form-label">Apellidos</label>
                                <label class="input-group">
                                    <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                    <input  type="text" class="form-control" id="apellidos_familia" name="familia[<?php echo $value->id?>][apellidos_familia]" value="<?php echo $value->apellidos_familia?>">
                                </label>
                            </div>
                            <div class="col-3 mb-3 align-self-end">
                                <label for="fecha_nacimiento_familia" class="form-label">Fecha de nacimiento</label>
                                <label class="input-group">
                                    <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                    <input  type="date" class="form-control" id="fecha_nacimiento_familia" name="familia[<?php echo $value->id?>][fecha_nacimiento_familia]" value="<?php echo $value->fecha_nacimiento_familia?>">
                                </label>
                            </div>
                            <div class="col-3 mb-3 align-self-end">
                                <label for="lugar_nacimiento_familia" class="form-label">Lugar de nacimiento</label>
                                <label class="input-group">
                                    <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                    <select class="form-select" id="lugar_nacimiento_familia" name="familia[<?php echo $value->id?>][lugar_nacimiento_familia]">
                                        <option value="" selected>Seleccione...</option>
                                        <?php foreach ($this->ciudades as $ciudad): ?>
                                        <?php if($value->lugar_nacimiento_familia==$ciudad->codigo){?> <option selected
                                            value="<?php echo $ciudad->codigo; ?>"
                                            <?php if($this->ciudad_documento==$ciudad->codigo){ echo 'selected'; } ?>>
                                            <?php echo  utf8_encode($ciudad->nombre)." (".utf8_encode($ciudad->departamento).")"; ?></option>
                                        <?php }?>
                                        <?php endforeach ?>
                                    </select>
                                </label>
                            </div>
                            <div class="col-3 mb-3 align-self-end">
                                <label for="tipo_identificacion_familia">Tipo de identificación</label>
                                <label class="input-group">
                                    <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                    <select class="form-select" id="tipo_identificacion_familia"  name="familia[<?php echo $value->id?>][tipo_identificacion_familia]" >
                                        <option value="">Seleccione</option>
                                        <option <?php if($value->tipo_identificacion_familia=="RC"){echo "selected";}?> value="RC">RC</option>
                                        <option <?php if($value->tipo_identificacion_familia=="TI"){echo "selected";}?> value="TI">TI</option>
                                        <option <?php if($value->tipo_identificacion_familia=="CC"){echo "selected";}?> value="CC">CC</option>
                                        <option <?php if($value->tipo_identificacion_familia=="CE"){echo "selected";}?>  value="CE">CE</option>
                                        <option <?php if($value->tipo_identificacion_familia=="Pasaporte"){echo "selected";}?>  value="Pasaporte">Pasaporte</option>
                                        <option <?php if($value->tipo_identificacion_familia=="Otro"){echo "selected";}?>  value="Otro">Otro</option>
                                    </select>
                                </label>
                            </div>
                            <div class="col-3 mb-3 align-self-end">
                                <label for="documento_familia">Documento</label>
                                <label class="input-group">
                                    <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                    <input  type="text" class="form-control" id="documento_familia" name="familia[<?php echo $value->id?>][documento_familia]" value="<?php echo $value->documento_familia?>">
                                </label>
                            </div>
                            <div class="col-3 mb-3 align-self-end">
                                <label for="parentesco_familia">Parentesco</label>
                                <label class="input-group">
                                    <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                    <input  type="text" class="form-control" id="parentesco_familia" name="familia[<?php echo $value->id?>][parentesco_familia]" value="<?php echo $value->parentesco_familia?>">
                                </label>
                            </div>
                            <div class="col-3 mb-3 align-self-end">
                                <label for="devolucion_fallecimiento">% devolución aportes y ahorro en caso de fallecimiento</label>
                                <label class="input-group">
                                    <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                    <input  type="number" class="form-control" id="devolucion_fallecimiento" name="familia[<?php echo $value->id?>][devolucion_fallecimiento]" value="<?php echo $value->devolucion_fallecimiento?>">
                                </label>
                            </div>
                            <?php if($count >= 1) { ?> <hr class="hr-separador"> <?php }?>
                            <?php $count++; } ?>
                        <?php } else { ?>
                            <div class="col-12">
                                Sin información registrada
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-12">
                    <div class="bck-green py-2 px-1">
                        <span class="mx-3"><i class="fas fa-user-group"></i> REFERENCIAS FAMILIARES</span>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="row caja-form mx-0 mt-3 px-2 py-4 ">
                        <div class="col-3 mb-3">
                            <label for="nombres_referencias_familiares" class="form-label">Nombres</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                <input  type="text" class="form-control" id="nombres_referencias_familiares"
                                name="nombres_referencias_familiares"
                                value="<?php echo $this->afiliacion->nombres_referencias_familiares?>">
                            </label>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="apellidos_referencias_familiares" class="form-label">Apellidos</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                <input  type="text" class="form-control" id="apellidos_referencias_familiares"
                                name="apellidos_referencias_familiares"
                                value="<?php echo $this->afiliacion->apellidos_referencias_familiares?>">
                            </label>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="celular_referencias_familiares" class="form-label">Celular</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                <input  type="text" class="form-control" id="celular_referencias_familiares"
                                name="celular_referencias_familiares"
                                value="<?php echo $this->afiliacion->celular_referencias_familiares?>">
                            </label>
                        </div>
                        <div class="col-3 mb-3">
                            <label for="parentesco_referencias_familiares" class="form-label">Parentesco</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                <input  type="text" class="form-control" id="parentesco_referencias_familiares"
                                name="parentesco_referencias_familiares"
                                value="<?php echo $this->afiliacion->parentesco_referencias_familiares?>">
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-12">
                    <div class="bck-green py-2 px-1">
                        <span class="mx-3"><i class="fas fa-user-tag"></i> REFERENCIAS PERSONALES</span>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="row caja-form mx-0 mt-3 px-2 py-4 ">
                        <div class="col-3 mb-3 align-self-end">
                            <label for="nombres_referencias_personales" class="form-label">Nombres</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                <input  type="text" class="form-control" id="nombres_referencias_personales"
                                name="nombres_referencias_personales"
                                value="<?php echo $this->afiliacion->nombres_referencias_personales?>">
                            </label>
                        </div>
                        <div class="col-3 mb-3 align-self-end">
                            <label for="apellidos_referencias_personales" class="form-label">Apellidos</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                <input  type="text" class="form-control" id="apellidos_referencias_personales"
                                name="apellidos_referencias_personales"
                                value="<?php echo $this->afiliacion->apellidos_referencias_personales?>">
                            </label>
                        </div>
                        <div class="col-3 mb-3 align-self-end">
                            <label for="celular_referencias_personales" class="form-label">Celular</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                <input  type="text" class="form-control" id="celular_referencias_personales"
                                name="celular_referencias_personales"
                                value="<?php echo $this->afiliacion->celular_referencias_personales?>">
                            </label>
                        </div>
                        <div class="col-3 mb-3 align-self-end">
                            <label for="parentesco_referencias_personales" class="form-label">Parentesco</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                <input  type="text" class="form-control" id="parentesco_referencias_personales"
                                name="parentesco_referencias_personales"
                                value="<?php echo $this->afiliacion->parentesco_referencias_personales?>">
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-12">
                    <div class="bck-green py-2 px-1">
                        <span class="mx-3"><i class="fas fa-check-circle"></i> AUTORIZACIONES</span>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="row caja-form mx-0 mt-3 px-2 py-4 ">
                        <div class="col-md-12 mb-3">
                            <div class="texto-azul2 justify-text"><b>AL EMPLEADOR Y/O PAGADOR:</b> Autorizo a mi actual o futuro empleador y/o pagador, para que descuente periódicamente, de los derechos económicos que resulten a mi favor y
transfiera al Fondo de Empleados FESDIS las sumas de dinero que adeude a este por conceptos de aportes sociales, ahorros, contribuciones ordinarias y extraordinarias y demás
obligaciones a que haya lugar en razón al vínculo de asociación así surgido. En el evento de no verificarse el descuento acá autorizado, me comprometo a realizar oportunamente
los pagos de las obligaciones a mi cargo en sus oficinas o mediante consignación en la forma que se me indique. Así mismo autorizo a mi actual empleador para que realice
anualmente el incremento de mi aporte social y ahorro permanente en cumplimiento al Estatuto vigente de FESDIS. Igualmente, en caso de desvinculación laboral autorizo de
forma irrevocable a mi empleador a descontar de mis derechos económicos, sin limitación alguna y trasladar a FESDIS las sumas adeudadas a este. Deducir los dineros
necesarios para cubrir las obligaciones de cualquier tipo que hayan surgido en virtud del vínculo con FESDIS y las cuales se cobren por el incumplimiento y/o en aplicación de una
cláusula aceleratoria. A la Secretaría Distrital de Integración Social como generadora del vínculo de asociación, para suministrar, compartir, transmitir, procesar, almacenar mi
información laboral, salarial, de nómina y descuentos a FESDIS, con la finalidad de que el Fondo de Empleados pueda realizar los estudios, análisis y capacidad de crédito, de
igual forma para que ofrezca, promocione, realice campañas de mercadeo con respecto a los servicios ofrecidos por FESDIS.<br>
<b>AL FONDO DE CESANTÍAS:</b> Autorizo a la sociedad administradora de fondos de cesantías, para que al momento de finalizar el vínculo laboral
con mi Empleador, de mi auxilio de cesantías se hagan las retenciones y abonos correspondientes para cancelar las obligaciones contraídas con FESDIS.<br>
<b>AL FONDO DE PENSIONES:</b> Autorizo al fondo de pensiones voluntarias y obligatorias al cual me encuentro afiliado para que de los ahorros que por cualquier concepto tenga, o
pueda llegar a tener en el fondo de pensión, descuente y entregue a FESDIS el saldo que presente en las obligaciones contraídas por mí con el Fondo de Empleados.<br>
En mi calidad de titular de información, actuando libre y voluntariamente, autorizo de manera expresa e irrevocable a FESDIS, o a quién represente sus derechos, a consultar,
solicitar, suministrar, reportar, procesar, y divulgar toda la información que se refiera a mi comportamiento crediticio, financiero, comercial y de servicios, a cualquiera de las
centrales de riesgo existentes al momento del reporte o consulta. Esta autorización no se limita a la obligación que surja como consecuencia de la aprobación y desembolso de un
crédito ahora solicitado, sino que cobija todas las obligaciones pasadas, presentes y futuras que en que intervenga como deudor de FESDIS o quién represente sus derechos. De
igual manera autorizo que todas las comunicaciones a través de las cuales se me notifique el incumplimiento de la(s) obligación(es) a mi cargo, sean enviadas a mi última dirección
de correspondencia o correo electrónico registrados en FESDIS. Lo anterior de conformidad con la Ley 1266 de 2008 y demás normas que la sustituya, modifique, complemente,
derogue o reglamente.<br>
<b>AUTORIZACIÓN DÉBITO AUTOMÁTICO:</b> Autorizo de forma expresa a FESDIS a debitar mensualmente de la cuenta que previamente he registrado en este formulario, para que
en la fecha límite de pago le sean aplicadas a las cuotas del(los) producto(s) adquirido(s) y previamente marcados con la opción y bajo las indicaciones dadas.<br>
<b>AUTORIZACIÓN TRATAMIENTO DATOS PERSONALES:</b> Autorizo a FESDIS a dar tratamiento a mis datos personales para: <b>1)</b> El desarrollo de su objeto social y de la relación
contractual y solidaria que nos vincula, lo que supone el ejercicio de sus derechos y deberes dentro de los que están, sin limitarse a ellos, la atención a mis solicitudes, la
generación de extractos, la realización de actividades de cobranza, entre otros; <b>2)</b> La administración de los productos o servicios comercializados a través de FESDIS de los que
soy titular; <b>3)</b> La adopción de medidas tendientes a la prevención de actividades ilícitas; <b>4)</b> Promover la seguridad; <b>5)</b> La utilización de fotografías en donde yo aparezca para
publicidad, presentaciones y demás aplicaciones de FESDIS. <b>6)</b>. A que me envíen mensajes de texto y correos electrónicos recordándome mis obligaciones o promocionando los
servicios que presta FESDIS <b>7)</b> Demás finalidades establecidas en las políticas y procedimientos de protección de datos definidas por FESDIS, las cuales declaro conocer,
igualmente autorizo expresa e irrevocablemente a FESDIS o a quien represente sus derechos, de forma libre y voluntaria, para consultar mis datos personales en las bases de
datos autorizadas legalmente, con el fin de obtener mi ubicación en los casos en que presente obligaciones en mora y se requiera hacer la gestión de cobro judicial o extrajudicial.
Personas autorizadas para utilizar mi información: La presente autorización se hace extensiva a quien represente los derechos de FESDIS, a quien este contrate para el ejercicio
de los mismos o a quien este ceda sus derechos, sus obligaciones, o su posición contractual a cualquier título, en relación con los productos, servicios o beneficios de los que soy
titular. Vigencia de la autorización: Esta autorización permanecerá vigente, <b>1)</b> Hasta tanto mantenga mi relación asociativa con FESDIS siempre y cuando no tenga ninguna
obligación vigente con FESDIS, evento en el cual, la autorización estará activa hasta su pago total, <b>2)</b> Hasta que sea revocada. Esta revocatoria será procedente en los eventos.<br>
<b>AUTORIZACIÓN DE CANALES DE CONTACTO:</b> Para efectos de la ley 2300 de 2023, autorizo de manera expresa a FESDIS a contactarme a través de los diferentes medios de comunicación establecidos por la ley (llamada telefónica, mensaje de texto, correo electrónico personal, whatsapp, correo certificado a mi dirección de residencia) información registrada en la base de datos de FESDIS, con fines de gestión comercial y/o de cobranza.</div>
            </div>
                        <div class="form-check checkbox col-md-12  mb-3 d-flex justify-content-center mt-2">
                            <label class="container-radio">Autorizo
                                <input  checked type="checkbox"  class="form-check-input" name="autorizaciones" value="0" id="autorizaciones"
                                    >
                                <span class="checkmark"></span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-12">
                    <div class="bck-green py-2 px-1">
                        <span class="mx-3"><i class="fas fa-check-circle"></i> DECLARACIÓN VOLUNTARIA DE ORIGEN DE FONDOS Y ACTIVIDADES LÍCITAS</span>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="row caja-form mx-0 mt-3 px-2 py-4 ">
                        <div class="col-md-12 mb-3">
                            <div class="texto-azul2 justify-text">1. Declaro que los recursos o bienes descritos en el formato de vinculación y/o actualización de datos del Fondo de Empleados FESDIS, proviene de actividades lícitas, de
conformidad con la normatividad colombiana. <br>2. Que no admitiré que terceros efectúen depósitos en mis cuentas de fondos, provenientes de las actividades ilícitas contempladas
en el código penal colombiano o en cualquier otra norma que lo adicione, ni efectuaré transacciones destinadas a tales actividades o a favor de personas relacionadas con las
mismas. <br>3. Que todas las actividades o ingresos que se perciben provienen de actividades lícitas. <br>4. Que no me encuentro en ninguna lista de reporte internacional o bloqueado
por actividades de narcotráfico, lavado de activos o delitos asociados al turismo sexual con menores de edad. <br>5. Que en mi contra no se adelanta ningún proceso en instancias
nacionales o internacionales por ninguno de los aspectos anteriores. <br>6. Autorizo a resolver cualquier acuerdo, beneficio, negocio o contrato celebrado con el Fondo de Empleados
FESDIS o cualquiera de sus capítulos, en caso de infracción de cualquier de los numerales contenidos en este documento, eximiendo a la entidad de toda responsabilidad que se
derive por información errónea, falsa o inexacta que yo hubiere proporcionado en este documento o violación del mismo.</div>
                        </div>
                        <div class="form-check checkbox col-md-12  mb-3 d-flex justify-content-center mt-2">
                            <label class="container-radio">Autorizo
                                <input  checked type="checkbox" class="form-check-input" name="declaracion" value="0" id="declaracion" >
                                <span class="checkmark"></span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="row caja-form mx-0 mt-3 px-2 py-4 ">
                        <div class="col-12 mb-3">
                            <div class="color-verde justify-text">Como constancia de haber leído y aceptado lo anterior, declaro que la informacion
                                que he suministrado es exacta en todas sus partes y me obligo a confirmar los datos suministrados y
                                actualizarlo anualmente</div>
                        </div>
                        <div class="col-md-6 mb-3 align-self-end">
                            <label for="autorizacion_nombres" class="form-label">Nombres</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                <input  type="text" class="form-control" id="autorizacion_nombres" name="autorizacion_nombres"   value="<?php echo $this->afiliacion->autorizacion_nombres?>" >
                            </label>
                        </div>
                        <div class="col-md-6 mb-3 align-self-end">
                            <label for="autorizacion_cedula" class="form-label">CC</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                <input  type="text" class="form-control" id="autorizacion_cedula" name="autorizacion_cedula" value="<?php echo $this->afiliacion->autorizacion_cedula?>" >
                            </label>
                        </div>
                        <div class="col-md-6 mb-3 align-self-end">
                            <label for="autorizacion_expedicion" class="form-label">Lugar de expedición</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                <select  class="form-select" id="lugar_nacimiento" name="lugar_nacimiento">
                                    <option value="" selected></option>
                                    <?php foreach ($this->ciudades as $ciudad): ?>
                                    <option 
                                        value="<?php echo $ciudad->codigo; ?>"
                                        <?php if($this->afiliacion->autorizacion_expedicion==$ciudad->codigo){ echo 'selected'; } ?>>
                                        <?php echo  utf8_encode($ciudad->nombre)." (".utf8_encode($ciudad->departamento).")"; ?></option>
                                
                                    <?php endforeach ?>
                                </select>
                            </label>
                        </div>
                        <div class="col-md-6 mb-3 align-self-end">
                            <label for="fecha_expedicion" class="form-label">Fecha de expedición</label>
                            <label class="input-group">
                                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                                <input input type="date" class="form-control"  placeholder="yyyy-mm-dd" pattern="(?:19|20)[0-9]{2}-(?:(?:0[1-9]|1[0-2])-(?:0[1-9]|1[0-9]|2[0-9])|(?:(?!02)(?:0[1-9]|1[0-2])-(?:30))|(?:(?:0[13578]|1[02])-31))"
                                    id="fecha_expedicion" name="fecha_expedicion" value="<?php if($this->afiliacion->fecha_expedicion!=""){$Fechaexpedicion = date("Y-m-d", strtotime($this->afiliacion->fecha_expedicion)); echo $Fechaexpedicion;} ?>">
                            </label>
                        </div>
                        <div class="form-check checkbox col-md-12  mb-3 d-flex justify-content-center mt-4">
                            <label class="container-radio">Autorizo
                                <input  checked type="checkbox" class="form-check-input" name="declaracion" value="0" id="declaracion" >
                                <span class="checkmark"></span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-12">
                    <div class="bck-green py-2 px-1">
                        <span class="mx-3"><i class="fas fa-folder-open"></i> DOCUMENTOS</span>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="row caja-form mx-0 mt-3 px-2 py-4 ">
                        <div class="col-md-1 mb-3 align-self-start">
                            <span class="color-verde">Requisitos:</span>
                        </div>
                        <div class="col-md-11 ps-4 mb-3 align-self-end">
                            <div class="col-12">
                                <p class="color-verde">* Funcionarios de Planta: Fotocopia legible al 150 % del documento de identidad y certificación laboral.<br>
                                    * Contratistas: Fotocopia legible al 150 % del documento de identidad y contrato con registro de firmas digitales.
                                </p>
                            </div>
                            
                            <div class="row col-12 mb-3">
                                <div class="col-md-3 align-self-center">
                                    <span class="color-verde">Documento de identidad</span>
                                </div>
                                <div class="col-md-9 d-flex" id="">
                                    
                                    <a class="btn btn-azul me-3" href="/files/<?php echo $this->afiliacion->archivo_cedula?>" target="_blank">Clic para ver el documento</a>
                                    <input type="file" name="archivo_cedula" id="archivo_cedula" class="form-control  file-document" data-bs-buttonName="btn-primary" onchange="validardocumento('archivo_cedula');" accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint, text/plain, application/pdf, image/gif, image/jpg, image/jpeg, image/png">
                                    
                                </div>
                            </div>
                            
                            <div class="row col-12 mb-3">
                                <div class="col-md-3 align-self-center">
                                    <span class="color-verde">Certificación laboral (funcionarios de Planta) - Contrato con registro de firmas digitales (Contratistas)</span>
                                </div>
                                <div class="col-md-9" id="">
                                    <div class="d-flex">
                                        <a class="btn btn-azul me-3" href="/files/<?php echo $this->afiliacion->archivo_desprendible ?>" target="_blank">Clic para ver el documento</a>
                                        <input type="file" name="archivo_desprendible" id="archivo_desprendible" class="form-control  file-document" data-buttonName="btn-primary" onchange="validardocumento('archivo_desprendible');" accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint, text/plain, application/pdf,image/png, image/jpeg">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row col-12 mb-3">
                                <div class="col-md-3 align-self-center">
                                    <span class="color-verde">Último desprendible de pago</span>
                                </div>
                                <div class="col-md-9 d-flex" id="">
                                    <a class="btn btn-azul me-3" href="/files/<?php echo $this->afiliacion->archivo_contrato?>" target="_blank">Clic para ver el documento</a>
                                    <input type="file" name="archivo_contrato" id="archivo_contrato" class="form-control  file-document" data-buttonName="btn-primary" onchange="validardocumento('archivo_contrato');" accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint, text/plain, application/pdf ,image/png, image/jpeg" >
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <input type="hidden" name="fecha_solicitud" value="<?php echo $this->afiliacion->fecha_solicitud?>">
    <input type="hidden" name="validacion" value="<?php echo $this->afiliacion->validacion?>">
    <input type="hidden" name="fecha_validacion" value="<?php echo $this->afiliacion->fecha_validacion?>">
   
    <input type="hidden" name="id" value="<?php echo $this->afiliacion->id?>">
    <div class="col-12 text-center mb-4">
        <button type="submit" class="btn btn-verde" target="_blank">Actualizar</button>
    </div>

</form>
    
    
    <!-- Modal -->
<div class="modal fade" id="doc1Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Editar cedula</h5>
        <button type="button" class="close btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="/administracion/afiliacion/editarCedula" class="row p-3 modalForm" id="form1" enctype="multipart/form-data">
          <div class="custom-file col-12">
            <label class="custom-file-label form-label" for="archivoCedula">Elegir archivo</label>
            <label class="input-group">
                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                <input type="file" class="custom-file-input file-document w-100" id="archivoCedula" required name="archivo_cedula">
            </label>            
          </div>
          <div class="col-12 mt-2 d-flex justify-content-center">
            <input type="hidden" name="id" value="<?php echo $this->afiliacion->id?>">
            <button type="submit" class="btn btn-verde mt-3">Actualizar</button>
          </div>
          <div class="col-12 mt-3 success-message">
            <div class="alert alert-success" role="alert">
              <span>Actualizado correctamente, si desea ver el nuevo archivo por favor recargue la pagina.</span>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="doc2Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Editar Certificado Laboral</h5>
        <button type="button" class="close btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="/administracion/afiliacion/editarCedula" class="row p-3 modalForm">
          <div class="custom-file col-12">
            <label class="custom-file-label dos form-label" for="archivoDesprendible">Elegir archivo</label>
            <label class="input-group">
                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                <input type="file" class="custom-file-input file-document" id="archivoDesprendible" required name="archivo_desprendible">
            </label>
            
          </div>
          <div class="col-12 mt-2 d-flex justify-content-center">
            <input type="hidden" name="id" value="<?php echo $this->afiliacion->id?>">
            <button type="submit" class="btn btn-verde mt-3">Actualizar</button>
          </div>
          <div class="col-12 mt-3 success-message">
            <div class="alert alert-success" role="alert">
              <span>Actualizado correctamente, si desea ver el nuevo archivo por favor recargue la pagina.</span>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="doc3Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Editar Desprendible de pago</h5>
        <button type="button" class="close btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="/administracion/afiliacion/editarCedula" class="row p-3 modalForm">
          <div class="custom-file col-12">
            <label class="custom-file-label dos form-label" for="archivoPago">Elegir archivo</label>
            <label class="input-group">
                <span class="input-group-text input-icono"><i class="fas fa-pencil-alt"></i></span>
                <input type="file" class="custom-file-input file-document" id="archivoPago" required name="archivo_contrato">
            </label>            
          </div>
          <div class="col-12 mt-2 d-flex justify-content-center">
            <input type="hidden" name="id" value="<?php echo $this->afiliacion->id?>">
            <button type="submit" class="btn btn-verde mt-3">Actualizar</button>
          </div>
          <div class="col-12 mt-3 success-message">
            <div class="alert alert-success" role="alert">
              <span>Actualizado correctamente, si desea ver el nuevo archivo por favor recargue la pagina.</span>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>


