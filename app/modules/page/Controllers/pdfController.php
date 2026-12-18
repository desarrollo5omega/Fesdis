<?php

use Dompdf\Dompdf;

class Page_pdfController extends Page_mainController
{
    public $botonpanel = 34;

    public function generar2Action() {
        
        $this->setLayout('blanco');
        ini_set("memory_limit", -1);
        ini_set("display_errors", 1);
        ini_set("display_startup_errors", 1);
        error_reporting(E_ALL);


        $url = $this->_getSanitizedParam("url");
        $id = $this->_getSanitizedParam("id");
        
        $host = "http://localhost:8043";

        $linea = $host.$url."?id=".$id;
        // $contenido = $this->curl($linea);

        $contenido = file_get_contents("https://omegapruebas.omegasolucionesweb.com/page/ahorro/vista/&id=12");
        $contenido = html_entity_decode($contenido);

        $html = $contenido;
         
        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT,"letter", true, 'ISO-8859-1', false);
        
        $pdf->SetTitle('Solicitud de Ahorros');

        $pdf->setFontSubsetting(false);
        
    
        $pdf->AddFont('Questrial-Regular', '', URL_FONTS_TCPDF . 'Questrial-Regular.php');

        $pdf->SetFont('Questrial-Regular', '', 9, '', true);

        $pdf->setHeaderFont(array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));

        $pdf->setPrintHeader(false);

        $pdf->setPrintFooter(false);

        // set default monospaced font

        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
        
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
        
        $pdf->AddPage('P');
        
        // Establecer el margen inferior a cero
        $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
        $pdf->SetAutoPageBreak(TRUE, 0);
        
        // Eliminar los márgenes
        $pdf->SetMargins(0, 0, 0, true);
        
        $pdf->writeHTMLCell(0, 0, '', '', $html, 0, 1, 0, true, '', true);
        
        ob_end_clean();
        $nombreDoc = 'Ahorros.pdf';
        $pdf->Output($nombreDoc, 'I');

        // $pdf->Output(IMAGE_PATH_TCPDF.$nombreDoc, 'F');
    }


}