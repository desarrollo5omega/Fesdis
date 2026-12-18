<?php require_once('../Connections/conexion_BBVA.php'); ?>
<?php
// Load the tNG classes
require_once('../includes/tng/tNG.inc.php');

// Make unified connection variable
$conn_conexion_BBVA = new KT_connection($conexion_BBVA, $database_conexion_BBVA);
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin t&iacute;tulo</title>
<link href="css/administracion.css" rel="stylesheet" type="text/css" />
</head>

<body>
<div>
  <table width="600" border="0" cellspacing="5" cellpadding="0">
    <tr>
      <td colspan="2"><div align="center">
      <img src="imagenes/logo-interna.png" width="161" height="201" /><div class="textosOlvidologin" style="font-size:20px;"> ¡Hola <?php echo $_SESSION['kt_login_user']; ?>!</div>
      <div class="descripcionazul"> Omega Web Systems te da la bienvenida <br />
        al administrador de contenidos de tú página web</div>
      </div>
      <td width="200" valign="bottom"><div align="center" class="textoslogin" style="color:#9EBD38;"><img src="imagenes/boton-04.png" width="149" height="149" /><br />
Descarga aquí <br />
el manual de uso <br />
de tu administrador</div></td>
    </tr>
    <tr>
      <td class="textoslogin">&nbsp;</td>
      <td class="textoslogin">&nbsp;</td>
      <td class="textoslogin">&nbsp;</td>
    </tr>
    <?php
//Show If User Is Logged In (region1)
$isLoggedIn = new tNG_UserLoggedIn($conn_conexion_BBVA);
//Grand Levels: Level
$isLoggedIn->addLevel("0");
if ($isLoggedIn->Execute()) {
?>
      <tr>
        <td class="textoslogin"><div align="center"><a href="pp.php?mod=listarContenido" class="textoslogin"><img src="imagenes/boton-01.png" width="148" height="149" border="0" /><br />
          Administrar<br />
        Contenidos</a></div></td>
        <td class="textoslogin"><div align="center"><a href="pp.php?mod=listarPublicidad"><img src="imagenes/boton-02.png" width="148" height="149" border="0" /><br />
          <span class="textoslogin">Administrar<br />
        Publicidad</span></a></div></td>
        <td class="textoslogin"><div align="center"><a href="pp.php?mod=listarUsuario"><img src="imagenes/boton-03.png" width="148" height="149" border="0" /><br />
          <span class="textoslogin">Administrar<br />
        Usuarios</span></a></div></td>
      </tr>
      <?php
}
//End Show If User Is Logged In (region1)
?>
  </table>
</div>
</body>
</html>
