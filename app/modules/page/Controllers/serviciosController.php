<?php

/**
 *
 */

class Page_serviciosController extends Page_mainController
{

	public function indexAction()
	{

		$this->_view->bannerprincipal = $this->template->bannerprincipal(18);
		$this->_view->contenidohome = $this->template->getContentseccion(18);
	}

	public function detalleAction()
	{
		$this->_view->bannerprincipal = $this->template->bannerprincipal(18);
		$id = $this->_getSanitizedParam("id");

		$this->_view->contenido = $this->template->getContentseccion(18, $id);
	}
}
