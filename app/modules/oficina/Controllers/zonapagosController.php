<?php

/**
*
*/
class Oficina_zonapagosController extends Oficina_mainController
{
	public $botonpanel = 34;

	public function indexAction()
	{   
        $title = "Zona de Pagos";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;
	}

}