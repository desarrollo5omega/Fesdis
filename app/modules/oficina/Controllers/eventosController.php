<?php 

/**
*
*/

class Oficina_eventosController extends Oficina_mainController
{
	public $botonpanel = 1;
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
	protected $_csrf_section = "oficina_eventos";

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
		$this->mainModel = new Administracion_Model_DbTable_Eventos();
		$this->namefilter = "parametersfiltereventos";
		$this->route = "/oficina/eventos";
		$this->namepages ="pages_eventos";
		$this->namepageactual ="page_actual_eventos";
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
		$order = " eventos_id DESC";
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
		$this->_view->lista_meses = $this->getMeses();	
		$cambiaestado = $this->cambiaestado();	
	}
	
	public function cambiaestado()
	{
		$eventos = $this->mainModel->getList();

		$hoy = date('Y-m-d');

		foreach ($eventos as $evento) {

			$fechaFinal = date('Y-m-d', strtotime($evento->eventos_final));

			if ($fechaFinal < $hoy && $evento->eventos_estado != 2) {
				$this->mainModel->editField(
					$evento->eventos_id,
					"eventos_estado",
					"2"
				);
			}
		}
	}

    public function manageAction()
	{
		$this->_view->route = $this->route;
		$this->_csrf_section = "manage_eventos_".date("YmdHis");
		$this->_csrf->generateCode($this->_csrf_section);
		$this->_view->csrf_section = $this->_csrf_section;
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$id = $this->_getSanitizedParam("id");
		if ($id > 0) {
			$content = $this->mainModel->getById($id);
			if($content->eventos_id){

                $userModel = new Page_Model_DbTable_Usuario();
                $id_user = Session::getInstance()->get("kt_oficina_login_id","");
                $this->_view->buscar = $userModel->getById($id_user);

				$this->_view->content = $content;
				$this->_view->routeform = $this->route."/inser";
				$title = "Editar Evento";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}
		}
	}

    public function insertAction()
	{
		$this->setLayout('blanco');

		$eventosRegistroModel = new Administracion_Model_DbTable_Eventosregistro();
		$eventosInvitadosModel = new Administracion_Model_DbTable_Eventosinvitados();

		$csrf = $this->_getSanitizedParam("csrf");

		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf) {

			$data = $this->getData();

			$id_registro = $eventosRegistroModel->insert($data);

			$invitados_nombre = isset($_POST["invitados_nombre"]) && is_array($_POST["invitados_nombre"])
				? $_POST["invitados_nombre"]
				: array();

			$invitados_documento = isset($_POST["invitados_documento"]) && is_array($_POST["invitados_documento"])
				? $_POST["invitados_documento"]
				: array();

			$invitados_correo = isset($_POST["invitados_correo"]) && is_array($_POST["invitados_correo"])
				? $_POST["invitados_correo"]
				: array();

			$invitados_telefono = isset($_POST["invitados_telefono"]) && is_array($_POST["invitados_telefono"])
				? $_POST["invitados_telefono"]
				: array();

			$invitados_edad = isset($_POST["invitados_edad"]) && is_array($_POST["invitados_edad"])
				? $_POST["invitados_edad"]
				: array();

			$invitados_parentesco = isset($_POST["invitados_parentesco"]) && is_array($_POST["invitados_parentesco"])
				? $_POST["invitados_parentesco"]
				: array();

			$invitados_adjunto = isset($_POST["invitados_adjunto"]) && is_array($_POST["invitados_adjunto"])
				? $_POST["invitados_adjunto"]
				: array();

			for ($i = 0; $i < count($invitados_nombre); $i++) {

				// Evitar registros vacíos
				if (trim($invitados_nombre[$i]) == '') {
					continue;
				}

				$invitado = array();

				$invitado['eventos_invitados_solicitud'] = $id_registro;
				$invitado['eventos_invitados_nombre'] = $invitados_nombre[$i] ?? '';
				$invitado['eventos_invitados_documento'] = $invitados_documento[$i] ?? '';
				$invitado['eventos_invitados_correo'] = $invitados_correo[$i] ?? '';
				$invitado['invitados_telefono'] = $invitados_telefono[$i] ?? '';
				$invitado['invitados_edad'] = $invitados_edad[$i] ?? '';
				$invitado['invitados_parentesco'] = $invitados_parentesco[$i] ?? '';
				$invitado['invitados_adjunto'] = $invitados_adjunto[$i] ?? '';

				$eventosInvitadosModel->insert($invitado);
			}

			header("Location: /oficina/eventos/resultado");
			exit;
		}
	}

    public function resultadoAction(){
		$title = "Evento creado";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;
    }

    public function getData()
    {
        $data = array();
        
        $data['eventos_registro_evento'] = $this->_getSanitizedParam("eventos_registro_evento");
        $data['eventos_registro_user'] = $this->_getSanitizedParam("eventos_registro_user");
        $data['eventos_registro_fecha'] = date("Y-m-d H:i:s");
		$data['eventos_registro_documento'] = $this->_getSanitizedParam("eventos_registro_documento"); 
		$data['eventos_registro_nombre'] = $this->_getSanitizedParam("eventos_registro_nombre"); 
		$data['eventos_registro_correo'] = $this->_getSanitizedParam("eventos_registro_correo"); 
		$data['eventos_registro_celular'] = $this->_getSanitizedParam("eventos_registro_celular"); 
        $data['eventos_registro_precio'] = $this->_getSanitizedParam("eventos_registro_precio");
        $data['eventos_registro_precio_total'] = $this->_getSanitizedParam("eventos_registro_precio_total");
        
        return $data;
    }

    public function getMeses()
    {
        $data = array();
        
        $data['01'] = "Enero";
        $data['02'] = "Febrero";
        $data['03'] = "Marzo";
        $data['04'] = "Abril";
        $data['05'] = "Mayo";
        $data['06'] = "Junio";
        $data['07'] = "Julio";
        $data['08'] = "Agosto";
        $data['09'] = "Septiembre";
        $data['10'] = "Octubre";
        $data['11'] = "Noviembre";
        $data['12'] = "Diciembre";
        
        return $data;
    }


    protected function getFilter()
    {
    	$filtros = " 1 = 1 ";
        if (Session::getInstance()->get($this->namefilter)!="") {
            $filters =(object)Session::getInstance()->get($this->namefilter);
            if ($filters->eventos_nombre != '') {
                $filtros = $filtros." AND eventos_nombre LIKE '%".$filters->eventos_nombre."%'";
            }
            if ($filters->eventos_inicio != '') {
                $filtros = $filtros." AND eventos_inicio LIKE '%-".$filters->eventos_inicio."-%'";
            }
            $filtros = $filtros." AND eventos_estado = '1' ";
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
			$parramsfilter['eventos_inicio'] =  $this->_getSanitizedParam("eventos_inicio");
			Session::getInstance()->set($this->namefilter, $parramsfilter);
        }
        if ($this->_getSanitizedParam("cleanfilter") == 1) {
            Session::getInstance()->set($this->namefilter, '');
            Session::getInstance()->set($this->namepageactual,1);
        }
    }

}
    