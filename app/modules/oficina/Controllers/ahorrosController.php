<?php

/**
*
*/
class Oficina_ahorrosController extends Oficina_mainController
{
	public $botonpanel = 34;

    public $mainModel;

    protected $route;

    protected $_csrf_section = "oficina_ahorros";

    public function init()
	{
		$this->mainModel = new Administracion_Model_DbTable_Ahorros();
		$this->route = "/oficina/ahorros";
		$this->_view->route = $this->route;
		parent::init();
	}

	public function indexAction()
	{   
        $title = "Solicitud de Ahorros";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;

		$this->_view->inv_valor = $this->_getSanitizedParam("inv_valor");
		$this->_view->ahorrostipo_id = $this->_getSanitizedParam("ahorrostipo_id");
		$this->_view->ahorros_duracion = $this->_getSanitizedParam("inv_dias");
		
        $this->_view->route = $this->route;
        $this->_csrf_section = "oficina_ahorros_".date("YmdHis");
		$this->_csrf->generateCode($this->_csrf_section);
		$this->_view->csrf_section = $this->_csrf_section;
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];

        $ciudadModel = new Administracion_Model_DbTable_Ciudades();
        $this->_view->ciudades = $ciudadModel->getList(""," Municipio ASC ");

        $this->_view->lista_tipos = $this->getTipos();

	}

    public function insertAction(){
		
        $this->setLayout('blanco');

        $firmaModel = new Administracion_Model_DbTable_Ahorrosfirma();
        $modulosModel = new Administracion_Model_DbTable_Modulos();
        $userModel = new Administracion_Model_DbTable_Usuario(); 

		$csrf = $this->_getSanitizedParam("csrf");

		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {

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

			
            // Registra la solicitud
            $data = $this->getData();
            $id = $this->mainModel->insert($data);

            // Registra la Firma
            $dataFirma = $this->getDataFirma();
            $dataFirma["ahorrosfirma_ahorros"] = $id;
            $dataFirma["ahorrosfirma_tipo"] = '1';
            $id_firma = $firmaModel->insert($dataFirma);

            // Notifica por correo
            $numero = str_pad($id, 6, "0", STR_PAD_LEFT);
            $codificado = base64_encode($data["ahorros_user"]);
            $codificado = str_replace("=", "_", $codificado);

            $hash = md5("OMEGA" . $id);
            $enlace = "https://fesdis.com.co/administracion/ahorros/manage?id=" . $id . "&e=" . $hash . "&i=" . $codificado . "'";
            $asunto = "Solicitud Creación o Modificación de Ahorros No. ".$numero;
            $content = 'La solicitud creación o modificación de ahorros No. '.$numero.' requiere de su validación:<br> Por favor ingrese al siguiente enlace y valide la solicitud<br>';

            $dataAf = new stdClass();
            $dataAf->enlace = $enlace;
            $dataAf->asunto = $asunto;
            $dataAf->content = $content;
            $dataAf->correo = $correosRRHH;
			
			$data["notifica"] = $correosRRHH;
 
            $sendingemail = new Core_Model_Sendingemail($this->_view);
            $sendingemail->notificaAhorros($dataAf);

            $data['ahorros_id']= $id;
			$data['log_log'] = print_r($data,true);
			$data['log_tipo'] = 'CREAR SOLICITUD AHORRO';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);
			
			header('Location: /oficina/solicitudauxilios/resultado?res=1&tp=2');
			
		} else {
			header('Location: /oficina/solicitudauxilios/resultado?res=2&tp=2');
		}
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
	
	public function listarAction(){

        header('Content-Type:application/json');
		$this->setLayout('blanco');
		
        $ahorro = new Administracion_Model_DbTable_Ahorros();
	    $documento = $this->_getSanitizedParam("documento");
	    $lista = $ahorro->getList(" ahorros_documento = '".$documento."' AND ahorros_validacion = 1 ","");
		$tipos = $this->getTipos();
		
		foreach ($lista as $valor) {
			$valor->ahorrostipo_nombre = $tipos[$valor->ahorros_tipo]->ahorrostipo_nombre;
		}
		
        $respuesta["listado"] = $lista;

		echo json_encode($respuesta);
    }
	
    public function vermasAction(){

        header('Content-Type:application/json');
		$this->setLayout('blanco');
		
        $tipos = new Administracion_Model_DbTable_Ahorros();
	    $ahorrostipo_id = $this->_getSanitizedParam("ahorrostipo_id");
	    $mas = $tipos->getListTipoAll(" ahorrostipo_id = $ahorrostipo_id ","")[0];

        $respuesta["tipo"] = $mas->ahorrostipo_nombre;
        $respuesta["mas"] = $mas->ahorrostipo_descripcion;
		$respuesta["ahorrostipo_id"] = $mas->ahorrostipo_id;
		$respuesta["ahorrostipo_tipovalor"] = $mas->ahorrostipo_tipovalor;
		$respuesta["ahorrostipo_minimo"] = $mas->ahorrostipo_minimo;
		$respuesta["ahorrostipo_porcentaje"] = $mas->ahorrostipo_porcentaje;
		$respuesta["ahorrostipo_interes"] = $mas->ahorrostipo_interes;
		$respuesta["ahorrostipo_duracion"] = $mas->ahorrostipo_duracion;		

		echo json_encode($respuesta);

    }

    public function validarAction()
	{

		header('Content-Type:application/json');
		$this->setLayout('blanco');
		
		$codigoAleatorio = $this->generarCodigoAleatorio();

		$userModel = new Page_Model_DbTable_Usuario();
		$id = Session::getInstance()->get("kt_oficina_login_id");
		
		$usuario = $userModel->getById($id);

		$email = $usuario->user_email;
		$emailCorreo = $usuario->user_email;
		$email = explode('@', $email);
		$email[0] = substr($email[0], 0, 5) . '***';
		$email = implode('@', $email);

		$userModel->editField($id, "user_codigo", $codigoAleatorio);

        $respuesta["codigo"] = $codigoAleatorio;
        $respuesta["correo"] = $email;
		
		$dataMail = new stdClass();
		$dataMail->nombre = $usuario->user_names;
		$dataMail->correo = $email;
		$dataMail->codigo = $codigoAleatorio;

		// Crear una instancia del modelo de envío de correo electrónico
		$mailModel = new Core_Model_Sendingemail($this->_view);

		// Enviar correo de recuperación y almacenar el resultado
		$mail = $mailModel->validaruser($dataMail);
		if ($mail == 1) {
			$this->_view->success = "Código enviado correctamente";
		} else {

			Session::getInstance()->set("error_data", "Lo sentimos, ocurrió un error al enviar el correo");
		}
		
		echo json_encode($respuesta);
		exit;

	}

    public function validarcodigoAction()
	{
		$this->setLayout('blanco');
		// Obtenemos el cuerpo de la solicitud POST en formato JSON
		$json_data = file_get_contents('php://input');

		// Decodificamos los datos JSON en un array asociativo
		$data = json_decode($json_data, true);

		// Verificamos si los datos se decodificaron correctamente
		if ($data === null) {
			http_response_code(400); // Error de solicitud incorrecta
			echo json_encode(array('error' => 'Datos JSON no válidos'));
			exit;
		}

        // Accedemos a los datos recibidos
		$codigo = $data['codigo'] ?? null;
		$idUsuario = $data['id_usuario'] ?? null;

		$userModel = new Page_Model_DbTable_Usuario();
		$bloqueosModel = new Administracion_Model_DbTable_Bloqueos();
		$usuario = $userModel->getById($idUsuario);


		$infoBloqueo = $bloqueosModel->getList("bloqueo_usuario = '$idUsuario'", "bloqueo_id DESC")[0];
		$intentos = (int) $infoBloqueo->bloqueo_intentosfallidos;
		$fechaUltimoIntento = $infoBloqueo->bloqueo_fechaintento;
		// Convertir la fecha del último intento a un objeto DateTime
		$fechaUltimoIntento = new DateTime($fechaUltimoIntento);
		// Obtener la fecha y hora actual
		$fechaActual = new DateTime();

		// Calcular la diferencia entre las fechas
		$diferencia = $fechaActual->getTimestamp() - $fechaUltimoIntento->getTimestamp();

		if ($intentos >= 3 && $diferencia <= 1800) {
			$response = [
				"success" => false,
				'titulo' => 'Aviso',
				"msg" => "Ha superado el número máximo de intentos fallidos, por favor intente en 30 minutos",
			];
			// Devolver la respuesta como JSON
			echo json_encode($response);
			exit;
		}


		/* 7MJ8z5 */
		if ($usuario->user_codigo != $codigo) {


			$dataBloqueo = [];
			$dataBloqueo["bloqueo_usuario"] = $idUsuario;
			$dataBloqueo['bloqueo_intentosfallidos'] = $this->getIntentos($idUsuario);
			$bloqueosModel->insert($dataBloqueo);

			// Si no se encuentra ningún usuario con esa cédula
			$response = [
				"success" => false,
				'titulo' => 'Código incorrecto',
				'msg' => 'El código ingresado es incorrecto, valida tu correo electrónico e ingresa el código que hemos enviado. Recuerda que tiens 3 intentos para ingresar el código',
			];
			echo json_encode($response);
			exit;


		}
		if ($usuario->user_codigo === $codigo) {
			$this->deletIntentos($idUsuario);
			$response = [
				"success" => true,
				'titulo' => 'Listo',
				'msg' => 'El código ingresado es correcto. La solicitud sera enviada, pronto nos contactaremos contigo.',
				"certificado" => $usuario->user_certificado,
			];
			echo json_encode($response);
			exit;
		}

		echo json_encode($data);

	}

    public function deletIntentos($idUsuario)
	{
		$bloqueosModel = new Administracion_Model_DbTable_Bloqueos();

		//borrar registros de bloqueo para iniciar desde 0 la proxima vez que se equivoque
		$infoBloqueo = $bloqueosModel->getList("bloqueo_usuario = '$idUsuario'", "bloqueo_id DESC");
		if (count($infoBloqueo) > 0) {
			foreach ($infoBloqueo as $info) {
				$bloqueosModel->deleteRegister($info->bloqueo_id);
			}
		}
	}

	public function getIntentos($cedula)
	{
		$bloqueosModel = new Administracion_Model_DbTable_Bloqueos();

		$infoBloqueo = $bloqueosModel->getList("bloqueo_usuario = '$cedula'", "bloqueo_id DESC")[0];

		$intento = $infoBloqueo->bloqueo_intentosfallidos ?? 0;

		$intento = $intento + 1;

		// Devolver el consecutivo obtenido
		return $intento;
	}

    function generarCodigoAleatorio()
	{
		$caracteres = '0123456789';
		$longitud = 6;
		$codigo = '';

		for ($i = 0; $i < $longitud; $i++) {
			$codigo .= $caracteres[rand(0, strlen($caracteres) - 1)];
		}

		return $codigo;
	}

    public function getData() {

        $data = array();
        $data["ahorros_fecha"] = $this->_getSanitizedParam("ahorros_fecha");
        $data["ahorros_ciudad"] = $this->_getSanitizedParam("ahorros_ciudad");
        $data["ahorros_solicitud"] = $this->_getSanitizedParam("ahorros_solicitud");
        $data["ahorros_tipo"] = $this->_getSanitizedParam("ahorros_tipo");
        $data["ahorros_valor"] = $this->_getSanitizedParam("ahorros_valor");
        $data["ahorros_descuento1"] = $this->_getSanitizedParam("ahorros_descuento1");
        $data["ahorros_descuento2"] = $this->_getSanitizedParam("ahorros_descuento2");
        $data["ahorros_descuento3"] = $this->_getSanitizedParam("ahorros_descuento3");
        $data["ahorros_mes"] = $this->_getSanitizedParam("ahorros_mes");
        $data["ahorros_ano"] = $this->_getSanitizedParam("ahorros_ano");
        $data["ahorros_detalle"] = $this->_getSanitizedParam("ahorros_detalle");
        $data["ahorros_autoriza"] = $this->_getSanitizedParam("ahorros_autoriza");
        $data["ahorros_nombre"] = $this->_getSanitizedParam("ahorros_nombre");
        $data["ahorros_documento"] = $this->_getSanitizedParam("ahorros_documento");
        $data["ahorros_correo"] = $this->_getSanitizedParam("ahorros_correo");
        $data["ahorros_celular"] = $this->_getSanitizedParam("ahorros_celular");
        $data["ahorros_user"] = $this->_getSanitizedParam("ahorros_user");
        $data["ahorros_validacion"] = "0";
		$data["ahorros_duracion"] = $this->_getSanitizedParam("ahorros_duracion");

        return $data;

    }

    public function getDataFirma() {

        $data = array();
        $data["ahorrosfirma_firma"] = $this->_getSanitizedParam("ahorros_firma");
        $data["ahorrosfirma_font"] = $this->_getSanitizedParam("font-input");

        return $data;

    }

}