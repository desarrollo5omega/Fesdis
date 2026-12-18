<?php 

/**
*
*/

class Cliente_mainController extends Controllers_Abstract
{
	protected $namepages;

	public function init()
	{
		$this->setLayout('cliente_panel');
		
		$inactivo = 9000000;
		if( Session::getInstance()->get('tiempo') != '' ) {
			$vida_session = time() - Session::getInstance()->get('tiempo');
			if($vida_session > $inactivo){
				session_destroy();
				header('Location: /cliente/?inactividad==1');
			}
		}
		Session::getInstance()->set("tiempo",time());
	}
	
}