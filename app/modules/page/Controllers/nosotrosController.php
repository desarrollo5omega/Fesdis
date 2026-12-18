<?php 

/**
*
*/

class Page_nosotrosController extends Page_mainController
{

	public function indexAction()
	{
	
		$this->_view->bannerprincipal = $this->template->bannerprincipal(17);
		$this->_view->contenidohome = $this->template->getContentseccion(17);

		
	
    }
    
	public function detalleAction()
	{
        $this->_view->bannerprincipal = $this->template->bannerprincipal(17);
       $this->_view->contenido= $this->template->getContentseccion(17);	

    }
   

}