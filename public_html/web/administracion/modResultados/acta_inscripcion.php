<?php error_reporting(E_ERROR | E_PARSE); ?>
<?php ini_set('memory_limit','2000M'); ?>
<?php ini_set('pcre.recursion_limit','100000000'); ?>
<?php ini_set('pcre.backtrack_limit','100000000'); ?>
<?php require_once('../../Connections/eleccionesBBVA.php'); ?>
<?php
if (!function_exists("GetSQLValueString")) {
function GetSQLValueString($theValue, $theType, $theDefinedValue = "", $theNotDefinedValue = "") 
{
  $theValue = get_magic_quotes_gpc() ? stripslashes($theValue) : $theValue;

  $theValue = function_exists("mysql_real_escape_string") ? mysql_real_escape_string($theValue) : mysql_escape_string($theValue);

  switch ($theType) {
    case "text":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;    
    case "long":
    case "int":
      $theValue = ($theValue != "") ? intval($theValue) : "NULL";
      break;
    case "double":
      $theValue = ($theValue != "") ? "'" . doubleval($theValue) . "'" : "NULL";
      break;
    case "date":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;
    case "defined":
      $theValue = ($theValue != "") ? $theDefinedValue : $theNotDefinedValue;
      break;
  }
  return $theValue;
}
}

mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
$query_rsDelegados = "SELECT *, zonas.zona AS nombrezona, registro_candidatos.id AS idRegistro, zonas.id AS idZona FROM registro_candidatos LEFT JOIN zonas ON zonas.id = registro_candidatos.zona1 ORDER BY zonas.id ASC, registro_candidatos.id ASC";
$rsDelegados = mysql_query($query_rsDelegados, $eleccionesBBVA) or die(mysql_error());
$row_rsDelegados = mysql_fetch_assoc($rsDelegados);
$totalRows_rsDelegados = mysql_num_rows($rsDelegados);
?>
<?php 
if($_GET['excel']==1){
  header("Content-type: application/vnd.ms-excel");
  header("Content-Disposition:  filename=\"reporteDelegados.xls\";");
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
<?php if($_GET['excel']!=1){?>
<link href="../../estilosSWBBVA.css?v=<?php echo $v; ?>" rel="stylesheet" type="text/css" />
<?php }?>
<script type="text/javascript">
<!--
function MM_openBrWindow(theURL,winName,features) { //v2.0
  window.open(theURL,winName,features);
}
function imprimir() {
print();
//self.close();
}
//-->
</script>
</head>

<body>
<table border="1" cellpadding="3" bordercolor="#000000" class="contenidos12">
  <?php if($_GET['excel']!=1){?>
  <tr>
    <td colspan="5" ><table width="100%" border="0" cellspacing="0" cellpadding="0" >
        <tr>
          <td><div align="center"><img src="../../elecciones/imagenes/logo_felevapan.png" width="263" height="93" /> <strong><br />
                  <span style="font-size:26px;">RESULTADOS</span></strong></div></td>
        </tr>
        <tr>
          <td><h2><br />
          ACTA INSCRIPCIONES DELEGADOS FELEVAPAN <?php echo date('Y'); ?></h2>          </td>
        </tr>
    </table></td>
  </tr>
  <?php }?>
  <tr>
    <td><strong>N&deg;<br />
  Inscripci&oacute;n</strong></td>
    <td><strong>Delegado</strong></td>
    <td><strong>C&eacute;dula</strong></td>
    <td><strong>Nombre</strong></td>
    <td><strong>Zona</strong></td>
  </tr>
  <?php do { ?>
      <tr>
        <td><?php echo $row_rsDelegados['idRegistro']; ?></td>
        <td>Principal</td>
        <td><?php echo $row_rsDelegados['cedula1']; ?></td>
        <td><?php echo $row_rsDelegados['nombre1']; ?></td>
        <td><?php echo $row_rsDelegados['nombrezona']; ?></td>
      </tr>
    
    <?php } while ($row_rsDelegados = mysql_fetch_assoc($rsDelegados)); ?>    
    
    <tr>
      <td colspan="5"><table width="510" border="0" cellspacing="0" cellpadding="3">
        <tr>
          <td valign="top"><div align="left">Se genera reporte el <?php echo date('Y-m-d H:i') ?></div></td>
          <td>&nbsp;</td>
        </tr>
        <tr>
          <td valign="top">&nbsp;</td>
          <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td><div align="center">__________________________________</div>
                    <div align="center"></div></td>
              </tr>
              <tr>
                <td valign="middle"><div align="center" class="contenidos12">Firma</div></td>
              </tr>
          </table></td>
        </tr>
        <tr>
          <td colspan="2" valign="top"><div align="center">
              <div align="left" class="noprint">
                <div align="center">
                  <input type="button" name="IMPRIMIR" id="IMPRIMIR" value="IMPRIMIR" onclick="javascript:imprimir()" style="display:;" />
                  <input name="IMPRIMIR2" type="button" id="IMPRIMIR" value="IMPRIMIR" onclick="MM_openBrWindow('../../exportarPDF3.php?pagina=acta_inscripcion.php&amp;titulo=acta_inscripcion_delegados','','')" style="display:none;"  />
                </div>
              </div>
          </div></td>
        </tr>
      </table></td>
    </tr>
</table>
</body>
</html>
<?php
mysql_free_result($rsDelegados);
?>
