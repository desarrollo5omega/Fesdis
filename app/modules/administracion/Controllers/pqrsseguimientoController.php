<?php
/**
* Controlador de Pqrsseguimiento que permite la  creacion, edicion  y eliminacion de los seguimiento pqrs del Sistema
*/
class Administracion_pqrsseguimientoController extends Administracion_mainController
{
	/**
	 * $mainModel  instancia del modelo de  base de datos seguimiento pqrs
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
	protected $_csrf_section = "administracion_pqrsseguimiento";

	/**
	 * $namepages nombre de la pvariable en la cual se va a guardar  el numero de seccion en la paginacion del controlador
	 * @var string
	 */
	protected $namepages;


	// Se deja el mismo de la PQR ya que hace parte del CRUD de PQR
	public $botonpanel = 23;


	/**
     * Inicializa las variables principales del controlador pqrsseguimiento .
     *
     * @return void.
     */
	public function init()
	{
		$this->mainModel = new Administracion_Model_DbTable_Pqrsseguimiento();
		$this->namefilter = "parametersfilterpqrsseguimiento";
		$this->route = "/administracion/pqrsseguimiento";
		$this->namepages ="pages_pqrsseguimiento";
		$this->namepageactual ="page_actual_pqrsseguimiento";
		$this->_view->route = $this->route;
		if(Session::getInstance()->get($this->namepages)){
			$this->pages = Session::getInstance()->get($this->namepages);
		} else {
			$this->pages = 20;
		}
		parent::init();
	}


	/**
     * Recibe la informacion y  muestra un listado de  seguimiento pqrs con sus respectivos filtros.
     *
     * @return void.
     */
	public function indexAction()
	{
		$title = "Administrar seguimiento pqrs";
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
		$this->_view->list_seguimiento_quien = $this->getSeguimientoquien();
		$this->_view->pqr_id = $this->_getSanitizedParam("pqr_id");
	}

	/**
     * Genera la Informacion necesaria para editar o crear un  seguimiento pqrs  y muestra su formulario
     *
     * @return void.
     */
	public function manageAction()
	{
		$this->_view->route = $this->route;
		$this->_csrf_section = "manage_pqrsseguimiento_".date("YmdHis");
		$this->_csrf->generateCode($this->_csrf_section);
		$this->_view->csrf_section = $this->_csrf_section;
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$this->_view->list_seguimiento_quien = $this->getSeguimientoquien();
		$this->_view->pqr_id = $pqr_id =  $this->_getSanitizedParam("pqr_id");
		$id = $this->_getSanitizedParam("id");
		
		$pqrsModel = new Administracion_Model_DbTable_Pqrs();
		if($pqr_id>0){
		    $content1 = $pqrsModel->getById($pqr_id);
		    $this->_view->content1 = $content1;		    
		}
		
		if ($id > 0) {
		    
            //echo "hola";
		    
			$content = $this->mainModel->getById($id);
		    $content1 = $pqrsModel->getById($content->sequimiento_pqr_id);
		    $this->_view->content1 = $content1;
		    //print_r($content1);
			
			if($content->seguimiento_id){
				$this->_view->content = $content;
				$this->_view->routeform = $this->route."/update";
				$title = "Actualizar seguimiento pqrs";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}else{
				$this->_view->routeform = $this->route."/insert";
				$title = "Crear seguimiento pqrs";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}
		} else {
			$this->_view->routeform = $this->route."/insert";
			$title = "Crear seguimiento pqrs";
			$this->getLayout()->setTitle($title);
			$this->_view->titlesection = $title;
			
			$content = new stdClass();
			$content->seguimiento_fecha = date("Y-m-d H:i:s");
			$this->_view->content = $content;
		}
		
		$this->_view->list_pqr_estado = $this->getPqrestado();
	}

	/**
     * Inserta la informacion de un seguimiento pqrs  y redirecciona al listado de seguimiento pqrs.
     *
     * @return void.
     */
	public function insertAction(){
	    //error_reporting(E_ALL);
	    
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {	
			$data = $this->getData();
			$uploadDocument =  new Core_Model_Upload_Document();
			if($_FILES['seguimiento_adjunto1']['name'] != ''){
				$data['seguimiento_adjunto1'] = $uploadDocument->upload("seguimiento_adjunto1");
			}
			if($_FILES['seguimiento_adjunto2']['name'] != ''){
				$data['seguimiento_adjunto2'] = $uploadDocument->upload("seguimiento_adjunto2");
			}
			if($_FILES['seguimiento_adjunto3']['name'] != ''){
				$data['seguimiento_adjunto3'] = $uploadDocument->upload("seguimiento_adjunto3");
			}
			$id = $this->mainModel->insert($data);
			
			$data['seguimiento_id']= $id;
			$data['log_log'] = print_r($data,true);
			$data['log_tipo'] = 'CREAR SEGUIMIENTO PQRS';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);
		}
		$pqr_id = $this->_getSanitizedParam("sequimiento_pqr_id");
        
        
        $pqrsModel = new Administracion_Model_DbTable_Pqrs();
        $pqrs = $pqrsModel->getById($pqr_id);

        //si se envia respuesta y esta en radicado, cambiar estado a respondido
        if($data['enviar']=="1"){
            if($pqrs->pqr_estado=="0"){
                $pqrsModel->editField($pqr_id,"pqr_estado",2);
            }
        }

		if($pqrs->pqr_estado!=$data['pqr_estado']){
		    $hoy = date("Y-m-d H:i:s");
		    $pqrsModel->editField($pqr_id,"pqr_fecha_estado",$hoy);
		    $pqrsModel->editField($pqr_id,"pqr_estado",$data['pqr_estado']);
		}        

		if($data['enviar']=="1"){
		    $this->mainModel->editField($id,"seguimiento_enviar",$data['seguimiento_enviar']);
		    $this->mainModel->editField($id,"seguimiento_fecha_envio",$data['seguimiento_fecha_envio']);
		    $this->notificar($id);
		}		
		
		//header('Location: '.$this->route.'?pqr_id='.$pqr_id.'');
		header('Location:/administracion/pqrs');
	}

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
     * Recibe un identificador  y Actualiza la informacion de un seguimiento pqrs  y redirecciona al listado de seguimiento pqrs.
     *
     * @return void.
     */
	public function updateAction(){
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {
			$id = $this->_getSanitizedParam("id");
			$content = $this->mainModel->getById($id);
			if ($content->seguimiento_id) {
				$data = $this->getData();
				$uploadDocument =  new Core_Model_Upload_Document();
				if($_FILES['seguimiento_adjunto1']['name'] != ''){
					if($content->seguimiento_adjunto1){
						$uploadDocument->delete($content->seguimiento_adjunto1);
					}
					$data['seguimiento_adjunto1'] = $uploadDocument->upload("seguimiento_adjunto1");
				} else {
					$data['seguimiento_adjunto1'] = $content->seguimiento_adjunto1;
				}
			
				if($_FILES['seguimiento_adjunto2']['name'] != ''){
					if($content->seguimiento_adjunto2){
						$uploadDocument->delete($content->seguimiento_adjunto2);
					}
					$data['seguimiento_adjunto2'] = $uploadDocument->upload("seguimiento_adjunto2");
				} else {
					$data['seguimiento_adjunto2'] = $content->seguimiento_adjunto2;
				}
			
				if($_FILES['seguimiento_adjunto3']['name'] != ''){
					if($content->seguimiento_adjunto3){
						$uploadDocument->delete($content->seguimiento_adjunto3);
					}
					$data['seguimiento_adjunto3'] = $uploadDocument->upload("seguimiento_adjunto3");
				} else {
					$data['seguimiento_adjunto3'] = $content->seguimiento_adjunto3;
				}
				$this->mainModel->update($data,$id);
			}
			$data['seguimiento_id']=$id;
			$data['log_log'] = print_r($data,true);
			$data['log_tipo'] = 'EDITAR SEGUIMIENTO PQRS';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);}
		    $pqr_id = $this->_getSanitizedParam("sequimiento_pqr_id");


        $pqrsModel = new Administracion_Model_DbTable_Pqrs();
        $pqrs = $pqrsModel->getById($pqr_id);		    

        if($data['enviar']=="1"){
            if($pqrs->pqr_estado=="0"){
                $pqrsModel->editField($pqr_id,"pqr_estado",2);
            }
        }		    
		    
		if($pqrs->pqr_estado!=$data['pqr_estado']){
		    $hoy = date("Y-m-d H:i:s");
		    $pqrsModel->editField($pqr_id,"pqr_fecha_estado",$hoy);
		    $pqrsModel->editField($pqr_id,"pqr_estado",$data['pqr_estado']);
		} 		    

		if($data['enviar']=="1"){
		    $this->mainModel->editField($id,"seguimiento_enviar",$data['seguimiento_enviar']);
		    $this->mainModel->editField($id,"seguimiento_fecha_envio",$data['seguimiento_fecha_envio']);
		    $this->notificar($id);
		}		
		
		//header('Location: '.$this->route.'?pqr_id='.$pqr_id.'');
		header('Location:/administracion/pqrs');
	}


    public function notificar($id){
        
        $list_seguimiento_quien2 = $this->getSeguimientoquien2();
        
        $seguimientoModel = new Administracion_Model_DbTable_Pqrsseguimiento();
        $seguimiento = $seguimientoModel->getById($id);
        $pqr_id = $seguimiento->sequimiento_pqr_id;
        
        $pqrsModel = new Administracion_Model_DbTable_Pqrs();
        $pqrs = $pqrsModel->getById($pqr_id);
        
        $list_pqr_tipo = $this->getPqrtipo();
        $tipo = $list_pqr_tipo[$pqrs->pqr_tipo];
        
        $usuarioModel = new Administracion_Model_DbTable_Usuario();
        $gestor = $usuarioModel->getById($seguimiento->seguimiento_quien);
        
		$asunto = "Respuesta PQRSF Fesdis #".$pqrs->pqr_id;
		$asunto = html_entity_decode($asunto);

		$content = new stdClass();
		$content->documento = $pqrs->pqr_documento;
		$content->nombre = $pqrs->pqr_nombre;
		$content->dependencia = $pqrs->pqr_dependencia;
		$content->correo = $pqrs->pqr_correo;
		$content->telefono = $pqrs->pqr_telefono;
		$content->fecha = $pqrs->pqr_fecha;
		$content->tipo = $tipo;
		$content->id = $pqrs->pqr_id;
		$content->mensaje = $pqrs->pqr_mensaje;
		$content->seguimiento_fecha = $seguimiento->seguimiento_fecha;
		$content->usuario = $list_seguimiento_quien2[$seguimiento->seguimiento_quien];
		$content->respuesta = $seguimiento->seguimiento_seguimiento;
		$content->asunto = $asunto;
		$content->id_seguimiento = "#".$pqrs->pqr_id;
		$content->adjunto1 = $seguimiento->seguimiento_adjunto1;
		$content->adjunto2 = $seguimiento->seguimiento_adjunto2;
		$content->adjunto3 = $seguimiento->seguimiento_adjunto3;


		if($gestor->user_email!=""){
			$content->correo_gestor = $gestor->user_email;
		}

		$copias = array();

		$tipoModel = new Administracion_Model_DbTable_Pqrstipo();
		$tipo_list = $tipoModel->getById($pqrs->pqr_id);
		$destinatarios = explode(",",$tipo_list->tipo_destinatarios);
		
		foreach($destinatarios as $key => $value){
		    $value = trim($value);
		    if($value!=""){
				$copias[] = $value;
		    }
		}

		$content->copias = $copias;
		
		$sendingemail = new Core_Model_Sendingemail($this->_view);
		$sendingemail->notificaPQR($content);

    }

	/**
     * Recibe un identificador  y elimina un seguimiento pqrs  y redirecciona al listado de seguimiento pqrs.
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
					if (isset($content->seguimiento_adjunto1) && $content->seguimiento_adjunto1 != '') {
						$uploadDocument->delete($content->seguimiento_adjunto1);
					}
					
					if (isset($content->seguimiento_adjunto2) && $content->seguimiento_adjunto2 != '') {
						$uploadDocument->delete($content->seguimiento_adjunto2);
					}
					
					if (isset($content->seguimiento_adjunto3) && $content->seguimiento_adjunto3 != '') {
						$uploadDocument->delete($content->seguimiento_adjunto3);
					}
					$this->mainModel->deleteRegister($id);$data = (array)$content;
					$data['log_log'] = print_r($data,true);
					$data['log_tipo'] = 'BORRAR SEGUIMIENTO PQRS';
					$logModel = new Administracion_Model_DbTable_Log();
					$logModel->insert($data); }
			}
		}
		$pqr_id = $this->_getSanitizedParam("pqr_id");
		header('Location: '.$this->route.'?pqr_id='.$pqr_id.'');
	}

	/**
     * Recibe la informacion del formulario y la retorna en forma de array para la edicion y creacion de Pqrsseguimiento.
     *
     * @return array con toda la informacion recibida del formulario.
     */
	private function getData()
	{
		$data = array();
		$data['seguimiento_quien'] = $this->_getSanitizedParam("seguimiento_quien");
		if($data['seguimiento_quien']==""){
		    $data['seguimiento_quien'] = $_SESSION['kt_login_id'];
		}
		
		$data['seguimiento_fecha'] = $this->_getSanitizedParam("seguimiento_fecha");
		$data['sequimiento_pqr_id'] = $this->_getSanitizedParamHtml("sequimiento_pqr_id");
		$data['seguimiento_enviar'] = '' ;
		$data['seguimiento_fecha_envio'] = '' ;
		$data['seguimiento_seguimiento'] = $this->_getSanitizedParamHtml("seguimiento_seguimiento");
		$data['seguimiento_adjunto1'] = "";
		$data['seguimiento_adjunto2'] = "";
		$data['seguimiento_adjunto3'] = "";

		$data['enviar'] = $this->_getSanitizedParamHtml("enviar");
		if($data['enviar']=="1"){
		    $data['seguimiento_enviar'] = '1';
		    $data['seguimiento_fecha_envio']=date("Y-m-d H:i:s");
		}
		
		$data['pqr_estado'] = $this->_getSanitizedParam("pqr_estado");
		
		return $data;
	}

	/**
     * Genera los valores del campo quien.
     *
     * @return array cadena con los valores del campo quien.
     */
	private function getSeguimientoquien()
	{
	    $modelo = new Administracion_Model_DbTable_Usuario();
	    $lista = $modelo->getList(" user_level='15' OR user_level = '1' "," user_user ASC ");
		$array = array();
		foreach($lista as $key => $value){
		    $array[$value->user_id] = $value->user_user;
		}
		return $array;
	}
	
	private function getSeguimientoquien2()
	{
	    $modelo = new Administracion_Model_DbTable_Usuario();
	    $lista = $modelo->getList(" user_level='15' "," user_user ASC ");
		$array = array();
		foreach($lista as $key => $value){
		    $array[$value->user_id] = $value->user_names." ".$value->user_lastnames;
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
		$pqr_id= $this->_getSanitizedParam("pqr_id");
		$filtros = $filtros." AND sequimiento_pqr_id = '$pqr_id' ";
        if (Session::getInstance()->get($this->namefilter)!="") {
            $filters =(object)Session::getInstance()->get($this->namefilter);
            if ($filters->seguimiento_quien != '') {
                $filtros = $filtros." AND seguimiento_quien ='".$filters->seguimiento_quien."'";
            }
            if ($filters->seguimiento_fecha != '') {
                $filtros = $filtros." AND seguimiento_fecha LIKE '%".$filters->seguimiento_fecha."%'";
            }
            if ($filters->seguimiento_seguimiento != '') {
                $filtros = $filtros." AND seguimiento_seguimiento LIKE '%".$filters->seguimiento_seguimiento."%'";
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
					$parramsfilter['seguimiento_quien'] =  $this->_getSanitizedParam("seguimiento_quien");
					$parramsfilter['seguimiento_fecha'] =  $this->_getSanitizedParam("seguimiento_fecha");
					$parramsfilter['seguimiento_seguimiento'] =  $this->_getSanitizedParam("seguimiento_seguimiento");Session::getInstance()->set($this->namefilter, $parramsfilter);
        }
        if ($this->_getSanitizedParam("cleanfilter") == 1) {
            Session::getInstance()->set($this->namefilter, '');
            Session::getInstance()->set($this->namepageactual,1);
        }
    }
    
	private function getPqrestado()
	{
		$array = array();
		$array['0'] = 'Radicado';
		$array['1'] = 'En tramite';
		$array['2'] = 'Respondido';
		$array['3'] = 'Cerrado';
		$array['4'] = 'Anulado';
		return $array;
	}
	
}