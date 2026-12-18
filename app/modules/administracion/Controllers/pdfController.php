<?php


class Administracion_pdfController extends Administracion_mainController
{
    public $botonpanel = 36;

    public function generar2Action() {
        
        $this->setLayout('blanco');
        

        $url = $this->_getSanitizedParam("url");
        $id = $this->_getSanitizedParam("id");
        $fuente = $this->_getSanitizedParam("fa");
        $fuenteD = $this->_getSanitizedParam("fd");
        
        $host = "https://fesdis.com.co";
        
        $contenido = file_get_contents($host.$url."?id=".$id."&fa=".$fuente."&fd=".$fuenteD);
        $contenido = html_entity_decode($contenido);

        $html = $contenido;
        
        $ahorros = new Administracion_Model_DbTable_Ahorros();
        $infoAhorros = $ahorros->getById($id);
        
        $firmaAsociado = file_get_contents($host."/page/ahorro/asociado/?id=".$id);
        $firmaAsociado = html_entity_decode($firmaAsociado);
        
        $firmaAprobador = file_get_contents($host."/page/ahorro/aprobador/?id=".$id);
        $firmaAprobador = html_entity_decode($firmaAprobador);
         
        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT,"letter", true, 'UTF-8', false);
        
        $pdf->SetTitle('Solicitud de Ahorros');

        $pdf->setFontSubsetting(false);
        
        $pdf->setHeaderFont(array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));

        $pdf->setPrintHeader(false);

        $pdf->setPrintFooter(false);

        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
        
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
        
        $pdf->AddPage('P');
        
        // Establecer el margen inferior a cero
        $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
        $pdf->SetAutoPageBreak(TRUE, 0);
        
        // Eliminar los márgenes
        $pdf->SetMargins(10, 0, 10, true); 
        $pdf->Image('skins/page/images/fondo.jpg', 0, 0, 210, 300, '', '', '', false, 300, '', false, false, 0);
        
        $pdf->AddFont('questrial_regular', '', URL_FONTS_TCPDF . 'questrial_regular.php');
        $pdf->AddFont('Arizonia-Regular', '', URL_FONTS_TCPDF . 'Arizonia-Regular.php');
        $pdf->AddFont('Great-Vibes', '', URL_FONTS_TCPDF . 'Great-Vibes.php');
        $pdf->AddFont('EuphoriaScript-Regular', '', URL_FONTS_TCPDF . 'EuphoriaScript-Regular.php');
        $pdf->AddFont('HomemadeApple-Regular', '', URL_FONTS_TCPDF . 'HomemadeApple-Regular.php');
        $pdf->AddFont('MissFajardose-Regular', '', URL_FONTS_TCPDF . 'MissFajardose-Regular.php');      


        $pdf->SetFont('questrial_regular', '', 11);
        $pdf->writeHTML($html, true, false, true, false, '');
        
        if ($fuente == 2) {
          $pdf->SetFont('Arizonia-Regular', '', 20, '', true);
          $pdf->writeHTMLCell(0, 0, 23, 179, $firmaAsociado, 0, 1, 0, true, '', true);
        } 
        if ($fuenteD == 2) {
          $pdf->SetFont('Arizonia-Regular', '', 20, '', true);
          $pdf->writeHTMLCell(0, 0, 23, 251, $firmaAprobador, 0, 1, 0, true, '', true);
        }           
        if ($fuente == 3) {
          $pdf->SetFont('Great-Vibes', '', 20, '', true);
          $pdf->writeHTMLCell(0, 0, 23, 179, $firmaAsociado, 0, 1, 0, true, '', true);
        } 
        if ($fuenteD == 3) {
          $pdf->SetFont('Great-Vibes', '', 20, '', true);
          $pdf->writeHTMLCell(0, 0, 23, 251, $firmaAprobador, 0, 1, 0, true, '', true);
        } 
        if ($fuente == 4) {
          $pdf->SetFont('EuphoriaScript-Regular', '', 20, '', true);
          $pdf->writeHTMLCell(0, 0, 23, 179, $firmaAsociado, 0, 1, 0, true, '', true);
        }  
        if ($fuenteD == 4) {
          $pdf->SetFont('EuphoriaScript-Regular', '', 20, '', true);
          $pdf->writeHTMLCell(0, 0, 23, 251, $firmaAprobador, 0, 1, 0, true, '', true);
        }          
        if ($fuente == 5) {
          $pdf->SetFont('HomemadeApple-Regular', '', 20, '', true);
          $pdf->writeHTMLCell(0, 0, 23, 179, $firmaAsociado, 0, 1, 0, true, '', true);
        }
        if ($fuenteD == 5) {
          $pdf->SetFont('HomemadeApple-Regular', '', 20, '', true);
          $pdf->writeHTMLCell(0, 0, 23, 251, $firmaAprobador, 0, 1, 0, true, '', true);
        }          
        if ($fuente == 6) {
          $pdf->SetFont('MissFajardose-Regular', '', 20, '', true);
          $pdf->writeHTMLCell(0, 0, 23, 175, $firmaAsociado, 0, 1, 0, true, '', true);
        } 
        if ($fuenteD == 6) {
          $pdf->SetFont('MissFajardose-Regular', '', 20, '', true);
          $pdf->writeHTMLCell(0, 0, 23, 251, $firmaAprobador, 0, 1, 0, true, '', true);
        }            
        if ($fuente == 0 || $fuente == 1 || $fuente == "") {
          $pdf->SetFont('questrial_regular', '', 20, '', true);
          $pdf->writeHTMLCell(0, 0, 23, 179, $firmaAsociado, 0, 1, 0, true, '', true);
        }
        if ($fuenteD == 0 || $fuenteD == 1 || $fuenteD == "") {
          $pdf->SetFont('questrial_regular', '', 20, '', true);
          $pdf->writeHTMLCell(0, 0, 23, 251, $firmaAprobador, 0, 1, 0, true, '', true);
        }
        
        ob_end_clean();
        $nombreDoc = 'SolicitudAhorros_'.$infoAhorros->ahorros_documento.'.pdf';
        $pdf->Output($nombreDoc, 'I');

        // $pdf->Output(IMAGE_PATH_TCPDF.$nombreDoc, 'F');
        
        //$this->guardarpdfForm($nombreDoc,$id);
    }

    public function guardarpdfForm($archivo,$id)
    {
      
      $documentosModel = new Administracion_Model_DbTable_Ahorrosdoc();

      $documento = $documentosModel->getList(" ahorrosdoc_name = '" . $archivo . "' ")[0];
      
      if (count((array)$documento) == 0) {
      
        $data['ahorrosdoc_ahorro'] = $id;
        $data['ahorrosdoc_name'] = $archivo;
        $data['ahorrosdoc_fecha'] = date("Y-m-d H:i:s");
        
        if ($data['ahorrosdoc_name'] != "") {
          $doc = $documentosModel->insert($data);
        } 
      }
      
      header("Location: /administracion/ahorros/enviarDoc?id=".$id."&doc=".$doc);
      
    }

}