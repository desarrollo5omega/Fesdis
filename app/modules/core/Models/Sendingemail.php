<?php

/**
* Modelo del modulo Core que se encarga de  enviar todos los correos nesesarios del sistema.
*/
class Core_Model_Sendingemail
{
	/**
     * Intancia de la calse emmail
     * @var class
     */
    protected $email;

    protected $_view;

     public function __construct($view)
    {
        $this->email = new Core_Model_Mail();
        $this->_view = $view;
    }


    public function forgotpassword($user)
    {
        if ($user) {
            $code = [];
            $code['user'] = $user->user_id;
            $code['code'] = $user->code;
            $codeEmail = base64_encode(json_encode($code));
            $this->_view->url = "http://".$_SERVER['HTTP_HOST']."/administracion/index/changepassword?code=".$codeEmail;
           	$this->_view->host = "http://".$_SERVER['HTTP_HOST']."/";
            $this->_view->nombre = $user->user_names." ".$user->user_lastnames;
            $this->_view->usuario = $user->user_user;
            /*fin parametros de la vista */
            //$this->email->getMail()->setFrom("desarrollo4@omegawebsystems.com","Intranet Coopcafam");
            $this->email->getMail()->addAddress($user->user_email,  $user->user_names." ".$user->user_lastnames);
            $content = $this->_view->getRoutPHP('/../app/modules/core/Views/templatesemail/forgotpassword.php');
            $this->email->getMail()->Subject = "Recuperación de Contraseña Gestor de Contenidos";
            $this->email->getMail()->msgHTML($content);
            $this->email->getMail()->AltBody = $content;
            if ($this->email->sed()==true) {
                return true;
            } else {
                return false;
            }
        }
    }
    
    
    public function fd05 ($data) 
    {
        $this->_view->data = $data;
        $informacionModel = new Page_Model_DbTable_Informacion();
        $informacion = $informacionModel->getList("","orden ASC")[0];
        $correo = $informacion->info_pagina_correos_contacto;
        $this->email->getMail()->addAddress($correo,  "");
        //$this->email->getMail()->addBCC("controlsocial@fesdis.com.co",  "");
        $this->email->getMail()->addBCC("desarrollo1@omegawebsystems.com",  "");
        $this->email->getMail()->setFrom($data['email'], $data['nombre']);
        $content = $this->_view->getRoutPHP('/../app/modules/core/Views/templatesemail/informacion.php');
        $this->email->getMail()->Subject = "Contacto de Fesdis";
        $this->email->getMail()->msgHTML($content);
        $this->email->getMail()->AltBody = $content;
        if ($this->email->sed()==true) {
            return 1;
        } else {
            echo $this->email->getMail()->ErrorInfo;
            return 2;
        }
    }
    
    public function confirmacion3 ($data) 
	{
		$this->_view->data = $data;

		$contentModel = new Page_Model_DbTable_Boletaevento();
		$boletas = $contentModel->getList("","");
		$boleta = array();
		foreach ($boletas as $key => $value) {
			$boleta[$value->boletaevento_id] = $value->boletaevento_tipo;
		}
		$this->_view->boleta = $boleta;

		$contentModel = new Page_Model_DbTable_Boleteriaevento();
		$eventos = $contentModel->getList("","");
		$evento = array(); 
		foreach ($eventos as $key => $value) {
			$evento[$value->boleteriaevento_id] = $value->boleteriaevento_nombre;
		}
		$this->_view->evento = $evento; 
		
		$this->email->getMail()->clearAllRecipients();

		// Agregar destinatario único
		$this->email->getMail()->addAddress($data['correo'], "Solicitud De Boletería");

		$content = $this->_view->getRoutPHP('/../app/modules/core/Views/templatesemail/informacion6.php');

		$this->email->getMail()->Subject = "Solicitud De Boletería #".$data['id'];
		$this->email->getMail()->msgHTML($content);
		$this->email->getMail()->AltBody = $content;

		if ($this->email->sed()==true) {
			return 1;
		} else {
			return 2; 
		}
	}

    
    public function enviosolaux($solaux)
    {
        if ($solaux) {
            
            $auxiliosModel = new administracion_Model_DbTable_Auxilios();
            $nombre_auxilio = $auxiliosModel->getById($solaux->auxiliosolicitar);

            $this->_view->aux_nombres = $solaux->aux_nombres;
            $this->_view->aux_identificacion = $solaux->aux_identificacion;
            $this->_view->aux_celular = $solaux->aux_celular;
            $this->_view->aux_correoelectronico = $solaux->aux_correoelectronico;
            $this->_view->auxiliosolicitar = $nombre_auxilio->auxilio_nombre;
            
            /*fin parametros de la vista */
            $this->email->getMail()->addAddress("info@fesdis.com.co","FESDIS - Solicitud de Auxilios");
            $this->email->getMail()->addBCC($solaux->aux_correoelectronico,"FESDIS - Solicitud de Auxilios");

            $content = $this->_view->getRoutPHP('/../app/modules/core/Views/templatesemail/solauxilios.php');
            $this->email->getMail()->Subject = "FESDIS - Solicitud de Auxilios";
            $this->email->getMail()->msgHTML($content);
            $this->email->getMail()->AltBody = $content;
            
            foreach ($solaux->adjuntos as $value) {
                foreach ($value as $nombre_archivo) {
                    $this->email->getMail()->addAttachment(FILE_PATH.$nombre_archivo);   
                }
            }

            $this->email->getMail()->addAttachment(FILE_PATH.$solaux->archivo_eps_med);

            if ($this->email->sed()) {
                return 1;
            } else {
                echo $this->email->getMail()->ErrorInfo;
                return 2; 
            }
        }
    }

    public function enviosolaprobacion($solaux, $correo_comite, $user_comite, $token)
    {
        if ($solaux) {
            
            $auxiliosModel = new administracion_Model_DbTable_Auxilios();
            $nombre_auxilio = $auxiliosModel->getById($solaux->auxiliosolicitar);

            $this->_view->aux_nombres = $solaux->aux_nombres;
            $this->_view->aux_identificacion = $solaux->aux_identificacion;
            $this->_view->aux_celular = $solaux->aux_celular;
            $this->_view->aux_correoelectronico = $solaux->aux_correoelectronico;
            $this->_view->aux_id = $solaux->aux_id;
            $this->_view->auxiliosolicitar = $nombre_auxilio->auxilio_nombre;
            $this->_view->token = $token;
            $this->_view->user = $user_comite;
            $correo = $correo_comite;
            
            /*fin parametros de la vista */
			$this->email->getMail()->clearAllRecipients();
            $this->email->getMail()->addAddress($correo,"FESDIS - Solicitud Aprobación de Auxilios No. '".$solaux->aux_id." - ".$user_comite."' " . $solaux->aux_identificacion);

            $content = $this->_view->getRoutPHP('/../app/modules/core/Views/templatesemail/solaprobacion.php');
            $this->email->getMail()->Subject = "FESDIS - Solicitud Aprobación de Auxilios No. '".$solaux->aux_id." - ".$user_comite."' ";
            $this->email->getMail()->msgHTML($content);
            $this->email->getMail()->AltBody = $content;
            
            foreach ($solaux->adjuntos as $value) {
                foreach ($value as $nombre_archivo) {
                    $this->email->getMail()->addAttachment(FILE_PATH.$nombre_archivo);   
                }
            }

            if ($this->email->sed()) {
                return 1;
            } else {
                echo $this->email->getMail()->ErrorInfo;
                return 2; 
            }
        }
    }
    
    
    public function enviarcodigo($codigo, $emailCorreo)
    {
        $this->_view->codigo = $codigo;
        $corrreo_usuario = $_SESSION['kt_login_email'];
        $this->_view->nombre = $_SESSION['kt_login_name'];

        $this->email->getMail()->addAddress($emailCorreo,"FESDIS - Solicitud de Certificado");
        //$this->email->getMail()->addBCC("info@fesdis.com.co","FESDIS - Solicitud de Certficado");
        $this->email->getMail()->addBCC("desarrollo8@omegawebsystems.com", "FESDIS - Solicitud de Certificado");

        $content = $this->_view->getRoutPHP('/../app/modules/core/Views/templatesemail/enviarcodigo.php');
        $this->email->getMail()->Subject = 'FESDIS - Solicitud de Certificado';
        $this->email->getMail()->msgHTML($content);
        $this->email->getMail()->AltBody = $content;
        // $this->email->getMail()->addBCC($informacion->info_pagina_correo_oculto);
        if ($this->email->sed() == true) {
            return 1;
        } else {
            return 2;
        }
    }
    
    public function validaruser($data)
    {
        $this->_view->codigo = $data->codigo;
		$this->_view->correo = $emailCorreo = $data->correo;
        $this->_view->nombre = $data->nombre;

        $this->email->getMail()->addAddress($emailCorreo,"FESDIS - Validar identidad");
		$this->email->getMail()->addBCC("desarrollo5@omegawebsystems.com");
		
        $content = $this->_view->getRoutPHP('/../app/modules/core/Views/templatesemail/validaruser.php');
        $this->email->getMail()->Subject = 'FESDIS - Validar identidad';
        $this->email->getMail()->msgHTML($content);
        $this->email->getMail()->AltBody = $content;
        // $this->email->getMail()->addBCC($informacion->info_pagina_correo_oculto);
        if ($this->email->sed() == true) {
            return 1;
        } else {
            return 2;
        }
    }
    
    public function enviarcodigo_login($codigo, $emailCorreo)
    {
        $this->_view->codigo = $codigo;
        $corrreo_usuario = $_SESSION['kt_login_email'];
        $this->_view->nombre = $_SESSION['kt_login_name'];

        $this->email->getMail()->addAddress($emailCorreo,"FESDIS - Solicitud de Acceso");
        //$this->email->getMail()->addBCC("info@fesdis.com.co","FESDIS - Solicitud de Certficado");
        $this->email->getMail()->addBCC("desarrollo5@omegawebsystems.com");
        // $this->email->getMail()->addBCC("proyectos@omegawebsystems.com");

        $content = $this->_view->getRoutPHP('/../app/modules/core/Views/templatesemail/enviarcodigo_login.php');
        $this->email->getMail()->Subject = 'FESDIS - Solicitud de Acceso';
        $this->email->getMail()->msgHTML($content);
        $this->email->getMail()->AltBody = $content;
        // $this->email->getMail()->addBCC($informacion->info_pagina_correo_oculto);
        if ($this->email->sed() == true) {
            return 1;
        } else {
            return 2;
        }
    }    


    public function notificaAfiliacion($data)
    {
        if ($data) {
            $correo = $data->correo;
            $asunto = $data->asunto;
            $this->_view->name = $data->nombres . " " . $data->apellidos;
            $this->_view->contenido = $data->content;
            $this->_view->enlace_completo = $data->enlace_completo;
            $this->_view->info_valida = $data->info_valida;
            $this->_view->tipo = $data->tipo;
            /*fin parametros de la vista */

            $this->email->getMail()->setFrom("notificaciones@fesdis.com.co", $asunto);
            $this->email->getMail()->addAddress($correo, $asunto);
            $this->email->getMail()->addBCC("desarrollo5@omegawebsystems.com", $asunto);

            $content = $this->_view->getRoutPHP('/../app/modules/core/Views/templatesemail/notifyAfiliacion.php');

            $this->email->getMail()->Subject = $asunto;
            $this->email->getMail()->msgHTML($content);
            $this->email->getMail()->AltBody = $content;
			//echo "=>".$this->email->sed();
            if ($this->email->sed()== true ) {
                return 1;
            } else {
                return $this->email->getMail()->ErrorInfo;
            }
        }
    }

    public function enviarBoletas($data)
    {
        if ($data) {
            $correo = $data['correo'];
            $asunto = $data['asunto'];
            $this->_view->contenido = $data['content'];
            $this->_view->observaciones = $data['observaciones'];
			$this->_view->enlacesUrl = $data['enlacesUrl'];

            /*fin parametros de la vista */

            $this->email->getMail()->setFrom("notificaciones@fesdis.com.co", $asunto);
            $this->email->getMail()->addAddress($correo, $asunto);
            $this->email->getMail()->addBCC("desarrollo5@omegawebsystems.com", $asunto);

            $content = $this->_view->getRoutPHP('/../app/modules/core/Views/templatesemail/envio_boletas.php');

            $this->email->getMail()->Subject = $asunto;
            $this->email->getMail()->msgHTML($content);
            $this->email->getMail()->AltBody = $content;

            foreach ($data['adjuntos'] as $value) {
                foreach ($value as $nombre_archivo) {
                    echo "nombre".$nombre_archivo;
                    $this->email->getMail()->addAttachment(FILE_PATH.$nombre_archivo);   
                }
            }

            if ($this->email->sed()) {
                return 1;
            } else {
                echo $this->email->getMail()->ErrorInfo;
                return 2;
            }
        }
    }

    public function notificaPQR($data)
    {
        if ($data) {
            $correo = $data->correo;
            $asunto = $data->asunto;
            $correo_gestor = $data->correo_gestor;
            $this->_view->documento = $data->documento;
            $this->_view->nombre = $data->nombre;
            $this->_view->dependencia = $data->dependencia;
            $this->_view->correo = $data->correo;
            $this->_view->telefono = $data->telefono;
            $this->_view->fecha = $data->fecha;
            $this->_view->tipo = $data->tipo;
            $this->_view->id = $data->id;
            $this->_view->mensaje = $data->mensaje;
            $this->_view->seguimiento_fecha = $data->seguimiento_fecha;
            $this->_view->usuario = $data->usuario;
            $this->_view->respuesta = $data->respuesta;
            $this->_view->asunto = $asunto;
            $this->_view->id_seguimiento = $data->id_seguimiento;
            
            /*fin parametros de la vista */

            $this->email->getMail()->addAddress($correo, $asunto);
            $this->email->getMail()->addBCC("desarrollo5@omegawebsystems.com", $asunto);
            $this->email->getMail()->addCC($correo_gestor, $asunto);
            foreach($data->copias as $key => $value){
                $value = trim($value);
                if($value!=""){
                    $this->email->getMail()->addCC($value, $asunto);
                }
            }

            $content = $this->_view->getRoutPHP('/../app/modules/core/Views/templatesemail/notificacionPQR.php');

            if ($data->adjunto1) {
                $this->email->getMail()->addAttachment(FILE_PATH.$data->adjunto1);
            }
            if ($data->adjunto2) {
                $this->email->getMail()->addAttachment(FILE_PATH.$data->adjunto2);
            }
            if ($data->adjunto3) {
                $this->email->getMail()->addAttachment(FILE_PATH.$data->adjunto3);
            }
               
            $this->email->getMail()->Subject = $asunto;
            $this->email->getMail()->msgHTML($content);
            $this->email->getMail()->AltBody = $content;
            if ($this->email->sed()) {
                return 1;
            } else {
                echo $this->email->getMail()->ErrorInfo;
                return 2;
            }
        }
    }

    public function notificaCrearPQR($data)
    {
        if ($data) {
            $correo = $data->correo;
            $asunto = $data->asunto;
            $tipo_solicitud = $data->tipo_solicitud;
            $this->_view->documento = $data->documento;
            $this->_view->nombre = $data->nombre;
            $this->_view->dependencia = $data->dependencia;
            $this->_view->correo = $data->correo;
            $this->_view->telefono = $data->telefono;
            $this->_view->fecha = $data->fecha;
            $this->_view->tipo = $data->tipo;
            $this->_view->consecutivo = $data->consecutivo;
            $this->_view->mensaje = $data->mensaje;
            $this->_view->asunto = $asunto;
            
            /*fin parametros de la vista */
			if ($data->reenvio == 1) {
				$this->email->getMail()->addAddress("desarrollo5@omegawebsystems.com", $asunto);
			} else {
				$this->email->getMail()->addAddress($correo, $asunto);
				$this->email->getMail()->addCC("desarrollo5@omegawebsystems.com", $asunto);
			}
            
            // $this->email->getMail()->addBCC("gerencia@fesdis.com.co", $asunto); /* Envia a Gerencia */
            
            if ($tipo_solicitud == "2" || $tipo_solicitud == "3" || $tipo_solicitud == "5") {
                // $this->email->getMail()->addCC("controlsocial@fesdis.com.co", $asunto); /* Envia a Control Social */
            }

            foreach($data->copias as $key => $value){
                $value = trim($value);
                if($value!=""){
                    $this->email->getMail()->addCC($value, $asunto);
                }
            }

            $content = $this->_view->getRoutPHP('/../app/modules/core/Views/templatesemail/notificacionCrearPQR.php');
            
            // echo $content;

            if ($data->adjunto1) {
                $this->email->getMail()->addAttachment(FILE_PATH.$data->adjunto1);
            }
               
            $this->email->getMail()->Subject = $asunto;
            $this->email->getMail()->msgHTML($content);
            $this->email->getMail()->AltBody = $content;

            // print_r($data);
            
            if ($this->email->sed()) {
                return 1;
            } else {
                echo $this->email->getMail()->ErrorInfo;
                return 2;
            }
        }
    }

    public function notificaAhorros($data)
    {
        if ($data) {

            $correo = $data->correo;
			$unique = $data->unique;
            $asunto = $data->asunto;
            
            $this->_view->contenido = $data->content;
            $this->_view->enlace = $data->enlace;
            $this->_view->asunto = $data->asunto;
            /*fin parametros de la vista */
			
			if ($unique) {
				$this->email->getMail()->addAddress($unique, $asunto);
			}
			
			if ($correo) {
				$this->email->getMail()->addAddress("contabilidad@fesdis.com.co", $asunto);
				
				foreach($correo as $key => $value){
					$value = trim($value);
					if($value!=""){
						$this->email->getMail()->addCC($value, $asunto);
					}
				}
			}
            
            if ($data->adjunto) {
                $this->email->getMail()->addAttachment(IMAGE_PATH_TCPDF.$data->adjunto);
            }

            $content = $this->_view->getRoutPHP('/../app/modules/core/Views/templatesemail/notificacionAhorro.php');

            $this->email->getMail()->Subject = $asunto;
            $this->email->getMail()->msgHTML($content);
            $this->email->getMail()->AltBody = $content;
            if ($this->email->sed()) {
                return 1;
            } else {
                echo $this->email->getMail()->ErrorInfo;
                return 2;
            }
        }
    }
    
    public function notificaDemora($data)
    {
        if ($data) {

            $asunto = $data->asunto;
            $this->_view->asunto = $data->asunto;
            $this->_view->contenido1 = $data->contenido1;
            $this->_view->contenido2 = $data->contenido2;
            $this->_view->enlace = $data->enlace;

            $this->email->getMail()->addAddress("desarrollo5@omegawebsystems.com", $asunto);
        
            $content = $this->_view->getRoutPHP('/../app/modules/core/Views/templatesemail/notificaDemora.php');

            $this->email->getMail()->Subject = $asunto;
            $this->email->getMail()->msgHTML($content);
            $this->email->getMail()->AltBody = $content;
            if ($this->email->sed()) {
                return 1;
            } else {
                echo $this->email->getMail()->ErrorInfo;
                return 2;
            }
        }
    }
    
    public function notificaCliente($data)
    {
        if ($data) {

            $correo = $data->correo;
            $asunto = $data->asunto;
            
            $this->_view->enlace = $data->enlace;
            $this->_view->contenido = $data->content;
            $this->_view->asunto = $data->asunto;

            
            $listaCorreos = explode(',', $correo);
            $listaCorreos = array_map('trim', $listaCorreos);
            
            if (count($listaCorreos) > 0) {
                // Agregar el primer correo como destinatario principal
                $this->email->getMail()->addAddress($listaCorreos[0], $asunto);
            
                // Agregar los demás correos como BCC
                for ($i = 1; $i < count($listaCorreos); $i++) {
                    $this->email->getMail()->addBCC($listaCorreos[$i], $asunto);
                }
            }
            

            $content = $this->_view->getRoutPHP('/../app/modules/core/Views/templatesemail/notificacionCliente.php');

            $this->email->getMail()->Subject = $asunto;
            $this->email->getMail()->msgHTML($content);
            $this->email->getMail()->AltBody = $content;
            if ($this->email->sed()) {
                return 1;
            } else {
                echo $this->email->getMail()->ErrorInfo;
                return 2;
            }
        }
    }

    public function notificaAux($data)
    {
        if ($data) {
            $correo = $data["correo"];
            $asunto = "Notificaciones FESDIS - Solicitud Aprobación de Auxilios";
            $this->_view->asunto = $asunto; 
            $this->_view->enlace_completo = "https://fesdis.com.co/administracion/solicitudauxilios/";

            /*fin parametros de la vista */
            $this->email->getMail()->setFrom("notificaciones@fesdis.com.co", $asunto);
            $this->email->getMail()->addAddress($correo, $asunto);
            // $this->email->getMail()->addBCC("desarrollo5@omegawebsystems.com", $asunto);

            $content = $this->_view->getRoutPHP('/../app/modules/core/Views/templatesemail/notificaAux.php');

            $this->email->getMail()->Subject = $asunto;
            $this->email->getMail()->msgHTML($content);
            $this->email->getMail()->AltBody = $content;
            if ($this->email->sed()) {
                return 1;
            } else {
                return $this->email->getMail()->ErrorInfo;
            }
        }
    }
	
	public function notificaUpdate($data)
    {
        if ($data) {
            $correo = $data["correo"];
			$aux = $data["aux"];
            $asunto = "Notificaciones FESDIS - Solicitud carga / actualización de documentos";
            $this->_view->asunto = $asunto; 
            $this->_view->enlace_completo = "https://fesdis.com.co/page/solicitudauxilios/requisitos?aux=".$aux;

            /*fin parametros de la vista */
            $this->email->getMail()->setFrom("notificaciones@fesdis.com.co", $asunto);
            $this->email->getMail()->addAddress("cartera@fesdis.com.co", $asunto);
            $this->email->getMail()->addBCC("desarrollo5@omegawebsystems.com", $asunto);

            $content = $this->_view->getRoutPHP('/../app/modules/core/Views/templatesemail/notificacionEnlace.php');

            $this->email->getMail()->Subject = $asunto;
            $this->email->getMail()->msgHTML($content);
            $this->email->getMail()->AltBody = $content;
            if ($this->email->sed()) {
                return 1;
            } else {
                return $this->email->getMail()->ErrorInfo;
            }
        }
    }
	
	public function notificaRetiro($data)
    {
        if ($data) {

            $correo = $data->correo;
            $correo_rrhh = $data->correo_rrhh;
            $asunto = $data->asunto;
            
            $this->_view->contenido = $data->content;
            $this->_view->enlace = $data->enlace;
            $this->_view->asunto = $data->asunto;

            $this->email->getMail()->clearAllRecipients();
            $this->email->getMail()->addAddress($correo, $asunto);
            if ($correo_rrhh) {
                $this->email->getMail()->addCC($correo_rrhh);
            }

            $content = $this->_view->getRoutPHP('/../app/modules/core/Views/templatesemail/notificaRetiro.php');

            $this->email->getMail()->Subject = $asunto;
            $this->email->getMail()->msgHTML($content);
            $this->email->getMail()->AltBody = $content;
            if ($this->email->sed()) {
                return 1;
            } else {
                echo $this->email->getMail()->ErrorInfo;
                return 2;
            }
        }
    }

}