<?php

/**
*
*/
class Administracion_clientesController extends Administracion_mainController
{
	public $botonpanel = 46;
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
	protected $_csrf_section = "administracion_clientes";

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
		$this->mainModel = new Administracion_Model_DbTable_Cliente();
		$this->namefilter = "parametersfilterclientes";
		$this->route = "/administracion/clientes";
		$this->namepages ="pages_clientes";
		$this->namepageactual ="page_actual_clientes";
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
		$title = "Solicitudes de Ingreso";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;
		$this->filters();
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$filters =(object)Session::getInstance()->get($this->namefilter);
        $this->_view->filters = $filters;
		$filters = $this->getFilter();
		$order = " cliente_id DESC";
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
	
	public function manageAction()
	{
		$this->_view->route = $this->route;
		$this->_csrf_section = "manage_cliente_".date("YmdHis");
		$this->_csrf->generateCode($this->_csrf_section);
		$this->_view->csrf_section = $this->_csrf_section;
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$id = $this->_getSanitizedParam("id");
		if ($id > 0) {
			$content = $this->mainModel->getById($id);
			$servicios = $this->mainModel->getListServicios(" cliente_servicios_cliente = '".$content->cliente_id."' ","");
			$referencias = $this->mainModel->getListReferencia(" cliente_referencia_cliente = '".$content->cliente_id."' ","");
			if($content->cliente_id){
				$this->_view->content = $content;
				$this->_view->servicios = $servicios;
				$this->_view->referencias = $referencias;
				$this->_view->routeform = $this->route."/update";
				$title = "Validar Proveedor";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}else{
				$this->_view->routeform = $this->route."/insert";
				$title = "Crear Proveedor";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}
		} else {
			$this->_view->routeform = $this->route."/insert";
			$title = "Crear Proveedor";
			$this->getLayout()->setTitle($title);
			$this->_view->titlesection = $title;
		}
		
		$departamentosModel = new Administracion_Model_DbTable_Departamentos();
        $this->_view->departamentos = $departamentosModel->getList("", "Description ASC");
        $ciudadModel = new Administracion_Model_DbTable_Ciudades();
        $this->_view->ciudades = $ciudadModel->getList("Municipio!=''", " Municipio ASC ");
        $userModel = new Administracion_Model_DbTable_Usuario();
		$this->_view->entrevistadores = $userModel->getList("user_level='3' AND user_state = '1' "," user_names ASC");
	}
	
	public function validarAction(){
		
        $this->setLayout('blanco');

		$csrf = $this->_getSanitizedParam("csrf");
		$validar = $this->_getSanitizedParam("validar");
		$clientes_id = $this->_getSanitizedParam("clientes_id");
		$cliente_observaciones = $this->_getSanitizedParam("cliente_observaciones");
		$cliente_verifica = $this->_getSanitizedParam("cliente_verifica");
		$cliente_aprueba = $this->_getSanitizedParam("cliente_aprueba");

		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {
		    
		    $numero = str_pad($clientes_id, 6, "0", STR_PAD_LEFT);
		    
		    if ($validar == 1) {

    		    $cliente_verifica_empresa = $_POST["cliente_verifica_empresa"];
                $cliente_verifica_conforme = $_POST["cliente_verifica_conforme"];
                $cliente_verifica_info = $_POST["cliente_verifica_info"];
                $data_referencia = array();
                for ($i = 0; $i < count($cliente_verifica_empresa); $i++) {
                    $data_referencia["cliente_verifica_cliente"] = $clientes_id;
                    $data_referencia["cliente_verifica_empresa"] = $cliente_verifica_empresa[$i];
                    $data_referencia["cliente_verifica_conforme"] = $cliente_verifica_conforme[$i];
                    $data_referencia["cliente_verifica_info"] = $cliente_verifica_info[$i];
                    $this->mainModel->insert_verifica($data_referencia);
                }
                
                $this->mainModel->editField($clientes_id, "cliente_observaciones", $cliente_observaciones);
                $this->mainModel->editField($clientes_id, "cliente_estado", "1");
                
                $contenido = 'La solicitud No.'.$numero.', de Registro de Proveedores y Contratistas se encuentra en estado <b> APROBADO </b>';
                
		    } elseif ($validar == 2) {
		        $this->mainModel->editField($clientes_id, "cliente_observaciones", $cliente_observaciones);
                $this->mainModel->editField($clientes_id, "cliente_estado", "2");
                
                $contenido = 'La solicitud No.'.$numero.', de Registro de Proveedores y Contratistas se encuentra en estado <b> NEGADO </b>';
		    } elseif ($validar == 3) {
		        $this->mainModel->editField($clientes_id, "cliente_observaciones", $cliente_observaciones);
                $this->mainModel->editField($clientes_id, "cliente_estado", "3");
                
                $contenido = 'La solicitud No.'.$numero.', de Registro de Proveedores y Contratistas se encuentra en estado <b> ANULADO </b>';
		    }
            
            $this->mainModel->editField($clientes_id, "cliente_verifica", $cliente_verifica);
            $this->mainModel->editField($clientes_id, "cliente_aprueba", $cliente_aprueba);
            
            
            $asunto = "Solicitud Registro de Proveedores y Contratistas No.".$numero;
            
            $userPermisos = new Administracion_Model_DbTable_Modulos();
            $userModel = new Administracion_Model_DbTable_Usuario();
			$listarUser = $userPermisos->getListPermisos(" user_mod_mod = '46' ","");
			$correos = "";
			foreach ($listarUser as $encargado) {
			    $id_usuarios = $encargado->user_mod_user;
			    $infoUser = $userModel->getById($id_usuarios);
				$correos .= $infoUser->user_email.",";
			}
            
            $dataAf = new stdClass();
        	$dataAf->asunto = $asunto;
        	$dataAf->content = $contenido;
        	$dataAf->correo = $correos;
        	
        	$sendingemail = new Core_Model_Sendingemail($this->_view);
    	    $sendingemail->notificaCliente($dataAf);
    	    
    	    header('Location: '.$this->route.'/resultado');
                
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
				}
			}
		}
		header('Location: '.$this->route.''.'');
	}
	
	public function resultadoAction(){
		$title = "Validación creada";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;
    }


	protected function getFilter()
    {
    	$filtros = " cliente_estado IS NULL ";
        if (Session::getInstance()->get($this->namefilter)!="") {
            $filters =(object)Session::getInstance()->get($this->namefilter);
            if ($filters->cliente_nombre != '') {
                $filtros = $filtros." AND cliente_nombre LIKE '%".$filters->cliente_nombre."%'";
            }
            if ($filters->cliente_ingreso != '') {
                $filtros = $filtros." AND cliente_ingreso LIKE '%".$filters->cliente_ingreso."%'";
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
			$parramsfilter['cliente_nombre'] =  $this->_getSanitizedParam("cliente_nombre");
			$parramsfilter['cliente_ingreso'] =  $this->_getSanitizedParam("cliente_ingreso");
			Session::getInstance()->set($this->namefilter, $parramsfilter);
        }
        if ($this->_getSanitizedParam("cleanfilter") == 1) {
            Session::getInstance()->set($this->namefilter, '');
            Session::getInstance()->set($this->namepageactual,1);
        }
    }

}