<?php 

/**
*
*/

class Page_galeriaController extends Page_mainController
{

	public function indexAction()
	{
		$this->_view->galeria = $this->template->getContentseccion(22);
	
	}

}