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
    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); overflow: hidden;">

        <!-- ENCABEZADO -->
        <div style="background-color: #0d3a58; color: #ffffff; padding: 16px; display: flex; align-items: center;">
            <h4 style="margin: 0; font-size: 20px;">Notificaciones Boletería FESDIS</h4>
        </div>

        <!-- CONTENIDO -->
        <div style="padding: 24px; padding-top: 10px;">

            <p style="font-size: 16px; margin-bottom: 14px; color: #0d3a58;">Cordial Saludo,</p>

            <div style="background-color: #0d3a58; padding: 16px; border-radius: 8px;">

                <p style="margin: 0; font-size: 15px; color: white; font-weight: 400;">
                    <?= $this->contenido ?>

                    <?php if ($this->observaciones) { ?>
                        <br><b>OBSERVACIONES:</b> <?= $this->observaciones ?>
                    <?php } ?>
                </p>

                <!-- ENLACES URL -->
                <?php if ($this->enlacesUrl) { ?>
                    <div style="margin-top: 14px;">
                        <?php foreach ($this->enlacesUrl as $url) { ?>
                            <a href="<?= $url ?>" target="_blank"
                                style="display: block; margin-bottom: 6px; background: #77bc23; color: #0d3a58;
                                       padding: 8px 10px; border-radius: 5px; text-decoration: none; font-size: 14px;">
                                <i class="bi bi-link-45deg"></i> Abrir enlace de boleteria
                            </a>
                        <?php } ?>
                    </div>
                <?php } ?>

            </div>

        </div>

    </div>
</body>
</html>
