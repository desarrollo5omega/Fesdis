<?php

/**
*
*/
class Oficina_creditosController extends Oficina_mainController
{
	public $botonpanel = 34;

	public function indexAction()
	{   
        $title = "Créditos";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;
		$cedula = Session::getInstance()->get("kt_oficina_login_user");
		$this->_view->cedula = $cedula;
	}

}