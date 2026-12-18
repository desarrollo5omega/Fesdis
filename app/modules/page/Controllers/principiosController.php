<?php 

/**
*
*/

class Page_principiosController extends Page_mainController
{

	public function indexAction()
	{
                $this->_view->principiosyvalores = $this->template->getContentseccion(16);
        $contenidoModel = new Page_Model_DbTable_Contenido();
        $this->_view->contenido_principios =  $contenidoModel->getList(" contenido_padre = '0' AND contenido_seccion = '4' ","orden ASC");
        $padre_id_principios = $this->_view->contenido_principios[0]->contenido_id;
        $this->_view->principios =  $contenidoModel->getList(" contenido_padre = '$padre_id_principios' ","orden ASC");

        $this->_view->contenido_valores =  $contenidoModel->getList(" contenido_padre = '0' AND contenido_seccion = '5' ","orden ASC");
        $padre_id_valores = $this->_view->contenido_valores[0]->contenido_id;
        $this->_view->valores =  $contenidoModel->getList(" contenido_padre = '$padre_id_valores' ","orden ASC");
    

  

	
	}

}