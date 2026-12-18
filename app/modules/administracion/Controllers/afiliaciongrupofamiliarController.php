<?php
/**
* Controlador de Afiliaciongrupofamiliar que permite la  creacion, edicion  y eliminacion de los afiliaciones Grupo familia del Sistema
*/
class Administracion_afiliaciongrupofamiliarController extends Administracion_mainController
{
	/**
	 * $mainModel  instancia del modelo de  base de datos afiliaciones Grupo familia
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
	protected $_csrf_section = "administracion_afiliaciongrupofamiliar";

	/**
	 * $namepages nombre de la pvariable en la cual se va a guardar  el numero de seccion en la paginacion del controlador
	 * @var string
	 */
	protected $namepages;



	/**
     * Inicializa las variables principales del controlador afiliaciongrupofamiliar .
     *
     * @return void.
     */
	public function init()
	{
		$this->mainModel = new Administracion_Model_DbTable_Afiliaciongrupofamiliar();
		$this->namefilter = "parametersfilterafiliaciongrupofamiliar";
		$this->route = "/administracion/afiliaciongrupofamiliar";
		$this->namepages ="pages_afiliaciongrupofamiliar";
		$this->namepageactual ="page_actual_afiliaciongrupofamiliar";
		$this->_view->route = $this->route;
		if(Session::getInstance()->get($this->namepages)){
			$this->pages = Session::getInstance()->get($this->namepages);
		} else {
			$this->pages = 20;
		}
		parent::init();
	}


	/**
     * Recibe la informacion y  muestra un listado de  afiliaciones Grupo familia con sus respectivos filtros.
     *
     * @return void.
     */
	public function indexAction()
	{
		$title = "Administración de afiliaciones Grupo familia";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;
		$this->filters();
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$filters =(object)Session::getInstance()->get($this->namefilter);
        $this->_view->filters = $filters;
		$filters = $this->getFilter();
		$order = "";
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
     * Genera la Informacion necesaria para editar o crear un  afiliacion Grupofamilia  y muestra su formulario
     *
     * @return void.
     */
	public function manageAction()
	{
		$this->_view->route = $this->route;
		$this->_csrf_section = "manage_afiliaciongrupofamiliar_".date("YmdHis");
		$this->_csrf->generateCode($this->_csrf_section);
		$this->_view->csrf_section = $this->_csrf_section;
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$id = $this->_getSanitizedParam("id");
		if ($id > 0) {
			$content = $this->mainModel->getById($id);
			if($content->id){
				$this->_view->content = $content;
				$this->_view->routeform = $this->route."/update";
				$title = "Actualizar afiliacion Grupofamilia";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}else{
				$this->_view->routeform = $this->route."/insert";
				$title = "Crear afiliacion Grupofamilia";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}
		} else {
			$this->_view->routeform = $this->route."/insert";
			$title = "Crear afiliacion Grupofamilia";
			$this->getLayout()->setTitle($title);
			$this->_view->titlesection = $title;
		}
	}

	/**
     * Inserta la informacion de un afiliacion Grupofamilia  y redirecciona al listado de afiliaciones Grupo familia.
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
			$data['log_tipo'] = 'CREAR AFILIACION GRUPOFAMILIA';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);
		}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe un identificador  y Actualiza la informacion de un afiliacion Grupofamilia  y redirecciona al listado de afiliaciones Grupo familia.
     *
     * @return void.
     */
	public function updateAction(){
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {
			$id = $this->_getSanitizedParam("id");
			$content = $this->mainModel->getById($id);
			if ($content->id) {
				$data = $this->getData();
					$this->mainModel->update($data,$id);
			}
			$data['id']=$id;
			$data['log_log'] = print_r($data,true);
			$data['log_tipo'] = 'EDITAR AFILIACION GRUPOFAMILIA';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe un identificador  y elimina un afiliacion Grupofamilia  y redirecciona al listado de afiliaciones Grupo familia.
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
					$data['log_tipo'] = 'BORRAR AFILIACION GRUPOFAMILIA';
					$logModel = new Administracion_Model_DbTable_Log();
					$logModel->insert($data); }
			}
		}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe la informacion del formulario y la retorna en forma de array para la edicion y creacion de Afiliaciongrupofamiliar.
     *
     * @return array con toda la informacion recibida del formulario.
     */
	private function getData()
	{
		$data = array();
		if($this->_getSanitizedParam("afiliacion") == '' ) {
			$data['afiliacion'] = '0';
		} else {
			$data['afiliacion'] = $this->_getSanitizedParam("afiliacion");
		}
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
    	$filtros = " 1 = 1 ";
        if (Session::getInstance()->get($this->namefilter)!="") {
            $filters =(object)Session::getInstance()->get($this->namefilter);
            if ($filters->afiliacion != '') {
                $filtros = $filtros." AND afiliacion LIKE '%".$filters->afiliacion."%'";
            }
            if ($filters->nombres_familia != '') {
                $filtros = $filtros." AND nombres_familia LIKE '%".$filters->nombres_familia."%'";
            }
            if ($filters->apellidos_familia != '') {
                $filtros = $filtros." AND apellidos_familia LIKE '%".$filters->apellidos_familia."%'";
            }
            if ($filters->fecha_nacimiento_familia != '') {
                $filtros = $filtros." AND fecha_nacimiento_familia LIKE '%".$filters->fecha_nacimiento_familia."%'";
            }
            if ($filters->lugar_nacimiento_familia != '') {
                $filtros = $filtros." AND lugar_nacimiento_familia LIKE '%".$filters->lugar_nacimiento_familia."%'";
            }
            if ($filters->documento_familia != '') {
                $filtros = $filtros." AND documento_familia LIKE '%".$filters->documento_familia."%'";
            }
            if ($filters->tipo_identificacion_familia != '') {
                $filtros = $filtros." AND tipo_identificacion_familia LIKE '%".$filters->tipo_identificacion_familia."%'";
            }
            if ($filters->parentesco_familia != '') {
                $filtros = $filtros." AND parentesco_familia LIKE '%".$filters->parentesco_familia."%'";
            }
            if ($filters->devolucion_fallecimiento != '') {
                $filtros = $filtros." AND devolucion_fallecimiento LIKE '%".$filters->devolucion_fallecimiento."%'";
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
					$parramsfilter['afiliacion'] =  $this->_getSanitizedParam("afiliacion");
					$parramsfilter['nombres_familia'] =  $this->_getSanitizedParam("nombres_familia");
					$parramsfilter['apellidos_familia'] =  $this->_getSanitizedParam("apellidos_familia");
					$parramsfilter['fecha_nacimiento_familia'] =  $this->_getSanitizedParam("fecha_nacimiento_familia");
					$parramsfilter['lugar_nacimiento_familia'] =  $this->_getSanitizedParam("lugar_nacimiento_familia");
					$parramsfilter['documento_familia'] =  $this->_getSanitizedParam("documento_familia");
					$parramsfilter['tipo_identificacion_familia'] =  $this->_getSanitizedParam("tipo_identificacion_familia");
					$parramsfilter['parentesco_familia'] =  $this->_getSanitizedParam("parentesco_familia");
					$parramsfilter['devolucion_fallecimiento'] =  $this->_getSanitizedParam("devolucion_fallecimiento");Session::getInstance()->set($this->namefilter, $parramsfilter);
        }
        if ($this->_getSanitizedParam("cleanfilter") == 1) {
            Session::getInstance()->set($this->namefilter, '');
            Session::getInstance()->set($this->namepageactual,1);
        }
    }
}