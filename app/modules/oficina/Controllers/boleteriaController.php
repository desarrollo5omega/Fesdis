<?php 

/**
*
*/

class Oficina_boleteriaController extends Oficina_mainController
{
	public $botonpanel = 1;

    public function indexAction(){

        $title = "Solicitud de Boletería";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;

        $userModel = new Page_Model_DbTable_Usuario();
		$id = Session::getInstance()->get("kt_oficina_login_id","");
		$this->_view->buscar = $userModel->getById($id);
		$fechaactual = date('Y-m-d');
        $eventoModel = new Page_Model_DbTable_Boleteriaevento();
        $terminosModel = new Administracion_Model_DbTable_Terminos();
        $this->_view->boleta = $eventoModel->getList("'$fechaactual' < boleteriaevento_fechalimite	","orden ASC");
        $boletaModel = new Page_Model_DbTable_Boletaevento();
        $this->_view->tipoboleta = $boletaModel->getList("","orden ASC"); 
        $terminos = $terminosModel->getList("terminos_id = '2'","");
        $this->_view->terminosboleteria = $terminos;
        //$protecciondatos = $terminosModel->getList("terminos_id = '4'","");
        //$this->_view->proteccion = $protecciondatos;
        //header('Location: /oficina/');
    }
    
    public function preciosboleteriaAction(){
		header('Content-Type: application/json');

		$boletaeventoModel = new Administracion_Model_DbTable_Boletaevento();
		$inscripcionesModel = new Administracion_Model_DbTable_Inscripcionesboleteria();

		$id = $this->_getSanitizedParam("id");
		$boleta = $boletaeventoModel->getById($id);

		// Calcular boletas recargadas
		$recargasInfo = $boletaeventoModel->verRecarga2($id);
		$recargaTotal = 0;
		foreach ($recargasInfo as $r) {
			$recargaTotal += $r->recarga_cantidad;
		}

		// Cantidad total de boletas habilitadas
		$totalBoletas = floatval($boleta->boletaevento_cantidad) + floatval($recargaTotal);

		// Calcular boletas ya compradas
		$compradas = 0;
		$list = $inscripcionesModel->getList(
			"(estado_validacion IS NULL OR estado_validacion = 'Aprobado') 
			 AND inscripcionboleteria_tipoboleta = '".$id."'",
		"");

		foreach ($list as $item) {
			$compradas += $item->inscripcionboleteria_cantidad;
		}

		// Boletas disponibles
		$disponibles = $totalBoletas - $compradas;

		$precios = array(
			'precio'      => $boleta->boletaevento_precio,
			'disponibles' => $disponibles
		);

		$this->setLayout("blanco");
		echo json_encode($precios);
	}

    
    public function detalleboleteriaAction(){
		header('Content-Type: application/json');
		$boletaeventoModel = new Page_Model_DbTable_Boletaevento();
		$recargas = new Administracion_Model_DbTable_Boletaevento();

		$identificador = $this->_getSanitizedParam("id");
		$detail = $boletaeventoModel->getById($identificador);
		$detalle  = $detail->boletaevento_detalle;

		$boletas_num = 0;
		$cantidad_compradas = 0;

		$modelData = new Administracion_Model_DbTable_Inscripcionesboleteria();
		$data = $modelData->getList(" inscripcionboleteria_tipoboleta = '".$identificador."' AND (estado_validacion IS NULL OR estado_validacion = 'Aprobado') ","");

		$recarga = $recargas->verRecarga2($identificador);
		foreach ($recarga as $valor) {
			$boletas_num += $valor->recarga_cantidad;
		}

		foreach ($data as $value) {
			$cantidad_compradas += $value->inscripcionboleteria_cantidad;
		}

		$cantidad_boletas = $detail->boletaevento_cantidad + $boletas_num;
		$disponibles = $cantidad_boletas - $cantidad_compradas;
		$respuesta["as"] = " inscripcionboleteria_evento = '".$identificador."' AND (estado_validacion IS NULL OR estado_validacion = 'Aprobado') ";
 		$respuesta["detalle"] = $detalle;
		$respuesta["disponibles"] = $disponibles;

		$this->setLayout("blanco");
		echo json_encode($respuesta);
    }
    
    public function boletasAction(){
        $this->setLayout("blanco");
        $id = $this->_getSanitizedParam("id");
        $boletaModel = new Page_Model_DbTable_Boletaevento(); 

        $boletas = $boletaModel->getList("boletaevento_evento = '$id'","");

		$output = '<option value="" >Seleccionar Producto</option>';

		foreach ($boletas as $value){
			$output .= '<option value="'.$value->boletaevento_id.'">'.$value->boletaevento_tipo.'</option>';
		}

		$res = array();
		$res['output'] = $output;
		die(json_encode($res));
    }
    
    public function insertAction(){
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf"); 

		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {	

			$data = $this->getData();
			$inscripcionesModel = new Page_Model_DbTable_Inscripcionesboleteria();

			// Insert principal
			$id = $inscripcionesModel->insert($data);
			$inscripcionesModel->changeOrder($id, $id);

			$data['id'] = $id;

			// Validar stock
			$reStock = $this->validaStock($id);

			// Instancias
			$userBolteria = new Administracion_Model_DbTable_Modulos();
			$userModel    = new Administracion_Model_DbTable_Usuario();
			$email        = new Core_Model_Sendingemail($this->_view);

			// Obtener encargados
			$listarUser = $userBolteria->getListPermisos(" user_mod_mod = '18' ","");

			$correosEnviados = [];

			foreach ($listarUser as $encargado) {

				$id_usuarios = $encargado->user_mod_user;
				$infoUser = $userModel->getList(" user_id = '".$id_usuarios."' ","")[0];

				if (!$infoUser) continue;

				$correo = trim(strtolower($infoUser->user_email));

				// Si ya se envió, no volver a mandarlo
				if (in_array($correo, $correosEnviados)) {
					continue;
				}

				$correosEnviados[] = $correo;

				$dataTemp = $data;
				$dataTemp["correo"]   = $correo;
				$dataTemp["asociado"] = "";

				$email->confirmacion3($dataTemp);
			}

			// Correo al asociado (cliente)
			$data["asociado"] = "1";
			$data["correo"]   = $data['inscripcionboleteria_correo'];

			// También evitar repetidos por si está duplicado en lista
			if (!in_array(trim(strtolower($data["correo"])), $correosEnviados)) {
				$email->confirmacion3($data);
			}

			// Redirección según valor
			if ($data['inscripcionboleteria_total'] >= 500000){
				header("Location: https://creditos.fesdis.com.co/");
			} else {
				header("Location: /oficina/boleteria/confirmacion3?inscripcion=".$id);
			}
		}
	}


	public function validaStock($id) {

		$inscripcionesModel = new Administracion_Model_DbTable_Inscripcionesboleteria();
		$dataIns = $inscripcionesModel->getById($id);

		if ($dataIns->inscripcionboleteria_tipoboleta) {

			$boletaeventoModel = new Administracion_Model_DbTable_Boletaevento();
			$id_evento = $dataIns->inscripcionboleteria_tipoboleta;

			$boletaInfo    = $boletaeventoModel->getById($id_evento);
			$recargasInfo  = $boletaeventoModel->verRecarga2($id_evento);

			// -------------------------------------------
			// 1. Obtener compras anteriores
			// -------------------------------------------
			$totalCompradas = $inscripcionesModel->getList(
				" (estado_validacion IS NULL OR estado_validacion = 'Aprobado') 
				  AND inscripcionboleteria_tipoboleta = '".$id_evento."' ",
				""
			);

			$compradas = 0;
			foreach ($totalCompradas as $value) {
				$compradas += $value->inscripcionboleteria_cantidad;
			}

			// -------------------------------------------
			// 2. SUMAR la compra recién insertada
			// -------------------------------------------
			$compradas += floatval($dataIns->inscripcionboleteria_cantidad);

			// -------------------------------------------
			// 3. Calcular cantidad real de boletas disponibles
			// -------------------------------------------
			$boletas_num = 0;
			foreach ($recargasInfo as $valor) {
				$boletas_num += $valor->recarga_cantidad;
			}

			$cantidad_boletas = floatval($boletaInfo->boletaevento_cantidad) + floatval($boletas_num);

			$disponibles = $cantidad_boletas - $compradas;

			if ($cantidad_boletas > 0) {
				$porcentaje = ($disponibles / $cantidad_boletas) * 100;
			} else {
				$porcentaje = 0;
			}

			$porcentaje = number_format($porcentaje, 2);

			// -------------------------------------------
			// 4. Si el porcentaje baja de 20% → enviar correo
			// -------------------------------------------
			if ($porcentaje <= 20) {

				$enlace = "https://fesdis.com.co/administracion/boletaevento/";

				$asunto = "Stock bajo Boletería del Evento: " . $boletaInfo->boletaevento_tipo;

				$content = 'El stock del Evento <b>'.$boletaInfo->boletaevento_tipo.'</b> 
							se encuentra en un <b>'.$porcentaje.'%</b><br>
							Por favor ingrese al siguiente enlace para verificar el stock del evento:<br>';

				$dataAf = new stdClass();
				$dataAf->enlace          = $enlace;
				$dataAf->asunto          = $asunto;
				$dataAf->content         = $content;
				$dataAf->enlace_completo = $enlace;
				$dataAf->tipo            = 'Boletería';
				$dataAf->correo          = 'desarrollo5@omegawebsystems.com';

				$sendingemail = new Core_Model_Sendingemail($this->_view);
				$sendingemail->notificaAfiliacion($dataAf);
			}

			// Retornar data util si quieres usarlo luego
			return [
				"total"        => $cantidad_boletas,
				"compradas"    => $compradas,
				"disponibles"  => $disponibles,
				"porcentaje"   => $porcentaje
			];
		}

		return null;
	}

	
	public function limpiarstockAction(){
		
		header('Content-Type: application/json');
		
		$id = $this->_getSanitizedParam("id");
		$boleteriaModel = new Administracion_Model_DbTable_Boletaevento();
		$event = $boleteriaModel->getById($id);
		
		$res = array();
		
		if ($event) {
			$res['ok'] = $event;
			$boleteriaModel->editField($id, "boletaevento_cantidad", "0");
		}
			
		die(json_encode($res));
	}

    private function getData()
	{
		$data = array();
		if($this->_getSanitizedParam("inscripcionboleteria_estado") == '' ) {
			$data['inscripcionboleteria_estado'] = '2'; // Se guardan en estado Pendiente
		} else {
			$data['inscripcionboleteria_estado'] = $this->_getSanitizedParam("inscripcionboleteria_estado");
		}
		$data['inscripcionboleteria_documento'] = $this->_getSanitizedParam("inscripcionboleteria_documento");
		$data['inscripcionboleteria_nombre'] = $this->_getSanitizedParam("inscripcionboleteria_nombre");
		$data['inscripcionboleteria_correo'] = $this->_getSanitizedParam("inscripcionboleteria_correo");
		$data['inscripcionboleteria_telefono'] = $this->_getSanitizedParam("inscripcionboleteria_telefono");
		$data['cproducto'] = $this->_getSanitizedParam("cproducto");
		$data['inscripcionboleteria_direccion'] = $this->_getSanitizedParam("inscripcionboleteria_direccion");
		$data['inscripcionboleteria_email'] = $this->_getSanitizedParam("inscripcionboleteria_email");
		$data['inscripcionboleteria_oficina'] = $this->_getSanitizedParam("inscripcionboleteria_oficina");
		$data['inscripcionboleteria_evento'] = $this->_getSanitizedParam("inscripcionboleteria_evento");
		$data['inscripcionboleteria_tipoboleta'] = $this->_getSanitizedParam("inscripcionboleteria_tipoboleta");
		$data['inscripcionboleteria_cantidad'] = $this->_getSanitizedParam("inscripcionboleteria_cantidad");
		$data['inscripcionboleteria_cuotas'] = $this->_getSanitizedParam("inscripcionboleteria_cuotas");
		$data['centrega'] = $this->_getSanitizedParam("centrega");
		$data['inscripcionboleteria_fechaobra'] = $this->_getSanitizedParam("inscripcionboleteria_fechaobra");
		$data['inscripcionboleteria_obra'] = $this->_getSanitizedParam("inscripcionboleteria_obra");
		$data['inscripcionboleteria_silla'] = $this->_getSanitizedParam("inscripcionboleteria_silla");
		$data['inscripcionboleteria_hora'] = $this->_getSanitizedParam("inscripcionboleteria_hora");
		$data['inscripcionboleteria_periodo'] = $this->_getSanitizedParam("inscripcionboleteria_periodo");
		
		if ($this->_getSanitizedParam("inscripcionboleteria_valorboleta") == "") {
			if ($this->_getSanitizedParam("inscripcionboleteria_valorboleta2") != "") {
				$data['inscripcionboleteria_valorboleta'] = $this->_getSanitizedParam("inscripcionboleteria_valorboleta2");
			}	
		} else {
			$data['inscripcionboleteria_valorboleta'] = $this->_getSanitizedParam("inscripcionboleteria_valorboleta");
		}
		
		if($this->_getSanitizedParam("inscripcionboleteria_total") == '' ) {
			$data['inscripcionboleteria_total'] = '0';
		} else {
			$data['inscripcionboleteria_total'] = $this->_getSanitizedParam("inscripcionboleteria_total");
		}
		$data['inscripcionboleteria_observaciones'] = $this->_getSanitizedParam("inscripcionboleteria_observaciones");
		$data['inscripcionboleteria_fecha'] = date('Y-m-d H:i:s');
		return $data;
    }
    public function confirmacion3Action(){
		
		$title = "Confirmación de Solicitud de Boletería";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;
		
		$contentModel = new Page_Model_DbTable_Inscripcionesboleteria();
		$identificador = $this->_getSanitizedParam("inscripcion");
		$this->_view->confirmacion3 = $contentModel->getById($identificador);
		$contentModel = new Page_Model_DbTable_Boletaevento();
		$boletas = $contentModel->getList("","");
		$boleta = array();
		foreach ($boletas as $key => $value) {
			$boleta[$value->boletaevento_id] = $value->boletaevento_tipo;
		}
		$this->_view->boleta = $boleta;
		$contentModel = new Page_Model_DbTable_Boleteriaevento();
		$eventos = $contentModel->getList("","");
		$evento = array(); 
		foreach ($eventos as $key => $value) {
			$evento[$value->boleteriaevento_id] = $value->boleteriaevento_nombre;
		}
		$this->_view->evento = $evento; 
	}

	public function filtercategoryAction(){
		$cproducto = $this->_getSanitizedParam("cproducto");
		
		if ($cproducto == 1 || $cproducto == 2) {
			$query = "boleteriaevento_categoria = '1' OR boleteriaevento_categoria = '2'";
		} else {
			$query = "boleteriaevento_categoria = '3'";
		}

		$boleteriaModel = new Page_Model_DbTable_Boleteriaevento();
        $listproducto = $boleteriaModel->getList("$query","orden ASC");

		$output = '<option value="">Seleccionar Producto</option>';

		foreach ($listproducto as $value){
			$output .= '<option value="'.$value->boleteriaevento_id.'">'.$value->boleteriaevento_nombre.'</option>';
		}

		$res = array();
		$res['output'] = $output;
		die(json_encode($res));
	}


	public function filtertipoentregaAction(){

		header('Content-Type: application/json');
		$id = $this->_getSanitizedParam("inscripcionboleteria_evento");
		$boleteriaModel = new Page_Model_DbTable_Boleteriaevento();
		$event = $boleteriaModel->getById($id);
		//$evento  = array('virtual' => $event->boleteriaevento_virtual, 'fisica' => $event->boleteriaevento_fisica);
		$res = array();
		$res['virtual'] = $event->boleteriaevento_virtual;
		$res['fisica'] = $event->boleteriaevento_fisica;
		//$this->setLayout("blanco");
		die(json_encode($res));
		//echo json_encode($res);
	}
	
	public function buscarCiudadAction(){
		header('Content-Type:application/json');
		$this->setLayout('blanco');
		$respuesta=array();
		$departamento =  $this->_getSanitizedParam('departamento');
        $ciudadesModel = new Administracion_Model_DbTable_Ciudad();
		$ciudades=$ciudadesModel->getList("StateId='".$departamento."'","");
		
		foreach($ciudades as $key => $value){
			$respuesta[$key]["CityId"]=$value->CityId;
			$respuesta[$key]["Municipio"]=utf8_encode($value->Municipio);
		}
		//$respuesta2["p"]="hola";

        echo json_encode($respuesta);

	}
}