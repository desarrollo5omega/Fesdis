<?php
/**
* Controlador de 403 que permite la  creacion, edicion  y eliminacion de los 403 del Sistema
*/
class Administracion_403Controller extends Administracion_mainController
{
	
    public $botonpanel = 35;

	public function indexAction()
	{
		$title = "Pagina Restringida";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;
	}

	
}