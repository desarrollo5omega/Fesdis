<?php
class Cliente_registroController extends Cliente_mainController
{


    public $botonpanel = 34;

    public $mainModel;

    protected $route;

    protected $_csrf_section = "cliente_registro";

    public function init()
	{
		$this->mainModel = new Administracion_Model_DbTable_Cliente();
		$this->route = "/cliente/registro";
		$this->_view->route = $this->route;
		parent::init();
	}


	public function indexAction()
	{

		$this->setLayout('cliente_panel');
		$header = $this->_view->getRoutPHP('modules/cliente/Views/partials/botonera2.php');
		$this->getLayout()->setData("header",$header);

        $departamentosModel = new Administracion_Model_DbTable_Departamentos();
        $this->_view->departamentos = $departamentosModel->getList("", "Description ASC");
        $ciudadModel = new Administracion_Model_DbTable_Ciudades();
        $this->_view->ciudades = $ciudadModel->getList("Municipio!=''", " Municipio ASC ");
        $userModel = new Administracion_Model_DbTable_Usuario();
		$this->_view->entrevistadores = $userModel->getList("user_level='3' AND user_state = '1' "," user_names ASC");



        $this->_view->route = $this->route;
        $this->_csrf_section = "cliente_registro_".date("YmdHis");
		$this->_csrf->generateCode($this->_csrf_section);
		$this->_view->csrf_section = $this->_csrf_section;
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];

	}

    public function insertAction(){
		
        $this->setLayout('blanco');

		$csrf = $this->_getSanitizedParam("csrf");

		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {
            $data = $this->getData();
            
            
            $uploadDocument = new Core_Model_Upload_Document();
            
            
			if ($_FILES['cliente_archivo_camara']['name'] != '') {
			    $data['cliente_archivo_camara'] = $uploadDocument->upload("cliente_archivo_camara");
			}
			if ($_FILES['cliente_archivo_rut']['name'] != '') {
			    $data['cliente_archivo_rut'] = $uploadDocument->upload("cliente_archivo_rut");
			}
			if ($_FILES['cliente_archivo_cc']['name'] != '') {
			    $data['cliente_archivo_cc'] = $uploadDocument->upload("cliente_archivo_cc");
			}
            if ($_FILES['cliente_archivo_balance']['name'] != '') {
			    $data['cliente_archivo_balance'] = $uploadDocument->upload("cliente_archivo_balance");
			}
			if ($_FILES['cliente_archivo_certificados']['name'] != '') {
			    $data['cliente_archivo_certificados'] = $uploadDocument->upload("cliente_archivo_certificados");
			}
			if ($_FILES['cliente_archivo_certificacion']['name'] != '') {
			    $data['cliente_archivo_certificacion'] = $uploadDocument->upload("cliente_archivo_certificacion");
			}
            
            
            $id_cliente = $this->mainModel->insert($data);

            $cliente_servicio = $_POST["cliente_servicio"];
            $data_servicios = array();
            foreach ($cliente_servicio as $valor_s){
                $data_servicios["cliente_servicios_cliente"] = $id_cliente;
                $data_servicios["cliente_servicios_name"] = $valor_s;
                $this->mainModel->insert_servicios($data_servicios);
            }

            $cliente_referencia_empresa = $_POST["cliente_referencia_empresa"];
            $cliente_referencia_direccion = $_POST["cliente_referencia_direccion"];
            $cliente_referencia_ciudad = $_POST["cliente_referencia_ciudad"];
            $cliente_referencia_telefono = $_POST["cliente_referencia_telefono"];
            $data_referencia = array();
            for ($i = 0; $i < count($cliente_referencia_empresa); $i++) {
                $data_referencia["cliente_referencia_cliente"] = $id_cliente;
                $data_referencia["cliente_referencia_empresa"] = $cliente_referencia_empresa[$i];
                $data_referencia["cliente_referencia_direccion"] = $cliente_referencia_direccion[$i];
                $data_referencia["cliente_referencia_ciudad"] = $cliente_referencia_ciudad[$i];
                $data_referencia["cliente_referencia_telefono"] = $cliente_referencia_telefono[$i];
                $this->mainModel->insert_referencia($data_referencia);
            }
            
            
            $numero = str_pad($id_cliente, 6, "0", STR_PAD_LEFT);
            $asunto = "Solicitud Registro de Proveedores y Contratistas No.".$numero;
            $contenido = "Se ha generado una solicitud para el ingreso al registro de proveedores y contratistas por parte de <b>".$data['cliente_nombre']."</b>, por favor ingrese al siguente link y valide esta solicitud";
            $enlace = "https://fesdis.com.co/administracion/clientes/manage?id=".$id_cliente;
            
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
            $dataAf->enlace = $enlace;
            
            $sendingemail = new Core_Model_Sendingemail($this->_view);
            $sendingemail->notificaCliente($dataAf);
            
            
            header('Location: /cliente/registro/resultado/?res=1');
        } else {
            header('Location: /cliente/registro/resultado/?res=2');
        }
    }

    public function resultadoAction(){
		$title = "Registro creado";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;
        $this->setLayout('cliente_panel');
		$header = $this->_view->getRoutPHP('modules/cliente/Views/partials/botonera2.php');
		$this->getLayout()->setData("header",$header);
    }

    public function buscarCiudadAction()
    {
        header('Content-Type:application/json');
        $this->setLayout('blanco');
        $respuesta = array();
        $departamento = $this->_getSanitizedParam('departamento');
        $ciudadesModel = new Administracion_Model_DbTable_Ciudades();
        $ciudades = $ciudadesModel->getList("StateId='" . $departamento . "'", "");

        foreach ($ciudades as $key => $value) {
        $respuesta[$key]["CityId"] = $value->CityId;
        $respuesta[$key]["Municipio"] = utf8_encode($value->Municipio);
        }
        //$respuesta2["p"]="hola";

        echo json_encode($respuesta);
    }

    public function getData(){
        $data = array();
        $data["cliente_fecha"] = $this->_getSanitizedParam('cliente_fecha');
        $data["cliente_ingreso"] = $this->_getSanitizedParam('cliente_ingreso');
        $data["cliente_departamento"] = $this->_getSanitizedParam('cliente_departamento');
        $data["cliente_ciudad"] = $this->_getSanitizedParam('cliente_ciudad');
        $data["solicitud_asignado"] = $this->_getSanitizedParam('solicitud_asignado');
        $data["cliente_nombre"] = $this->_getSanitizedParam('cliente_nombre');
        $data["cliente_documento"] = $this->_getSanitizedParam('cliente_documento');
        $data["cliente_direccion"] = $this->_getSanitizedParam('cliente_direccion');
        $data["cliente_telefono"] = $this->_getSanitizedParam('cliente_telefono');
        $data["cliente_celular"] = $this->_getSanitizedParam('cliente_celular');
        $data["cliente_objetivo"] = $this->_getSanitizedParam('cliente_objetivo');
        $data["cliente_ciiu"] = $this->_getSanitizedParam('cliente_ciiu');
        $data["cliente_servicio_otro"] = $this->_getSanitizedParam('cliente_servicio_otro');
        $data["cliente_representante"] = $this->_getSanitizedParam('cliente_representante');
        $data["cliente_representante_documento"] = $this->_getSanitizedParam('cliente_representante_documento');
        $data["cliente_representante_correo"] = $this->_getSanitizedParam('cliente_representante_correo');
        $data["cliente_representante_celular"] = $this->_getSanitizedParam('cliente_representante_celular');
        $data["cliente_representante"] = $this->_getSanitizedParam('cliente_representante');
        $data["cliente_representante_documento"] = $this->_getSanitizedParam('cliente_representante_documento');
        $data["cliente_representante_correo"] = $this->_getSanitizedParam('cliente_representante_correo');
        $data["cliente_representante_celular"] = $this->_getSanitizedParam('cliente_representante_celular');
        $data["cliente_contacto"] = $this->_getSanitizedParam('cliente_contacto');
        $data["cliente_contacto_documento"] = $this->_getSanitizedParam('cliente_contacto_documento');
        $data["cliente_contacto_correo"] = $this->_getSanitizedParam('cliente_contacto_correo');
        $data["cliente_contacto_celular"] = $this->_getSanitizedParam('cliente_contacto_celular');
        $data["cliente_autoretenedor"] = $this->_getSanitizedParam('cliente_autoretenedor');
        $data["cliente_autoretenedor_resolucion"] = $this->_getSanitizedParam('cliente_autoretenedor_resolucion');
        $data["cliente_contribuyente"] = $this->_getSanitizedParam('cliente_contribuyente');
        $data["cliente_contribuyente_resolucion"] = $this->_getSanitizedParam('cliente_contribuyente_resolucion');
        $data["cliente_responsable_ventas"] = $this->_getSanitizedParam('cliente_responsable_ventas');
        $data["cliente_retencion"] = $this->_getSanitizedParam('cliente_retencion');
        $data["cliente_regimen"] = $this->_getSanitizedParam('cliente_regimen');
        
        if ($this->_getSanitizedParam('cliente_pago')){
            $data["cliente_pago"] = $this->_getSanitizedParam('cliente_pago');    
        } else {
            $data["cliente_pago"] = $this->_getSanitizedParam('cliente_pago_otro');
        }

        $data["cliente_entidad"] = $this->_getSanitizedParam('cliente_entidad');
        $data["cliente_tipo_cuenta"] = $this->_getSanitizedParam('cliente_tipo_cuenta');
        $data["cliente_no_cuenta"] = $this->_getSanitizedParam('cliente_no_cuenta');

        return $data;
    }

}

?>