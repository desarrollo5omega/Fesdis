<?php
/**
* Controlador de Pqrs que permite la  creacion, edicion  y eliminacion de los pqrs del Sistema
*/
class Administracion_pqrsreportesController extends Administracion_mainController
{

    public $botonpanel;
	/**
	 * $mainModel  instancia del modelo de  base de datos pqrs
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
	protected $_csrf_section = "administracion_pqrs";

	/**
	 * $namepages nombre de la pvariable en la cual se va a guardar  el numero de seccion en la paginacion del controlador
	 * @var string
	 */
	protected $namepages;

	/**
     * Inicializa las variables principales del controlador pqrs .
     *
     * @return void.
     */
	public function init()
	{

        $url = $_SERVER['REQUEST_URI'];

        if (strpos($url, "pqrsreportes/dashboard")) {
            $botonpanel = 26;
        } elseif (strpos($url, "administracion/pqrsreportes/reporte_tipo")) {
            $botonpanel = 25;
        } elseif (strpos($url, "administracion/pqrsreportes/reporte_estado")) {
            $botonpanel = 32;
        }

        $this->botonpanel = $botonpanel;

        
		$this->mainModel = new Administracion_Model_DbTable_Pqrs();
		$this->namefilter = "parametersfilterpqrs";
		$this->route = "/administracion/pqrs";
		$this->namepages ="pages_pqrs";
		$this->namepageactual ="page_actual_pqrs";
		$this->_view->route = $this->route;
		if(Session::getInstance()->get($this->namepages)){
			$this->pages = Session::getInstance()->get($this->namepages);
		} else {
			$this->pages = 20;
		}
		parent::init();

        
	}


	/**
     * Recibe la informacion y  muestra un listado de  pqrs con sus respectivos filtros.
     *
     * @return void.
     */
	public function indexAction()
	{
		$title = "Administración de pqrs";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;
		$this->filters();
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$filters =(object)Session::getInstance()->get($this->namefilter);
        $this->_view->filters = $filters;
		$filters = $this->getFilter();
		$order = "";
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
		$this->_view->list_pqr_tipo = $this->getPqrtipo();
		$this->_view->list_pqr_estado = $this->getPqrestado();
		$this->_view->list_pqr_quien = $this->getPqrquien();
		
		
	}

    public function reporte_tipoAction(){
        $f1=" 1=1 ";
        $fecha1 = $this->_getSanitizedParam("fecha1");
        $fecha2 = $this->_getSanitizedParam("fecha2");
        if($fecha1!="" and $fecha2!=""){
            $fecha1.=" 00:00:00";
            $fecha2.=" 23:59:59";
            $f1.=" AND (pqr_fecha >= '$fecha1' AND pqr_fecha <= '$fecha2') ";
        }        
        
        $listado = $this->mainModel->getList(" $f1 ","");
        $totales = array();
        foreach($listado as $key => $value){
            $tipo = $value->pqr_tipo;
            $totales[$tipo]++;
        }
        //print_r($totales);
        $this->_view->validaciones = $this->getPqrtipo();
        $this->_view->totales = $totales;
        $this->_view->total_solicitudes = count($listado);
    }
    
    public function reporte_estadoAction(){
        $f1=" 1=1 ";
        $fecha1 = $this->_getSanitizedParam("fecha1");
        $fecha2 = $this->_getSanitizedParam("fecha2");
        if($fecha1!="" and $fecha2!=""){
            $fecha1.=" 00:00:00";
            $fecha2.=" 23:59:59";
            $f1.=" AND (pqr_fecha >= '$fecha1' AND pqr_fecha <= '$fecha2') ";
        }        
        
        $listado = $this->mainModel->getList(" $f1 ","");
        $totales = array();
        foreach($listado as $key => $value){
            $tipo = $value->pqr_estado;
            $totales[$tipo]++;
        }
        //print_r($totales);
        $this->_view->validaciones = $this->getPqrestado();
        $this->_view->totales = $totales;
        $this->_view->total_solicitudes = count($listado);
    }    


	/**
     * Genera los valores del campo tipo.
     *
     * @return array cadena con los valores del campo tipo.
     */
	private function getPqrtipo()
	{
	   $modelo = new Administracion_Model_DbTable_Pqrstipo();
	   $lista = $modelo->getList(""," orden*1 ASC ");
	    
		$array = array();
		foreach($lista as $key => $value){
		    $array[$value->tipo_id] = $value->tipo_nombre;
		}
		
		return $array;
	}


	/**
     * Genera los valores del campo estado.
     *
     * @return array cadena con los valores del campo estado.
     */
	private function getPqrestado()
	{
		$array = array();
		$array['0'] = 'Radicado';
		$array['1'] = 'En trámite';
		$array['2'] = 'Respondido';
		$array['3'] = 'Cerrado';
		$array['4'] = 'Anulado';
		return $array;
	}


	/**
     * Genera los valores del campo quien.
     *
     * @return array cadena con los valores del campo quien.
     */
	private function getPqrquien()
	{
	    $modelo = new Administracion_Model_DbTable_Usuario();
	    $lista = $modelo->getList(" user_level='15' "," user_user ASC ");
		$array = array();
		foreach($lista as $key => $value){
		    $array[$value->user_id] = $value->user_user;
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
            if ($filters->pqr_documento != '') {
                $filtros = $filtros." AND pqr_documento LIKE '%".$filters->pqr_documento."%'";
            }
            if ($filters->pqr_nombre != '') {
                $filtros = $filtros." AND pqr_nombre LIKE '%".$filters->pqr_nombre."%'";
            }
            if ($filters->pqr_correo != '') {
                $filtros = $filtros." AND pqr_correo LIKE '%".$filters->pqr_correo."%'";
            }
            if ($filters->pqr_telefono != '') {
                $filtros = $filtros." AND pqr_telefono LIKE '%".$filters->pqr_telefono."%'";
            }
            if ($filters->pqr_fecha != '') {
                $filtros = $filtros." AND pqr_fecha LIKE '%".$filters->pqr_fecha."%'";
            }
            if ($filters->pqr_tipo != '') {
                $filtros = $filtros." AND pqr_tipo ='".$filters->pqr_tipo."'";
            }
            if ($filters->pqr_estado != '') {
                $filtros = $filtros." AND pqr_estado ='".$filters->pqr_estado."'";
            }
            if ($filters->pqr_quien != '') {
                $filtros = $filtros." AND pqr_quien ='".$filters->pqr_quien."'";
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
					$parramsfilter['pqr_documento'] =  $this->_getSanitizedParam("pqr_documento");
					$parramsfilter['pqr_nombre'] =  $this->_getSanitizedParam("pqr_nombre");
					$parramsfilter['pqr_correo'] =  $this->_getSanitizedParam("pqr_correo");
					$parramsfilter['pqr_telefono'] =  $this->_getSanitizedParam("pqr_telefono");
					$parramsfilter['pqr_fecha'] =  $this->_getSanitizedParam("pqr_fecha");
					$parramsfilter['pqr_tipo'] =  $this->_getSanitizedParam("pqr_tipo");
					$parramsfilter['pqr_estado'] =  $this->_getSanitizedParam("pqr_estado");
					$parramsfilter['pqr_quien'] =  $this->_getSanitizedParam("pqr_quien");Session::getInstance()->set($this->namefilter, $parramsfilter);
        }
        if ($this->_getSanitizedParam("cleanfilter") == 1) {
            Session::getInstance()->set($this->namefilter, '');
            Session::getInstance()->set($this->namepageactual,1);
        }
    }


    public function dashboardAction(){

        $title = "Estadisticas PQRS";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;

        $f1=" 1=1 ";
        $fecha1 = $this->_getSanitizedParam("fecha1");
        $fecha2 = $this->_getSanitizedParam("fecha2");
        if($fecha1!="" and $fecha2!=""){
            $fecha1.=" 00:00:00";
            $fecha2.=" 23:59:59";
            $f1.=" AND (pqr_fecha >= '$fecha1' AND pqr_fecha <= '$fecha2') ";
        }        
        
        $seguimientoModel = new Administracion_Model_DbTable_Pqrsseguimiento();
        
        $listado = $this->mainModel->getList(" $f1 "," pqr_fecha ASC ");
        $totales = array();
        foreach($listado as $key => $value){
            $estado = $value->pqr_estado;
            $tipo = $value->pqr_tipo;
            
            $totales[$tipo]++;
            
            $totales["recibidas"]++;
            if($estado=="1" or $estado=="2" or $estado=="3" or $estado=="4"){
                $totales["atendidas"]++;
            }
            if($estado=="0" or $estado=="1"){
                $totales["sin_respuesta"]++;
            }
            if($estado=="0"){
                $totales["pendientes"]++;
            }            
            
            $pqr_id = $value->pqr_id;
            $ultimo = $seguimientoModel->getList(" sequimiento_pqr_id='$pqr_id' AND seguimiento_enviar='1' ","");
            
            if(count($ultimo)==0){
                $hoy = date("Y-m-d");
                $pqr_fecha = substr($value->pqr_fecha,0,10);
                $datetime1 = new DateTime(''.$pqr_fecha);
                $datetime2 = new DateTime(''.$hoy);
                $interval = $datetime1->diff($datetime2);
                $dias =  $interval->format('%a');
                
                $value->dias = $dias;
                if($dias>15){
                    $value->semaforo=4;
                }
                if($dias>10 and $dias<=15){
                    $value->semaforo=3;
                }
                if($dias>5 and $dias<=10){
                    $value->semaforo=2;
                }
                if($dias<=5){
                    $value->semaforo=1;
                }                
                
            }
            
        }
        
        $colores[1]="#d1e7dd";
        $colores[2]="#cff4fc";
        $colores[3]="#fff3cd";
        $colores[4]="#f8d7da";
        
        $this->_view->validaciones = $this->getPqrtipo();
        $this->_view->totales = $totales;
        $this->_view->total_solicitudes = count($listado);
        
        $this->_view->listado = $listado;
        $this->_view->colores = $colores;

        
    }    
    
}