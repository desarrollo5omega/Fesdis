<?php 

/**
*
*/

class Page_normatividadController extends Page_mainController
{

	public function indexAction()
	{
		$this->_view->norma = $this->template->getContentseccion(25);
	
	}

}