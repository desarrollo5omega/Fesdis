<?php
/**
* Controlador de Ahorros que permite la  creacion, edicion  y eliminacion de los Ahorros del Sistema
*/
class Administracion_ahorrosretiroController extends Administracion_mainController
{
	public $botonpanel = 38;
	/**
	 * $mainModel  instancia del modelo de  base de datos Usuarios
	 * @var modeloContenidos
	 */
	public $mainModel;
	public $ahorrosModel;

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
	protected $_csrf_section = "administracion_ahorrosretiro";

	/**
	 * $namepages nombre de la pvariable en la cual se va a guardar  el numero de seccion en la paginacion del controlador
	 * @var string
	 */
	protected $namepages;



	/**
     * Inicializa las variables principales del controlador usuario .
     *
     * @return void.
     */
	public function init()
	{
		$this->mainModel = new Administracion_Model_DbTable_Ahorrosretiro();
		$this->ahorrosModel = new Administracion_Model_DbTable_Ahorros();
		$this->namefilter = "parametersfilterahorrosretiro";
		$this->route = "/administracion/ahorrosretiro";
		$this->namepages ="pages_ahorrosretiro";
		$this->namepageactual ="page_actual_ahorrosretiro";
		$this->_view->route = $this->route;
		if(Session::getInstance()->get($this->namepages)){
			$this->pages = Session::getInstance()->get($this->namepages);
		} else {
			$this->pages = 20;
		}
		parent::init();
	}


	/**
     * Recibe la informacion y  muestra un listado de  Usuarios con sus respectivos filtros.
     *
     * @return void.
     */
	public function indexAction()
	{
		$title = "Solicitudes de Retiro";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;
		$this->filters();
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$filters =(object)Session::getInstance()->get($this->namefilter);
        $this->_view->filters = $filters;
		$filters = $this->getFilter();
		$order = " ahorrosretiro_id DESC";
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
		$this->_view->lista_tipos = $this->getTipos();		
		$this->_view->lista_ahorros = $this->getAhorros();
		$this->_view->lista_validacion = $this->getValidacion();
	}

	/**
     * Genera la Informacion necesaria para editar o crear un  Ahorros  y muestra su formulario
     *
     * @return void.
     */
	public function manageAction()
	{
		$this->_view->route = $this->route;
		$this->_csrf_section = "manage_ahorrosretiro_".date("YmdHis");
		$this->_csrf->generateCode($this->_csrf_section);
		$this->_view->csrf_section = $this->_csrf_section;
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$this->_view->lista_tipos = $this->getTipos();
		$id = $this->_getSanitizedParam("id");
		$retiro = $this->_getSanitizedParam("retiro");
		if ($id > 0) {
			$content = $this->ahorrosModel->getById($id);
			if($content->ahorros_id){
				
				$content_r = $this->mainModel->getById($retiro);
				
				$this->_view->content_r = $content_r;
				$this->_view->lista_validacion = $this->getValidacion();
				$this->_view->content = $content;
				$this->_view->routeform = $this->route."/update";
				$title = "Validar Solicitud de Retiro";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}else{
				$this->_view->routeform = $this->route."/insert";
				$title = "Crear";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}
		} else {
			$this->_view->routeform = $this->route."/insert";
			$title = "Crear";
			$this->getLayout()->setTitle($title);
			$this->_view->titlesection = $title;
		}
	}
	
	public function validarAction() {

		header('Content-Type: application/json');
		$this->setLayout('blanco');

		$ahorrosModel = new Administracion_Model_DbTable_Ahorros();
		$modulosModel = new Administracion_Model_DbTable_Modulos();
		$userModel    = new Administracion_Model_DbTable_Usuario();

		$idahorro = $this->_getSanitizedParam("ahorrosretiro_ahorro");
		$accion   = $this->_getSanitizedParam("accion"); // aprobar | rechazar

		$respuesta = [
			"status"  => false,
			"message" => "Acción no válida"
		];

		if (!$idahorro || !$accion) {
			echo json_encode($respuesta);
			return;
		}

		/* ==============================
		   OBTENER CORREOS RRHH
		============================== */
		$userAhorros = $modulosModel->getListPermisos("user_mod_mod = '36'", "");
		$correosRRHH = [];

		if ($userAhorros) {
			foreach ($userAhorros as $permiso) {

				if (!$permiso->user_mod_user) {
					continue;
				}

				$usuarios = $userModel->getList("user_id = ".$permiso->user_mod_user, "");

				if ($usuarios && isset($usuarios[0]) && $usuarios[0]->user_email) {
					$correosRRHH[] = $usuarios[0]->user_email;
				}
			}
		}

		$correosRRHH = array_unique($correosRRHH);
		
		$idRetiroAhorro = $this->mainModel->getList(" ahorrosretiro_ahorro = '$idahorro' AND ahorrosretiro_estado = 1","")[0]; // Ya conetstada

		/* ==============================
		   ACTUALIZAR ESTADO
		============================== */
		if ($accion === 'aprobar') {
			$ahorrosModel->editField($idahorro, "ahorros_validacion", 4);
			
			
			$this->mainModel->editField($idRetiroAhorro->ahorrosretiro_id, "ahorrosretiro_estado", 2);
			$this->mainModel->editField($idRetiroAhorro->ahorrosretiro_id, "ahorrosretiro_fecharta", date("Y-m-d H:i:s"));
			$estadoTexto = "APROBADA";
		}

		if ($accion === 'rechazar') {
			$ahorrosModel->editField($idahorro, "ahorros_validacion", 1);
			
			$this->mainModel->editField($idRetiroAhorro->ahorrosretiro_id, "ahorrosretiro_estado", 3);
			$this->mainModel->editField($idRetiroAhorro->ahorrosretiro_id, "ahorrosretiro_fecharta", date("Y-m-d H:i:s"));
			$estadoTexto = "RECHAZADA";
		}

		/* ==============================
		   OBTENER INFO AHORRO
		============================== */
		$content = $ahorrosModel->getList("ahorros_id = '$idahorro'", "")[0];
		$numero  = str_pad($idahorro, 6, "0", STR_PAD_LEFT);

		/* ==============================
		   MENSAJE CORREO
		============================== */
		$asunto = "Solicitud de Retiro de Ahorro No. {$numero}";

		$contenido = "
			La solicitud de retiro de ahorro No. <strong>{$numero}</strong> ha sido <strong>{$estadoTexto}</strong>.<br><br>
			En caso de requerir información adicional, nos comunicaremos contigo a través de los datos registrados.
			<br><br>
			<em>Este es un mensaje automático, por favor no responder.</em>
		";

		/* ==============================
		   ENVÍO CORREO
		============================== */
		$dataRt = new stdClass();
		$dataRt->correo  = $correosRRHH;
		$dataRt->unique  = $content->ahorros_correo;
		$dataRt->asunto  = $asunto;
		$dataRt->content = $contenido;

		$sendingemail = new Core_Model_Sendingemail($this->_view);
		$sendingemail->notificaAhorros($dataRt);

		/* ==============================
		   RESPUESTA
		============================== */
		$respuesta["status"]  = true;
		$respuesta["message"] = "La solicitud fue {$estadoTexto} correctamente.";

		echo json_encode($respuesta);
	}



	public function getTipos() {
        
        $tipos = new Administracion_Model_DbTable_Ahorros();
        $lista = $tipos->getListTipoAll("","");
        $array = array();

        foreach ($lista as $value) {
            $array[$value->ahorrostipo_id] = $value;
        }

        return $array;
    }

	public function getAhorros() {
        
        $tipos = new Administracion_Model_DbTable_Ahorros();
        $lista = $tipos->getList("","");
        $array = array();

        foreach ($lista as $value) {
            $array[$value->ahorros_id] = $value;
        }

        return $array;
    }

	public function getValidacion() {

		$array = array();
		$array["1"] = "En espera";
		$array["2"] = "Aprobado";
		$array["3"] = "Rechazado";
		
		return $array;

	}
	
    protected function getFilter()
    {
    	$filtros = " 1 = 1 ";

        if (Session::getInstance()->get($this->namefilter)!="") {
            $filters =(object)Session::getInstance()->get($this->namefilter);
            if ($filters->ahorrosretiro_estado != '') {
                $filtros = $filtros." AND ahorrosretiro_estado ='".$filters->ahorrosretiro_estado."'";
            }
		}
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
			$parramsfilter['ahorrosretiro_estado'] =  $this->_getSanitizedParam("ahorrosretiro_estado");
			Session::getInstance()->set($this->namefilter, $parramsfilter);
        }
        if ($this->_getSanitizedParam("cleanfilter") == 1) {
            Session::getInstance()->set($this->namefilter, '');
            Session::getInstance()->set($this->namepageactual,1);
        }
    }
}