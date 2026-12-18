
<div class="text-left color-azul-oscuro mb-2 step-bck pb-2 pt-3">
  <div class="container">
    <span class="font-weight-bold">Paso 1 de 5 &nbsp;<i class="fa fa-angle-right" aria-hidden="true"></i></span>
  </div>
</div>

<div class="container afiliaciones py-5" >

    <form class="row g-3 needs-validation" novalidate action="/page/afiliacion/step2<?php if($this->af){ echo '?edit=1'; } ?>" method="post" enctype="multipart/form-data" onsubmit="return validarCorreo(),validarDocumento()" id="form">

        <input type="hidden" value="1" name="post_edit">
        <input type="hidden" name="id" value="<?php echo $this->af->id ?>">

        <div class="col-md-12 mb-1 align-self-end">
            <label for="tipo_solicitud">Tipo de solicitud</label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text icono-bck-input"><img src="/skins/page/images/corte2/Icono-Solicitud.png"></span>
                </div>
                <select class="form-control" id="tipo_solicitud" name="tipo_solicitud" required>
                    <?php if($_GET["type"] == 1){ ?>
                        <option value="Afiliacion">Afiliación</option>
                    <?php } ?>
                    <?php if($_GET["type"] == 2){ ?>
                        <option value="Reingreso" >Reingreso</option>
                    <?php  } ?>
                    <?php if($this->af->tipo_solicitud == 'Actualizacion de datos' OR $_GET["type"] == 3){ ?>
                        <option value="Actualizacion de datos">Actualización de datos</option>
                    <?php } ?>
                <!-- <option value="Actualizacion de datos">Actualización de datos</option> -->
                </select>
            </div>
        </div>
        
        <div class="d-flex my-4 pr-1 pl-1">
            <span class="titulo-section">DATOS E INFORMACIÓN DEL SOLICITANTE</span>
            <hr class="title-line">
        </div>

        <div class="row my-4 py-4 px-2 caja-form">

            <div class="col-6 mb-3">
                <label class="form-label" for="nombres">Nombres</label>
                <input type="text" class="form-control" id="nombres" name="nombres" required value="<?= $this->af->nombres ?>" minlength="3" pattern="[^\d]*">
                <div class="invalid-feedback">No se permiten números, y debe contener minimo 3 caracteres</div>
            </div>
            <div class="col-6 mb-3">
                <label class="form-label" for="apellidos">Apellidos</label>
                <input type="text" class="form-control" id="apellidos" name="apellidos" required value="<?= $this->af->apellidos ?>" minlength="3" pattern="[^\d]*">
                <div class="invalid-feedback">No se permiten números, y debe contener minimo 3 caracteres</div>
            </div>
            <div class="col-3 mb-3">
                <label class="form-label" for="fecha_nacimiento">Fecha de nacimiento</label>
                <input type="date" placeholder="yyyy-mm-dd" pattern="(?:19|20)[0-9]{2}-(?:(?:0[1-9]|1[0-2])-(?:0[1-9]|1[0-9]|2[0-9])|(?:(?!02)(?:0[1-9]|1[0-2])-(?:30))|(?:(?:0[13578]|1[02])-31))" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento"
                    max="<?php echo (date("Y")-18).date("-m-d"); ?>" required value="<?= $this->af->fecha_nacimiento ?>">
                <div class="invalid-feedback">Campo requerido</div>
            </div>
            <div class="col-3 mb-3">
                <label class="form-label" for="lugar_nacimiento">Lugar de nacimiento</label>
                <select class="form-select" id="lugar_nacimiento" name="lugar_nacimiento" required>
                    <option value="" selected>Seleccione...</option>
                    <option value="11001">BOGOTÁ (Bogotá D.C)</option>
                    <?php foreach ($this->ciudades as $ciudad): ?>
                    <option value="<?php echo $ciudad->codigo; ?>"
                        <?php if($this->af->lugar_nacimiento == $ciudad->codigo){ echo 'selected'; } ?>>
                        <?php echo  utf8_encode($ciudad->nombre)." (".utf8_encode($ciudad->departamento).")"; ?>
                    </option>
                    <?php endforeach ?>
                </select>
                <div class="invalid-feedback">Campo requerido</div>
            </div>
            <div class="col-3 mb-3">
                <label class="form-label" for="tipo_identificacion">Tipo de identificación</label>
                <select class="form-control" id="tipo_identificacion" name="tipo_identificacion" required>
                    <option value="" selected>Seleccione</option>
                    <option value="CC" <?php if($this->af->tipo_identificacion == 'CC'){ echo 'selected'; } ?>>CC</option>
                    <option value="CE" <?php if($this->af->tipo_identificacion == 'CE'){ echo 'selected'; } ?>>CE</option>
                    <option value="Pasaporte" <?php if($this->af->tipo_identificacion == 'Pasaporte'){ echo 'selected'; } ?>>Pasaporte</option>
                    <option value="Otro" <?php if($this->af->tipo_identificacion == 'Otro'){ echo 'selected'; } ?>>Otro</option>
                </select>
                <div class="invalid-feedback">Campo requerido</div>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label" for="documento">Documento</label>
                <input type="tel" class="form-control" id="documento" name="documento" onkeyup="validarUsuario()" required value="<?= $this->af->documento ?>" pattern="[0-9]{7,15}" minlength="7" maxlength="15">
                <small id="" class="errorusuario text-danger d-none pt-2" role="alert">Usted ya ha realizado una solicitud con este número de documento</small>
                <div class="invalid-feedback">Debe de contener entre 7 y 15 caracteres</div>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label" for="documento">Confirme su documento</label>
                <input type="tel" class="form-control" id="documento2" name="documento2" required value="<?= $this->af->documento ?>" pattern="[0-9]{7,15}" minlength="7" maxlength="15">
                <div class="invalid-feedback">Debe de contener entre 7 y 15 caracteres</div>
            </div>
            
            <div class="col-md-3 mb-3">
                <label class="form-label" for="genero">Género</label>
                <select class="form-select" id="genero" name="genero" required>
                    <option value="" selected>Seleccione...</option>
                    <option value="F" <?php if($this->af->genero == 'F'){ echo 'selected'; } ?>>Femenino</option>
                    <option value="M" <?php if($this->af->genero == 'M'){ echo 'selected'; } ?>>Masculino</option>
                </select>
                <div class="invalid-feedback">Campo requerido</div>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label" for="estado_civil">Estado civil</label>
                <select class="form-select" id="estado_civil" name="estado_civil" required>
                    <option value="" selected>Seleccione...</option>
                    <option value="SOLTERO" <?php if($this->af->estado_civil == 'SOLTERO'){ echo 'selected'; } ?>>Soltero(a)</option>
                    <option value="CASADO" <?php if($this->af->estado_civil == 'CASADO'){ echo 'selected'; } ?>>Casado(a)</option>
                    <option value="DIVORCIADO" <?php if($this->af->estado_civil == 'DIVORCIADO'){ echo 'selected'; } ?>>Separado(a)</option>
                    <option value="VIUDO" <?php if($this->af->estado_civil == 'VIUDO'){ echo 'selected'; } ?>>Viudo(a)</option>
                    <option value="UNION LIBRE" <?php if($this->af->estado_civil == 'UNION LIBRE'){ echo 'selected'; } ?>>Unión libre</option>
                </select>
                <div class="invalid-feedback">Campo requerido</div>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label" for="mujer_cabeza_familia">Mujer cabeza de familia</label>
                <select class="form-select" id="mujer_cabeza_familia" name="mujer_cabeza_familia" required>
                    <option value="" selected>Seleccione...</option>
                    <option value="SI" <?php if($this->af->mujer_cabeza_familia == 'SI'){ echo 'selected'; } ?>>SI</option>
                    <option value="NO" <?php if($this->af->mujer_cabeza_familia == 'NO'){ echo 'selected'; } ?>>NO</option>
                </select>
                <div class="invalid-feedback">Campo requerido</div>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label" for="personas_cargo">Nº de personas a cargo</label>
                <input type="number" class="form-control" id="personas_cargo" name="personas_cargo" min="0" required value="<?= $this->af->personas_cargo; ?>">
                <div class="invalid-feedback">Campo requerido</div>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label" for="direccion_residencia">Dirección de residencia</label>
                <input type="text" class="form-control" id="direccion_residencia" name="direccion_residencia" required value="<?= $this->af->direccion_residencia; ?>" minlength="3">
                <div class="invalid-feedback">Campo requerido, debe contener minimo 3 caracteres</div>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label" for="barrio">Barrio</label>
                <input type="text" class="form-control" id="barrio" name="barrio" required value="<?= $this->af->barrio; ?>"  minlength="3">
                <div class="invalid-feedback">Campo requerido, debe contener minimo 3 caracteres</div>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label" for="ciudad">Ciudad</label>
                <select class="form-select" id="ciudad" name="ciudad" required>
                    <option value="" selected>Seleccione...</option>
                    <option value="11001">BOGOTÁ (Bogotá D.C)</option>
                    <?php foreach ($this->ciudades as $ciudad): ?>
                    <option value="<?php echo $ciudad->codigo; ?>"
                        <?php if($this->af->ciudad==$ciudad->codigo){ echo 'selected'; } ?>>
                        <?php echo  utf8_encode($ciudad->nombre)." (".utf8_encode($ciudad->departamento).")"; ?>
                    </option>
                    <?php endforeach ?>
                </select>
                <div class="invalid-feedback">Campo requerido</div>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label" for="celular">Celular</label>
                <input type="tel" class="form-control" id="celular" name="celular" pattern="[0-9]{10}" maxlength="10" required value="<?= $this->af->celular; ?>">
                <div class="invalid-feedback">Ingrese un número de 10 dígitos</div>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label" for="reside_vivienda">¿Reside en vivienda?</label>
                <select class="form-select" id="reside_vivienda" name="reside_vivienda">
                    <option value="">Seleccione</option>
                    <option value="Propia" <?php if($this->af->reside_vivienda == 'Propia'){ echo 'selected'; } ?>>Propia</option>
                    <option value="Familiar" <?php if($this->af->reside_vivienda == 'Familiar'){ echo 'selected'; } ?>>Familiar</option>
                    <option value="Arrendado" <?php if($this->af->reside_vivienda == 'Arrendado'){ echo 'selected'; } ?>>Arrendada</option>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label" for="estrato">Estrato</label>
                <select class="form-select" id="estrato" name="estrato">
                    <option value="" selected>Seleccione...</option>
                    <option value="1" <?php if($this->af->estrato == '1'){ echo 'selected'; } ?>>1</option>
                    <option value="2" <?php if($this->af->estrato == '2'){ echo 'selected'; } ?>>2</option>
                    <option value="3" <?php if($this->af->estrato == '3'){ echo 'selected'; } ?>>3</option>
                    <option value="4" <?php if($this->af->estrato == '4'){ echo 'selected'; } ?>>4</option>
                    <option value="5" <?php if($this->af->estrato == '5'){ echo 'selected'; } ?>>5</option>
                    <option value="6" <?php if($this->af->estrato == '6'){ echo 'selected'; } ?>>6</option>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label" for="nivel_estudios">Nivel de estudios</label>
                <select class="form-select" id="nivel_estudios" name="nivel_estudios">
                    <option value="" selected>Seleccione...</option>
                    <option value="Ninguno" <?php if($this->af->nivel_estudios == 'Ninguno'){ echo 'selected'; } ?>>Ninguno</option>
                    <option value="Primaria" <?php if($this->af->nivel_estudios == 'Primaria'){ echo 'selected'; } ?>>Primaria</option>
                    <option value="Bachillerato" <?php if($this->af->nivel_estudios == 'Bachillerato'){ echo 'selected'; } ?>>Bachillerato</option>
                    <option value="Técnico" <?php if($this->af->nivel_estudios == 'Técnico'){ echo 'selected'; } ?>>Técnico</option>
                    <option value="Tecnología" <?php if($this->af->nivel_estudios == 'Tecnología'){ echo 'selected'; } ?>>Tecnología</option>
                    <option value="Universitario" <?php if($this->af->nivel_estudios == 'Universitario'){ echo 'selected'; } ?>>Universitario</option>
                    <option value="Especialización" <?php if($this->af->nivel_estudios == 'Especialización'){ echo 'selected'; } ?>>Especialización</option>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label" for="profesion">Profesión</label>
                <input type="text" class="form-control" id="profesion" name="profesion" required value="<?= $this->af->profesion; ?>" minlength="3">
                <div class="invalid-feedback">Campo requerido, debe contener minimo 3 caracteres</div>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label" for="correo">Correo electrónico personal</label>
                <input type="email" class="form-control" id="correo" name="correo" required value="<?= $this->af->correo; ?>">
                <div class="invalid-feedback">Campo requerido, incluye un "@"</div>
            </div>
            <div class="col-md-4 mb-3 d-none">
                <label for="envio_correspondencia">Envío de correspondencia</label>
                <input type="text" class="form-control" id="envio_correspondencia" name="envio_correspondencia" value="<?= $this->af->envio_correspondencia; ?>">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label" for="correo2">Confirme su correo electrónico personal</label>
                <input type="email" class="form-control" id="correo2" name="correo2" required value="<?= $this->af->correo; ?>">
                <div class="invalid-feedback">Campo requerido, incluye un "@"</div>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label" for="es_referido">¿Es referido?</label>
                <?php $esReferido = $this->af->referido_nombre ? '1' : '0'; ?>
                <select class="form-select form-control" id="es_referido" name="es_referido">
                    <option value="0" <?= $esReferido == '0' ? 'selected' : '' ?>>No</option>
                    <option value="1" <?= $esReferido == '1' ? 'selected' : '' ?>>Sí</option>
                </select>
            </div>
            <div class="col-md-5 mb-3 <?= $esReferido == '1' ? '' : 'd-none' ?>" id="referido_nombre_wrap">
                <label class="form-label" for="referido_nombre">Nombre completo de quien lo refirió</label>
                <input type="text" class="form-control" id="referido_nombre" name="referido_nombre" value="<?= htmlspecialchars($this->af->referido_nombre ?? '') ?>" autocomplete="off">
                <div class="invalid-feedback">Ingrese el nombre completo</div>
            </div>

        </div>

        <div class="d-flex my-4 pr-1 pl-1">
            <span class="titulo-section">INFORMACIÓN LABORAL</span>
            <hr class="title-line">
        </div>


        <div class="row my-4 py-4 px-2 caja-form">

            <div class="col-md-3 mb-3">
                <label class="form-label" for="tipo_vinculacion">Tipo de vinculación</label>
                <select class="form-select" id="tipo_vinculacion" name="tipo_vinculacion">
                    <option value="" selected>Seleccione</option>
                    <option value="Carrera Administrativa" <?php if($this->af->tipo_vinculacion == 'Carrera Administrativa'){ echo 'selected'; } ?>>Carrera Administrativa</option>
                    <option value="Provisional" <?php if($this->af->tipo_vinculacion == 'Provisional'){ echo 'selected'; } ?>>Provisional</option>
                    <option value="Libre nombramiento" <?php if($this->af->tipo_vinculacion == 'Libre nombramiento'){ echo 'selected'; } ?>>Libre nombramiento</option>
                    <option value="Contratista" <?php if($this->af->tipo_vinculacion == 'Contratista'){ echo 'selected'; } ?>>Contratista</option>
                    <option value="Pensionado" <?php if($this->af->tipo_vinculacion == 'Pensionado'){ echo 'selected'; } ?>>Pensionado</option>
                    <option value="otro" id="otro">Otro</option>
                </select>
                <div class="d-none" id="campo_otro">
                    <label>¿Cuál?</label>
                    <input type="text" class="form-control" value="">
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label" for="subdireccion_trabajo">Subdirección donde labora</label>
                <select class="form-select" id="subdireccion_trabajo" name="subdireccion_trabajo" required>
                    <option value="" selected>Seleccione</option>
                    <option value="NIVEL CENTRAL" <?php if($this->af->subdireccion_trabajo == 'NIVEL CENTRAL'){ echo 'selected'; } ?>>NIVEL CENTRAL</option>
                    <option value="SUB LOCAL USAQUEN" <?php if($this->af->subdireccion_trabajo == 'SUB LOCAL USAQUEN'){ echo 'selected'; } ?>>SUB LOCAL USAQUEN</option>
                    <option value="SUB LOCAL CHAPINERO" <?php if($this->af->subdireccion_trabajo == 'SUB LOCAL CHAPINERO'){ echo 'selected'; } ?>>SUB LOCAL CHAPINERO</option>
                    <option value="SUB LOCAL SAN CRISTOBAL" <?php if($this->af->subdireccion_trabajo == 'SUB LOCAL SAN CRISTOBAL'){ echo 'selected'; } ?>>SUB LOCAL SAN CRISTOBAL</option>
                    <option value="SUB LOCAL TUNJUELITO" <?php if($this->af->subdireccion_trabajo == 'SUB LOCAL TUNJUELITO'){ echo 'selected'; } ?>>SUB LOCAL TUNJUELITO</option>
                    <option value="SUB LOCAL BOSA" <?php if($this->af->subdireccion_trabajo == 'SUB LOCAL BOSA'){ echo 'selected'; } ?>>SUB LOCAL BOSA</option>
                    <option value="SUB LOCAL FONTIBON" <?php if($this->af->subdireccion_trabajo == 'SUB LOCAL FONTIBON'){ echo 'selected'; } ?>>SUB LOCAL FONTIBON</option>
                    <option value="SUB LOCAL ENGATIVA" <?php if($this->af->subdireccion_trabajo == 'SUB LOCAL ENGATIVA'){ echo 'selected'; } ?>>SUB LOCAL ENGATIVA</option>
                    <option value="SUB LOCAL SUBA" <?php if($this->af->subdireccion_trabajo == 'SUB LOCAL SUBA'){ echo 'selected'; } ?>>SUB LOCAL SUBA</option>
                    <option value="SUB LOCAL LOS MARTIRES" <?php if($this->af->subdireccion_trabajo == 'SUB LOCAL LOS MARTIRES'){ echo 'selected'; } ?>>SUB LOCAL LOS MARTIRES</option>
                    <option value="SUB LOCAL KENNEDY" <?php if($this->af->subdireccion_trabajo == 'SUB LOCAL KENNEDY'){ echo 'selected'; } ?>>SUB LOCAL KENNEDY</option>
                    <option value="SUB LOCAL BARRIOS UNIDOS - TEUSAQUILLO" <?php if($this->af->subdireccion_trabajo == 'SUB LOCAL BARRIOS UNIDOS - TEUSAQUILLO'){ echo 'selected'; } ?>>SUB LOCAL BARRIOS UNIDOS - TEUSAQUILLO</option>
                    <option value="SUB LOCAL SANTA FE - LA CANDELARIA" <?php if($this->af->subdireccion_trabajo == 'SUB LOCAL SANTA FE - LA CANDELARIA'){ echo 'selected'; } ?>>SUB LOCAL SANTA FE - LA CANDELARIA</option>
                    <option value="SUB LOCAL USME - SUMAPAZ" <?php if($this->af->subdireccion_trabajo == 'SUB LOCAL USME - SUMAPAZ'){ echo 'selected'; } ?>>SUB LOCAL USME - SUMAPAZ</option>
                    <option value="SUB LOCAL CIUDAD BOLIVAR" <?php if($this->af->subdireccion_trabajo == 'SUB LOCAL CIUDAD BOLIVAR'){ echo 'selected'; } ?>>SUB LOCAL CIUDAD BOLIVAR</option>
                    <option value="SUB LOCAL PUENTE ARANDA" <?php if($this->af->subdireccion_trabajo == 'SUB LOCAL PUENTE ARANDA'){ echo 'selected'; } ?>>SUB LOCAL PUENTE ARANDA</option>
                    <option value="SUB RAFAEL URIBE URIBE" <?php if($this->af->subdireccion_trabajo == 'SUB RAFAEL URIBE URIBE'){ echo 'selected'; } ?>>SUB RAFAEL URIBE URIBE</option>
                </select>
                <div class="invalid-feedback">Campo requerido</div>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label" for="dependencia_trabajo">Área o unidad operativa</label>
                <input type="text" class="form-control" id="dependencia_trabajo" name="dependencia_trabajo" required value="<?= $this->af->dependencia_trabajo; ?>" minlength="3">
                <div class="invalid-feedback">Campo requerido, debe contener minimo 3 caracteres</div>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label" for="fecha_ingreso">Fecha de ingreso a la entidad</label>
                <input type="date" placeholder="yyyy-mm-dd" pattern="(?:19|20)[0-9]{2}-(?:(?:0[1-9]|1[0-2])-(?:0[1-9]|1[0-9]|2[0-9])|(?:(?!02)(?:0[1-9]|1[0-2])-(?:30))|(?:(?:0[13578]|1[02])-31))" class="form-control" id="fecha_ingreso" name="fecha_ingreso" required value="<?= $this->af->fecha_ingreso; ?>">
                <div class="invalid-feedback">Campo requerido</div>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label" for="cargo">Cargo</label>
                <select class="form-select" id="cargo" name="cargo" required>
                    <option value="" selected>Seleccione</option>
                    <option value="ASESOR" <?php if($this->af->cargo == 'ASESOR'){ echo 'selected'; } ?>>ASESOR</option>
                    <option value="AUXILIAR ADMINISTRATIVO" <?php if($this->af->cargo == 'AUXILIAR ADMINISTRATIVO'){ echo 'selected'; } ?>>AUXILIAR ADMINISTRATIVO</option>
                    <option value="AUXILIAR AREA SALUD" <?php if($this->af->cargo == 'AUXILIAR AREA SALUD'){ echo 'selected'; } ?>>AUXILIAR AREA SALUD</option>
                    <option value="AUXILIAR DE SERVICIOS GENERALES" <?php if($this->af->cargo == 'AUXILIAR DE SERVICIOS GENERALES'){ echo 'selected'; } ?>>AUXILIAR DE SERVICIOS GENERALES</option>
                    <option value="COMISARIO DE FAMILIA" <?php if($this->af->cargo == 'COMISARIO DE FAMILIA'){ echo 'selected'; } ?>>COMISARIO DE FAMILIA</option>
                    <option value="CONDUCTOR" <?php if($this->af->cargo == 'CONDUCTOR'){ echo 'selected'; } ?>>CONDUCTOR</option>
                    <option value="CONTRATISTA" <?php if($this->af->cargo == 'CONTRATISTA'){ echo 'selected'; } ?>>CONTRATISTA</option>
                    <option value="INSTRUCTOR" <?php if($this->af->cargo == 'INSTRUCTOR'){ echo 'selected'; } ?>>INSTRUCTOR</option>
                    <option value="JEFE DE OFICINA" <?php if($this->af->cargo == 'JEFE DE OFICINA'){ echo 'selected'; } ?>>JEFE DE OFICINA</option>
                    <option value="JEFE DE OFICINA ASESORA" <?php if($this->af->cargo == 'JEFE DE OFICINA ASESORA'){ echo 'selected'; } ?>>JEFE DE OFICINA ASESORA</option>
                    <option value="MEDICO GENERAL" <?php if($this->af->cargo == 'MEDICO GENERAL'){ echo 'selected'; } ?>>MEDICO GENERAL</option>
                    <option value="ODONTOLOGO" <?php if($this->af->cargo == 'ODONTOLOGO'){ echo 'selected'; } ?>>ODONTOLOGO</option>
                    <option value="OPERARIO" <?php if($this->af->cargo == 'OPERARIO'){ echo 'selected'; } ?>>OPERARIO</option>
                    <option value="PENSIONADO (A)" <?php if($this->af->cargo == 'PENSIONADO (A)'){ echo 'selected'; } ?>>PENSIONADO (A)</option>
                    <option value="PROFESIONAL ESPECIALIZADO" <?php if($this->af->cargo == 'PROFESIONAL ESPECIALIZADO'){ echo 'selected'; } ?>>PROFESIONAL ESPECIALIZADO</option>
                    <option value="PROFESIONAL UNIVERSITARIO" <?php if($this->af->cargo == 'PROFESIONAL UNIVERSITARIO'){ echo 'selected'; } ?>>PROFESIONAL UNIVERSITARIO</option>
                    <option value="SECRETARIO" <?php if($this->af->cargo == 'SECRETARIO'){ echo 'selected'; } ?>>SECRETARIO</option>
                    <option value="SECRETARIO  EJECUTIVO " <?php if($this->af->cargo == 'SECRETARIO  EJECUTIVO '){ echo 'selected'; } ?>>SECRETARIO  EJECUTIVO </option>
                    <option value="SECRETARIO DE DESPACHO" <?php if($this->af->cargo == 'SECRETARIO DE DESPACHO'){ echo 'selected'; } ?>>SECRETARIO DE DESPACHO</option>
                    <option value="SUBDIRECTOR ADMINISTRATIVO O FINANCIERO O TECNICO U OPERATIVO" <?php if($this->af->cargo == 'SUBDIRECTOR ADMINISTRATIVO O FINANCIERO O TECNICO U OPERATIVO'){ echo 'selected'; } ?>>SUBDIRECTOR ADMINISTRATIVO O FINANCIERO O TECNICO U OPERATIVO</option>
                    <option value="SUBSECRETARIO DE DESPACHO" <?php if($this->af->cargo == 'SUBSECRETARIO DE DESPACHO'){ echo 'selected'; } ?>>SUBSECRETARIO DE DESPACHO</option>
                    <option value="TECNICO OPERATIVO" <?php if($this->af->cargo == 'TECNICO OPERATIVO'){ echo 'selected'; } ?>>TECNICO OPERATIVO</option>
                    <option value="OTRO" <?php if($this->af->cargo == 'OTRO'){ echo 'selected'; } ?>>OTRO</option>
                </select>
                <div class="invalid-feedback">Campo requerido</div>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label" for="sueldo_basico">Sueldo básico</label>
                <input type="text" class="form-control" id="sueldo_basico" name="sueldo_basico" onkeyup="puntitos(this);" required value="<?= $this->af->sueldo_basico ?>">
                <div class="invalid-feedback">Campo requerido</div>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label" for="telefono">Teléfono</label>
                <input type="tel" class="form-control" id="telefono" name="telefono" pattern="[0-9]{7}" maxlength="7" required value="<?= $this->af->telefono ?>">
                <div class="invalid-feedback">Ingrese un número de 7 dígitos</div>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label" for="extension">Extensión</label>
                <input type="text" class="form-control" id="extension" name="extension" value="<?= $this->af->extension ?>">
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label" for="correo_laboral">Correo electrónico corporativo</label>
                <input type="email" class="form-control" id="correo_laboral" name="correo_laboral" value="<?= $this->af->correo_laboral ?>">
            </div>
        </div>
        
        <div id="" class="errorusuario alert alert-danger d-none py-2 mt-3 text-center" role="alert">
            Usted ya ha realizado una solicitud con este número de documento
        </div>

        <div class="row justify-content-end">
            <button type="submit" id="boton-firma" value="submit" class="btn btn-firma">
                Siguiente &nbsp;<i class="fa fa-angle-right" aria-hidden="true"></i><i class="fa fa-angle-right" aria-hidden="true"></i>
            </button>
        </div>
    
    </form>
</div>

<div class="modal fade" id="ventana" tabindex="-1" role="dialog" aria-labelledby="ventanaLabel" data-backdrop="static"
     data-keyboard="false" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header title-modal-important">
        <label class="modal-title text-center w-100" id="ventanaLabel">
          <img src="/skins/page/images/corte/Icono-Popup-Import.png"> IMPORTANTE
        </label>
        <button type="button" class="close btn-close btn-close-info" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <div class="row interno-body-modal">
          <span>Favor preparar y escanear los documentos requeridos en la solicitud de afiliación en formato PDF, para ser
          adjuntos al final de esta solicitud.</span>

          <div class="my-3 row pl-4">
            <div class="col-2">
              <img src="/skins/page/images/corte/Icono-Popup.png">
            </div>
            <div class="col-10">
              <span><b>Anexar:</b></span><br>
              <span>- Fotocopia del documento de Identificación.</span><br>
              <span>- Certificación laboral vigente, último desprendible de pago.</span>
              <span>- Contrato vigente (Contratistas).</span>
            </div>
          
          </div>
        </div>
        
      </div>

    </div>
  </div>
</div>

<div class="modal fade" id="envio" tabindex="-1" role="dialog" aria-labelledby="envioLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-body text-center">
                <?php if($_GET['envio'] ==1){?>
                El formulario ha sido diligenciado correctamente, 
                Se ha enviado un enlace a su correo: <span
                    style="font-weight: bold;"><?php echo $_GET['correo'];?></span style="font-weight: bold;"> para firmar el documento.
                <?php }else{ ?>
                <span>Ha ocurrido un error al enviar el correo intentelo de nuevo</span>
                <?php }?>
            </div>

        </div>
    </div>
</div>
<div class="modal fade" id="firma" tabindex="-1" role="dialog" aria-labelledby="firmaLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-body text-center">
                <?php if($_GET['firma'] ==1){?>
                El formulario ha sido firmado y deligenciado correctamente.
                <?php }else{ ?>
                <span>Ha ocurrido un error al firmar el formato intentelo de nuevo</span>
                <?php }?>
            </div>

        </div>
    </div>
</div>
  <div class="flotantes2">

     <a  href="https://api.whatsapp.com/send?phone=573164729487" target="_blank"  data-toggle="tooltip" data-placement="left" title="Whatsapp"><i class="fab fa-whatsapp" aria-hidden="true"></i></a>

</div>
<script type="text/javascript">
<?php
if ($_GET['firma'] == "" && $_GET['envio'] == "") {
?>
$(document).ready(function() {
    $('#ventana').modal('show');
});
<?php
} ?>
<?php
if ($_GET['envio'] != "" && $_GET['correo'] != "") {
    ?>
$('#envio').modal('show');
<?php
} ?>
<?php
if ($_GET['firma'] != "") {
    ?>
$('#firma').modal('show');
<?php
} ?>
$("#tipo_vinculacion").change(function() {
    var id = $(this).children(":selected").attr("id");
    if (id == "otro") {
        $("#campo_otro").addClass("d-block");
        $("#campo_otro").removeClass("d-none");
        $("#campo_otro input").prop('required', true);
    } else {
        $("#campo_otro").addClass("d-none");
        $("#campo_otro").removeClass("d-block");
        $("#campo_otro input").prop('required', false);
    }
});

    
$('body').on('keyup', '#campo_otro input', function() {
    $("#otro").val(this.value);
});


</script>

<script>
function AgregarCampos(){
var campo = '<div class="col-md-6 mb-3 align-self-end"> <label for="nombres_familia">Nombres</label> \n'
              + '<input type="text" class="form-control" id="nombres_familia" name="familia[nombres_familia][]" required>\n'
            +'</div>\n'
            +'<div class="col-md-6 mb-3 align-self-end">\n'
                +'<label for="apellidos_familia">Apellidos</label>\n'
                +'<input type="text" class="form-control" id="apellidos_familia" name="familia[apellidos_familia][]" required>\n'
            +'</div>\n'
            +'<div class="col-md-3 mb-3 align-self-end">\n'
                +'<label for="fecha_nacimiento_familia">Fecha de nacimiento</label>\n'
                +'<input type="date" placeholder="yyyy-mm-dd" pattern="(?:19|20)[0-9]{2}-(?:(?:0[1-9]|1[0-2])-(?:0[1-9]|1[0-9]|2[0-9])|(?:(?!02)(?:0[1-9]|1[0-2])-(?:30))|(?:(?:0[13578]|1[02])-31))" class="form-control" id="fecha_nacimiento_familia" name="familia[fecha_nacimiento_familia][]"\n'
                    +'required>\n'
            +'</div>\n'
            +'<div class="col-md-3 mb-3 align-self-end">\n'
                +'<label for="lugar_nacimiento_familia">Lugar de nacimiento</label>\n'
                +'<select class="form-control" id="lugar_nacimiento_familia" name="familia[lugar_nacimiento_familia][]" required>\n'
                    +'<option value="" selected>Seleccione...</option>\n'
                    +'<option value="11001">BOGOTÁ (Bogotá D.C)</option>\n'
                    +'<?php foreach ($this->ciudades as $ciudad): ?>\n'
                    +'<option value="<?php echo $ciudad->codigo; ?>"\n'
                       +'<?php if($this->ciudad_documento==$ciudad->codigo){ echo 'selected'; } ?>>\n'
                        +'<?php echo  utf8_encode($ciudad->nombre)." (".utf8_encode($ciudad->departamento).")"; ?>\n'
                   + '</option>\n'
                   + '<?php endforeach ?>\n'
                +'</select>\n'
            +'</div>\n'
            +'<div class="col-md-3 mb-3 align-self-end">\n'
                +'<label for="documento_familia">Documento</label>\n'
                +'<input type="text" class="form-control" id="documento_familia" name="familia[documento_familia][]" required>\n'
           +' </div>\n'
            +'<div class="col-md-3 mb-3 align-self-end">\n'
                +'<label for="tipo_identificacion_familia">Tipo de identificación</label>\n'
                +'<select class="form-control" id="tipo_identificacion_familia" name="familia[tipo_identificacion_familia][]">\n'
                   +'<option value="" selected>Seleccione</option>\n'
                   +'<option value="RC">RC</option>\n'
                   +'<option value="TI">TI</option>\n'
                   +'<option value="CC">CC</option>\n'
                   +'<option value="CE">CE</option>\n'
                   +'<option value="Pasaporte">Pasaporte</option>\n'
                   +'<option value="Otro">Otro</option>\n'
                   +'</select>\n'
                   +'</div>\n'
                   +'<div class="col-md-3 mb-3 align-self-end">\n'
                   +'<label for="parentesco_familia">Parentesco</label>\n'
                   +'<select class="form-control" id="lugar_nacimiento_familia" name="familia[lugar_nacimiento_familia][]" >\n'
                   +'<option value="" selected>Seleccione</option>\n'
                   +'<option value="CONYUGE">CONYUGE</option>\n'
                   +'<option value="HIJO(A)">HIJO(A)</option>\n'
                   +'<option value="MADRE">MADRE</option>\n'
                   +'<option value="PADRE">PADRE</option>\n'
                   +'<option value="HERMANO(A)">HERMANO(A)</option>\n'
                   +'</select>\n'
                   +'</div>\n'
                   +'<div class="col-md-5 mb-3 align-self-end">\n'
                   +'<label for="devolucion_fallecimiento">% devolución aportes y ahorro en caso de fallecimiento</label>\n'
                   +'<input type="number" min=0 class="form-control" id="devolucion_fallecimiento" name="familia[devolucion_fallecimiento][]"\n'
                   +'required>\n'
                   +'</div>';
$("#campos").append(campo);
}
</script>
<script>
    function validarCorreo() {
    var correo = $("#correo").val();
    var correo2 = $("#correo2").val();

    if (correo == correo2){
        return true;
       }
    else{
       alert("Los dos correos personales son distintos")
       event.preventDefault();
       return false;
}
  }
  function validarDocumento() {
    var documento = $("#documento").val();
    var documento2 = $("#documento2").val();

    if (documento == documento2){
        return true;
       }
    else{
       alert("Las 2 cédulas no coinciden")
       event.preventDefault();
       return false;
}
  }
  function puntitos(donde){
	var caracter = donde.value.charAt(donde.value.length-1);
	var pat = /[\*,\+,\(,\),\?,\,$,\[,\],\^]/
	var valor = donde.value;
	var largo = valor.length;
	var crtr = true;

	if(isNaN(caracter) || pat.test(caracter) == true){
		if (pat.test(caracter)==true){
		//caracter = '\' + caracter;
		}
		carcter = new RegExp(caracter,"g")
		valor = valor.replace(carcter,"")
		donde.value = valor
		crtr = false
	}
	else{
		var nums = new Array()
		cont = 0
		for(m=0;m<largo;m++){
			if(valor.charAt(m) == "." || valor.charAt(m) == " ")
				{continue;}
			else{
				nums[cont] = valor.charAt(m)
				cont++
			}
		}
	}

	var cad1="",cad2="",tres=0
	if(largo > 3 && crtr == true){
		for (k=nums.length-1;k>=0;k--){
			cad1 = nums[k];
			cad2 = cad1 + cad2;
			tres++;
			if((tres%3) == 0){
				if(k!=0){
					cad2 = "." + cad2;
				}
			}
		}
		donde.value = cad2
	}
	if(donde.value==""){
		//donde.value=0;
	}
}


function validarUsuario() {
    
    var documento = $("#documento").val();
    console.log(documento);
    $.post("/page/afiliacion/validarUsuario", {
        "documento": documento
    }, function(res) {
        if (parseInt(res.solicitud) >0) {
            $(".errorusuario").removeClass("d-none");
            $("#boton-firma").prop("disabled", true);
        } else {
            $(".errorusuario").addClass("d-none");
            $("#boton-firma").prop("disabled", false);
        }

    });

}

$(document).ready(function() {

    function toggleReferido() {
        var si = $("#es_referido").val() === "1";
        $("#referido_nombre_wrap").toggleClass("d-none", !si);
        $("#referido_nombre").prop("required", si);
        if (!si) { $("#referido_nombre").val(""); }
    }
    $("#es_referido").on("change", toggleReferido);
    toggleReferido();

});
</script>
<script>
    document.getElementById('form').addEventListener('submit', function() {
        document.getElementById('tipo_solicitud').disabled = false;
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

