<?php


class Administracion_auxiliosController extends Administracion_mainController
{
	/**
	 * $mainModel  instancia del modelo de  base de datos Auxilio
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
	protected $_csrf_section = "administracion_auxilios";

	/**
	 * $namepages nombre de la pvariable en la cual se va a guardar  el numero de seccion en la paginacion del controlador
	 * @var string
	 */
	protected $namepages;


	public $botonpanel = 30;



	/**
     * Inicializa las variables principales del controlador auxilios .
     *
     * @return void.
     */
	public function init()
	{
		$this->mainModel = new Administracion_Model_DbTable_Auxilios();
		$this->namefilter = "parametersfilterauxilios";
		$this->route = "/administracion/auxilios";
		$this->namepages ="pages_auxilios";
		$this->namepageactual ="page_actual_auxilios";
		$this->_view->route = $this->route;
		if(Session::getInstance()->get($this->namepages)){
			$this->pages = Session::getInstance()->get($this->namepages);
		} else {
			$this->pages = 20;
		}
		parent::init();
	}	

    public function indexAction(){
		$title = "Administrar Auxilio";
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
	}

	public function manageAction(){

		$this->_view->route = $this->route;
		$this->_csrf_section = "crear_auxilios_".date("YmdHis");
		$this->_csrf->generateCode($this->_csrf_section);
		$this->_view->csrf_section = $this->_csrf_section;
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];

        $id = $this->_getSanitizedParam("id");
		if ($id > 0) {
			$content = $this->mainModel->getById($id);
			if($content->auxilio_id){
				$this->_view->content = $content;
				$this->_view->routeform = $this->route."/update";
				$title = "Actualizar Auxilio";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}else{
				$this->_view->routeform = $this->route."/insert";
				$title = "Crear Auxilio";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}
		} else {
			$this->_view->routeform = $this->route."/insert";
			$title = "Crear Auxilio";
			$this->getLayout()->setTitle($title);
			$this->_view->titlesection = $title;
		}

        $this->_view->listaCampos = $this->getCampos($id);
	}

	public function insertAction() {

		$csrf = $this->_getSanitizedParam("csrf");

		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {

			$data = array();
			$data['auxilio_nombre'] = $this->_getSanitizedParam("auxilio_nombre");
			$data['auxilio_requisitos'] = $this->_getSanitizedParamHtml("auxilio_requisitos");
			$data['auxilio_plazo'] = $this->_getSanitizedParam("auxilio_plazo");
            $data['auxilio_observaciones'] = $this->_getSanitizedParam("auxilio_observaciones");
			$data['auxilio_fecha'] = date("Y-m-d H:i:s");

			$id_auxilio = $this->mainModel->insert($data);

			$campos = $_POST['auxilios_docs'];

			foreach ($campos as $value){
                if ($value) {
                    $data2 = array();
                    $data2['auxiliosdocs_auxilio_id'] = $id_auxilio;
                    $data2['auxiliosdocs_nombre'] = $value;
                    $this->mainModel->insertCampos($data2);
                }
			}
		}
		
		header('Location: /administracion/auxilios/');
	}


    public function updateAction() {

        $auxilio_id = $this->_getSanitizedParam("auxilio_id");

        // $this->mainModel->deleteRegister($auxilio_id);
        // $this->mainModel->deleteCampos($auxilio_id);

        $csrf = $this->_getSanitizedParam("csrf");

		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {

			$data = array();
			$data['auxilio_nombre'] = $this->_getSanitizedParam("auxilio_nombre");
			$data['auxilio_requisitos'] = $this->_getSanitizedParamHtml("auxilio_requisitos");
			$data['auxilio_plazo'] = $this->_getSanitizedParam("auxilio_plazo");
            $data['auxilio_observaciones'] = $this->_getSanitizedParam("auxilio_observaciones");
			$data['auxilio_fecha'] = date("Y-m-d H:i:s");

			$this->mainModel->update($data,$auxilio_id);
			$lista_campos = $this->getCampos($auxilio_id);

			$array_id_campos = array();
			foreach ($lista_campos as $valor_campos) {
				$array_id_campos[] = $valor_campos->auxiliosdocs_id;
			}

			$campos = $_POST['auxilios_docs'];
			$id_campos = $_POST['auxiliosdocs_id'];

			// Inserta campos nuevos
			for ($i = 0; $i < count($campos); $i++){
                if ($campos[$i]) {
					
					if (!in_array($id_campos[$i],$array_id_campos)) { // Si el ID no existe lo inserta OK
						
						$data2 = array();
						$data2['auxiliosdocs_auxilio_id'] = $auxilio_id;
						$data2['auxiliosdocs_nombre'] = $campos[$i];
						$this->mainModel->insertCampos($data2);

					} else { //Si el ID existe lo modifica OK
						
						$data2 = array();
						$data2['auxiliosdocs_nombre'] = $campos[$i];
						$this->mainModel->updateCampos($data2, $id_campos[$i]);
						
					}

                } 
				
			}
			
			for ($i = 0; $i < count($array_id_campos); $i++){
				if ($array_id_campos[$i] != $id_campos[$i]) { // IDS que no se devolvieron los elimna 
					$this->mainModel->deleteCampos($array_id_campos[$i]);
				}
			}


		}
		
		header('Location: /administracion/auxilios/');

    }
    
    /**
     * Recibe un identificador  y elimina un pqrs  y redirecciona al listado de pqrs.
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
					$this->mainModel->deleteRegister($id);
					$data = (array)$content;
					$data['log_log'] = print_r($data,true);
					$data['log_tipo'] = 'BORRAR AUXILIOS';
					$logModel = new Administracion_Model_DbTable_Log();
					$logModel->insert($data);
				}
			}
		}
		header('Location: '.$this->route.''.'');
	}


    public function getCampos($id) {
        $array = array();
        $lista_campos = $this->mainModel->getListCampos($id);
        foreach ($lista_campos as $value) {
            $array[] = $value;
        }
        return $array;
    }

    protected function getFilter()
    {
    	$filtros = " 1 = 1 ";
        if (Session::getInstance()->get($this->namefilter)!="") {
            $filters =(object)Session::getInstance()->get($this->namefilter);
            if ($filters->auxilio_nombre != '') {
                $filtros = $filtros." AND auxilio_nombre LIKE '%".$filters->auxilio_nombre."%'";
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
			$parramsfilter['auxilio_nombre'] =  $this->_getSanitizedParam("auxilio_nombre");
            Session::getInstance()->set($this->namefilter, $parramsfilter);
        }
        if ($this->_getSanitizedParam("cleanfilter") == 1) {
            Session::getInstance()->set($this->namefilter, '');
            Session::getInstance()->set($this->namepageactual,1);
        }
    }

}

?>