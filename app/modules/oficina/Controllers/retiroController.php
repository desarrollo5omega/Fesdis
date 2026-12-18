<?php

/**
*
*/
class Oficina_retiroController extends Oficina_mainController
{
	public $botonpanel = 2;

    public $ahorrosModel;

    public $mainModel;

    protected $route;

    protected $_csrf_section = "oficina_retiro";

    public function init()
	{
		$this->mainModel = new Administracion_Model_DbTable_Ahorrosretiro();
        $this->ahorrosModel = new Administracion_Model_DbTable_Ahorros();
		$this->route = "/oficina/retiro";
		$this->_view->route = $this->route;
		parent::init();
	}

	public function indexAction()
	{   

        $title = "Retiro de Ahorro";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;

        $this->_view->route = $this->route;
        $this->_csrf_section = "oficina_retiro_".date("YmdHis");
		$this->_csrf->generateCode($this->_csrf_section);
		$this->_view->csrf_section = $this->_csrf_section;
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];

        $ciudadModel = new Administracion_Model_DbTable_Ciudad();
        $this->_view->ciudades = $ciudadModel->getList(""," nombre ASC ");

        $user = Session::getInstance()->get("kt_oficina_login_user");

        $content = $this->ahorrosModel->getList(" ahorros_documento = '".$user."' AND ahorros_estado = '1' ","")[0];
        $this->_view->content = $content;

        $this->_view->lista_tipos = $this->getTipos();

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

    public function insertAction(){
		
        $this->setLayout('blanco');

		$csrf = $this->_getSanitizedParam("csrf");
		
		$firmaModel = new Administracion_Model_DbTable_Ahorrosfirma();
        $modulosModel = new Administracion_Model_DbTable_Modulos();
        $userModel = new Administracion_Model_DbTable_Usuario(); 

		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {

            $data = $this->getData();

            $this->mainModel->insert($data);
			
			$userAhorros = $modulosModel->getListPermisos("user_mod_mod = '36'", "");

			$correosRRHH = [];

			if ($userAhorros) {
				foreach ($userAhorros as $permiso) {

					// SI NO existe el id de usuario, saltar
					if (!$permiso->user_mod_user) {
						continue;
					}

					$id_usuario = $permiso->user_mod_user;

					// Obtener usuario
					$usuarios = $userModel->getList("user_id = " . $id_usuario, "");

					if ($usuarios && isset($usuarios[0])) {
						$usuario = $usuarios[0];

						if ($usuario->user_email) {
							$correosRRHH[] = $usuario->user_email;
						}
					}
				}
			}

			$correosRRHH = array_unique($correosRRHH);
			
			$id_retiro = $data['ahorrosretiro_ahorro'];
            $content = $this->ahorrosModel->getList(" ahorros_id = '$id_retiro' ","")[0];

            $numero = str_pad($content->ahorros_id, 6, "0", STR_PAD_LEFT);
            $asunto = "Solicitud Retiro de Ahorro No. ".$numero;
            $contenido = "Se ha generado una solictud para el retiro de ahorro No. " .$numero.", por favor ingrese al siguente link y valide esta solicitud";
            $enlace = "https://fesdis.com.co/administracion/ahorrosretiro/manage?id=".$content->ahorros_id;

            $dataAf = new stdClass();
            $dataAf->asunto = $asunto;
            $dataAf->content = $contenido;
            $dataAf->correo = $correosRRHH;
            $dataAf->enlace = $enlace;
        
            $sendingemail = new Core_Model_Sendingemail($this->_view);
            $sendingemail->notificaAhorros($dataAf);
			
			
			$contenido = "Has generado una solicitud para el retiro de ahorro No. {$numero}. Esta se encuentra en estudio; será validada y nos comunicaremos contigo.";
			$dataRt = new stdClass();
            $dataRt->asunto = $asunto;
            $dataRt->content = $contenido;
            $dataRt->unique = $content->ahorros_correo;
            $dataRt->enlace = "";
			$sendingemail->notificaAhorros($dataRt);
			
			$this->ahorrosModel->editField($id_retiro, "ahorros_validacion", "3");
		}

        header('Location: /oficina/solicitudauxilios/resultado?res=3&tp=2');
    }

    public function getData() {
        
        $data = array();

        $data['ahorrosretiro_ahorro'] = $this->_getSanitizedParam("ahorrosretiro_ahorro");
        $data['ahorrosretiro_fecha'] = $this->_getSanitizedParam("ahorrosretiro_fecha");

        return $data;

    }

}