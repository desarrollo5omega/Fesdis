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
<body style="font-family: Arial, sans-serif; background-color: #f0f4f8; padding: 20px;">
    <div style="max-width: 750px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); overflow: hidden;">
        <div style="background-color: #0d3a58; color: #ffffff; padding: 16px; display: flex; align-items: center;">
            <h4 style="margin: 0; font-size: 20px;"><?= $this->asunto ?></h4>
        </div>
        <div style="padding: 24px;padding-top: 10px">
            <p style="font-size: 16px; margin-bottom: 14px;color: #0d3a58;">Cordial Saludo,</p>
            <div style="background-color: #0d3a58; padding: 16px; border-radius: 8px; display: flex; align-items: center;">
                <div style="flex-grow: 1;">
                    <p style="margin: 0; font-size: 15px; color: white;font-weight: 400;">
                        <span style="color: white;">Se ha realizado un seguimiento a la solicitud <b><?= $this->id_seguimiento ?></b></span>
                    </p>
                </div>
            </div>
            <div style="margin-top: 10px;">
                <table style="width: 100%">
                    <tr>
                        <td style="width: 25%"><span style="color: #0d3a58;">Documento</span></td>
                        <td style="width: 25%"><?= $this->documento ?></td>
                        <td style="width: 25%"><span style="color: #0d3a58;">Nombre</span></td>
                        <td style="width: 25%"><?= $this->nombre ?></td>
                    </tr>
                    <tr>
                        <td style="width: 25%"><span style="color: #0d3a58;">Dependencia</span></td>
                        <td style="width: 25%"><?= $this->dependencia ?></td>
                        <td style="width: 25%"><span style="color: #0d3a58;">Correo</span></td>
                        <td style="width: 25%"><?= $this->correo ?></td>
                    </tr>
                    <tr>
                        <td style="width: 25%"><span style="color: #0d3a58;">Celular</span></td>
                        <td style="width: 25%"><?= $this->telefono ?></td>
                        <td style="width: 25%"><span style="color: #0d3a58;">Fecha solicitud</span></td>
                        <td style="width: 25%"><?= $this->fecha ?></td>
                    </tr>
                    <tr>
                        <td style="width: 25%"><span style="color: #0d3a58;">Tipo</span></td>
                        <td style="width: 25%"><?= $this->tipo ?></td>
                        <td style="width: 25%"><span style="color: #0d3a58;">Consecutivo</span></td>
                        <td style="width: 25%"><?= $this->id ?></td>
                    </tr>
                    <tr>
                        <td style="width: 25%" colspan="4" style="padding-top:10px"><span style="color: #0d3a58;">Mensaje:</span></td>
                    </tr>
                    <tr>
                        <td style="width: 75%" colspan="4"><?= $this->mensaje ?></td>
                    </tr>
                    <tr>
                        <td style="width: 25%"><span style="color: #0d3a58;">Fecha respuesta</span></td>
                        <td style="width: 25%"><?= $this->seguimiento_fecha ?></td>
                        <td style="width: 25%"><span style="color: #0d3a58;">Usuario / Área:</span></td>
                        <td style="width: 25%"><?= $this->usuario ?></td>
                    </tr>
                    <tr>
                        <td style="width: 25%"><span style="color: #0d3a58;">Respuesta</span></td>
                        <td style="width: 75%" colspan="3"><?= $this->respuesta ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
