<?php 

/**
*
*/

class Oficina_mainController extends Controllers_Abstract
{
	protected $namepages;

	public function init()
	{
		$this->_view->botonpanel = $panel = $this->botonpanel;

		$this->setLayout('oficina_panel');
		$botoneralateral = $this->_view->getRoutPHP('modules/oficina/Views/partials/botoneralateral.php');
		$this->getLayout()->setData("panel_botones",$botoneralateral);
		$botonerasuperior = $this->_view->getRoutPHP('modules/oficina/Views/partials/botonerasuperior.php');
		$this->getLayout()->setData("panel_header",$botonerasuperior);
		
		$inactivo = 9000000;
		if( Session::getInstance()->get('tiempo') != '' ) {
			$vida_session = time() - Session::getInstance()->get('tiempo');
			if($vida_session > $inactivo){
				session_destroy();
				header('Location: /oficina/?inactividad==1');
			}
		}
		Session::getInstance()->set("tiempo",time());
	}
	
}