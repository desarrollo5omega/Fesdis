<?php 
class Page_gerenciaafiliacionesController extends Page_mainController
{

public function indexAction(){
    $id=$this->_getSanitizedParam("id");
    $firma=$this->_getSanitizedParam("f");
    $hash = md5("omega".$id);
    $hash2=$this->_getSanitizedParam("e");
    $i=$this->_getSanitizedParam("i");
    if($hash==$hash2){
      //$header = $this->_view->getRoutPHP('modules/page/Views/partials/botonera2.php');
      $this->getLayout()->setData("header","");
    $e = str_replace("_","=",$i);
    $user_id = base64_decode($e);
    $userModel = new Administracion_Model_DbTable_Usuario();
    $aprobador = $userModel->getById($user_id);
    $this->_view->aprobador = $aprobador;
    $this->_view->validaciones = array("En estudio","Aprobado","Contabilizado","Anulado","Rechazado","Procesado","Aplazado");
    $tipo=4;
    $comiteModel = new Administracion_Model_DbTable_Comiteafiliacion();
    $existe = $comiteModel->getList(" id_afiliacion='$id' AND comite_tipo='$tipo' ","");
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
    $firma_test = $this->_getSanitizedParam("firma");
    $font = $this->_getSanitizedParam("font");
    $numero_consulta = $this->_getSanitizedParam("numero_consulta");
    $codigo_asociado = $this->_getSanitizedParam("codigo_asociado");
    $tipo = 4;
    $afiliacionModel = new Administracion_Model_DbTable_Afiliacion();
    $comiteModel = new Administracion_Model_DbTable_Comiteafiliacion();
      $firmaModel = new Administracion_Model_DbTable_Firmas();
        $firma=$firmaModel->getList("afiliacion=$id","")[0];
    $data['id_afiliacion'] = $id;
    $data['id_firma	'] = $firma->id;
    $data['comite_aprobacion'] = $aprobacion;
    $data['comite_observacion'] = $observacion;
    $data['comite_user_id'] = $usuario;
    $data['comite_fecha'] = $fecha;
    $data['comite_tipo'] = $tipo;
    $data['comite_firma'] = $firma_test;
    $data['font'] = $font;
    $data['numero_consulta'] = $numero_consulta;
    $data['codigo_asociado'] = $codigo_asociado;
if($id!=""){
    $comiteModel->insert($data);
}
  
   
        $hoy = date("Y-m-d");
         if($aprobacion==1){
        $afiliacionModel->editField($id,"validacion","4");
        $afiliacionModel->editField($id,"fecha_validacion",$hoy);
        $firmaModel->editField($firma->id,"validacion","4");
        $firmaModel->editField($firma->id,"fecha_validacion",$hoy);
        }else if($aprobacion==2){ 
            $afiliacionModel->editField($id,"validacion","5");
            $afiliacionModel->editField($id,"fecha_validacion",$hoy);
            $firmaModel->editField($firma->id,"validacion","5");
            $firmaModel->editField($firma->id,"fecha_validacion",$hoy);
        }
        $this->notificaraprobador($id,$data);
        
        $this->enviaraprobacion($id,$aprobacion,$observacion);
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
        
    header('location: /page/gerenciaafiliaciones/guardado');

}

public function enviaraprobacion($id,$validacion,$observacion){
  $validacion1 = "";
  if($validacion=="1"){
      $validacion1="APROBADA";
  }else{
      $validacion1="RECHAZADA";
  }

  $afiliacionModel = new Administracion_Model_DbTable_Afiliacion();
  $numero = str_pad($id,6,"0",STR_PAD_LEFT);
  $afiliacion = $afiliacionModel->getById($id);

  $emailModel = new Core_Model_Mail();
  $asunto = "Notificación solicitud de afiliación WEB".$numero."";

  $usuarioModel = new Administracion_Model_DbTable_Usuario();
 

  $email = $afiliacion->correo;
  
  $html= '<div style="background:#b0d136;background-color:#b0d136;Margin:0px auto;max-width:600px">
<table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation"
  style="background:#b0d136;background-color: #ffffff;
  width: 100%;
  border-top: 2px solid #b0d136;
  border-left: 2px solid #b0d136;
  border-right: 2px solid #b0d136;">
  <tbody>
    <tr>
      <td
        style="direction:ltr;font-size:0px;padding:20px 0;padding-bottom:5px;padding-left:10px;padding-top:5px;text-align:center;vertical-align:top">

        <div class="m_30761971433926308mj-column-per-33"
          style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%">
          <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top"
            width="100%">
            <tbody>
              <tr>
                <td align="center" class="m_30761971433926308txttocenter"
                  style="font-size:0px;padding:0px;word-break:break-word">
                  <table border="0" cellpadding="0" cellspacing="0" role="presentation"
                    style="border-collapse:collapse;border-spacing:0px">
                    <tbody>
                      <tr>
                        <td style="width:200px"><img height="auto" src="https://www.fesdis.com.co/skins/page/images/corte2/logo.png"
                            style="border:0;display:block;outline:none;text-decoration:none;height:auto;width:100%"
                            width="125" class="CToWUd" data-bit="iit" jslog="138226; u014N:xr6bB; 53:WzAsMl0."></td>
                      </tr>
                    </tbody>
                  </table>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </td>
    </tr>
  </tbody>
</table>
</div>
<div style="background:#00a9ff; background-color:#00a9ff; margin:0px auto;max-width:600px">
<table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation"
  style="background:#00a9ff; background-color:#00a9ff; width:100%">
  <tbody>
    <tr>
      <td style="direction:ltr;font-size:0px;padding:20px 0;text-align:center;vertical-align:top">
        <div class="m_30761971433926308mj-column-per-100"
          style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%">
          <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top"
            width="100%">
            <tbody>
              <tr>
                <td align="center" class="m_30761971433926308nopad"
                  style="font-size:0px;padding:10px 0px;word-break:break-word">
                  <div
                    style="font-family:Roboto,Helvetica,sans-serif;font-size:30px;font-weight:600;line-height:1.2;text-align:center;color:#ffffff">
                    <p>Estimado asociado(a), su solicitud de afiliación No. <b>WEB'.$numero.'</b> fue:</p>
                  </div>
                </td>
              </tr>
              <tr>
                <td align="center" class="m_30761971433926308nopad"
                  style="font-size:0px;padding:10px 0px;word-break:break-word">
                  <div
                    style="font-family:Roboto,Helvetica,sans-serif;font-size:50px;font-weight:700;line-height:1.2;text-align:center;color:#ffffff">
                    <b>'.$validacion1.'</b>
                  </div>
                </td>
              </tr>
              <tr>
                <td align="center" class="m_30761971433926308nopad"
                  style="font-size:0px;padding:10px 0px;word-break:break-word">
                  <div
                    style="font-family:Roboto,Helvetica,sans-serif;font-size:15px;font-weight:700;line-height:1.2;text-align:center;color:#ffffff">
                    Observación: <b>'.$observacion.'</b>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </td>
    </tr>
  </tbody>
</table>
</div>';
  $content = $html;

  $emailModel->getMail()->setFrom("notificaciones@fesdis.com.co", "Notificaciones FESDIS");
  $emailModel->getMail()->addBCC("soporteomega@omegawebsystems.com");
  $emailModel->getMail()->addAddress("".$email);
  //$emailModel->getMail()->addAddress("".$correo1);

  $emailModel->getMail()->Subject = $asunto;
  $emailModel->getMail()->msgHTML($content);
  $emailModel->getMail()->AltBody = $content;
  $emailModel->sed();

}
  public function notificaraprobador($id,$data){

      $validacion1 = "";
      $validacion = $data['comite_aprobacion'];
      if($validacion=="1"){
        $validacion1="Aprobado";
      }
      if($validacion=="2"){
        $validacion1="Rechazado";
      }

      $observacion = "-";
      if($data['comite_observacion']!=""){
        $observacion=$data['comite_observacion'];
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

}

?>