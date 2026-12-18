<?php 

/**
*
*/

class Page_cuentaController extends Page_mainController
{

	public function indexAction()
	{
	
		$this->_view->bannerprincipal = $this->template->bannerprincipal(19);
		$this->_view->contenidohome = $this->template->getContentseccion(19);

		
	
    }
    
	public function detalleAction()
	{
        $this->_view->bannerprincipal = $this->template->bannerprincipal(19);
       $this->_view->contenido= $this->template->getContentseccion(19);	

    }
   

}