<?php
// Require the MXI classes
require_once ('../includes/mxi/MXI.php');

// Include Multiple Static Pages
$mxiObj = new MXI_Includes("mod");
$mxiObj->IncludeStatic("", "default.php", "", "", "");
$mxiObj->IncludeStatic("crearContenido", "modContenidos/crearContenido.php", "", "", "");
$mxiObj->IncludeStatic("listarContenido", "modContenidos/listarContenido.php", "", "", "");
$mxiObj->IncludeStatic("listarVideos", "modVideos/listarVideos.php", "", "", "");
$mxiObj->IncludeStatic("crearVideos", "modVideos/crearVideos.php", "", "", "");
$mxiObj->IncludeStatic("crearUsuario", "modUsuarios/crearUsuario.php", "", "", "");
$mxiObj->IncludeStatic("listarUsuario", "modUsuarios/listarUsuario.php", "", "", "");
$mxiObj->IncludeStatic("listarPublicidad", "modPublicidad/listarPublicidad.php", "", "", "");
$mxiObj->IncludeStatic("crearPublicidad", "modPublicidad/crearPublicidad.php", "", "", "");
$mxiObj->IncludeStatic("crearClasificado", "modClasificados/crearClasificado.php", "", "", "");
$mxiObj->IncludeStatic("listarClasificados", "modClasificados/listarClasificados.php", "", "", "");
$mxiObj->IncludeStatic("crearCategoriaClasificado", "modClasificados/crearCategoria.php", "", "", "");
$mxiObj->IncludeStatic("listarCategoriaClasificado", "modClasificados/listarCategoria.php", "", "", "");
$mxiObj->IncludeStatic("crearSimulacion", "modSimulador/crearSimulacion.php", "", "", "");
$mxiObj->IncludeStatic("listarSimulaciones", "modSimulador/listarSimulacion.php", "", "", "");
$mxiObj->IncludeStatic("crearLinea", "modSimulador/crearLinea.php", "", "", "");
$mxiObj->IncludeStatic("listarLineas", "modSimulador/listarLineas.php", "", "", "");
$mxiObj->IncludeStatic("crearCorreo", "modCorreo/crearCorreo.php", "", "", "");
$mxiObj->IncludeStatic("listarCorreos", "modCorreo/listarCorreo.php", "", "", "");
$mxiObj->IncludeStatic("crearCupo", "modBusquedaCupos/crearCupo.php", "", "", "");
$mxiObj->IncludeStatic("listarCupos", "modBusquedaCupos/listarCupo.php", "", "", "");
$mxiObj->IncludeStatic("crearCandidato", "modVotaciones/crearCandidato.php", "", "", "");
$mxiObj->IncludeStatic("listarCandidatos", "modVotaciones/listarCandidatos.php", "", "", "");
$mxiObj->IncludeStatic("crearVotacion", "modVotaciones/crearVotacion.php", "", "", "");
$mxiObj->IncludeStatic("listarVotaciones", "modVotaciones/listarVotaciones.php", "", "", "");
$mxiObj->IncludeStatic("crearZona", "modVotaciones/crearZona.php", "", "", "");
$mxiObj->IncludeStatic("listarZonas", "modVotaciones/listarZonas.php", "", "", "");
$mxiObj->IncludeStatic("verResultados", "modResultados/verResultados.php", "", "", "");
$mxiObj->IncludeStatic("crearVotacion2", "modVotaciones/crearVotacion2.php", "", "", "");
$mxiObj->IncludeStatic("crearVotacion3", "modVotaciones/crearVotacion3.php", "", "", "");
$mxiObj->IncludeStatic("verConfig", "modVotaciones/verConfig.php", "", "", "");
$mxiObj->IncludeStatic("crearBanner", "modBanners/crearBanner.php", "", "", "");
$mxiObj->IncludeStatic("listarBanners", "modBanners/listarBanners.php", "", "", "");
$mxiObj->IncludeStatic("verConfigWeb", "modConfig/verConfig.php", "", "", "");
$mxiObj->IncludeStatic("crearConfigWeb", "modConfig/crearConfig.php", "", "", "");
$mxiObj->IncludeStatic("crearVotacion4", "modVotaciones/crearVotacion4.php", "", "", "");
$mxiObj->IncludeStatic("verConfig2", "modVotaciones/verConfig2.php", "", "", "");
$mxiObj->IncludeStatic("crearUsuarioV", "modVotaciones/crearUsuarioV.php", "", "", "");
$mxiObj->IncludeStatic("listarUsuarioV", "modVotaciones/listarUsuarioV.php", "", "", "");
$mxiObj->IncludeStatic("cotizacion", "modReservas/cotizacion.php", "", "", "");
$mxiObj->IncludeStatic("crearConfReservas", "modReservas/crearConfReservas.php", "", "", "");
$mxiObj->IncludeStatic("listarConfReservas", "modReservas/listarConfReservas.php", "", "", "");
$mxiObj->IncludeStatic("crearPrecioA", "modReservas/crearPrecioA.php", "", "", "");
$mxiObj->IncludeStatic("listarPreciosA", "modReservas/listarPreciosA.php", "", "", "");
$mxiObj->IncludeStatic("crearPrecioH", "modReservas/crearPrecioH.php", "", "", "");
$mxiObj->IncludeStatic("listarPreciosH", "modReservas/listarPreciosH.php", "", "", "");
$mxiObj->IncludeStatic("crearTemporada", "modReservas/crearTemporada.php", "", "", "");
$mxiObj->IncludeStatic("listarTemporadas", "modReservas/listarTemporadas.php", "", "", "");
$mxiObj->IncludeStatic("crearCotizacion", "modReservas/crearCotizacion.php", "", "", "");
$mxiObj->IncludeStatic("listarCotizaciones", "modReservas/listarCotizaciones.php", "", "", "");
$mxiObj->IncludeStatic("detalleCotizacion", "modReservas/detalleCotizacion.php", "", "", "");
$mxiObj->IncludeStatic("crearHabitacion", "modReservas/crearHabitacion.php", "", "", "");
$mxiObj->IncludeStatic("listarHabitaciones", "modReservas/listarHabitaciones.php", "", "", "");
$mxiObj->IncludeStatic("crearMotivo", "modReservas/crearMotivo.php", "", "", "");
$mxiObj->IncludeStatic("listarMotivos", "modReservas/listarMotivos.php", "", "", "");
$mxiObj->IncludeStatic("reportes", "modReservas/reportes.php", "", "", "");
$mxiObj->IncludeStatic("crearEvento", "modEventos/crearEvento.php", "", "", "");
$mxiObj->IncludeStatic("listarEventos", "modEventos/listarEventos.php", "", "", "");
$mxiObj->IncludeStatic("crearInscripcion", "modEventos/crearInscripcion.php", "", "", "");
$mxiObj->IncludeStatic("listarInscripciones", "modEventos/listarInscripciones.php", "", "", "");
$mxiObj->IncludeStatic("crearArchivoAsociados", "modEventos/crearArchivoAsociados.php", "", "", "");
$mxiObj->IncludeStatic("listarArchivoAsociados", "modEventos/listarArchivoAsociados.php", "", "", "");
$mxiObj->IncludeStatic("detallePasadias", "modReservas/detallePasadias.php", "", "", "");
$mxiObj->IncludeStatic("listarTextoCupo", "modConfig/listarTextocupo.php", "", "", "");
$mxiObj->IncludeStatic("crearTextoCupo", "modConfig/crearTextoCupo.php", "", "", "");
$mxiObj->IncludeStatic("generarClave", "modVotaciones/generarClave.php", "", "", "");
$mxiObj->IncludeStatic("generarClaves", "modVotaciones/generarClaves.php", "", "", "");
$mxiObj->IncludeStatic("crearArchivoCupo", "modConfig/crearArchivoCupo.php", "", "", "");
$mxiObj->IncludeStatic("generarPDF", "modConfig/generarPDF.php", "", "", "");
$mxiObj->IncludeStatic("crearSolicitudClave", "modVotaciones/crearSolicitudClave.php", "", "", "");
$mxiObj->IncludeStatic("listarSolicitudClave", "modVotaciones/listarSolicitudClave.php", "", "", "");
$mxiObj->IncludeStatic("calendarioC", "modConvenios/calendario.php", "", "", "");
$mxiObj->IncludeStatic("crearConvenio", "modConvenios/crearConvenio.php", "", "", "");
$mxiObj->IncludeStatic("listarConvenios", "modConvenios/listarConvenios.php", "", "", "");
$mxiObj->IncludeStatic("crearPrecio", "modConvenios/crearPrecio.php", "", "", "");
$mxiObj->IncludeStatic("listarPrecios", "modConvenios/listarPrecios.php", "", "", "");
$mxiObj->IncludeStatic("crearCotizacionC", "modConvenios/crearCotizacionC.php", "", "", "");
$mxiObj->IncludeStatic("listarCotizacionC", "modConvenios/listarCotizacionC.php", "", "", "");
$mxiObj->IncludeStatic("crearTipoC", "modConvenios/crearTipoC.php", "", "", "");
$mxiObj->IncludeStatic("listarTipoC", "modConvenios/listarTipoC.php", "", "", "");
$mxiObj->IncludeStatic("crearFormaPago", "modConvenios/crearFormaPago.php", "", "", "");
$mxiObj->IncludeStatic("listarFormaPago", "modConvenios/listarFormaPago.php", "", "", "");
$mxiObj->IncludeStatic("detalleCotizacionC", "modConvenios/detalleCotizacionC.php", "", "", "");
$mxiObj->IncludeStatic("enviarCotizacionC", "modConvenios/enviarCotizacion.php", "", "", "");
$mxiObj->IncludeStatic("crearBloqueo", "modReservas/crearBloqueo.php", "", "", "");
$mxiObj->IncludeStatic("listarBloqueos", "modReservas/listarBloqueos.php", "", "", "");
$mxiObj->IncludeStatic("crearPromocion", "modReservas/crearPromocion.php", "", "", "");
$mxiObj->IncludeStatic("listarPromociones", "modReservas/listarPromociones.php", "", "", "");
$mxiObj->IncludeStatic("crearEspecial", "modReservas/crearEspecial.php", "", "", "");
$mxiObj->IncludeStatic("listarEspecial", "modReservas/listarEspecial.php", "", "", "");
$mxiObj->IncludeStatic("fechas", "fechas.php", "", "", "");
$mxiObj->IncludeStatic("crearMensaje", "modMensajes/crearMensaje.php", "", "", "");
$mxiObj->IncludeStatic("listarMensajes", "modMensajes/listarMensajes.php", "", "", "");
$mxiObj->IncludeStatic("crearMensajeConfig", "modMensajes/crearMensajeConfig.php", "", "", "");
$mxiObj->IncludeStatic("crearAlbum", "modAlbum/crearAlbum.php", "", "", "");
$mxiObj->IncludeStatic("listarAlbum", "modAlbum/listarAlbum.php", "", "", "");
$mxiObj->IncludeStatic("crearFotos", "modFotos/crearFotos.php", "", "", "");
$mxiObj->IncludeStatic("listarFotos", "modFotos/listarFotos.php", "", "", "");
$mxiObj->IncludeStatic("crearConvenio", "modConvenio/crearConvenio.php", "", "", "");
$mxiObj->IncludeStatic("listarConvenio", "modConvenio/listarConvenio.php", "", "", "");
$mxiObj->IncludeStatic("crearCategoriaC", "modCategoriaC/crearCategoriaC.php", "", "", "");
$mxiObj->IncludeStatic("listarCategoriaC", "modCategoriaC/listarCategoriaC.php", "", "", "");
$mxiObj->IncludeStatic("pruebas_votaciones", "modVotaciones/pruebas_votaciones.php", "", "", "");
$mxiObj->IncludeStatic("resumen", "modResultados/resumen.php", "", "", "");
// End Include Multiple Static Pages
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title><?php echo $mxiObj->getTitle(); ?></title>
<meta name="keywords" content="<?php echo $mxiObj->getKeywords(); ?>" />
<meta name="description" content="<?php echo $mxiObj->getDescription(); ?>" />
<base href="<?php echo mxi_getBaseURL(); ?>" />
</head>

<body>
<?php
  $incFileName = $mxiObj->getCurrentInclude();
  if ($incFileName !== null)  {
    mxi_includes_start($incFileName);
    require(basename($incFileName)); // require the page content
    mxi_includes_end();
}
















?>
</body>
</html>
