<?php
/**
* Controlador de Comiteafiliacion que permite la  creacion, edicion  y eliminacion de los comite afiliacion del Sistema
*/
class Administracion_comiteafiliacionController extends Administracion_mainController
{
	/**
	 * $mainModel  instancia del modelo de  base de datos comite afiliacion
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
	protected $_csrf_section = "administracion_comiteafiliacion";

	/**
	 * $namepages nombre de la pvariable en la cual se va a guardar  el numero de seccion en la paginacion del controlador
	 * @var string
	 */
	protected $namepages;



	/**
     * Inicializa las variables principales del controlador comiteafiliacion .
     *
     * @return void.
     */
	public function init()
	{
		$this->mainModel = new Administracion_Model_DbTable_Comiteafiliacion();
		$this->namefilter = "parametersfiltercomiteafiliacion";
		$this->route = "/administracion/comiteafiliacion";
		$this->namepages ="pages_comiteafiliacion";
		$this->namepageactual ="page_actual_comiteafiliacion";
		$this->_view->route = $this->route;
		if(Session::getInstance()->get($this->namepages)){
			$this->pages = Session::getInstance()->get($this->namepages);
		} else {
			$this->pages = 20;
		}
		parent::init();
	}


	/**
     * Recibe la informacion y  muestra un listado de  comite afiliacion con sus respectivos filtros.
     *
     * @return void.
     */
	public function indexAction()
	{
		$title = "Administración de comite afiliacion";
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
     * Genera la Informacion necesaria para editar o crear un  comite afiliacion  y muestra su formulario
     *
     * @return void.
     */
	public function manageAction()
	{
		$this->_view->route = $this->route;
		$this->_csrf_section = "manage_comiteafiliacion_".date("YmdHis");
		$this->_csrf->generateCode($this->_csrf_section);
		$this->_view->csrf_section = $this->_csrf_section;
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$id = $this->_getSanitizedParam("id");
		if ($id > 0) {
			$content = $this->mainModel->getById($id);
			if($content->id){
				$this->_view->content = $content;
				$this->_view->routeform = $this->route."/update";
				$title = "Actualizar comite afiliacion";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}else{
				$this->_view->routeform = $this->route."/insert";
				$title = "Crear comite afiliacion";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}
		} else {
			$this->_view->routeform = $this->route."/insert";
			$title = "Crear comite afiliacion";
			$this->getLayout()->setTitle($title);
			$this->_view->titlesection = $title;
		}
	}

	/**
     * Inserta la informacion de un comite afiliacion  y redirecciona al listado de comite afiliacion.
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
			$data['log_tipo'] = 'CREAR COMITE AFILIACION';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);
		}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe un identificador  y Actualiza la informacion de un comite afiliacion  y redirecciona al listado de comite afiliacion.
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
			$data['log_tipo'] = 'EDITAR COMITE AFILIACION';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe un identificador  y elimina un comite afiliacion  y redirecciona al listado de comite afiliacion.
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
					$data['log_tipo'] = 'BORRAR COMITE AFILIACION';
					$logModel = new Administracion_Model_DbTable_Log();
					$logModel->insert($data); }
			}
		}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe la informacion del formulario y la retorna en forma de array para la edicion y creacion de Comiteafiliacion.
     *
     * @return array con toda la informacion recibida del formulario.
     */
	private function getData()
	{
		$data = array();
		$data['id_afiliacion'] = $this->_getSanitizedParam("id_afiliacion");
		$data['id_firma'] = $this->_getSanitizedParam("id_firma");
		if($this->_getSanitizedParam("comite_aprobacion") == '' ) {
			$data['comite_aprobacion'] = '0';
		} else {
			$data['comite_aprobacion'] = $this->_getSanitizedParam("comite_aprobacion");
		}
		$data['comite_observacion'] = $this->_getSanitizedParam("comite_observacion");
		$data['comite_user_id'] = $this->_getSanitizedParam("comite_user_id");
		$data['comite_fecha'] = $this->_getSanitizedParam("comite_fecha");
		$data['comite_tipo'] = $this->_getSanitizedParam("comite_tipo");
		$data['comite_firma'] = $this->_getSanitizedParam("comite_firma");
		$data['font'] = $this->_getSanitizedParam("font");
		$data['numero_consulta'] = $this->_getSanitizedParam("numero_consulta");
		$data['codigo_asociado'] = $this->_getSanitizedParam("codigo_asociado");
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
            if ($filters->id_afiliacion != '') {
                $filtros = $filtros." AND id_afiliacion LIKE '%".$filters->id_afiliacion."%'";
            }
            if ($filters->id_firma != '') {
                $filtros = $filtros." AND id_firma LIKE '%".$filters->id_firma."%'";
            }
            if ($filters->comite_aprobacion != '') {
                $filtros = $filtros." AND comite_aprobacion LIKE '%".$filters->comite_aprobacion."%'";
            }
            if ($filters->comite_observacion != '') {
                $filtros = $filtros." AND comite_observacion LIKE '%".$filters->comite_observacion."%'";
            }
            if ($filters->comite_user_id != '') {
                $filtros = $filtros." AND comite_user_id LIKE '%".$filters->comite_user_id."%'";
            }
            if ($filters->comite_fecha != '') {
                $filtros = $filtros." AND comite_fecha LIKE '%".$filters->comite_fecha."%'";
            }
            if ($filters->comite_tipo != '') {
                $filtros = $filtros." AND comite_tipo LIKE '%".$filters->comite_tipo."%'";
            }
            if ($filters->comite_firma != '') {
                $filtros = $filtros." AND comite_firma LIKE '%".$filters->comite_firma."%'";
            }
            if ($filters->font != '') {
                $filtros = $filtros." AND font LIKE '%".$filters->font."%'";
            }
            if ($filters->numero_consulta != '') {
                $filtros = $filtros." AND numero_consulta LIKE '%".$filters->numero_consulta."%'";
            }
            if ($filters->codigo_asociado != '') {
                $filtros = $filtros." AND codigo_asociado LIKE '%".$filters->codigo_asociado."%'";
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
					$parramsfilter['id_afiliacion'] =  $this->_getSanitizedParam("id_afiliacion");
					$parramsfilter['id_firma'] =  $this->_getSanitizedParam("id_firma");
					$parramsfilter['comite_aprobacion'] =  $this->_getSanitizedParam("comite_aprobacion");
					$parramsfilter['comite_observacion'] =  $this->_getSanitizedParam("comite_observacion");
					$parramsfilter['comite_user_id'] =  $this->_getSanitizedParam("comite_user_id");
					$parramsfilter['comite_fecha'] =  $this->_getSanitizedParam("comite_fecha");
					$parramsfilter['comite_tipo'] =  $this->_getSanitizedParam("comite_tipo");
					$parramsfilter['comite_firma'] =  $this->_getSanitizedParam("comite_firma");
					$parramsfilter['font'] =  $this->_getSanitizedParam("font");
					$parramsfilter['numero_consulta'] =  $this->_getSanitizedParam("numero_consulta");
					$parramsfilter['codigo_asociado'] =  $this->_getSanitizedParam("codigo_asociado");Session::getInstance()->set($this->namefilter, $parramsfilter);
        }
        if ($this->_getSanitizedParam("cleanfilter") == 1) {
            Session::getInstance()->set($this->namefilter, '');
            Session::getInstance()->set($this->namepageactual,1);
        }
    }
}