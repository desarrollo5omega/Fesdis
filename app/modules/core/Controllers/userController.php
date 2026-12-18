<?php
/**
* Controlador de Usuario que permite la  creacion, edicion  y eliminacion de los Usuarios del Sistema
*/
class Core_userController extends Controllers_Abstract
{
	public function validationAction()
    {
        header('Content-Type:application/json');
		$this->setLayout('blanco');
        $modelUser = new Core_Model_DbTable_User();
        $user = $this->_getSanitizedParam("user_user");
        $res_user = $modelUser->searchUserByUser($user);
        
        if ($res_user) {
            $respuesta["msm"] = "El usuario ingresado ya existe";
        } else {
            $respuesta["msm"] = "";
        }
        echo json_encode($respuesta);
    }

    public function validationemailAction()
    {
        header('Content-Type:application/json');
		$this->setLayout('blanco');
        $modelUser = new Core_Model_DbTable_User();
        $correo = $this->_getSanitizedParam("user_email");
        $res_user = $modelUser->getList("user_email = '$correo' " ,"")[0];

        if ($res_user) {
            $respuesta["msm"] = "El correo ingresado ya existe";
        } else {
            $respuesta["msm"] = "";
        }
       
		echo json_encode($respuesta);
    }

    public function validarclaveAction (){

        header('Content-Type:application/json');
		$this->setLayout('blanco');

        $clave = $this->_getSanitizedParam("user_password");
        $error_clave = '';
        if(strlen($clave) < 8){
            $error_clave = "La clave debe tener al menos 8 caracteres";
        } else if(strlen($clave) > 16){
            $error_clave = "La clave no puede tener mas de 16 caracteres";
        } else if (!preg_match('`[a-z]`',$clave)){
            $error_clave = "La clave debe tener al menos una  minuscula";
        } else if (!preg_match('`[A-Z]`',$clave)){
            $error_clave = "La clave debe tener al menos una mayuscula";
        } else if (!preg_match('`[0-9]`',$clave)){
            $error_clave = "La clave debe tener al menos un numero";
        }

        $respuesta["msm"] = $error_clave;

        echo json_encode($respuesta);
        
    }

}