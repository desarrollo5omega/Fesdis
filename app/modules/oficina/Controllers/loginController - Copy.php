<?php 

class Oficina_loginController extends Oficina_mainController{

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
		if($isPost == true && $user && $email==""){
		//if($isPost == true && $user && $password && $this->csrf == $csrf  ){
			$userModel = new core_Model_DbTable_User();
			$usuarios = new Administracion_Model_DbTable_Usuario();
			
			$busco = "si";
			$hash = md5("OMEGA_".date("Y-m-d"));
			$res = $this->get_data("https://creditos.fesdis.com.co/page/index/ws_usuarios_info?email=".$user."&hash=".$hash);
			
			$data = json_decode($res, true);
			$correo_a = $data[0]["email"];
			
			$buscaUser = $userModel->searchUserByUser($correo_a);
			
			if (!$buscaUser) {
			    $dataUser = array();
			    $dataUser['user_date'] = date("Y-m-d");
			    $dataUser["user_names"] = $data[0]["nombres"];
			    $dataUser["user_lastnames"] = $data[0]["apellidos"];
			    $dataUser['user_email'] =  $data[0]["email"];
			    $dataUser['user_level'] = '16';
			    $dataUser['user_user'] = $data[0]["documento"];
        		$dataUser['user_password'] = "";
        		$dataUser['user_delete'] = '1' ;
        		$dataUser['user_current_user'] = '1' ;
        		$dataUser['user_code'] = '1' ;
        		$dataUser['user_state'] = '1' ;
        		$usuarios->insert($dataUser);
			}
			
			
			if ($userModel->autenticateUser($user,$password) == true or 1==1) {
				$resUser = $userModel->searchUserByUser($user);
				if($resUser->user_state == 1){
				    
					Session::getInstance()->set("kt_oficina_login_id",$resUser->user_id);
					Session::getInstance()->set("kt_oficina_login_level",$resUser->user_level);
					Session::getInstance()->set("kt_oficina_login_user",$resUser->user_user);
					Session::getInstance()->set("kt_oficina_login_name",$resUser->user_names." ".$resUser->user_lastnames);
					
					Session::getInstance()->set("kt_oficina_login_email",$resUser->user_email);
					Session::getInstance()->set("kt_oficina_login_celular",$resUser->user_celular);
					Session::getInstance()->set("kt_oficina_login_salario",$resUser->user_salario);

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

		Session::getInstance()->set("kt_oficina_login_id","");
		Session::getInstance()->set("kt_oficina_login_level","");
		Session::getInstance()->set("kt_oficina_login_user","");
		Session::getInstance()->set("kt_oficina_login_name","");

		Session::getInstance()->set("kt_oficina_login_email","");
		Session::getInstance()->set("kt_oficina_login_celular","");
		Session::getInstance()->set("kt_oficina_login_salario","");

		header('Location: /oficina/');
	}
	
	public function get_data($url)
    {
        $ch = curl_init();
        $timeout = 5;
        curl_setopt($ch,CURLOPT_URL,$url);
        curl_setopt($ch,CURLOPT_RETURNTRANSFER,1);
        curl_setopt($ch,CURLOPT_CONNECTTIMEOUT,$timeout);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $data = curl_exec($ch);
        curl_close($ch);
        return $data;
    }
}
?>