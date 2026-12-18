<?php

/**
 *
 */

class Oficina_certificadosController extends Oficina_mainController
{

	public function indexAction()
	{

        $title = "Certificados";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;


		$userModel = new Page_Model_DbTable_Usuario();
		$id = Session::getInstance()->get("kt_oficina_login_id");
		$this->_view->buscar = $userModel->getById($id);
		$this->_view->error_data = Session::getInstance()->get("error_data");
		Session::getInstance()->set("error_data", "");

	}
	public function validarAction()
	{

        $title = "Validar Token de Seguridad";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;

		$certificado = $this->_getSanitizedParam("certificado");
		$codigoAleatorio = $this->generarCodigoAleatorio();

		$userModel = new Page_Model_DbTable_Usuario();
		$id = Session::getInstance()->get("kt_oficina_login_id");
		$usuario = $userModel->getById($id);

		$email = $usuario->user_email;
		$emailCorreo = $usuario->user_email;
		$email = explode('@', $email);
		$email[0] = substr($email[0], 0, 5) . '***';
		$email = implode('@', $email);
		$this->_view->email = $email;
		$userModel->editField($id, "user_certificado", $certificado);
		$userModel->editField($id, "user_codigo", $codigoAleatorio);


        
		// Crear una instancia del modelo de envío de correo electrónico
		$mailModel = new Core_Model_Sendingemail($this->_view);

		// Enviar correo de recuperación y almacenar el resultado
		$mail = $mailModel->enviarcodigo($codigoAleatorio, $emailCorreo);
		if ($mail == 1) {
			$this->_view->success = "Código enviado correctamente";
		} else {

			Session::getInstance()->set("error_data", "Lo sentimos, ocurrió un error al enviar el correo");
			header('Location: /oficina/certificados');

		}

	}


	public function getcertificadoAction()
	{

		$certificado = $this->_getSanitizedParam("certificado");

		switch ($certificado) {
			case 1:
				$this->certificadoafiliacionpdfAction();
				break;
			case 2:
				$this->certificadoahorrospdfAction();
				break;
			case 3:
				$this->certificadocarterapdfAction();
				break;

			default:

				header('Location: /oficina/certificados/' . $certificado);

				break;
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
				'msg' => 'El código ingresado es correcto. Bienvenid@ a la oficina virtual',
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
    
	public function certificadoafiliacionpdfAction()
	{
		$this->setLayout('blanco');
		$userModel = new Page_Model_DbTable_Usuario();
		$user = $userModel->getById(Session::getInstance()->get("kt_oficina_login_id"));

		if ($user->user_certificado == 1) {

			$key = "OMEGA"; // Clave secreta para el hash
			$date = date("Y-m-d");
			$hash = hash("sha256", $key . "_" . $date);
			$URL = "https://creditos.fesdis.com.co/administracion/usuariosinfo/getinfobasica";

			$certificate_location = '/usr/local/openssl-0.9.8/certs/cacert.pem';
			$cedula = $user->user_user;

			// $cedula = "395289er71";
			// Datos a enviar al servicio externo
			$postData = http_build_query([
				'user' => $cedula,
				'hash' => $hash,
			]);

			$ch = curl_init($URL);
			curl_setopt($ch, CURLOPT_POST, true);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

			curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, $certificate_location);

			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, $certificate_location);


			$response = curl_exec($ch);

			if (curl_errno($ch)) {
				echo 'Error cURL: ' . curl_error($ch);
				exit;
			}

			curl_close($ch);
			$data = json_decode($response);

			if (!$data->success) {


				Session::getInstance()->set("error_data", $data->msg);
				header("location: /oficina/certificados/");


			}
			if ($data->success) {

				$logCertificados = new Administracion_Model_DbTable_Certificadoslog();
				$dataCertificado = array();
				$dataCertificado['certificadoslog_user'] = $user->user_id;
				$dataCertificado['certificadoslog_certificado'] = "1";
				$dataCertificado['certificadoslog_fecha'] = date("m-d-Y H:i:s");

				$logCertificados->insert($dataCertificado);

				$this->_view->user = $data->user;
				
				if ($data->user->fecha_afiliacion == "") {
				    $this->_view->fecha_afiliacion = $this->convertirfecha($data->user->fecha_ingreso);
				} else {
				    $this->_view->fecha_afiliacion = $this->convertirfecha($data->user->fecha_afiliacion);
				}
				
				$this->getLayout()->setTitle("PDF");
				$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

				// set margins
				$pdf->SetMargins(20, 10, 20);

				// remove default footer
				$pdf->setPrintFooter(false);

				// set auto page breaks
				$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

				// set image scale factor
				$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);


				// remove default header
				$pdf->setPrintHeader(false);

				// add a page
				$pdf->AddPage();
				// -- set new background ---

				// get the current page break margin
				$bMargin = $pdf->getBreakMargin();
				// get current auto-page-break mode
				$auto_page_break = $pdf->getAutoPageBreak();
				// disable auto-page-break
				$pdf->SetAutoPageBreak(false, 0);
				// set bacground image
				$pdf->Image($_SERVER['DOCUMENT_ROOT'] . '/skins/page/images/fondo.jpg', 0, 0, 210, 297, '', '', '', false, 300, '', false, false, 0);
				// restore auto-page-break status
				$pdf->SetAutoPageBreak($auto_page_break, $bMargin);
				// set the starting point for the page content
				$pdf->setPageMark();

				$pdf->SetTitle('Certificado de afiliación');
				$content = $this->_view->getRoutPHP('modules/page/Views/certificados/afiliacion.php');
				$pdf->writeHTML($content, true, false, true, false, '');
				$pdf->Output('afiliacion_'.$cedula . '.pdf', 'D');
			}

		} else {
			Session::getInstance()->set("error_data", "Error de servidor");
			header("location: /oficina/certificados/");
		}
		$userModel->editField($user->user_id, "user_certificado", "");
		$userModel->editField($user->user_id, "user_codigo", "");

	}


	public function certificadoahorrospdfAction()
	{
		$this->setLayout('blanco');
		$userModel = new Core_Model_DbTable_User();
		$user = $userModel->getById(Session::getInstance()->get("kt_oficina_login_id"));
		if ($user->user_certificado == 2) {

			$key = "OMEGA"; // Clave secreta para el hash
			$date = date("Y-m-d");
			$hash = hash("sha256", $key . "_" . $date);
			$URL = "https://creditos.fesdis.com.co/administracion/usuariosinfo/getaportes";

			$certificate_location = '/usr/local/openssl-0.9.8/certs/cacert.pem';
			$cedula = $user->user_user;

			// $cedula = "395289er71";
			// Datos a enviar al servicio externo
			$postData = http_build_query([
				'user' => $cedula,
				'hash' => $hash,
			]);

			$ch = curl_init($URL);
			curl_setopt($ch, CURLOPT_POST, true);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

			curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, $certificate_location);

			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, $certificate_location);


			$response = curl_exec($ch);

			if (curl_errno($ch)) {
				echo 'Error cURL: ' . curl_error($ch);
				exit;
			}

			curl_close($ch);
			$data = json_decode($response);

			if (!$data->success) {


				Session::getInstance()->set("error_data", $data->msg);
				header("location: /oficina/certificados/");


			}
			if ($data->success) {

				$logCertificados = new Administracion_Model_DbTable_Certificadoslog();
				$dataCertificado = array();
				$dataCertificado['certificadoslog_user'] = $user->user_id;
				$dataCertificado['certificadoslog_certificado'] = "2";
				$dataCertificado['certificadoslog_fecha'] = date("m-d-Y H:i:s");

				$logCertificados->insert($dataCertificado);

				$this->_view->user = $data->user;
				$this->_view->ahorros = $data->info;

				$this->_view->fecha_afiliacion = $this->convertirfecha($data->user->fecha_afiliacion);
				$this->_view->fecha_cargue = $this->convertirfecha($data->fecha);

				$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);



				// set margins
				$pdf->SetMargins(20, 10, 20);
				/* $pdf->SetHeaderMargin(0);
																																																																																																 $pdf->SetFooterMargin(0);
																																																																																													  */
				// remove default footer
				$pdf->setPrintFooter(false);

				// set auto page breaks
				$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

				// set image scale factor
				$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

				// ---------------------------------------------------------

				// --- example with background set on page ---

				// remove default header
				$pdf->setPrintHeader(false);

				// add a page
				$pdf->AddPage();
				// -- set new background ---

				// get the current page break margin
				$bMargin = $pdf->getBreakMargin();
				// get current auto-page-break mode
				$auto_page_break = $pdf->getAutoPageBreak();
				// disable auto-page-break
				$pdf->SetAutoPageBreak(false, 0);
				// set bacground image
				$pdf->Image($_SERVER['DOCUMENT_ROOT'] . '/skins/page/images/fondo.jpg', 0, 0, 210, 297, '', '', '', false, 300, '', false, false, 0);
				// restore auto-page-break status
				$pdf->SetAutoPageBreak($auto_page_break, $bMargin);
				// set the starting point for the page content
				$pdf->setPageMark();

				$pdf->SetTitle('Certificado de ahorros');
				$content = $this->_view->getRoutPHP('modules/page/Views/certificados/ahorros.php');
				$pdf->writeHTML($content, true, false, true, false, '');
				$pdf->Output('aportes'.$cedula . '.pdf', 'D');
			}
		} else {
			Session::getInstance()->set("error_data", "Error de servidor");
			header("location: /oficina/certificados/");
		}
		$userModel->editField($user->user_id, "user_certificado", "");
		$userModel->editField($user->user_id, "user_codigo", "");

	}

	public function certificadocarterapdfAction()
	{
		$this->setLayout('blanco');
		$userModel = new Core_Model_DbTable_User();
		$user = $userModel->getById(Session::getInstance()->get("kt_oficina_login_id"));

		if ($user->user_certificado == 3) {

			$key = "OMEGA"; // Clave secreta para el hash
			$date = date("Y-m-d");
			$hash = hash("sha256", $key . "_" . $date);
			$URL = "https://creditos.fesdis.com.co/administracion/usuariosinfo/getcartera";

			$certificate_location = '/usr/local/openssl-0.9.8/certs/cacert.pem';
			$cedula = $user->user_user;

			// $cedula = "395289er71";
			// Datos a enviar al servicio externo
			$postData = http_build_query([
				'user' => $cedula,
				'hash' => $hash,
			]);

			$ch = curl_init($URL);
			curl_setopt($ch, CURLOPT_POST, true);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

			curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, $certificate_location);

			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, $certificate_location);


			$response = curl_exec($ch);

			if (curl_errno($ch)) {
				echo 'Error cURL: ' . curl_error($ch);
				exit;
			}

			curl_close($ch);
			$data = json_decode($response);

			if (!$data->success) {


				Session::getInstance()->set("error_data", $data->msg);
				header("location: /oficina/certificados/");


			}
			if ($data->success) {

				$logCertificados = new Administracion_Model_DbTable_Certificadoslog();
				$dataCertificado = array();
				$dataCertificado['certificadoslog_user'] = $user->user_id;
				$dataCertificado['certificadoslog_certificado'] = "3";
				$dataCertificado['certificadoslog_fecha'] = date("m-d-Y H:i:s");

				$logCertificados->insert($dataCertificado);

				$this->_view->user = $data->user;
				$this->_view->cartera = $data->info;
				$this->_view->fecha_cargue = $this->convertirfecha($data->fecha);

				$this->_view->fecha_afiliacion = $this->convertirfecha($data->user->fecha_afiliacion);
				$totalcartera = 0;
				foreach ($data->info as $cartera) {
					$totalcartera += $cartera->saldoactual;
				}

				$this->_view->totalcartera = $this->convertirNumeroLetra($totalcartera);


				$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);



				// set margins
				$pdf->SetMargins(20, 0, 20);
				/* $pdf->SetHeaderMargin(0);
																																																																																															  $pdf->SetFooterMargin(0);
																																																																																												   */
				// remove default footer
				$pdf->setPrintFooter(false);

				// set auto page breaks
				$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

				// set image scale factor
				$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

				// ---------------------------------------------------------

				// --- example with background set on page ---

				// remove default header
				$pdf->setPrintHeader(false);

				// add a page
				$pdf->AddPage();
				// -- set new background ---

				// get the current page break margin
				$bMargin = $pdf->getBreakMargin();
				// get current auto-page-break mode
				$auto_page_break = $pdf->getAutoPageBreak();
				// disable auto-page-break
				$pdf->SetAutoPageBreak(false, 0);
				// set bacground image
				$pdf->Image($_SERVER['DOCUMENT_ROOT'] . '/skins/page/images/fondo.jpg', 0, 0, 210, 297, '', '', '', false, 300, '', false, false, 0);
				// restore auto-page-break status
				$pdf->SetAutoPageBreak($auto_page_break, $bMargin);
				// set the starting point for the page content
				$pdf->setPageMark();

				$pdf->SetTitle('Certificado de cartera');
				$content = $this->_view->getRoutPHP('modules/page/Views/certificados/cartera.php');
				$pdf->writeHTML($content, true, false, true, false, '');
				$pdf->Output('cartera_'.$cedula . '.pdf', 'D');
			}
		} else {
			Session::getInstance()->set("error_data", "Error de servidor");
			header("location: /oficina/certificados/");
		}
		$userModel->editField($user->user_id, "user_certificado", "");
		$userModel->editField($user->user_id, "user_codigo", "");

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


	public function convertirfecha($fecha)
	{
 // Intentar crear un objeto DateTime con el formato 'm/d/Y'
    $fecha_obj = DateTime::createFromFormat('m/d/Y', $fecha);
    
    // Si la fecha_obj es falsa, intenta con otro formato
    if (!$fecha_obj) {
        // Intentar crear un objeto DateTime con el formato 'Y-m-d'
        $fecha_obj = DateTime::createFromFormat('Y-m-d', $fecha);
    }
    
    if ($fecha_obj) {
        // Obtener el día, mes y año en el formato deseado
        $dia = $fecha_obj->format('d');
        $mes = $fecha_obj->format('F'); // F devuelve el nombre completo del mes en inglés
        $ano = $fecha_obj->format('Y');
        
        // Array para traducir los nombres de los meses a español
        $meses_espanol = array(
            'January' => 'enero',
            'February' => 'febrero',
            'March' => 'marzo',
            'April' => 'abril',
            'May' => 'mayo',
            'June' => 'junio',
            'July' => 'julio',
            'August' => 'agosto',
            'September' => 'septiembre',
            'October' => 'octubre',
            'November' => 'noviembre',
            'December' => 'diciembre'
        );
        
        // Traducir el nombre del mes al español
        $mes = $meses_espanol[$mes];
        
        // Construir la fecha en el formato deseado
        $fecha_formateada = $dia . ' de ' . $mes . ' del año ' . $ano;
        
        return $fecha_formateada; // Imprimir la fecha formateada
    } else {
        // Si no se puede crear un objeto DateTime, devuelve un mensaje de error
        return 'Error: Formato de fecha no reconocido';
    }
	}
	public function convertirNumeroLetra($numero)
	{
		if ($numero == 0) {
			return "CERO PESOS";
		} else {
			$numf = $this->milmillon($numero);
			return $numf . " PESOS";
		}
	}
	function milmillon($nummierod)
	{
		if ($nummierod >= 1000000000 && $nummierod < 2000000000) {
			$num_letrammd = "MIL " . ($this->cienmillon($nummierod % 1000000000));
		}
		if ($nummierod >= 2000000000 && $nummierod < 10000000000) {
			$num_letrammd = $this->unidad(Floor($nummierod / 1000000000)) . " MIL " . ($this->cienmillon($nummierod % 1000000000));
		}
		if ($nummierod < 1000000000)
			$num_letrammd = $this->cienmillon($nummierod);

		return $num_letrammd;
	}
	function cienmillon($numcmeros)
	{
		if ($numcmeros == 100000000)
			$num_letracms = "CIEN MILLONES";
		if ($numcmeros >= 100000000 && $numcmeros < 1000000000) {
			$num_letracms = $this->centena(Floor($numcmeros / 1000000)) . " MILLONES " . ($this->millon($numcmeros % 1000000));
		}
		if ($numcmeros < 100000000)
			$num_letracms = $this->decmillon($numcmeros);
		return $num_letracms;
	}
	function decmillon($numerodm)
	{
		if ($numerodm == 10000000)
			$num_letradmm = "DIEZ MILLONES";
		if ($numerodm > 10000000 && $numerodm < 20000000) {
			$num_letradmm = $this->decena(Floor($numerodm / 1000000)) . "MILLONES " . ($this->cienmiles($numerodm % 1000000));
		}
		if ($numerodm >= 20000000 && $numerodm < 100000000) {
			$num_letradmm = $this->decena(Floor($numerodm / 1000000)) . " MILLONES " . ($this->millon($numerodm % 1000000));
		}
		if ($numerodm < 10000000)
			$num_letradmm = $this->millon($numerodm);

		return $num_letradmm;
	}
	function millon($nummiero)
	{
		if ($nummiero >= 1000000 && $nummiero < 2000000) {
			$num_letramm = "UN MILLON " . ($this->cienmiles($nummiero % 1000000));
		}
		if ($nummiero >= 2000000 && $nummiero < 10000000) {
			$num_letramm = $this->unidad(Floor($nummiero / 1000000)) . " MILLONES " . ($this->cienmiles($nummiero % 1000000));
		}
		if ($nummiero < 1000000)
			$num_letramm = $this->cienmiles($nummiero);

		return $num_letramm;
	}
	function cienmiles($numcmero)
	{
		if ($numcmero == 100000)
			$num_letracm = "CIEN MIL";
		if ($numcmero >= 100000 && $numcmero < 1000000) {
			$num_letracm = $this->centena(Floor($numcmero / 1000)) . " MIL " . ($this->centena($numcmero % 1000));
		}
		if ($numcmero < 100000)
			$num_letracm = $this->decmiles($numcmero);
		return $num_letracm;
	}
	function decmiles($numdmero)
	{
		if ($numdmero == 10000)
			$numde = "DIEZ MIL";
		if ($numdmero > 10000 && $numdmero < 20000) {
			$numde = $this->decena(Floor($numdmero / 1000)) . "MIL " . ($this->centena($numdmero % 1000));
		}
		if ($numdmero >= 20000 && $numdmero < 100000) {
			$numde = $this->decena(Floor($numdmero / 1000)) . " MIL " . ($this->miles($numdmero % 1000));
		}
		if ($numdmero < 10000)
			$numde = $this->miles($numdmero);

		return $numde;
	}
	public function miles($nummero)
	{
		if ($nummero >= 1000 && $nummero < 2000) {
			$numm = "MIL " . ($this->centena($nummero % 1000));
		}
		if ($nummero >= 2000 && $nummero < 10000) {
			$numm = $this->unidad(Floor($nummero / 1000)) . " MIL " . ($this->centena($nummero % 1000));
		}
		if ($nummero < 1000)
			$numm = $this->centena($nummero);
		return $numm;
	}
	public function centena($numc)
	{
		if ($numc >= 100) {
			if ($numc >= 900 && $numc <= 999) {
				$numce = "NOVECIENTOS ";
				if ($numc > 900)
					$numce = $numce . ($this->decena($numc - 900));
			} else if ($numc >= 800 && $numc <= 899) {
				$numce = "OCHOCIENTOS ";
				if ($numc > 800)
					$numce = $numce . ($this->decena($numc - 800));
			} else if ($numc >= 700 && $numc <= 799) {
				$numce = "SETECIENTOS ";
				if ($numc > 700)
					$numce = $numce . ($this->decena($numc - 700));
			} else if ($numc >= 600 && $numc <= 699) {
				$numce = "SEISCIENTOS ";
				if ($numc > 600)
					$numce = $numce . ($this->decena($numc - 600));
			} else if ($numc >= 500 && $numc <= 599) {
				$numce = "QUINIENTOS ";
				if ($numc > 500)
					$numce = $numce . ($this->decena($numc - 500));
			} else if ($numc >= 400 && $numc <= 499) {
				$numce = "CUATROCIENTOS ";
				if ($numc > 400)
					$numce = $numce . ($this->decena($numc - 400));
			} else if ($numc >= 300 && $numc <= 399) {
				$numce = "TRESCIENTOS ";
				if ($numc > 300)
					$numce = $numce . ($this->decena($numc - 300));
			} else if ($numc >= 200 && $numc <= 299) {
				$numce = "DOSCIENTOS ";
				if ($numc > 200)
					$numce = $numce . ($this->decena($numc - 200));
			} else if ($numc >= 100 && $numc <= 199) {
				if ($numc == 100)
					$numce = "CIEN ";
				else
					$numce = "CIENTO " . ($this->decena($numc - 100));
			}
		} else
			$numce = $this->decena($numc);

		return $numce;
	}
	public function decena($numdero)
	{

		if ($numdero >= 90 && $numdero <= 99) {
			$numd = "NOVENTA ";
			if ($numdero > 90)
				$numd = $numd . "Y " . ($this->unidad($numdero - 90));
		} else if ($numdero >= 80 && $numdero <= 89) {
			$numd = "OCHENTA ";
			if ($numdero > 80)
				$numd = $numd . "Y " . ($this->unidad($numdero - 80));
		} else if ($numdero >= 70 && $numdero <= 79) {
			$numd = "SETENTA ";
			if ($numdero > 70)
				$numd = $numd . "Y " . ($this->unidad($numdero - 70));
		} else if ($numdero >= 60 && $numdero <= 69) {
			$numd = "SESENTA ";
			if ($numdero > 60)
				$numd = $numd . "Y " . ($this->unidad($numdero - 60));
		} else if ($numdero >= 50 && $numdero <= 59) {
			$numd = "CINCUENTA ";
			if ($numdero > 50)
				$numd = $numd . "Y " . ($this->unidad($numdero - 50));
		} else if ($numdero >= 40 && $numdero <= 49) {
			$numd = "CUARENTA ";
			if ($numdero > 40)
				$numd = $numd . "Y " . ($this->unidad($numdero - 40));
		} else if ($numdero >= 30 && $numdero <= 39) {
			$numd = "TREINTA ";
			if ($numdero > 30)
				$numd = $numd . "Y " . ($this->unidad($numdero - 30));
		} else if ($numdero >= 20 && $numdero <= 29) {
			if ($numdero == 20)
				$numd = "VEINTE ";
			else
				$numd = "VEINTI" . ($this->unidad($numdero - 20));
		} else if ($numdero >= 10 && $numdero <= 19) {
			switch ($numdero) {
				case 10: {
					$numd = "DIEZ ";
					break;
				}
				case 11: {
					$numd = "ONCE ";
					break;
				}
				case 12: {
					$numd = "DOCE ";
					break;
				}
				case 13: {
					$numd = "TRECE ";
					break;
				}
				case 14: {
					$numd = "CATORCE ";
					break;
				}
				case 15: {
					$numd = "QUINCE ";
					break;
				}
				case 16: {
					$numd = "DIECISEIS ";
					break;
				}
				case 17: {
					$numd = "DIECISIETE ";
					break;
				}
				case 18: {
					$numd = "DIECIOCHO ";
					break;
				}
				case 19: {
					$numd = "DIECINUEVE ";
					break;
				}
			}
		} else
			$numd = $this->unidad($numdero);
		return $numd;
	}

	public function unidad($numuero)
	{
		switch ($numuero) {
			case 9: {
				$numu = "NUEVE";
				break;
			}
			case 8: {
				$numu = "OCHO";
				break;
			}
			case 7: {
				$numu = "SIETE";
				break;
			}
			case 6: {
				$numu = "SEIS";
				break;
			}
			case 5: {
				$numu = "CINCO";
				break;
			}
			case 4: {
				$numu = "CUATRO";
				break;
			}
			case 3: {
				$numu = "TRES";
				break;
			}
			case 2: {
				$numu = "DOS";
				break;
			}
			case 1: {
				$numu = "UN";
				break;
			}
			case 0: {
				$numu = "";
				break;
			}
		}
		return $numu;
	}

}
