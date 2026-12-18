<?php 

/**
*
*/

class Page_somosController extends Page_mainController
{

	public function indexAction()
	{
		$this->_view->somos = $this->template->getContentseccion(17);
	
	}

}