<?php 
/**
* clase que genera la insercion y edicion  de afiliaciones en la base de datos
*/
class Administracion_Model_DbTable_Afiliacion extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'afiliaciones';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'id';

	/**
	 * insert recibe la informacion de un afiliacion y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		$nombres = $data['nombres'];
		$apellidos = $data['apellidos'];
		$fecha_nacimiento = $data['fecha_nacimiento'];
		$lugar_nacimiento = $data['lugar_nacimiento'];
		$documento = $data['documento'];
		$tipo_identificacion = $data['tipo_identificacion'];
		$referido_nombre = $data['referido_nombre'];
		$referido_documento = $data['referido_documento'];
		$genero = $data['genero'];
		$estado_civil = $data['estado_civil'];
		$mujer_cabeza_familia = $data['mujer_cabeza_familia'];
		$personas_cargo = $data['personas_cargo'];
		$direccion_residencia = $data['direccion_residencia'];
		$barrio = $data['barrio'];
		$ciudad = $data['ciudad'];
		$celular = $data['celular'];
		$reside_vivienda = $data['reside_vivienda'];
		$estrato = $data['estrato'];
		$nivel_estudios = $data['nivel_estudios'];
		$tipo_solicitud = $data['tipo_solicitud'];
		$correo = $data['correo'];
		$profesion = $data['profesion'];
		$envio_correspondencia = $data['envio_correspondencia'];
		$tipo_vinculacion = $data['tipo_vinculacion'];
		$subdireccion_trabajo = $data['subdireccion_trabajo'];
		$dependencia_trabajo = $data['dependencia_trabajo'];
		$fecha_ingreso = $data['fecha_ingreso'];
		$cargo = $data['cargo'];
		$sueldo_basico = $data['sueldo_basico'];
		$telefono = $data['telefono'];
		$extension = $data['extension'];
		$correo_laboral = $data['correo_laboral'];
		$porcentaje_aporteahorro = $data['porcentaje_aporteahorro'];
		$suma_aporteahorro = $data['suma_aporteahorro'];
		$mes_aporteahorro = $data['mes_aporteahorro'];
		$suma_ahorrovol = $data['suma_ahorrovol'];
		$mes_ahorrovol = $data['mes_ahorrovol'];
		$cuenta_nomina = $data['cuenta_nomina'];
		$banco = $data['banco'];
		$tipo_cuenta = $data['tipo_cuenta'];
		$total_activos = $data['total_activos'];
		$total_pasivos = $data['total_pasivos'];
		$total_patrimonio = $data['total_patrimonio'];
		$ingresos_mensuales = $data['ingresos_mensuales'];
		$otros_ingresos = $data['otros_ingresos'];
		$egresos_mensuales = $data['egresos_mensuales'];
		$descripcion_otros_ingresos = $data['descripcion_otros_ingresos'];
		$poder_publico = $data['poder_publico'];
		$recursos_publicos = $data['recursos_publicos'];
		$reconocimiento_publico = $data['reconocimiento_publico'];
		$familiares = $data['familiares'];
		$operaciones_moneda_extranjera = $data['operaciones_moneda_extranjera'];
		$cuentas_moneda_extranjera = $data['cuentas_moneda_extranjera'];
		$banco_pep = $data['banco_pep'];
		$cuenta_pep = $data['cuenta_pep'];
		$moneda = $data['moneda'];
		$ciudad_pep = $data['ciudad_pep'];
		$pais_pep = $data['pais_pep'];
		$nombres_referencias_familiares = $data['nombres_referencias_familiares'];
		$apellidos_referencias_familiares = $data['apellidos_referencias_familiares'];
		$celular_referencias_familiares = $data['celular_referencias_familiares'];
		$parentesco_referencias_familiares = $data['parentesco_referencias_familiares'];
		$nombres_referencias_personales = $data['nombres_referencias_personales'];
		$apellidos_referencias_personales = $data['apellidos_referencias_personales'];
		$celular_referencias_personales = $data['celular_referencias_personales'];
		$parentesco_referencias_personales = $data['parentesco_referencias_personales'];
		$fecha_solicitud = $data['fecha_solicitud'];
		$autorizacion_nombres = $data['autorizacion_nombres'];
		$autorizacion_cedula = $data['autorizacion_cedula'];
		$autorizacion_expedicion = $data['autorizacion_expedicion'];
		$fecha_expedicion = $data['fecha_expedicion'];
		$archivo_cedula = $data['archivo_cedula'];
		$archivo_desprendible = $data['archivo_desprendible'];
		$archivo_contrato = $data['archivo_contrato'];
		$validacion = $data['validacion'];
		$fecha_validacion = $data['fecha_validacion'];
		$query = "INSERT INTO afiliaciones( nombres, apellidos, fecha_nacimiento, lugar_nacimiento, documento, tipo_identificacion, referido_nombre, referido_documento, genero, estado_civil, mujer_cabeza_familia, personas_cargo, direccion_residencia, barrio, ciudad, celular, reside_vivienda, estrato, nivel_estudios, correo, profesion, envio_correspondencia, tipo_vinculacion, subdireccion_trabajo, dependencia_trabajo, fecha_ingreso, cargo, sueldo_basico, telefono, extension,correo_laboral, porcentaje_aporteahorro, suma_aporteahorro, mes_aporteahorro, suma_ahorrovol, mes_ahorrovol, cuenta_nomina, banco, tipo_cuenta, total_activos, total_pasivos, total_patrimonio, ingresos_mensuales, otros_ingresos, egresos_mensuales, descripcion_otros_ingresos, poder_publico, recursos_publicos, reconocimiento_publico, familiares, operaciones_moneda_extranjera, cuentas_moneda_extranjera, banco_pep, cuenta_pep, moneda, ciudad_pep, pais_pep, nombres_referencias_familiares, apellidos_referencias_familiares, celular_referencias_familiares, parentesco_referencias_familiares, nombres_referencias_personales, apellidos_referencias_personales, celular_referencias_personales, parentesco_referencias_personales, fecha_solicitud, autorizacion_nombres, autorizacion_cedula, autorizacion_expedicion, archivo_cedula, archivo_desprendible, archivo_contrato, validacion, fecha_validacion, tipo_solicitud, fecha_expedicion) VALUES ( '$nombres', '$apellidos', '$fecha_nacimiento', '$lugar_nacimiento', '$documento', '$tipo_identificacion', '$referido_nombre', '$referido_documento', '$genero', '$estado_civil', '$mujer_cabeza_familia', '$personas_cargo', '$direccion_residencia', '$barrio', '$ciudad', '$celular', '$reside_vivienda', '$estrato', '$nivel_estudios', '$correo', '$profesion', '$envio_correspondencia', '$tipo_vinculacion', '$subdireccion_trabajo', '$dependencia_trabajo', '$fecha_ingreso', '$cargo', '$sueldo_basico', '$telefono', '$extension','$correo_laboral', '$porcentaje_aporteahorro', '$suma_aporteahorro', '$mes_aporteahorro', '$suma_ahorrovol', '$mes_ahorrovol', '$cuenta_nomina', '$banco', '$tipo_cuenta', '$total_activos', '$total_pasivos', '$total_patrimonio', '$ingresos_mensuales', '$otros_ingresos', '$egresos_mensuales', '$descripcion_otros_ingresos', '$poder_publico', '$recursos_publicos', '$reconocimiento_publico', '$familiares', '$operaciones_moneda_extranjera', '$cuentas_moneda_extranjera', '$banco_pep', '$cuenta_pep', '$moneda', '$ciudad_pep', '$pais_pep', '$nombres_referencias_familiares', '$apellidos_referencias_familiares', '$celular_referencias_familiares', '$parentesco_referencias_familiares', '$nombres_referencias_personales', '$apellidos_referencias_personales', '$celular_referencias_personales', '$parentesco_referencias_personales', '$fecha_solicitud', '$autorizacion_nombres', '$autorizacion_cedula', '$autorizacion_expedicion', '$archivo_cedula', '$archivo_desprendible', '$archivo_contrato', '$validacion', '$fecha_validacion', '$tipo_solicitud','$fecha_expedicion')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un afiliacion  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$nombres = $data['nombres'];
		$apellidos = $data['apellidos'];
		$fecha_nacimiento = $data['fecha_nacimiento'];
		$lugar_nacimiento = $data['lugar_nacimiento'];
		$documento = $data['documento'];
		$tipo_identificacion = $data['tipo_identificacion'];
		$referido_nombre = $data['referido_nombre'];
		$referido_documento = $data['referido_documento'];
		$genero = $data['genero'];
		$estado_civil = $data['estado_civil'];
		$mujer_cabeza_familia = $data['mujer_cabeza_familia'];
		$personas_cargo = $data['personas_cargo'];
		$direccion_residencia = $data['direccion_residencia'];
		$barrio = $data['barrio'];
		$ciudad = $data['ciudad'];
		$celular = $data['celular'];
		$reside_vivienda = $data['reside_vivienda'];
		$estrato = $data['estrato'];
		$nivel_estudios = $data['nivel_estudios'];
		$correo = $data['correo'];
		$profesion = $data['profesion'];
		$envio_correspondencia = $data['envio_correspondencia'];
		$tipo_vinculacion = $data['tipo_vinculacion'];
		$subdireccion_trabajo = $data['subdireccion_trabajo'];
		$dependencia_trabajo = $data['dependencia_trabajo'];
		$fecha_ingreso = $data['fecha_ingreso'];
		$cargo = $data['cargo'];
		$sueldo_basico = $data['sueldo_basico'];
		$telefono = $data['telefono'];
		$extension = $data['extension'];
		$porcentaje_aporteahorro = $data['porcentaje_aporteahorro'];
		$suma_aporteahorro = $data['suma_aporteahorro'];
		$mes_aporteahorro = $data['mes_aporteahorro'];
		$suma_ahorrovol = $data['suma_ahorrovol'];
		$mes_ahorrovol = $data['mes_ahorrovol'];
		$cuenta_nomina = $data['cuenta_nomina'];
		$banco = $data['banco'];
		$tipo_cuenta = $data['tipo_cuenta'];
		$total_activos = $data['total_activos'];
		$total_pasivos = $data['total_pasivos'];
		$total_patrimonio = $data['total_patrimonio'];
		$ingresos_mensuales = $data['ingresos_mensuales'];
		$otros_ingresos = $data['otros_ingresos'];
		$egresos_mensuales = $data['egresos_mensuales'];
		$descripcion_otros_ingresos = $data['descripcion_otros_ingresos'];
		$poder_publico = $data['poder_publico'];
		$recursos_publicos = $data['recursos_publicos'];
		$reconocimiento_publico = $data['reconocimiento_publico'];
		$familiares = $data['familiares'];
		$operaciones_moneda_extranjera = $data['operaciones_moneda_extranjera'];
		$cuentas_moneda_extranjera = $data['cuentas_moneda_extranjera'];
		$banco_pep = $data['banco_pep'];
		$cuenta_pep = $data['cuenta_pep'];
		$moneda = $data['moneda'];
		$ciudad_pep = $data['ciudad_pep'];
		$pais_pep = $data['pais_pep'];
		$nombres_referencias_familiares = $data['nombres_referencias_familiares'];
		$apellidos_referencias_familiares = $data['apellidos_referencias_familiares'];
		$celular_referencias_familiares = $data['celular_referencias_familiares'];
		$parentesco_referencias_familiares = $data['parentesco_referencias_familiares'];
		$nombres_referencias_personales = $data['nombres_referencias_personales'];
		$apellidos_referencias_personales = $data['apellidos_referencias_personales'];
		$celular_referencias_personales = $data['celular_referencias_personales'];
		$parentesco_referencias_personales = $data['parentesco_referencias_personales'];
		$fecha_solicitud = $data['fecha_solicitud'];
		$autorizacion_nombres = $data['autorizacion_nombres'];
		$autorizacion_cedula = $data['autorizacion_cedula'];
		$autorizacion_expedicion = $data['autorizacion_expedicion'];
		$archivo_cedula = $data['archivo_cedula'];
		$archivo_desprendible = $data['archivo_desprendible'];
		$archivo_contrato = $data['archivo_contrato'];
		$validacion = $data['validacion'];
		$fecha_validacion = $data['fecha_validacion'];
		$tipo_solicitud = $data['tipo_solicitud'];
			$fecha_expedicion = $data['fecha_expedicion'];
			$correo_laboral = $data['correo_laboral'];
		$query = "UPDATE afiliaciones SET  nombres = '$nombres', apellidos = '$apellidos', fecha_nacimiento = '$fecha_nacimiento', lugar_nacimiento = '$lugar_nacimiento', documento = '$documento', tipo_identificacion = '$tipo_identificacion', referido_nombre = '$referido_nombre', referido_documento = '$referido_documento', genero = '$genero', estado_civil = '$estado_civil', mujer_cabeza_familia = '$mujer_cabeza_familia', personas_cargo = '$personas_cargo', direccion_residencia = '$direccion_residencia', barrio = '$barrio', ciudad = '$ciudad', celular = '$celular', reside_vivienda = '$reside_vivienda', estrato = '$estrato', nivel_estudios = '$nivel_estudios', correo = '$correo', profesion = '$profesion', envio_correspondencia = '$envio_correspondencia', tipo_vinculacion = '$tipo_vinculacion', subdireccion_trabajo = '$subdireccion_trabajo', dependencia_trabajo = '$dependencia_trabajo', fecha_ingreso = '$fecha_ingreso', cargo = '$cargo', sueldo_basico = '$sueldo_basico', telefono = '$telefono', extension = '$extension', porcentaje_aporteahorro = '$porcentaje_aporteahorro', suma_aporteahorro = '$suma_aporteahorro', mes_aporteahorro = '$mes_aporteahorro', suma_ahorrovol = '$suma_ahorrovol', mes_ahorrovol = '$mes_ahorrovol', cuenta_nomina = '$cuenta_nomina', banco = '$banco', tipo_cuenta = '$tipo_cuenta', total_activos = '$total_activos', total_pasivos = '$total_pasivos', total_patrimonio = '$total_patrimonio', ingresos_mensuales = '$ingresos_mensuales', otros_ingresos = '$otros_ingresos', egresos_mensuales = '$egresos_mensuales', descripcion_otros_ingresos = '$descripcion_otros_ingresos', poder_publico = '$poder_publico', recursos_publicos = '$recursos_publicos', reconocimiento_publico = '$reconocimiento_publico', familiares = '$familiares', operaciones_moneda_extranjera = '$operaciones_moneda_extranjera', cuentas_moneda_extranjera = '$cuentas_moneda_extranjera', banco_pep = '$banco_pep', cuenta_pep = '$cuenta_pep', moneda = '$moneda', ciudad_pep = '$ciudad_pep', pais_pep = '$pais_pep', nombres_referencias_familiares = '$nombres_referencias_familiares', apellidos_referencias_familiares = '$apellidos_referencias_familiares', celular_referencias_familiares = '$celular_referencias_familiares', parentesco_referencias_familiares = '$parentesco_referencias_familiares', nombres_referencias_personales = '$nombres_referencias_personales', apellidos_referencias_personales = '$apellidos_referencias_personales', celular_referencias_personales = '$celular_referencias_personales', parentesco_referencias_personales = '$parentesco_referencias_personales', fecha_solicitud = '$fecha_solicitud', autorizacion_nombres = '$autorizacion_nombres', autorizacion_cedula = '$autorizacion_cedula', autorizacion_expedicion = '$autorizacion_expedicion', archivo_cedula = '$archivo_cedula', archivo_desprendible = '$archivo_desprendible', archivo_contrato = '$archivo_contrato', validacion = '$validacion', fecha_validacion = '$fecha_validacion', tipo_solicitud = '$tipo_solicitud', fecha_expedicion = '$fecha_expedicion', correo_laboral = '$correo_laboral' WHERE id = '$id'";
		$res = $this->_conn->query($query);
	}
	
	public function updateNew($data,$id){
		
		$tipo_solicitud = $data["tipo_solicitud"];
		$nombres = $data["nombres"];
		$apellidos = $data["apellidos"];
		$fecha_nacimiento = $data["fecha_nacimiento"];
		$lugar_nacimiento = $data["lugar_nacimiento"];
		$tipo_identificacion = $data["tipo_identificacion"];
		$documento = $data["documento"];
		$referido_nombre = $data["referido_nombre"];
		$referido_documento = $data["referido_documento"];
		$genero = $data["genero"];
		$estado_civil = $data["estado_civil"];
		$mujer_cabeza_familia = $data["mujer_cabeza_familia"];
		$personas_cargo = $data["personas_cargo"];
		$direccion_residencia = $data["direccion_residencia"];
		$barrio = $data["barrio"];
		$ciudad = $data["ciudad"];
		$celular = $data["celular"];
		$reside_vivienda = $data["reside_vivienda"];
		$estrato = $data["estrato"];
		$nivel_estudios = $data["nivel_estudios"];
		$correo = $data["correo"];
		$profesion = $data["profesion"];

		$tipo_vinculacion = $data["tipo_vinculacion"];
		$subdireccion_trabajo = $data["subdireccion_trabajo"];
		$dependencia_trabajo = $data["dependencia_trabajo"];
		$fecha_ingreso = $data["fecha_ingreso"];
		$cargo = $data["cargo"];
		$sueldo_basico = $data["sueldo_basico"];
		$telefono = $data["telefono"];
		$extension = $data["extension"];
		$correo_laboral = $data["correo_laboral"];

		$suma_aporteahorro = $data["suma_aporteahorro"];
		$porcentaje_aporteahorro = $data["porcentaje_aporteahorro"];
		$mes_aporteahorro = $data["mes_aporteahorro"];

		$suma_ahorrovol = $data["suma_ahorrovol"];
		$mes_ahorrovol = $data["mes_ahorrovol"];

		$cuenta_nomina = $data["cuenta_nomina"];
		$banco = $data["banco"];
		$tipo_cuenta = $data["tipo_cuenta"];

		$total_activos = $data["total_activos"];
		$total_pasivos = $data["total_pasivos"];
		$total_patrimonio = $data["total_patrimonio"];
		$ingresos_mensuales = $data["ingresos_mensuales"];
		$otros_ingresos = $data["otros_ingresos"];
		$egresos_mensuales = $data["egresos_mensuales"];
		$descripcion_otros_ingresos = $data["descripcion_otros_ingresos"];

		$poder_publico = $data["poder_publico"];
		$recursos_publicos = $data["recursos_publicos"];
		$reconocimiento_publico = $data["reconocimiento_publico"];
		$familiares = $data["familiares"];
		$operaciones_moneda_extranjera = $data["operaciones_moneda_extranjera"];
		$cuentas_moneda_extranjera = $data["cuentas_moneda_extranjera"];
		$banco_pep = $data["banco_pep"];
		$cuenta_pep = $data["cuenta_pep"];
		$moneda = $data["moneda"];
		$ciudad_pep = $data["ciudad_pep"];
		$pais_pep = $data["pais_pep"];


		$nombres_referencias_familiares = $data["nombres_referencias_familiares"];
		$apellidos_referencias_familiares = $data["apellidos_referencias_familiares"];
		$celular_referencias_familiares = $data["celular_referencias_familiares"];
		$parentesco_referencias_familiares = $data["parentesco_referencias_familiares"];

		$nombres_referencias_personales = $data["nombres_referencias_personales"];
		$apellidos_referencias_personales = $data["apellidos_referencias_personales"];
		$celular_referencias_personales = $data["celular_referencias_personales"];
		$parentesco_referencias_personales = $data["parentesco_referencias_personales"];

		$autorizacion_nombres = $data["autorizacion_nombres"];
		$autorizacion_cedula = $data["autorizacion_cedula"];
		$lugar_nacimiento = $data["lugar_nacimiento"];
		$fecha_expedicion = $data["fecha_expedicion"];

		$query = "UPDATE afiliaciones SET tipo_solicitud = '$tipo_solicitud',	nombres = '$nombres',	apellidos = '$apellidos',	fecha_nacimiento = '$fecha_nacimiento',	lugar_nacimiento = '$lugar_nacimiento',	tipo_identificacion = '$tipo_identificacion',	documento = '$documento',	referido_nombre = '$referido_nombre',	referido_documento = '$referido_documento',	genero = '$genero',	estado_civil = '$estado_civil',	mujer_cabeza_familia = '$mujer_cabeza_familia',	personas_cargo = '$personas_cargo',	direccion_residencia = '$direccion_residencia',	barrio = '$barrio',	ciudad = '$ciudad',	celular = '$celular',	reside_vivienda = '$reside_vivienda',	estrato = '$estrato',	nivel_estudios = '$nivel_estudios',	correo = '$correo',	profesion = '$profesion',	tipo_vinculacion = '$tipo_vinculacion',	subdireccion_trabajo = '$subdireccion_trabajo',	dependencia_trabajo = '$dependencia_trabajo',	fecha_ingreso = '$fecha_ingreso',	cargo = '$cargo',	sueldo_basico = '$sueldo_basico',	telefono = '$telefono',	extension = '$extension',	correo_laboral = '$correo_laboral',	suma_aporteahorro = '$suma_aporteahorro',	porcentaje_aporteahorro = '$porcentaje_aporteahorro',	mes_aporteahorro = '$mes_aporteahorro',	suma_ahorrovol = '$suma_ahorrovol',	mes_ahorrovol = '$mes_ahorrovol',	cuenta_nomina = '$cuenta_nomina',	banco = '$banco',	tipo_cuenta = '$tipo_cuenta',	total_activos = '$total_activos',	total_pasivos = '$total_pasivos',	total_patrimonio = '$total_patrimonio',	ingresos_mensuales = '$ingresos_mensuales',	otros_ingresos = '$otros_ingresos',	egresos_mensuales = '$egresos_mensuales',	descripcion_otros_ingresos = '$descripcion_otros_ingresos',	poder_publico = '$poder_publico',	recursos_publicos = '$recursos_publicos',	reconocimiento_publico = '$reconocimiento_publico',	familiares = '$familiares',	operaciones_moneda_extranjera = '$operaciones_moneda_extranjera',	cuentas_moneda_extranjera = '$cuentas_moneda_extranjera',	banco_pep = '$banco_pep',	cuenta_pep = '$cuenta_pep',	moneda = '$moneda',	ciudad_pep = '$ciudad_pep',	pais_pep = '$pais_pep',	nombres_referencias_familiares = '$nombres_referencias_familiares',	apellidos_referencias_familiares = '$apellidos_referencias_familiares',	celular_referencias_familiares = '$celular_referencias_familiares',	parentesco_referencias_familiares = '$parentesco_referencias_familiares',	nombres_referencias_personales = '$nombres_referencias_personales',	apellidos_referencias_personales = '$apellidos_referencias_personales',	celular_referencias_personales = '$celular_referencias_personales',	parentesco_referencias_personales = '$parentesco_referencias_personales',	autorizacion_nombres = '$autorizacion_nombres',	autorizacion_cedula = '$autorizacion_cedula',	lugar_nacimiento = '$lugar_nacimiento',	fecha_expedicion = '$fecha_expedicion' WHERE id = '$id' ";
		$res = $this->_conn->query($query);

	}

		
	
	public function getList($filters = '',$order = '')
    {
        $filter = '';
        if($filters != ''){
            $filter = ' WHERE '.$filters;
        }
        $orders ="";
        if($order != ''){
            $orders = ' ORDER BY '.$order;
        }
        $select = 'SELECT * FROM afiliaciones '.$filter.$orders;
        $res = $this->_conn->query( $select )->fetchAsObject();
        return $res;
    }

	public function updateStep1($data, $id)
	{
		$tipo_solicitud = $data['tipo_solicitud'];
		$nombres = $data['nombres'];
		$apellidos = $data['apellidos'];
		$fecha_nacimiento = $data['fecha_nacimiento'];
		$lugar_nacimiento = $data['lugar_nacimiento'];
		$documento = $data['documento'];
		$tipo_identificacion = $data['tipo_identificacion'];
		$referido_nombre = $data['referido_nombre'];
		$referido_documento = $data['referido_documento'];
		$genero = $data['genero'];
		$estado_civil = $data['estado_civil'];
		$mujer_cabeza_familia = $data['mujer_cabeza_familia'];
		$personas_cargo = $data['personas_cargo'];
		$direccion_residencia = $data['direccion_residencia'];
		$barrio = $data['barrio'];
		$ciudad = $data['ciudad'];
		$celular = $data['celular'];
		$reside_vivienda = $data['reside_vivienda'];
		$estrato = $data['estrato'];
		$nivel_estudios = $data['nivel_estudios'];
		$correo = $data['correo'];
		$profesion = $data['profesion'];
		$envio_correspondencia = $data['envio_correspondencia'];

		$tipo_vinculacion = $data['tipo_vinculacion'];
		$subdireccion_trabajo = $data['subdireccion_trabajo'];
		$dependencia_trabajo = $data['dependencia_trabajo'];
		$fecha_ingreso = $data['fecha_ingreso'];
		$cargo = $data['cargo'];
		$sueldo_basico = $data['sueldo_basico'];
		$telefono = $data['telefono'];
		$extension = $data['extension'];
		$correo_laboral = $data['correo_laboral'];

		$query = "UPDATE afiliaciones SET tipo_solicitud = '$tipo_solicitud', nombres = '$nombres', apellidos = '$apellidos', fecha_nacimiento = '$fecha_nacimiento', lugar_nacimiento = '$lugar_nacimiento', documento = '$documento', tipo_identificacion = '$tipo_identificacion', referido_nombre = '$referido_nombre', referido_documento = '$referido_documento', genero = '$genero', estado_civil = '$estado_civil', mujer_cabeza_familia = '$mujer_cabeza_familia', personas_cargo = '$personas_cargo', direccion_residencia = '$direccion_residencia', barrio = '$barrio', ciudad = '$ciudad', celular = '$celular', reside_vivienda = '$reside_vivienda', estrato = '$estrato', nivel_estudios = '$nivel_estudios', correo = '$correo', profesion = '$profesion', envio_correspondencia = '$envio_correspondencia', tipo_vinculacion = '$tipo_vinculacion', subdireccion_trabajo = '$subdireccion_trabajo', dependencia_trabajo = '$dependencia_trabajo', fecha_ingreso = '$fecha_ingreso', cargo = '$cargo', sueldo_basico = '$sueldo_basico', telefono = '$telefono', extension = '$extension', correo_laboral = '$correo_laboral' WHERE id = '$id'";
		$res = $this->_conn->query($query);
	}
	public function updateStep2($data, $id)
	{
		$suma_aporteahorro = $data['suma_aporteahorro'];
		$porcentaje_aporteahorro = $data['porcentaje_aporteahorro'];
		$mes_aporteahorro = $data['mes_aporteahorro'];

		$suma_ahorrovol = $data['suma_ahorrovol'];
		$mes_ahorrovol = $data['mes_ahorrovol'];

		$cuenta_nomina = $data['cuenta_nomina'];
		$banco = $data['banco'];
		$tipo_cuenta = $data['tipo_cuenta'];
		

		$query = "UPDATE afiliaciones SET porcentaje_aporteahorro = '$porcentaje_aporteahorro', suma_aporteahorro = '$suma_aporteahorro', mes_aporteahorro = '$mes_aporteahorro', suma_ahorrovol = '$suma_ahorrovol', mes_ahorrovol = '$mes_ahorrovol', cuenta_nomina = '$cuenta_nomina', banco = '$banco', tipo_cuenta = '$tipo_cuenta' WHERE id = '$id'";
		$res = $this->_conn->query($query);
	}
	public function updateStep3($data, $id)
	{
		
		$total_activos = $data['total_activos'];
		$total_pasivos = $data['total_pasivos'];
		$total_patrimonio = $data['total_patrimonio'];
		$ingresos_mensuales = $data['ingresos_mensuales'];
		$otros_ingresos = $data['otros_ingresos'];
		$egresos_mensuales = $data['egresos_mensuales'];
		$descripcion_otros_ingresos = $data['descripcion_otros_ingresos'];

		$poder_publico = $data['poder_publico'];
		$recursos_publicos = $data['recursos_publicos'];
		$reconocimiento_publico = $data['reconocimiento_publico'];
		$familiares = $data['familiares'];
		$operaciones_moneda_extranjera = $data['operaciones_moneda_extranjera'];
		$cuentas_moneda_extranjera = $data['cuentas_moneda_extranjera'];
		$banco_pep = $data['banco_pep'];
		$cuenta_pep = $data['cuenta_pep'];
		$moneda = $data['moneda'];
		$ciudad_pep = $data['ciudad_pep'];
		$pais_pep = $data['pais_pep'];

		$query = "UPDATE afiliaciones SET total_activos = '$total_activos', total_pasivos = '$total_pasivos', total_patrimonio = '$total_patrimonio', ingresos_mensuales = '$ingresos_mensuales', otros_ingresos = '$otros_ingresos', egresos_mensuales = '$egresos_mensuales', descripcion_otros_ingresos = '$descripcion_otros_ingresos', poder_publico = '$poder_publico', recursos_publicos = '$recursos_publicos', reconocimiento_publico = '$reconocimiento_publico', familiares = '$familiares', operaciones_moneda_extranjera = '$operaciones_moneda_extranjera', cuentas_moneda_extranjera = '$cuentas_moneda_extranjera', banco_pep = '$banco_pep', cuenta_pep = '$cuenta_pep', moneda = '$moneda', ciudad_pep = '$ciudad_pep', pais_pep = '$pais_pep' WHERE id = '$id'";
		$res = $this->_conn->query($query);
	}

	public function updateStep4($data, $id)
	{
		
		$nombres_referencias_familiares = $data['nombres_referencias_familiares'];
		$apellidos_referencias_familiares = $data['apellidos_referencias_familiares'];
		$celular_referencias_familiares = $data['celular_referencias_familiares'];
		$parentesco_referencias_familiares = $data['parentesco_referencias_familiares'];
		$nombres_referencias_personales = $data['nombres_referencias_personales'];
		$apellidos_referencias_personales = $data['apellidos_referencias_personales'];
		$celular_referencias_personales = $data['celular_referencias_personales'];
		$parentesco_referencias_personales = $data['parentesco_referencias_personales'];
		
		$query = "UPDATE afiliaciones SET nombres_referencias_familiares = '$nombres_referencias_familiares', apellidos_referencias_familiares = '$apellidos_referencias_familiares', celular_referencias_familiares = '$celular_referencias_familiares', parentesco_referencias_familiares = '$parentesco_referencias_familiares', nombres_referencias_personales = '$nombres_referencias_personales', apellidos_referencias_personales = '$apellidos_referencias_personales', celular_referencias_personales = '$celular_referencias_personales', parentesco_referencias_personales = '$parentesco_referencias_personales' WHERE id = '$id'";
		$res = $this->_conn->query($query);

	}
	
	public function updateStep5($data, $id)
	{
		
		$autorizacion_nombres = $data['autorizacion_nombres'];
		$autorizacion_cedula = $data['autorizacion_cedula'];
		$autorizacion_expedicion = $data['autorizacion_expedicion'];
		$archivo_cedula = $data['archivo_cedula'];
		$archivo_desprendible = $data['archivo_desprendible'];
		$archivo_contrato = $data['archivo_contrato'];
		$validacion = $data['validacion'];
		$fecha_validacion = $data['fecha_validacion'];
		$fecha_expedicion = $data['fecha_expedicion'];

		$query = "UPDATE afiliaciones SET autorizacion_nombres = '$autorizacion_nombres', autorizacion_cedula = '$autorizacion_cedula', autorizacion_expedicion = '$autorizacion_expedicion', archivo_cedula = '$archivo_cedula', archivo_desprendible = '$archivo_desprendible', archivo_contrato = '$archivo_contrato', validacion = '$validacion', fecha_validacion = '$fecha_validacion', fecha_expedicion = '$fecha_expedicion' WHERE id = '$id'";
		$res = $this->_conn->query($query);
	}
	
	public function actualizarArchivos($data, $id)
      {
        $archivo_cedula = $data['archivo_cedula'];
        $archivo_desprendible = $data['archivo_desprendible'];
        $archivo_contrato = $data['archivo_contrato'];
        $query = "
        UPDATE afiliaciones 
        SET 
        archivo_cedula = '$archivo_cedula',
        archivo_desprendible = '$archivo_desprendible',
        archivo_contrato = '$archivo_contrato'
        WHERE id = '" . $id . "'";
        $res = $this->_conn->query($query);
      }
}