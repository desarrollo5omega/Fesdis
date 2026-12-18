<?php


class Page_pqrsController extends Page_mainController
{


    public function indexAction(){
        $this->_view->list_pqr_tipo = $this->getPqrtipo();
        $this->_view->list_pqr_tipo2 = $this->getPqrtipo2();
    }    
 
    public function consultaAction(){
        $title = "Consultar Solicitud PQRSF";
        $this->_view->titlesection = $title;

        $this->_view->list_pqr_tipo = $this->getPqrtipo();
        $this->_view->list_pqr_tipo2 = $this->getPqrtipo2();
        $this->_view->list_pqr_estado = $this->getPqrestado();
        $this->_view->list_pqr_quien = $this->getPqrquien();

        $pqrsModel = new Administracion_Model_DbTable_Pqrs();
        $documento = $this->_getSanitizedParam("documento");
        $consecutivo = $this->_getSanitizedParam("consecutivo");
        $solicitudes = array();
        if($documento!="" or $consecutivo!=""){
            $f1=" 1=1 ";
            if($documento!=""){
                $f1.=" AND pqr_documento='$documento' ";
            }
            if($consecutivo!=""){
                $f1.=" AND pqr_id='$consecutivo' ";
            }
            $solicitudes = $pqrsModel->getList(" $f1 "," pqr_fecha DESC ");

            $seguimientoModel = new Administracion_Model_DbTable_Pqrsseguimiento();
            foreach($solicitudes as $value){
                $pqr_id = $value->pqr_id;
                $value->ultimo = $seguimientoModel->getList(" sequimiento_pqr_id='$pqr_id' AND seguimiento_enviar='1' "," seguimiento_id DESC ");
            }
        }

        $this->_view->solicitudes = $solicitudes;
        $this->_view->documento = $documento;
        $this->_view->consecutivo = $consecutivo;
    } 

    public function registroAction(){
        $this->_view->list_pqr_tipo = $this->getPqrtipo();
        $this->_view->list_pqr_tipo2 = $this->getPqrtipo2();
    } 
    
    public function guardarAction(){
		$data = $this->getData();
		
		if($data['pqr_documento']=="" or $data['pqr_nombre']=="" or $data['pqr_telefono']=="" or $data['pqr_correo']==""){
		    exit;
		}

		$hash = $this->_getSanitizedParam("hash");
        $hash2 = md5(date("Y-m-d")."OMEGA");	
        
        if($hash!=$hash2){
            exit;
        }
		
		$uploadDocument =  new Core_Model_Upload_Document();
		if($_FILES['pqr_adjunto']['name'] != ''){
			$data['pqr_adjunto'] = $uploadDocument->upload("pqr_adjunto");
		}
		
		$pqrsModel = new Administracion_Model_DbTable_Pqrs();
		$id = $pqrsModel->insert($data);
		
		$pqrsModel->editField($id,"pqr_dependencia",$data['pqr_dependencia']);
		
		$data['pqr_id']= $id;
		$data['log_log'] = print_r($data,true);
		$data['log_tipo'] = 'CREAR PQRS';
		$logModel = new Administracion_Model_DbTable_Log();
		$logModel->insert($data);
		
		$this->notificar($id);
		
		
		header("Location:/page/pqrs/gracias/?id=".$id);
    }     
    
    public function notificar($id){
        
        $pqrsModel = new Administracion_Model_DbTable_Pqrs();
        $pqrs = $pqrsModel->getById($id);
        
        $list_pqr_tipo = $this->getPqrtipo();
        $tipo = $list_pqr_tipo[$pqrs->pqr_tipo];
        
		$emailModel = new Core_Model_Mail();
		$asunto = "Sistema PQRSF Fesdis [".$tipo."] #".$pqrs->pqr_id;
		$asunto = html_entity_decode($asunto);
		
		$caja_solicitud = " style='background:#EAEAEA;border:2px solid white;border-radius:15px;padding:25px;margin:10px;-webkit-box-shadow: 0px 2px 5px 0px rgba(0,0,0,0.45);-moz-box-shadow: 0px 2px 5px 0px rgba(0,0,0,0.45);box-shadow: 0px 2px 5px 0px rgba(0,0,0,0.45);'; ";
		$titulo_tabla = " style='background:#299BDA;color: #FFFFFF;font-weight:bold;line-height:30px;padding:5px;' ";
		$titulo_tabla2 = " style='background:#FFFFFF;font-weight:bold;line-height:30px;padding:5px;' ";

		
		$content = "<img src='https://fesdis.com.co/corte/cabecera_pqrsf.jpg' />
		<table cellspacing='0' cellpadding='5' width='582' $caja_solicitud >
		    <tr>
		        <td width='30%'><div $titulo_tabla ><b>Documento: </b></div></td>
		        <td><div $titulo_tabla2 >".$pqrs->pqr_documento."</div></td>
		    <tr>
		    <tr>
		        <td><div $titulo_tabla ><b>Nombre: </b></div></td>
		        <td><div $titulo_tabla2 >".$pqrs->pqr_nombre."</td>
		    <tr>
		    <tr>
		        <td><div $titulo_tabla ><b>Dependencia: </b></div></td>
		        <td><div $titulo_tabla2 >".$pqrs->pqr_dependencia."</td>
		    <tr>		    
		    <tr>
		        <td><div $titulo_tabla ><b>Correo: </b></div></td>
		        <td><div $titulo_tabla2 >".$pqrs->pqr_correo."</td>
		    <tr>
		    <tr>
		        <td><div $titulo_tabla ><b>Celular: </b></div></td>
		        <td><div $titulo_tabla2 >".$pqrs->pqr_telefono."</td>
		    <tr>
		    <tr>
		        <td><div $titulo_tabla ><b>Fecha solicitud: </b></div></td>
		        <td><div $titulo_tabla2 >".$pqrs->pqr_fecha."</td>
		    <tr>
		    <tr>
		        <td><div $titulo_tabla ><b>Tipo: </b></div></td>
		        <td><div $titulo_tabla2 >".$tipo."</td>
		    <tr>
		    <tr>
		        <td><div $titulo_tabla ><b>Consecutivo: </b></div></td>
		        <td><div $titulo_tabla2 >".$pqrs->pqr_id."</div></td>
		    <tr>
		    <tr>
		        <td><div $titulo_tabla ><b>Mensaje: </b></div></td>
		        <td><div $titulo_tabla2 >".$pqrs->pqr_mensaje."</div></td>
		    <tr>		    
		</table>";
		
		
		$email = "".$pqrs->pqr_correo;
		$tipoModel = new Administracion_Model_DbTable_Pqrstipo();
		$tipo_list = $tipoModel->getById($pqrs->pqr_tipo);
		$destinatarios = explode(",",$tipo_list->tipo_destinatarios);
	

        //$emailModel->getMail()->setFrom("notificaciones@fesdis.com.co", "Notificaciones FESDIS");
        $emailModel->getMail()->addBCC("soporteomega@omegawebsystems.com");
        $emailModel->getMail()->addBCC("desarrollo2@omegawebsystems.com");
        
		$emailModel->getMail()->addAddress("".$email);
		
		foreach($destinatarios as $key => $value){
		    $value = trim($value);
		    if($value!=""){
		        $emailModel->getMail()->addCC("".$value);
		    }
		}

        if($pqrs->pqr_adjunto!=""){
            $adjunto = $pqrs->pqr_adjunto;
            $emailModel->getMail()->AddAttachment("/home/fesdiscom/public_html/files/".$adjunto, "".$adjunto);
        }

		//$emailModel->getMail()->addStringAttachment(file_get_contents("http://creditos.fedeaa.com:8081/administracion/solicitudes/generarpdfplan/?id=".$id), "Plan_de_pagos_".$id.".pdf");
		//$emailModel->getMail()->AddAttachment("E:/apache24/htdocs/fedeaa_creditos/public/pdfs/Libranza".$id.".pdf", "Libranza".$id.".pdf");

        $emailModel->getMail()->Subject = $asunto;
        $emailModel->getMail()->msgHTML($content);
        $emailModel->getMail()->AltBody = $content;
        $emailModel->sed();
		//echo $emailModel->getMail()->ErrorInfo;	
    }
    
    public function graciasAction(){
        $id = $this->_getSanitizedParam("id");
        $this->_view->id = $id;
    }    
    
	private function getPqrtipo()
	{
	   $modelo = new Administracion_Model_DbTable_Pqrstipo();
	   $lista = $modelo->getList(" tipo_activo='1' "," orden*1 ASC ");
	    
		$array = array();
		foreach($lista as $key => $value){
		    $array[$value->tipo_id] = $value->tipo_nombre;
		}
		
		return $array;
	} 
	
	private function getPqrtipo2()
	{
	   $modelo = new Administracion_Model_DbTable_Pqrstipo();
	   $lista = $modelo->getList(" tipo_activo='1' "," orden*1 ASC ");
	    
		$array = array();
		foreach($lista as $key => $value){
		    $array[$value->tipo_id] = ($value->tipo_descripcion);
		}
		
		return $array;
	} 	
	
	
	private function getData()
	{
		$data = array();
		$data['pqr_documento'] = $this->_getSanitizedParam("pqr_documento");
		$data['pqr_nombre'] = $this->_getSanitizedParam("pqr_nombre");
		$data['pqr_correo'] = $this->_getSanitizedParam("pqr_correo");
		$data['pqr_telefono'] = $this->_getSanitizedParam("pqr_telefono");
		$data['pqr_fecha'] = date("Y-m-d H:i:s");
		$data['pqr_tipo'] = $this->_getSanitizedParam("pqr_tipo");
		$data['pqr_estado'] = 0;
		$data['pqr_quien'] = $this->_getSanitizedParam("pqr_quien");
		$data['pqr_fecha_estado'] = '';
		$data['pqr_mensaje'] = $this->_getSanitizedParamHtml("pqr_mensaje");
		$data['pqr_dependencia'] = $this->_getSanitizedParam("pqr_dependencia");
		$data['pqr_adjunto'] = "";
		return $data;
	}	
	
	private function getPqrquien()
	{
	    $modelo = new Administracion_Model_DbTable_Usuario();
	    $lista = $modelo->getList(" user_level='15' "," user_user ASC ");
		$array = array();
		foreach($lista as $key => $value){
		    $array[$value->user_id] = $value->user_user;
		}
		return $array;
	}	
	
	private function getPqrestado()
	{
		$array = array();
		$array['0'] = 'Radicado';
		$array['1'] = 'En trámite';
		$array['2'] = 'Respondido';
		$array['3'] = 'Cerrado';
		$array['4'] = 'Anulado';
		return $array;
	}	
    
}