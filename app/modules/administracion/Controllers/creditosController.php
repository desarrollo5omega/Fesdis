<?php

/**
*
*/
class Administracion_creditosController extends Administracion_mainController
{
	public $botonpanel = 40;

	public function indexAction()
	{
		$title = "Créditos";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;
        $cedula = Session::getInstance()->get("kt_login_user");
		$this->_view->cedula = $cedula;
	}

}