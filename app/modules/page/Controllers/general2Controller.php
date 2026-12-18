<?php 
class Page_general2Controller extends Page_mainController
{

public function indexAction(){
    $id=$this->_getSanitizedParam("id");
    $firma=$this->_getSanitizedParam("f");
    $hash = md5("omega".$id);
    $hash2=$this->_getSanitizedParam("e");
    $i=$this->_getSanitizedParam("i");
    if($hash==$hash2){
        $header = $this->_view->getRoutPHP('modules/page/Views/partials/botonera2.php');
    $this->getLayout()->setData("header",$header);
    $e = str_replace("_","=",$i);
    $user_id = base64_decode($e);
    $userModel = new Administracion_Model_DbTable_Usuario();
    $aprobador = $userModel->getById($user_id);
    $this->_view->aprobador = $aprobador;
    $this->_view->validaciones = array("En estudio","Aprobado","Contabilizado","Anulado","Rechazado","Procesado","Aplazado");
    $tipo=2;
    $comiteModel = new Administracion_Model_DbTable_Comiteafiliacion();
    $existe = $comiteModel->getList(" id_afiliacion='$id' AND comite_user_id='$user_id' AND comite_tipo='$tipo' AND (comite_aprobacion='1' OR comite_aprobacion='4') ","");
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
public function guardadoAction(){
    $header = $this->_view->getRoutPHP('modules/page/Views/partials/botonera2.php');
    $this->getLayout()->setData("header",$header);

}
public function guardarAction(){
    $id = $this->_getSanitizedParam("id");
    $firma=$this->_getSanitizedParam("f");
    $aprobacion = $this->_getSanitizedParam("aprobacion");
    $observacion = $this->_getSanitizedParam("observacion");
    $fecha = $this->_getSanitizedParam("fecha");
    $usuario = $this->_getSanitizedParam("usuario");
    $firma = $this->_getSanitizedParam("firma");
    $font = $this->_getSanitizedParam("font");
    $numero_consulta = $this->_getSanitizedParam("numero_consulta");
    $codigo_asociado = $this->_getSanitizedParam("codigo_asociado");
    $tipo = 2;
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
        $firmaModel = new Administracion_Model_DbTable_Firmas();
        $firma=$firmaModel->getById($firma);
        $comiteModel = new Administracion_Model_DbTable_Comite();
        $this->notificaraprobador($id,$data);
    /*$aprobado = count($comiteModel->getList(" comite_solicitud_id='$id' AND comite_aprobacion='1' AND comite_tipo='$tipo' ",""));
    $rechazado = count($comiteModel->getList(" comite_solicitud_id='$id' AND comite_aprobacion='2' AND comite_tipo='$tipo' ",""));
    $aplazado = count($comiteModel->getList(" comite_solicitud_id='$id' AND comite_aprobacion='3' AND comite_tipo='$tipo' ",""));
    $afiliacionModel = new Administracion_Model_DbTable_Afiliacion;
    $hoy = date("Y-m-d");
    $this->notificaraprobador($id,$data);
    if($aprobado>=3){
        $afiliacionModel->editField($id,"validacion","1");
        $afiliacionModel->editField($id,"fecha_validacion",$hoy);
        $this->enviaraprobacion($id,"1",$observacion);
    }
    if($rechazado>=3){
        $afiliacionModel->editField($id,"validacion","4");
        $afiliacionModel->editField($id,"fecha_validacion",$hoy);
        $this->enviaraprobacion($id,"2",$observacion);
    }
    */
        
    header('location: /page/general2/guardado');

}
public function notificaraprobador($id,$data){
    $validacion1 = "";
    $validacion = $data['comite_aprobacion'];
    if($validacion=="1"){
        $validacion1="Revisado";
    }

    $afiliacionModel = new Administracion_Model_DbTable_Afiliacion();
    $numero = str_pad($id,6,"0",STR_PAD_LEFT);
    $afiliacion = $afiliacionModel->getById($id);

    $emailModel = new Core_Model_Mail();
    $asunto = "Confirmación solicitud de afiliación WEB".$numero."";

    $usuarioModel = new Administracion_Model_DbTable_Usuario();
    $aprobador = $usuarioModel->getById($data['comite_user_id']);

    $correo1 = $aprobador->user_email;
    $observacion = "-";
    if($data['comite_observacion']!=""){
        $observacion=$data['comite_observacion'];
    }

    $content = '
    <p>Estimado usuario, usted dio su opinión respecto a la solicitud de afiliación <b>WEB'.$numero.'</b>,<br>
    Validación: <b>'.$validacion1.'</b><br>
    Observación: <b>'.$observacion.'</b><br>
    Fecha: <b>'.$data['comite_fecha'].'</b><br>
    </p>';

    $emailModel->getMail()->setFrom("notificaciones@fesdis.com.co", "Notificaciones FESDIS");
    $emailModel->getMail()->addBCC("desarrollo5@omegawebsystems.com");
    $emailModel->getMail()->addAddress("".$correo1);

    $emailModel->getMail()->Subject = $asunto;
    $emailModel->getMail()->msgHTML($content);
    $emailModel->getMail()->AltBody = $content;
    $emailModel->sed();

}
}

?>