<?php
/**
* Controlador de Pqrs que permite la  creacion, edicion  y eliminacion de los pqrs del Sistema
*/
class Administracion_pqrsController extends Administracion_mainController
{
	/**
	 * $mainModel  instancia del modelo de  base de datos pqrs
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
	protected $_csrf_section = "administracion_pqrs";

	/**
	 * $namepages nombre de la pvariable en la cual se va a guardar  el numero de seccion en la paginacion del controlador
	 * @var string
	 */
	protected $namepages;

	

	public $botonpanel = 23;



	/**
     * Inicializa las variables principales del controlador pqrs .
     *
     * @return void.
     */
	public function init()
	{
		$this->mainModel = new Administracion_Model_DbTable_Pqrs();
		$this->namefilter = "parametersfilterpqrs";
		$this->route = "/administracion/pqrs";
		$this->namepages ="pages_pqrs";
		$this->namepageactual ="page_actual_pqrs";
		$this->_view->route = $this->route;
		if(Session::getInstance()->get($this->namepages)){
			$this->pages = Session::getInstance()->get($this->namepages);
		} else {
			$this->pages = 20;
		}
		parent::init();
	}


	/**
     * Recibe la informacion y  muestra un listado de  pqrs con sus respectivos filtros.
     *
     * @return void.
     */
	public function indexAction()
	{
		$title = "Administración de pqrs";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;
		$this->filters();
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$filters =(object)Session::getInstance()->get($this->namefilter);
        $this->_view->filters = $filters;
		$filters = $this->getFilter();
		$order = "pqr_id DESC";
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
		$this->_view->list_pqr_tipo = $this->getPqrtipo();
		$this->_view->list_pqr_estado = $this->getPqrestado();
		$this->_view->list_pqr_quien = $this->getPqrquien();
	}

	/**
     * Genera la Informacion necesaria para editar o crear un  pqrs  y muestra su formulario
     *
     * @return void.
     */
	public function manageAction()
	{
		$this->_view->route = $this->route;
		$this->_csrf_section = "manage_pqrs_".date("YmdHis");
		$this->_csrf->generateCode($this->_csrf_section);
		$this->_view->csrf_section = $this->_csrf_section;
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$this->_view->list_pqr_tipo = $this->getPqrtipo();
		$this->_view->list_pqr_estado = $this->getPqrestado();
		$this->_view->list_pqr_quien = $this->getPqrquien();
		$id = $this->_getSanitizedParam("id");
		if ($id > 0) {
			$content = $this->mainModel->getById($id);
			if($content->pqr_id){
				$this->_view->content = $content;
				$this->_view->routeform = $this->route."/update";
				$title = "Actualizar pqrs";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}else{
				$this->_view->routeform = $this->route."/insert";
				$title = "Crear pqrs";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}
		} else {
			$this->_view->routeform = $this->route."/insert";
			$title = "Crear pqrs";
			$this->getLayout()->setTitle($title);
			$this->_view->titlesection = $title;
		}
	}

	/**
     * Inserta la informacion de un pqrs  y redirecciona al listado de pqrs.
     *
     * @return void.
     */
	public function insertAction(){
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {	
			$data = $this->getData();
			$uploadDocument =  new Core_Model_Upload_Document();
			if($_FILES['pqr_adjunto']['name'] != ''){
				$data['pqr_adjunto'] = $uploadDocument->upload("pqr_adjunto");
			}
			$id = $this->mainModel->insert($data);
			
			$data['pqr_id']= $id;
			$data['log_log'] = print_r($data,true);
			$data['log_tipo'] = 'CREAR PQRS';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);
		}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe un identificador  y Actualiza la informacion de un pqrs  y redirecciona al listado de pqrs.
     *
     * @return void.
     */
	public function updateAction(){
	    error_reporting(E_ALL);
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {
			$id = $this->_getSanitizedParam("id");
			$content = $this->mainModel->getById($id);
			if ($content->pqr_id) {
				$data = $this->getData();
					$uploadDocument =  new Core_Model_Upload_Document();
				if($_FILES['pqr_adjunto']['name'] != ''){
					if($content->pqr_adjunto){
						$uploadDocument->delete($content->pqr_adjunto);
					}
					$data['pqr_adjunto'] = $uploadDocument->upload("pqr_adjunto");
				} else {
					$data['pqr_adjunto'] = $content->pqr_adjunto;
				}
				$this->mainModel->update($data,$id);
			}
			$data['pqr_id']=$id;
			$data['log_log'] = print_r($data,true);
			$data['log_tipo'] = 'EDITAR PQRS';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);}
			
			$this->mainModel->editField($id,"pqr_dependencia",$data['pqr_dependencia']);
			
			if($content->pqr_estado!=$data['pqr_estado']){
			    $hoy = date("Y-m-d H:i:s");
			    $this->mainModel->editField($id,"pqr_fecha_estado",$hoy);
			}

			
		header('Location: '.$this->route.''.'');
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
					$uploadDocument =  new Core_Model_Upload_Document();
					if (isset($content->pqr_adjunto) && $content->pqr_adjunto != '') {
						$uploadDocument->delete($content->pqr_adjunto);
					}
					$this->mainModel->deleteRegister($id);$data = (array)$content;
					$data['log_log'] = print_r($data,true);
					$data['log_tipo'] = 'BORRAR PQRS';
					$logModel = new Administracion_Model_DbTable_Log();
					$logModel->insert($data); }
			}
		}
		header('Location: '.$this->route.''.'');
	}
	
	public function reenviarpqrAction(){
        
		$id = $this->_getSanitizedParam("pqr_id");
        $pqrsModel = new Administracion_Model_DbTable_Pqrs();
        $pqrs = $pqrsModel->getById($id);
        
        $list_pqr_tipo = $this->getPqrtipo();
        $tipo = $list_pqr_tipo[$pqrs->pqr_tipo];

		$asunto = "Sistema PQRSF Fesdis [".$tipo."] #".$pqrs->pqr_id;
		$asunto = html_entity_decode($asunto);
		
		$content = new stdClass();
		$content->documento = $pqrs->pqr_documento;
		$content->nombre = $pqrs->pqr_nombre;
		$content->dependencia = $pqrs->pqr_dependencia;
		$content->correo = $pqrs->pqr_correo;
		$content->telefono = $pqrs->pqr_telefono;
		$content->fecha = $pqrs->pqr_fecha;
		$content->tipo = $tipo;
		$content->tipo_solicitud = $pqrs->pqr_tipo;
		$content->consecutivo = $pqrs->pqr_id;
		$content->mensaje = $pqrs->pqr_mensaje;
		$content->adjunto1 = $pqrs->pqr_adjunto;
        $content->asunto = $asunto;
		$content->reenvio = 1;		
        
        $copias = array();

		$tipoModel = new Administracion_Model_DbTable_Pqrstipo();
		$tipo_list = $tipoModel->getById($pqrs->pqr_tipo);
		$destinatarios = explode(",",$tipo_list->tipo_destinatarios);
		
		foreach($destinatarios as $key => $value){
		    $value = trim($value);
		    if($value!=""){
				$copias[] = $value;
		    }
		}

		$content->copias = $copias;
		
		$sendingemail = new Core_Model_Sendingemail($this->_view);
		$sendingemail->notificaCrearPQR($content);
		
		header('Location: /administracion/pqrs/resultado');
    }
	
	public function resultadoAction(){
		$title = "Administración de pqrs";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;
    }

	/**
     * Recibe la informacion del formulario y la retorna en forma de array para la edicion y creacion de Pqrs.
     *
     * @return array con toda la informacion recibida del formulario.
     */
	private function getData()
	{
		$data = array();
		$data['pqr_documento'] = $this->_getSanitizedParam("pqr_documento");
		$data['pqr_nombre'] = $this->_getSanitizedParam("pqr_nombre");
		$data['pqr_correo'] = $this->_getSanitizedParam("pqr_correo");
		$data['pqr_telefono'] = $this->_getSanitizedParam("pqr_telefono");
		$data['pqr_fecha'] = $this->_getSanitizedParam("pqr_fecha");
		$data['pqr_tipo'] = $this->_getSanitizedParam("pqr_tipo");
		$data['pqr_estado'] = $this->_getSanitizedParam("pqr_estado");
		$data['pqr_quien'] = $this->_getSanitizedParam("pqr_quien");
		$data['pqr_fecha_estado'] = '';
		$data['pqr_mensaje'] = $this->_getSanitizedParamHtml("pqr_mensaje");
		$data['pqr_dependencia'] = $this->_getSanitizedParam("pqr_dependencia");
		$data['pqr_adjunto'] = "";
		
		return $data;
	}

	/**
     * Genera los valores del campo tipo.
     *
     * @return array cadena con los valores del campo tipo.
     */
	private function getPqrtipo()
	{
	   $modelo = new Administracion_Model_DbTable_Pqrstipo();
	   $lista = $modelo->getList(""," orden*1 ASC ");
	    
		$array = array();
		foreach($lista as $key => $value){
		    $array[$value->tipo_id] = $value->tipo_nombre;
		}
		
		return $array;
	}


	/**
     * Genera los valores del campo estado.
     *
     * @return array cadena con los valores del campo estado.
     */
	private function getPqrestado()
	{
		$array = array();
		$array['0'] = 'Radicado';
		$array['1'] = 'En trámite';
		$array['2'] = 'Respondido';
		$array['3'] = 'Cerrado';
		$array['4'] = 'Anulado';
		return $array;
	}


	/**
     * Genera los valores del campo quien.
     *
     * @return array cadena con los valores del campo quien.
     */
	private function getPqrquien()
	{
	    $modelo = new Administracion_Model_DbTable_Usuario();
	    $lista = $modelo->getList(" user_level='15' "," user_user ASC ");
		$array = array();
		foreach($lista as $key => $value){
		    $array[$value->user_id] = $value->user_user;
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
        if (Session::getInstance()->get($this->namefilter)!="") {
            $filters =(object)Session::getInstance()->get($this->namefilter);
            if ($filters->pqr_documento != '') {
                $filtros = $filtros." AND pqr_documento LIKE '%".$filters->pqr_documento."%'";
            }
            if ($filters->pqr_nombre != '') {
                $filtros = $filtros." AND pqr_nombre LIKE '%".$filters->pqr_nombre."%'";
            }
            if ($filters->pqr_correo != '') {
                $filtros = $filtros." AND pqr_correo LIKE '%".$filters->pqr_correo."%'";
            }
            if ($filters->pqr_telefono != '') {
                $filtros = $filtros." AND pqr_telefono LIKE '%".$filters->pqr_telefono."%'";
            }
            if ($filters->pqr_fecha != '') {
                $filtros = $filtros." AND pqr_fecha LIKE '%".$filters->pqr_fecha."%'";
            }
            if ($filters->pqr_tipo != '') {
                $filtros = $filtros." AND pqr_tipo ='".$filters->pqr_tipo."'";
            }
            if ($filters->pqr_estado != '') {
                $filtros = $filtros." AND pqr_estado ='".$filters->pqr_estado."'";
            }
            if ($filters->pqr_quien != '') {
                $filtros = $filtros." AND pqr_quien ='".$filters->pqr_quien."'";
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
					$parramsfilter['pqr_documento'] =  $this->_getSanitizedParam("pqr_documento");
					$parramsfilter['pqr_nombre'] =  $this->_getSanitizedParam("pqr_nombre");
					$parramsfilter['pqr_correo'] =  $this->_getSanitizedParam("pqr_correo");
					$parramsfilter['pqr_telefono'] =  $this->_getSanitizedParam("pqr_telefono");
					$parramsfilter['pqr_fecha'] =  $this->_getSanitizedParam("pqr_fecha");
					$parramsfilter['pqr_tipo'] =  $this->_getSanitizedParam("pqr_tipo");
					$parramsfilter['pqr_estado'] =  $this->_getSanitizedParam("pqr_estado");
					$parramsfilter['pqr_quien'] =  $this->_getSanitizedParam("pqr_quien");Session::getInstance()->set($this->namefilter, $parramsfilter);
        }
        if ($this->_getSanitizedParam("cleanfilter") == 1) {
            Session::getInstance()->set($this->namefilter, '');
            Session::getInstance()->set($this->namepageactual,1);
        }
    }

    public function exportarAction(){

        $excel = $this->_getSanitizedParam("excel");
        if($excel==1){

            $this->setLayout('blanco');
            $hoy = date("YmdHis");

            header("Content-Type:   application/vnd.ms-excel; charset=utf-8");
            header("Content-type:   application/x-msexcel; charset=utf-8");
            header("Content-Disposition: attachment; filename=exportar-".$hoy.".xls");
        }        

        $f1=" 1=1 ";
        $fecha1 = $this->_getSanitizedParam("fecha1");
        $fecha2 = $this->_getSanitizedParam("fecha2");
        if($fecha1!="" and $fecha2!=""){
            $fecha1.=" 00:00:00";
            $fecha2.=" 23:59:59";
            $f1.=" AND (pqr_fecha >= '$fecha1' AND pqr_fecha <= '$fecha2') ";
        }
        
        $estado = $this->_getSanitizedParam("estado");
        if($estado!="" or $estado=="0"){
            $f1.=" AND pqr_estado='$estado' ";
        }

        $tipo = $this->_getSanitizedParam("tipo");
        if($tipo!="" or $tipo=="0"){
            $f1.=" AND pqr_tipo='$estado' ";
        }        
        
        $listado = $this->mainModel->getList(" $f1 ","");
        
        //echo $f1;

		$this->_view->list_pqr_tipo = $this->getPqrtipo();
		$this->_view->list_pqr_estado = $this->getPqrestado();
		$this->_view->list_pqr_quien = $this->getPqrquien();
        $this->_view->lists = $listado;
    }    
    
}