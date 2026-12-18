<?php 

/**
*
*/

class Page_micuentaController extends Page_mainController
{

	public function indexAction()
	{
	    
	    header('Location: /oficina/');
		$this->_view->cuenta = $this->template->getContentseccion(13);
		
		if($_SESSION['kt_login_id']==""){
		    //header("/page/micuenta/login");
		}
		
		if($_GET['sesion']==1){
		    echo print_r($_SESSION);
		}
	
	}

    public function loginAction(){
        header('Location: /oficina/');
        $userModel = new Page_Model_DbTable_Usuario();
		$id = Session::getInstance()->get("kt_login_id","");
		$this->_view->buscar = $userModel->getById($id);
		$fechaactual = date('Y-m-d');
        $eventoModel = new Page_Model_DbTable_Boleteriaevento();
        $terminosModel = new Administracion_Model_DbTable_Terminos();
        $this->_view->boleta = $eventoModel->getList("'$fechaactual' < boleteriaevento_fechalimite	","orden ASC");
        $boletaModel = new Page_Model_DbTable_Boletaevento();
        $this->_view->tipoboleta = $boletaModel->getList("","orden ASC"); 
        $terminos = $terminosModel->getList("terminos_id = '2'","");
        $this->_view->terminosboleteria = $terminos;
        
        //2024-06-12 la redireccio  se encuentra en partials/adicionales.php
        
    }	
    
	public function validarAction()
	{

		//$certificado = $this->_getSanitizedParam("certificado");
		$codigoAleatorio = $this->generarCodigoAleatorio();

		$userModel = new Page_Model_DbTable_Usuario();
		$id = Session::getInstance()->get("kt_login_id");
		$usuario = $userModel->getById($id);

		$email = $usuario->user_email;
		$emailCorreo = $usuario->user_email;
		$email = explode('@', $email);
		$email[0] = substr($email[0], 0, 5) . '***';
		$email = implode('@', $email);
		$this->_view->email = $email;
		//$userModel->editField($id, "user_certificado", $certificado);
		$userModel->editField($id, "user_codigo", $codigoAleatorio);



		// Crear una instancia del modelo de envío de correo electrónico
		$mailModel = new Core_Model_Sendingemail($this->_view);
		
		//echo "codigo aleatorio: ".$codigoAleatorio." emailCorreo: ".$emailCorreo;

		// Enviar correo de recuperación y almacenar el resultado
		$mail = $mailModel->enviarcodigo_login($codigoAleatorio, $emailCorreo);
		if ($mail == 1) {
		    //echo "enviado";
			$this->_view->success = "Código enviado correctamente";
		} else {
            //echo "no enviado";
			Session::getInstance()->set("error_data", "Lo sentimos, ocurrió un error al enviar el correo");
			//header('Location: /page/micuenta/login');

		}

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
				'titulo' => 'Bloqueado',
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
				'titulo' => 'Error',
				'msg' => 'Código incorrecto',
			];
			echo json_encode($response);
			exit;


		}
		if ($usuario->user_codigo === $codigo) {
			$this->deletIntentos($idUsuario);
			$response = [
				"success" => true,
				'titulo' => 'Listo',
				'msg' => 'El código ingresado es correcto.',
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
	public function encriptar($x)
	{
		$x = base64_encode("*" . $x . "*");
		$x = str_replace("=", "_", $x);
		return $x;
	}

	public function desencriptar($x)
	{
		$x = str_replace("_", "=", $x);
		$x = base64_decode($x);
		$x = str_replace("*", "", $x);
		return $x;
	}	

	public function codigovalidoAction()
	{
	    $_SESSION['codigo_valido']=1;
	    header("Location: /oficina/micuenta");
	}

}