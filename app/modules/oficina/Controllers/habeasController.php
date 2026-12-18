<?php

/**
*
*/
class Oficina_habeasController extends Oficina_mainController
{
	public $botonpanel = 34;
    
    public function init()
	{
		$this->mainModel = new Administracion_Model_DbTable_Docs();
		$this->namefilter = "parametersfilterdocs";
		$this->route = "/administracion/docs";
		$this->namepages ="pages_docs";
		$this->namepageactual ="page_actual_docs";
		$this->_view->route = $this->route;
		if(Session::getInstance()->get($this->namepages)){
			$this->pages = Session::getInstance()->get($this->namepages);
		} else {
			$this->pages = 20;
		}
		parent::init();
	}
	
	public function indexAction()
	{
		$title = "Documentos";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$order = " documentos_id DESC";
		$list = $this->mainModel->getList(" documentos_estado = '1' ",$order);
		$this->_view->lists = $list;
		$this->_view->getCategoria = $this->getCategoria();
	}
	
	public function getCategoria() {
	    
	    $cateModel = new Administracion_Model_DbTable_Categoriadocs();
		$lista = $cateModel->getList("","");
		$array = array();
		foreach($lista as $valor) {
		    $array[$valor->categoriadocs_id] = $valor->categoriadocs_name;
		}
	
		return $array;
	}

}