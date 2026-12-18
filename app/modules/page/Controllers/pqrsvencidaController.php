<?php

class Page_pqrsvencidaController extends Page_mainController
{
    public function vencidaAction()
    {
        $this->setLayout('blanco');

        $pqrs = new Administracion_Model_DbTable_Pqrs();
        $seguimientoModel = new Administracion_Model_DbTable_Pqrsseguimiento();

        $f1 = "1=1";
        $fechaLimite = date('Y-m-d');

        $f1 .= " AND pqr_fecha <= '$fechaLimite'";
        $listado = $pqrs->getList("$f1", "pqr_fecha ASC");

        // Colores para cada rango
        $colores = array(
            '0-5' => "#d1e7dd",
            '6-10' => "#cff4fc",
            '11-15' => "#fff3cd",
            'más de 15' => "#f8d7da"
        );

        // Inicializar conteos por rango de días
        $conteoRangos = array(
            '0-5' => 0,
            '6-10' => 0,
            '11-15' => 0,
            'más de 15' => 0
        );

        foreach ($listado as $key => $value) {
            $pqr_id = $value->pqr_id;
            $ultimo = $seguimientoModel->getList(" sequimiento_pqr_id='$pqr_id' AND seguimiento_enviar='1' ","");

            
            if(!$ultimo){
                $hoy = date("Y-m-d");
                $pqr_fecha = substr($value->pqr_fecha,0,10);
                $datetime1 = new DateTime(''.$pqr_fecha);
                $datetime2 = new DateTime(''.$hoy);
                $interval = $datetime1->diff($datetime2);
                $dias =  $interval->format('%a');
                
                $value->dias = $dias;
                // Contar solicitudes por rango de días
                if ($dias >= 0 && $dias <= 5) {
                    $conteoRangos['0-5']++;
                } elseif ($dias >= 6 && $dias <= 10) {
                    $conteoRangos['6-10']++;
                } elseif ($dias >= 11 && $dias < 15) {
                    $conteoRangos['11-15']++;
                } else {
                    $conteoRangos['más de 15']++;
                }               
                
            }
        }

        // Crear el arreglo de salida con el total de cada rango de días y color asociado
        $resultado = array();
        foreach ($conteoRangos as $rango => $total) {
            $resultado[] = array(
                'rango' => $rango,
                'total' => $total,
                'color' => $colores[$rango]
            );
        }

        // Verificar si todos los conteos son cero
        $enviarCorreo = false;
        foreach ($conteoRangos as $total) {
            if ($total > 0) {
                $enviarCorreo = true;
                break;
            }
        }

        // Enviar correo solo si hay al menos un total mayor a cero
        if ($enviarCorreo) {

            $dataAf = new stdClass();
            $dataAf->asunto = "Notificaciones PQRSF vencidas y sin respuesta";
            
            $dataAf->contenido2 = "<table border='1' style='border-collapse: collapse; width: 100%;'>";
            $dataAf->contenido2 .= "<tr><th>Rango de Días</th><th>Total</th></tr>";

            foreach ($resultado as $rango) {
                $dataAf->contenido2 .= "<tr>";
                $dataAf->contenido2 .= "<td style='background-color: {$rango['color']};'>{$rango['rango']}</td>";
                $dataAf->contenido2 .= "<td style='background-color: {$rango['color']};'>{$rango['total']}</td>";
                $dataAf->contenido2 .= "</tr>";
            }

            $dataAf->contenido2 .= "</table>";
            
            $dataAf->contenido1 = "<span>A continuación, encontrarás un resumen de las PQRSF que presentan demora en su respuesta:</span><br>";
            $dataAf->contenido1 .= "<span>Este informe detalla las PQRSF según el rango de días de retraso y el color asociado que indica la urgencia de cada caso.</span><br>";
            $dataAf->contenido1 .= "<span>Por favor, ingresa al siguiente link y revisa los detalles y toma las acciones necesarias para gestionar las PQRSF pendientes.</span>";

            $dataAf->enlace = "https://fesdis.com.co/administracion/pqrsreportes/dashboard";

            $sendingemail = new Core_Model_Sendingemail($this->_view);
            $sendingemail->notificaDemora($dataAf);
        }
        
    }
}
