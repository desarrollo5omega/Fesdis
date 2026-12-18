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
$query_rsZonas = "SELECT * FROM zonas";
$rsZonas = mysql_query($query_rsZonas, $eleccionesBBVA) or die(mysql_error());
$row_rsZonas = mysql_fetch_assoc($rsZonas);
$totalRows_rsZonas = mysql_num_rows($rsZonas);

?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
</head>

<body>
<table width="95%" border="0" align="center" cellpadding="3" cellspacing="0" class="tablaBlanca contenidos12">
  <?php do { ?>
  	<?php 
	$zona = $row_rsZonas['id'];
	
	mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
	$query_rsListas = "SELECT lista FROM candidatos WHERE zona = '$zona' GROUP BY lista";
	$rsListas = mysql_query($query_rsListas, $eleccionesBBVA) or die(mysql_error());
	$row_rsListas = mysql_fetch_assoc($rsListas);
	$totalRows_rsListas = mysql_num_rows($rsListas);
	?>
  	<?php do { ?>

		<?php 
        $lista = $row_rsListas['lista'];
        
        $colname_rsCandidatos = "-1";
        if (isset($zona)) {
          $colname_rsCandidatos = $zona;
        }
        mysql_select_db($database_eleccionesBBVA, $eleccionesBBVA);
        $query_rsCandidatos = sprintf("(SELECT * FROM candidatos WHERE zona = %s AND lista = '$lista' ORDER BY numero ASC)", GetSQLValueString($colname_rsCandidatos, "int"),GetSQLValueString($colname_rsCandidatos, "int"));
        $rsCandidatos = mysql_query($query_rsCandidatos, $eleccionesBBVA) or die(mysql_error());
        $row_rsCandidatos = mysql_fetch_assoc($rsCandidatos);
        $totalRows_rsCandidatos = mysql_num_rows($rsCandidatos); 
        
        $i=0;      
        ?>    
    	<?php if($cupos[$zona][$lista]>0){ ?>
          <tr class="div_azul texto_blanco2">
            <td colspan="4"><div align="left"><span style=" text-transform:uppercase;"><?php echo $row_rsZonas['zona'] ?> PLANCHA <a><?php echo $row_rsListas['lista']; ?></a></span></div></td>
          </tr>
          <tr>
            <td width="60" bgcolor="#FFFFFF">&nbsp;</td>
            <td width="60" bgcolor="#FFFFFF"><div align="left"><span class="contenidos12"><strong>N&ordm;</strong></span></div></td>
            <td width="296" bgcolor="#FFFFFF" class="contenidos12"><div align="left"><strong>Principal</strong></div></td>
            <td width="296" bgcolor="#FFFFFF" class="contenidos12"><div align="left"><strong>Suplente</strong></div></td>
          </tr>
	  
				  <?php do { ?>
                  <?php 
				  $i++;
				  if($i<=$cupos[$zona][$lista] and $cupos[$zona][$lista]>0){
				  ?>
                  <tr>
                    <td bgcolor="#FFFFFF">&nbsp;</td>
                    <td bgcolor="#FFFFFF"><div align="left"><span class="contenidos12"><?php echo $row_rsCandidatos['numero']; ?></span></div></td>
                    <td bgcolor="#FFFFFF"><div align="center" class="contenidos12">
                      <div align="left"> <a rel="balloon<?php echo $row_rsCandidatos['numero']; ?>"><?php echo $row_rsCandidatos['nombre']; ?></a></div>
                    </div></td>
                    <td bgcolor="#FFFFFF"><div align="center" class="contenidos12">
                      <div align="left"> <a rel="balloon<?php echo $row_rsCandidatos['numero']; ?>"><?php echo $row_rsCandidatos['suplente']; ?></a>
                            <?php if($row_rsCandidatos['detalle']!=''){ ?>
                            <div id="balloon<?php echo $row_rsCandidatos['numero']; ?>" class="balloonstyle" align="left"><?php echo $row_rsCandidatos['detalle']; ?></div>
                        <?php }?>
                      </div>
                    </div></td>
                  </tr>
                  <?php }//if?>
                  <?php } while ($row_rsCandidatos = mysql_fetch_assoc($rsCandidatos)); ?>
      <?php }//if?>           
      <?php } while ($row_rsListas = mysql_fetch_assoc($rsListas)); ?>
  <?php } while ($row_rsZonas = mysql_fetch_assoc($rsZonas)); ?>
</table>
</body>
</html>
<?php
mysql_free_result($rsZonas);
?>
