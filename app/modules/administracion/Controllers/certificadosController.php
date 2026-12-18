<?php
/**
* Controlador de Ahorros que permite la  creacion, edicion  y eliminacion de los Ahorros del Sistema
*/
class Administracion_certificadosController extends Administracion_mainController
{
	public $botonpanel = 39;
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
	protected $_csrf_section = "administracion_certificados";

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
		$this->mainModel = new Administracion_Model_DbTable_Certificadoslog();
		$this->namefilter = "parametersfiltercertificados";
		$this->route = "/administracion/certificados";
		$this->namepages ="pages_certificados";
		$this->namepageactual ="page_actual_certificados";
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
		$title = "Certificados Log";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;
		$this->filters();
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$filters =(object)Session::getInstance()->get($this->namefilter);
        $this->_view->filters = $filters;
		$filters = $this->getFilter();
		$order = " certificadoslog_id DESC";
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
        $this->_view->usuarios = $this->getUser();
        $this->_view->certificados = $this->getCertificados();
        
	}

    public function consultarAction() {

        header('Content-Type:application/json');
		$this->setLayout('blanco');

        $mes = $this->_getSanitizedParam("mes");
        $user = $this->_getSanitizedParam("user");
        $tipo = $this->_getSanitizedParam("tipo");
        if(!$mes) {
            $mes = date("m");
        }

        $lista_nombres = $this->getCertificados();
        
        if ($user) {
            $complemento = " AND certificadoslog_user = '".$user."' ";
        }
    

        $log = new Administracion_Model_DbTable_Certificadoslog();
        $array = array();

        $af = $log->getList(" certificadoslog_fecha LIKE '".$mes."%' AND certificadoslog_certificado = '1' $complemento ","");
        $ah = $log->getList(" certificadoslog_fecha LIKE '".$mes."%' AND certificadoslog_certificado = '2' $complemento ","");
        $cr = $log->getList(" certificadoslog_fecha LIKE '".$mes."%' AND certificadoslog_certificado = '3' $complemento ","");

        if ($tipo == 1) {

            $total_af = count($af);
            $array[]["nombre"] = $lista_nombres["1"];
            $array[]["valor"] = $total_af;

        } elseif ($tipo == 2) {

            $total_ah = count($ah);
            $array[]["nombre"] = $lista_nombres["2"];
            $array[]["valor"] = $total_ah;

        } elseif ($tipo == 3) {

            $total_cr = count($cr);
            $array[]["nombre"] = $lista_nombres["3"];
            $array[]["valor"] = $total_cr;  
            
        } else {
            
            $total_af = count($af);
            $total_ah = count($ah);
            $total_cr = count($cr);

            $array[]["nombre"] = $lista_nombres["1"];
            $array[]["nombre"] = $lista_nombres["2"];
            $array[]["nombre"] = $lista_nombres["3"];
            $array[]["valor"] = $total_af;
            $array[]["valor"] = $total_ah;
            $array[]["valor"] = $total_cr; 
        }


        $respuesta["arreglo"] = $array;
		echo json_encode($respuesta);
    }

    public function getUser() {
        
        $tipos = new Administracion_Model_DbTable_Usuario();
        $lista = $tipos->getList("","");
        $array = array();   

        foreach ($lista as $value) {
            $array[$value->user_id] = $value;
        }

        return $array;
    }

    public function getCertificados() {

        $array = array();
        $array["1"] = "Certificado de afiliación";
        $array["2"] = "Certificado de ahorros";
        $array["3"] = "Certificado de cartera";

        return $array;
    }
	
    protected function getFilter()
    {
    	$filtros = " 1 = 1 ";

        if (Session::getInstance()->get($this->namefilter)!="") {
            $filters =(object)Session::getInstance()->get($this->namefilter);
            if ($filters->certificadoslog_user != '') {
                $filtros = $filtros." AND certificadoslog_user ='".$filters->certificadoslog_user."'";
            }
            if ($filters->certificadoslog_certificado != '') {
                $filtros = $filtros." AND certificadoslog_certificado LIKE '%".$filters->certificadoslog_certificado."%'";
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
			$parramsfilter['certificadoslog_user'] =  $this->_getSanitizedParam("certificadoslog_user");
			$parramsfilter['certificadoslog_certificado'] =  $this->_getSanitizedParam("certificadoslog_certificado");
			Session::getInstance()->set($this->namefilter, $parramsfilter);
        }
        if ($this->_getSanitizedParam("cleanfilter") == 1) {
            Session::getInstance()->set($this->namefilter, '');
            Session::getInstance()->set($this->namepageactual,1);
        }
    }
}