<?php

/**
*
*/
class Oficina_estadocuentaController extends Oficina_mainController
{
	public $botonpanel = 34;

	public function indexAction()
	{   
        $title = "Estado de Cuenta";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;
	}

}