<?php 

/**
*
*/

class Page_equipoController extends Page_mainController
{

	public function indexAction()
	{
		$this->_view->equipo = $this->template->getContentseccion(9);
	
	}

}