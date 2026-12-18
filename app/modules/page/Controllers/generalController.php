<?php 
class Page_generalController extends Page_mainController
{

    public function indexAction(){
        
        $id=$this->_getSanitizedParam("id");
        $firma=$this->_getSanitizedParam("f");
        $hash = md5("omega".$id);
        $hash2=$this->_getSanitizedParam("e");
        $i=$this->_getSanitizedParam("i");
        if($hash==$hash2){
            
            $this->getLayout()->setData("header","");
            $e = str_replace("_","=",$i);
            $user_id = base64_decode($e);
            $userModel = new Administracion_Model_DbTable_Usuario();
            $aprobador = $userModel->getById($user_id);
            $this->_view->aprobador = $aprobador;
            $this->_view->validaciones = array("En estudio","Aprobado","Contabilizado","Anulado","Rechazado","Procesado","Aplazado");
            $tipo=2;
            $comiteModel = new Administracion_Model_DbTable_Comiteafiliacion();
            $existe = $comiteModel->getList(" id_afiliacion='$id' AND comite_tipo='$tipo'  ","");
            $this->_view->existe = $existe;
            $afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();
            $afiliacionesGrupofamiliarModel = new Administracion_Model_DbTable_Afiliaciongrupofamiliar();
            $ciudadModel = new Administracion_Model_DbTable_Ciudad();
            $this->_view->ciudades = $ciudadModel->getList(""," nombre ASC ");
            $this->_view->afiliacion=$afiliacionesModel->getList("id='$id'","")[0];
            $this->_view->afiliacionGf=$afiliacionesGrupofamiliarModel->getList("afiliacion='$id'","");
    
        }else{
            header('location: /page/afiliacion/');
        }
    }
    public function guardarAction(){
        $id = $this->_getSanitizedParam("id");
        $f=$this->_getSanitizedParam("f");
        $aprobacion = $this->_getSanitizedParam("aprobacion");
        $observacion = $this->_getSanitizedParam("observacion");
        $fecha = $this->_getSanitizedParam("fecha");
        $usuario = $this->_getSanitizedParam("usuario");
        $firma = $this->_getSanitizedParam("firma");
        $font = $this->_getSanitizedParam("font");
        $numero_consulta = $this->_getSanitizedParam("numero_consulta");
        $codigo_asociado = $this->_getSanitizedParam("codigo_asociado");
        $tipo = 1;
        $comiteModel = new Administracion_Model_DbTable_Comiteafiliacion();
    
        $data['id_afiliacion'] = $id;
        $data['id_firma	'] = $f;
        $data['comite_aprobacion'] = $aprobacion;
        $data['comite_observacion'] = $observacion;
        $data['comite_user_id'] = $usuario;
        $data['comite_fecha'] = $fecha;
        $data['comite_tipo'] = $tipo;
        $data['comite_firma'] = $firma;
        $data['font'] = $font;
        $data['numero_consulta'] = $numero_consulta;
        $data['codigo_asociado'] = $codigo_asociado;
        if($id!=""){
        $comiteModel->insert($data);
        }
        
        $tipo = 2;
        $data['id_afiliacion'] = $id;
        $data['id_firma	'] = $f;
        $data['comite_aprobacion'] = $aprobacion;
        $data['comite_observacion'] = $observacion;
        $data['comite_user_id'] = $usuario;
        $data['comite_fecha'] = $fecha;
        $data['comite_tipo'] = $tipo;
        $data['comite_firma'] = $firma;
        $data['font'] = $font;
        $data['numero_consulta'] = $numero_consulta;
        $data['codigo_asociado'] = $codigo_asociado;
        if($id!=""){
            $comiteModel->insert($data);
        }
        
        //$firmaModel = new Administracion_Model_DbTable_Firmas();
        //$firma=$firmaModel->getById($firma);
        
        $afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();
        $afiliacionesModel->editField($id,"validacion",'2');
        
        $this->enviaraoficial($id);
        $this->notificaraprobador($id,$data);
            
        header('location: /page/general/guardado');
    
    }

    function enviaraoficial($id)
	{

		$firmaModel = new Administracion_Model_DbTable_Firmas();
		$firmas = $firmaModel->getList("afiliacion='$id'","id DESC")[0];
        $userModel = new Administracion_Model_DbTable_Usuario();


		$this->_view->id = $id;
		$this->_view->numero = $numero = str_pad($id, 6, "0", STR_PAD_LEFT);        

		$aprobadores = $userModel->getById("650");

        $email = $aprobadores->user_email;
        $user_id = $aprobadores->user_id;
        $codificado = base64_encode($user_id);
        $codificado = str_replace("=", "_", $codificado);

        $hash = md5("omega" . $id);

        $enlace = "https://fesdis.com.co/page/general3/index?id=" . $id . "&e=" . $hash . "&f=" . $firmas->afiliacion  . "&i=" . $codificado;
        $asunto = "Solicitud aprobación de la afiliación No. WEB".$numero;
        $content = 'Apreciado Colaborador, la solicitud de afiliación No. WEB'.$numero.' requiere de su validación:<br> Por favor ingrese al siguiente enlace y valide su solicitud<br>';
        $enlace_completo = $enlace;

        $dataAf = new stdClass();
        $dataAf->enlace = $enlace;
        $dataAf->asunto = $asunto;
        $dataAf->content = $content;
        $dataAf->enlace_completo = $enlace_completo;
        $dataAf->correo = $email;

        $sendingemail = new Core_Model_Sendingemail($this->_view);
        $sendingemail->notificaAfiliacion($dataAf);

        $afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();
        $afiliacionesModel->editField($id,"enviado_oficial",1);

    }

    public function notificaraprobador($id,$data){

        $validacion1 = "";
        $validacion = $data['comite_aprobacion'];

        if($validacion=="1"){
            $validacion1="Revisado";
        }

        $observacion = "-";
        if($data['comite_observacion']!=""){
            $observacion = $data['comite_observacion'];
        }
    
        $afiliacionModel = new Administracion_Model_DbTable_Afiliacion();
        $numero = str_pad($id,6,"0",STR_PAD_LEFT);
        $afiliacion = $afiliacionModel->getById($id);

        $usuarioModel = new Administracion_Model_DbTable_Usuario();
        $aprobador = $usuarioModel->getById($data['comite_user_id']);
    
        $correo1 = $aprobador->user_email;

        $enlace = "";
        $asunto = "Confirmación de la afiliación No. WEB".$numero;
        $content = 'Estimado usuario, usted dio su opinión respecto a la solicitud de afiliación No. <b>WEB'.$numero.'</b>';
        $info_valida = '
        Validación: <b>'.$validacion1.'</b><br>
        Observación: <b>'.$observacion.'</b><br>
        Fecha: <b>'.$data['comite_fecha'].'</b><br>
        </p>';
        $enlace_completo = "";

        $dataAf = new stdClass();
        $dataAf->enlace = $enlace;
        $dataAf->asunto = $asunto;
        $dataAf->content = $content;
        $dataAf->enlace_completo = $enlace_completo;
        $dataAf->correo = $correo1;
        $dataAf->info_valida = $info_valida;

        $sendingemail = new Core_Model_Sendingemail($this->_view);
        $sendingemail->notificaAfiliacion($dataAf);

    }
    
    public function guardadoAction(){
        $header = $this->_view->getRoutPHP('modules/page/Views/partials/botonera2.php');
        $this->getLayout()->setData("header",$header);
    }
}

?>