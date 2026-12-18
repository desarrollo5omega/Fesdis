<?php 

/**
*
*/



class Oficina_indexController extends Controllers_Abstract
{

	protected $_csrf_section = "login_admin";

	public function indexAction()
	{
		$this->setLayout('oficina_login');
		$this->getLayout()->setTitle("ACCESO A USUARIO");
		$id = Session::getInstance()->get("kt_oficina_login_id");
		$level = Session::getInstance()->get("kt_oficina_login_level");
		if (isset($id) && (int)$id > 0) {
			header('Location: /oficina/micuenta');
			exit;
		}

		$csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$this->_view->csrf = $csrf;
		$this->_view->error_login = Session::getInstance()->get("error_login");
		Session::getInstance()->set("error_login","");
	}

	public function olvidoAction()
	{
		$this->setLayout('oficina_login');
		$this->getLayout()->setTitle("¿Haz olvidado tu contraseña?");
		$id = Session::getInstance()->get("kt_oficina_login_id");
		$level = Session::getInstance()->get("kt_oficina_login_level");
		if(isset($id) && $id > 0 && $level != 2 ){
			header('Location: /oficina/panel');
		}
		$csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$this->_view->csrf = $csrf;
		$this->_view->error_olvido = Session::getInstance()->get("error_olvido");
		Session::getInstance()->set("error_olvido","");
		$this->_view->mensaje_olvido = Session::getInstance()->get("mensaje_olvido");
		Session::getInstance()->set("mensaje_olvido","");
	}

	public function changepasswordAction()
    {
        $this->setLayout('oficina_login');
        $this->getLayout()->setTitle("Cambiar Contraseña");
        $user = $this->validarCodigo();
        if (isset($user['error'])) {
            if ($user['error'] == 1) {
                $this->_view->error = "Lo sentimos este codigo ya fue utilizado.";
            } else {
                $this->_view->error = "La información Suministrada es invalida.";
            }
        } else {
        	$this->_view->usuario = $user['user']->user_user;
        	new Core_Model_Csrf('nueva_contrasena');
            $csrf = Session::getInstance()->get('csrf')['nueva_contrasena'];
            $password = $this->_getSanitizedParam("password");
            $re_password = $this->_getSanitizedParam("re_password");
            if ($this->getRequest()->isPost() == true && $password == $re_password) {
                $id_user = $user['user']->user_id;
                $modelUser = new Core_Model_DbTable_User();
                $modelUser->changePassword($id_user, $password);
                $modelUser->editCode($id_user, $csrf);
                $this->_view->message = "Sea cambiado su contraseña satisfactoriamente.";
            } else {
                $this->_view->code = $this->_getSanitizedParam("code");
                $this->_view->usuario = $user['user']->user_user;
                $this->_view->csrf = $this->_getSanitizedParam("csrf");
            }
        }
    }

    public function validarAction()
	{

		$this->setLayout('oficina_login');
		$codigoAleatorio = $this->generarCodigoAleatorio();

		$userModel = new Page_Model_DbTable_Usuario();
		$id = Session::getInstance()->get("kt_oficina_login_id");
		$usuario = $userModel->getById($id);

		$email = $usuario->user_email;
		$emailCorreo = $usuario->user_email;
		$email = explode('@', $email);
		$email[0] = substr($email[0], 0, 5) . '***';
		$email = implode('@', $email);
		$this->_view->email = $email;
		//$userModel->editField($id, "user_certificado", $certificado);
		$userModel->editField($id, "user_codigo", $codigoAleatorio);
        
		// Crear una instancia del modelo de envío de correo electrónico
		$mailModel = new Core_Model_Sendingemail($this->_view);
		
		//echo "codigo aleatorio: ".$codigoAleatorio." emailCorreo: ".$emailCorreo;

		// Enviar correo de recuperación y almacenar el resultado
		$mail = $mailModel->enviarcodigo_login($codigoAleatorio, $emailCorreo);
		if ($mail == 1) {
		    //echo "enviado";
			$this->_view->success = "Código enviado correctamente";
		} else {
            //echo "no enviado";
			Session::getInstance()->set("error_data", "Lo sentimos, ocurrió un error al enviar el correo");
			//header('Location: /page/micuenta/login');

		}

	}

    protected function validarCodigo()
    {
        $res = [];
        $code =  base64_decode($this->_getSanitizedParam("code"));
        if (isset($code) && $this->isJson($code)== true) {
            $code = json_decode($code, true);
            $modelUser = new Core_Model_DbTable_User();
            if (isset($code['user'])) {
                $user = $modelUser->getById($code['user']);
                if (isset($user->user_id)) {
                    if ($user->user_code == $code['code']) {
                        $res['user'] = $user;
                    } else {
                        $res['error'] =  1;
                        $res['user'] = $user;
                    }
                } else {
                    $res['error'] =  2;
                }
            } else {
                $res['error'] =  3;
            }
        } else {
            $res['error'] =  4;
        }
        return $res;
    }

    function generarCodigoAleatorio()
	{
		$caracteres = '0123456789';
		$longitud = 6;
		$codigo = '';

		for ($i = 0; $i < $longitud; $i++) {
			$codigo .= $caracteres[rand(0, strlen($caracteres) - 1)];
		}

		return $codigo;
	}
	
	public function pruebaenvioAction()
	{
		$emailModel = new Core_Model_Mail();
		$asunto  = "Solicitud de crédito WEB 0000";
		$content = "Solicitud de crédito WEB 0000";

		$mail = $emailModel->getMail();
		$mail->addAddress("desarrollo5@omegawebsystems.com");
		$mail->Subject = $asunto;
		$mail->msgHTML($content);
		$mail->AltBody = $content;

		// Enviar correo
		if ($mail->send()) {
			echo json_encode([
				'status'  => 'success',
				'message' => 'El correo fue enviado correctamente'
			]);
		} else {
			echo json_encode([
				'status'  => 'error',
				'message' => 'No fue posible enviar el correo',
				'error'   => $mail->ErrorInfo
			]);
		}

		return;
	}


    /**
     * verifica si una cadena es de tipo json
     * @param  string  $string cadena a evaluar
     * @return boolean    resultado de la evaluacion
     */
    private function isJson($string)
    {
        return ((is_string($string) && (is_object(json_decode($string)) || is_array(json_decode($string))))) ? true : false;
    }
}