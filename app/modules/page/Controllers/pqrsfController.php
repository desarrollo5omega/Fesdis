<?php


class Oficina_pqrsController extends Oficina_mainController
{


    public function indexAction(){
        $this->_view->list_pqr_tipo = $this->getPqrtipo();
        $this->_view->list_pqr_tipo2 = $this->getPqrtipo2();
    }    
 
    public function consultaAction(){
		
		$title = "Consultar Solicitud PQRSF";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;

        $this->_view->list_pqr_tipo = $this->getPqrtipo();
        $this->_view->list_pqr_tipo2 = $this->getPqrtipo2();
        $this->_view->list_pqr_tipo = $this->getPqrtipo();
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
                $value->ultimo = $seguimientoModel->getList(" sequimiento_pqr_id='$pqr_id' AND seguimiento_enviar='1' "," seguimiento_id DESC");
            }
        }
        
        $this->_view->solicitudes = $solicitudes;
        $this->_view->documento = $documento;
        $this->_view->consecutivo = $consecutivo;
        
    } 

    public function registroAction(){

        $title = "Radicar PQRSF";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;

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
		
		//$this->notificarPQR($id);
		header('Location: /oficina/solicitudauxilios/resultado?res=1&tp=3&id='.$id);
    }     
    
    public function notificarPQR($id){
        
        $pqrsModel = new Administracion_Model_DbTable_Pqrs();
        $pqrs = $pqrsModel->getById($id);
        
        $list_pqr_tipo = $this->getPqrtipo();
        $tipo = $list_pqr_tipo[$pqrs->pqr_tipo];

		$asunto = "Sistema PQRSF Fesdis [".$tipo."] #".$pqrs->pqr_id;
		$asunto = html_entity_decode($asunto);
		
		$content = new stdClass();
		$content->documento = $pqrs->pqr_documento;
		$content->nombre = $pqrs->pqr_nombre;
		$content->dependencia = $pqrs->pqr_dependencia;
		$content->correo = $pqrs->pqr_correo;
		$content->telefono = $pqrs->pqr_telefono;
		$content->fecha = $pqrs->pqr_fecha;
		$content->tipo = $tipo;
		$content->tipo_solicitud = $pqrs->pqr_tipo;
		$content->consecutivo = $pqrs->pqr_id;
		$content->mensaje = $pqrs->pqr_mensaje;
		$content->adjunto1 = $pqrs->pqr_adjunto;
        $content->asunto = $asunto;       
        
        $copias = array();

		$tipoModel = new Administracion_Model_DbTable_Pqrstipo();
		$tipo_list = $tipoModel->getById($pqrs->pqr_tipo);
		$destinatarios = explode(",",$tipo_list->tipo_destinatarios);
		
		foreach($destinatarios as $key => $value){
		    $value = trim($value);
		    if($value!=""){
				$copias[] = $value;
		    }
		}

		$content->copias = $copias;
		
		$sendingemail = new Core_Model_Sendingemail($this->_view);
		$sendingemail->notificaCrearPQR($content);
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
	    $lista = $modelo->getList(""," user_user ASC ");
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