<?php 

/**
*
*/

class Page_conveniosController extends Page_mainController
{

	public function indexAction()
	{
        $this->_view->convenios = $this->template->getContentseccion(14);
    }
	
}

