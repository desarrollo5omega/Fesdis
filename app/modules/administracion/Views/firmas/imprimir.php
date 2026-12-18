  <table>
      <tr>
          <td><img height="60" src="https://www.fesdis.com.co/images/logopequenio.png"></td>
      </tr>
  </table>

  <div style="text-align: center;">
      <h4>DATOS E INFORMACIÓN DEL SOLICITANTE <?php echo $_SESSION['id_impresion'];?></h4>
      <h4><?php if(preg_match("/Actualizacion/i", $this->afiliacion->tipo_solicitud)){ echo "Actualización";}?><?php if(preg_match("/Afiliacion/i", $this->afiliacion->tipo_solicitud)){ echo "Afiliación";}?>
      </h4>
  </div>

  <table cellpadding="5" border="0" width="100%">
      <tr>
          <td>

              <div><strong>Nombres:</strong> <?php echo $this->afiliacion->nombres?></div>
              <div><strong>Fecha de nacimiento:</strong> <?php echo $this->afiliacion->fecha_nacimiento?></div>
              <div><strong>Documento:</strong> <?php echo $this->afiliacion->documento?></div>
              <div><strong>Género:</strong>
                  <?php if($this->afiliacion->genero=="M"){echo "Masculino";}else{ echo "Femenino";}?></div>
              <div><strong>Mujer cabeza de familia:</strong> <?php echo $this->afiliacion->mujer_cabeza_familia?></div>
              <div><strong>Dirección de residencia:</strong> <?php echo $this->afiliacion->direccion_residencia?></div>
              <div><strong>Ciudad:</strong>
                  <?php foreach ($this->ciudades as $ciudad){
                            if($this->afiliacion->ciudad==$ciudad->codigo){
                                 echo  utf8_encode($ciudad->nombre)." (".utf8_encode($ciudad->departamento).")";
                            }
                        } ?>
              </div>
              <div><strong>Estrato:</strong> <?php echo $this->afiliacion->estrato?></div>
              <div><strong>Correo electrónico personal:</strong> <?php echo $this->afiliacion->correo?></div>
              <div style="display:none"><strong>Envío de correspondencia:</strong> <?php echo $this->afiliacion->envio_correspondencia?>
              </div>
              <div><strong>Referido por:</strong> <?php echo $this->afiliacion->referido_nombre?></div>
              <div><strong>Documento del referido:</strong> <?php echo $this->afiliacion->referido_documento?></div>

          </td>
          <td>

              <div><strong>Apellidos:</strong><?php echo $this->afiliacion->apellidos?></div>
              <div><strong>Lugar de nacimiento:</strong>
                  <?php foreach ($this->ciudades as $ciudad){
                            if($this->afiliacion->lugar_nacimiento==$ciudad->codigo){
                                echo  utf8_encode($ciudad->nombre)." (".utf8_encode($ciudad->departamento).")";
                            }
                        } ?>
              </div>
              <div><strong>Tipo de identificación:</strong> <?php echo $this->afiliacion->tipo_identificacion?></div>
              <div><strong>Estado civil:</strong> <?php echo $this->afiliacion->estado_civil?></div>
              <div><strong>N° de personas a cargo:</strong> <?php echo $this->afiliacion->personas_cargo?></div>
              <div><strong>Barrio:</strong> <?php echo $this->afiliacion->barrio?></div>
              <div><strong>Celular:</strong> <?php echo $this->afiliacion->celular?></div>
              <div><strong>¿Reside en vivienda?</strong> <?php echo $this->afiliacion->reside_vivienda?></div>
              <div><strong>Nivel de estudios:</strong> <?php echo $this->afiliacion->nivel_estudios?></div>
              <div><strong>Profesión:</strong> <?php echo $this->afiliacion->profesion?></div>

          </td>
      </tr>
  </table>
  </div>
  </div>
  <div style="border-bottom: 1px solid #000;">


      <h4 align="center">INFORMACIÓN LABORAL</h4>

      <div>
          <table cellpadding="0" border="0" width="100%">
              <tr>
                  <td>

                      <div><strong>Tipo de vinculación:</strong> <?php echo $this->afiliacion->tipo_vinculacion?></div>
                      <div><strong>Área o unidad operativa:</strong>
                          <?php echo $this->afiliacion->dependencia_trabajo?></div>
                      <div><strong>Cargo:</strong> <?php echo $this->afiliacion->cargo?></div>
                      <div><strong>Teléfono:</strong> <?php echo $this->afiliacion->telefono?></div>
                      <div><strong>Correo electrónico laboral:</strong> <?php echo $this->afiliacion->correo_laboral?>
                      </div>
                  </td>
                  <td>
                      <div><strong>Subdirección donde labora:</strong>
                          <?php echo $this->afiliacion->subdireccion_trabajo?></div>
                      <div><strong>Fecha de ingreso a la entidad:</strong> <?php echo $this->afiliacion->fecha_ingreso?>
                      </div>
                      <div><strong>Extensión:</strong> <?php echo $this->afiliacion->extension?></div>
                      <div><strong>Sueldo básico:</strong> <?php echo $this->afiliacion->sueldo_basico?></div>


                  </td>
              </tr>
          </table>
      </div>
  </div>
  <br pagebreak="true" />
  <div style="border-bottom: 1px solid #000;">


      <h4 align="center">APORTE Y AHORRO MENSUAL</h4>


      <table cellpadding="0" border="0" width="100%">
          <tr>
              <td><span class="texto-azul2">Autorizo a mi empleador y/o pagador, para que me sea descontado por concepto
                      de
                      aporte y ahorro
                      permanente, la suma de:
                      <strong><?php echo number_format($this->afiliacion->suma_aporteahorro)?></strong> Correspondiente
                      al (mínimo el 3% máximo el 10%)
                      <strong><?php echo $this->afiliacion->porcentaje_aporteahorro?> %</strong> de
                      mi sueldo básico a partir del mes
                      <strong><?php echo strtoupper($this->afiliacion->mes_aporteahorro)?></strong> del año en vigencia
                      y sea ajustado anualmente el valor de acuerdo al
                      porcentaje autorizado por mí y así dar cumplimiento al Estatuto vigente.</span>

              </td>
          </tr>
      </table>

  </div>
  <div style="border-bottom: 1px solid #000;">


      <h4 align="center">AHORRO VOLUNTARIO</h4>


      <table cellpadding="0" border="0" width="100%">
          <tr>
              <td><span class="texto-azul2">Autorizo a mi empleador y/o pagador, para que me sea descontado por concepto
                      de ahorro voluntario, la suma de:
                      <strong><?php echo number_format($this->afiliacion->suma_ahorrovol)?></strong> pesos, a partir del
                      mes de <strong><?php echo $this->afiliacion->mes_ahorrovol ?></strong> del año en
                      vigencia.</span>
              </td>
          </tr>
      </table>

  </div>
  <div style="border-bottom: 1px solid #000;">

      <h4 align="center">REGISTRO CUENTA DÉBITO AUTOMÁTICO</h4>


      <table cellpadding="0" border="0" width="100%">
          <tr>
              <td>
                  <div><strong>Cuenta de Nómina N°:</strong> <?php echo $this->afiliacion->cuenta_nomina?></div>
                  <div><strong>Tipo de Cuenta:</strong> <?php echo $this->afiliacion->tipo_cuenta?></div>
              </td>
              <td>
                  <div><strong>Banco:</strong> <?php echo $this->afiliacion->banco?></div>
              </td>
          </tr>
      </table>

  </div>
  <div style="border-bottom: 1px solid #000;">

      <h4 align="center">INFORMACIÓN FINANCIERA</h4>
      <table cellpadding="0" border="0" width="100%">
          <tr>
              <td>
                  <div><strong>Total Activos:</strong> <?php echo number_format($this->afiliacion->total_activos)?>
                  </div>
                  <div><strong>Total Patrimonio</strong> <?php echo number_format($this->afiliacion->total_patrimonio)?>
                  </div>
                  <div><strong>Otros Ingresos Mensuales:</strong>
                      <?php echo number_format($this->afiliacion->otros_ingresos)?></div>
                  <div><strong>Descripción otros ingresos:</strong>
                      <?php echo $this->afiliacion->descripcion_otros_ingresos?></div>
              </td>
              <td>
                  <div><strong>Total Pasivos</strong> <?php echo number_format($this->afiliacion->total_pasivos)?></div>
                  <div><strong>Ingresos mensuales (Actividad principal)</strong>
                      <?php echo number_format($this->afiliacion->ingresos_mensuales)?></div>
                  <div><strong>Egresos (Gastos) mensuales</strong>
                      <?php echo number_format($this->afiliacion->egresos_mensuales)?></div>
              </td>
          </tr>
      </table>

  </div>
  <div style="border-bottom: 1px solid #000;">

      <h4 align="center">PEP Y OPERACIONES EN MONEDA EXTRANJERA</h4>
      <table cellpadding="5" border="0" width="100%">
          <tr>
              <td style="padding-right: 15px;">
                  <div><strong>¿Por su cargo o actividad ejerce algún grado de poder público?</strong>
                      <?php echo $this->afiliacion->poder_publico ?></div>
                  <div><strong>¿Goza de Reconocimiento Público?</strong>
                      <?php echo $this->afiliacion->reconocimiento_publico?></div>
                  <div><strong>¿Realiza operaciones en moneda extranjera?</strong>
                      <?php echo $this->afiliacion->operaciones_moneda_extranjera?></div>
                  <div><strong>Banco:</strong> <?php echo $this->afiliacion->banco_pep?></div>
                  <div><strong>Moneda:</strong> <?php echo $this->afiliacion->moneda?></div>
                  <div><strong>Pais:</strong> <?php echo $this->afiliacion->pais_pep?></div>
              </td>
              <td>
                  <div><strong>¿Maneja Recursos Públicos?</strong> <?php echo $this->afiliacion->recursos_publicos?>
                  </div>
                  <div><strong>¿Tiene familiares hasta el segundo grado de consanguinidad y afinidad que encajen en los
                          escenarios descritos previamente?</strong> <?php echo $this->afiliacion->familiares?></div>
                  <div><strong>¿Posee cuentas en moneda extranjera?</strong>
                      <?php echo $this->afiliacion->cuentas_moneda_extranjera?></div>
                  <div><strong>N° de cuenta:</strong> <?php echo $this->afiliacion->cuenta_pep?></div>
                  <div><strong>Ciudad:</strong> <?php echo $this->afiliacion->ciudad_pep?></div>
              </td>
          </tr>
      </table>

  </div>
  <div style="border-bottom: 1px solid #000;">

      <h4 align="center">DESCRIPCIÓN DEL GRUPO FAMILIAR BÁSICO</h4>


      <?php foreach($this->afiliacionGf as $key =>$value){?>
      <table cellpadding="0" border="0" width="100%">
          <tr>
              <td style="padding-right: 15px;">
                  <div><strong>Nombres:</strong> <?php echo $value->nombres_familia?></div>
                  <div><strong>Fecha de nacimiento:</strong> <?php echo $value->fecha_nacimiento_familia?></div>
                  <div><strong>Tipo de identificación:</strong> <?php echo $value->tipo_identificacion_familia?></div>
                  <div><strong>Parentesco:</strong> <?php echo $value->parentesco_familia?></div>
              </td>
              <td>
                  <div><strong>Apellidos:</strong> <?php echo $value->apellidos_familia?></div>
                  <div><strong>Lugar de nacimiento:</strong>
                      <?php foreach ($this->ciudades as $ciudad){
                                if($value->lugar_nacimiento_familia==$ciudad->codigo){
                                    echo  utf8_encode($ciudad->nombre)." (".utf8_encode($ciudad->departamento).")"; 
                                }
                            } ?>
                  </div>
                  <div><strong>Documento:</strong> <?php echo $value->documento_familia?></div>
                  <div><strong>% devolución aportes y ahorro en caso de fallecimiento:</strong>
                      <?php echo $value->devolucion_fallecimiento?></div>
              </td>
          </tr>
      </table>
      <?php } ?>

  </div>
  <div style="border-bottom: 1px solid #000;">
      <h4 align="center">REFERENCIAS FAMILIARES</h4>

      <table cellpadding="0" border="0" width="100%">
          <tr>
              <td style="padding-right: 15px;">
                  <div><strong>Nombres:</strong> <?php echo $this->afiliacion->nombres_referencias_familiares?></div>
                  <div><strong>Celular:</strong> <?php echo $this->afiliacion->celular_referencias_familiares?></div>
              </td>
              <td>
                  <div><strong>Apellidos:</strong> <?php echo $this->afiliacion->apellidos_referencias_familiares?>
                  </div>
                  <div><strong>Parentesco:</strong> <?php echo $this->afiliacion->parentesco_referencias_familiares?>
                  </div>
              </td>
          </tr>
      </table>

  </div>
  <div style="border-bottom: 1px solid #000;">
      <h4 align="center">REFERENCIAS PERSONALES</h4>

      <table cellpadding="0" border="0" width="100%">
          <tr>
              <td style="padding-right: 15px;">
                  <div><strong>Nombres:</strong> <?php echo $this->afiliacion->nombres_referencias_personales?></div>
                  <div><strong>Celular:</strong> <?php echo $this->afiliacion->celular_referencias_personales?></div>
              </td>
              <td>
                  <div><strong>Apellidos:</strong> <?php echo $this->afiliacion->apellidos_referencias_personales?>
                  </div>
                  <div><strong>Parentesco:</strong> <?php echo $this->afiliacion->parentesco_referencias_personales?>
                  </div>
              </td>
          </tr>
      </table>
  </div>
  <div style="border-bottom: 1px solid #000;">

      <h4 align="center">AUTORIZACIONES</h4>


      <table cellpadding="0" border="0" width="100%">
          <tr>
              <td style="text-align:justify;">
                  AL EMPLEADOR Y/O PAGADOR: Autorizo a mi actual o futuro empleador y/o pagador,
                  para que descuente
                  periódicamente, de los derechos económicos que resulten a mi favor y transfiera al Fondo de
                  Empleados
                  FESDIS las sumas de dinero qu adeude a este por conceptos de aportes sociales, ahorros,
                  contribuciones
                  ordinarias y extraordinarias y demás obligaciones a que haya lugar en razón al vínculo de asociación
                  así
                  surgido. En el evento de no verificarse el descuento acá

              </td>
          </tr>
          <tr>
              <td>
                  <div style="text-align: center;">
                      <strong>Autorizo <img src="/skins/page/images/check.png" width="15"></strong>
                  </div>
              </td>
          </tr>
      </table>

  </div>
  <!-- <br pagebreak="true" />  -->
  <div style="border-bottom: 1px solid #000;">
      <h4 align="center">DECLARACIÓN VOLUNTARIA DE ORIGEN DE FONDOS Y ACTIVIDADES LÍCITAS</h4>
      <table cellpadding="-3" border="0" width="100%">
          <tr>
              <td style="padding-right: 15px;">1. Declaro que los recursos o bienes descritos en el formato de
                  vinculación
                  y/o
                  actualización de datos del Fondo de empleados FESDIS, proviene de actividades lícitas, de
                  conformidad
                  con la normatividad colombiana.
                  <br>2. Que no admitiré que terceros efectúen depósitos en mis cuentas de
                  fondos, provenientes de las actividades

              </td>
          </tr>
          <tr>
              <td>
                  <div style="text-align: center;">
                      <strong>Autorizo <img src="/skins/page/images/check.png" width="15"></strong>
                  </div>
              </td>
          </tr>
          <tr>
              <td style="padding-right: 15px;">
                  <div>Como constancia de haber leído y aceptado lo anterior, declaro que la información
                      que he suministrado es exacta en todas sus partes y me obligo a confirmar los datos suministrados
                      y
                      actualizarlo anualmente
                  </div>
              </td>
          </tr>
          <tr>
              <td>
                  <div><strong>Nombres:</strong> <?php echo $this->afiliacion->autorizacion_nombres?></div>
                  <div><strong>CC:</strong> <?php echo $this->afiliacion->autorizacion_cedula?></div>
                  <div><strong>Lugar de expedición:</strong><?php foreach ($this->ciudades as $ciudad): ?>
                    <?php if($this->afiliacion->autorizacion_expedicion==$ciudad->codigo){?>
                        
                        <?php echo  utf8_encode($ciudad->nombre)." (".utf8_encode($ciudad->departamento).")"; ?>
                    <?php }?>
                <?php endforeach ?></div>
                <div><strong>Fecha de expedición:</strong> <?php echo $this->afiliacion->fecha_expedicion?></div>
              </td>
          </tr>
          <tr>
              <td>
                  <div style="text-align: center;">
                      <strong>Autorizo <img src="/skins/page/images/check.png" width="15"></strong>
                  </div>
              </td>
          </tr>
      </table>
  </div>
  <div style="border-bottom: 1px solid #000;">
      <h4 align="center">DOCUMENTOS</h4>
      <table cellpadding="0" border="0" width="100%">
          <tr>
              <td style="padding-right: 15px;">
                  <div><strong>Requisitos:</strong></div>
                  <div>* Funcionarios de Planta: Fotocopia legible al 150 % del documento de identidad y certificación laboral.<br>
                    * Contratistas: Fotocopia legible al 150 % del documento de identidad y contrato con registro de firmas digitales.
                  </div>
              </td>
          </tr>
          <tr>
              <td>
                  <?php if($this->afiliacion->archivo_cedula!=""){ ?>
                  <div> <strong>Documento de identidad</strong>
                      <a href="/files/<?php echo $this->afiliacion->archivo_cedula; ?>" target="_blank">Clic para ver el
                          documento</a>
                  </div>
                  <?php }?>
                  <?php if($this->afiliacion->archivo_desprendible!=""){ ?>
                  <div> <strong>Certificación laboral (funcionarios de Planta) - Contrato con registro de firmas digitales (Contratistas)</strong>
                      <a class="btn btn-azul" href="/files/<?php echo $this->afiliacion->archivo_desprendible; ?>"
                          target="_blank">Clic para ver el documento</a>
                  </div>
                  <?php }?>
                  <?php if($this->afiliacion->archivo_contrato!=""){ ?>
                  <div> <strong>Último desprendible de pago</strong>
                      <a class="btn btn-azul" href="/files/<?php echo $this->afiliacion->archivo_contrato?>"
                          target="_blank">Clic para ver el documento</a>
                  </div>
                  <?php }?>
              </td>
          </tr>
      </table>
  </div>
  <div>
      <h4 align="center">VERIFICACIÓN</h4>
      <table cellpadding="5" border="0" width="100%">
          <tr>
              <td style="padding-right: 15px;">
                  <div><strong>Fecha y Hora:</strong><br> <?php echo $this->general->comite_fecha?></div>
                  <div><strong>Nombre completo de quién realiza la entrevista:</strong> <br>
                      <?php echo $this->nombreGeneral?></div>

              </td>
              <td>
                  <div><strong>Fecha y Hora:</strong><br> <?php echo $this->general2->comite_fecha?></div>
                  <div><strong>Nombre completo de quién ingresa la información al sistema:</strong> <br>
                      <?php echo $this->nombreGeneral2?></div>
              </td>
              <td>
                  <div><strong>Fecha y Hora:</strong><br> <?php echo $this->gerencia->comite_fecha?></div>
                  <div><strong>Vo. Bo. Gerencia:</strong> <br> <?php echo $this->nombreGeneral3?></div>
              </td>
          </tr>
          <tr>
              <td>
                  <div><strong>Firma:</strong> <i><?php echo $this->general->comite_firma?></i></div>
                  <div><strong>Firma:</strong> <i><?php echo $this->general2->comite_firma?></i></div>
              </td>
          </tr>
      </table>
      <table>
          <tr>
              <td>
                  <div>
                      Se certifica que se llevó a cabo la revisión de la información, los documentos y las consultas en
                      listas vinculantes:
                  </div>
              </td>
          </tr>
      </table>
      <table>
          <tr>
              <td>
                  <div><strong>Fecha y Hora:</strong> <?php echo $this->general3->comite_fecha?></div>
                  <div><strong>N° de Consulta:</strong> <?php echo $this->general3->numero_consulta?></div>
                  <div><strong>Código de asociado:</strong> <?php echo $this->general3->codigo_asociado?></div>
              </td>
              <td>
                  <div><strong>Nombre completo de quién realizó la verificación y consultas:</strong>
                      <?php echo $this->nombreGerencia?></div>
                  <div><strong>Observaciones:</strong> <?php echo $this->general3->comite_observacion?></div>
              </td>
          </tr>
      </table>
  </div>
  <div>
      <div>
          <table cellpadding="0" border="0" width="100%">
              <tr>
                  <td style="padding-right: 15px;">
                      <div><strong>Firma:</strong> <i><?php echo $this->content->firma?></i></div>
                      <div><strong>Fecha: </strong><?php echo $this->content->fecha_firma?></div>
                  </td>
              </tr>
          </table>
      </div>
  </div>

  <table>
      <tr><td>Firma persona(s) autorizada(s) de la entidad y/o pagador ______________________________<br>Fecha: <span style="color: #B7B7B7; text-decoration: underline;">DD/MM/AAAA</span></td></tr>
  </table>