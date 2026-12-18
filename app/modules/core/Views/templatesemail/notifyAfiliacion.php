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
<body style="font-family: Arial, sans-serif; background-color: #f0f4f8; padding: 20px; margin: 0;">
    <table align="center" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width: 600px; background-color: #ffffff; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
        <tr>
            <td style="background-color: #0d3a58; color: #ffffff; padding: 16px; text-align: center;">
                <h4 style="margin: 0; font-size: 20px;">Notificaciones <?= $tipo ?> FESDIS</h4>
            </td>
        </tr>
        <tr>
            <td style="padding: 24px; padding-top: 10px;">
                <p style="font-size: 16px; margin-bottom: 14px; color: #0d3a58;">Cordial Saludo,</p>
                <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #0d3a58; padding: 16px; border-radius: 8px;">
                    <tr>
                        <td style="color: #ffffff; font-size: 15px; font-weight: 400; text-align: center;">
                            <p style="margin: 0;">
                                <span><?= $this->contenido ?></span>
                            </p>
                            <?php if ($this->enlace_completo) { ?>
                                <p style="margin: 0; font-size: 16px; color: white;">
                                    <a href="<?= $this->enlace_completo; ?>" target="_blank" style="display: inline-block; padding: 0.375rem 0.75rem; font-size: 0.875rem; font-weight: 400; line-height: 1.5; text-align: center; text-decoration: none; white-space: nowrap; vertical-align: middle; cursor: pointer; border: 1px solid transparent; border-radius: 0.25rem; color: #fff; background-color: #77bc23; border-color: #77bc23;">Ingrese aquí</a>
                                </p>
                            <?php } ?>
                        </td>
                    </tr>
                </table>
                <?php if ($this->info_valida) { ?>
                    <div style="margin-top: 20px;">
                        <?= $this->info_valida ?>
                    </div>
                <?php } ?>
            </td>
        </tr>
    </table>
</body>

</html>
