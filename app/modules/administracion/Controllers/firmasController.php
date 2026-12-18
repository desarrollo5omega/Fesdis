<?php

/**

 * Controlador de Firmas que permite la  creacion, edicion  y eliminacion de los firmas del Sistema

 */

class Administracion_firmasController extends Administracion_mainController

{

	public $botonpanel = 16;

	/**

	 * $mainModel  instancia del modelo de  base de datos firmas

	 * @var modeloContenidos

	 */

	public $mainModel;



	/**

	 * $route  url del controlador base

	 * @var string

	 */

	protected $route;



	/**

	 * $pages cantidad de registros a mostrar por pagina]

	 * @var integer

	 */

	protected $pages;



	/**

	 * $namefilter nombre de la variable a la fual se le van a guardar los filtros

	 * @var string

	 */

	protected $namefilter;



	/**

	 * $_csrf_section  nombre de la variable general csrf  que se va a almacenar en la session

	 * @var string

	 */

	protected $_csrf_section = "administracion_firmas";



	/**

	 * $namepages nombre de la pvariable en la cual se va a guardar  el numero de seccion en la paginacion del controlador

	 * @var string

	 */

	protected $namepages;







	/**

	 * Inicializa las variables principales del controlador firmas .

	 *

	 * @return void.

	 */

	public function init()

	{

		$this->mainModel = new Administracion_Model_DbTable_Firmas();

		$this->tiposModel = new Administracion_Model_DbTable_Afiliacion();

		$this->namefilter = "parametersfilterfirmas";

		$this->route = "/administracion/firmas";

		$this->namepages = "pages_firmas";

		$this->namepageactual = "page_actual_firmas";

		$this->_view->route = $this->route;

		if (Session::getInstance()->get($this->namepages)) {

			$this->pages = Session::getInstance()->get($this->namepages);
		} else {

			$this->pages = 20;
		}

		parent::init();
	}





	/**

	 * Recibe la informacion y  muestra un listado de  firmas con sus respectivos filtros.

	 *

	 * @return void.

	 */

	public function indexAction()

	{

		$title = "Administrar Afiliaciones Firmadas";

		$this->getLayout()->setTitle($title);

		$this->_view->titlesection = $title;

		$this->filters();

		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];

		$filters = (object)Session::getInstance()->get($this->namefilter);

		$this->_view->filters = $filters;

		$filters = $this->getFilter();

		$order = "firmas.id DESC";

		$list = $this->mainModel->getList2($filters, $order);

		$amount = $this->pages;

		$this->_view->estado = $this->getEstado();

		$this->_view->solicitud = $this->getSolicitud();

		$page = $this->_getSanitizedParam("page");

		if (!$page && Session::getInstance()->get($this->namepageactual)) {

			$page = Session::getInstance()->get($this->namepageactual);

			$start = ($page - 1) * $amount;
		} else if (!$page) {

			$start = 0;

			$page = 1;

			Session::getInstance()->set($this->namepageactual, $page);
		} else {

			Session::getInstance()->set($this->namepageactual, $page);

			$start = ($page - 1) * $amount;
		}

		

		$this->_view->pages = $this->pages;

		$this->_view->totalpages = ceil(count($list) / $amount);

		$this->_view->page = $page;

		$this->_view->lists = $this->mainModel->getListFirmas($filters, $order, $start, $amount);
		
		$lista = $this->mainModel->getListFirmas($filters, $order, $start, $amount);
		
		$this->_view->register_number = count($lista);

		$this->_view->csrf_section = $this->_csrf_section;
	}



	/**

	 * Genera la Informacion necesaria para editar o crear un  firma  y muestra su formulario

	 *

	 * @return void.

	 */

	public function manageAction()

	{

		$title = "Ver Afiliaciones Firmadas";

		$this->getLayout()->setTitle($title);

		$this->_view->titlesection = $title;

		$this->_view->route = $this->route;

		$this->_csrf_section = "manage_firmas_" . date("YmdHis");

		$this->_csrf->generateCode($this->_csrf_section);

		$this->_view->csrf_section = $this->_csrf_section;

		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];

		$id = $this->_getSanitizedParam("id");

		$_SESSION['id_impresion'] = $id;

		if ($id > 0) {
		    $afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();

			$content = $afiliacionesModel->getById($id);

			if ($content->id) {

				
				

				$comiteModel = new Administracion_Model_DbTable_Comiteafiliacion();

				$userModel = new Administracion_Model_DbTable_Usuario();

				$general = $this->_view->general = $comiteModel->getList("id_afiliacion='$id' AND comite_aprobacion='1' AND comite_tipo='1'", "id DESC")[0];

				$general2 = $this->_view->general2 = $comiteModel->getList("id_afiliacion='$id' AND comite_aprobacion='1' AND comite_tipo='2'", "id DESC")[0];

				$general3 = $this->_view->general3 = $comiteModel->getList("id_afiliacion='$id' AND comite_aprobacion='1' AND comite_tipo='4'", "id DESC")[0];

				$gerencia = $this->_view->gerencia = $comiteModel->getList("id_afiliacion='$id' AND comite_aprobacion='1' AND comite_tipo='3'", "id DESC")[0];

				$userGeneral = $userModel->getById($general->comite_user_id);

				$userGeneral2 = $userModel->getById($general2->comite_user_id);

				$userGeneral3 = $userModel->getById($general3->comite_user_id);

				$userGerencia = $userModel->getById($gerencia->comite_user_id);

				$this->_view->nombreGeneral = $userGeneral->user_names;

				$this->_view->nombreGeneral2 = $userGeneral2->user_names;

				$this->_view->nombreGeneral3 = $userGeneral3->user_names;

				$this->_view->nombreGerencia = $userGerencia->user_names;

				$afiliacionesGrupofamiliarModel = new Administracion_Model_DbTable_Afiliaciongrupofamiliar();

				$ciudadModel = new Administracion_Model_DbTable_Ciudad();

				$this->_view->ciudades = $ciudadModel->getList("", " nombre ASC ");

				$this->_view->afiliacion = $afiliacionesModel->getById($id);

				$this->_view->afiliacionGf = $afiliacionesGrupofamiliarModel->getList("afiliacion='$id'", "");

				$this->_view->content = $this->mainModel->getList("afiliacion='$id'", "")[0];
			}
		} else {

			$this->_view->routeform = $this->route . "/insert";

			$title = "Crear firma";

			$this->getLayout()->setTitle($title);

			$this->_view->titlesection = $title;
		}
	}
	public function manage2Action()

	{

		$title = "Editar Afiliaciones Firmadas";

		$this->getLayout()->setTitle($title);

		$this->_view->titlesection = $title;

		$this->_view->route = $this->route;

		$this->_csrf_section = "manage_firmas_" . date("YmdHis");

		$this->_csrf->generateCode($this->_csrf_section);

		$this->_view->csrf_section = $this->_csrf_section;

		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];

		$id = $this->_getSanitizedParam("id");


		if ($id > 0) {
		    $afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();

			$content = $afiliacionesModel->getById($id);

			if ($content->id) {

				
				

				$comiteModel = new Administracion_Model_DbTable_Comiteafiliacion();

				$userModel = new Administracion_Model_DbTable_Usuario();

				$general = $this->_view->general = $comiteModel->getList("id_afiliacion='$id' AND comite_aprobacion='1' AND comite_tipo='1'", "id DESC")[0];

				$general2 = $this->_view->general2 = $comiteModel->getList("id_afiliacion='$id' AND comite_aprobacion='1' AND comite_tipo='2'", "id DESC")[0];

				$general3 = $this->_view->general3 = $comiteModel->getList("id_afiliacion='$id' AND comite_aprobacion='1' AND comite_tipo='4'", "id DESC")[0];

				$gerencia = $this->_view->gerencia = $comiteModel->getList("id_afiliacion='$id' AND comite_aprobacion='1' AND comite_tipo='3'", "id DESC")[0];

				$userGeneral = $userModel->getById($general->comite_user_id);

				$userGeneral2 = $userModel->getById($general2->comite_user_id);

				$userGeneral3 = $userModel->getById($general3->comite_user_id);

				$userGerencia = $userModel->getById($gerencia->comite_user_id);

				$this->_view->nombreGeneral = $userGeneral->user_names;

				$this->_view->nombreGeneral2 = $userGeneral2->user_names;

				$this->_view->nombreGeneral3 = $userGeneral3->user_names;

				$this->_view->nombreGerencia = $userGerencia->user_names;

				$afiliacionesGrupofamiliarModel = new Administracion_Model_DbTable_Afiliaciongrupofamiliar();

				$ciudadModel = new Administracion_Model_DbTable_Ciudad();

				$this->_view->ciudades = $ciudadModel->getList("", " nombre ASC ");

				$this->_view->afiliacion = $afiliacionesModel->getById($id);

				$this->_view->afiliacionGf = $afiliacionesGrupofamiliarModel->getList("afiliacion='$id'", "");

				$this->_view->content = $this->mainModel->getList("afiliacion='$id'", "")[0];
			}
		} else {

			$this->_view->routeform = $this->route . "/insert";

			$title = "Crear firma";

			$this->getLayout()->setTitle($title);

			$this->_view->titlesection = $title;
		}
	}

	public function imprimirAction()

	{

		$this->_view->route = $this->route;

		$this->_csrf_section = "manage_firmas_" . date("YmdHis");

		$this->_csrf->generateCode($this->_csrf_section);

		$this->_view->csrf_section = $this->_csrf_section;

		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];

		$id = $_SESSION['id_impresion'];

		if ($id > 0) {

			$afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();

			$content = $afiliacionesModel->getById($id);

			if ($content->id) {

				$afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();

				$comiteModel = new Administracion_Model_DbTable_Comiteafiliacion();

				$userModel = new Administracion_Model_DbTable_Usuario();

				$general = $this->_view->general = $comiteModel->getList("id_afiliacion='$id' AND comite_aprobacion='1' AND comite_tipo='1'", "id DESC")[0];

				$general2 = $this->_view->general2 = $comiteModel->getList("id_afiliacion='$id' AND comite_aprobacion='1' AND comite_tipo='2'", "id DESC")[0];

				$general3 = $this->_view->general3 = $comiteModel->getList("id_afiliacion='$id' AND comite_aprobacion='1' AND comite_tipo='4'", "id DESC")[0];

				$gerencia = $this->_view->gerencia = $comiteModel->getList("id_afiliacion='$id' AND comite_aprobacion='1' AND comite_tipo='3'", "id DESC")[0];

				$userGeneral = $userModel->getById($general->comite_user_id);

				$userGeneral2 = $userModel->getById($general2->comite_user_id);

				$userGeneral3 = $userModel->getById($general3->comite_user_id);

				$userGerencia = $userModel->getById($gerencia->comite_user_id);

				$this->_view->nombreGeneral = $userGeneral->user_names;

				$this->_view->nombreGeneral2 = $userGeneral2->user_names;

				$this->_view->nombreGeneral3 = $userGeneral3->user_names;

				$this->_view->nombreGerencia = $userGerencia->user_names;

				$afiliacionesGrupofamiliarModel = new Administracion_Model_DbTable_Afiliaciongrupofamiliar();

				$ciudadModel = new Administracion_Model_DbTable_Ciudad();

				$this->_view->ciudades = $ciudadModel->getList("", " nombre ASC ");

				$this->_view->afiliacion = $afiliacionesModel->getById($id);

				$this->_view->afiliacionGf = $afiliacionesGrupofamiliarModel->getList("afiliacion='$id'", "");

				$this->_view->content = $this->mainModel->getList("afiliacion='$id'", "")[0];
			}
		} else {

			$this->_view->routeform = $this->route . "/insert";

			$title = "Crear firma";

			$this->getLayout()->setTitle($title);

			$this->_view->titlesection = $title;
		}
	}



	/**

	 * Inserta la informacion de un firma  y redirecciona al listado de firmas.

	 *

	 * @return void.

	 */

	public function insertAction()
	{

		$this->setLayout('blanco');

		$csrf = $this->_getSanitizedParam("csrf");

		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf) {

			$data = $this->getData();

			$id = $this->mainModel->insert($data);



			$data['id'] = $id;

			$data['log_log'] = print_r($data, true);

			$data['log_tipo'] = 'CREAR FIRMA';

			$logModel = new Administracion_Model_DbTable_Log();

			$logModel->insert($data);
		}

		header('Location: ' . $this->route . '' . '');
	}



	/**

	 * Recibe un identificador  y Actualiza la informacion de un firma  y redirecciona al listado de firmas.

	 *

	 * @return void.

	 */

	public function updateAction()
	{

		$this->setLayout('blanco');
		$a=$_POST['familia'];
		$id=$this->_getSanitizedParam("id");
		$afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();
		$afiliacionesGrupofamiliarModel = new Administracion_Model_DbTable_Afiliaciongrupofamiliar();
			$data = $this->getDataAfiliaciones();
$afiliaciones=$afiliacionesModel->getById($id);
			$uploadDocument =  new Core_Model_Upload_Document();
			if($_FILES['archivo_cedula']['name'] != ''){
				$data['archivo_cedula'] = $uploadDocument->upload("archivo_cedula");
			}else{
				$data['archivo_cedula']=$afiliaciones->archivo_cedula;
			}
			if($_FILES['archivo_desprendible']['name'] != ''){
				$data['archivo_desprendible'] = $uploadDocument->upload("archivo_desprendible");
			}else{
				$data['archivo_desprendible']=$afiliaciones->archivo_desprendible;
			}
			if($_FILES['archivo_contrato']['name'] != ''){
				$data['archivo_contrato'] = $uploadDocument->upload("archivo_contrato");
			}else{
				$data['archivo_contrato'] = $afiliaciones->archivo_contrato;

			}
			$afiliacionesModel->update($data,$id);

			$data2=array();
			//print_r($a);
			foreach ($a as $key => $value) { 
			
				$data2['afiliacion'] = $id;
				$data2["nombres_familia"]= $value["nombres_familia"];
				$data2['apellidos_familia'] = $value["apellidos_familia"];
				$data2['fecha_nacimiento_familia'] = $value["fecha_nacimiento_familia"];
				$data2['lugar_nacimiento_familia'] = $value["lugar_nacimiento_familia"];
				$data2['documento_familia'] = $value["documento_familia"];
				$data2['tipo_identificacion_familia'] = $value["tipo_identificacion_familia"];
				$data2['parentesco_familia'] = $value["parentesco_familia"];
				$data2['devolucion_fallecimiento'] = $value["devolucion_fallecimiento"];
				if($data2["nombres_familia"]!=""){
				$afiliacionesGrupofamiliarModel->update($data2,$key);
				}
			}

			$data['id']= $id;
			$data['log_log'] = print_r($data,true);
			$data['log_tipo'] = 'ACTUALIZAR AFILIACION';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);
			header('Location: ' . $this->route . '/manage2?id='.$id.' ' . '');
		
	}



	/**

	 * Recibe un identificador  y elimina un firma  y redirecciona al listado de firmas.

	 *

	 * @return void.

	 */

	public function deleteAction()

	{

		$this->setLayout('blanco');

		$csrf = $this->_getSanitizedParam("csrf");

		if (Session::getInstance()->get('csrf')[$this->_csrf_section] == $csrf) {

			$id =  $this->_getSanitizedParam("id");

			if (isset($id) && $id > 0) {

				$content = $this->mainModel->getById($id);

				if (isset($content)) {

					$afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();

					$afiliacionesGrupofamiliarModel = new Administracion_Model_DbTable_Afiliaciongrupofamiliar();

					$this->mainModel->deleteRegister($id);
					$data = (array)$content;

					$afiliacionesModel->deleteRegister($content->afiliacion);

					$afiliacionesGrupofamiliarModel->deleteAfiliacion($content->afiliacion);

					$data['log_log'] = print_r($data, true);

					$data['log_tipo'] = 'BORRAR FIRMA';

					$logModel = new Administracion_Model_DbTable_Log();

					$logModel->insert($data);
				}
			}
		}

		header('Location: ' . $this->route . '' . '');
	}





	/**

	 * Recibe la informacion del formulario y la retorna en forma de array para la edicion y creacion de Firmas.

	 *

	 * @return array con toda la informacion recibida del formulario.

	 */

	private function getData()

	{

		$data = array();

		if ($this->_getSanitizedParam("afiliacion") == '') {

			$data['afiliacion'] = '0';
		} else {

			$data['afiliacion'] = $this->_getSanitizedParam("afiliacion");
		}

		$data['fecha_firma'] = $this->_getSanitizedParam("fecha_firma");

		$data['ip'] = $this->_getSanitizedParam("ip");

		$data['firma'] = $this->_getSanitizedParam("firma");

		$data['font'] = $this->_getSanitizedParam("font");

		$data['tipo_solicitud'] = $this->_getSanitizedParam("tipo_solicitud");

		return $data;
	}
	private function getDataAfiliaciones()
	{
		$data = array();
		$data['nombres'] = $this->_getSanitizedParam("nombres");
		$data['apellidos'] = $this->_getSanitizedParam("apellidos");
		$data['fecha_nacimiento'] = $this->_getSanitizedParam("fecha_nacimiento");
		if($this->_getSanitizedParam("lugar_nacimiento") == '' ) {
			$data['lugar_nacimiento'] = '0';
		} else {
			$data['lugar_nacimiento'] = $this->_getSanitizedParam("lugar_nacimiento");
		}
		$data['documento'] = $this->_getSanitizedParam("documento");
		$data['tipo_identificacion'] = $this->_getSanitizedParam("tipo_identificacion");
		$data['referido_nombre'] = $this->_getSanitizedParam("referido_nombre");
		$data['referido_documento'] = $this->_getSanitizedParam("referido_documento");
		$data['genero'] = $this->_getSanitizedParam("genero");
		$data['estado_civil'] = $this->_getSanitizedParam("estado_civil");
		$data['mujer_cabeza_familia'] = $this->_getSanitizedParam("mujer_cabeza_familia");
		if($this->_getSanitizedParam("personas_cargo") == '' ) {
			$data['personas_cargo'] = '0';
		} else {
			$data['personas_cargo'] = $this->_getSanitizedParam("personas_cargo");
		}
		$data['direccion_residencia'] = $this->_getSanitizedParam("direccion_residencia");
		$data['barrio'] = $this->_getSanitizedParam("barrio");
		if($this->_getSanitizedParam("ciudad") == '' ) {
			$data['ciudad'] = '0';
		} else {
			$data['ciudad'] = $this->_getSanitizedParam("ciudad");
		}
		$data['celular'] = $this->_getSanitizedParam("celular");
		$data['reside_vivienda'] = $this->_getSanitizedParam("reside_vivienda");
		if($this->_getSanitizedParam("estrato") == '' ) {
			$data['estrato'] = '0';
		} else {
			$data['estrato'] = $this->_getSanitizedParam("estrato");
		}
		$data['nivel_estudios'] = $this->_getSanitizedParam("nivel_estudios");
		$data['tipo_solicitud'] = $this->_getSanitizedParam("tipo_solicitud");
		$data['correo'] = $this->_getSanitizedParam("correo");
		$data['correo_laboral'] = $this->_getSanitizedParam("correo_laboral");
		$data['profesion'] = $this->_getSanitizedParam("profesion");
		$data['envio_correspondencia'] = $this->_getSanitizedParam("envio_correspondencia");
		$data['tipo_vinculacion'] = $this->_getSanitizedParam("tipo_vinculacion");
		$data['subdireccion_trabajo'] = $this->_getSanitizedParam("subdireccion_trabajo");
		$data['dependencia_trabajo'] = $this->_getSanitizedParam("dependencia_trabajo");
		$data['fecha_ingreso'] = $this->_getSanitizedParam("fecha_ingreso");
		$data['cargo'] = $this->_getSanitizedParam("cargo");
		if($this->_getSanitizedParam("sueldo_basico") == '' ) {
			$data['sueldo_basico'] = '0';
		} else {
			$data['sueldo_basico'] = $this->_getSanitizedParam("sueldo_basico");
		}
		$data['telefono'] = $this->_getSanitizedParam("telefono");
		$data['extension'] = $this->_getSanitizedParam("extension");
		if($this->_getSanitizedParam("porcentaje_aporteahorro") == '' ) {
			$data['porcentaje_aporteahorro'] = '0';
		} else {
			$data['porcentaje_aporteahorro'] = $this->_getSanitizedParam("porcentaje_aporteahorro");
		}
		if($this->_getSanitizedParam("suma_aporteahorro") == '' ) {
			$data['suma_aporteahorro'] = '0';
		} else {
			$data['suma_aporteahorro'] = $this->_getSanitizedParam("suma_aporteahorro");
		}
		$data['mes_aporteahorro'] = $this->_getSanitizedParam("mes_aporteahorro");
		if($this->_getSanitizedParam("suma_ahorrovol") == '' ) {
			$data['suma_ahorrovol'] = '0';
		} else {
			$data['suma_ahorrovol'] = $this->_getSanitizedParam("suma_ahorrovol");
		}
		$data['mes_ahorrovol'] = $this->_getSanitizedParam("mes_ahorrovol");
		$data['cuenta_nomina'] = $this->_getSanitizedParam("cuenta_nomina");
		$data['banco'] = $this->_getSanitizedParam("banco");
		$data['tipo_cuenta'] = $this->_getSanitizedParam("tipo_cuenta");
		if($this->_getSanitizedParam("total_activos") == '' ) {
			$data['total_activos'] = '0';
		} else {
			$data['total_activos'] = $this->_getSanitizedParam("total_activos");
		}
		if($this->_getSanitizedParam("total_pasivos") == '' ) {
			$data['total_pasivos'] = '0';
		} else {
			$data['total_pasivos'] = $this->_getSanitizedParam("total_pasivos");
		}
		if($this->_getSanitizedParam("total_patrimonio") == '' ) {
			$data['total_patrimonio'] = '0';
		} else {
			$data['total_patrimonio'] = $this->_getSanitizedParam("total_patrimonio");
		}
		if($this->_getSanitizedParam("ingresos_mensuales") == '' ) {
			$data['ingresos_mensuales'] = '0';
		} else {
			$data['ingresos_mensuales'] = $this->_getSanitizedParam("ingresos_mensuales");
		}
		if($this->_getSanitizedParam("otros_ingresos") == '' ) {
			$data['otros_ingresos'] = '0';
		} else {
			$data['otros_ingresos'] = $this->_getSanitizedParam("otros_ingresos");
		}
		if($this->_getSanitizedParam("egresos_mensuales") == '' ) {
			$data['egresos_mensuales'] = '0';
		} else {
			$data['egresos_mensuales'] = $this->_getSanitizedParam("egresos_mensuales");
		}
		$data['descripcion_otros_ingresos'] = $this->_getSanitizedParam("descripcion_otros_ingresos");
		$data['poder_publico'] = $this->_getSanitizedParam("poder_publico");
		$data['recursos_publicos'] = $this->_getSanitizedParam("recursos_publicos");
		$data['reconocimiento_publico'] = $this->_getSanitizedParam("reconocimiento_publico");
		$data['familiares'] = $this->_getSanitizedParam("familiares");
		$data['operaciones_moneda_extranjera'] = $this->_getSanitizedParam("operaciones_moneda_extranjera");
		$data['cuentas_moneda_extranjera'] = $this->_getSanitizedParam("cuentas_moneda_extranjera");
		$data['banco_pep'] = $this->_getSanitizedParam("banco_pep");
		$data['cuenta_pep'] = $this->_getSanitizedParam("cuenta_pep");
		$data['moneda'] = $this->_getSanitizedParam("moneda");
		$data['ciudad_pep'] = $this->_getSanitizedParam("ciudad_pep");
		$data['pais_pep'] = $this->_getSanitizedParam("pais_pep");
		$data['nombres_referencias_familiares'] = $this->_getSanitizedParam("nombres_referencias_familiares");
		$data['apellidos_referencias_familiares'] = $this->_getSanitizedParam("apellidos_referencias_familiares");
		$data['celular_referencias_familiares'] = $this->_getSanitizedParam("celular_referencias_familiares");
		$data['parentesco_referencias_familiares'] = $this->_getSanitizedParam("parentesco_referencias_familiares");
		$data['nombres_referencias_personales'] = $this->_getSanitizedParam("nombres_referencias_personales");
		$data['apellidos_referencias_personales'] = $this->_getSanitizedParam("apellidos_referencias_personales");
		$data['celular_referencias_personales'] = $this->_getSanitizedParam("celular_referencias_personales");
		$data['parentesco_referencias_personales'] = $this->_getSanitizedParam("parentesco_referencias_personales");
		$data['fecha_solicitud'] = $this->_getSanitizedParam("fecha_solicitud");
		$data['autorizacion_nombres'] = $this->_getSanitizedParam("autorizacion_nombres");
		$data['autorizacion_cedula'] = $this->_getSanitizedParam("autorizacion_cedula");
		$data['autorizacion_expedicion'] = $this->_getSanitizedParam("autorizacion_expedicion");
		$data['fecha_expedicion'] = $this->_getSanitizedParam("fecha_expedicion");
		$data['archivo_cedula'] = $this->_getSanitizedParam("archivo_cedula");
		$data['archivo_desprendible'] = $this->_getSanitizedParam("archivo_desprendible");
		$data['archivo_contrato'] = $this->_getSanitizedParam("archivo_contrato");
		$data['vaildacion'] = $this->_getSanitizedParam("vaildacion");
		$data['fecha_validacion'] = $this->_getSanitizedParam("fecha_validacion");
		return $data;
	}
	private function getDataGrupofamiliar($id)
	{
		$data = array();

			$data['afiliacion'] = $id;
		
		$data['nombres_familia'] = $this->_getSanitizedParam("nombres_familia");
		$data['apellidos_familia'] = $this->_getSanitizedParam("apellidos_familia");
		$data['fecha_nacimiento_familia'] = $this->_getSanitizedParam("fecha_nacimiento_familia");
		$data['lugar_nacimiento_familia'] = $this->_getSanitizedParam("lugar_nacimiento_familia");
		$data['documento_familia'] = $this->_getSanitizedParam("documento_familia");
		$data['tipo_identificacion_familia'] = $this->_getSanitizedParam("tipo_identificacion_familia");
		$data['parentesco_familia'] = $this->_getSanitizedParam("parentesco_familia");
		if($this->_getSanitizedParam("devolucion_fallecimiento") == '' ) {
			$data['devolucion_fallecimiento'] = '0';
		} else {
			$data['devolucion_fallecimiento'] = $this->_getSanitizedParam("devolucion_fallecimiento");
		}
		return $data;
	}

	/**

	 * Genera la consulta con los filtros de este controlador.

	 *

	 * @return array cadena con los filtros que se van a asignar a la base de datos

	 */

	protected function getFilter()

	{

		$filtros = " 1 = 1";

		if (Session::getInstance()->get($this->namefilter) != "") {

			$filters = (object)Session::getInstance()->get($this->namefilter);

			if ($filters->afiliacion != '') {

				$filtros = $filtros . " AND firmas.afiliacion LIKE '%" . $filters->afiliacion . "%'";
			}

			if ($filters->fecha_firma != '') {

				$filtros = $filtros . " AND firmas.fecha_firma LIKE '%" . $filters->fecha_firma . "%'";
			}

			if ($filters->ip != '') {

				$filtros = $filtros . " AND firmas.ip LIKE '%" . $filters->ip . "%'";
			}

			if ($filters->firma != '') {

				$filtros = $filtros . " AND firmas.firma LIKE '%" . $filters->firma . "%'";
			}

			if ($filters->font != '') {

				$filtros = $filtros . " AND firmas.font LIKE '%" . $filters->font . "%'";
			}

			if ($filters->estado != '') {

				$filtros = $filtros . " AND firmas.validacion = " . $filters->estado . "";
			}

			if ($filters->tipo_solicitud != '') {

				$filtros = $filtros . " AND tipo_solicitud LIKE '%" . $filters->tipo_solicitud . "%'";
			}
			if ($filters->cedula != '') {

				$filtros = $filtros . " AND afiliaciones.documento LIKE '%" . $filters->cedula . "%'";
			}
		}

		return $filtros;
	}

	function enviarageneralAction()
	{



		$afiliacionModel = new Administracion_Model_DbTable_Afiliacion();

		$firmaModel = new Administracion_Model_DbTable_Firmas();

		$id = $this->_getSanitizedParam("id");

		$firmas = $firmaModel->getList("afiliacion='$id'","id DESC")[0];

		$this->_view->id = $id;

		$this->_view->numero = $numero = str_pad($id, 6, "0", STR_PAD_LEFT);



		$emailModel = new Core_Model_Mail();

		$asunto = " Solicitud aprobación afiliacion" . $numero . "";

		$content = "<br>Estimado(a) usuario. la solicitud de afiliación WEB" . $numero . " requiere de su validación: ";





		$hash = md5("omega" . $id);



		$userModel = new Administracion_Model_DbTable_Usuario();

		$aprobadores = $userModel->getList(" user_level='12' ", "");

		foreach ($aprobadores as $key => $value) {



			$email = $value->user_email;

			$user_id = $value->user_id;

			$codificado = base64_encode($user_id);

			$codificado = str_replace("=", "_", $codificado);

			//envio

			$content1 = $content . "<br><br><br>Por favor utilice el siguiente enlace para revisar la solicitud de afiliación: <a href='https://www.fesdis.com.co/page/general/index?id=" . $id . "&e=" . $hash . "&f=" . $firmas->id . "&i=" . $codificado . "'><button type='button' class='btn btn-primary' style='background:#0084C9; color:#FFFFFF; padding:5px 10px;'>Ingresar</button></a>";



			$emailModel->getMail()->ClearAllRecipients();

			$emailModel->getMail()->setFrom("notificaciones@fesdis.com.co", "Notificaciones Sistema de afiliaciones");

			//$emailModel->getMail()->addBCC("desarrollo1@omegawebsystems.com");
            $emailModel->getMail()->addAddress("desarrollo5@omegawebsystems.com");
			$emailModel->getMail()->addAddress("" . $email);



			$emailModel->getMail()->Subject = $asunto;

			$emailModel->getMail()->msgHTML($content1);

			$emailModel->getMail()->AltBody = $content;

			if ($emailModel->sed())

				header("Location:/administracion/firmas/generalenviado/");
		}
	}



	function enviarageneral2Action()
	{

		$afiliacionModel = new Administracion_Model_DbTable_Afiliacion();

		$firmaModel = new Administracion_Model_DbTable_Firmas();

		$id = $this->_getSanitizedParam("id");

		$firmas = $firmaModel->getList("afiliacion='$id'","id DESC")[0];

		$this->_view->id = $id;

		$this->_view->numero = $numero = str_pad($id, 6, "0", STR_PAD_LEFT);



		$emailModel = new Core_Model_Mail();

		$asunto = " Solicitud aprobación afiliacion" . $numero . "";

		$content = "<br>Estimado(a) usuario. la solicitud de afiliación WEB" . $numero . " requiere de su validación: ";





		$hash = md5("omega" . $id);



		$userModel = new Administracion_Model_DbTable_Usuario();

		$aprobadores = $userModel->getList(" user_level='13' ", "");

		foreach ($aprobadores as $key => $value) {

			$email = $value->user_email;

			$user_id = $value->user_id;

			$codificado = base64_encode($user_id);

			$codificado = str_replace("=", "_", $codificado);





			//envio

			$content1 = $content . "<br><br><br>>Por favor utilice el siguiente enlace para revisar la solicitud de afiliación: <a href='https://www.fesdis.com.co/page/general2/index?id=" . $id . "&e=" . $hash . "&f=" . $firmas->id . "&i=" . $codificado . "'><button type='button' class='btn btn-primary' style='background:#0084C9; color:#FFFFFF; padding:5px 10px;'>Ingresar</button></a>";



			$emailModel->getMail()->ClearAllRecipients();

			$emailModel->getMail()->setFrom("notificaciones@fesdis.com.co", "Notificaciones Sistema de afiliaciones");

			$emailModel->getMail()->addBCC("desarrollo1@omegawebsystems.com");

			$emailModel->getMail()->addAddress("" . $email);



			$emailModel->getMail()->Subject = $asunto;

			$emailModel->getMail()->msgHTML($content1);

			$emailModel->getMail()->AltBody = $content;

			$emailModel->sed();

			//envio

		}



		header("Location:/administracion/firmas/general2enviado/");
	}

	function enviaragerenciaAction()
	{



		$afiliacionModel = new Administracion_Model_DbTable_Afiliacion();

		$firmaModel = new Administracion_Model_DbTable_Firmas();

		$id = $this->_getSanitizedParam("id");

		$firmas = $firmaModel->getList("afiliacion='$id'","id DESC")[0];

		$this->_view->id = $id;

		$this->_view->numero = $numero = str_pad($id, 6, "0", STR_PAD_LEFT);



		$emailModel = new Core_Model_Mail();

		$asunto = " Solicitud aprobación afiliación" . $numero . "";

		$content = "<br>Estimado(a) usuario. la solicitud de afiliación WEB" . $numero . " requiere de su validación: ";







		$hash = md5("omega" . $id);

		$userModel = new Administracion_Model_DbTable_Usuario();

		$aprobadores = $userModel->getList(" user_level='8' ", "");

		foreach ($aprobadores as $key => $value) {

			$email = $value->user_email;

			$user_id = $value->user_id;

			$codificado = base64_encode($user_id);

			$codificado = str_replace("=", "_", $codificado);





			//envio

			$content1 = $content . "<br><br><br>Por favor utilice el siguiente enlace para indicar su aprobación: <a href='https://www.fesdis.com.co/page/gerenciaafiliaciones/index?id=" . $id . "&e=" . $hash . "&f=" . $firmas->id . "&i=" . $codificado . "'><button type='button' class='btn btn-primary' style='background:#0084C9; color:#FFFFFF; padding:5px 10px;'>Ingresar</button></a>";



			$emailModel->getMail()->ClearAllRecipients();

			$emailModel->getMail()->setFrom("notificaciones@fesdis.com.co", "Notificaciones Sistema de afiliaciones");

			$emailModel->getMail()->addBCC("desarrollo5@omegawebsystems.com");

			$emailModel->getMail()->addAddress("" . $email);



			$emailModel->getMail()->Subject = $asunto;

			$emailModel->getMail()->msgHTML($content1);

			$emailModel->getMail()->AltBody = $content;

			$emailModel->sed();

			//envio

		}



		header("Location:/administracion/firmas/gerenciaenviado/");
	}

	function enviarageneral3Action()
	{



			$afiliacionModel = new Administracion_Model_DbTable_Afiliacion();

		$firmaModel = new Administracion_Model_DbTable_Firmas();

		$id = $this->_getSanitizedParam("id");

		$firmas = $firmaModel->getList("afiliacion='$id'","id DESC")[0];

		$this->_view->id = $id;

		$this->_view->numero = $numero = str_pad($id, 6, "0", STR_PAD_LEFT);



		$emailModel = new Core_Model_Mail();

		$asunto = " Solicitud aprobación afiliacion" . $numero . "";

		$content = "<br>Estimado(a) usuario. la solicitud de afiliación WEB" . $numero . " requiere de su validación: ";







		$hash = md5("omega" . $id);

		$userModel = new Administracion_Model_DbTable_Usuario();

		$aprobadores = $userModel->getList(" user_level='14' ", "");

		foreach ($aprobadores as $key => $value) {

			$email = $value->user_email;

			$user_id = $value->user_id;

			$codificado = base64_encode($user_id);

			$codificado = str_replace("=", "_", $codificado);





			//envio

			$content1 = $content . "<br><br><br>>Por favor utilice el siguiente enlace para revisar la solicitud de afiliación: <a href='https://www.fesdis.com.co/page/general3/index?id=" . $id . "&e=" . $hash . "&f=" . $firmas->afiliacion  . "&i=" . $codificado . "'><button type='button' class='btn btn-primary' style='background:#0084C9; color:#FFFFFF; padding:5px 10px;'>Ingresar</button></a>";



			$emailModel->getMail()->ClearAllRecipients();

			$emailModel->getMail()->setFrom("notificaciones@fesdis.com.co", "Notificaciones Sistema de afiliaciones");

			$emailModel->getMail()->addBCC("desarrollo5@omegawebsystems.com");

			$emailModel->getMail()->addAddress("" . $email);



			$emailModel->getMail()->Subject = $asunto;

			$emailModel->getMail()->msgHTML($content1);

			$emailModel->getMail()->AltBody = $content;

			$emailModel->sed();

			//envio

		}



		header("Location:/administracion/firmas/general3enviado/");
	}



	/**

	 * Recibe y asigna los filtros de este controlador

	 *

	 * @return void

	 */

	protected function filters()

	{

		if ($this->getRequest()->isPost() == true) {

			Session::getInstance()->set($this->namepageactual, 1);

			$parramsfilter = array();

			$parramsfilter['afiliacion'] =  $this->_getSanitizedParam("afiliacion");

			$parramsfilter['fecha_firma'] =  $this->_getSanitizedParam("fecha_firma");

			$parramsfilter['ip'] =  $this->_getSanitizedParam("ip");

			$parramsfilter['firma'] =  $this->_getSanitizedParam("firma");

			$parramsfilter['font'] =  $this->_getSanitizedParam("font");

			$parramsfilter['tipo_solicitud'] =  $this->_getSanitizedParam("tipo_solicitud");

			$parramsfilter['estado'] =  $this->_getSanitizedParam("estado");

			$parramsfilter['cedula'] =  $this->_getSanitizedParam("cedula");

			Session::getInstance()->set($this->namefilter, $parramsfilter);
		}

		if ($this->_getSanitizedParam("cleanfilter") == 1) {

			Session::getInstance()->set($this->namefilter, '');

			Session::getInstance()->set($this->namepageactual, 1);
		}
	}

	function generalenviadoAction()
	{
	}

	function general2enviadoAction()
	{
	}

	function general3enviadoAction()
	{
	}

	function gerenciaenviadoAction()
	{
	}

	public function getEstado()
	{

		$firmasModel = new Administracion_Model_DbTable_Firmas();

		$firmas = $firmasModel->getList("", "");

		$data = array();

		foreach ($firmas as $key => $value) {

			if ($value->validacion == 1) {

				$data[$value->id]["validacion"] = "Aprobado";
			} else if ($value->validacion == 4) {

				$data[$value->id]["validacion"] = "Rechazado";
			} else {

				$data[$value->id]["validacion"] = "En estudio";
			}
		}

		return $data;
	}

	public function getSolicitud()
	{

		$solicitudModel = new Administracion_Model_DbTable_Afiliacion();

		$solicitud = $solicitudModel->getList("", "");

		$data = array();

		foreach ($solicitud as $key => $value) {

			if ($value->tipo_solicitud == 'Afiliacion') {

				$data[$value->id]["tipo_solicitud"] = "Afiliacion";
			} else if ($value->tipo_solicitud == 'Actualizacion de datos') {

				$data[$value->id]["tipo_solicitud"] = "Actualizacion de datos";
			}
		}

		return $data;
	}

	public function impresionAction()

	{

		$this->_view->route = $this->route;

		$this->_csrf_section = "manage_firmas_" . date("YmdHis");

		$this->_csrf->generateCode($this->_csrf_section);

		$this->_view->csrf_section = $this->_csrf_section;

		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];

		$id = $_SESSION['id_impresion'];

		if ($id > 0) {

			$afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();

			$content = $afiliacionesModel->getById($id);

			if ($content->id) {

				$afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();

				$comiteModel = new Administracion_Model_DbTable_Comiteafiliacion();

				$userModel = new Administracion_Model_DbTable_Usuario();

				$general = $this->_view->general = $comiteModel->getList("id_afiliacion='$id' AND comite_aprobacion='1' AND comite_tipo='1'", "id DESC")[0];

				$general2 = $this->_view->general2 = $comiteModel->getList("id_afiliacion='$id' AND comite_aprobacion='1' AND comite_tipo='2'", "id DESC")[0];

				$general3 = $this->_view->general3 = $comiteModel->getList("id_afiliacion='$id' AND comite_aprobacion='1' AND comite_tipo='4'", "id DESC")[0];

				$gerencia = $this->_view->gerencia = $comiteModel->getList("id_afiliacion='$id' AND comite_aprobacion='1' AND comite_tipo='3'", "id DESC")[0];

				$userGeneral = $userModel->getById($general->comite_user_id);

				$userGeneral2 = $userModel->getById($general2->comite_user_id);

				$userGeneral3 = $userModel->getById($general3->comite_user_id);

				$userGerencia = $userModel->getById($gerencia->comite_user_id);

				$this->_view->nombreGeneral = $userGeneral->user_names;

				$this->_view->nombreGeneral2 = $userGeneral2->user_names;

				$this->_view->nombreGeneral3 = $userGeneral3->user_names;

				$this->_view->nombreGerencia = $userGerencia->user_names;

				$afiliacionesGrupofamiliarModel = new Administracion_Model_DbTable_Afiliaciongrupofamiliar();

				$ciudadModel = new Administracion_Model_DbTable_Ciudad();

				$this->_view->ciudades = $ciudadModel->getList("", " nombre ASC ");

				$this->_view->afiliacion = $afiliacionesModel->getById($id);

				$this->_view->afiliacionGf = $afiliacionesGrupofamiliarModel->getList("afiliacion='$id'", "");

				$this->_view->content = $this->mainModel->getList("afiliacion='$id'", "")[0];
				
			}
		} else {
		
			$this->_view->routeform = $this->route . "/insert";

			$title = "Crear firma";

			$this->getLayout()->setTitle($title);

			$this->_view->titlesection = $title;
		}

		$this->setLayout('blanco');

		$this->getLayout()->setTitle("PDF");

		$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

		$pdf->SetMargins(PDF_MARGIN_LEFT, 10, PDF_MARGIN_RIGHT);

		$pdf->setPrintHeader(false);

		$pdf->setPrintFooter(false);

		$pdf->SetHeaderMargin(0);

		$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

		$pdf->AddPage('P', 'A4');

		$pdf->SetFont('helvetica', '', 10);

		$content = $this->_view->getRoutPHP('modules/administracion/Views/firmas/imprimir.php');

		$pdf->writeHTML($content, true, false, true, false, '');

		$pdf->Output('prueba.pdf', 'I');
	}

	public function exportarAction()
	{

		$order = "firmas.id DESC";

		$filters = $this->getFilter();

		$list = $this->mainModel->getList2($filters, $order);
		

		$this->_view->firmas = $list;
		$this->_view->ciudades = $this->getciudad();;

		$this->setLayout('blanco');

		$hoy = date("YmdHis");

		$excel = $this->_getSanitizedParam("excel");

		$this->_view->estado = $this->getEstado();

		if ($excel == 1) {



			header("Content-Type:   application/vnd.ms-excel; charset=utf-8");

			header("Content-type:   application/x-msexcel; charset=utf-8");

			header("Content-Disposition: attachment; filename=afiliaciones" . $hoy . ".xls");
		}
	}
	public function getciudad(){
		$ciudadModel = new Administracion_Model_DbTable_Ciudad();
		$ciudades=$ciudadModel->getList("","");
		$ciudades2=array();
		foreach ($ciudades as $key => $value) {
			$ciudades2[$value->codigo]=$value->nombre;
		}
		return $ciudades2;
	}
}
