<?php
/**
* Controlador de Ahorros que permite la  creacion, edicion  y eliminacion de los Ahorros del Sistema
*/
class Administracion_ahorrosconfigController extends Administracion_mainController
{
	public $botonpanel = 37;
	/**
	 * $mainModel  instancia del modelo de  base de datos Usuarios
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
	protected $_csrf_section = "administracion_ahorrosconfig";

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
		$this->mainModel = new Administracion_Model_DbTable_Ahorrosconfig();
		$this->namefilter = "parametersfilterahorrosconfig";
		$this->route = "/administracion/ahorrosconfig";
		$this->namepages ="pages_ahorrosconfig";
		$this->namepageactual ="page_actual_ahorrosconfig";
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
		$title = "Configuración de Ahorros";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;
		$this->filters();
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$filters =(object)Session::getInstance()->get($this->namefilter);
        $this->_view->filters = $filters;
		$filters = $this->getFilter();
		$order = " ahorrostipo_id DESC";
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
        $this->_view->lista_estado = $this->getEstado();
	}

	/**
     * Genera la Informacion necesaria para editar o crear un  Ahorros  y muestra su formulario
     *
     * @return void.
     */
	public function manageAction()
	{
		$this->_view->route = $this->route;
		$this->_csrf_section = "manage_ahorrosconfig_".date("YmdHis");
		$this->_csrf->generateCode($this->_csrf_section);
		$this->_view->csrf_section = $this->_csrf_section;
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
        $this->_view->lista_estado = $this->getEstado();
		$id = $this->_getSanitizedParam("id");
		if ($id > 0) {
			$content = $this->mainModel->getById($id);
			if($content->ahorrostipo_id){
				$this->_view->content = $content;
				$this->_view->routeform = $this->route."/update";
				$title = "Modificar Tipo de Ahorro";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}else{
				$this->_view->routeform = $this->route."/insert";
				$title = "Crear Tipo de Ahorro";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}
		} else {
			$this->_view->routeform = $this->route."/insert";
			$title = "Crear Tipo de Ahorro";
			$this->getLayout()->setTitle($title);
			$this->_view->titlesection = $title;
		}
	}

    public function insertAction(){
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {	
			$data = $this->getData();
			$id = $this->mainModel->insert($data);
		}

		header('Location: '.$this->route.''.'');
	}

	public function updateAction(){
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {
			$id = $this->_getSanitizedParam("id");
			$content = $this->mainModel->getById($id);
			if ($content->ahorrostipo_id) {
				$data = $this->getData();
				$this->mainModel->update($data,$id);
			}
		}
		header('Location: '.$this->route.''.'');
	}

    public function getEstado() {
        
        $array = array();
		$array["1"] = "Activo";
		$array["2"] = "Inactivo";
		
		return $array;
    }

    public function getData() {

        $data = array();
        $data['ahorrostipo_nombre'] = $this->_getSanitizedParam("ahorrostipo_nombre");
        $data['ahorrostipo_interes'] = $this->_getSanitizedParam("ahorrostipo_interes");
        $data['ahorrostipo_tipovalor'] = $this->_getSanitizedParam("ahorrostipo_tipovalor");
        $data['ahorrostipo_porcentaje'] = $this->_getSanitizedParam("ahorrostipo_porcentaje");
        $data['ahorrostipo_minimo'] = $this->_getSanitizedParam("ahorrostipo_minimo");
        $data['ahorrostipo_descripcion'] = $this->_getSanitizedParamHtml("ahorrostipo_descripcion");
		$data['ahorrostipo_duracion'] = $this->_getSanitizedParamHtml("ahorrostipo_duracion");
        $data['ahorrostipo_estado'] = $this->_getSanitizedParamHtml("ahorrostipo_estado");

        return $data;
    }   
	
    protected function getFilter()
    {
    	$filtros = " 1 = 1 ";

        if (Session::getInstance()->get($this->namefilter)!="") {
            $filters =(object)Session::getInstance()->get($this->namefilter);
            if ($filters->ahorrostipo_nombre != '') {
                $filtros = $filtros." AND ahorrostipo_nombre ='".$filters->ahorrostipo_nombre."'";
            }
            if ($filters->ahorrostipo_estado != '') {
                $filtros = $filtros." AND ahorrostipo_estado LIKE '%".$filters->ahorrostipo_estado."%'";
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
			$parramsfilter['ahorrostipo_nombre'] =  $this->_getSanitizedParam("ahorrostipo_nombre");
			$parramsfilter['ahorrostipo_estado'] =  $this->_getSanitizedParam("ahorrostipo_estado");
			Session::getInstance()->set($this->namefilter, $parramsfilter);
        }
        if ($this->_getSanitizedParam("cleanfilter") == 1) {
            Session::getInstance()->set($this->namefilter, '');
            Session::getInstance()->set($this->namepageactual,1);
        }
    }
}