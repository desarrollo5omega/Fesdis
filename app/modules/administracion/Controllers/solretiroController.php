<?php
/**
* Controlador de Ahorros que permite la  creacion, edicion  y eliminacion de los Ahorros del Sistema
*/
class Administracion_solretiroController extends Administracion_mainController
{
	public $botonpanel = 50;
	/**
	 * $mainModel  instancia del modelo de  base de datos Usuarios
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
	protected $_csrf_section = "administracion_solretiro";

	/**
	 * $namepages nombre de la pvariable en la cual se va a guardar  el numero de seccion en la paginacion del controlador
	 * @var string
	 */
	protected $namepages;



	/**
     * Inicializa las variables principales del controlador usuario .
     *
     * @return void.
     */
	public function init()
	{
		$this->mainModel = new Administracion_Model_DbTable_Solretiro();
		$this->namefilter = "parametersfiltersolretiro";
		$this->route = "/administracion/solretiro";
		$this->namepages ="pages_solretiro";
		$this->namepageactual ="page_actual_solretiro";
		$this->_view->route = $this->route;
		if(Session::getInstance()->get($this->namepages)){
			$this->pages = Session::getInstance()->get($this->namepages);
		} else {
			$this->pages = 20;
		}
		parent::init();
	}


	/**
     * Recibe la informacion y  muestra un listado de  Usuarios con sus respectivos filtros.
     *
     * @return void.
     */
	public function indexAction()
	{
		$title = "Solicitudes de retiro";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;
		$this->filters();
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$filters =(object)Session::getInstance()->get($this->namefilter);
        $this->_view->filters = $filters;
		$filters = $this->getFilter();
		$order = " sol_id DESC";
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
        $this->_view->usuarios = $this->getUser();
	}

    public function manageAction()
	{
		$this->_view->route = $this->route;
		$this->_csrf_section = "manage_solretiro_".date("YmdHis");
		$this->_csrf->generateCode($this->_csrf_section);
		$this->_view->csrf_section = $this->_csrf_section;
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];

		$id = $this->_getSanitizedParam("id");
		if ($id > 0) {
			$content = $this->mainModel->getById($id);
			if($content->sol_id){
				$this->_view->content = $content;
				$this->_view->routeform = $this->route."/update";
				$title = "Validar Solicitud de retiro";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}else{
				$this->_view->routeform = $this->route."/insert";
				$title = "Crear";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}
		} else {
			$this->_view->routeform = $this->route."/insert";
			$title = "Crear";
			$this->getLayout()->setTitle($title);
			$this->_view->titlesection = $title;
		}

        $ciudadModel = new Administracion_Model_DbTable_Ciudades();
        $this->_view->ciudades = $ciudadModel->getList(""," Municipio ASC ");
	}

    public function deleteAction()
	{
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_csrf_section] == $csrf ) {
			$id =  $this->_getSanitizedParam("id");
			if (isset($id) && $id > 0) {
				$content = $this->mainModel->getById($id);
				if (isset($content)) {
					$this->mainModel->deleteRegister($id);
                    $data = (array)$content;
					$data['log_log'] = print_r($data,true);
					$data['log_tipo'] = 'BORRAR SOLICITUD DE RETIRO';
					$logModel = new Administracion_Model_DbTable_Log();
					$logModel->insert($data);
                }
			}
		}
		header('Location: '.$this->route.''.'');
	}

    public function getUser() {
        
        $tipos = new Administracion_Model_DbTable_Usuario();
        $lista = $tipos->getList("","");
        $array = array();   

        foreach ($lista as $value) {
            $array[$value->user_id] = $value;
        }

        return $array;
    }

    protected function getFilter()
    {
    	$filtros = " 1 = 1 ";

        if (Session::getInstance()->get($this->namefilter)!="") {
            $filters =(object)Session::getInstance()->get($this->namefilter);
            if ($filters->sol_nombre != '') {
                $filtros = $filtros." AND sol_nombre ='".$filters->sol_nombre."'";
            }
            if ($filters->sol_doc != '') {
                $filtros = $filtros." AND sol_doc LIKE '%".$filters->sol_doc."%'";
            }
            if ($filters->sol_correo != '') {
                $filtros = $filtros." AND sol_correo LIKE '%".$filters->sol_correo."%'";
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
			$parramsfilter['sol_nombre'] =  $this->_getSanitizedParam("sol_nombre");
			$parramsfilter['sol_doc'] =  $this->_getSanitizedParam("sol_doc");
            $parramsfilter['sol_correo'] =  $this->_getSanitizedParam("sol_correo");
			Session::getInstance()->set($this->namefilter, $parramsfilter);
        }
        if ($this->_getSanitizedParam("cleanfilter") == 1) {
            Session::getInstance()->set($this->namefilter, '');
            Session::getInstance()->set($this->namepageactual,1);
        }
    }

	public function generarAction()
	{
		$this->setLayout('blanco');
		$id = $this->_getSanitizedParam("id");
		
		$content = $this->mainModel->getById($id);

		if ($content->sol_id) {

			$this->_view->content = $content;

			$ciudadModel = new Administracion_Model_DbTable_Ciudades();
        	$this->_view->ciudades = $ciudadModel->getList(""," Municipio ASC ");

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
			

			$pdf->SetTitle('Solicitud de retiro definitivo - ' . $content->sol_doc);
			$html = $this->_view->getRoutPHP('modules/oficina/Views/solretiro/imprimir.php');
			$pdf->writeHTML($html, true, false, true, false, '');

			$pdf->AddFont('Questrial-Regular', '', URL_FONTS_TCPDF . 'questrial_regular.php');
			$pdf->AddFont('Arizonia-Regular', '', URL_FONTS_TCPDF . 'Arizonia-Regular.php');
			$pdf->AddFont('Great Vibes', '', URL_FONTS_TCPDF . 'Great-Vibes.php');
			$pdf->AddFont('EuphoriaScript-Regular', '', URL_FONTS_TCPDF . 'EuphoriaScript-Regular.php');
			$pdf->AddFont('HomemadeApple-Regular', '', URL_FONTS_TCPDF . 'HomemadeApple-Regular.php');
			$pdf->AddFont('MissFajardose-Regular', '', URL_FONTS_TCPDF . 'MissFajardose-Regular.php'); 
			
			if ($content->firma == "font-2r") {
				$pdf->SetFont('Arizonia-Regular', '', 25, '', true);
				$pdf->SetXY(35, 200);
				$pdf->Write(0, html_entity_decode($content->sol_firma));
			}        
			if ($content->firma == "font-3r") {
				$pdf->SetFont('Great Vibes', '', 25, '', true);
				$pdf->SetXY(35, 200);
				$pdf->Write(0, html_entity_decode($content->sol_firma));
			}        
			if ($content->firma == "font-4r") {
				$pdf->SetFont('EuphoriaScript-Regular', '', 25, '', true);
				$pdf->SetXY(35, 200);
				$pdf->Write(0, html_entity_decode($content->sol_firma));
			}        
			if ($content->firma == "font-5r") {
				$pdf->SetFont('HomemadeApple-Regular', '', 25, '', true);
				$pdf->SetXY(35, 200);
				$pdf->Write(0, html_entity_decode($content->sol_firma));
			}        
			if ($content->firma == "font-6r") {
				$pdf->SetFont('MissFajardose-Regular', '', 25, '', true);
				$pdf->SetXY(35, 200);
				$pdf->Write(0, html_entity_decode($content->sol_firma));
			}        
			if ($content->firma == "font-1r" || $content->firma == "" || $content->firma == "default") {
				$pdf->SetFont('Questrial-Regular', '', 6, '', true);
				$pdf->SetXY(35, 200);
				$pdf->Write(0, html_entity_decode($content->sol_firma));
			}
			$pdf->Output('Solicitud de retiro definitivo - ' . $content->sol_doc, 'I');			

		} else {
			Session::getInstance()->set("error_data", "Error de servidor");
			header("location: /administracion/solretiro/");
		}

	}
}