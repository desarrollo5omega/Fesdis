<?php 

/**
*
*/

class Page_clasificadosController extends Page_mainController
{

	public function indexAction()
	{
		$this->_view->clasificados = $this->template->getContentseccion(21);
	
	}

}