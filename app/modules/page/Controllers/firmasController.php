<?php
/**
* Controlador de Firmas que permite la  creacion, edicion  y eliminacion de los firmas del Sistema
*/
class Administracion_firmasController extends Administracion_mainController
{
	/**
	 * $mainModel  instancia del modelo de  base de datos firmas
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
	protected $_csrf_section = "administracion_firmas";

	/**
	 * $namepages nombre de la pvariable en la cual se va a guardar  el numero de seccion en la paginacion del controlador
	 * @var string
	 */
	protected $namepages;



	/**
     * Inicializa las variables principales del controlador firmas .
     *
     * @return void.
     */
	public function init()
	{
		$this->mainModel = new Administracion_Model_DbTable_Firmas();
		$this->namefilter = "parametersfilterfirmas";
		$this->route = "/administracion/firmas";
		$this->namepages ="pages_firmas";
		$this->namepageactual ="page_actual_firmas";
		$this->_view->route = $this->route;
		if(Session::getInstance()->get($this->namepages)){
			$this->pages = Session::getInstance()->get($this->namepages);
		} else {
			$this->pages = 20;
		}
		parent::init();
	}


	/**
     * Recibe la informacion y  muestra un listado de  firmas con sus respectivos filtros.
     *
     * @return void.
     */
	public function indexAction()
	{
		$title = "Administración de firmas";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;
		$this->filters();
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$filters =(object)Session::getInstance()->get($this->namefilter);
        $this->_view->filters = $filters;
		$filters = $this->getFilter();
		$order = "id DESC";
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

	/**
     * Genera la Informacion necesaria para editar o crear un  firma  y muestra su formulario
     *
     * @return void.
     */
	public function manageAction()
	{
		$this->_view->route = $this->route;
		$this->_csrf_section = "manage_firmas_".date("YmdHis");
		$this->_csrf->generateCode($this->_csrf_section);
		$this->_view->csrf_section = $this->_csrf_section;
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$id = $this->_getSanitizedParam("id");
		if ($id > 0) {
			$content = $this->mainModel->getById($id);
			if($content->id){
				$afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();
				$comiteModel = new Administracion_Model_DbTable_Comiteafiliacion();
				$userModel = new Administracion_Model_DbTable_Usuario();
				$general=$this->_view->general=$comiteModel->getList("id_afiliacion='$content->afiliacion' AND comite_aprobacion='1' AND comite_tipo='1'","id DESC")[0];
				$general2=$this->_view->general2=$comiteModel->getList("id_afiliacion='$content->afiliacion' AND comite_aprobacion='1' AND comite_tipo='2'","id DESC")[0];
				$general3=$this->_view->general3=$comiteModel->getList("id_afiliacion='$content->afiliacion' AND comite_aprobacion='1' AND comite_tipo='4'","id DESC")[0];
				$gerencia=$this->_view->gerencia=$comiteModel->getList("id_afiliacion='$content->afiliacion' AND comite_aprobacion='1' AND comite_tipo='3'","id DESC")[0];
				$userGeneral=$userModel->getById($general->comite_user_id);
				$userGeneral2=$userModel->getById($general2->comite_user_id);
				$userGeneral3=$userModel->getById($general3->comite_user_id);
				$userGerencia=$userModel->getById($gerencia->comite_user_id);
				$this->_view->nombreGeneral=$userGeneral->user_names;
				$this->_view->nombreGeneral2=$userGeneral2->user_names;
				$this->_view->nombreGeneral3=$userGeneral3->user_names;
				$this->_view->nombreGerencia=$userGerencia->user_names;
				$afiliacionesGrupofamiliarModel = new Administracion_Model_DbTable_Afiliaciongrupofamiliar();
				$ciudadModel = new Administracion_Model_DbTable_Ciudad();
				$this->_view->ciudades = $ciudadModel->getList(""," nombre ASC ");
				$this->_view->afiliacion=$afiliacionesModel->getList("id='$content->afiliacion'","")[0];
				$this->_view->afiliacionGf=$afiliacionesGrupofamiliarModel->getList("afiliacion='$content->afiliacion'","");
				$this->_view->content=$content;

			}
		} else {
			$this->_view->routeform = $this->route."/insert";
			$title = "Crear firma";
			$this->getLayout()->setTitle($title);
			$this->_view->titlesection = $title;
		}
	}

	/**
     * Inserta la informacion de un firma  y redirecciona al listado de firmas.
     *
     * @return void.
     */
	public function insertAction(){
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {	
			$data = $this->getData();
			$id = $this->mainModel->insert($data);
			
			$data['id']= $id;
			$data['log_log'] = print_r($data,true);
			$data['log_tipo'] = 'CREAR FIRMA';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);
		}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe un identificador  y Actualiza la informacion de un firma  y redirecciona al listado de firmas.
     *
     * @return void.
     */
	public function updateAction(){
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {
			$id = $this->_getSanitizedParam("id");
			$content = $this->mainModel->getById($id);
			if ($content->id) {
				$data = $this->getData();
					$this->mainModel->update($data,$id);
			}
			$data['id']=$id;
			$data['log_log'] = print_r($data,true);
			$data['log_tipo'] = 'EDITAR FIRMA';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe un identificador  y elimina un firma  y redirecciona al listado de firmas.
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
					$data['log_tipo'] = 'BORRAR FIRMA';
					$logModel = new Administracion_Model_DbTable_Log();
					$logModel->insert($data); }
			}
		}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe la informacion del formulario y la retorna en forma de array para la edicion y creacion de Firmas.
     *
     * @return array con toda la informacion recibida del formulario.
     */
	private function getData()
	{
		$data = array();
		if($this->_getSanitizedParam("afiliacion") == '' ) {
			$data['afiliacion'] = '0';
		} else {
			$data['afiliacion'] = $this->_getSanitizedParam("afiliacion");
		}
		$data['fecha_firma'] = $this->_getSanitizedParam("fecha_firma");
		$data['ip'] = $this->_getSanitizedParam("ip");
		$data['firma'] = $this->_getSanitizedParam("firma");
		$data['font'] = $this->_getSanitizedParam("font");
		return $data;
	}
	/**
     * Genera la consulta con los filtros de este controlador.
     *
     * @return array cadena con los filtros que se van a asignar a la base de datos
     */
    protected function getFilter()
    {
    	$filtros = " 1 = 1";
        if (Session::getInstance()->get($this->namefilter)!="") {
            $filters =(object)Session::getInstance()->get($this->namefilter);
            if ($filters->afiliacion != '') {
                $filtros = $filtros." AND afiliacion LIKE '%".$filters->afiliacion."%'";
            }
            if ($filters->fecha_firma != '') {
                $filtros = $filtros." AND fecha_firma LIKE '%".$filters->fecha_firma."%'";
            }
            if ($filters->ip != '') {
                $filtros = $filtros." AND ip LIKE '%".$filters->ip."%'";
            }
            if ($filters->firma != '') {
                $filtros = $filtros." AND firma LIKE '%".$filters->firma."%'";
            }
            if ($filters->font != '') {
                $filtros = $filtros." AND font LIKE '%".$filters->font."%'";
            }
		}
        return $filtros;
	}
	function enviarageneralAction(){

		$afiliacionModel = new Administracion_Model_DbTable_Afiliacion();
		$firmaModel = new Administracion_Model_DbTable_Firmas();
		$id = $this->_getSanitizedParam("id");
		$firmas=$firmaModel->getById($id);
		$this->_view->id = $id;
		$this->_view->numero = $numero = str_pad($firmas->afiliacion,6,"0",STR_PAD_LEFT);

		$emailModel = new Core_Model_Mail();
		$asunto = " Solicitud aprobación afiliacion".$numero."";
		$content = "<br>Estimado(a) usuario. la solicitud de afiliación WEB".$numero." requiere de su validación: ";

		
		$hash = md5(date("Y-m-d").$firmas->afiliacion);

		$userModel = new Administracion_Model_DbTable_Usuario();
		$aprobadores = $userModel->getList(" user_level='12' ","");
		foreach ($aprobadores as $key => $value) {
			
			$email = $value->user_email;
			$user_id = $value->user_id;
			$codificado = base64_encode($user_id);
			$codificado = str_replace("=","_", $codificado);
	        //envio
			$content1 = $content."<br><br><br>Por favor utilice el siguiente enlace para revisar la solicitud de afiliación: <a href='http://fesdiscreditos.omegasol.tk/page/general/index?id=".$firmas->afiliacion."&e=".$hash."&f=".$id."&i=".$codificado."'><button type='button' class='btn btn-primary' style='background:#0084C9; color:#FFFFFF; padding:5px 10px;'>Ingresar</button></a>";

			$emailModel->getMail()->ClearAllRecipients();
	        $emailModel->getMail()->setFrom("notificaciones@fesdis.com.co", "Notificaciones Sistema de afiliaciones");
	        $emailModel->getMail()->addBCC("desarrollo5@omegawebsystems.com");
			$emailModel->getMail()->addAddress("".$email);

	        $emailModel->getMail()->Subject = $asunto;
	        $emailModel->getMail()->msgHTML($content1);
	        $emailModel->getMail()->AltBody = $content;
			if($emailModel->sed())
        header("Location:/administracion/firmas/generalenviado/");
        }
		

	}

	function enviarageneral2Action(){
		$afiliacionModel = new Administracion_Model_DbTable_Afiliacion();
		$firmaModel = new Administracion_Model_DbTable_Firmas();
		$id = $this->_getSanitizedParam("id");
		$firmas=$firmaModel->getById($id);
		$this->_view->id = $id;
		$this->_view->numero = $numero = str_pad($firmas->afiliacion,6,"0",STR_PAD_LEFT);

		$emailModel = new Core_Model_Mail();
		$asunto = " Solicitud aprobación afiliacion".$numero."";
		$content = "<br>Estimado(a) usuario. la solicitud de afiliación WEB".$numero." requiere de su validación: ";

		
		$hash = md5(date("Y-m-d").$firmas->afiliacion);

		$userModel = new Administracion_Model_DbTable_Usuario();
		$aprobadores = $userModel->getList(" user_level='12' ","");
		foreach ($aprobadores as $key => $value) {
			$email = $value->user_email;
			$user_id = $value->user_id;
			$codificado = base64_encode($user_id);
			$codificado = str_replace("=","_", $codificado);


	        //envio
			$content1 = $content."<br><br><br>>Por favor utilice el siguiente enlace para revisar la solicitud de afiliación: <a href='http://fesdiscreditos.omegasol.tk/page/general2/index?id=".$firmas->afiliacion."&e=".$hash."&f=".$id."&i=".$codificado."'><button type='button' class='btn btn-primary' style='background:#0084C9; color:#FFFFFF; padding:5px 10px;'>Ingresar</button></a>";

			$emailModel->getMail()->ClearAllRecipients();
	        $emailModel->getMail()->setFrom("notificaciones@fesdis.com.co", "Notificaciones Sistema de afiliaciones");
	        $emailModel->getMail()->addBCC("desarrollo5@omegawebsystems.com");
			$emailModel->getMail()->addAddress("".$email);

	        $emailModel->getMail()->Subject = $asunto;
	        $emailModel->getMail()->msgHTML($content1);
	        $emailModel->getMail()->AltBody = $content;
	        $emailModel->sed();
	        //envio
        }

        header("Location:/administracion/firmas/general2enviado/");

	}
	function enviaragerenciaAction(){

		$afiliacionModel = new Administracion_Model_DbTable_Afiliacion();
		$firmaModel = new Administracion_Model_DbTable_Firmas();
		$id = $this->_getSanitizedParam("id");
		$firmas=$firmaModel->getById($id);
		$this->_view->id = $id;
		$this->_view->numero = $numero = str_pad($firmas->afiliacion,6,"0",STR_PAD_LEFT);

		$emailModel = new Core_Model_Mail();
		$asunto = " Solicitud aprobación afiliacion".$numero."";
		$content = "<br>Estimado(a) usuario. la solicitud de afiliación WEB".$numero." requiere de su aprobación: ";

		

		$hash = md5(date("Y-m-d").$firmas->afiliacion);
		$userModel = new Administracion_Model_DbTable_Usuario();
		$aprobadores = $userModel->getList(" user_level='8' ","");
		foreach ($aprobadores as $key => $value) {
			$email = $value->user_email;
			$user_id = $value->user_id;
			$codificado = base64_encode($user_id);
			$codificado = str_replace("=","_", $codificado);


	        //envio
			$content1 = $content."<br><br><br>Por favor utilice el siguiente enlace para indicar su aprobación: <a href='http://fesdiscreditos.omegasol.tk/page/gerenciaAfiliaciones/index?id=".$firmas->afiliacion."&e=".$hash."&f=".$id."&i=".$codificado."'><button type='button' class='btn btn-primary' style='background:#0084C9; color:#FFFFFF; padding:5px 10px;'>Ingresar</button></a>";

			$emailModel->getMail()->ClearAllRecipients();
	        $emailModel->getMail()->setFrom("notificaciones@fesdis.com.co", "Notificaciones Sistema de afiliaciones");
	        $emailModel->getMail()->addBCC("desarrollo5@omegawebsystems.com");
			$emailModel->getMail()->addAddress("".$email);

	        $emailModel->getMail()->Subject = $asunto;
	        $emailModel->getMail()->msgHTML($content1);
	        $emailModel->getMail()->AltBody = $content;
	        $emailModel->sed();
	        //envio
        }

        header("Location:/administracion/firmas/gerenciaenviado/");

	}
	function enviarageneral3Action(){

		$afiliacionModel = new Administracion_Model_DbTable_Afiliacion();
		$firmaModel = new Administracion_Model_DbTable_Firmas();
		$id = $this->_getSanitizedParam("id");
		$firmas=$firmaModel->getById($id);
		$this->_view->id = $id;
		$this->_view->numero = $numero = str_pad($firmas->afiliacion,6,"0",STR_PAD_LEFT);

		$emailModel = new Core_Model_Mail();
		$asunto = " Solicitud aprobación afiliacion".$numero."";
		$content = "<br>Estimado(a) usuario. la solicitud de afiliación WEB".$numero." requiere de su validación: ";

		

		$hash = md5(date("Y-m-d").$firmas->afiliacion);
		$userModel = new Administracion_Model_DbTable_Usuario();
		$aprobadores = $userModel->getList(" user_level='14' ","");
		foreach ($aprobadores as $key => $value) {
			$email = $value->user_email;
			$user_id = $value->user_id;
			$codificado = base64_encode($user_id);
			$codificado = str_replace("=","_", $codificado);


	        //envio
			$content1 = $content."<br><br><br>>Por favor utilice el siguiente enlace para revisar la solicitud de afiliación: <a href='http://fesdiscreditos.omegasol.tk/page/general3/index?id=".$firmas->afiliacion."&e=".$hash."&f=".$id."&i=".$codificado."'><button type='button' class='btn btn-primary' style='background:#0084C9; color:#FFFFFF; padding:5px 10px;'>Ingresar</button></a>";

			$emailModel->getMail()->ClearAllRecipients();
	        $emailModel->getMail()->setFrom("notificaciones@fesdis.com.co", "Notificaciones Sistema de afiliaciones");
	        $emailModel->getMail()->addBCC("desarrollo5@omegawebsystems.com");
			$emailModel->getMail()->addAddress("".$email);

	        $emailModel->getMail()->Subject = $asunto;
	        $emailModel->getMail()->msgHTML($content1);
	        $emailModel->getMail()->AltBody = $content;
	        $emailModel->sed();
	        //envio
        }

        header("Location:/administracion/firmas/general3enviado/");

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
					$parramsfilter['afiliacion'] =  $this->_getSanitizedParam("afiliacion");
					$parramsfilter['fecha_firma'] =  $this->_getSanitizedParam("fecha_firma");
					$parramsfilter['ip'] =  $this->_getSanitizedParam("ip");
					$parramsfilter['firma'] =  $this->_getSanitizedParam("firma");
					$parramsfilter['font'] =  $this->_getSanitizedParam("font");Session::getInstance()->set($this->namefilter, $parramsfilter);
        }
        if ($this->_getSanitizedParam("cleanfilter") == 1) {
            Session::getInstance()->set($this->namefilter, '');
            Session::getInstance()->set($this->namepageactual,1);
        }
	}
	function generalenviadoAction(){

	}
	function general2enviadoAction(){

	}
	function general3enviadoAction(){

	}
	function gerenciaenviadoAction(){

	}
}