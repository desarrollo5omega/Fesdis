<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.8.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        * {
            font-family: 'Roboto';
        }
    </style>
</head>
<?php 
    if ($this->tipo == "Boletería") {
        $tipo = "Boletería";
    } else {
        $tipo = "Afiliación";
    }
?>
<body style="font-family: Arial, sans-serif; background-color: #f0f4f8; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); overflow: hidden;">
        <div style="background-color: #0d3a58; color: #ffffff; padding: 16px; display: flex; align-items: center;">
            <h4 style="margin: 0; font-size: 20px;">Notificación Solicitud de <b><?=  $this->auxiliosolicitar ?></b>, FESDIS</h4>
        </div>
        <div style="padding: 24px;padding-top: 10px">
            <p style="font-size: 16px; margin-bottom: 14px;color: #0d3a58;">Cordial Saludo,</p>
            <div style="background-color: #0d3a58; padding: 16px; border-radius: 8px; display: flex; align-items: center;">
                <div style="flex-grow: 1;">
                    <p style="margin: 0; font-size: 15px; color: white;font-weight: 400;">
                        <span style="color: white;">Se ha realizado una solicitud de <b><?=  $this->auxiliosolicitar ?></b></span>
                    </p>
                </div>
            </div>
            <div style="margin-top: 10px;">
                <p style="margin: 0; font-size: 16px;">
                    <span style="color: #0d3a58;"> Nombres y Apellidos: </span> <strong> <?php echo $this->aux_nombres; ?></strong>
                </p>
                <p style="margin: 0; font-size: 16px;">
                    <span style="color: #0d3a58;"> Identificación: </span> <strong> <?php echo $this->aux_identificacion; ?></strong>
                </p>
                <p style="margin: 0; font-size: 16px;">
                    <span style="color: #0d3a58;"> Celular: </span> <strong> <?php echo $this->aux_celular; ?></strong>
                </p>
                <p style="margin: 0; font-size: 16px;">
                    <span style="color: #0d3a58;"> Correo Electrónico: </span> <strong> <?php echo $this->aux_correoelectronico; ?></strong>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
