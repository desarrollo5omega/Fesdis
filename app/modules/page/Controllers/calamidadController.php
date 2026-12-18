<?php 

/**
*
*/

class Page_calamidadController extends Page_mainController
{

	public function indexAction()
	{
		$this->_view->calamidad = $this->template->getContentseccion(12);
	
	}

}