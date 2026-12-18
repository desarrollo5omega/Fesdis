<?php 

/**
*
*/

class Page_solicitudauxiliosController extends Page_mainController
{

	protected $_csrf_section = "page_solicitudauxilios";


	public function indexAction()
	{
		$contentModel = new Page_Model_DbTable_Content();
		$userModel = new Page_Model_DbTable_Usuario();
		$id = Session::getInstance()->get("kt_login_id","");
		$this->_view->res = $this->_getSanitizedParam("res");
		$this->_view->buscar = $userModel->getById($id);
		$this->_view->error_olvido = Session::getInstance()->get("error_olvido");
		Session::getInstance()->set("error_olvido","");

		$this->_view->lista_auxilios = $this->getInfo();
	}

	public function enviarAction()
	{
		$solauxiliosModel = new Administracion_Model_DbTable_Solicitudauxilios();
		$uploadDocument =  new Core_Model_Upload_Document();
		$auxiliosModel = new Administracion_Model_DbTable_Auxilios();
		$comiteModel = new Administracion_Model_DbTable_Comite();

		$hash = $this->_getSanitizedParam("hash");
        $hash2 = md5(date("Y-m-d")."OMEGA");

		$data = $this->getData();

		if($hash==$hash2){
			if($data['aux_nombres'] != "" AND $data['aux_identificacion'] != "" AND $data['aux_celular'] != "" AND $data['aux_correoelectronico'] != "" AND $data['auxiliosolicitar'] != ""){
				if(strpos("AND",$data['aux_nombres'])===false AND strpos("SELECT",$data['aux_nombres'])===false AND strpos("GROUP",$data['aux_nombres'])===false AND 
            	strpos("FROM",$data['aux_nombres'])===false AND strpos("COUNT",$data['aux_nombres'])===false AND strpos("CONCAT",$data['aux_nombres'])===false
            	AND strpos("SLEEP",$data['aux_nombres'])===false AND strpos("DELAY",$data['aux_nombres'])===false AND strpos("NULL",$data['aux_nombres'])===false
            	AND strpos("ALL",$data['aux_nombres'])===false){

					if($data['email']==""){

						$id_input = $_POST["files"];
 
						$id = $solauxiliosModel->insert($data);

						$arregloUrl = array();
						$uploadDocument = new Core_Model_Upload_Document();
						foreach ($_FILES['docs']['name'] as $key => $valores) {
							$nombres = $uploadDocument->uploadMul('docs');
							if ($nombres) {
								$arregloUrl[] = $nombres;
							}
						}

						foreach ($arregloUrl as $valores) {
							foreach ($valores as $key => $nombre_file) {
								$data_files = array();
								$data_files['auxiliosfiles_auxilio'] = $data['auxiliosolicitar'];
								$data_files['auxiliosfiles_auxilio_doc'] = $id_input[$key];
								$data_files['auxiliosfiles_solicitud'] = $id;
								$data_files['auxiliosfiles_nombre'] = $nombre_file;
								$data_files['auxiliosfiles_fecha'] = date("Y-m-d H:i:s");
								$auxiliosModel->insertFiles($data_files);
							}
						}

						$solaux = $solauxiliosModel->getById($id);

						if ($solaux) {
							
							$solaux->adjuntos = $arregloUrl;
							$sendingemail = new Core_Model_Sendingemail($this->_view);

							if ($sendingemail->enviosolaux($solaux) == 1 ) {
								$message = "Se ha enviado a su correo un mensaje del detalle de la Solicitud de Correo.";
								Session::getInstance()->set("error_olvido",$message);
							} else {
								$message = "Lo sentimos ocurrio un error y no se pudo enviar su mensaje";
								Session::getInstance()->set("error_olvido",$message);
							}

							$this->liberar($id);
						   
					   	}
						
						header('Location: /page/solicitudauxilios/?res=1');
						
						}
					}
				}
			
		} else {
			header('Location: /page/solicitudauxilios/?res=2');
		}
	}
	
	
	public function liberar($comite_auxilios_aux)
	{
		$this->setLayout('blanco');

		$auxiliosModel = new Administracion_Model_DbTable_Auxilios();
		$solauxiliosModel = new Administracion_Model_DbTable_Solicitudauxilios();
		$comiteModel = new Administracion_Model_DbTable_Comite();
		
		$id = $comite_auxilios_aux;
		$solauxiliosModel->editField($id, "auxilio_estado", "3");
		$listaComite = $comiteModel->getList("","");
		$solaux = $solauxiliosModel->getById($id);
		
		// Crear una nueva instancia de envío para cada correo individual
		$sendingemail = new Core_Model_Sendingemail($this->_view);

		// ---------------------------------------------------------------------
		// Envío real habilitado: cada correo va a su miembro del comité
		// correspondiente. Para volver a restringir el envío a desarrollo5
		// (por ejemplo mientras se hacen pruebas), cambiar esta bandera a
		// false.
		$enviarATodoElComite = true;
		// ---------------------------------------------------------------------

		foreach ($listaComite as $value) {
			$token = $this->generarCodigoAleatorio();
			$data = array(
				'comite_auxilios_aux' => $id,
				'comite_auxilios_comite' => $value->comite_id,
				'comite_auxilios_estado' => "1",
				'comite_auxilios_token' => $token,
				'comite_auxilios_comen' => $this->_getSanitizedParam("comite_auxilios_comen")
			);

			$comiteModel->insertComite($data);

			$correoDestino = $enviarATodoElComite ? $value->comite_correo : "desarrollo5@omegawebsystems.com";

			// Enviar correo
			$sendingemail->enviosolaprobacion($solaux, $correoDestino, $value->comite_id, $token);
		}
	}

	public function detalleAction()
	{
		$title = "Detalle del Auxilio";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;
		$this->_csrf_section = "detalle_solicitudauxilios_".date("YmdHis");
		$this->_csrf->generateCode($this->_csrf_section);
		$this->_view->csrf_section = $this->_csrf_section;
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];

		$solauxiliosModel = new Administracion_Model_DbTable_Solicitudauxilios();

		$id = $this->_getSanitizedParam("aux");
		$user = $this->_getSanitizedParam("u");

		$comiteModel = new Administracion_Model_DbTable_Comite();
		$infoComite = $comiteModel->getListComite(" comite_auxilios_aux = '$id' AND comite_auxilios_comite = '$user' ","")[0];

		$auxiliosModel = new Administracion_Model_DbTable_Auxilios();
		$existe = $auxiliosModel->getListActaAll(" auxiliosacta_solicitud = '$id' AND auxiliosacta_usuario = '$user' ","");

		if ($id > 0) {
			$content = $solauxiliosModel->getById($id);
			$this->_view->content = $content;
			$this->_view->existe = count($existe);
			$this->_view->comite = $infoComite;
			$this->_view->lista_auxilios = $this->getInfo();
			$this->_view->lista_campos = $this->getCamposAll();
			$this->_view->lista_files = $this->getFilesAll();
			$this->_view->list_comite = $this->getComite();
		}
	}
	
	public function requisitosAction()
	{
		$title = "Detalle del Auxilio";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;
		$this->_csrf_section = "detalle_solicitudauxilios_".date("YmdHis");
		$this->_csrf->generateCode($this->_csrf_section);
		$this->_view->csrf_section = $this->_csrf_section;
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];

		$solauxiliosModel = new Administracion_Model_DbTable_Solicitudauxilios();

		$id = $this->_getSanitizedParam("aux");
		$user = $this->_getSanitizedParam("u");

		$comiteModel = new Administracion_Model_DbTable_Comite();
		$infoComite = $comiteModel->getListComite(" comite_auxilios_aux = '$id' AND comite_auxilios_comite = '$user' ","")[0];

		$auxiliosModel = new Administracion_Model_DbTable_Auxilios();
		$existe = $auxiliosModel->getListActaAll(" auxiliosacta_solicitud = '$id' AND auxiliosacta_usuario = '$user' ","");

		if ($id > 0) {
			$content = $solauxiliosModel->getById($id);
			$this->_view->content = $content;
			$this->_view->existe = count($existe);
			$this->_view->comite = $infoComite;
			$this->_view->lista_auxilios = $this->getInfo();
			$this->_view->lista_campos = $this->getCamposAll();
			$this->_view->lista_files = $this->getFilesAll();
			$this->_view->list_comite = $this->getComite();
		}
	}
	
	public function actdocsAction(){
		
		$this->setLayout('blanco');
		
		$auxiliosModel = new Administracion_Model_DbTable_Auxilios();
		
		$id = $this->_getSanitizedParam("id");
		$auxiliosolicitar = $this->_getSanitizedParam("auxiliosolicitar");
		
		$id_input = $_POST["files"];

		$arregloUrl = array();
		$uploadDocument = new Core_Model_Upload_Document();
		foreach ($_FILES['docs']['name'] as $key => $valores) {
			$nombres = $uploadDocument->uploadMul('docs');
			if ($nombres) {
				$arregloUrl[] = $nombres;
			}
		}
		
		$auxiliosModel->deleteFiles($id);
		
		foreach ($arregloUrl as $valores) {
			foreach ($valores as $key => $nombre_file) {
				$data_files = array();
				$data_files['auxiliosfiles_auxilio'] = $auxiliosolicitar;
				$data_files['auxiliosfiles_auxilio_doc'] = $id_input[$key];
				$data_files['auxiliosfiles_solicitud'] = $id;
				$data_files['auxiliosfiles_nombre'] = $nombre_file;
				$data_files['auxiliosfiles_fecha'] = date("Y-m-d H:i:s");
				$auxiliosModel->insertFiles($data_files);
			}
		}
		
		header('Location: /page/solicitudauxilios/resultado2');
		
	}


	public function aprobarAction()
	{
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {

			$auxiliosModel = new Administracion_Model_DbTable_Auxilios();
			$solauxiliosModel = new Administracion_Model_DbTable_Solicitudauxilios();

			$id = (int) $this->_getSanitizedParam("auxiliosacta_solicitud");

			$data = array();
			$data['auxiliosacta_solicitud'] = $this->_getSanitizedParam("auxiliosacta_solicitud");
			$data['auxiliosacta_usuario'] = $this->_getSanitizedParam("auxiliosacta_usuario");
			$data['auxiliosacta_estado'] = $this->_getSanitizedParam("estado");
			$data['auxiliosacta_fecha'] = date("Y-m-d H:i:s");
			$data['auxiliosacta_observacion'] = $this->_getSanitizedParam("auxiliosacta_observacion");

			$auxiliosModel->insertComite($data);

			$firmasComite = $auxiliosModel->getListActaAll(" auxiliosacta_solicitud = '$id' ","");

			$num_firmas = 0;
			$num_firmas_rechazo = 0;
			foreach($firmasComite as $value) {
				if ($value->auxiliosacta_estado == 1){
					$num_firmas += 1;
				}
				if ($value->auxiliosacta_estado == 2){
					$num_firmas_rechazo += 1;
				}
			}

			$decisionFinal = null;

			if ($num_firmas >= 3) {
				$solauxiliosModel->editField($id, "auxilio_estado", "1");
				$decisionFinal = 'APROBADO';
			}

			if ($num_firmas_rechazo >= 3) {
				$solauxiliosModel->editField($id, "auxilio_estado", "2");
				$decisionFinal = 'RECHAZADO';
			}

			$this->registrarLogAprobacion(
				$id,
				$data['auxiliosacta_usuario'],
				$data['auxiliosacta_estado'],
				$data['auxiliosacta_observacion'],
				$num_firmas,
				$num_firmas_rechazo,
				$decisionFinal
			);
		}

		header('Location: /page/solicitudauxilios/resultado/');
	}

	public function validarAction()
	{
		$title = "Validar Token";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;

		$solauxiliosModel = new Administracion_Model_DbTable_Solicitudauxilios();
		$comiteModel = new Administracion_Model_DbTable_Comite();

		$id = $this->_getSanitizedParam("aux");
		$u = $this->_getSanitizedParam("u");
		
		$userComite = $comiteModel->getById($u);

		if ($id > 0) {
			$content = $solauxiliosModel->getById($id);

			$email = $userComite->comite_correo;
			$email = explode('@', $email);
			$email[0] = substr($email[0], 0, 5) . '***';
			$email = implode('@', $email);
			$this->_view->email = $email;

			$this->_view->content = $content;
			$this->_view->lista_auxilios = $this->getInfo();
			$this->_view->lista_campos = $this->getCamposAll();
			$this->_view->lista_files = $this->getFilesAll();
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
		$solicitud = $data['solicitud'] ?? null;
		$comite = $data['user'] ?? null;
		$aux = $data['aux'] ?? null;

		$auxiliosBloqueos = new Administracion_Model_DbTable_Auxilios();
		$solauxiliosModel = new Administracion_Model_DbTable_Solicitudauxilios();
		$comiteModel = new Administracion_Model_DbTable_Comite();

		$infoComite = $comiteModel->getListComite(" comite_auxilios_aux = '$aux' AND comite_auxilios_comite = '$comite' "," comite_auxilios_id DESC")[0];

		$infoBloqueo = $auxiliosBloqueos->getListBloqueos(" auxiliosbloqueos_solicitud = '$comite' "," auxiliosbloqueos_id DESC")[0];

		$intentos = (int) $infoBloqueo->auxiliosbloqueos_intentos;
		$fechaUltimoIntento = $infoBloqueo->auxiliosbloqueos_fecha;
		// Convertir la fecha del último intento a un objeto DateTime
		$fechaUltimoIntento = new DateTime($fechaUltimoIntento);
		// Obtener la fecha y hora actual
		$fechaActual = new DateTime();

		// Calcular la diferencia entre las fechas
		$diferencia = $fechaActual->getTimestamp() - $fechaUltimoIntento->getTimestamp();

		if ($intentos >= 3 && $diferencia <= 1800) {
			$this->registrarLogToken($aux, $comite, $codigo, $infoComite, 'BLOQUEADO');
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
		if ($infoComite->comite_auxilios_token != $codigo) {

			$dataBloqueo = [];
			$dataBloqueo["auxiliosbloqueos_solicitud"] = $comite;
			$dataBloqueo["auxiliosbloqueos_fecha"] = date('Y-m-d H:i:s');
			$dataBloqueo['auxiliosbloqueos_intentos'] = $this->getIntentos($comite);
			$auxiliosBloqueos->insertBloqueos($dataBloqueo);

			$this->registrarLogToken($aux, $comite, $codigo, $infoComite, 'FALLIDO');

			// Si no se encuentra ningún usuario con esa cédula
			$response = [
				"success" => false,
				'titulo' => 'Error',
				'msg' => 'Código incorrecto',
			];
			echo json_encode($response);
			exit;
		}

		if ($infoComite->comite_auxilios_token === $codigo) {
			$this->deletIntentos($comite);
			$this->registrarLogToken($aux, $comite, $codigo, $infoComite, 'EXITOSO');
			$response = [
				"success" => true,
				'titulo' => 'Listo',
				'msg' => 'El código ingresado es correcto.',
				'solicitud' => $solicitud,
				'user' => $comite
			];
			echo json_encode($response);
			exit;
		}

		echo json_encode($data);

	}

	public function resultadoAction(){
		$this->setLayout('oficina_blanco');
        $id = $this->_getSanitizedParam("id");
        $this->_view->id = $id;
    }

	public function resultado2Action(){
		$this->setLayout('oficina_blanco');
        $id = $this->_getSanitizedParam("id");
        $this->_view->id = $id;
    }	

	public function deletIntentos($solicitud)
	{
		$bloqueosModel = new Administracion_Model_DbTable_Auxilios();

		//borrar registros de bloqueo para iniciar desde 0 la proxima vez que se equivoque
		$infoBloqueo = $bloqueosModel->getListBloqueos(" auxiliosbloqueos_solicitud = '$solicitud' "," auxiliosbloqueos_id DESC");
		if (count($infoBloqueo) > 0) {
			foreach ($infoBloqueo as $info) {
				$bloqueosModel->deleteBloqueo($info->auxiliosbloqueos_id);
			}
		}
	}

	public function getIntentos($solicitud)
	{
		$bloqueosModel = new Administracion_Model_DbTable_Auxilios();

		$infoBloqueo = $bloqueosModel->getListBloqueos(" auxiliosbloqueos_solicitud = '$solicitud' "," auxiliosbloqueos_id DESC")[0];

		$intento = $infoBloqueo->auxiliosbloqueos_intentos ?? 0;

		$intento = $intento + 1;

		// Devolver el consecutivo obtenido
		return $intento;
	}

	public function getInfo() {
		$auxiliosModel = new Administracion_Model_DbTable_Auxilios();
		$lista_auxilios = $auxiliosModel->getList();
		$array = array();
		foreach ($lista_auxilios as $value) {
			$array[$value->auxilio_id] = $value;
		}
		return $array;
	}

	public function getComite() {
		$comiteModel = new Administracion_Model_DbTable_Comite();
		$lista_comite = $comiteModel->getList("","");
		$array = array();
		foreach ($lista_comite as $value) {
			$array[$value->comite_id] = $value;
		}
		return $array;
	}

	public function getCamposAll() {
		$auxiliosModel = new Administracion_Model_DbTable_Auxilios();
		$data = $auxiliosModel->getListCamposAll();
		$array = array();
		foreach ($data as $value) {
			$array[] = $value;
		}
		return $array;
	}

	public function getFilesAll() {
		$auxiliosModel = new Administracion_Model_DbTable_Auxilios();
		$data = $auxiliosModel->getListFilesAll();
		$array = array();
		foreach ($data as $value) {
			$array[$value->auxiliosfiles_solicitud.$value->auxiliosfiles_auxilio_doc.$value->auxiliosfiles_auxilio] = $value;
		}
		return $array;
	}

	public function getDetallesAction() {
		header('Content-Type:application/json');
		$this->setLayout('blanco');

		$id = $this->_getSanitizedParam("id");
		$auxiliosModel = new Administracion_Model_DbTable_Auxilios();
		$data = $auxiliosModel->getById($id);
        $respuesta["auxilio_requisitos"] = $data->auxilio_requisitos;
		$respuesta["auxilio_plazo"] = $data->auxilio_plazo;
		$respuesta["auxilio_observaciones"] = $data->auxilio_observaciones;
		$respuesta["auxilio_nombre"] = $data->auxilio_nombre;
		echo json_encode($respuesta);
	}

	public function getCamposAction() {
		header('Content-Type:application/json');
		$this->setLayout('blanco');

		$id = $this->_getSanitizedParam("id");
		$auxiliosModel = new Administracion_Model_DbTable_Auxilios();
		$data = $auxiliosModel->getListCampos($id);
        $respuesta["campos"] = $data;
		echo json_encode($respuesta);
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

	private function registrarLogToken($aux, $comite, $codigo, $infoComite, $resultado)
	{
		$comiteModel = new Administracion_Model_DbTable_Comite();
		$personaComite = $comiteModel->getById($comite);

		$data = [];
		$data['log_usuario'] = $comite . ($personaComite ? ' - ' . $personaComite->comite_nombres : '');
		$data['log_tipo'] = 'VALIDAR TOKEN COMITE - ' . $resultado;
		$data['log_log'] = json_encode([
			'aux'              => $aux,
			'comite_id'        => $comite,
			'comite_nombre'    => $personaComite->comite_nombres ?? null,
			'codigo_ingresado' => $codigo,
			'token_esperado'   => $infoComite->comite_auxilios_token ?? null,
			'resultado'        => $resultado,
			'ip'               => $_SERVER['REMOTE_ADDR'] ?? null,
			'user_agent'       => $_SERVER['HTTP_USER_AGENT'] ?? null,
		]);

		$logModel = new Administracion_Model_DbTable_Log();
		$logModel->insert($data);
	}

	private function registrarLogAprobacion($aux, $comite, $estado, $observacion, $numFirmas, $numFirmasRechazo, $decisionFinal)
	{
		$comiteModel = new Administracion_Model_DbTable_Comite();
		$personaComite = $comiteModel->getById($comite);

		$estadoTexto = $estado == 1 ? 'APROBADO' : ($estado == 2 ? 'RECHAZADO' : 'DESCONOCIDO');

		$data = [];
		$data['log_usuario'] = $comite . ($personaComite ? ' - ' . $personaComite->comite_nombres : '');
		$data['log_tipo'] = 'REGISTRAR APROBACION COMITE - ' . $estadoTexto;
		$data['log_log'] = json_encode([
			'aux'                 => $aux,
			'comite_id'           => $comite,
			'comite_nombre'       => $personaComite->comite_nombres ?? null,
			'estado'              => $estado,
			'estado_texto'        => $estadoTexto,
			'observacion'         => $observacion,
			'num_firmas_aprobado' => $numFirmas,
			'num_firmas_rechazo'  => $numFirmasRechazo,
			'decision_final'      => $decisionFinal,
			'ip'                  => $_SERVER['REMOTE_ADDR'] ?? null,
			'user_agent'          => $_SERVER['HTTP_USER_AGENT'] ?? null,
		]);

		$logModel = new Administracion_Model_DbTable_Log();
		$logModel->insert($data);
	}

	private function getData()
	{
		$data = array();
		$data['aux_nombres'] = $this->_getSanitizedParam("aux_nombres");
		$data['aux_identificacion'] = $this->_getSanitizedParamHtml("aux_identificacion");
		$data['aux_celular'] = $this->_getSanitizedParamHtml("aux_celular");
		$data['aux_correoelectronico'] = $this->_getSanitizedParamHtml("aux_correoelectronico");
		$data['email'] = $this->_getSanitizedParamHtml("email");
		$data['auxiliosolicitar'] = $this->_getSanitizedParamHtml("auxiliosolicitar");
		$data['archivo_eps_med'] = "";
		$data['archivo_desastres_cal'] = "";
		$data['archivo_libertad_cal'] = "";
		$data['archivo_arrendamiento_cal'] = "";
		$data['archivo_defuncion_mue'] = "";
		$data['archivo_acreditado_mue'] = "";
		$data['archivo_identidad_mue'] = "";
		$data['archivo_defuncion_fun'] = "";
		$data['archivo_parentesco_fun'] = "";
		$data['archivo_identidad_fun'] = "";
		return $data;
	}
}