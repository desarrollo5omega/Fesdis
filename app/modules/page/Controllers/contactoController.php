<?php 

/**
*
*/

class Page_contactoController extends Page_mainController
{

	public function indexAction()
	{
        
		$this->_view->contacto = $this->template->getContentseccion(23);		
    }
    
    public function  getCaptcha($secretkey){
        $respuesta = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=6LcQRsEUAAAAALnhDVtfDdA2GhSBToEZzZL_aCqx&response=".$secretkey);
        $retorno = json_decode($respuesta);
        return $retorno;
    }

	public function enviarAction()
	{       
	    
	    
	    $data['nombre'] = $this->_getSanitizedParam('nombre'); 
		$data['email'] = $this->_getSanitizedParam('email');
		$data['correo'] = $this->_getSanitizedParam('correo');
        $data['asunto'] = $this->_getSanitizedParam('asunto');
        $data['mensaje'] = $this->_getSanitizedParam('mensaje');
		$email = new Core_Model_Sendingemail($this->_view); 
		
		$hash = $this->_getSanitizedParam("hash");
        $hash2 = md5(date("Y-m-d")."OMEGA");
        
        if($hash==$hash2){

    		if($data['nombre'] != "" AND $data['email'] != "" AND $data['asunto'] != "" AND $data['mensaje'] != ""){
    		    
    		    if(strpos(".ru",$data['mensaje'])===false AND strpos("offers",$data['mensaje'])===false AND strpos("boost",$data['mensaje'])===false AND 
    		        strpos("ranks",$data['mensaje'])===false AND strpos("winner",$data['mensaje'])===false AND strpos(".co",$data['mensaje'])===false
    		            AND strpos(".com",$data['mensaje'])===false AND strpos(".net",$data['mensaje'])===false AND strpos("http",$data['mensaje'])===false
    		                AND strpos("gifts",$data['mensaje'])===false) {
    		        
    		        if($data['correo']==""){
    		        
                        		$res = $email->fd05($data);
                                header("Location: /page/contacto?res=".$res); 
                                
    		        }
    		    }
    		} 
        }
	        /*
            $this->setLayout('blanco');
            $capt = $this->_getSanitizedParam("recaptcha_response");
            $retorno = $this->getCaptcha($capt);
            if($retorno->success == true && $retorno->score > 0.5){
                header('Content-Type: application/json');
                $emailModel = new Core_Model_Mail();
                $error = true;
                $message = "Ocurrio un error y no se pudo enviar su mensaje";
                $content =$this->getContent();
                //$emailModel->getMail()->addAddress("contacto@servitrans.co","Servitrans");
                $emailModel->getMail()->addAddress("desarrollo1@omegawebsystems.com","Fesdis");
                $emailModel->getMail()->Subject = "Contacto desde fesdis ";
                $emailModel->getMail()->msgHTML($content);
                $emailModel->getMail()->AltBody = $content;
                if ($emailModel->sed()==true) {
                    $error = false;
                    header('Location: /page/contacto?envio=1');
                } else {
                    header('Location: /page/contacto?envio=2');
                }
            } else {
                header('Location: /page/contacto?envio=3');
            }
            */
    }

    public function getContent()
    {
        $nombre = $this->_getSanitizedParam("nombre");
        $correo = $this->_getSanitizedParam("email");
        $telefono = $this->_getSanitizedParam("telefono");
        $mensaje = $this->_getSanitizedParam("mensaje");
        $ciudad = $this->_getSanitizedParam("ciudad");
        $content ="La siguiente persona ha enviado la siguiente informacion desde el contactenos de fesdis: <br><br>
            Nombre: ".$nombre."<br>
            Telefono: ".$empresa."<br>
            Correo: ".$correo."<br>
            Ciudad: ".$ciudad."<br>
            Mensaje: ".$mensaje."<br>";
        return $content;
    }

 
}