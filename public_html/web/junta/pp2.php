<?php
// Require the MXI classes
require_once ('../includes/mxi/MXI.php');

// Include Multiple Static Pages
$mxiObj = new MXI_Includes("mod");
$mxiObj->IncludeStatic("registro", "registro.php", "", "", "");
$mxiObj->IncludeStatic("pasarCedula", "pasarCedula.php", "", "", "");
$mxiObj->IncludeStatic("", "plancha.php", "", "", "");
$mxiObj->IncludeStatic("plancha", "plancha.php", "", "", "");
$mxiObj->IncludeStatic("gracias", "gracias.php", "", "", "");
$mxiObj->IncludeStatic("gracias2", "gracias2.php", "", "", "");
$mxiObj->IncludeStatic("pasarCedula2", "pasarCedula2.php", "", "", "");
$mxiObj->IncludeStatic("registro_revisoria", "registro_revisoria.php", "", "", "");
$mxiObj->IncludeStatic("gracias_revisoria", "gracias_revisoria.php", "", "", "");
// End Include Multiple Static Pages
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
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
