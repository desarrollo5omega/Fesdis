<?php require_once('../../Connections/conexion_BBVA.php'); ?>
<?php
// Load the tNG classes
require_once('../../includes/tng/tNG.inc.php');

// Make unified connection variable
$conn_conexion_BBVA = new KT_connection($conexion_BBVA, $database_conexion_BBVA);

//Start Restrict Access To Page
$restrict = new tNG_RestrictAccess($conn_conexion_BBVA, "../../");
//Grand Levels: Level
$restrict->addLevel("0");
$restrict->Execute();
//End Restrict Access To Page
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Reportes</title>
<link href="../estilosSWBBVA.css" rel="stylesheet" type="text/css" />
<style type="text/css">
<!--
body {
	background-color: #0074BD;
}
-->
</style></head>

<body> 
<p><a href="planchas.php?excel=0" target="_blank" class="junta_boton">Registros Planchas Junta Directiva</a> <a href="planchas.php?excel=1" target="_blank" class="junta_boton">EXCEL</a></p>
<p><a href="comites.php?tipo=2&amp;excel=0" target="_blank" class="junta_boton">Registros Comite control social</a> <a href="comites.php?tipo=2&amp;excel=1" target="_blank" class="junta_boton">EXCEL</a></p>
<p><a href="comites.php?tipo=3&amp;excel=0" target="_blank" class="junta_boton">Registros Comite de apelaciones</a> <a href="comites.php?tipo=3&amp;excel=1" target="_blank" class="junta_boton">EXCEL</a></p>
<p><a href="revisoria.php?excel=0" target="_blank" class="junta_boton">Registros Revisoría Fiscal</a> <a href="revisoria.php?excel=1" target="_blank" class="junta_boton">EXCEL</a></p>
</body>

</html>
