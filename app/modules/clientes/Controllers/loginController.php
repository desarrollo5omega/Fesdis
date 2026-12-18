<?php 

class Cliente_loginController extends Cliente_mainController{

	public function indexAction()
	{

		Session::getInstance()->set("error_login","");
		$isPost = $this->getRequest()->isPost();
		$user= $this->_getSanitizedParam("user");
		$password = $this->_getSanitizedParam("password");
		$csrf = $this->_getSanitizedParam("csrf");
		$email = $this->_getSanitizedParam("email");
		$isError = false;
		$busco = "no";
		$error = 0;
		if($isPost == true && $user && $email=="" && $this->csrf == $csrf  ){
		//if($isPost == true && $user && $password && $this->csrf == $csrf  ){
			$userModel = new core_Model_DbTable_User();
			$busco = "si";
			if ($userModel->autenticateUser($user,$password) == true or 1==1) {
				$resUser = $userModel->searchUserByUser($user);
				if($resUser->user_state == 1){
					Session::getInstance()->set("kt_cliente_login_id",$resUser->user_id);
					Session::getInstance()->set("kt_cliente_login_level",$resUser->user_level);
					Session::getInstance()->set("kt_cliente_login_user",$resUser->user_user);
					Session::getInstance()->set("kt_cliente_login_name",$resUser->user_names." ".$resUser->user_lastnames);
					
					Session::getInstance()->set("kt_cliente_login_email",$resUser->user_email);
					Session::getInstance()->set("kt_cliente_login_celular",$resUser->user_celular);
					Session::getInstance()->set("kt_cliente_login_salario",$resUser->user_salario);

					//LOG
					$data['log_tipo'] = "LOGIN";
					$data['log_usuario'] = $resUser->user_user;
					$logModel = new Administracion_Model_DbTable_Log(); 
					$logModel->insert($data);

				} else {
					$isError = true;
					$error = 3;
					$mensaje = "El Usuario se encuentra inactivo.";

				}
			} else {
				$isError = true;
				//$mensaje = "El Usuario o Contraseña son incorrectos.";
				$mensaje = "El usuario es incorrecto.";
			}
		} else {
			$isError = true;
			$error=1;
			$mensaje = "Lo sentimos ocurrio un error intente de nuevo.";
		}
		header('Content-Type: application/json');
		$json = array('error' =>$isError ,'mensaje' =>$mensaje );
		echo json_encode($json);
		$this->setLayout('blanco');
	}

    public function createRandomCode()
    {
        $chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz0123456789";
        srand((double)microtime()*1000000);
        $i = 0;
        $pass = '' ;

        while ($i <= 7) {
            $num = rand() % 33;
            $tmp = substr($chars, $num, 1);
            $pass = $pass . $tmp;
            $i++;
        }

        return time().$pass;
    }

	public function logoutAction()
	{
		//LOG
		$data['log_tipo'] = "LOGOUT";
		$logModel = new Administracion_Model_DbTable_Log();
		$logModel->insert($data);

		Session::getInstance()->set("kt_cliente_login_id","");
		Session::getInstance()->set("kt_cliente_login_level","");
		Session::getInstance()->set("kt_cliente_login_user","");
		Session::getInstance()->set("kt_cliente_login_name","");

		Session::getInstance()->set("kt_cliente_login_email","");
		Session::getInstance()->set("kt_cliente_login_celular","");
		Session::getInstance()->set("kt_cliente_login_salario","");

		header('Location: /cliente/');
	}
}
?>