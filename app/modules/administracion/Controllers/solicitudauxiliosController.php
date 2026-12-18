<?php
/**
* Controlador de Solicitudauxilios que permite la  creacion, edicion  y eliminacion de los Auxilio del Sistema
*/

class MYPDF extends TCPDF {

	//Page header
	public function Header() {
		// Logo
		$image_file = './skins/page/images/logo.png';
		$this->Image($image_file, 10, 10, 40, '', '', '', 'T', true, 300, '', false, false, 1, false, false, false);
		//$this->Image($image_file, '', '', 40, 40, '', '', '', false, 300, '', false, false, 1, false, false, false);
        // Set font
        $this->SetFont('helvetica', 'B', 8);
        // Title
        
        $fechaActual = strftime("%d de %B del %Y");
        $this->MultiCell(135, 10, 'RETIRO DE AHORRO PROGRAMADO,VOLUNTARIO O CDAT', 1, 'C', 0, 1, '55', '', true, 0, false, true, 10, 'M');
        $this->MultiCell(45, 10, 'Código: TS-FR-06', 1, 'C', 0, 0, 55, '', true, 0, false, true, 10, 'M');
        $this->MultiCell(45, 10, '14 de Junio de 2022', 1, 'C', 0, 0, '', '', true, 0, false, true, 10, 'M');
        $this->MultiCell(45, 10, 'Versión: 2', 1, 'C', 0, 0, '', '', true, 0, false, true, 10, 'M');
	}
	
	 // Page footer
    public function Footer() {
        // Position at 15 mm from bottom
        $this->SetY(-15);
        // Set font
        $this->SetFont('helvetica', 'I', 8);
        // Page number
        //setlocale(LC_ALL,"es_ES");
        //$fechaActual = strftime("%d de %B del %Y");
        $fechaActual = date('d-m-Y'); 
        $this->html = '<span style="text-align: center">Este documento es propiedad de FESDIS, Las copias impresas NO están sometidas a control, la versión controlada de los <br>documentos se encuentra en el SERVIDOR-PUBLICO</span>';
        $this->writeHTML($this->html, true, false, true, false, '');
        //$this->Cell(0, 0, $fechaActual, 0, false, 'C', 0, '', 0, false, 'T', 'M');
    }

}

class Administracion_solicitudauxiliosController extends Administracion_mainController
{
	/**
	 * $mainModel  instancia del modelo de  base de datos Auxilio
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
	protected $_csrf_section = "administracion_solicitudauxilios";

	/**
	 * $namepages nombre de la pvariable en la cual se va a guardar  el numero de seccion en la paginacion del controlador
	 * @var string
	 */
	protected $namepages;


	public $botonpanel = 22;



	/**
     * Inicializa las variables principales del controlador solicitudauxilios .
     *
     * @return void.
     */
	public function init()
	{
		$this->mainModel = new Administracion_Model_DbTable_Solicitudauxilios();
		$this->namefilter = "parametersfiltersolicitudauxilios";
		$this->route = "/administracion/solicitudauxilios";
		$this->namepages ="pages_solicitudauxilios";
		$this->namepageactual ="page_actual_solicitudauxilios";
		$this->_view->route = $this->route;
		if(Session::getInstance()->get($this->namepages)){
			$this->pages = Session::getInstance()->get($this->namepages);
		} else {
			$this->pages = 20;
		}
		parent::init();
	}


	/**
     * Recibe la informacion y  muestra un listado de  Auxilio con sus respectivos filtros.
     *
     * @return void.
     */
	public function indexAction()
	{
		$title = "Administrar Auxilios";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;
		$this->filters();
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$filters =(object)Session::getInstance()->get($this->namefilter);
        $this->_view->filters = $filters;
		$filters = $this->getFilter();
		$order = " aux_id DESC";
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
		$this->_view->estado = $this->getEstado();
		$this->_view->lista_auxilios = $this->getInfo();
	}

	/**
     * Genera la Informacion necesaria para editar o crear un  Auxilio  y muestra su formulario
     *
     * @return void.
     */
	public function manageAction()
	{
		$this->_view->route = $this->route;
		$this->_csrf_section = "manage_solicitudauxilios_".date("YmdHis");
		$this->_csrf->generateCode($this->_csrf_section);
		$this->_view->csrf_section = $this->_csrf_section;
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$id = $this->_getSanitizedParam("id");
		if ($id > 0) {
			$content = $this->mainModel->getById($id);
			if($content->aux_id){
				$this->_view->content = $content;
				$this->_view->routeform = $this->route."/update";
				$title = "Actualizar Auxilio";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}else{
				$this->_view->routeform = $this->route."/insert";
				$title = "Crear Auxilio";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}
		} else {
			$this->_view->routeform = $this->route."/insert";
			$title = "Crear Auxilio";
			$this->getLayout()->setTitle($title);
			$this->_view->titlesection = $title;
		}
	}

	public function actaAction()
	{
		$this->_view->route = $this->route;
		$this->_csrf_section = "manage_solicitudauxilios_".date("YmdHis");
		$this->_csrf->generateCode($this->_csrf_section);
		$this->_view->csrf_section = $this->_csrf_section;
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		
		$title = "Ver Acta";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;

		$id = $this->_getSanitizedParam("id");
		if ($id > 0) {
			$content = $this->mainModel->getById($id);
			if($content->aux_id){
				$this->_view->content = $content;
				$this->_view->lista_auxilios = $this->getInfo();
				$this->_view->lista_campos = $this->getCamposAll();
				$this->_view->lista_files = $this->getFilesAll();
				$this->_view->list_comite = $this->getComite();
				$this->_view->lista_acta = $this->getActa();
				$this->_view->lista_estados = $this->getEstados();
			}
		}
	}


	/*public function getActa() {
		$comiteModel = new Administracion_Model_DbTable_Auxilios();
		$lista_acta = $comiteModel->getListActa("","");
		$array = array();
		foreach ($lista_acta as $value) {
			$array[$value->auxiliosacta_solicitud.$value->auxiliosacta_usuario] = $value;
		}
		return $array;
	}*/
	
	public function getActa() {
		$comiteModel = new Administracion_Model_DbTable_Auxilios();
		$lista_acta = $comiteModel->getListActa("","");
		$array = array();
		foreach ($lista_acta as $value) {
			$array[$value->auxiliosacta_solicitud.'_'.$value->auxiliosacta_usuario] = $value;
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

	public function getEstados() {
		$array = array();
		$array['1'] = "Aprobado";
		$array['2'] = "Rechazado";
		$array['3'] = "Pendiente";
		return $array;
	}

	/**
     * Inserta la informacion de un Auxilio  y redirecciona al listado de Auxilio.
     *
     * @return void.
     */
	public function insertAction(){
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {	
			$data = $this->getData();
			$id = $this->mainModel->insert($data);
			
			$data['aux_id']= $id;
			$data['log_log'] = print_r($data,true);
			$data['log_tipo'] = 'CREAR AUXILIO';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);
		}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe un identificador  y Actualiza la informacion de un Auxilio  y redirecciona al listado de Auxilio.
     *
     * @return void.
     */
	public function updateAction(){
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {
			$id = $this->_getSanitizedParam("id");
			$content = $this->mainModel->getById($id);
			if ($content->aux_id) {
				$data = $this->getData();
					$this->mainModel->update($data,$id);
			}
			$data['aux_id']=$id;
			$data['log_log'] = print_r($data,true);
			$data['log_tipo'] = 'EDITAR AUXILIO';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe un identificador  y elimina un Auxilio  y redirecciona al listado de Auxilio.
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
					$data['log_tipo'] = 'BORRAR AUXILIO';
					$logModel = new Administracion_Model_DbTable_Log();
					$logModel->insert($data); }
			}
		}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe la informacion del formulario y la retorna en forma de array para la edicion y creacion de Solicitudauxilios.
     *
     * @return array con toda la informacion recibida del formulario.
     */
	private function getData()
	{
		$data = array();
		$data['aux_nombres'] = $this->_getSanitizedParam("aux_nombres");
		$data['aux_identificacion'] = $this->_getSanitizedParam("aux_identificacion");
		$data['aux_celular'] = $this->_getSanitizedParam("aux_celular");
		$data['aux_correoelectronico'] = $this->_getSanitizedParam("aux_correoelectronico");
		$data['auxiliosolicitar'] = $this->_getSanitizedParam("auxiliosolicitar");
		$data['archivo_eps_med'] = $this->_getSanitizedParam("archivo_eps_med");
		$data['archivo_desastres_cal'] = $this->_getSanitizedParam("archivo_desastres_cal");
		$data['archivo_libertad_cal'] = $this->_getSanitizedParam("archivo_libertad_cal");
		$data['archivo_arrendamiento_cal'] = $this->_getSanitizedParam("archivo_arrendamiento_cal");
		$data['archivo_defuncion_mue'] = $this->_getSanitizedParam("archivo_defuncion_mue");
		$data['archivo_acreditado_mue'] = $this->_getSanitizedParam("archivo_acreditado_mue");
		$data['archivo_identidad_mue'] = $this->_getSanitizedParam("archivo_identidad_mue");
		$data['archivo_defuncion_fun'] = $this->_getSanitizedParam("archivo_defuncion_fun");
		$data['archivo_parentesco_fun'] = $this->_getSanitizedParam("archivo_parentesco_fun");
		$data['archivo_identidad_fun'] = $this->_getSanitizedParam("archivo_identidad_fun");
		$data['aux_fecha'] = $this->_getSanitizedParam("aux_fecha");
		return $data;
	}

	public function getEstado() {
        $array = array();
        $array['0'] = "Pendiente";
		$array['1'] = "Aprobado";
		$array['2'] = "Rechazado";
		$array['3'] = "En Comité";
        return $array;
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

	
	/**
     * Genera la consulta con los filtros de este controlador.
     *
     * @return array cadena con los filtros que se van a asignar a la base de datos
     */
    protected function getFilter()
    {
    	$filtros = " 1 = 1 ";
        if (Session::getInstance()->get($this->namefilter)!="") {
            $filters =(object)Session::getInstance()->get($this->namefilter);
            if ($filters->aux_nombres != '') {
                $filtros = $filtros." AND aux_nombres LIKE '%".$filters->aux_nombres."%'";
            }
            if ($filters->aux_identificacion != '') {
                $filtros = $filtros." AND aux_identificacion LIKE '%".$filters->aux_identificacion."%'";
            }
            if ($filters->aux_celular != '') {
                $filtros = $filtros." AND aux_celular LIKE '%".$filters->aux_celular."%'";
            }
            if ($filters->auxiliosolicitar != '') {
                $filtros = $filtros." AND auxiliosolicitar LIKE '%".$filters->auxiliosolicitar."%'";
            }
		}
        return $filtros;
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
					$parramsfilter['aux_nombres'] =  $this->_getSanitizedParam("aux_nombres");
					$parramsfilter['aux_identificacion'] =  $this->_getSanitizedParam("aux_identificacion");
					$parramsfilter['aux_celular'] =  $this->_getSanitizedParam("aux_celular");
					$parramsfilter['auxiliosolicitar'] =  $this->_getSanitizedParam("auxiliosolicitar");Session::getInstance()->set($this->namefilter, $parramsfilter);
        }
        if ($this->_getSanitizedParam("cleanfilter") == 1) {
            Session::getInstance()->set($this->namefilter, '');
            Session::getInstance()->set($this->namepageactual,1);
        }
    }

	public function impresionAction()
	{
	    $this->setLayout('blanco');
		$this->_view->route = $this->route;
		$id = $this->_getSanitizedParam("id");
		$fechaActual = date('d-m-Y'); 
		if ($id > 0) {
			$auxiliosModel = new Administracion_Model_DbTable_Solicitudauxilios();
			$content = $auxiliosModel->getById($id);
			if ($content->aux_id) {
				
				$this->_view->lista_auxilios = $this->getInfo();
				$this->_view->lista_campos = $this->getCamposAll();
				$this->_view->lista_files = $this->getFilesAll();
				$this->_view->list_comite = $this->getComite();
				$this->_view->lista_acta = $this->getActa();
				$this->_view->lista_estados = $this->getEstados();

				$this->_view->content = $content;
				$this->_view->fecha = $fechaActual;
				$this->_view->id = $id;
				//$this->_view->content = $this->mainModel->getList("afiliacion='$id'", "")[0];
			}
		} 
		$this->setLayout('blanco');
		$this->getLayout()->setTitle("PDF");
		$pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
		//$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
		$pdf->SetMargins(PDF_MARGIN_LEFT, 10, PDF_MARGIN_RIGHT);
		//$pdf->SetMargins(20,35, 20);
		$pdf->setPrintHeader(false);
		$pdf->setPrintFooter(true);
		$pdf->SetHeaderMargin(0);
		$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
		$pdf->AddPage('P', 'A4');
		$pdf->SetFont('helvetica', '', 10);
		$content = $this->_view->getRoutPHP('modules/administracion/Views/solicitudauxilios/imprimir.php');
		$pdf->writeHTML($content, true, false, true, false, '');
		$pdf->Output('prueba.pdf', 'I');
	}

	public function comiteAction() {
		
	}
	
	public function resultadoAction(){
        $res = $this->_getSanitizedParam("res");
		$tp = $this->_getSanitizedParam("tp");
		
		$this->_view->res = $res;
        $this->_view->tp = $tp;
    }
	
	public function reecorreoAction() {
		
		$solauxiliosModel = new Administracion_Model_DbTable_Solicitudauxilios();
		
		$id = $this->_getSanitizedParam("id");
		$solaux = $solauxiliosModel->getById($id);
		
		$data2["correo"] = $solaux->aux_correoelectronico;
		$data2["aux"] = $id;
		
		$sendingemail = new Core_Model_Sendingemail($this->_view);
		$sendingemail->notificaUpdate($data2);
		
		header('Location: /administracion/solicitudauxilios/resultado/');
		
		
	}

	public function liberarAction()
	{
		$this->setLayout('blanco');

		$auxiliosModel = new Administracion_Model_DbTable_Auxilios();
		$solauxiliosModel = new Administracion_Model_DbTable_Solicitudauxilios();
		$comiteModel = new Administracion_Model_DbTable_Comite();
		
		$id = $this->_getSanitizedParam("comite_auxilios_aux");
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

		header('Location: /administracion/solicitudauxilios/');
	}
	
	public function buscarTokenAction()
	{
		$this->setLayout('blanco');
		header('Content-Type: application/json');

		$comiteModel = new Administracion_Model_DbTable_Comite();
		$auxiliosModel = new Administracion_Model_DbTable_Auxilios();
		$logModel = new Administracion_Model_DbTable_Log();

		// ID del auxilio recibido por POST
		$id = (int) $this->_getSanitizedParam("id");

		// Obtener lista filtrada por el ID del auxilio, token más reciente primero
		$listaTokenComite = $comiteModel->getListComite("comite_auxilios_aux = $id", "comite_auxilios_id DESC");

		$tokens = [];
		$comitesVistos = [];

		if ($listaTokenComite) {
			foreach ($listaTokenComite as $info) {

				// Solo el token más reciente por miembro (evita duplicados de envíos repetidos)
				if (in_array($info->comite_auxilios_comite, $comitesVistos)) {
					continue;
				}
				$comitesVistos[] = $info->comite_auxilios_comite;

				$infoComite = $comiteModel->getById($info->comite_auxilios_comite);

				// Solo miembros del comité activos
				if (!$infoComite || $infoComite->comite_estado != 1) {
					continue;
				}

				$acta = $auxiliosModel->getListActaAll(
					"auxiliosacta_solicitud = '".$id."' AND auxiliosacta_usuario = '".$info->comite_auxilios_comite."'",
					"auxiliosacta_id DESC"
				);
				$acta = $acta[0] ?? null;

				$tokens[] = [
					'nombre'        => $infoComite->comite_nombres,
					'correo'        => $infoComite->comite_correo,
					'token'         => $info->comite_auxilios_token,
					'reviso'        => (bool) $acta,
					'estado'        => $acta ? (int) $acta->auxiliosacta_estado : null,
					'fecha'         => $acta ? $acta->auxiliosacta_fecha : null,
					'observaciones' => $acta ? $acta->auxiliosacta_observacion : null,
				];
			}
		}

		// Historial de intentos de validación de token para esta solicitud
		// (se acepta "aux":123 y "aux":"123" por si el valor quedó guardado como texto)
		$filtroLogs = "log_tipo LIKE 'VALIDAR TOKEN COMITE%' AND (log_log LIKE '%\"aux\":{$id},%' OR log_log LIKE '%\"aux\":\"{$id}\",%')";
		$logsRaw = $logModel->getList($filtroLogs, "log_id DESC");

		$logs = [];
		if ($logsRaw) {
			foreach ($logsRaw as $l) {
				$detalle = json_decode($l->log_log, true) ?: [];

				$logs[] = [
					'usuario'         => $l->log_usuario,
					'tipo'            => str_replace('VALIDAR TOKEN COMITE - ', '', $l->log_tipo),
					'fecha'           => $l->log_fecha,
					'codigoIngresado' => $detalle['codigo_ingresado'] ?? null,
					'tokenEsperado'   => $detalle['token_esperado'] ?? null,
					'ip'              => $detalle['ip'] ?? null,
				];
			}
		}

		// Historial de aprobaciones/rechazos registrados por el comité para esta solicitud
		// (se acepta "aux":123 y "aux":"123" por si el valor quedó guardado como texto)
		$filtroLogsAprobacion = "log_tipo LIKE 'REGISTRAR APROBACION COMITE%' AND (log_log LIKE '%\"aux\":{$id},%' OR log_log LIKE '%\"aux\":\"{$id}\",%')";
		$logsAprobacionRaw = $logModel->getList($filtroLogsAprobacion, "log_id DESC");

		$logsAprobacion = [];
		if ($logsAprobacionRaw) {
			foreach ($logsAprobacionRaw as $l) {
				$detalle = json_decode($l->log_log, true) ?: [];

				$logsAprobacion[] = [
					'usuario'          => $l->log_usuario,
					'estado'           => $detalle['estado_texto'] ?? null,
					'observacion'      => $detalle['observacion'] ?? null,
					'numFirmas'        => $detalle['num_firmas_aprobado'] ?? null,
					'numFirmasRechazo' => $detalle['num_firmas_rechazo'] ?? null,
					'decisionFinal'    => $detalle['decision_final'] ?? null,
					'ip'               => $detalle['ip'] ?? null,
					'fecha'            => $l->log_fecha,
				];
			}
		}

		$res = [
			'tokens'         => $tokens,
			'logs'           => $logs,
			'logsAprobacion' => $logsAprobacion,
		];

		echo json_encode($res);
		exit;
	}



	public function generarCodigoAleatorio()
	{
		$caracteres = '0123456789';
		$longitud = 6;
		$codigo = '';

		for ($i = 0; $i < $longitud; $i++) {
			$codigo .= $caracteres[rand(0, strlen($caracteres) - 1)];
		}

		return $codigo;
	}
}