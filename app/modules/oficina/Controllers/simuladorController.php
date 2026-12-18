<?php

/**
*
*/
class Oficina_simuladorController extends Oficina_mainController
{
	public $botonpanel = 2;

    public $mainModel;

    protected $route;

    protected $_csrf_section = "oficina_simulador";

    public function init()
	{
		$this->mainModel = new Administracion_Model_DbTable_Ahorros();
		$this->route = "/oficina/simulador";
		$this->_view->route = $this->route;
		parent::init();
	}

	public function indexAction()
	{   
        $title = "Simulador de Ahorros";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;

        $this->_view->route = $this->route;
        $this->_csrf_section = "oficina_simulador_".date("YmdHis");
		$this->_csrf->generateCode($this->_csrf_section);
		$this->_view->csrf_section = $this->_csrf_section;
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];

        $ciudadModel = new Administracion_Model_DbTable_Ciudad();
        $this->_view->ciudades = $ciudadModel->getList(""," nombre ASC ");

        $this->_view->lista_tipos = $this->getTipos();

	}

    public function insertAction(){
		
        $this->setLayout('blanco');

		$csrf = $this->_getSanitizedParam("csrf");

		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {
			
		}

        header('Location: '.$this->route.'');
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

    public function vermasAction(){

        header('Content-Type:application/json');
		$this->setLayout('blanco');
		
        $tipos = new Administracion_Model_DbTable_Ahorros();
	    $ahorrostipo_id = $this->_getSanitizedParam("ahorrostipo_id");
	    $mas = $tipos->getListTipoAll(" ahorrostipo_id = $ahorrostipo_id ","")[0];

        $respuesta["tipo"] = $mas->ahorrostipo_nombre;
        $respuesta["mas"] = $mas->ahorrostipo_descripcion;
		$respuesta["ahorrostipo_tipovalor"] = $mas->ahorrostipo_tipovalor;
		$respuesta["ahorrostipo_minimo"] = $mas->ahorrostipo_minimo;
		$respuesta["ahorrostipo_porcentaje"] = $mas->ahorrostipo_porcentaje;

		echo json_encode($respuesta);

    }

}