<?php
/**
* Controlador de Ahorros que permite la  creacion, edicion  y eliminacion de los Ahorros del Sistema
*/
class Administracion_ahorrosController extends Administracion_mainController
{
	public $botonpanel = 36;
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
	protected $_csrf_section = "administracion_ahorros";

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
		$this->mainModel = new Administracion_Model_DbTable_Ahorros();
		$this->namefilter = "parametersfilterahorros";
		$this->route = "/administracion/ahorros";
		$this->namepages ="pages_ahorros";
		$this->namepageactual ="page_actual_ahorros";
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
		$title = "Solicitudes de Ahorro";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;
		$this->filters();
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$filters =(object)Session::getInstance()->get($this->namefilter);
        $this->_view->filters = $filters;
		$filters = $this->getFilter();
		$order = " ahorros_id DESC";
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
		$this->_view->lista_tipo_solicitud = $this->getTipoSolicitud();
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
		$this->_csrf_section = "manage_ahorros_".date("YmdHis");
		$this->_csrf->generateCode($this->_csrf_section);
		$this->_view->csrf_section = $this->_csrf_section;
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$this->_view->lista_tipos = $this->getTipos();
		$this->_view->lista_tipo_solicitud = $this->getTipoSolicitud();
		$this->_view->lista_validacion = $this->getValidacion();
		$id = $this->_getSanitizedParam("id");
		if ($id > 0) {
			$content = $this->mainModel->getById($id);
			if($content->ahorros_id){
				$this->_view->content = $content;
				$this->_view->routeform = $this->route."/update";
				$title = "Validar Solicitud de Ahorro";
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

		$ciudadModel = new Administracion_Model_DbTable_Ciudad();
		$ahorrosfirmaModel = new Administracion_Model_DbTable_Ahorrosfirma();

        $this->_view->ciudades = $ciudadModel->getList(""," nombre ASC ");
		$this->_view->firma = $ahorrosfirmaModel->getList(" ahorrosfirma_ahorros = '$id' AND ahorrosfirma_tipo = '1' ","")[0];
		$this->_view->existe = $ahorrosfirmaModel->getList(" ahorrosfirma_ahorros = '$id' AND ahorrosfirma_tipo = '2' ","")[0];
		
		$firma = $ahorrosfirmaModel->getList(" ahorrosfirma_ahorros = '$id' AND ahorrosfirma_tipo = '1' ","")[0];
        $fa = str_replace("font-","",$firma->ahorrosfirma_font);
        $fa = str_replace("r","",$fa);
        $this->_view->id = $id;
        $this->_view->fa = $fa;
	}

	public function validarAction(){
		
		$this->setLayout('blanco');

		$firmaModel = new Administracion_Model_DbTable_Ahorrosfirma();

		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {	

			$id = $this->_getSanitizedParam("ahorros_id");

			$ahorros_actual = $this->_getSanitizedParam("ahorros_actual");
			$ahorros_novedad = $this->_getSanitizedParam("ahorros_novedad");
			$ahorros_observaciones = $this->_getSanitizedParam("ahorros_observaciones");
			$ahorros_fecha_validacion = $this->_getSanitizedParam("ahorros_fecha_validacion");
			$ahorros_validacion = $this->_getSanitizedParam("submit");

			$this->mainModel->editField($id, "ahorros_actual", $ahorros_actual);
			$this->mainModel->editField($id, "ahorros_novedad", $ahorros_novedad);
			$this->mainModel->editField($id, "ahorros_observaciones", $ahorros_observaciones);
			$this->mainModel->editField($id, "ahorros_fecha_validacion", $ahorros_fecha_validacion);
			$this->mainModel->editField($id, "ahorros_validacion", $ahorros_validacion);

			// Registra la firma del aprobador 
			$dataFirma = array();
			$dataFirma["ahorrosfirma_firma"] = $this->_getSanitizedParam("firma");
			$dataFirma["ahorrosfirma_font"] = $this->_getSanitizedParam("font-inputA");
			$dataFirma["ahorrosfirma_ahorros"] = $id;
            $dataFirma["ahorrosfirma_tipo"] = '2';
            $id_firma = $firmaModel->insert($dataFirma);
            
            $firma = $firmaModel->getList(" ahorrosfirma_ahorros = '$id' AND ahorrosfirma_tipo = '1' ","")[0];
            $fa = str_replace("font-","",$firma->ahorrosfirma_font);
            $fa = str_replace("r","",$fa);
            $fd = str_replace("font-","",$dataFirma["ahorrosfirma_font"]);
            $fd = str_replace("r","",$fd);

			header("Location: /administracion/pdf/generar2?url=/page/ahorro/vista/&id=".$id."&fa=".$fa."&fd=".$fd);

		}

		// header('Location: '.$this->route.''.'');

	}
    
    public function enviarDocAction() {
        
        $id = $this->_getSanitizedParam("id");
        $doc = $this->_getSanitizedParam("doc");
        
        $documentosModel = new Administracion_Model_DbTable_Ahorrosdoc();
        $documento = $documentosModel->getById($doc);
        $content = $this->mainModel->getById($id);
        
        $lista_validacion = $this->getValidacion();
        
        $modulosModel = new Administracion_Model_DbTable_Modulos();
        $userModel = new Administracion_Model_DbTable_Usuario();
        $userAhorros = $modulosModel->getListPermisos(" user_mod_mod = '36' ","")[0];
        $id_usuario = $userAhorros->user_mod_user;
        $correoRRHH = $userModel->getById($id_usuario);
    
        $estado = $lista_validacion[$content->ahorros_validacion];
        
        $numero = str_pad($id, 6, "0", STR_PAD_LEFT);
        $asunto = "Solicitud Creación o Modificación de Ahorros No. ".$numero;
        
        if ($content->ahorros_validacion == 1) {
            $contenido = 'La solicitud No. WEB'.$numero.' se encuentra en estado ' . $estado . ', adjunto encontrara el formato de solicitud finalizado.';
            $name_doc = $documento->ahorrosdoc_name;
        } else {
            $contenido = 'La solicitud No. WEB'.$numero.' se encuentra en estado ' . $estado . ', con las siguientes observaciones:<br><br>'.$content->ahorros_observaciones;
            $name_doc = "";
        }
        
    
    	$dataAf = new stdClass();
    	$dataAf->asunto = $asunto;
    	$dataAf->content = $contenido;
    	$dataAf->correo = $content->ahorros_correo;
    	$dataAf->correo_rrhh = $correoRRHH->user_email;
    	$dataAf->adjunto = $name_doc;
    
        $sendingemail = new Core_Model_Sendingemail($this->_view);
    	$sendingemail->notificaAhorros($dataAf);
    	
    	
    	header('Location: '.$this->route.''.'');
        
    }

	public function getTipoSolicitud() {

		$array = array();
		$array["1"] = "Creación";
		$array["2"] = "Modificación";
		
		return $array;

	}

	public function getValidacion() {

		$array = array();
		$array["0"] = "En espera";
		$array["1"] = "Aprobado";
		$array["2"] = "Rechazado";
		$array["3"] = "Retirado - En espera";
		$array["4"] = "Retirado";
		
		return $array;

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

	
    protected function getFilter()
    {
    	$filtros = " 1 = 1 ";

        if (Session::getInstance()->get($this->namefilter)!="") {
            $filters =(object)Session::getInstance()->get($this->namefilter);
            if ($filters->ahorros_solicitud != '') {
                $filtros = $filtros." AND ahorros_solicitud ='".$filters->ahorros_solicitud."'";
            }
            if ($filters->ahorros_tipo != '') {
                $filtros = $filtros." AND ahorros_tipo LIKE '%".$filters->ahorros_tipo."%'";
            }
            if ($filters->ahorros_documento != '') {
                $filtros = $filtros." AND ahorros_documento LIKE '%".$filters->ahorros_documento."%'";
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
			$parramsfilter['ahorros_solicitud'] =  $this->_getSanitizedParam("ahorros_solicitud");
			$parramsfilter['ahorros_tipo'] =  $this->_getSanitizedParam("ahorros_tipo");
			$parramsfilter['ahorros_documento'] =  $this->_getSanitizedParam("ahorros_documento");
			Session::getInstance()->set($this->namefilter, $parramsfilter);
        }
        if ($this->_getSanitizedParam("cleanfilter") == 1) {
            Session::getInstance()->set($this->namefilter, '');
            Session::getInstance()->set($this->namepageactual,1);
        }
    }
}