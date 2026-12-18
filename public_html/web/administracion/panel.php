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
<div class="botones">

<img src="imagenes/cms.png" width="140" class="cms2" />
  
    <?php
//Show If User Is Logged In (region5)
$isLoggedIn4 = new tNG_UserLoggedIn($conn_conexion_BBVA);
//Grand Levels: Level
$isLoggedIn4->addLevel("0");
$isLoggedIn4->addLevel("2");
if ($isLoggedIn4->Execute()) {
?>
      <?php
//Show If User Is Logged In (region7)
$isLoggedIn6 = new tNG_UserLoggedIn($conn_conexion_BBVA);
//Grand Levels: Level
$isLoggedIn6->addLevel("0");
if ($isLoggedIn6->Execute()) {
?>
		<div class="botonSolo">
              <table width="100%" border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td width="40"><a href="pp.php?mod=listarCupos"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
                  <td><div align="left"><a class="enlaces" href="pp.php?mod=listarCupos">Cupos Credito</a></div></td>
                </tr>
              </table>
         </div>     
              <?php
}
//End Show If User Is Logged In (region7)
?>
	<div class="botonSolo">
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td width="40"><a href="pp.php?mod=listarTextoCupo"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
            <td><div align="left"><a class="enlaces" href="pp.php?mod=listarTextoCupo">Config Cupos</a></div></td>
          </tr>
        </table>
	</div>	
		<?php
//Show If User Is Logged In (region6)
$isLoggedIn5 = new tNG_UserLoggedIn($conn_conexion_BBVA);
//Grand Levels: Level
$isLoggedIn5->addLevel("0");
if ($isLoggedIn5->Execute()) {
?>
     <div class="botonSolo">
              <table width="100%" border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td width="40"><a href="pp.php?mod=listarCorreos"><img src="imagenes/iconos/icono-09.png" alt="" width="35" height="35" border="0" /></a></td>
                  <td><a class="enlaces" href="pp.php?mod=listarCorreos"></a>
                    <div align="center"><a class="enlaces" href="pp.php?mod=listarCorreos">
                      <div align="left">Correos
                        Contactenos</div>
                    </a></div>
                    <a class="enlaces" href="pp.php?mod=listarCorreos"></a></td>
                </tr>
              </table>
      </div>        
              <?php
}
//End Show If User Is Logged In (region6)
?>

<?php
//Show If User Is Logged In (region10)
$isLoggedIn9 = new tNG_UserLoggedIn($conn_conexion_BBVA);
//Grand Levels: Level
$isLoggedIn9->addLevel("0");
if ($isLoggedIn9->Execute()) {
?>
       <div class="botonSolo">
              <table width="100%" border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td width="40"><a href="pp.php?mod=listarLineas"><img src="imagenes/iconos/icono-04.png" alt="" width="35" height="35" border="0" /></a></td>
                  <td><a class="enlaces" href="pp.php?mod=listarLineas"></a>
                    <div align="center"><a class="enlaces" href="pp.php?mod=listarLineas">
                      <div align="left">L&iacute;neas Cr&eacute;dito</div>
                    </a></div>
                  <a class="enlaces" href="pp.php?mod=listarLineas"></a></td>
                </tr>
              </table>
       </div>       
              <?php
}
//End Show If User Is Logged In (region10)
?>

<?php
//Show If User Is Logged In (region7)
$isLoggedIn1 = new tNG_UserLoggedIn($conn_conexion_BBVA);
//Grand Levels: Level
$isLoggedIn1->addLevel("0");
$isLoggedIn1->addLevel("2");
if ($isLoggedIn1->Execute()) {
?>

     <div class="botonSolo">
            <table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td width="40"><a href="pp.php?mod=listarCategoriaClasificado"><img src="imagenes/iconos/icono-40.png" width="35" height="35" border="0" /></a></td>
                <td><a class="enlaces" href="pp.php?mod=listarCategoriaClasificado"></a>
                  <div align="center"><a class="enlaces" href="pp.php?mod=listarCategoriaClasificado">
                    <div align="left">Categoria clasificados</div>
                  </a></div>
                <a class="enlaces" href="pp.php?mod=listarCategoriaClasificado"></a></td>
              </tr>
            </table>
     </div>       
          <?php
}
//End Show If User Is Logged In (region7)
?>

<?php
//Show If User Is Logged In (region8)
$isLoggedIn7 = new tNG_UserLoggedIn($conn_conexion_BBVA);
//Grand Levels: Level
$isLoggedIn7->addLevel("0");
$isLoggedIn7->addLevel("2");
if ($isLoggedIn7->Execute()) {
?>
     <div class="botonSolo">
            <table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td width="40"><a href="pp.php?mod=listarClasificados"><img src="imagenes/iconos/icono-40.png" width="35" height="35" border="0" /></a></td>
                <td><div align="left"><a class="enlaces" href="pp.php?mod=listarClasificados">Clasificados</a></div></td>
              </tr>
            </table>
            
     </div>       
          <?php
}
//End Show If User Is Logged In (region8)
?>

              <?php
//Show If User Is Logged In (region10)
$isLoggedIn = new tNG_UserLoggedIn($conn_conexion_BBVA);
//Grand Levels: Level
$isLoggedIn->addLevel("0");
if ($isLoggedIn->Execute()) {
?>
      <div class="botonSolo">
      
              <table width="100%" border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td width="40"><a href="pp.php?mod=listarContenido"><img src="imagenes/iconos/icono-43.png" width="35" height="35" border="0" /></a></td>
                  <td><div align="left"><a class="enlaces" href="pp.php?mod=listarContenido">Contenido</a></div></td>
                </tr>
              </table>
              
       </div>       
    
       
        <div class="botonSolo">
      
              <table width="100%" border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td width="40"><a href="pp.php?mod=listarVideos"><img src="imagenes/iconos/icono-43.png" width="35" height="35" border="0" /></a></td>
                  <td><div align="left"><a class="enlaces" href="pp.php?mod=listarVideos">Videos</a></div></td>
                </tr>
              </table>
              
       </div> 
       
       <div class="botonSolo">
      
              <table width="100%" border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td width="40"><a href="pp.php?mod=listarConvenio"><img src="imagenes/iconos/icono-43.png" width="35" height="35" border="0" /></a></td>
                  <td><div align="left"><a class="enlaces" href="pp.php?mod=listarConvenio">Administrar Convenios</a></div></td>
                </tr>
              </table>
              
       </div> 
       
        <div class="botonSolo">
      
              <table width="100%" border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td width="40"><a href="pp.php?mod=listarCategoriaC"><img src="imagenes/iconos/icono-43.png" width="35" height="35" border="0" /></a></td>
                  <td><div align="left"><a class="enlaces" href="pp.php?mod=listarCategoriaC">Administrar Categorias de convenio</a></div></td>
                </tr>
              </table>
              
       </div> 
       
        <div class="botonSolo">
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td width="40"><a href="pp.php?mod=listarAlbum"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
            <td><div align="left"><a class="enlaces" href="pp.php?mod=listarAlbum">Administrar Sedes</a></div></td>
          </tr>
        </table>
        </div>
              <?php
}
//End Show If User Is Logged In (region10)
?>
          
              <?php
//Show If User Is Logged In (region11)
$isLoggedIn10 = new tNG_UserLoggedIn($conn_conexion_BBVA);
//Grand Levels: Level
$isLoggedIn10->addLevel("0");
if ($isLoggedIn10->Execute()) {
?>

		<div class="botonSolo">
              <table width="100%" border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td width="40"><a href="pp.php?mod=listarPublicidad"><img src="imagenes/iconos/10.png" width="35" height="35" border="0" /></a></td>
                  <td><div align="left"><a class="enlaces" href="pp.php?mod=listarPublicidad">Publicidad</a></div></td>
                </tr>
              </table>
        </div>      
              <?php
}
//End Show If User Is Logged In (region11)
?>

   
      
      <?php
}
//End Show If User Is Logged In (region5)
?>      
      
 <?php
//Show If User Is Logged In (region12)
$isLoggedIn11 = new tNG_UserLoggedIn($conn_conexion_BBVA);
//Grand Levels: Level
$isLoggedIn11->addLevel("0");
if ($isLoggedIn11->Execute()) {
?>     
      
      <div class="botonSolo">
      <table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td width="40"><a href="pp.php?mod=listarBanners"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
            <td><div align="left"><a class="enlaces" href="pp.php?mod=listarBanners">Banners</a></div></td>
          </tr>
        </table>
      </div>
      
       <!-- <div class="botonSolo">
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td><a href="pp.php?mod=verConfigWeb"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
              <td><a class="enlaces" href="pp.php?mod=verConfigWeb">Config Banners</a></td>
            </tr>
        </table>
       </div>-->
       
       <div class="botonSolo"> 
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="40"><a href="pp.php?mod=listarUsuarioV"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
              <td><div align="left"><a class="enlaces" href="pp.php?mod=listarUsuarioV">Actualizar Zona</a></div></td>
            </tr>
        </table>
       </div> 
       
       <div class="botonSolo">
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="40"><a href="pp.php?mod=listarEventos"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
              <td><div align="left"><a class="enlaces" href="pp.php?mod=listarEventos">Eventos</a></div></td>
            </tr>
        </table>
        </div>
        
        <div class="botonSolo">
        
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="40"><a href="pp.php?mod=listarInscripciones&amp;asociado=1"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
              <td><div align="left"><a class="enlaces" href="pp.php?mod=listarInscripciones&amp;asociado=1">Inscripciones a eventos</a></div></td>
            </tr>
        </table>
        </div>
        
        <div class="botonSolo">
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="40"><a href="pp.php?mod=listarArchivoAsociados"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
              <td><div align="left"><a class="enlaces" href="pp.php?mod=listarArchivoAsociados">Archivo Asociados eventos</a></div></td>
            </tr>
        </table>
        </div>
        
        <div class="botonSolo">
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="40"><a href="modEventos/control2.php" target="_blank"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
              <td><div align="left"><a class="enlaces" href="modEventos/control2.php" target="_blank">Control de Acceso</a></div></td>
            </tr>
        </table>
        </div>
        
        <div class="botonSolo">
        
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="40"><a href="modEventos/listaIngresos.php" target="_blank"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
              <td><div align="left"><a class="enlaces" href="modEventos/listaIngresos.php" target="_blank">Lista de ingresos a evento</a></div></td>
            </tr>
        </table>
        
        </div>
        
        <div class="botonSolo">
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="40"><a href="pp.php?mod=listarMensajes"><img src="imagenes/iconos/icono-09.png" width="35" height="35" border="0" /></a></td>
              <td><div align="left"><a href="pp.php?mod=listarMensajes" class="enlaces">Mensajes</a></div></td>
            </tr>
          </table>
        </div>


           <div class="botonSolo">
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td width="40"><a href="pp.php?mod=listarUsuario"><img src="imagenes/iconos/icono-08.png" width="35" height="35" border="0" /></a><a href="pp.php?mod=listarUsuario"></a></td>
                <td><div align="left"><a href="pp.php?mod=listarUsuario" class="enlaces">Usuario</a></div></td>
              </tr>
          </table>
          </div>
          

  <?php
}
//End Show If User Is Logged In (region12)
?>      
      
      <?php
//Show If User Is Logged In (region13)
$isLoggedIn12 = new tNG_UserLoggedIn($conn_conexion_BBVA);
//Grand Levels: Level
$isLoggedIn12->addLevel("1");
if ($isLoggedIn12->Execute()) {
?>
        
        <div class="botonSolo">
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td width="40"><a href="pp.php?mod=cotizacion"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
                <td><!--<a class="enlaces" href="pp.php?mod=cotizacion">Cotizar</a> -->
                  <div align="left"><a class="enlaces" href="../cotizador.php" target="_blank">Cotizar</a>                <br />
                </div></td>
          </tr>
          </table>
         </div>
         
           <div class="botonSolo">
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="40"><a href="pp.php?mod=cotizacion"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
              <td><!--<a class="enlaces" href="pp.php?mod=cotizacion">Cotizar</a> -->
                  <div align="left"><a class="enlaces" href="../pasadias.php" target="_blank">Pasadias</a> <br />
              </div></td>
            </tr>
          </table>
          </div>
          
           <div class="botonSolo">
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td width="40"><a href="pp.php?mod=listarCotizaciones"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
                <td><div align="left"><a class="enlaces" href="pp.php?mod=listarCotizaciones">Cotizaciones</a></div></td>
              </tr>
          </table>
          </div>
          
          <div class="botonSolo">
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td width="40"><a href="pp.php?mod=listarConfReservas"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
                <td><div align="left"><a class="enlaces" href="pp.php?mod=listarConfReservas">Config Reservas</a></div></td>
              </tr>
          </table>
          </div>
          
           <div class="botonSolo">
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td width="40"><a href="pp.php?mod=listarPreciosH"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
                <td><div align="left"><a class="enlaces" href="pp.php?mod=listarPreciosH">Precios Alojamiento</a></div></td>
              </tr>
          </table>
          </div>
         <div class="botonSolo" align="center"> 
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td width="40"><a href="pp.php?mod=listarPreciosA"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
                <td><div align="left"><a class="enlaces" href="pp.php?mod=listarPreciosA">Precios Alimentaci&oacute;n</a></div></td>
              </tr>
          </table>
          </div>
          
          
           <div class="botonSolo">
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td width="40"><a href="pp.php?mod=fechas"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
                <td><div align="left"><a class="enlaces" href="pp.php?mod=fechas">Fechas</a></div></td>
              </tr>
          </table>
          </div>
          
           <div class="botonSolo">
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="40"><a href="pp.php?mod=listarMotivos"><img src="imagenes/iconos/10.png" width="35" height="35" border="0" /></a></td>
              <td><div align="left"><a href="pp.php?mod=listarMotivos" class="enlaces">Motivos</a></div></td>
            </tr>
          </table>
          </div>
          
           <div class="botonSolo">
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td width="40"><a href="pp.php?mod=listarHabitaciones"><img src="imagenes/iconos/10.png" width="35" height="35" border="0" /></a></td>
                <td><div align="left"><a href="pp.php?mod=listarHabitaciones" class="enlaces">Habitaciones</a></div></td>
              </tr>
          </table>
          </div>
          
           <div class="botonSolo">
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td width="40"><a href="pp.php?mod=reportes"><img src="imagenes/iconos/10.png" width="35" height="35" border="0" /></a></td>
                <td><div align="left"><a href="pp.php?mod=reportes"  class="enlaces">Reportes<br />
                </a></div></td>
            </tr>
          </table>
          </div>
          
           <div class="botonSolo">
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td width="40"><a href="pp.php?mod=aviatur"><img src="imagenes/iconos/10.png" width="35" height="35" border="0" /></a></td>
                <td><div align="left"><a href="pp.php?mod=aviatur"  class="enlaces">Cotizador Aviatur<br />
                </a></div></td>
            </tr>
          </table>
          </div>          
          

        <?php
}
//End Show If User Is Logged In (region13)
?>
      
      
      


      

    <?php
//Show If User Is Logged In (region4)
$isLoggedIn3 = new tNG_UserLoggedIn($conn_conexion_BBVA);
//Grand Levels: Level
$isLoggedIn3->addLevel("4");
if ($isLoggedIn3->Execute()) {
?>
     
      <div class="botonSolo">
     <table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td width="40"><a href="pp.php?mod=listarCandidatos"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
            <td><div align="left"><a class="enlaces" href="pp.php?mod=listarCandidatos">Candidatos</a></div></td>
          </tr>
        </table>
       </div> 
       
       
       <div class="botonSolo"> 
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td width="40"><a href="pp.php?mod=listarZonas"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
            <td><div align="left"><a class="enlaces" href="pp.php?mod=listarZonas">Zonas</a></div></td>
          </tr>
        </table>
        </div>


         <div class="botonSolo" style="display:none;">
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td width="40"><a href="pp.php?mod=resumen"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
            <td><div align="left"><a class="enlaces" href="pp.php?mod=resumen">Resumen</a></div></td>
          </tr>
        </table>
        </div>       
        
         <div class="botonSolo" style="display:;">
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td width="40"><a href="pp.php?mod=verResultados"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
            <td><div align="left"><a class="enlaces" href="pp.php?mod=verResultados">Resultados</a></div></td>
          </tr>
        </table>
        </div>
        
        
         <div class="botonSolo">
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td width="40"><a href="pp.php?mod=verConfig"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
            <td><div align="left"><a class="enlaces" href="pp.php?mod=verConfig">Config Votaci&oacute;n</a></div></td>
          </tr>
        </table>
        </div>
        
         <div class="botonSolo"  style="display:none;">
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td width="40"><a href="pp.php?mod=verConfig2"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
            <td><div align="left"><a class="enlaces" href="pp.php?mod=verConfig2">Archivo C&eacute;dulas <br />
              Inscripci&oacute;n Delegados</a></div></td>
          </tr>
        </table>
        </div>
        
         <div class="botonSolo">
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td width="40"><a href="pp.php?mod=generarClave"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
            <td><div align="left"><a class="enlaces" href="pp.php?mod=generarClave">Generar una clave</a></div></td>
          </tr>
        </table>
        </div>
        
        
         <div class="botonSolo">
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td width="40"><a href="pp.php?mod=generarClaves"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
            <td><div align="left"><a class="enlaces" href="pp.php?mod=generarClaves">Generar Todas las claves</a></div></td>
          </tr>
        </table>
        </div>

         <div class="botonSolo"  style="display:;">
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td width="40"><a href="exportar_inscripcion.php?excel=1"  target="_blank"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
            <td><div align="left"><a class="enlaces" href="exportar_inscripcion.php?excel=1" target="_blank">Exportar Inscripciones candidatos</a></div></td>
          </tr>
        </table>
        </div>

        
         <div class="botonSolo"  style="display:;">
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td width="40"><a href="modVotaciones/exportarVotantes.php?excel=1"  target="_blank"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
            <td><div align="left"><a class="enlaces" href="modVotaciones/exportarVotantes.php?excel=1"  target="_blank">Exportar Votantes</a></div></td>
          </tr>
        </table>
        </div>
        
         <div class="botonSolo"  style="display:;">
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td width="40"><a href="http://www.owstabs.com/felevapan/junta/reportes/planchas.php?excel=1"  target="_blank"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
            <td><div align="left"><a class="enlaces" href="http://www.owstabs.com/felevapan/junta/reportes/planchas.php?excel=1" target="_blank">Exportar Inscripciones Junta directiva</a></div></td>
          </tr>
        </table>
        </div>
        
         <div class="botonSolo"  style="display:;">
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td width="40"><a href="http://www.owstabs.com/felevapan/junta/reportes/comites.php?tipo=2&excel=1"  target="_blank"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
            <td><div align="left"><a class="enlaces" href="http://www.owstabs.com/felevapan/junta/reportes/comites.php?tipo=2&excel=1" target="_blank">Exportar Inscripciones Comite control social</a></div></td>
          </tr>
        </table>
        </div>                
        
         <div class="botonSolo">
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td width="40"><a href="pp.php?mod=listarSolicitudClave"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
            <td><div align="left"><a class="enlaces" href="pp.php?mod=listarSolicitudClave">Solicitudes de clave</a></div></td>
          </tr>
        </table>
        </div>
        
         <div class="botonSolo" style="display:none;">
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td width="40"><a href="pp.php?mod=listarSolicitudClave"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
            <td><div align="left"><a class="enlaces" href="modResultados/acta.php" target="_blank">Imprimir Acta</a></div></td>
          </tr>
        </table> 
        </div>


       <div class="botonSolo"> 
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="40"><a href="pp.php?mod=listarUsuarioV"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
              <td><div align="left"><a class="enlaces" href="pp.php?mod=listarUsuarioV">Actualizar Zona</a></div></td>
            </tr>
        </table>
       </div> 
        
         <div class="botonSolo" style="display:none;">
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td width="40"><a href="pp.php?mod=pruebas_votaciones"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
            <td><div align="left"><a class="enlaces" href="pp.php?mod=pruebas_votaciones">Pruebas</a></div></td>
          </tr>
        </table>
        
        </div>        
        
      <?php
}
//End Show If User Is Logged In (region4)
?>      
      <?php 
// Show IF Conditional region12 
if (@$_SESSION['kt_login_level'] == 5) {
?>
        
        
         <div class="botonSolo">
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td width="40"><a href="modEventos/control2.php" target="_blank"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
                <td><div align="left"><a class="enlaces" href="modEventos/control2.php" target="_blank">Control de Acceso</a></div></td>
              </tr>
          </table>
          </div>
          
           <div class="botonSolo">
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="40"><a href="pp.php?mod=listarInscripciones&amp;asociado=1"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
              <td><div align="left"><a class="enlaces" href="pp.php?mod=listarInscripciones&amp;asociado=1">Inscripciones a eventos</a></div></td>
            </tr>
          </table>
          </div>
        <?php } 
// endif Conditional region12
?>
<?php 
// Show IF Conditional region13 
if (@$_SESSION['kt_login_level'] == 6) {
?>        
       
        <div class="botonSolo">
       <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="40"><a href="pp.php?mod=listarCotizacionC"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
              <td><div align="left"><a class="enlaces" href="pp.php?mod=listarCotizacionC">Cotizaciones</a></div></td>
            </tr>
          </table>
          </div>
          
           <div class="botonSolo">
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="40"><a href="pp.php?mod=listarPrecios"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
              <td><div align="left"><a class="enlaces" href="pp.php?mod=listarPrecios">Precios</a></div></td>
            </tr>
          </table>
          </div>
          
           <div class="botonSolo">
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="40"><a href="pp.php?mod=listarConvenios"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
              <td><div align="left"><a class="enlaces" href="pp.php?mod=listarConvenios">Convenios</a></div></td>
            </tr>
          </table>
          </div>
          
           <div class="botonSolo">
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="40"><a href="pp.php?mod=listarFormaPago"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
              <td><div align="left"><a class="enlaces" href="pp.php?mod=listarFormaPago">Formas de pago</a></div></td>
            </tr>
          </table>
          </div>
          
           <div class="botonSolo">
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="40"><a href="pp.php?mod=listarTipoC"><img src="imagenes/iconos/10.png" alt="" width="35" height="35" border="0" /></a></td>
              <td><div align="left"><a class="enlaces" href="pp.php?mod=listarTipoC">Tipos Convenio</a></div></td>
            </tr>
          </table>
          </div>
          
<?php } 
// endif Conditional region13
?> 
<?php 
// Show IF Conditional region14 
if (@$_SESSION['kt_login_level'] == 7) {
?>       

		 <div class="botonSolo">
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="40"><a href="pp.php?mod=listarMensajes"><img src="imagenes/iconos/10.png" width="35" height="35" border="0" /></a></td>
              <td><div align="left"><a href="pp.php?mod=listarMensajes" class="enlaces">Mensajes de contacto</a></div></td>
            </tr>
          </table>
          </div>
          
           <div class="botonSolo">
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="40"><a href="modMensajes/mensajes.php?excel=1" target="_blank"><img src="imagenes/iconos/10.png" width="35" height="35" border="0" /></a></td>
              <td><div align="left"><a href="modMensajes/mensajes.php?excel=1" target="_blank" class="enlaces">Exportar mensajes</a></div></td>
            </tr>
          </table>
          </div>
<?php } 
// endif Conditional region14
?>        

  
  </div>
</body>

</html>
