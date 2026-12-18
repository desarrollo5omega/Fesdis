<?php 

/**
*
*/

class Page_administracionycontrolController extends Page_mainController
{

	public function indexAction()
	{
        $this->_view->administracion = $this->template->getContentseccion(7);
    
        $contenidoModel = new Page_Model_DbTable_Contenido();
        $this->_view->contenido_comites=  $contenidoModel->getList(" contenido_padre = '0' AND contenido_seccion = '8' ","orden ASC");
        
        $padre_id_comites = $this->_view->contenido_comites[0]->contenido_id;
        $this->_view->comites =  $contenidoModel->getList(" contenido_padre = '$padre_id_comites' ","orden ASC");
        

        $this->_view->contenido_equipos =  $contenidoModel->getList(" contenido_padre = '0' AND contenido_seccion = '9' ","orden ASC");
        $padre_id_equipos = $this->_view->contenido_equipos[0]->contenido_id;
        $this->_view->equipos =  $contenidoModel->getList(" contenido_padre = '$padre_id_equipos' ","orden ASC");
        
        $this->_view->contenido_comite =  $contenidoModel->getList(" contenido_padre = '0' AND contenido_seccion = '20' ","orden ASC");
        $padre_id_comites2 = $this->_view->contenido_comite[0]->contenido_id;
        $this->_view->comites2 =  $contenidoModel->getList(" contenido_padre = '$padre_id_comites2' ","orden ASC");
    }
    
  

	
}

