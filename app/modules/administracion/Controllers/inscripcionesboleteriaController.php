<?php
/**
* Controlador de Inscripcionesboleteria que permite la  creacion, edicion  y eliminacion de los inscripcionesboleteria del Sistema
*/
class Administracion_inscripcionesboleteriaController extends Administracion_mainController
{

	public $botonpanel = 20;
	/**
	 * $mainModel  instancia del modelo de  base de datos inscripcionesboleteria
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
	protected $_csrf_section = "administracion_inscripcionesboleteria";

	/**
	 * $namepages nombre de la pvariable en la cual se va a guardar  el numero de seccion en la paginacion del controlador
	 * @var string
	 */
	protected $namepages;



	/**
     * Inicializa las variables principales del controlador inscripcionesboleteria .
     *
     * @return void.
     */
	public function init()
	{
		$this->mainModel = new Administracion_Model_DbTable_Inscripcionesboleteria();
		$this->namefilter = "parametersfilterinscripcionesboleteria";
		$this->route = "/administracion/inscripcionesboleteria";
		$this->namepages ="pages_inscripcionesboleteria";
		$this->namepageactual ="page_actual_inscripcionesboleteria";
		$this->_view->route = $this->route;
		if(Session::getInstance()->get($this->namepages)){
			$this->pages = Session::getInstance()->get($this->namepages);
		} else {
			$this->pages = 20;
		}
		parent::init();
	}


	/**
     * Recibe la informacion y  muestra un listado de  inscripcionesboleteria con sus respectivos filtros.
     *
     * @return void.
     */
	public function indexAction()
	{
		$title = "Administrar inscripciones de boletería";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;
		$this->filters();
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$filters =(object)Session::getInstance()->get($this->namefilter);
        $this->_view->filters = $filters;
		$filters = $this->getFilter();
		$order = "inscripcionboleteria_id DESC";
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
		$this->_view->list_inscripcionboleteria_estado = $this->getInscripcionboleteriaestado();
		$this->_view->list_inscripcionboleteria_evento = $this->getInscripcionboleteriaevento();
		$this->_view->list_inscripcionboleteria_tipoboleta = $this->getInscripcionboleteriatipoboleta();
	}

	/**
     * Genera la Informacion necesaria para editar o crear un  inscripcionesboleteria  y muestra su formulario
     *
     * @return void.
     */
	public function manageAction()
	{
		$this->_view->route = $this->route;
		$this->_csrf_section = "manage_inscripcionesboleteria_".date("YmdHis");
		$this->_csrf->generateCode($this->_csrf_section);
		$this->_view->csrf_section = $this->_csrf_section;
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$this->_view->list_inscripcionboleteria_estado = $this->getInscripcionboleteriaestado();
		$this->_view->list_inscripcionboleteria_evento = $this->getInscripcionboleteriaevento();
		$this->_view->list_inscripcionboleteria_tipoboleta = $this->getInscripcionboleteriatipoboleta();
		$id = $this->_getSanitizedParam("id");
		if ($id > 0) {
			$content = $this->mainModel->getById($id);
			if($content->inscripcionboleteria_id){
				$this->_view->content = $content;
				$this->_view->routeform = $this->route."/update";
				$title = "Actualizar inscripciones de boletería";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}else{
				$this->_view->routeform = $this->route."/insert";
				$title = "Crear inscripciones de boletería";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}
		} else {
			$this->_view->routeform = $this->route."/insert";
			$title = "Crear inscripciones de boletería";
			$this->getLayout()->setTitle($title);
			$this->_view->titlesection = $title;
		}
	}

	/**
     * Inserta la informacion de un inscripcionesboleteria  y redirecciona al listado de inscripcionesboleteria.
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
			$data['inscripcionboleteria_id']= $id;
			$data['log_log'] = print_r($data,true);
			$data['log_tipo'] = 'CREAR INSCRIPCIONESBOLETERIA';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);
			if ($data['inscripcionboleteria_estado'] == 1) {
				$email = new Core_Model_Sendingemail($this->_view); 
				$res = $email->enviarcorreousuario1($data);
			}
		}

		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe un identificador  y Actualiza la informacion de un inscripcionesboleteria  y redirecciona al listado de inscripcionesboleteria.
     *
     * @return void.
     */
	public function updateAction(){
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {
			$id = $this->_getSanitizedParam("id");
			$content = $this->mainModel->getById($id);
			if ($content->inscripcionboleteria_id) {
				$data = $this->getData();
					$this->mainModel->update($data,$id);
			}
			$data['inscripcionboleteria_id']=$id;
			$data['log_log'] = print_r($data,true);
			$data['log_tipo'] = 'EDITAR INSCRIPCIONESBOLETERIA';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);
		}
		if ($data['inscripcionboleteria_estado'] == 1) {
			$email = new Core_Model_Sendingemail($this->_view); 
			$res = $email->enviarcorreousuario1($data);
		}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe un identificador  y elimina un inscripcionesboleteria  y redirecciona al listado de inscripcionesboleteria.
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
					$data['log_tipo'] = 'BORRAR INSCRIPCIONESBOLETERIA';
					$logModel = new Administracion_Model_DbTable_Log();
					$logModel->insert($data); }
			}
		}
		header('Location: '.$this->route.''.'');
	}

	public function validarAction(){
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_csrf_section] == $csrf ) {	

			$arregloUrl = array();
			$uploadDocument = new Core_Model_Upload_Document();
			foreach ($_FILES['archivo_boletas']['name'] as $key => $valores) {
				$nombres = $uploadDocument->uploadMul('archivo_boletas');
				if ($nombres) {
					$arregloUrl[] = $nombres;
				}
			}
			
			$enlaces = $_POST["enlaces"];
			$listaEnlaces = [];

			if (is_array($enlaces)) {
				foreach ($enlaces as $url) {
					if (trim($url) !== "") {
						$listaEnlaces[] = htmlspecialchars($url);
					}
				}
			}


			$id = $this->_getSanitizedParam("id_evento");
			$nombre_evento = $this->_getSanitizedParam("nombre_evento");
			$correo = $this->_getSanitizedParam("correo");

			

			$enlace="";
			$asunto = "Respuesta Solicitud Boletería FESDIS - ". $nombre_evento;
			$enlace_completo = "";

			$dataAf = array();
			$dataAf['enlace'] = $enlace;
			$dataAf['asunto'] = $asunto;
			$dataAf['correo'] = $correo;
			$dataAf['enlace_completo'] = $enlace_completo;


			if ($this->_getSanitizedParam("validar") == "1") {
				$content = 'Estimado usuario su solicitud ha sido <b>APROBADA</b> con exito. <br> Adjunto encontrara las boletas correspondientes al evento: <b>'.$nombre_evento.'<b>';
				$dataAf['adjuntos'] = $arregloUrl;
				$dataAf['enlacesUrl'] = $listaEnlaces;
				$this->mainModel->editField($id, "inscripcionboleteria_estado", '1');
				$this->mainModel->editField($id, "estado_validacion", '1');
				$this->mainModel->editField($id, "fecha_validacion", date("Y-m-d H:i:s"));
			}

			if ($this->_getSanitizedParam("validar") == "0") {
				$content = 'Estimado usuario su solicitud ha sido <b>DENEGADA</b>';
				$this->mainModel->editField($id, "estado_validacion", '0');
				$this->mainModel->editField($id, "fecha_validacion", date("Y-m-d H:i:s"));
			}
			
			if ($this->_getSanitizedParam("validar") == "3") {
				$content = 'Estimado usuario su solicitud ha sido <b>ANULADA</b>';
				$this->mainModel->editField($id, "estado_validacion", '3');
				$this->mainModel->editField($id, "fecha_validacion", date("Y-m-d H:i:s"));
			}
			
			$dataAf['observaciones'] = $this->_getSanitizedParam("boletas_observaciones");
			$dataAf['content'] = $content;

			$sendingemail = new Core_Model_Sendingemail($this->_view);
			$sendingemail->enviarBoletas($dataAf);
		}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe la informacion del formulario y la retorna en forma de array para la edicion y creacion de Inscripcionesboleteria.
     *
     * @return array con toda la informacion recibida del formulario.
     */
	private function getData()
	{
		$data = array();
		if($this->_getSanitizedParam("inscripcionboleteria_estado") == '' ) {
			$data['inscripcionboleteria_estado'] = '0';
		} else {
			$data['inscripcionboleteria_estado'] = $this->_getSanitizedParam("inscripcionboleteria_estado");
		}
		$data['inscripcionboleteria_documento'] = $this->_getSanitizedParam("inscripcionboleteria_documento");
		$data['inscripcionboleteria_nombre'] = $this->_getSanitizedParam("inscripcionboleteria_nombre");
		$data['inscripcionboleteria_correo'] = $this->_getSanitizedParam("inscripcionboleteria_correo");
		$data['inscripcionboleteria_telefono'] = $this->_getSanitizedParam("inscripcionboleteria_telefono");
		$data['inscripcionboleteria_direccion'] = $this->_getSanitizedParam("inscripcionboleteria_direccion");
		$data['inscripcionboleteria_evento'] = $this->_getSanitizedParam("inscripcionboleteria_evento");
		$data['inscripcionboleteria_tipoboleta'] = $this->_getSanitizedParam("inscripcionboleteria_tipoboleta");
		$data['inscripcionboleteria_cantidad'] = $this->_getSanitizedParam("inscripcionboleteria_cantidad");
		$data['inscripcionboleteria_total'] = $this->_getSanitizedParam("inscripcionboleteria_total");
		$data['estado_validacion'] = '2';
		return $data;
	}

	/**
     * Genera los valores del campo Estado.
     *
     * @return array cadena con los valores del campo Estado.
     */
	private function getInscripcionboleteriaestado()
	{
		$array = array();
		$array['0'] = 'No Aprobado';
		$array['1'] = 'Aprobado';
		$array['2'] = 'Pendiente';
		$array['3'] = 'Anulado';
		return $array;
	}


	/**
     * Genera los valores del campo Evento.
     *
     * @return array cadena con los valores del campo Evento.
     */
	private function getInscripcionboleteriaevento()
	{
		$modelData = new Administracion_Model_DbTable_Dependboleteriaevento();
		$data = $modelData->getList();
		$array = array(); 
		foreach ($data as $key => $value) {
			$array[$value->boleteriaevento_id] = $value->boleteriaevento_nombre;
		}
		return $array;
	}


	/**
     * Genera los valores del campo Tipo de boleta.
     *
     * @return array cadena con los valores del campo Tipo de boleta.
     */
	private function getInscripcionboleteriatipoboleta()
	{
		$modelData = new Administracion_Model_DbTable_Dependboletaevento();
		$data = $modelData->getList();
		$array = array();
		foreach ($data as $key => $value) {
			$array[$value->boletaevento_id] = $value->boletaevento_tipo;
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

		if ($this->_getSanitizedParam("estado_validacion") == "") {
			$filtros = $filtros." AND ( estado_validacion = '2' OR estado_validacion IS NULL )";
		}

        if (Session::getInstance()->get($this->namefilter)!="") {
            $filters =(object)Session::getInstance()->get($this->namefilter);
            if ($filters->estado_validacion != '') {
                $filtros = $filtros." AND estado_validacion ='".$filters->estado_validacion."'";
            }
            if ($filters->inscripcionboleteria_documento != '') {
                $filtros = $filtros." AND inscripcionboleteria_documento LIKE '%".$filters->inscripcionboleteria_documento."%'";
            }
            if ($filters->inscripcionboleteria_nombre != '') {
                $filtros = $filtros." AND inscripcionboleteria_nombre LIKE '%".$filters->inscripcionboleteria_nombre."%'";
            }
            if ($filters->inscripcionboleteria_evento != '') {
                $filtros = $filtros." AND inscripcionboleteria_evento LIKE '%".$filters->inscripcionboleteria_evento."%'";
            }
            if ($filters->inscripcionboleteria_tipoboleta != '') {
                $filtros = $filtros." AND inscripcionboleteria_tipoboleta LIKE '%".$filters->inscripcionboleteria_tipoboleta."%'";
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
					$parramsfilter['estado_validacion'] =  $this->_getSanitizedParam("estado_validacion");
					$parramsfilter['inscripcionboleteria_documento'] =  $this->_getSanitizedParam("inscripcionboleteria_documento");
					$parramsfilter['inscripcionboleteria_nombre'] =  $this->_getSanitizedParam("inscripcionboleteria_nombre");
					$parramsfilter['inscripcionboleteria_evento'] =  $this->_getSanitizedParam("inscripcionboleteria_evento");
					$parramsfilter['inscripcionboleteria_tipoboleta'] =  $this->_getSanitizedParam("inscripcionboleteria_tipoboleta");Session::getInstance()->set($this->namefilter, $parramsfilter);
        }
        if ($this->_getSanitizedParam("cleanfilter") == 1) {
            Session::getInstance()->set($this->namefilter, '');
            Session::getInstance()->set($this->namepageactual,1);
        }
    }
}