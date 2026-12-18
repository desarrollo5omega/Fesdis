<?php
/**
* Controlador de Afiliacion que permite la  creacion, edicion  y eliminacion de los afiliaciones del Sistema
*/
class Administracion_afiliacionController extends Administracion_mainController
{
	public $botonpanel = 27;
	/**
	 * $mainModel  instancia del modelo de  base de datos afiliaciones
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
	protected $pages ;

	/**
	 * $namefilter nombre de la variable a la fual se le van a guardar los filtros
	 * @var string
	 */
	protected $namefilter;

	/**
	 * $_csrf_section  nombre de la variable general csrf  que se va a almacenar en la session
	 * @var string
	 */
	protected $_csrf_section = "administracion_afiliacion";

	/**
	 * $namepages nombre de la pvariable en la cual se va a guardar  el numero de seccion en la paginacion del controlador
	 * @var string
	 */
	protected $namepages;



	/**
     * Inicializa las variables principales del controlador afiliacion .
     *
     * @return void.
     */
	public function init()
	{
		$this->mainModel = new Administracion_Model_DbTable_Afiliacion();
		$this->namefilter = "parametersfilterafiliacion";
		$this->route = "/administracion/afiliacion";
		$this->namepages ="pages_afiliacion";
		$this->namepageactual ="page_actual_afiliacion";
		$this->_view->route = $this->route;
		if(Session::getInstance()->get($this->namepages)){
			$this->pages = Session::getInstance()->get($this->namepages);
		} else {
			$this->pages = 20;
		}
		parent::init();
	}


	/**
     * Recibe la informacion y  muestra un listado de  afiliaciones con sus respectivos filtros.
     *
     * @return void.
     */
	public function indexAction()
	{
		$title = "Administrar afiliaciones";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;
		$this->filters();
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$filters =(object)Session::getInstance()->get($this->namefilter);
        $this->_view->filters = $filters;
		$filters = $this->getFilter();
		$order = " fecha_solicitud DESC ";
		$list = $this->mainModel->getList($filters,$order);
		$amount = $this->pages;
		$page = $this->_getSanitizedParam("page");
		if (!$page && Session::getInstance()->get($this->namepageactual)) {
		   	$page = Session::getInstance()->get($this->namepageactual);
		   	$start = ($page - 1) * $amount;
		} else if(!$page){
			$start = 0;
		   	$page=1;
			Session::getInstance()->set($this->namepageactual,$page);
		} else {
			Session::getInstance()->set($this->namepageactual,$page);
		   	$start = ($page - 1) * $amount;
		}
		$this->_view->register_number = count($list);
		$this->_view->pages = $this->pages;
		$this->_view->totalpages = ceil(count($list)/$amount);
		$this->_view->page = $page;
		$this->_view->lists = $this->mainModel->getListPages($filters,$order,$start,$amount);
		$this->_view->csrf_section = $this->_csrf_section;
	}

	/**
     * Genera la Informacion necesaria para editar o crear un  afiliacion  y muestra su formulario
     *
     * @return void.
     */
	public function manageAction()

	{

		$title = "Editar afiliación";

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
			$firmas = new Administracion_Model_DbTable_Firmas();
			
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

				$this->_view->content = $firmas->getList("afiliacion='$id'", "")[0];
			}
		} else {

			$this->_view->routeform = $this->route . "/insert";

			$title = "Crear firma";

			$this->getLayout()->setTitle($title);

			$this->_view->titlesection = $title;
		}
	}

	/**
     * Inserta la informacion de un afiliacion  y redirecciona al listado de afiliaciones.
     *
     * @return void.
     */
	public function insertAction(){
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {	
			$data = $this->getData();
			$id = $this->mainModel->insert($data);
			
			$data['id']= $id;
			$data['log_log'] = print_r($data,true);
			$data['log_tipo'] = 'CREAR AFILIACION';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);
		}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe un identificador  y Actualiza la informacion de un afiliacion  y redirecciona al listado de afiliaciones.
     *
     * @return void.
     */
	public function updateAction(){
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		$id = $this->_getSanitizedParam("id");
		$log = $this->_getSanitizedParam("log");
		
		$content = $this->mainModel->getById($id);
		if (isset($content)) {
			
			$afiliacionesGrupofamiliarModel = new Administracion_Model_DbTable_Afiliaciongrupofamiliar();
			$uploadDocument = new Core_Model_Upload_Document();
			
			$data = $this->getDataUpdate();
			$this->mainModel->updateNew($data,$id);
			$afiliacionesGrupofamiliarModel->deleteAfiliacion($id);
			$this->UpdateFiles($id);
			
			$a = $_POST['familia'];

			for ($i = 0; $i < $a; $i++) {
				$data2['afiliacion'] = $id;
				$data2["nombres_familia"] = $a["nombres_familia"][$i];
				$data2['apellidos_familia'] = $a["apellidos_familia"][$i];
				$data2['fecha_nacimiento_familia'] = $a["fecha_nacimiento_familia"][$i];
				$data2['lugar_nacimiento_familia'] = $a["lugar_nacimiento_familia"][$i];
				$data2['documento_familia'] = $a["documento_familia"][$i];
				$data2['tipo_identificacion_familia'] = $a["tipo_identificacion_familia"][$i];
				$data2['parentesco_familia'] = $a["parentesco_familia"][$i];
				if ($a["devolucion_fallecimiento"][$i] != "") {
					$data2['devolucion_fallecimiento'] = $a["devolucion_fallecimiento"][$i];
				} else {
					$data2['devolucion_fallecimiento'] = 0;
				}
				if ($data2["nombres_familia"][$i] != "") {
					$id2 = $afiliacionesGrupofamiliarModel->insert($data2);
				}
			}
			
			
			// LOG
			$data['id']=$id;
			$data['log_log'] = print_r($data,true);
			$data['log_tipo'] = 'EDITAR AFILIACION';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);
		
		}
		if ($log) {
			header('Location: /administracion/firmas/');
		} else {
			header('Location: /administracion/afiliacion/manage?id='.$id);
		}
		
	}

	/**
     * Recibe un identificador  y elimina un afiliacion  y redirecciona al listado de afiliaciones.
     *
     * @return void.
     */
	public function deleteAction()
	{
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_csrf_section] == $csrf ) {
			$id =  $this->_getSanitizedParam("id");
			if (isset($id) && $id > 0) {
				$content = $this->mainModel->getById($id);
				if (isset($content)) {
					$this->mainModel->deleteRegister($id);$data = (array)$content;
					$data['log_log'] = print_r($data,true);
					$data['log_tipo'] = 'BORRAR AFILIACION';
					$logModel = new Administracion_Model_DbTable_Log();
					$logModel->insert($data); }
			}
		}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe la informacion del formulario y la retorna en forma de array para la edicion y creacion de Afiliacion.
     *
     * @return array con toda la informacion recibida del formulario.
     */
     
     
    public function editarArchivosAction() {
        
        $afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();
        $id = $this->_getSanitizedParam("id");
        $content = $afiliacionesModel->getById($id);
        $data = array();
        $uploadDocument = new Core_Model_Upload_Document();
        
        if ($_FILES['archivo_cedula']['name'] != '') {
            if ($content->archivo_cedula) {
                $uploadDocument->delete($content->archivo_cedula);
            }
            $data['archivo_cedula'] = $uploadDocument->upload("archivo_cedula");
        } else {
            $data['archivo_cedula'] = $content->archivo_cedula;
        }
        
        if ($_FILES['archivo_desprendible']['name'] != '') {
          if ($content->archivo_desprendible) {
            $uploadDocument->delete($content->archivo_desprendible);
          }
          $data['archivo_desprendible'] = $uploadDocument->upload("archivo_desprendible");
        } else {
          $data['archivo_desprendible'] = $content->archivo_desprendible;
        }
        if ($_FILES['archivo_contrato']['name'] != '') {
          if ($content->archivo_contrato) {
            $uploadDocument->delete($content->archivo_contrato);
          }
          $data['archivo_contrato'] = $uploadDocument->upload("archivo_contrato");
        } else {
          $data['archivo_contrato'] = $content->archivo_contrato;
        }
        $afiliacionesModel->actualizarArchivos($data, $id);
        die();
        
    }
	
	public function UpdateFiles($id) {
        
        $afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();
        $content = $afiliacionesModel->getById($id);
        $data = array();
        $uploadDocument = new Core_Model_Upload_Document();
        
        if ($_FILES['archivo_cedula']['name'] != '') {
            if ($content->archivo_cedula) {
                $uploadDocument->delete($content->archivo_cedula);
            }
            $data['archivo_cedula'] = $uploadDocument->upload("archivo_cedula");
        } else {
            $data['archivo_cedula'] = $content->archivo_cedula;
        }
        
        if ($_FILES['archivo_desprendible']['name'] != '') {
          if ($content->archivo_desprendible) {
            $uploadDocument->delete($content->archivo_desprendible);
          }
          $data['archivo_desprendible'] = $uploadDocument->upload("archivo_desprendible");
        } else {
          $data['archivo_desprendible'] = $content->archivo_desprendible;
        }
        if ($_FILES['archivo_contrato']['name'] != '') {
          if ($content->archivo_contrato) {
            $uploadDocument->delete($content->archivo_contrato);
          }
          $data['archivo_contrato'] = $uploadDocument->upload("archivo_contrato");
        } else {
          $data['archivo_contrato'] = $content->archivo_contrato;
        }
        $afiliacionesModel->actualizarArchivos($data, $id);        
    }
      
    private function getDataUpdate() {
		
		$data = array();
		
		$data["tipo_solicitud"] = $this->_getSanitizedParam("tipo_solicitud");
		$data["nombres"] = $this->_getSanitizedParam("nombres");
		$data["apellidos"] = $this->_getSanitizedParam("apellidos");
		$data["fecha_nacimiento"] = $this->_getSanitizedParam("fecha_nacimiento");
		$data["lugar_nacimiento"] = $this->_getSanitizedParam("lugar_nacimiento");
		$data["tipo_identificacion"] = $this->_getSanitizedParam("tipo_identificacion");
		$data["documento"] = $this->_getSanitizedParam("documento");
		$data["genero"] = $this->_getSanitizedParam("genero");
		$data["estado_civil"] = $this->_getSanitizedParam("estado_civil");
		$data["mujer_cabeza_familia"] = $this->_getSanitizedParam("mujer_cabeza_familia");
		$data["personas_cargo"] = $this->_getSanitizedParam("personas_cargo");
		$data["direccion_residencia"] = $this->_getSanitizedParam("direccion_residencia");
		$data["barrio"] = $this->_getSanitizedParam("barrio");
		$data["ciudad"] = $this->_getSanitizedParam("ciudad");
		$data["celular"] = $this->_getSanitizedParam("celular");
		$data["reside_vivienda"] = $this->_getSanitizedParam("reside_vivienda");
		$data["estrato"] = $this->_getSanitizedParam("estrato");
		$data["nivel_estudios"] = $this->_getSanitizedParam("nivel_estudios");
		$data["correo"] = $this->_getSanitizedParam("correo");
		$data["profesion"] = $this->_getSanitizedParam("profesion");

		$data["tipo_vinculacion"] = $this->_getSanitizedParam("tipo_vinculacion");
		$data["subdireccion_trabajo"] = $this->_getSanitizedParam("subdireccion_trabajo");
		$data["dependencia_trabajo"] = $this->_getSanitizedParam("dependencia_trabajo");
		$data["fecha_ingreso"] = $this->_getSanitizedParam("fecha_ingreso");
		$data["cargo"] = $this->_getSanitizedParam("cargo");
		$data["sueldo_basico"] = $this->_getSanitizedParam("sueldo_basico");
		$data["telefono"] = $this->_getSanitizedParam("telefono");
		$data["extension"] = $this->_getSanitizedParam("extension");
		$data["correo_laboral"] = $this->_getSanitizedParam("correo_laboral");

		$data["suma_aporteahorro"] = $this->_getSanitizedParam("suma_aporteahorro");
		$data["porcentaje_aporteahorro"] = $this->_getSanitizedParam("porcentaje_aporteahorro");
		$data["mes_aporteahorro"] = $this->_getSanitizedParam("mes_aporteahorro");

		$data["suma_ahorrovol"] = $this->_getSanitizedParam("suma_ahorrovol");
		$data["mes_ahorrovol"] = $this->_getSanitizedParam("mes_ahorrovol");

		$data["cuenta_nomina"] = $this->_getSanitizedParam("cuenta_nomina");
		$data["banco"] = $this->_getSanitizedParam("banco");
		$data["tipo_cuenta"] = $this->_getSanitizedParam("tipo_cuenta");

		$data["total_activos"] = $this->_getSanitizedParam("total_activos");
		$data["total_pasivos"] = $this->_getSanitizedParam("total_pasivos");
		$data["total_patrimonio"] = $this->_getSanitizedParam("total_patrimonio");
		$data["ingresos_mensuales"] = $this->_getSanitizedParam("ingresos_mensuales");
		$data["otros_ingresos"] = $this->_getSanitizedParam("otros_ingresos");
		$data["egresos_mensuales"] = $this->_getSanitizedParam("egresos_mensuales");
		$data["descripcion_otros_ingresos"] = $this->_getSanitizedParam("descripcion_otros_ingresos");

		$data["poder_publico"] = $this->_getSanitizedParam("poder_publico");
		$data["recursos_publicos"] = $this->_getSanitizedParam("recursos_publicos");
		$data["reconocimiento_publico"] = $this->_getSanitizedParam("reconocimiento_publico");
		$data["familiares"] = $this->_getSanitizedParam("familiares");
		$data["operaciones_moneda_extranjera"] = $this->_getSanitizedParam("operaciones_moneda_extranjera");
		$data["cuentas_moneda_extranjera"] = $this->_getSanitizedParam("cuentas_moneda_extranjera");
		$data["banco_pep"] = $this->_getSanitizedParam("banco_pep");
		$data["cuenta_pep"] = $this->_getSanitizedParam("cuenta_pep");
		$data["moneda"] = $this->_getSanitizedParam("moneda");
		$data["ciudad_pep"] = $this->_getSanitizedParam("ciudad_pep");
		$data["pais_pep"] = $this->_getSanitizedParam("pais_pep");

		$data["nombres_referencias_familiares"] = $this->_getSanitizedParam("nombres_referencias_familiares");
		$data["apellidos_referencias_familiares"] = $this->_getSanitizedParam("apellidos_referencias_familiares");
		$data["celular_referencias_familiares"] = $this->_getSanitizedParam("celular_referencias_familiares");
		$data["parentesco_referencias_familiares"] = $this->_getSanitizedParam("parentesco_referencias_familiares");

		$data["nombres_referencias_personales"] = $this->_getSanitizedParam("nombres_referencias_personales");
		$data["apellidos_referencias_personales"] = $this->_getSanitizedParam("apellidos_referencias_personales");
		$data["celular_referencias_personales"] = $this->_getSanitizedParam("celular_referencias_personales");
		$data["parentesco_referencias_personales"] = $this->_getSanitizedParam("parentesco_referencias_personales");

		$data["autorizacion_nombres"] = $this->_getSanitizedParam("autorizacion_nombres");
		$data["autorizacion_cedula"] = $this->_getSanitizedParam("autorizacion_cedula");
		$data["lugar_nacimiento"] = $this->_getSanitizedParam("lugar_nacimiento");
		$data["fecha_expedicion"] = $this->_getSanitizedParam("fecha_expedicion");
		
		return $data;

	}
	
	private function getData()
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
		$data['correo'] = $this->_getSanitizedParam("correo");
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
		$data['archivo_cedula'] = $this->_getSanitizedParam("archivo_cedula");
		$data['archivo_desprendible'] = $this->_getSanitizedParam("archivo_desprendible");
		$data['archivo_contrato'] = $this->_getSanitizedParam("archivo_contrato");
		$data['vaildacion'] = $this->_getSanitizedParam("vaildacion");
		$data['fecha_validacion'] = $this->_getSanitizedParam("fecha_validacion");
		return $data;
	}
	/**
     * Genera la consulta con los filtros de este controlador.
     *
     * @return array cadena con los filtros que se van a asignar a la base de datos
     */
    protected function getFilter()
    {
    	$filtros = " 1 = 1 AND nombres!='' ";
        if (Session::getInstance()->get($this->namefilter)!="") {
            $filters =(object)Session::getInstance()->get($this->namefilter);
            if ($filters->nombres != '') {
                $filtros = $filtros." AND nombres LIKE '%".$filters->nombres."%'";
            }
            if ($filters->apellidos != '') {
                $filtros = $filtros." AND apellidos LIKE '%".$filters->apellidos."%'";
            }
            if ($filters->fecha_nacimiento != '') {
                $filtros = $filtros." AND fecha_nacimiento LIKE '%".$filters->fecha_nacimiento."%'";
            }
            if ($filters->lugar_nacimiento != '') {
                $filtros = $filtros." AND lugar_nacimiento LIKE '%".$filters->lugar_nacimiento."%'";
            }
            if ($filters->documento != '') {
                $filtros = $filtros." AND documento LIKE '%".$filters->documento."%'";
            }
            if ($filters->tipo_identificacion != '') {
                $filtros = $filtros." AND tipo_identificacion LIKE '%".$filters->tipo_identificacion."%'";
            }
            if ($filters->genero != '') {
                $filtros = $filtros." AND genero LIKE '%".$filters->genero."%'";
            }
            if ($filters->estado_civil != '') {
                $filtros = $filtros." AND estado_civil LIKE '%".$filters->estado_civil."%'";
            }
            if ($filters->mujer_cabeza_familia != '') {
                $filtros = $filtros." AND mujer_cabeza_familia LIKE '%".$filters->mujer_cabeza_familia."%'";
            }
            if ($filters->personas_cargo != '') {
                $filtros = $filtros." AND personas_cargo LIKE '%".$filters->personas_cargo."%'";
            }
            if ($filters->direccion_residencia != '') {
                $filtros = $filtros." AND direccion_residencia LIKE '%".$filters->direccion_residencia."%'";
            }
            if ($filters->barrio != '') {
                $filtros = $filtros." AND barrio LIKE '%".$filters->barrio."%'";
            }
            if ($filters->ciudad != '') {
                $filtros = $filtros." AND ciudad LIKE '%".$filters->ciudad."%'";
            }
            if ($filters->celular != '') {
                $filtros = $filtros." AND celular LIKE '%".$filters->celular."%'";
            }
            if ($filters->reside_vivienda != '') {
                $filtros = $filtros." AND reside_vivienda LIKE '%".$filters->reside_vivienda."%'";
            }
            if ($filters->estrato != '') {
                $filtros = $filtros." AND estrato LIKE '%".$filters->estrato."%'";
            }
            if ($filters->nivel_estudios != '') {
                $filtros = $filtros." AND nivel_estudios LIKE '%".$filters->nivel_estudios."%'";
            }
            if ($filters->correo != '') {
                $filtros = $filtros." AND correo LIKE '%".$filters->correo."%'";
            }
            if ($filters->profesion != '') {
                $filtros = $filtros." AND profesion LIKE '%".$filters->profesion."%'";
            }
            if ($filters->envio_correspondencia != '') {
                $filtros = $filtros." AND envio_correspondencia LIKE '%".$filters->envio_correspondencia."%'";
            }
            if ($filters->tipo_vinculacion != '') {
                $filtros = $filtros." AND tipo_vinculacion LIKE '%".$filters->tipo_vinculacion."%'";
            }
            if ($filters->subdireccion_trabajo != '') {
                $filtros = $filtros." AND subdireccion_trabajo LIKE '%".$filters->subdireccion_trabajo."%'";
            }
            if ($filters->dependencia_trabajo != '') {
                $filtros = $filtros." AND dependencia_trabajo LIKE '%".$filters->dependencia_trabajo."%'";
            }
            if ($filters->fecha_ingreso != '') {
                $filtros = $filtros." AND fecha_ingreso LIKE '%".$filters->fecha_ingreso."%'";
            }
            if ($filters->cargo != '') {
                $filtros = $filtros." AND cargo LIKE '%".$filters->cargo."%'";
            }
            if ($filters->sueldo_basico != '') {
                $filtros = $filtros." AND sueldo_basico LIKE '%".$filters->sueldo_basico."%'";
            }
            if ($filters->telefono != '') {
                $filtros = $filtros." AND telefono LIKE '%".$filters->telefono."%'";
            }
            if ($filters->extension != '') {
                $filtros = $filtros." AND extension LIKE '%".$filters->extension."%'";
            }
            if ($filters->porcentaje_aporteahorro != '') {
                $filtros = $filtros." AND porcentaje_aporteahorro LIKE '%".$filters->porcentaje_aporteahorro."%'";
            }
            if ($filters->suma_aporteahorro != '') {
                $filtros = $filtros." AND suma_aporteahorro LIKE '%".$filters->suma_aporteahorro."%'";
            }
            if ($filters->mes_aporteahorro != '') {
                $filtros = $filtros." AND mes_aporteahorro LIKE '%".$filters->mes_aporteahorro."%'";
            }
            if ($filters->suma_ahorrovol != '') {
                $filtros = $filtros." AND suma_ahorrovol LIKE '%".$filters->suma_ahorrovol."%'";
            }
            if ($filters->mes_ahorrovol != '') {
                $filtros = $filtros." AND mes_ahorrovol LIKE '%".$filters->mes_ahorrovol."%'";
            }
            if ($filters->cuenta_nomina != '') {
                $filtros = $filtros." AND cuenta_nomina LIKE '%".$filters->cuenta_nomina."%'";
            }
            if ($filters->banco != '') {
                $filtros = $filtros." AND banco LIKE '%".$filters->banco."%'";
            }
            if ($filters->tipo_cuenta != '') {
                $filtros = $filtros." AND tipo_cuenta LIKE '%".$filters->tipo_cuenta."%'";
            }
            if ($filters->total_activos != '') {
                $filtros = $filtros." AND total_activos LIKE '%".$filters->total_activos."%'";
            }
            if ($filters->total_pasivos != '') {
                $filtros = $filtros." AND total_pasivos LIKE '%".$filters->total_pasivos."%'";
            }
            if ($filters->total_patrimonio != '') {
                $filtros = $filtros." AND total_patrimonio LIKE '%".$filters->total_patrimonio."%'";
            }
            if ($filters->ingresos_mensuales != '') {
                $filtros = $filtros." AND ingresos_mensuales LIKE '%".$filters->ingresos_mensuales."%'";
            }
            if ($filters->otros_ingresos != '') {
                $filtros = $filtros." AND otros_ingresos LIKE '%".$filters->otros_ingresos."%'";
            }
            if ($filters->egresos_mensuales != '') {
                $filtros = $filtros." AND egresos_mensuales LIKE '%".$filters->egresos_mensuales."%'";
            }
            if ($filters->descripcion_otros_ingresos != '') {
                $filtros = $filtros." AND descripcion_otros_ingresos LIKE '%".$filters->descripcion_otros_ingresos."%'";
            }
            if ($filters->poder_publico != '') {
                $filtros = $filtros." AND poder_publico LIKE '%".$filters->poder_publico."%'";
            }
            if ($filters->recursos_publicos != '') {
                $filtros = $filtros." AND recursos_publicos LIKE '%".$filters->recursos_publicos."%'";
            }
            if ($filters->reconocimiento_publico != '') {
                $filtros = $filtros." AND reconocimiento_publico LIKE '%".$filters->reconocimiento_publico."%'";
            }
            if ($filters->familiares != '') {
                $filtros = $filtros." AND familiares LIKE '%".$filters->familiares."%'";
            }
            if ($filters->operaciones_moneda_extranjera != '') {
                $filtros = $filtros." AND operaciones_moneda_extranjera LIKE '%".$filters->operaciones_moneda_extranjera."%'";
            }
            if ($filters->cuentas_moneda_extranjera != '') {
                $filtros = $filtros." AND cuentas_moneda_extranjera LIKE '%".$filters->cuentas_moneda_extranjera."%'";
            }
            if ($filters->banco_pep != '') {
                $filtros = $filtros." AND banco_pep LIKE '%".$filters->banco_pep."%'";
            }
            if ($filters->cuenta_pep != '') {
                $filtros = $filtros." AND cuenta_pep LIKE '%".$filters->cuenta_pep."%'";
            }
            if ($filters->moneda != '') {
                $filtros = $filtros." AND moneda LIKE '%".$filters->moneda."%'";
            }
            if ($filters->ciudad_pep != '') {
                $filtros = $filtros." AND ciudad_pep LIKE '%".$filters->ciudad_pep."%'";
            }
            if ($filters->pais_pep != '') {
                $filtros = $filtros." AND pais_pep LIKE '%".$filters->pais_pep."%'";
            }
            if ($filters->nombres_referencias_familiares != '') {
                $filtros = $filtros." AND nombres_referencias_familiares LIKE '%".$filters->nombres_referencias_familiares."%'";
            }
            if ($filters->apellidos_referencias_familiares != '') {
                $filtros = $filtros." AND apellidos_referencias_familiares LIKE '%".$filters->apellidos_referencias_familiares."%'";
            }
            if ($filters->celular_referencias_familiares != '') {
                $filtros = $filtros." AND celular_referencias_familiares LIKE '%".$filters->celular_referencias_familiares."%'";
            }
            if ($filters->parentesco_referencias_familiares != '') {
                $filtros = $filtros." AND parentesco_referencias_familiares LIKE '%".$filters->parentesco_referencias_familiares."%'";
            }
            if ($filters->nombres_referencias_personales != '') {
                $filtros = $filtros." AND nombres_referencias_personales LIKE '%".$filters->nombres_referencias_personales."%'";
            }
            if ($filters->apellidos_referencias_personales != '') {
                $filtros = $filtros." AND apellidos_referencias_personales LIKE '%".$filters->apellidos_referencias_personales."%'";
            }
            if ($filters->celular_referencias_personales != '') {
                $filtros = $filtros." AND celular_referencias_personales LIKE '%".$filters->celular_referencias_personales."%'";
            }
            if ($filters->parentesco_referencias_personales != '') {
                $filtros = $filtros." AND parentesco_referencias_personales LIKE '%".$filters->parentesco_referencias_personales."%'";
            }
            if ($filters->fecha_solicitud != '') {
                $filtros = $filtros." AND fecha_solicitud LIKE '%".$filters->fecha_solicitud."%'";
            }
            if ($filters->autorizacion_nombres != '') {
                $filtros = $filtros." AND autorizacion_nombres LIKE '%".$filters->autorizacion_nombres."%'";
            }
            if ($filters->autorizacion_cedula != '') {
                $filtros = $filtros." AND autorizacion_cedula LIKE '%".$filters->autorizacion_cedula."%'";
            }
            if ($filters->autorizacion_expedicion != '') {
                $filtros = $filtros." AND autorizacion_expedicion LIKE '%".$filters->autorizacion_expedicion."%'";
            }
            if ($filters->archivo_cedula != '') {
                $filtros = $filtros." AND archivo_cedula LIKE '%".$filters->archivo_cedula."%'";
            }
            if ($filters->archivo_desprendible != '') {
                $filtros = $filtros." AND archivo_desprendible LIKE '%".$filters->archivo_desprendible."%'";
            }
            if ($filters->archivo_contrato != '') {
                $filtros = $filtros." AND archivo_contrato LIKE '%".$filters->archivo_contrato."%'";
            }
		}
		$filtros = $filtros." AND ( validacion = '' OR validacion = '0' ) ";
        return $filtros;
    }

    /**
     * Recibe y asigna los filtros de este controlador
     *
     * @return void
     */
    protected function filters()
    {
        if ($this->getRequest()->isPost()== true) {
        	Session::getInstance()->set($this->namepageactual,1);
            $parramsfilter = array();
					$parramsfilter['nombres'] =  $this->_getSanitizedParam("nombres");
					$parramsfilter['apellidos'] =  $this->_getSanitizedParam("apellidos");
					$parramsfilter['fecha_nacimiento'] =  $this->_getSanitizedParam("fecha_nacimiento");
					$parramsfilter['lugar_nacimiento'] =  $this->_getSanitizedParam("lugar_nacimiento");
					$parramsfilter['documento'] =  $this->_getSanitizedParam("documento");
					$parramsfilter['tipo_identificacion'] =  $this->_getSanitizedParam("tipo_identificacion");
					$parramsfilter['genero'] =  $this->_getSanitizedParam("genero");
					$parramsfilter['estado_civil'] =  $this->_getSanitizedParam("estado_civil");
					$parramsfilter['mujer_cabeza_familia'] =  $this->_getSanitizedParam("mujer_cabeza_familia");
					$parramsfilter['personas_cargo'] =  $this->_getSanitizedParam("personas_cargo");
					$parramsfilter['direccion_residencia'] =  $this->_getSanitizedParam("direccion_residencia");
					$parramsfilter['barrio'] =  $this->_getSanitizedParam("barrio");
					$parramsfilter['ciudad'] =  $this->_getSanitizedParam("ciudad");
					$parramsfilter['celular'] =  $this->_getSanitizedParam("celular");
					$parramsfilter['reside_vivienda'] =  $this->_getSanitizedParam("reside_vivienda");
					$parramsfilter['estrato'] =  $this->_getSanitizedParam("estrato");
					$parramsfilter['nivel_estudios'] =  $this->_getSanitizedParam("nivel_estudios");
					$parramsfilter['correo'] =  $this->_getSanitizedParam("correo");
					$parramsfilter['profesion'] =  $this->_getSanitizedParam("profesion");
					$parramsfilter['envio_correspondencia'] =  $this->_getSanitizedParam("envio_correspondencia");
					$parramsfilter['tipo_vinculacion'] =  $this->_getSanitizedParam("tipo_vinculacion");
					$parramsfilter['subdireccion_trabajo'] =  $this->_getSanitizedParam("subdireccion_trabajo");
					$parramsfilter['dependencia_trabajo'] =  $this->_getSanitizedParam("dependencia_trabajo");
					$parramsfilter['fecha_ingreso'] =  $this->_getSanitizedParam("fecha_ingreso");
					$parramsfilter['cargo'] =  $this->_getSanitizedParam("cargo");
					$parramsfilter['sueldo_basico'] =  $this->_getSanitizedParam("sueldo_basico");
					$parramsfilter['telefono'] =  $this->_getSanitizedParam("telefono");
					$parramsfilter['extension'] =  $this->_getSanitizedParam("extension");
					$parramsfilter['porcentaje_aporteahorro'] =  $this->_getSanitizedParam("porcentaje_aporteahorro");
					$parramsfilter['suma_aporteahorro'] =  $this->_getSanitizedParam("suma_aporteahorro");
					$parramsfilter['mes_aporteahorro'] =  $this->_getSanitizedParam("mes_aporteahorro");
					$parramsfilter['suma_ahorrovol'] =  $this->_getSanitizedParam("suma_ahorrovol");
					$parramsfilter['mes_ahorrovol'] =  $this->_getSanitizedParam("mes_ahorrovol");
					$parramsfilter['cuenta_nomina'] =  $this->_getSanitizedParam("cuenta_nomina");
					$parramsfilter['banco'] =  $this->_getSanitizedParam("banco");
					$parramsfilter['tipo_cuenta'] =  $this->_getSanitizedParam("tipo_cuenta");
					$parramsfilter['total_activos'] =  $this->_getSanitizedParam("total_activos");
					$parramsfilter['total_pasivos'] =  $this->_getSanitizedParam("total_pasivos");
					$parramsfilter['total_patrimonio'] =  $this->_getSanitizedParam("total_patrimonio");
					$parramsfilter['ingresos_mensuales'] =  $this->_getSanitizedParam("ingresos_mensuales");
					$parramsfilter['otros_ingresos'] =  $this->_getSanitizedParam("otros_ingresos");
					$parramsfilter['egresos_mensuales'] =  $this->_getSanitizedParam("egresos_mensuales");
					$parramsfilter['descripcion_otros_ingresos'] =  $this->_getSanitizedParam("descripcion_otros_ingresos");
					$parramsfilter['poder_publico'] =  $this->_getSanitizedParam("poder_publico");
					$parramsfilter['recursos_publicos'] =  $this->_getSanitizedParam("recursos_publicos");
					$parramsfilter['reconocimiento_publico'] =  $this->_getSanitizedParam("reconocimiento_publico");
					$parramsfilter['familiares'] =  $this->_getSanitizedParam("familiares");
					$parramsfilter['operaciones_moneda_extranjera'] =  $this->_getSanitizedParam("operaciones_moneda_extranjera");
					$parramsfilter['cuentas_moneda_extranjera'] =  $this->_getSanitizedParam("cuentas_moneda_extranjera");
					$parramsfilter['banco_pep'] =  $this->_getSanitizedParam("banco_pep");
					$parramsfilter['cuenta_pep'] =  $this->_getSanitizedParam("cuenta_pep");
					$parramsfilter['moneda'] =  $this->_getSanitizedParam("moneda");
					$parramsfilter['ciudad_pep'] =  $this->_getSanitizedParam("ciudad_pep");
					$parramsfilter['pais_pep'] =  $this->_getSanitizedParam("pais_pep");
					$parramsfilter['nombres_referencias_familiares'] =  $this->_getSanitizedParam("nombres_referencias_familiares");
					$parramsfilter['apellidos_referencias_familiares'] =  $this->_getSanitizedParam("apellidos_referencias_familiares");
					$parramsfilter['celular_referencias_familiares'] =  $this->_getSanitizedParam("celular_referencias_familiares");
					$parramsfilter['parentesco_referencias_familiares'] =  $this->_getSanitizedParam("parentesco_referencias_familiares");
					$parramsfilter['nombres_referencias_personales'] =  $this->_getSanitizedParam("nombres_referencias_personales");
					$parramsfilter['apellidos_referencias_personales'] =  $this->_getSanitizedParam("apellidos_referencias_personales");
					$parramsfilter['celular_referencias_personales'] =  $this->_getSanitizedParam("celular_referencias_personales");
					$parramsfilter['parentesco_referencias_personales'] =  $this->_getSanitizedParam("parentesco_referencias_personales");
					$parramsfilter['fecha_solicitud'] =  $this->_getSanitizedParam("fecha_solicitud");
					$parramsfilter['autorizacion_nombres'] =  $this->_getSanitizedParam("autorizacion_nombres");
					$parramsfilter['autorizacion_cedula'] =  $this->_getSanitizedParam("autorizacion_cedula");
					$parramsfilter['autorizacion_expedicion'] =  $this->_getSanitizedParam("autorizacion_expedicion");
					$parramsfilter['archivo_cedula'] =  $this->_getSanitizedParam("archivo_cedula");
					$parramsfilter['archivo_desprendible'] =  $this->_getSanitizedParam("archivo_desprendible");
					$parramsfilter['archivo_contrato'] =  $this->_getSanitizedParam("archivo_contrato");
					$parramsfilter['vaildacion'] =  $this->_getSanitizedParam("vaildacion");
					$parramsfilter['fecha_validacion'] =  $this->_getSanitizedParam("fecha_validacion");Session::getInstance()->set($this->namefilter, $parramsfilter);
        }
        if ($this->_getSanitizedParam("cleanfilter") == 1) {
            Session::getInstance()->set($this->namefilter, '');
            Session::getInstance()->set($this->namepageactual,1);
        }
    }

	/* Reenvia Correo al Asociado para que pueda firmar */
    public function reenviarCorreoAction(){

		$id=$this->_getSanitizedParam("id");

		$hash = md5($id."omeg".$id);
		$enlace="https://www.fesdis.com.co/page/afiliacion/firma?hash=".$hash."&id=".$id."#firma";
		$asunto = "Solicitud firma electrónica afiliación FESDIS";
		$content = 'Por favor ingrese en el siguiente enlace para continuar el proceso de firma electrónica';
		$enlace_completo = $enlace;

		$afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();
		$dataAf = $afiliacionesModel->getById($id);
		$dataAf->enlace = $enlace;
		$dataAf->asunto = $asunto;
		$dataAf->content = $content;
		$dataAf->enlace_completo = $enlace_completo;

		$sendingemail = new Core_Model_Sendingemail($this->_view);
		$sendingemail->notificaAfiliacion($dataAf);

		header('Location: '.$this->route.''.'');
        
	}
	
	public function pruebaenvioAction()
	{
		$emailModel = new Core_Model_MailSM();

		$asunto = "Prueba de correo";
		$contenido = "Hola mundo";

		// Configuración básica
		$emailModel->getMail()->SMTPDebug = 0;
		$emailModel->getMail()->addBCC("desarrollo5@omegawebsystems.com");

		// Contenido
		$emailModel->getMail()->Subject = $asunto;
		$emailModel->getMail()->msgHTML($contenido); // cuerpo en HTML
		$emailModel->getMail()->AltBody = $contenido; // cuerpo en texto plano

		// Enviar
		$emailModel->sed();

		echo $emailModel->getMail()->ErrorInfo;
	}
}