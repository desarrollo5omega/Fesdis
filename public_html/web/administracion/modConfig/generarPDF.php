<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
<link href="../../estilosSWBBVA.css?v=<?php echo $v; ?>" rel="stylesheet" type="text/css" />
</head>

<body>
<form action="../../generarCupos.php" method="get" enctype="multipart/form-data" name="form1" id="form1" target="_blank">
  <br />
  <br />
  <table border="1" align="center" cellpadding="3" class="contenidos12">
    <tr>
      <td>Generar PDFs desde la fila </td>
      <td><label>
        <input name="n1" type="text" id="n1" value="0" size="10" />
      0 es la fila inicial</label></td>
    </tr>
    <tr>
      <td>Hasta la fila</td>
      <td><label>
        <input name="n2" type="text" id="n2" size="10" value="1000" />
      </label></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td><label>
        <input type="submit" name="button" id="button" value="Generar" />
      </label></td>
    </tr>
  </table>
</form>
</body>
</html>
