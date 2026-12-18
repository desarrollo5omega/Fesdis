<head>
  <meta charset="UTF-8">
</head>

<div class="container">
		<table width="100%" border="1">
			<tr>
			<th>Tipo solicitud</th>
				<th>N de afiliación</th>
				<th>Nombres</th>
				<th>Apellidos</th>
				<th>Fecha de nacimiento</th>
				<th>Lugar de nacimiento</th>
				<th>Tipo de identificación</th>
				<th>Documento</th>
				<th>Genero</th>
				<th>Estado civil</th>
				<th>Mujer cabeza de familia?</th>
				<th>Personas a cargo</th>
				<th>Dirección de residencia</th>
				<th>Barrio</th>
				<th>Ciudad</th>
				<th>Celular</th>
				<th>Reside en vivienda</th>
				<th>Estrato</th>
				<th>Nivel de estudios</th>
				<th>Correo</th>
				<th>Profesión</th>
				<th>Envio de correspondencia</th>
				<th>Referido por</th>
				<th>Documento del referido</th>
				<th>Tipo de vinculación</th>
				<th>Subdirección donde labora</th>
				<th>Área o unidad operativa</th>
				<th>Fecha de ingreso a la entidad</th>
				<th>Cargo</th>
				<th>Sueldo básico</th>
				<th>Teléfono</th>
				<th>Extensión</th>
				<th>Descuento de aporte y ahorro</th>
				<th>Suma aporte y ahorro</th>
				<th>Mes aporte y ahorro</th>
				<th>Suma ahorro voluntario</th>
				<th>Mes ahorro voluntario</th>
				<th>Cuenta de nómina</th>
				<th>Banco</th>
				<th>Tipo de cuenta</th>
				<th>Total activos</th>
				<th>Total pasivos</th>
				<th>Total patrimonio</th>
				<th>Ingresos mensuales (Actividad principal)</th>
				<th>Otros ingresos mensuales</th>
				<th>Egresos (Gastos) mensuales</th>
				<th>Descripción otros ingresos</th>
				<th>¿Por su cargo o actividad ejerce algún grado de poder público?</th>
				<th>¿Maneja recursos públicos?</th>
				<th>¿Goza de reconocimiento público?</th>
				<th>¿Tiene familiares hasta el segundo grado de consanguinidad y afinidad que encajen en los escenarios descritos previamente?</th>
				<th>¿Realiza operaciones en moneda extranjera?</th>
				<th>¿Posee cuentas en moneda extranjera?</th>
				<th>Banco</th>
				<th>Nº de cuenta</th>
				<th>Moneda</th>
				<th>Ciudad</th>
				<th>País</th>
				<th>Nombres (referencia familiar)</th>
				<th>Apellidos (referencia familiar)</th>
				<th>Celular (referencia familiar)</th>
				<th>Parentesco (referencia familiar)</th>
				<th>Nombres (referencia personal)</th>
				<th>Apellidos (referencia personal)</th>
				<th>Celular (referencia personal)</th>
				<th>Parentesco (referencia personal)</th>
				<th>Fecha de lo solicitud</th>
				<th>Fecha de la firma</th>
				<th>IP</th>
				<th>Firma</th>
				<th>estado</th>
			</tr>
			<?php foreach ($this->firmas as $key => $value): ?>
				<?php $id =  $value->id; ?>
				<tr>
				<td><?php echo ($value->tipo_solicitud); ?></td>
					<td><?php echo ucwords($value->afiliacion); ?></td>
					<td><?php echo ucwords($value->nombres); ?></td>
					<td><?php echo ucwords($value->apellidos); ?></td>
					<td><?php echo ($value->fecha_nacimiento); ?></td>
					<td><?php echo ucwords(utf8_encode($this->ciudades[$value->lugar_nacimiento])); ?></td>
					<td><?php echo ($value->tipo_identificacion); ?></td>
					<td><?php echo ($value->documento); ?></td>
					<td><?php echo ($value->genero); ?></td>
					<td><?php echo ucwords($value->estado_civil); ?></td>
					<td><?php echo ($value->mujer_cabeza_familia); ?></td>
					<td><?php echo ($value->personas_cargo); ?></td>
					<td><?php echo ucwords($value->direccion_residencia); ?></td>
					<td><?php echo ucwords($value->barrio); ?></td>
					<td><?php echo ucwords(utf8_encode($this->ciudades[$value->ciudad])); ?></td>
					<td><?php echo ($value->celular); ?></td>
					<td><?php echo ucwords($value->reside_vivienda); ?></td>
					<td><?php echo ($value->estrato); ?></td>
					<td><?php echo ucwords($value->nivel_estudios); ?></td>
					<td><?php echo ($value->correo); ?></td>
					<td><?php echo ucwords($value->profesion); ?></td>
					<td><?php echo ucwords($value->envio_correspondencia); ?></td>
					<td><?php echo ucwords($value->referido_nombre); ?></td>
					<td><?php echo ($value->referido_documento); ?></td>
					<td><?php echo ucwords($value->tipo_vinculacion); ?></td>
					<td><?php echo ucwords($value->subdireccion_trabajo); ?></td>
					<td><?php echo ucwords($value->dependencia_trabajo); ?></td>
					<td><?php echo ($value->fecha_ingreso); ?></td>
					<td><?php echo ucwords($value->cargo); ?></td>
					<td><?php echo ($value->sueldo_basico); ?></td>
					<td><?php echo ($value->telefono); ?></td>
					<td><?php echo ($value->extension); ?></td>
					<td><?php echo ($value->porcentaje_aporteahorro); ?></td>
					<td><?php echo ($value->suma_aporteahorro); ?></td>
					<td><?php echo ($value->mes_aporteahorro); ?></td>
					<td><?php echo ($value->suma_ahorrovol); ?></td>
					<td><?php echo ($value->mes_ahorrovol); ?></td>
					<td><?php echo ($value->cuenta_nomina); ?>&nbsp;</td>
					<td><?php echo ($value->banco); ?></td>
					<td><?php echo ($value->tipo_cuenta); ?></td>
					<td><?php echo ($value->total_activos); ?></td>
					<td><?php echo ($value->total_pasivos); ?></td>
					<td><?php echo ($value->total_patrimonio); ?></td>
					<td><?php echo ($value->ingresos_mensuales); ?></td>
					<td><?php echo ($value->otros_ingresos); ?></td>
					<td><?php echo ($value->egresos_mensuales); ?></td>
					<td><?php echo ($value->descripcion_otros_ingresos); ?></td>
					<td><?php echo ($value->poder_publico); ?></td>
					<td><?php echo ($value->recursos_publicos); ?></td>
					<td><?php echo ($value->reconocimiento_publico); ?></td>
					<td><?php echo ($value->familiares); ?></td>
					<td><?php echo ($value->operaciones_moneda_extranjera); ?></td>
					<td><?php echo ($value->cuentas_moneda_extranjera); ?></td>
					<td><?php echo ($value->banco_pep); ?></td>
					<td><?php echo ($value->cuenta_pep); ?></td>
					<td><?php echo ($value->moneda); ?></td>
					<td><?php echo ucwords($value->ciudad_pep); ?></td>
					<td><?php echo ucwords($value->pais_pep); ?></td>
					<td><?php echo ucwords($value->nombres_referencias_familiares); ?></td>
					<td><?php echo ucwords($value->apellidos_referencias_familiares); ?></td>
					<td><?php echo ($value->celular_referencias_familiares); ?></td>
					<td><?php echo ucwords($value->parentesco_referencias_familiares); ?></td>
					<td><?php echo ucwords($value->nombres_referencias_personales); ?></td>
					<td><?php echo ucwords($value->apellidos_referencias_personales); ?></td>
					<td><?php echo ($value->celular_referencias_personales); ?></td>
					<td><?php echo ($value->parentesco_referencias_personales); ?></td>
					<td><?php echo ($value->fecha_solicitud); ?></td>
					<td><?php echo ($value->fecha_firma); ?></td>
					<td><?php echo ($value->ip); ?></td>
					<td><?php echo ($value->firma); ?></td>
					<td><?php 

						if($value->afiliaciones_validacion == 1){
							echo 'Radicado';
						}elseif ($value->afiliaciones_validacion == 4) {

							echo 'Aprobado';

						}elseif ($value->afiliaciones_validacion == 5) {

							echo 'Rechazado';

						}else{

							echo 'En estudio';

						}

					?></td>
				</tr>
			<?php endforeach ?>
		</table>
</div>