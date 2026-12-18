<?php 

/**
*
*/

class Page_indexController extends Page_mainController
{

	public function indexAction()
	{
		$contenidoModel = new Page_Model_DbTable_Contenido();
		$siledsModel = new Page_Model_DbTable_Publicidad();
		$this->_view->bannerprincipal = $this->template->bannerprincipal(1);
		
		$this->_view->slides = $this->template->getContentseccion(1);
		
		//$this->_view->contenidohome = $contenidoModel->getList("contenido_seccion = '1' AND contenido_padre != '0' AND contenido_estado='1'", "orden ASC");
		$padre = $contenidoModel->getList("contenido_seccion = '1' AND contenido_padre = '0' AND contenido_estado='1'", "orden ASC")[0];
		$this->_view->contenidohome=$padre;
	
	}
	
	public function downloadAction() {
	    $ruta = "/skins/page/images/documentosOMEGA.zip";
	    header("Content-Description: File Transfer");
	    header("Content-Type: application/zip");
	    header('Content-Disposition: attachment; filename="'.basename($ruta).'" ');
	    header("Expires: 0");
	    header("Cache-Control: must-revalidate");
	    header("Program: Public");
	    header("Content-Length: " . filesize($ruta));
	    flush();
	    readfile($ruta);
	}

}