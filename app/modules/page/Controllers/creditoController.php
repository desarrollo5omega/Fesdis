<?php 

/**
*
*/

class Page_creditoController extends Page_mainController
{

	public function indexAction()
	{
        $this->_view->credito = $this->template->getContentseccion(15);
    }
  

	
	}

