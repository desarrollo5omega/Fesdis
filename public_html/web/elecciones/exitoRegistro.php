<?php
// Require the MXI classes
require_once ('../includes/mxi/MXI.php');
 error_reporting(E_ERROR | E_PARSE); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
<link href="../estilosSWBBVA.css?v=<?php echo $v; ?>" rel="stylesheet" type="text/css" />
<script type="text/javascript">
<!--
function MM_goToURL() { //v3.0
  var i, args=MM_goToURL.arguments; document.MM_returnValue = false;
  for (i=0; i<(args.length-1); i+=2) eval(args[i]+".location='"+args[i+1]+"'");
}
//-->
</script>
<?php $anio = date("Y"); ?>
</head>

<body>
<div align="center" class="autorizo3">Proceso Electoral <?php echo $anio; ?><br />Usted se ha registrado con &eacute;xito en la lista de delegados</div>
<p align="center"><span class="autorizo2">
  <input name="button" type="button" id="button" onclick="MM_goToURL('parent','../index.php');return document.MM_returnValue" value="Finalizar" />
</span></p>

<?php
  mxi_includes_start("../envioDelegado2.php");
  require(basename("../envioDelegado2.php"));
  mxi_includes_end();
?>

</body>
</html>
