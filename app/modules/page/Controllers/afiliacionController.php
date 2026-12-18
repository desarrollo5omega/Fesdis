<?php
class Page_afiliacionController extends Page_mainController
{

	public function indexAction()
	{
		$this->setLayout('page_afiliacion');
		$header = $this->_view->getRoutPHP('modules/page/Views/partials/botonera2.php');
		$this->getLayout()->setData("header",$header);
		$ciudadModel = new Administracion_Model_DbTable_Ciudad();
		$this->_view->ciudades = $ciudadModel->getList(""," nombre ASC ");
		$this->getLayout()->setData("flotantes","");

	}

	public function validarReingresoAction()
	{
		header('Content-Type:application/json');
		$this->setLayout('blanco');
		$afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();
		$cedula = $this->_getSanitizedParam("documento");
		$afiliaciones = $afiliacionesModel->getList("documento=$cedula", "")[0];
		if ($afiliaciones) {
		    $solicitud = "1";    
		} else {
		    $solicitud = "0";
		}
		$respuesta["solicitud"] = $solicitud;
		$respuesta["id"] = $afiliaciones->id;
		echo json_encode($respuesta);
	}

	public function step1Action()
	{
		$this->setLayout('page_afiliacion');
		$header = $this->_view->getRoutPHP('modules/page/Views/partials/botonera2.php');
		$afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();
		$id = $this->_getSanitizedParam("id");
		
		if ($id) {
			$af = $afiliacionesModel->getById($id);
		}
		
		$ciudadModel = new Administracion_Model_DbTable_Ciudad();
		$ciudadesModel = new Administracion_Model_DbTable_Ciudades();
		$ciudad = $ciudadesModel->getList(" CityId = '".$af->ciudad_empresa."'", "")[0]->Municipio;
		$ciudad_res = $ciudadesModel->getList(" CityId = '".$af->residencia_ciudad."'", "")[0]->Municipio;
		if($af){
			$af->ciudad_empresa_nombre = $ciudad;
			$af->residencia_ciudad_nombre = $ciudad_res;
		}
		$this->_view->af = $af;
		$this->getLayout()->setData("header", $header);
		$this->_view->ciudades = $ciudadModel->getList("departamento !=''", " nombre ASC ");	
		$this->getLayout()->setData("flotantes", "");
		$userModel = new Administracion_Model_DbTable_Usuario();
		$this->_view->entrevistadores = $userModel->getList("user_level='12'"," user_names ASC ");
	}

	public function step2Action()
	{
        $this->setLayout('page_afiliacion');
        $id = $this->_getSanitizedParam("id");
        
        if ($this->_getSanitizedParam('edit') == '1' && $id) {
			$id = $this->saveStep(1, $this->_getSanitizedParam("id"), '1');
		}
        
		if (!$id) {
		    $id = $this->saveStep(1, $this->_getSanitizedParam("id"), '0');
		}

		$this->_view->id = $id;
		$afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();
		$this->_view->af = $afiliacionesModel->getById($id);
		$header = $this->_view->getRoutPHP('modules/page/Views/partials/botonera2.php');
		$this->getLayout()->setData("header", $header);
		$ciudadModel = new Administracion_Model_DbTable_Ciudad();
		$this->_view->ciudades = $ciudadModel->getList("departamento !=''", " nombre ASC ");	
		$this->getLayout()->setData("flotantes", "");
	}

	public function step3Action()
	{
		$this->setLayout('page_afiliacion');
		if ($this->_getSanitizedParam("post_edit")) {
			$this->saveStep(2, $this->_getSanitizedParam("id"), '0');
		}
		
		// $this->saveStep(2, $this->_getSanitizedParam("id"), '0');

		$this->_view->id = $this->_getSanitizedParam("id");

		$afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();
		$this->_view->af = $afiliacionesModel->getById($this->_getSanitizedParam("id"));
		$header = $this->_view->getRoutPHP('modules/page/Views/partials/botonera2.php');
		$this->getLayout()->setData("header", $header);
		$ciudadModel = new Administracion_Model_DbTable_Ciudad();
		$this->_view->ciudades = $ciudadModel->getList("departamento !=''", " nombre ASC ");
	}

	public function step4Action()
	{
		$this->setLayout('page_afiliacion');
		if ($this->_getSanitizedParam("post_edit")) {
			$this->saveStep(3, $this->_getSanitizedParam("id"), '0');
		}

		// $this->saveStep(3, $this->_getSanitizedParam("id"), '0');
		
		$this->_view->id = $this->_getSanitizedParam("id");
		
		$afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();
		$this->_view->af = $afiliacionesModel->getById($this->_getSanitizedParam("id"));
		$header = $this->_view->getRoutPHP('modules/page/Views/partials/botonera2.php');
		$this->getLayout()->setData("header", $header);
		$ciudadModel = new Administracion_Model_DbTable_Ciudad();
		$this->_view->ciudades = $ciudadModel->getList("departamento !=''", " nombre ASC ");
        
        $this->_view->ciudadesAll = $this->getCiudades();
        
		$familiaresModel = new Administracion_Model_DbTable_Afiliaciongrupofamiliar();
    	$this->_view->familiares = $familiaresModel->getList(" afiliacion = '".$this->_getSanitizedParam("id")."' ", " id ASC ");
	}

	public function step5Action()
	{
		$this->setLayout('page_afiliacion');
		if ($this->_getSanitizedParam("post_edit")) {
			$this->saveStep(4, $this->_getSanitizedParam("id"), '0');
		} 
		
		$this->_view->id = $this->_getSanitizedParam("id");
		$afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();
		$this->_view->af = $afiliacionesModel->getById($this->_getSanitizedParam("id"));
		$header = $this->_view->getRoutPHP('modules/page/Views/partials/botonera2.php');
		$this->getLayout()->setData("header", $header);
		$ciudadModel = new Administracion_Model_DbTable_Ciudad();
		$this->_view->ciudades = $ciudadModel->getList("departamento !=''", " nombre ASC ");
	}

	public function step6Action()
	{
		if ($this->_getSanitizedParam("post_edit")) {
			$this->saveStep(5, $this->_getSanitizedParam("id"), '0');
		}
		$afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();
		$this->_view->af = $afiliacionesModel->getById($this->_getSanitizedParam("id"));
		$header = $this->_view->getRoutPHP('modules/page/Views/partials/botonera2.php');
		$this->getLayout()->setData("header", $header);
		$ciudadModel = new Administracion_Model_DbTable_Ciudad();
		$this->_view->ciudades = $ciudadModel->getList("departamento !=''", " nombre ASC ");
	}


	public function saveStep($step, $id_solicitud, $edit)
	{

		$afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();
		$afiliacionesGrupofamiliarModel = new Administracion_Model_DbTable_Afiliaciongrupofamiliar();
		$firmasModel = new Administracion_Model_DbTable_Firmas();
		$comiteModel = new Administracion_Model_DbTable_Comiteafiliacion();
		
		$data = $this->getData();
		
		if ($data['email'] == "") {
			$a = $_POST['familia'];
			$uploadDocument = new Core_Model_Upload_Document();
			if ($_FILES['archivo_cedula']['name'] != '') {
			$data['archivo_cedula'] = $uploadDocument->upload("archivo_cedula");
			}
			if ($_FILES['archivo_desprendible']['name'] != '') {
			$data['archivo_desprendible'] = $uploadDocument->upload("archivo_desprendible");
			}
			if ($_FILES['archivo_contrato']['name'] != '') {
			$data['archivo_contrato'] = $uploadDocument->upload("archivo_contrato");
			}
			switch ($step) {
			case 1:
				if ($edit == '0' || $edit == '') {
					
					// validacion de si existe ya la afiliacion 
					$documento = $this->_getSanitizedParam("documento");
					$existeAf = $afiliacionesModel->getList(" documento = '".$documento."' "," id DESC")[0];
					
					if (!$existeAf) {
						$id = $afiliacionesModel->insert($data);
					} else {
						$id = $existeAf->id;
					}
					
					$email = $data['correo'];
					// $this->enviarCorreo2($id, $email);
				} else if ($edit == '1') {
					$afiliacionesModel->updateStep1($data, $id_solicitud);
					$id = $id_solicitud;
				}
				return $id;
				break;
			case 2:
				$afiliacionesModel->updateStep2($data, $id_solicitud);
				$afiliacionesModel->editField($id_solicitud,"validacion",'');
				$afiliacionesModel->editField($id_solicitud,"enviado_oficial",'0');
				$afiliacionesModel->editField($id_solicitud,"fecha_solicitud", date("Y-m-d H:i:s"));
				$firmasModel->deleteFirma($id_solicitud);
				$comiteModel->deleteComite($id_solicitud);
				$id = $id_solicitud;
				break;
			case 3:
				$afiliacionesModel->updateStep3($data, $id_solicitud);
				$id = $id_solicitud;
				break;
			case 4:
				$afiliacionesModel->updateStep4($data, $id_solicitud);
				$id = $id_solicitud;
				$contador_familia = 0;
				
				foreach($a["nombres_familia"] as $count_familia){
					if($count_familia != ""){
						$contador_familia++;
					}
				}

				for ($i = 0; $i < $contador_familia; $i++) {
					$data2['afiliacion'] = $id;
					$data2["nombres_familia"] = $a["nombres_familia"][$i];
					$data2['apellidos_familia'] = $a["apellidos_familia"][$i];
					$data2['fecha_nacimiento_familia'] = $a["fecha_nacimiento_familia"][$i];
					$data2['lugar_nacimiento_familia'] = $a["lugar_nacimiento_familia"][$i];
					$data2['documento_familia'] = $a["documento_familia"][$i];
					$data2['tipo_identificacion_familia'] = $a["tipo_identificacion_familia"][$i];
					$data2['parentesco_familia'] = $a["parentesco_familia"][$i];
					if ($a["devolucion_fallecimiento"][$i] != "") {
						$data2['devolucion_fallecimiento'] = $a["devolucion_fallecimiento"][$i];
					} else {
						$data2['devolucion_fallecimiento'] = 0;
					}
					if ($data2["nombres_familia"][$i] != "") {
						$id2 = $afiliacionesGrupofamiliarModel->insert($data2);
					}
				}

				break;
			case 5:
				$afiliacionesModel->updateStep5($data, $id_solicitud);
				$id = $id_solicitud;
				$solicitud = $afiliacionesModel->getById($id);
				if ($this->enviarCorreo($id, $solicitud->correo) == true) {
					header('location: /page/afiliacion/final?envio=1&correo=' . $solicitud->correo . '');
				} else {
					header('location: /page/afiliacion/final?envio=1&correo=' . $solicitud->correo . '');
				}
				break;
			}
			$data2 = array();
			$data3 = array();
			if ($id > 0) {
				$data['id'] = $id;
				$data['log_log'] = print_r($data, true);
				$data['log_tipo'] = 'CREAR AFILIACION';
				$logModel = new Administracion_Model_DbTable_Log();
				$logModel->insert($data);
			}
			
			// if ($id > 0) {
			//   if ($this->enviarCorreo($id) == true) {
			//     header('location: /page/afiliacion?envio=1&correo=' . $this->_getSanitizedParam("correo") . '');
			//   } else {
			//     header('location: /page/afiliacion?envio=2&correo=false');
			//   }
			// } else {
			//   header('location: /page/afiliacion?envio=3&correo=false');
			// }
		}
	}
	
	public function getCiudades(){
	    $ciudadModel = new Administracion_Model_DbTable_Ciudad();
		$ciudades = $ciudadModel->getList("departamento !=''", " nombre ASC ");
		
		$array = array();
		foreach ($ciudades as $value){
		    $array[$value->codigo] = utf8_encode($value->nombre)." (".utf8_encode($value->departamento).")";
		}
		
		return $array;
	}

	public function insertAction(){
		$this->setLayout('blanco');
		$a=$_POST['familia'];
		$afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();
		$afiliacionesGrupofamiliarModel = new Administracion_Model_DbTable_Afiliaciongrupofamiliar();
			$data = $this->getData();

			$uploadDocument =  new Core_Model_Upload_Document();
			if($_FILES['archivo_cedula']['name'] != ''){
				$data['archivo_cedula'] = $uploadDocument->upload("archivo_cedula");
			}
			if($_FILES['archivo_desprendible']['name'] != ''){
				$data['archivo_desprendible'] = $uploadDocument->upload("archivo_desprendible");
			}
			if($_FILES['archivo_contrato']['name'] != ''){
				$data['archivo_contrato'] = $uploadDocument->upload("archivo_contrato");
			}
			$id = $afiliacionesModel->insert($data);
			$data2=array();
			for ($i=0; $i <= count($a) ; $i++) { 
				$data2['afiliacion'] = $id;
				$data2["nombres_familia"]= $a["nombres_familia"][$i];
				$data2['apellidos_familia'] = $a["apellidos_familia"][$i];
				$data2['fecha_nacimiento_familia'] = $a["fecha_nacimiento_familia"][$i];
				$data2['lugar_nacimiento_familia'] = $a["lugar_nacimiento_familia"][$i];
				$data2['documento_familia'] = $a["documento_familia"][$i];
				$data2['tipo_identificacion_familia'] = $a["tipo_identificacion_familia"][$i];
				$data2['parentesco_familia'] = $a["parentesco_familia"][$i];
				$data2['devolucion_fallecimiento'] = $a["devolucion_fallecimiento"][$i];
				if($data2["nombres_familia"]!=""){
				$id2=$afiliacionesGrupofamiliarModel->insert($data2);
				}
			}

			$data['id']= $id;
			$data['log_log'] = print_r($data,true);
			$data['log_tipo'] = 'CREAR AFILIACION';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);
		if($id>0){	
		if($this->enviarCorreo($id)==true){
			header('location: /page/afiliacion?envio=1&correo='.$this->_getSanitizedParam("correo").'');
		}else{
			header('location: /page/afiliacion?envio=2');
		}
	}else{
		header('location: /page/afiliacion?envio=2');
	}
		
	}
	private function getData()
	{
		$data = array();
		$data['tipo_solicitud'] = $this->_getSanitizedParam("tipo_solicitud");
		$data['nombres'] = $this->_getSanitizedParam("nombres");
		$data['apellidos'] = $this->_getSanitizedParam("apellidos");
		$data['fecha_nacimiento'] = $this->_getSanitizedParam("fecha_nacimiento");
		if($this->_getSanitizedParam("lugar_nacimiento") == '' ) {
			$data['lugar_nacimiento'] = '0';
		} else {
			$data['lugar_nacimiento'] = $this->_getSanitizedParam("lugar_nacimiento");
		}
		$data['documento'] = $this->_getSanitizedParam("documento");
		$data['tipo_identificacion'] = $this->_getSanitizedParam("tipo_identificacion");
		$data['referido_nombre'] = $this->_getSanitizedParam("referido_nombre");
		$data['referido_documento'] = $this->_getSanitizedParam("referido_documento");
		$data['genero'] = $this->_getSanitizedParam("genero");
		$data['estado_civil'] = $this->_getSanitizedParam("estado_civil");
		$data['mujer_cabeza_familia'] = $this->_getSanitizedParam("mujer_cabeza_familia");
		if($this->_getSanitizedParam("personas_cargo") == '' ) {
			$data['personas_cargo'] = '0';
		} else {
			$data['personas_cargo'] = $this->_getSanitizedParam("personas_cargo");
		}
		$data['direccion_residencia'] = $this->_getSanitizedParam("direccion_residencia");
		$data['barrio'] = $this->_getSanitizedParam("barrio");
		if($this->_getSanitizedParam("ciudad") == '' ) {
			$data['ciudad'] = '0';
		} else {
			$data['ciudad'] = $this->_getSanitizedParam("ciudad");
		}
		$data['celular'] = $this->_getSanitizedParam("celular");
		$data['reside_vivienda'] = $this->_getSanitizedParam("reside_vivienda");
		if($this->_getSanitizedParam("estrato") == '' ) {
			$data['estrato'] = '0';
		} else {
			$data['estrato'] = $this->_getSanitizedParam("estrato");
		}
		$data['nivel_estudios'] = $this->_getSanitizedParam("nivel_estudios");
		$data['tipo_solicitud'] = $this->_getSanitizedParam("tipo_solicitud");
		$data['correo'] = $this->_getSanitizedParam("correo");
		$data['correo_laboral'] = $this->_getSanitizedParam("correo_laboral");
		$data['profesion'] = $this->_getSanitizedParam("profesion");
		$data['envio_correspondencia'] = $this->_getSanitizedParam("envio_correspondencia");
		$data['tipo_vinculacion'] = $this->_getSanitizedParam("tipo_vinculacion");
		$data['subdireccion_trabajo'] = $this->_getSanitizedParam("subdireccion_trabajo");
		$data['dependencia_trabajo'] = $this->_getSanitizedParam("dependencia_trabajo");
		$data['fecha_ingreso'] = $this->_getSanitizedParam("fecha_ingreso");
		$data['cargo'] = $this->_getSanitizedParam("cargo");
		if($this->_getSanitizedParam("sueldo_basico") == '' ) {
			$data['sueldo_basico'] = '0';
		} else {
			$data['sueldo_basico'] = $this->quitarPuntos($this->_getSanitizedParam("sueldo_basico"));
		}
		$data['telefono'] = $this->_getSanitizedParam("telefono");
		$data['extension'] = $this->_getSanitizedParam("extension");
		if($this->_getSanitizedParam("porcentaje_aporteahorro") == '' ) {
			$data['porcentaje_aporteahorro'] = '0';
		} else {
			$data['porcentaje_aporteahorro'] = $this->_getSanitizedParam("porcentaje_aporteahorro");
		}
		if($this->_getSanitizedParam("suma_aporteahorro") == '' ) {
			$data['suma_aporteahorro'] = '0';
		} else {
			$data['suma_aporteahorro'] =$this->quitarPuntos($this->_getSanitizedParam("suma_aporteahorro"));
		}
		$data['mes_aporteahorro'] = $this->_getSanitizedParam("mes_aporteahorro");
		if($this->_getSanitizedParam("suma_ahorrovol") == '' ) {
			$data['suma_ahorrovol'] = '0';
		} else {
			$data['suma_ahorrovol'] = $this->quitarPuntos($this->_getSanitizedParam("suma_ahorrovol"));
		}
		$data['mes_ahorrovol'] = $this->_getSanitizedParam("mes_ahorrovol");
		$data['cuenta_nomina'] = $this->_getSanitizedParam("cuenta_nomina");
		$data['banco'] = $this->_getSanitizedParam("banco");
		$data['tipo_cuenta'] = $this->_getSanitizedParam("tipo_cuenta");
		if($this->_getSanitizedParam("total_activos") == '' ) {
			$data['total_activos'] = '0';
		} else {
			$data['total_activos'] = $this->quitarPuntos($this->_getSanitizedParam("total_activos"));
		}
		if($this->_getSanitizedParam("total_pasivos") == '' ) {
			$data['total_pasivos'] = '0';
		} else {
			$data['total_pasivos'] = $this->quitarPuntos($this->_getSanitizedParam("total_pasivos"));
		}
		if($this->_getSanitizedParam("total_patrimonio") == '' ) {
			$data['total_patrimonio'] = '0';
		} else {
			$data['total_patrimonio'] = $this->quitarPuntos($this->_getSanitizedParam("total_patrimonio"));
		}
		if($this->_getSanitizedParam("ingresos_mensuales") == '' ) {
			$data['ingresos_mensuales'] = '0';
		} else {
			$data['ingresos_mensuales'] = $this->quitarPuntos($this->_getSanitizedParam("ingresos_mensuales"));
		}
		if($this->_getSanitizedParam("otros_ingresos") == '' ) {
			$data['otros_ingresos'] = '0';
		} else {
			$data['otros_ingresos'] = $this->quitarPuntos($this->_getSanitizedParam("otros_ingresos"));
		}
		if($this->_getSanitizedParam("egresos_mensuales") == '' ) {
			$data['egresos_mensuales'] = '0';
		} else {
			$data['egresos_mensuales'] = $this->quitarPuntos($this->_getSanitizedParam("egresos_mensuales"));
		}
		$data['descripcion_otros_ingresos'] = $this->_getSanitizedParam("descripcion_otros_ingresos");
		$data['poder_publico'] = $this->_getSanitizedParam("poder_publico");
		$data['recursos_publicos'] = $this->_getSanitizedParam("recursos_publicos");
		$data['reconocimiento_publico'] = $this->_getSanitizedParam("reconocimiento_publico");
		$data['familiares'] = $this->_getSanitizedParam("familiares");
		$data['operaciones_moneda_extranjera'] = $this->_getSanitizedParam("operaciones_moneda_extranjera");
		$data['cuentas_moneda_extranjera'] = $this->_getSanitizedParam("cuentas_moneda_extranjera");
		$data['banco_pep'] = $this->_getSanitizedParam("banco_pep");
		$data['cuenta_pep'] = $this->_getSanitizedParam("cuenta_pep");
		$data['moneda'] = $this->_getSanitizedParam("moneda");
		$data['ciudad_pep'] = $this->_getSanitizedParam("ciudad_pep");
		$data['pais_pep'] = $this->_getSanitizedParam("pais_pep");
		$data['nombres_referencias_familiares'] = $this->_getSanitizedParam("nombres_referencias_familiares");
		$data['apellidos_referencias_familiares'] = $this->_getSanitizedParam("apellidos_referencias_familiares");
		$data['celular_referencias_familiares'] = $this->_getSanitizedParam("celular_referencias_familiares");
		$data['parentesco_referencias_familiares'] = $this->_getSanitizedParam("parentesco_referencias_familiares");
		$data['nombres_referencias_personales'] = $this->_getSanitizedParam("nombres_referencias_personales");
		$data['apellidos_referencias_personales'] = $this->_getSanitizedParam("apellidos_referencias_personales");
		$data['celular_referencias_personales'] = $this->_getSanitizedParam("celular_referencias_personales");
		$data['parentesco_referencias_personales'] = $this->_getSanitizedParam("parentesco_referencias_personales");
		$data['fecha_solicitud'] = date("Y-m-d H:i:s");
		$data['autorizacion_nombres'] = $this->_getSanitizedParam("autorizacion_nombres");
		$data['autorizacion_cedula'] = $this->_getSanitizedParam("autorizacion_cedula");
		$data['autorizacion_expedicion'] = $this->_getSanitizedParam("autorizacion_expedicion");
		$data['fecha_expedicion'] = $this->_getSanitizedParam("fecha_expedicion");
		$data['archivo_cedula'] = $this->_getSanitizedParam("archivo_cedula");
		$data['archivo_desprendible'] = $this->_getSanitizedParam("archivo_desprendible");
		$data['archivo_contrato'] = $this->_getSanitizedParam("archivo_contrato");
		$data['vaildacion'] = $this->_getSanitizedParam("vaildacion");
		$data['fecha_validacion'] = $this->_getSanitizedParam("fecha_validacion");
		return $data;
	}
	private function getDataGrupofamiliar($id)
	{
		$data = array();

			$data['afiliacion'] = $id;
		
		$data['nombres_familia'] = $this->_getSanitizedParam("nombres_familia");
		$data['apellidos_familia'] = $this->_getSanitizedParam("apellidos_familia");
		$data['fecha_nacimiento_familia'] = $this->_getSanitizedParam("fecha_nacimiento_familia");
		$data['lugar_nacimiento_familia'] = $this->_getSanitizedParam("lugar_nacimiento_familia");
		$data['documento_familia'] = $this->_getSanitizedParam("documento_familia");
		$data['tipo_identificacion_familia'] = $this->_getSanitizedParam("tipo_identificacion_familia");
		$data['parentesco_familia'] = $this->_getSanitizedParam("parentesco_familia");
		if($this->_getSanitizedParam("devolucion_fallecimiento") == '' ) {
			$data['devolucion_fallecimiento'] = '0';
		} else {
			$data['devolucion_fallecimiento'] = $this->_getSanitizedParam("devolucion_fallecimiento");
		}
		return $data;
	}
	public function enviarCorreo($id, $correo){

		$hash = md5($id."omeg".$id);
		$enlace="https://www.fesdis.com.co/page/afiliacion/firma?hash=".$hash."&id=".$id."#firma";
		$asunto = "Solicitud firma electrónica afiliación FESDIS";
		$content = 'Por favor ingrese en el siguiente enlace para continuar el proceso de firma electrónica';
		$enlace_completo = $enlace;

		$afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();
		$dataAf = $afiliacionesModel->getById($id);
		$dataAf->enlace = $enlace;
		$dataAf->asunto = $asunto;
		$dataAf->content = $content;
		$dataAf->enlace_completo = $enlace_completo;

		$sendingemail = new Core_Model_Sendingemail($this->_view);
		$sendingemail->notificaAfiliacion($dataAf);
		
	}

	public function enviarCorreo2($id,$correo)
	{
		// $correo = $this->_getSanitizedParam("correo");
		$hash = md5($id."omeg".$id);
		$enlace="https://www.fesdis.com.co/page/afiliacion/step1?id=" . $id;
		$emailModel = new Core_Model_Mail();
		$asunto = "Solicitud afiliación FESDIS";
		$content = '<p>Apreciado Colaborador, ha iniciado su proceso de afiliación a FESDIS, por favor ingrese al siguiente enlace para continuar con el proceso, en caso de no haber terminado el proceso de afiliación.
			</p><a href="' . $enlace . '" target="_blank">Ingrese aquí</a><br><br>';

		$emailModel->getMail()->setFrom("notificaciones@fesdis.com.co", "Notificaciones FESDIS");
		$emailModel->getMail()->addAddress("$correo", "Notificaciones FESDIS");
		//$emailModel->getMail()->addBCC("desarrollo1@omegawebsystems.com", "Notificaciones FONDTODOS");
		//$emailModel->getMail()->addBCC("desarrollo2@omegawebsystems.com", "Notificaciones FONDTODOS");

		$emailModel->getMail()->Subject = $asunto;
		$emailModel->getMail()->msgHTML($content);
		$emailModel->getMail()->AltBody = $content;
		return $emailModel->sed();
	}
	public function firmaAction(){
		$id=$this->_getSanitizedParam("id");
		$hash = md5($id."omega2020".$id);
		$hash3 = md5($id."omeg".$id);
		$hash2=$this->_getSanitizedParam("hash");

		if(($hash==$hash2 || $hash3==$hash2) and $hash!="" and $id!="" ){
			//$header = $this->_view->getRoutPHP('modules/page/Views/partials/botonera2.php');
			$this->getLayout()->setData("header","");
			$afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();
			$firmasModel=new Administracion_Model_DbTable_Firmas();
			$afiliacionesGrupofamiliarModel = new Administracion_Model_DbTable_Afiliaciongrupofamiliar();
			$ciudadModel = new Administracion_Model_DbTable_Ciudad();
			$existe=$firmasModel->getList("afiliacion=".$id."","");
			$this->_view->existe=$existe;
			$this->_view->ciudades = $ciudadModel->getList(""," nombre ASC ");
			$this->_view->afiliacion=$afiliacionesModel->getList("id='$id'","")[0];
			$this->_view->afiliacionGf=$afiliacionesGrupofamiliarModel->getList("afiliacion='$id'","");

		}else{
			header('location: /page/afiliacion/');
		}
	}
	public function firmarAction(){
		if($this->_getSanitizedParam("submit")=="enviar"){
		    $afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();
			$firmasModel = new Administracion_Model_DbTable_Firmas();
			$data = $this->getDataFirmas();
			$id = $firmasModel->insert($data);
			
			$data['id']= $id;
			$data['log_log'] = print_r($data,true);
			$data['log_tipo'] = 'CREAR FIRMA';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);
			
			$firma = $firmasModel->getById($id);
            $this->enviarAsesor($firma->afiliacion);
            $this->enviarCorreofirma($firma->afiliacion);
            
            $id_afiliacion = $firma->afiliacion;
            $afiliacionesModel->editField($id_afiliacion,"validacion",'1');
            
			header('location: /page/afiliacion/guardado');

		}else{
			header('location: /page/afiliacion/');
		}
	}
	
	public function guardadoAction(){
        $header = $this->_view->getRoutPHP('modules/page/Views/partials/botonera2.php');
        $this->getLayout()->setData("header",$header);
    
    }
    
	public function enviarCorreofirma($id) {

		$enlace = "";
		$asunto = "Solicitud firma electrónica afiliación FESDIS";
		$content = 'El documento ha sido firmado exitosamente, la solicitud ingresa a proceso de validación, pronto estaremos notificando una cordial Bienvenida a nuestro Fondo de empleados.';
		$enlace_completo = "";

		$afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();
		$dataAf = $afiliacionesModel->getById($id);
		$dataAf->enlace = $enlace;
		$dataAf->asunto = $asunto;
		$dataAf->content = $content;
		$dataAf->enlace_completo = $enlace_completo;

		$sendingemail = new Core_Model_Sendingemail($this->_view);
		$sendingemail->notificaAfiliacion($dataAf);

	}

  public function enviarAsesor($id)
  {
    
    $firmaModel = new Administracion_Model_DbTable_Firmas();
	$userModel = new Administracion_Model_DbTable_Usuario();
		
	$firmas = $firmaModel->getList("afiliacion='$id'", "id DESC")[0];
    
    $this->_view->id = $id;
    $this->_view->numero = $numero = str_pad($id, 6, "0", STR_PAD_LEFT);

	$hash = md5("omega" . $id);

	$aprobadores = $userModel->getById("3");
	$email = $aprobadores->user_email;
    $user_id = $aprobadores->user_id;

	$codificado = base64_encode($user_id);
    $codificado = str_replace("=", "_", $codificado);

	$enlace = "https://fesdis.com.co/page/general/index?id=" . $id . "&e=" . $hash . "&f=" . $firmas->id . "&i=" . $codificado . "'";
	$asunto = "Solicitud aprobación de la afiliación No. WEB".$numero;
	$content = 'Apreciado Colaborador, la solicitud de afiliación No. WEB'.$numero.' requiere de su validación:<br> Por favor ingrese al siguiente enlace y valide su solicitud<br>';
	$enlace_completo = $enlace;

	$dataAf = new stdClass();
	$dataAf->enlace = $enlace;
	$dataAf->asunto = $asunto;
	$dataAf->content = $content;
	$dataAf->enlace_completo = $enlace_completo;
	$dataAf->correo = $email;

    $sendingemail = new Core_Model_Sendingemail($this->_view);
	$sendingemail->notificaAfiliacion($dataAf);

  }
  
	private function getDataFirmas()
	{
		$data = array();
		if($this->_getSanitizedParam("afiliacion") == '' ) {
			$data['afiliacion'] = '0';
		} else {
			$data['afiliacion'] = $this->_getSanitizedParam("afiliacion");
		}
		$data['fecha_firma'] = date("Y-m-d H:i:s");
		$data['ip'] = $_SERVER['REMOTE_ADDR'];
		$data['firma'] = $this->_getSanitizedParam("firma");
		$data['font'] = $this->_getSanitizedParam("font-input");
		if($this->_getSanitizedParam("validacion") == '' ) {
			$data['validacion'] = '0';
		} else {
			$data['validacion'] = $this->_getSanitizedParam("validacion");
		}
		return $data;
	}
	public function quitarPuntos($x){
		$x=str_replace(".","",$x);
		return $x;
	}
	public function validarUsuarioAction(){
        header('Content-Type:application/json');
		$this->setLayout('blanco');
		$afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();
	   $cedula=$this->_getSanitizedParam("documento");
	   $afiliaciones=$afiliacionesModel->getList("documento=$cedula","");
	   $solicitud=count($afiliaciones);
        $respuesta["solicitud"]=$solicitud;
		echo json_encode($respuesta);

    }

	public function validarReferidoAction(){
        header('Content-Type:application/json');
		$this->setLayout('blanco');
		$documento = preg_replace('/[^0-9]/', '', $this->_getSanitizedParam("documento"));
		$respuesta = array("afiliado" => false, "nombre" => "");
		if ($documento != '') {
			$userModel = new Administracion_Model_DbTable_Usuario();
			$usuario = $userModel->getList("user_user = '".$documento."' AND user_level = '16' AND user_state = '1'", "")[0];
			if ($usuario) {
				$respuesta["afiliado"] = true;
				$respuesta["nombre"] = trim($usuario->user_names." ".$usuario->user_lastnames);
			}
		}
		echo json_encode($respuesta);
    }

	public function buscarReferidoAction(){
        header('Content-Type:application/json');
		$this->setLayout('blanco');
		$termino = trim($this->_getSanitizedParam("q"));
		$resultados = array();
		if (mb_strlen($termino) >= 2) {
			$afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();
			$escapado = mysqli_real_escape_string(App::getDbConnection()->getConnection(), $termino);
			$filtro = "validacion = '1' AND (documento LIKE '%".$escapado."%' OR nombres LIKE '%".$escapado."%' OR apellidos LIKE '%".$escapado."%')";
			$afiliaciones = $afiliacionesModel->getListPages($filtro, "nombres ASC", 0, 15);
			foreach ($afiliaciones as $afiliacion) {
				$resultados[] = array(
					"documento" => $afiliacion->documento,
					"nombre" => trim($afiliacion->nombres." ".$afiliacion->apellidos),
				);
			}
		}
		echo json_encode($resultados);
    }
	
	public function finalAction()
	{
		$header = $this->_view->getRoutPHP('modules/page/Views/partials/botonera2.php');
		$this->getLayout()->setData("header", $header);
	}

}   

?>