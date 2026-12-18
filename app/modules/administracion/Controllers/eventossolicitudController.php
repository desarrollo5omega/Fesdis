<?php

/**
*
*/
class Administracion_eventossolicitudController extends Administracion_mainController
{
	public $botonpanel = 42;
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
	protected $_csrf_section = "administracion_eventossolicitud";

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
		$this->mainModel = new Administracion_Model_DbTable_Eventosregistro();
		$this->namefilter = "parametersfiltereventossolicitud";
		$this->route = "/administracion/eventossolicitud";
		$this->namepages ="pages_eventossolicitud";
		$this->namepageactual ="page_actual_eventossolicitud";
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
		$title = "Eventos";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;
		$this->filters();
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$filters =(object)Session::getInstance()->get($this->namefilter);
        $this->_view->filters = $filters;
		$filters = $this->getFilter();
		$order = " eventos_registro_id DESC";
		// echo $filters;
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
		$this->_view->lista_estados = $this->getEstados();
        $this->_view->lista_eventos = $this->getEventos();
		$this->_view->lista_invitados = $this->getInvitados();
        
	}

	public function manageAction()
	{
		$this->_view->route = $this->route;
		$this->_csrf_section = "manage_eventos_".date("YmdHis");
		$this->_csrf->generateCode($this->_csrf_section);
		$this->_view->csrf_section = $this->_csrf_section;
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$this->_view->lista_estado = $this->getEstados();
		$id = $this->_getSanitizedParam("id");
		if ($id > 0) {
			$content = $this->mainModel->getById($id);
			if($content->eventos_id){
				$this->_view->content = $content;
				$this->_view->routeform = $this->route."/update";
				$title = "Editar Evento";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}else{
				$this->_view->routeform = $this->route."/insert";
				$title = "Crear Evento";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}
		} else {
			$this->_view->routeform = $this->route."/insert";
			$title = "Crear Evento";
			$this->getLayout()->setTitle($title);
			$this->_view->titlesection = $title;
		}
	}

	public function insertAction(){
		$this->setLayout('blanco');
		
		$uploadDocument = new Core_Model_Upload_Document();
		
		$csrf = $this->_getSanitizedParam("csrf"); 
		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {	
			$data = $this->getData(); 
			
			if ($_FILES['eventos_img']['name'] != '') {
				$data['eventos_img'] = $uploadDocument->upload("eventos_img");
			}

			$this->mainModel->insert($data);
			header("Location: /administracion/eventos/resultado");
		}
    }
	
	public function deleteAction()
	{
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_csrf_section] == $csrf ) {
			$id =  $this->_getSanitizedParam("id");
			if (isset($id) && $id > 0) {
				$content = $this->mainModel->getById($id);
				if (isset($content)) {
					$this->mainModel->deleteRegister($id);
					$data = (array)$content;
					$data['log_log'] = print_r($data,true);
					$data['log_tipo'] = 'BORRAR EVENTO';
					$logModel = new Administracion_Model_DbTable_Log();
					$logModel->insert($data);
				}
			}
		}
		header('Location: '.$this->route.''.'');
	}

	public function resultadoAction(){
		$title = "Evento creado";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;
    }

	public function getData() {
		$data = array();
		$data["eventos_nombre"] = $this->_getSanitizedParam("eventos_nombre");
		$data["eventos_descripcion"] = $this->_getSanitizedParam("eventos_descripcion");
		$data["eventos_inicio"] = $this->_getSanitizedParam("eventos_inicio");
		$data["eventos_final"] = $this->_getSanitizedParam("eventos_final");
		$data["eventos_arranca"] = $this->_getSanitizedParam("eventos_arranca");
		$data["eventos_termina"] = $this->_getSanitizedParam("eventos_termina");
		$data["eventos_precio"] = $this->_getSanitizedParam("eventos_precio");
		$data["eventos_invitados"] = $this->_getSanitizedParam("eventos_invitados");
		
		
	
		return $data;
	}

	public function getEstados() {

		$array = array();
		$array["1"] = "En Espera";
		$array["2"] = "Aprobado";
        $array["3"] = "Negado";
		
		return $array;

	}

    public function getEventos() {

		$eventosModel = new Administracion_Model_DbTable_Eventos();
		$lista = $eventosModel->getList("","");

        $array = array();
        foreach ($lista as $valor) {
            $array[$valor->eventos_id] = $valor;
        }
		
		return $array;

	}

	public function getInvitados() {

		$invitadosModel = new Administracion_Model_DbTable_Eventosinvitados();
		$lista = $invitadosModel->getList("","");

        $array = array();
        foreach ($lista as $valor) {
            $array[] = $valor;
        }
		
		return $array;

	}


	protected function getFilter()
    {
    	$filtros = " 1 = 1 ";
        if (Session::getInstance()->get($this->namefilter)!="") {
            $filters =(object)Session::getInstance()->get($this->namefilter);
            if ($filters->eventos_nombre != '') {
                $filtros = $filtros." AND eventos_nombre LIKE '%".$filters->eventos_nombre."%'";
            }
            if ($filters->eventos_estado != '') {
                $filtros = $filtros." AND eventos_estado LIKE '%".$filters->eventos_estado."%'";
            }
			if ($filters->eventos_registro_evento != '') {
                $filtros = $filtros." AND eventos_registro_evento LIKE '%".$filters->eventos_registro_evento."%'";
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
			$parramsfilter['eventos_nombre'] =  $this->_getSanitizedParam("eventos_nombre");
			$parramsfilter['eventos_estado'] =  $this->_getSanitizedParam("eventos_estado");
			$parramsfilter['eventos_registro_evento'] =  $this->_getSanitizedParam("eventos_registro_evento");
			
			Session::getInstance()->set($this->namefilter, $parramsfilter);
        }
        if ($this->_getSanitizedParam("cleanfilter") == 1) {
            Session::getInstance()->set($this->namefilter, '');
            Session::getInstance()->set($this->namepageactual,1);
        }
    }
	
	public function exportarAction()
	{
		
		$eventosRegistroModel = new Administracion_Model_DbTable_Eventosregistro();
		$eventosInvitadosModel = new Administracion_Model_DbTable_Eventosinvitados();
		$eventoModel = new Administracion_Model_DbTable_Eventos();
		
		$filters = $this->getFilter();
		$order = " eventos_registro_id DESC";

		$list = $eventosRegistroModel->getList($filters,"");
		$eventos = $eventoModel->getList("","");
		$invitados = $eventosInvitadosModel->getList("","");
		$invitadosMax = $eventosInvitadosModel->getListMax();
		
		$eventos_arreglo = array();
		foreach ($eventos as $valor) {
			$eventos_arreglo[$valor->eventos_id] = $valor->eventos_nombre;
		}

		$this->_view->info = $list;
		$this->_view->invitados = $invitados;
		$this->_view->eventos = $eventos_arreglo;
		$this->_view->maximo = $invitadosMax[0]->total_invitados;

		$this->setLayout('blanco');

		$hoy = date("YmdHis");

		$excel = $this->_getSanitizedParam("excel");

		if ($excel == 1) {
			header("Content-Type:   application/vnd.ms-excel; charset=utf-8");

			header("Content-type:   application/x-msexcel; charset=utf-8");

			header("Content-Disposition: attachment; filename=eventos" . $hoy . ".xls");
		}
	}

}