<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notificación aprobación de Auxilio FESDIS</title>
</head>

<body style="margin:0;padding:20px;background-color:#f0f4f8;font-family:Arial,Helvetica,sans-serif;">

    <table width="100%" border="0" cellspacing="0" cellpadding="0" style="background:#f0f4f8;">
        <tr>
            <td align="center">

                <table width="600" border="0" cellspacing="0" cellpadding="0"
                    style="max-width:600px;background:#ffffff;border-radius:8px;overflow:hidden;">

                    <!-- HEADER -->
                    <tr>
                        <td style="background:#0d3a58;padding:16px;">
                            <h4 style="margin:0;color:#ffffff;font-size:20px;font-weight:bold;">
                                Notificación aprobación de Auxilio FESDIS
                            </h4>
                        </td>
                    </tr>

                    <!-- BODY -->
                    <tr>
                        <td style="padding:24px 24px 10px 24px;">

                            <p style="font-size:16px;color:#0d3a58;margin-top:0;margin-bottom:15px;">
                                Cordial Saludo,
                            </p>

                            <!-- BOX -->
                            <table width="100%" border="0" cellspacing="0" cellpadding="0"
                                style="background:#0d3a58;border-radius:8px;">
                                <tr>
                                    <td style="padding:20px;">

                                        <p style="margin:0;font-size:15px;color:#ffffff;line-height:24px;">
                                            Se ha radicado una solicitud de Auxilio.<br>
                                            Para su revisión por favor copie el siguiente código y haga clic en
                                            <strong>"Ingrese aquí"</strong>.
                                        </p>

                                        <p style="margin:20px 0;text-align:center;font-size:32px;color:#ffffff;font-weight:bold;letter-spacing:3px;">
                                            <?php echo $this->token; ?>
                                        </p>

                                        <!-- BOTÓN COMPATIBLE CON OUTLOOK -->
                                        <table border="0" cellspacing="0" cellpadding="0" align="center">
                                            <tr>
                                                <td align="center"
                                                    bgcolor="#77bc23"
                                                    style="border-radius:5px;">

                                                    <a href="https://fesdis.com.co/page/solicitudauxilios/validar?aux=<?php echo $this->aux_id; ?>&u=<?php echo urlencode($this->user); ?>"
                                                        target="_blank"
                                                        style="
                                                            font-size:15px;
                                                            font-family:Arial,Helvetica,sans-serif;
                                                            color:#ffffff;
                                                            text-decoration:none;
                                                            padding:12px 25px;
                                                            border:1px solid #77bc23;
                                                            display:inline-block;
                                                            font-weight:bold;
                                                        ">
                                                        Ingrese aquí
                                                    </a>

                                                </td>
                                            </tr>
                                        </table>

                                        <p style="margin-top:20px;margin-bottom:0;text-align:center;font-size:13px;color:#d8e4ec;">
                                            Si el botón no funciona, copie y pegue el siguiente enlace en su navegador:
                                        </p>

                                        <p style="margin-top:10px;text-align:center;word-break:break-all;">
                                            <a href="https://fesdis.com.co/page/solicitudauxilios/validar?aux=<?php echo $this->aux_id; ?>&u=<?php echo urlencode($this->user); ?>"
                                                target="_blank"
                                                style="color:#ffffff;font-size:13px;text-decoration:underline;">
                                                https://fesdis.com.co/page/solicitudauxilios/validar?aux=<?php echo $this->aux_id; ?>&u=<?php echo urlencode($this->user); ?>
                                            </a>
                                        </p>

                                    </td>
                                </tr>
                            </table>

                            <!-- DATOS -->
                            <table width="100%" border="0" cellspacing="0" cellpadding="0"
                                style="margin-top:20px;">

                                <tr>
                                    <td style="padding:5px 0;font-size:16px;">
                                        <span style="color:#0d3a58;">Nombres y Apellidos:</span>
                                        <strong>
                                            <?php echo $this->aux_nombres; ?>
                                        </strong>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding:5px 0;font-size:16px;">
                                        <span style="color:#0d3a58;">Identificación:</span>
                                        <strong>
                                            <?php echo $this->aux_identificacion; ?>
                                        </strong>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding:5px 0;font-size:16px;">
                                        <span style="color:#0d3a58;">Celular:</span>
                                        <strong>
                                            <?php echo $this->aux_celular; ?>
                                        </strong>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding:5px 0;font-size:16px;">
                                        <span style="color:#0d3a58;">Correo Electrónico:</span>
                                        <strong>
                                            <?php echo $this->aux_correoelectronico; ?>
                                        </strong>
                                    </td>
                                </tr>

                            </table>

                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>