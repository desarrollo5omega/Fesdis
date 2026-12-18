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
		$url = $_SERVER['REQUEST_URI'] ?? '';
		$path = strtolower(parse_url($url, PHP_URL_PATH) ?? '');
		$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
		$oficinaLoginId = Session::getInstance()->get("kt_oficina_login_id");

		// Sin sesion: bloquear/oficina/micuenta y permitir solo POST del login.
		$isLoggedIn = isset($oficinaLoginId) && (int)$oficinaLoginId > 0;		$isLoginPost = ($method === 'POST') && (
			$path === '/oficina/login' ||
			$path === '/oficina/login/' ||
			$path === '/oficina/login/index' ||
			$path === '/oficina/login/index/'
		);
		if (!$isLoggedIn && !$isLoginPost) {
			header('Location: /oficina/');
			exit;
		}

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
				exit;
			}
		}
		Session::getInstance()->set("tiempo",time());
	}
	
}