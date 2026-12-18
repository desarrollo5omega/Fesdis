<?php

/**
*
*/
class Oficina_solretiroController extends Oficina_mainController
{
	public $botonpanel = 2;

    public $ahorrosModel;

    public $mainModel;

    protected $route;

    protected $_csrf_section = "oficina_solretiro";

    public function init()
	{
		$this->mainModel = new Administracion_Model_DbTable_Solretiro();
		$this->route = "/oficina/solretiro";
		$this->_view->route = $this->route;
		parent::init();
	}

	public function indexAction()
	{   

        $title = "Solicitud de retiro definitivo";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;

        $this->_view->route = $this->route;
        $this->_csrf_section = "oficina_solretiro_".date("YmdHis");
		$this->_csrf->generateCode($this->_csrf_section);
		$this->_view->csrf_section = $this->_csrf_section;
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];

        $ciudadModel = new Administracion_Model_DbTable_Ciudades();
        $this->_view->ciudades = $ciudadModel->getList(""," Municipio ASC ");
        
        $user = $_SESSION["kt_oficina_login_user"];
        $email = $_SESSION["kt_oficina_login_email"];

        $this->_view->existe = $this->mainModel->getList(" sol_doc = '$user' AND sol_correo = '$email' ","");
	}

    public function insertAction(){
		
        $this->setLayout('blanco');

		$csrf = $this->_getSanitizedParam("csrf");

		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {

            $data = $this->getData();
            $id = $this->mainModel->insert($data);
            $numero = $data["sol_doc"];

            $dataAf = new stdClass();
            $dataAf->asunto = "Solicitud de retiro definitivo - ".$numero;
            $dataAf->content = "Se ha generado una solictud para el retiro definitivo del asociado " .$numero.", por favor ingrese al siguente link y valide esta solicitud";
            $dataAf->correo_rrhh = "desarrollo5@omegawebsystems.com";
            $dataAf->enlace = "https://fesdis.com.co/administracion/solretiro/manage?id=".$id;

            $sendingemail = new Core_Model_Sendingemail($this->_view);
            $userModuloModel = new Administracion_Model_DbTable_Modulos();
            $userModel = new Administracion_Model_DbTable_Usuario();

            // Notificar a todo usuario con el permiso de retiros (user_mod_mod = 50) activo
            $listarUser = $userModuloModel->getListPermisos(" user_mod_mod = '50' ","");
            $correosEnviados = [];

            foreach ($listarUser as $encargado) {

                $infoUser = $userModel->getList(" user_id = '".$encargado->user_mod_user."' ","")[0];

                if (!$infoUser) continue;

                $correo = trim(strtolower($infoUser->user_email));

                if (in_array($correo, $correosEnviados)) continue;

                $correosEnviados[] = $correo;

                $dataEncargado = clone $dataAf;
                $dataEncargado->correo = $correo;

                $sendingemail->notificaRetiro($dataEncargado);
            }
		}

        header('Location: /oficina/solicitudauxilios/resultado?res=2&tp=4');
    }

    public function getData() {
        
        $data = array();

        $data['sol_fecha'] = $this->_getSanitizedParam("sol_fecha");
        $data['sol_ciudad'] = $this->_getSanitizedParam("sol_ciudad");
        $data['sol_motivo'] = $this->_getSanitizedParam("sol_motivo");
        $data['sol_descripcion'] = $this->_getSanitizedParam("sol_descripcion");
        $data['sol_nombre'] = $this->_getSanitizedParam("sol_nombre");
        $data['sol_doc'] = $this->_getSanitizedParam("sol_doc");
        $data['sol_correo'] = $this->_getSanitizedParam("sol_correo");
        $data['sol_celular'] = $this->_getSanitizedParam("sol_celular");
        $data['sol_dependencia'] = $this->_getSanitizedParam("sol_dependencia");
        $data['sol_banco'] = $this->_getSanitizedParam("sol_banco");
        $data['sol_nocuenta'] = $this->_getSanitizedParam("sol_nocuenta");
        $data['sol_tipocuenta'] = $this->_getSanitizedParam("sol_tipocuenta");
        $data['firma'] = $this->_getSanitizedParam("firma");
        $data['sol_firma'] = $this->_getSanitizedParam("sol_firma");

        return $data;

    }

}