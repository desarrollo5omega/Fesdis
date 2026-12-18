<?php

/**
*
*/
class Administracion_panelController extends Administracion_mainController
{
	public $botonpanel = 1;
	public $namepageactual;
	public $pages;

	public function init()
	{
		$this->namepages = "pages_enlace";
		$this->namepageactual = "page_actual_enlace";
		if (Session::getInstance()->get($this->namepages)) {
			$this->pages = Session::getInstance()->get($this->namepages);
		} else {
			$this->pages = 20;	
		}
		parent::init();
	}

	public function indexAction()
	{
		$this->getLayout()->setTitle("Panel Administrativo");
		$infoModel = new Administracion_Model_DbTable_Informacion();
		$this->_view->info = $infoModel->getList("","")[0];
		$logModel = new Administracion_Model_DbTable_Log();
		$this->_view->log = $logModel->getList(" log_tipo = 'LOGIN' "," log_fecha DESC LIMIT 10 ");

		$enlacesModel = new Administracion_Model_DbTable_Enlace();
		$list = $enlacesModel->getList("", "");
		$amount = $this->pages;
		$page = $this->_getSanitizedParam("page");
		if (!$page && Session::getInstance()->get($this->namepageactual)) {
			$page = Session::getInstance()->get($this->namepageactual);
			$start = ($page - 1) * $amount;
		} else if (!$page) {
			$start = 0;
			$page = 1;
			Session::getInstance()->set($this->namepageactual, $page);
		} else {
			Session::getInstance()->set($this->namepageactual, $page);
			$start = ($page - 1) * $amount;
		}
		$this->_view->register_number = count($list);
		$this->_view->pages = $this->pages;
		$this->_view->totalpages = ceil(count($list) / $amount);
		$this->_view->page = $page;
		$this->_view->lists = $enlacesModel->getListPages("", "", $start, $amount);
	}

}