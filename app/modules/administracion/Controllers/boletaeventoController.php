<?php
/**
* Controlador de Boletaevento que permite la  creacion, edicion  y eliminacion de los boletaevento del Sistema
*/
class Administracion_boletaeventoController extends Administracion_mainController
{
	public $botonpanel = 18;
	/**
	 * $mainModel  instancia del modelo de  base de datos boletaevento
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
	protected $_csrf_section = "administracion_boletaevento";

	/**
	 * $namepages nombre de la pvariable en la cual se va a guardar  el numero de seccion en la paginacion del controlador
	 * @var string
	 */
	protected $namepages;



	/**
     * Inicializa las variables principales del controlador boletaevento .
     *
     * @return void.
     */
	public function init()
	{
		$this->mainModel = new Administracion_Model_DbTable_Boletaevento();
		$this->namefilter = "parametersfilterboletaevento";
		$this->route = "/administracion/boletaevento";
		$this->namepages ="pages_boletaevento";
		$this->namepageactual ="page_actual_boletaevento";
		$this->_view->route = $this->route;
		if(Session::getInstance()->get($this->namepages)){
			$this->pages = Session::getInstance()->get($this->namepages);
		} else {
			$this->pages = 20;
		}
		parent::init();
	}


	/**
     * Recibe la informacion y  muestra un listado de  boletaevento con sus respectivos filtros.
     *
     * @return void.
     */
	public function indexAction()
	{
		$title = "Administrar Boletería";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;
		$this->filters();
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$filters =(object)Session::getInstance()->get($this->namefilter);
        $this->_view->filters = $filters;
		$filters = $this->getFilter();
		$order = "boletaevento_id DESC";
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
		$this->_view->list_boletaevento_evento = $this->getBoletaeventoevento();
		$this->_view->list_inscripcionboletas = $this->getIncripcionevento();
		$this->_view->list_recargas = $this->getRecargas();
		$this->_view->list_user = $this->getUser();
	}

	/**
     * Genera la Informacion necesaria para editar o crear un  boletaevento  y muestra su formulario
     *
     * @return void.
     */
	public function manageAction()
	{
		$this->_view->route = $this->route;
		$this->_csrf_section = "manage_boletaevento_".date("YmdHis");
		$this->_csrf->generateCode($this->_csrf_section);
		$this->_view->csrf_section = $this->_csrf_section;
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$this->_view->list_boletaevento_evento = $this->getBoletaeventoevento();
		$id = $this->_getSanitizedParam("id");
		if ($id > 0) {
			$content = $this->mainModel->getById($id);
			if($content->boletaevento_id){
				$this->_view->content = $content;
				$this->_view->routeform = $this->route."/update";
				$title = "Actualizar Boletería";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}else{
				$this->_view->routeform = $this->route."/insert";
				$title = "Crear Boletería";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}
		} else {
			$this->_view->routeform = $this->route."/insert";
			$title = "Crear Boletería";
			$this->getLayout()->setTitle($title);
			$this->_view->titlesection = $title;
		}
	}

	/**
     * Inserta la informacion de un boletaevento  y redirecciona al listado de boletaevento.
     *
     * @return void.
     */
	public function insertAction(){
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {	
			$data = $this->getData();
			$id = $this->mainModel->insert($data);
			$this->mainModel->changeOrder($id,$id);
			$data['boletaevento_id']= $id;
			$data['log_log'] = print_r($data,true);
			$data['log_tipo'] = 'CREAR BOLETAEVENTO';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);
		}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe un identificador  y Actualiza la informacion de un boletaevento  y redirecciona al listado de boletaevento.
     *
     * @return void.
     */
	public function updateAction(){
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {
			$id = $this->_getSanitizedParam("id");
			$content = $this->mainModel->getById($id);
			if ($content->boletaevento_id) {
				$data = $this->getData();
					$this->mainModel->update($data,$id);
			}
			$data['boletaevento_id']=$id;
			$data['log_log'] = print_r($data,true);
			$data['log_tipo'] = 'EDITAR BOLETAEVENTO';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe un identificador  y elimina un boletaevento  y redirecciona al listado de boletaevento.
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
					$data['log_tipo'] = 'BORRAR BOLETAEVENTO';
					$logModel = new Administracion_Model_DbTable_Log();
					$logModel->insert($data); }
			}
		}
		header('Location: '.$this->route.''.'');
	}


	public function recargarAction(){
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_csrf_section] == $csrf ) {	
			$data = $this->getDataRecarga();
			$this->mainModel->insertRecarga($data);
		}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe la informacion del formulario y la retorna en forma de array para la edicion y creacion de Boletaevento.
     *
     * @return array con toda la informacion recibida del formulario.
     */
	private function getData()
	{
		$data = array();
		if($this->_getSanitizedParam("boletaevento_tipo") == '' ) {
			$data['boletaevento_tipo'] = '0';
		} else {
			$data['boletaevento_tipo'] = $this->_getSanitizedParam("boletaevento_tipo");
		}
		$data['boletaevento_detalle'] = $this->_getSanitizedParam("boletaevento_detalle");
		$data['boletaevento_cantidad'] = $this->_getSanitizedParam("boletaevento_cantidad");
		$data['boletaevento_precio'] = $this->_getSanitizedParam("boletaevento_precio");
		if($this->_getSanitizedParam("boletaevento_evento") == '' ) {
			$data['boletaevento_evento'] = '0';
		} else {
			$data['boletaevento_evento'] = $this->_getSanitizedParam("boletaevento_evento");
		}
		return $data;
	}

	private function getDataRecarga()
	{
		$data = array();
		$data['recarga_evento'] = $this->_getSanitizedParam("recarga_evento");
		$data['recarga_fecha'] = $this->_getSanitizedParam("recarga_fecha");
		$data['recarga_user'] = $this->_getSanitizedParam("recarga_user");
		$data['recarga_cantidad'] = $this->_getSanitizedParam("recarga_cantidad");
		
		return $data;
	}

	private function getUser()
	{
		$modelUser = new Core_Model_DbTable_User();
		$data = $modelUser->getList();
		$array = array();
		foreach ($data as $key => $value) {
			$array[$value->user_id] = $value->user_names . " ( " . $value->user_user . " ) ";
		}
		return $array;
	}

	private function getBoletaeventoevento()
	{
		$modelData = new Administracion_Model_DbTable_Dependboleteriaevento();
		$data = $modelData->getList();
		$array = array();
		foreach ($data as $key => $value) {
			$array[$value->boleteriaevento_id] = $value->boleteriaevento_nombre;
		}
		return $array;
	}

	private function getIncripcionevento()
	{
		$modelData = new Administracion_Model_DbTable_Inscripcionesboleteria();
		$data = $modelData->getList("","");

		$array = [];

		foreach ($data as $value) {

			$tipo = $value->inscripcionboleteria_tipoboleta;

			// Si no existe el array de esa boleta, lo creamos
			if (!isset($array[$tipo])) {
				$array[$tipo] = [];
			}

			// Agregar compra al arreglo de esa boleta
			$array[$tipo][] = $value;
		}

		return $array;
	}


	private function getRecargas()
	{
		$data = $this->mainModel->verRecarga();
		$array = array();
		foreach ($data as $key => $value) {
			$array[] = $value;
		}
		return $array;
	}

	/**
     * Genera la consulta con los filtros de este controlador.
     *
     * @return array cadena con los filtros que se van a asignar a la base de datos
     */
    protected function getFilter()
    {
    	$filtros = " 1 = 1 ";
        if (Session::getInstance()->get($this->namefilter)!="") {
            $filters =(object)Session::getInstance()->get($this->namefilter);
            if ($filters->boletaevento_tipo != '') {
                $filtros = $filtros." AND boletaevento_tipo LIKE '%".$filters->boletaevento_tipo."%'";
            }
            if ($filters->boletaevento_cantidad != '') {
                $filtros = $filtros." AND boletaevento_cantidad LIKE '%".$filters->boletaevento_cantidad."%'";
            }
            if ($filters->boletaevento_precio != '') {
                $filtros = $filtros." AND boletaevento_precio LIKE '%".$filters->boletaevento_precio."%'";
            }
            if ($filters->boletaevento_evento != '') {
                $filtros = $filtros." AND boletaevento_evento LIKE '%".$filters->boletaevento_evento."%'";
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
					$parramsfilter['boletaevento_tipo'] =  $this->_getSanitizedParam("boletaevento_tipo");
					$parramsfilter['boletaevento_cantidad'] =  $this->_getSanitizedParam("boletaevento_cantidad");
					$parramsfilter['boletaevento_precio'] =  $this->_getSanitizedParam("boletaevento_precio");
					$parramsfilter['boletaevento_evento'] =  $this->_getSanitizedParam("boletaevento_evento");Session::getInstance()->set($this->namefilter, $parramsfilter);
        }
        if ($this->_getSanitizedParam("cleanfilter") == 1) {
            Session::getInstance()->set($this->namefilter, '');
            Session::getInstance()->set($this->namepageactual,1);
        }
    }
}