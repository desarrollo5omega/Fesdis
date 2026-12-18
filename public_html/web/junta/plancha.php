<?php require_once('../Connections/junta.php'); ?>
<?php
// Load the common classes
require_once('../includes/common/KT_common.php');

// Load the tNG classes
require_once('../includes/tng/tNG.inc.php');

// Load the KT_back class
require_once('../includes/nxt/KT_back.php');

// Make a transaction dispatcher instance
$tNGs = new tNG_dispatcher("../");

// Make unified connection variable
$conn_junta = new KT_connection($junta, $database_junta);

// Start trigger
$formValidation = new tNG_FormValidation();
$formValidation->addField("cedula", true, "numeric", "", "", "", "");
$formValidation->addField("nombre", true, "text", "", "", "", "");
$formValidation->addField("correo", true, "text", "email", "", "", "");
$formValidation->addField("terminos", true, "numeric", "", "", "", "");
$formValidation->addField("cedula1", true, "text", "", "", "", "");
$formValidation->addField("nombre1", true, "text", "", "", "", "");
$formValidation->addField("cedula2", true, "text", "", "", "", "");
$formValidation->addField("nombre2", true, "text", "", "", "", "");
$formValidation->addField("cedula3", true, "text", "", "", "", "");
$formValidation->addField("nombre3", true, "text", "", "", "", "");
$formValidation->addField("cedula4", true, "text", "", "", "", "");
$formValidation->addField("nombre4", true, "text", "", "", "", "");
$formValidation->addField("cedula5", true, "text", "", "", "", "");
$formValidation->addField("nombre5", true, "text", "", "", "", "");
$formValidation->addField("cedula6", true, "text", "", "", "", "");
$formValidation->addField("nombre6", true, "text", "", "", "", "");
$formValidation->addField("cedula7", true, "text", "", "", "", "");
$formValidation->addField("nombre7", true, "text", "", "", "", "");
$formValidation->addField("cedula8", true, "text", "", "", "", "");
$formValidation->addField("nombre8", true, "text", "", "", "", "");
$formValidation->addField("cedula9", true, "text", "", "", "", "");
$formValidation->addField("nombre9", true, "text", "", "", "", "");
$formValidation->addField("email1", true, "text", "email", "", "", "");
$formValidation->addField("email2", true, "text", "email", "", "", "");
$formValidation->addField("cedula10", true, "text", "", "", "", "");
$formValidation->addField("nombre10", true, "text", "", "", "", "");
$formValidation->addField("email3", true, "text", "email", "", "", "");
$formValidation->addField("email4", true, "text", "email", "", "", "");
$formValidation->addField("email5", true, "text", "email", "", "", "");
$formValidation->addField("email6", true, "text", "email", "", "", "");
$formValidation->addField("email7", true, "text", "email", "", "", "");
$formValidation->addField("email8", true, "text", "email", "", "", "");
$formValidation->addField("email9", true, "text", "email", "", "", "");
$formValidation->addField("email10", true, "text", "email", "", "", "");
$tNGs->prepareValidation($formValidation);
// End trigger

//start Trigger_CheckUnique trigger
//remove this line if you want to edit the code by hand
function Trigger_CheckUnique(&$tNG) {
  $tblFldObj = new tNG_CheckUnique($tNG);
  $tblFldObj->setTable("planchas");
  $tblFldObj->addFieldName("cedula");
  $tblFldObj->setErrorMsg("Ya esta registrado");
  return $tblFldObj->Execute();
}
//end Trigger_CheckUnique trigger

//start Trigger_CheckUnique1 trigger
//remove this line if you want to edit the code by hand
function Trigger_CheckUnique1(&$tNG) {
  $tblFldObj = new tNG_CheckUnique($tNG);
  $tblFldObj->setTable("planchas");
  $tblFldObj->addFieldName("cedula1");
  $tblFldObj->setErrorMsg("Candidato ya inscrito");
  return $tblFldObj->Execute();
}
//end Trigger_CheckUnique1 trigger

//start Trigger_CheckUnique2 trigger
//remove this line if you want to edit the code by hand
function Trigger_CheckUnique2(&$tNG) {
  $tblFldObj = new tNG_CheckUnique($tNG);
  $tblFldObj->setTable("planchas");
  $tblFldObj->addFieldName("cedula2");
  $tblFldObj->setErrorMsg("Candidato ya inscrito");
  return $tblFldObj->Execute();
}
//end Trigger_CheckUnique2 trigger

//start Trigger_CheckUnique3 trigger
//remove this line if you want to edit the code by hand
function Trigger_CheckUnique3(&$tNG) {
  $tblFldObj = new tNG_CheckUnique($tNG);
  $tblFldObj->setTable("planchas");
  $tblFldObj->addFieldName("cedula3");
  $tblFldObj->setErrorMsg("Candidato ya inscrito");
  return $tblFldObj->Execute();
}
//end Trigger_CheckUnique3 trigger

//start Trigger_CheckUnique4 trigger
//remove this line if you want to edit the code by hand
function Trigger_CheckUnique4(&$tNG) {
  $tblFldObj = new tNG_CheckUnique($tNG);
  $tblFldObj->setTable("planchas");
  $tblFldObj->addFieldName("cedula4");
  $tblFldObj->setErrorMsg("Candidato ya inscrito");
  return $tblFldObj->Execute();
}
//end Trigger_CheckUnique4 trigger

//start Trigger_CheckUnique5 trigger
//remove this line if you want to edit the code by hand
function Trigger_CheckUnique5(&$tNG) {
  $tblFldObj = new tNG_CheckUnique($tNG);
  $tblFldObj->setTable("planchas");
  $tblFldObj->addFieldName("cedula5");
  $tblFldObj->setErrorMsg("Candidato ya inscrito");
  return $tblFldObj->Execute();
}
//end Trigger_CheckUnique5 trigger

//start Trigger_CheckUnique6 trigger
//remove this line if you want to edit the code by hand
function Trigger_CheckUnique6(&$tNG) {
  $tblFldObj = new tNG_CheckUnique($tNG);
  $tblFldObj->setTable("planchas");
  $tblFldObj->addFieldName("cedula6");
  $tblFldObj->setErrorMsg("Candidato ya inscrito");
  return $tblFldObj->Execute();
}
//end Trigger_CheckUnique6 trigger

//start Trigger_CheckUnique7 trigger
//remove this line if you want to edit the code by hand
function Trigger_CheckUnique7(&$tNG) {
  $tblFldObj = new tNG_CheckUnique($tNG);
  $tblFldObj->setTable("planchas");
  $tblFldObj->addFieldName("cedula7");
  $tblFldObj->setErrorMsg("Candidato ya inscrito");
  return $tblFldObj->Execute();
}
//end Trigger_CheckUnique7 trigger

//start Trigger_CheckUnique8 trigger
//remove this line if you want to edit the code by hand
function Trigger_CheckUnique8(&$tNG) {
  $tblFldObj = new tNG_CheckUnique($tNG);
  $tblFldObj->setTable("planchas");
  $tblFldObj->addFieldName("cedula8");
  $tblFldObj->setErrorMsg("Candidato ya inscrito");
  return $tblFldObj->Execute();
}
//end Trigger_CheckUnique8 trigger

//start Trigger_CheckUnique9 trigger
//remove this line if you want to edit the code by hand
function Trigger_CheckUnique9(&$tNG) {
  $tblFldObj = new tNG_CheckUnique($tNG);
  $tblFldObj->setTable("planchas");
  $tblFldObj->addFieldName("cedula9");
  $tblFldObj->setErrorMsg("Candidato ya inscrito");
  return $tblFldObj->Execute();
}
//end Trigger_CheckUnique9 trigger

//start Trigger_CheckUnique10 trigger
//remove this line if you want to edit the code by hand
function Trigger_CheckUnique10(&$tNG) {
  $tblFldObj = new tNG_CheckUnique($tNG);
  $tblFldObj->setTable("planchas");
  $tblFldObj->addFieldName("cedula10");
  $tblFldObj->setErrorMsg("Candidato ya inscrito");
  return $tblFldObj->Execute();
}
//end Trigger_CheckUnique10 trigger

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


$colname_rsCedula = "-1";
if (isset($_GET['cedula'])) {
  $colname_rsCedula = $_GET['cedula'];
}
mysql_select_db($database_junta, $junta);
$query_rsCedula = sprintf("SELECT * FROM registro WHERE cedula = %s", GetSQLValueString($colname_rsCedula, "text"));
$rsCedula = mysql_query($query_rsCedula, $junta) or die(mysql_error());
$row_rsCedula = mysql_fetch_assoc($rsCedula);
$totalRows_rsCedula = mysql_num_rows($rsCedula);


// Make an insert transaction instance
$ins_planchas = new tNG_multipleInsert($conn_junta);
$tNGs->addTransaction($ins_planchas);
// Register triggers
$ins_planchas->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Insert1");
$ins_planchas->registerTrigger("BEFORE", "Trigger_Default_FormValidation", 10, $formValidation);
$ins_planchas->registerTrigger("END", "Trigger_Default_Redirect", 99, "index.php?mod=pasarCedula2&tipo=1");
$ins_planchas->registerTrigger("BEFORE", "Trigger_CheckUnique", 30);
$ins_planchas->registerTrigger("BEFORE", "Trigger_CheckUnique1", 30);
$ins_planchas->registerTrigger("BEFORE", "Trigger_CheckUnique2", 30);
$ins_planchas->registerTrigger("BEFORE", "Trigger_CheckUnique3", 30);
$ins_planchas->registerTrigger("BEFORE", "Trigger_CheckUnique4", 30);
$ins_planchas->registerTrigger("BEFORE", "Trigger_CheckUnique5", 30);
$ins_planchas->registerTrigger("BEFORE", "Trigger_CheckUnique6", 30);
$ins_planchas->registerTrigger("BEFORE", "Trigger_CheckUnique7", 30);
$ins_planchas->registerTrigger("BEFORE", "Trigger_CheckUnique8", 30);
$ins_planchas->registerTrigger("BEFORE", "Trigger_CheckUnique9", 30);
$ins_planchas->registerTrigger("BEFORE", "Trigger_CheckUnique10", 30);
// Add columns
$ins_planchas->setTable("planchas");
$ins_planchas->addColumn("cedula", "NUMERIC_TYPE", "POST", "cedula");
$ins_planchas->addColumn("nombre", "STRING_TYPE", "POST", "nombre");
$ins_planchas->addColumn("correo", "STRING_TYPE", "POST", "correo");
$ins_planchas->addColumn("tipo", "NUMERIC_TYPE", "POST", "tipo", "{GET.tipo}");
$ins_planchas->addColumn("terminos", "NUMERIC_TYPE", "POST", "terminos");
$ins_planchas->addColumn("cedula1", "STRING_TYPE", "POST", "cedula1");
$ins_planchas->addColumn("nombre1", "STRING_TYPE", "POST", "nombre1");
$ins_planchas->addColumn("cedula2", "STRING_TYPE", "POST", "cedula2");
$ins_planchas->addColumn("nombre2", "STRING_TYPE", "POST", "nombre2");
$ins_planchas->addColumn("cedula3", "STRING_TYPE", "POST", "cedula3");
$ins_planchas->addColumn("nombre3", "STRING_TYPE", "POST", "nombre3");
$ins_planchas->addColumn("cedula4", "STRING_TYPE", "POST", "cedula4");
$ins_planchas->addColumn("nombre4", "STRING_TYPE", "POST", "nombre4");
$ins_planchas->addColumn("cedula5", "STRING_TYPE", "POST", "cedula5");
$ins_planchas->addColumn("nombre5", "STRING_TYPE", "POST", "nombre5");
$ins_planchas->addColumn("cedula6", "STRING_TYPE", "POST", "cedula6");
$ins_planchas->addColumn("nombre6", "STRING_TYPE", "POST", "nombre6");
$ins_planchas->addColumn("cedula7", "STRING_TYPE", "POST", "cedula7");
$ins_planchas->addColumn("nombre7", "STRING_TYPE", "POST", "nombre7");
$ins_planchas->addColumn("cedula8", "STRING_TYPE", "POST", "cedula8");
$ins_planchas->addColumn("nombre8", "STRING_TYPE", "POST", "nombre8");
$ins_planchas->addColumn("cedula9", "STRING_TYPE", "POST", "cedula9");
$ins_planchas->addColumn("nombre9", "STRING_TYPE", "POST", "nombre9");
$ins_planchas->addColumn("email1", "STRING_TYPE", "POST", "email1");
$ins_planchas->addColumn("email2", "STRING_TYPE", "POST", "email2");
$ins_planchas->addColumn("cedula10", "STRING_TYPE", "POST", "cedula10");
$ins_planchas->addColumn("nombre10", "STRING_TYPE", "POST", "nombre10");
$ins_planchas->addColumn("email3", "STRING_TYPE", "POST", "email3");
$ins_planchas->addColumn("email4", "STRING_TYPE", "POST", "email4");
$ins_planchas->addColumn("email5", "STRING_TYPE", "POST", "email5");
$ins_planchas->addColumn("email6", "STRING_TYPE", "POST", "email6");
$ins_planchas->addColumn("email7", "STRING_TYPE", "POST", "email7");
$ins_planchas->addColumn("email8", "STRING_TYPE", "POST", "email8");
$ins_planchas->addColumn("email9", "STRING_TYPE", "POST", "email9");
$ins_planchas->addColumn("email10", "STRING_TYPE", "POST", "email10");
$ins_planchas->setPrimaryKey("id", "NUMERIC_TYPE");

// Make an update transaction instance
$upd_planchas = new tNG_multipleUpdate($conn_junta);
$tNGs->addTransaction($upd_planchas);
// Register triggers
$upd_planchas->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Update1");
$upd_planchas->registerTrigger("BEFORE", "Trigger_Default_FormValidation", 10, $formValidation);
$upd_planchas->registerTrigger("END", "Trigger_Default_Redirect", 99, "../includes/nxt/back.php");
$upd_planchas->registerTrigger("BEFORE", "Trigger_CheckUnique", 30);
$upd_planchas->registerTrigger("BEFORE", "Trigger_CheckUnique1", 30);
$upd_planchas->registerTrigger("BEFORE", "Trigger_CheckUnique2", 30);
$upd_planchas->registerTrigger("BEFORE", "Trigger_CheckUnique3", 30);
$upd_planchas->registerTrigger("BEFORE", "Trigger_CheckUnique4", 30);
$upd_planchas->registerTrigger("BEFORE", "Trigger_CheckUnique5", 30);
$upd_planchas->registerTrigger("BEFORE", "Trigger_CheckUnique6", 30);
$upd_planchas->registerTrigger("BEFORE", "Trigger_CheckUnique7", 30);
$upd_planchas->registerTrigger("BEFORE", "Trigger_CheckUnique8", 30);
$upd_planchas->registerTrigger("BEFORE", "Trigger_CheckUnique9", 30);
$upd_planchas->registerTrigger("BEFORE", "Trigger_CheckUnique10", 30);
// Add columns
$upd_planchas->setTable("planchas");
$upd_planchas->addColumn("cedula", "NUMERIC_TYPE", "POST", "cedula");
$upd_planchas->addColumn("nombre", "STRING_TYPE", "POST", "nombre");
$upd_planchas->addColumn("correo", "STRING_TYPE", "POST", "correo");
$upd_planchas->addColumn("tipo", "NUMERIC_TYPE", "POST", "tipo");
$upd_planchas->addColumn("cedula1", "STRING_TYPE", "POST", "cedula1");
$upd_planchas->addColumn("nombre1", "STRING_TYPE", "POST", "nombre1");
$upd_planchas->addColumn("cedula2", "STRING_TYPE", "POST", "cedula2");
$upd_planchas->addColumn("nombre2", "STRING_TYPE", "POST", "nombre2");
$upd_planchas->addColumn("cedula3", "STRING_TYPE", "POST", "cedula3");
$upd_planchas->addColumn("nombre3", "STRING_TYPE", "POST", "nombre3");
$upd_planchas->addColumn("cedula4", "STRING_TYPE", "POST", "cedula4");
$upd_planchas->addColumn("nombre4", "STRING_TYPE", "POST", "nombre4");
$upd_planchas->addColumn("cedula5", "STRING_TYPE", "POST", "cedula5");
$upd_planchas->addColumn("nombre5", "STRING_TYPE", "POST", "nombre5");
$upd_planchas->addColumn("cedula6", "STRING_TYPE", "POST", "cedula6");
$upd_planchas->addColumn("nombre6", "STRING_TYPE", "POST", "nombre6");
$upd_planchas->addColumn("cedula7", "STRING_TYPE", "POST", "cedula7");
$upd_planchas->addColumn("nombre7", "STRING_TYPE", "POST", "nombre7");
$upd_planchas->addColumn("cedula8", "STRING_TYPE", "POST", "cedula8");
$upd_planchas->addColumn("nombre8", "STRING_TYPE", "POST", "nombre8");
$upd_planchas->addColumn("cedula9", "STRING_TYPE", "POST", "cedula9");
$upd_planchas->addColumn("nombre9", "STRING_TYPE", "POST", "nombre9");
$upd_planchas->addColumn("email1", "STRING_TYPE", "POST", "email1");
$upd_planchas->addColumn("email2", "STRING_TYPE", "POST", "email2");
$upd_planchas->addColumn("cedula10", "STRING_TYPE", "POST", "cedula10");
$upd_planchas->addColumn("nombre10", "STRING_TYPE", "POST", "nombre10");
$upd_planchas->addColumn("email3", "STRING_TYPE", "POST", "email3");
$upd_planchas->addColumn("email4", "STRING_TYPE", "POST", "email4");
$upd_planchas->addColumn("email5", "STRING_TYPE", "POST", "email5");
$upd_planchas->addColumn("email6", "STRING_TYPE", "POST", "email6");
$upd_planchas->addColumn("email7", "STRING_TYPE", "POST", "email7");
$upd_planchas->addColumn("email8", "STRING_TYPE", "POST", "email8");
$upd_planchas->addColumn("email9", "STRING_TYPE", "POST", "email9");
$upd_planchas->addColumn("email10", "STRING_TYPE", "POST", "email10");
$upd_planchas->setPrimaryKey("id", "NUMERIC_TYPE", "GET", "id");

// Make an instance of the transaction object
$del_planchas = new tNG_multipleDelete($conn_junta);
$tNGs->addTransaction($del_planchas);
// Register triggers
$del_planchas->registerTrigger("STARTER", "Trigger_Default_Starter", 1, "POST", "KT_Delete1");
$del_planchas->registerTrigger("END", "Trigger_Default_Redirect", 99, "../includes/nxt/back.php");
// Add columns
$del_planchas->setTable("planchas");
$del_planchas->setPrimaryKey("id", "NUMERIC_TYPE", "GET", "id");

// Execute all the registered transactions
$tNGs->executeTransactions();

// Get the transaction recordset
$rsplanchas = $tNGs->getRecordset("planchas");
$row_rsplanchas = mysql_fetch_assoc($rsplanchas);
$totalRows_rsplanchas = mysql_num_rows($rsplanchas);
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Documento sin t&iacute;tulo</title>
<link href="../includes/skins/mxkollection3.css" rel="stylesheet" type="text/css" media="all" />
<script src="../includes/common/js/base.js" type="text/javascript"></script>
<script src="../includes/common/js/utility.js" type="text/javascript"></script>
<script src="../includes/skins/style.js" type="text/javascript"></script>
<?php echo $tNGs->displayValidationRules();?>
<script src="../includes/nxt/scripts/form.js" type="text/javascript"></script>
<script src="../includes/nxt/scripts/form.js.php" type="text/javascript"></script>
<script type="text/javascript">
$NXT_FORM_SETTINGS = {
  duplicate_buttons: false,
  show_as_grid: false,
  merge_down_value: false
}
</script>
<link href="../estilosSWBBVA.css" rel="stylesheet" type="text/css" />

<script language="javascript">
	function consulta(i){
		cedula=document.getElementById('cedula'+i+'_1').value;
		var d = new Date();
		var n = d.getTime(); 
		document.getElementById('frameConsulta1').src="consulta2.php?cedula="+cedula+"&i="+i+"&f="+n;
		
		validar();
		
	}
	function retorno(nombre,i){
		if(nombre!=''){
			document.getElementById('nombre'+i+'_1').value=nombre;
		}else{
			document.getElementById('nombre'+i+'_1').value='';
		}
	}
</script>

<script language="javascript">
function validar(){
	var cedula = '';
	for(i=1;i<=10;i++){
		cedula=document.getElementById('cedula'+i+'_1').value;
		for(j=1;j<=10;j++){
			cedula2 = document.getElementById('cedula'+j+'_1').value;
			if(cedula==cedula2 && i!=j){
				document.getElementById('cedula'+j+'_1').value = '';
			}
		}
	}
}
</script>

</head>

<body>
<iframe id="frameConsulta1" src="" style="display:none;"></iframe>

<div align="left" class="junta_titulo2">
<?php if($_GET['tipo']==''){ ?>
SELECCIONE EL TIPO DE CARGO QUE DESEA POSTULAR
<?php }else{?>
INSCRIPCI&Oacute;N PLANCHA JUNTA DIRECTIVA
<?php }?>
</div><br /><br />

<table border="0" align="center" cellpadding="0" cellspacing="0">
  <?php 
// Show IF Conditional region5 
if (@$_GET['tipo'] == "") {
?>
    <tr>
      <td>
      
<div align="center" class="autorizo3" style="display:none;">Seleccione el tipo de plancha que desea postular</div> <br />
<br />
     
      
      <div align="center">
      <a href="index.php?mod=plancha&amp;cedula=<?php echo $_GET['cedula'] ?>&amp;tipo=1" class="junta_boton">Junta directiva</a> &nbsp; <a href="index.php?mod=registro&amp;cedula=<?php echo $_GET['cedula'] ?>&amp;tipo=2" class="junta_boton">Comit&eacute; de control social</a>&nbsp; <a href="index.php?mod=registro&amp;cedula=<?php echo $_GET['cedula'] ?>&amp;tipo=3" class="junta_boton">Comit&eacute; de apelaciones</a></div></td>
    </tr>
    <?php } 
// endif Conditional region5
?>
  <?php 
// Show IF Conditional region6 
if ($_GET['tipo'] != "") {
?>
    <tr>
      <td>&nbsp;

<div align="center" class="contenidosBlanco" style="display:none;">Presentada por: <?php echo $row_rsCedula['cedula']; ?> &nbsp;&nbsp;&nbsp;Nombre: <?php echo $row_rsCedula['nombre']; ?></div>

    <div class="KT_tng">
            <h1 style="display:none;">
              <?php 
// Show IF Conditional region1 
if (@$_GET['id'] == "") {
?>
                <?php echo NXT_getResource("Insert_FH"); ?>
                <?php 
// else Conditional region1
} else { ?>
                <?php echo NXT_getResource("Update_FH"); ?>
                <?php } 
// endif Conditional region1
?>
              Planchas </h1>
            <div class="KT_tngform">
              <form method="post" id="form1" action="<?php echo KT_escapeAttribute(KT_getFullUri()); ?>">
                <?php $cnt1 = 0; ?>
                <?php do { ?>
                  <?php $cnt1++; ?>
<?php 
// Show IF Conditional region1 
if (@$totalRows_rsplanchas > 1) {
?>
                    <h2><?php echo NXT_getResource("Record_FH"); ?> <?php echo $cnt1; ?></h2>
                    <?php } 
// endif Conditional region1
?>
                  <table cellpadding="2" cellspacing="0" class="KT_tngtable">
                    
<tr>
  <td colspan="4" class="KT_th">Presentada por:</td>
  </tr>
<tr>
  <td class="KT_th"><label for="cedula_<?php echo $cnt1; ?>">C&eacute;dula:</label></td>
  <td><input type="text" name="cedula_<?php echo $cnt1; ?>" id="cedula_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsplanchas['cedula']); ?>" size="32" maxlength="50" onchange="consulta('');" onkeyup="consulta('');" />
      <?php echo $tNGs->displayFieldHint("cedula");?> <?php echo $tNGs->displayFieldError("planchas", "cedula", $cnt1); ?> </td>
  <td class="KT_th"><label for="cedula_<?php echo $cnt1; ?>">Nombre:</label></td>
  <td><input type="text" name="nombre_<?php echo $cnt1; ?>" id="nombre_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsplanchas['nombre']); ?>" size="32" maxlength="50" readonly="readonly" />
      <?php echo $tNGs->displayFieldHint("nombre");?> <?php echo $tNGs->displayFieldError("planchas", "nombre", $cnt1); ?> </td>
</tr>
<tr>
  <td class="KT_th"><label for="correo_<?php echo $cnt1; ?>">Correo:</label></td>
  <td><input type="text" name="correo_<?php echo $cnt1; ?>" id="correo_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsplanchas['correo']); ?>" size="32" maxlength="50" />
      <?php echo $tNGs->displayFieldHint("correo");?> <?php echo $tNGs->displayFieldError("planchas", "correo", $cnt1); ?> </td>
  <td class="KT_th">&nbsp;</td>
  <td>&nbsp;</td>
</tr>
<tr>
  <td class="KT_th">&nbsp;</td>
  <td>&nbsp;</td>
  <td class="KT_th">&nbsp;</td>
  <td>&nbsp;</td>
</tr>
<tr>
  <td colspan="2" class="KT_th">PRINCIPALES</td>
  <td colspan="2" class="KT_th">SUPLENTES</td>
  </tr>
<tr>
  <td class="KT_th"><label for="cedula1_<?php echo $cnt1; ?>">Identificaci&oacute;n:</label></td>
  <td><input type="text" name="cedula1_<?php echo $cnt1; ?>" id="cedula1_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsplanchas['cedula1']); ?>" size="32" maxlength="50" onchange="consulta('1');" onkeyup="consulta('1');" />
      <?php echo $tNGs->displayFieldHint("cedula1");?> <?php echo $tNGs->displayFieldError("planchas", "cedula1", $cnt1); ?> </td>
  <td class="KT_th"><label for="cedula6_<?php echo $cnt1; ?>">Identificaci&oacute;n:</label></td>
  <td><input type="text" name="cedula6_<?php echo $cnt1; ?>" id="cedula6_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsplanchas['cedula6']); ?>" size="32" maxlength="50" onchange="consulta('6');" onkeyup="consulta('6');" />
      <?php echo $tNGs->displayFieldHint("cedula6");?> <?php echo $tNGs->displayFieldError("planchas", "cedula6", $cnt1); ?> </td>
</tr>
<tr>
  <td class="KT_th"><label for="nombre1_<?php echo $cnt1; ?>">Nombre y apellidos:</label></td>
  <td><input type="text" name="nombre1_<?php echo $cnt1; ?>" id="nombre1_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsplanchas['nombre1']); ?>" size="32" maxlength="200" readonly="readonly" />
      <?php echo $tNGs->displayFieldHint("nombre1");?> <?php echo $tNGs->displayFieldError("planchas", "nombre1", $cnt1); ?> </td>
  <td class="KT_th"><label for="nombre6_<?php echo $cnt1; ?>">Nombre y apellidos:</label></td>
  <td><input type="text" name="nombre6_<?php echo $cnt1; ?>" id="nombre6_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsplanchas['nombre6']); ?>" size="32" maxlength="200" readonly="readonly" />
      <?php echo $tNGs->displayFieldHint("nombre6");?> <?php echo $tNGs->displayFieldError("planchas", "nombre6", $cnt1); ?> </td>
</tr>
<tr>
  <td class="KT_th"><label for="email1_<?php echo $cnt1; ?>">Correo electr&oacute;nico:</label></td>
  <td><input type="text" name="email1_<?php echo $cnt1; ?>" id="email1_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsplanchas['email1']); ?>" size="32" />
      <?php echo $tNGs->displayFieldHint("email1");?> <?php echo $tNGs->displayFieldError("planchas", "email1", $cnt1); ?> </td>
  <td class="KT_th"><label for="email6_<?php echo $cnt1; ?>">Correo electr&oacute;nico:</label></td>
  <td><input type="text" name="email6_<?php echo $cnt1; ?>" id="email6_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsplanchas['email6']); ?>" size="32" />
      <?php echo $tNGs->displayFieldHint("email6");?> <?php echo $tNGs->displayFieldError("planchas", "email6", $cnt1); ?> </td>
</tr>
<tr>
  <td class="KT_th">&nbsp;</td>
  <td>&nbsp;</td>
  <td class="KT_th">&nbsp;</td>
  <td>&nbsp;</td>
</tr>
<tr>
  <td class="KT_th"><label for="cedula2_<?php echo $cnt1; ?>">Identificaci&oacute;n:</label></td>
  <td><input type="text" name="cedula2_<?php echo $cnt1; ?>" id="cedula2_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsplanchas['cedula2']); ?>" size="32" maxlength="50" onchange="consulta('2');" onkeyup="consulta('2');" />
      <?php echo $tNGs->displayFieldHint("cedula2");?> <?php echo $tNGs->displayFieldError("planchas", "cedula2", $cnt1); ?> </td>
  <td class="KT_th"><label for="cedula7_<?php echo $cnt1; ?>">Identificaci&oacute;n:</label></td>
  <td><input type="text" name="cedula7_<?php echo $cnt1; ?>" id="cedula7_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsplanchas['cedula7']); ?>" size="32" maxlength="50" onchange="consulta('7');" onkeyup="consulta('7');" />
      <?php echo $tNGs->displayFieldHint("cedula7");?> <?php echo $tNGs->displayFieldError("planchas", "cedula7", $cnt1); ?> </td>
</tr>
<tr>
  <td class="KT_th"><label for="nombre2_<?php echo $cnt1; ?>">Nombre y apellidos:</label></td>
  <td><input type="text" name="nombre2_<?php echo $cnt1; ?>" id="nombre2_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsplanchas['nombre2']); ?>" size="32" maxlength="200" readonly="readonly" />
      <?php echo $tNGs->displayFieldHint("nombre2");?> <?php echo $tNGs->displayFieldError("planchas", "nombre2", $cnt1); ?> </td>
  <td class="KT_th"><label for="nombre7_<?php echo $cnt1; ?>">Nombre y apellidos:</label></td>
  <td><input type="text" name="nombre7_<?php echo $cnt1; ?>" id="nombre7_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsplanchas['nombre7']); ?>" size="32" maxlength="200"  readonly="readonly" />
      <?php echo $tNGs->displayFieldHint("nombre7");?> <?php echo $tNGs->displayFieldError("planchas", "nombre7", $cnt1); ?> </td>
</tr>
<tr>
  <td class="KT_th"><label for="email2_<?php echo $cnt1; ?>">Correo electr&oacute;nico:</label></td>
  <td><input type="text" name="email2_<?php echo $cnt1; ?>" id="email2_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsplanchas['email2']); ?>" size="32" />
      <?php echo $tNGs->displayFieldHint("email2");?> <?php echo $tNGs->displayFieldError("planchas", "email2", $cnt1); ?> </td>
  <td class="KT_th"><label for="email7_<?php echo $cnt1; ?>">Correo electr&oacute;nico:</label></td>
  <td><input type="text" name="email7_<?php echo $cnt1; ?>" id="email7_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsplanchas['email7']); ?>" size="32" />
      <?php echo $tNGs->displayFieldHint("email7");?> <?php echo $tNGs->displayFieldError("planchas", "email7", $cnt1); ?> </td>
</tr>
<tr>
  <td class="KT_th">&nbsp;</td>
  <td>&nbsp;</td>
  <td class="KT_th">&nbsp;</td>
  <td>&nbsp;</td>
</tr>
<tr>
  <td class="KT_th"><label for="cedula3_<?php echo $cnt1; ?>">Identificaci&oacute;n:</label></td>
  <td><input type="text" name="cedula3_<?php echo $cnt1; ?>" id="cedula3_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsplanchas['cedula3']); ?>" size="32" maxlength="50" onchange="consulta('3');" onkeyup="consulta('3');" />
      <?php echo $tNGs->displayFieldHint("cedula3");?> <?php echo $tNGs->displayFieldError("planchas", "cedula3", $cnt1); ?> </td>
  <td class="KT_th"><label for="cedula8_<?php echo $cnt1; ?>">Identificaci&oacute;n:</label></td>
  <td><input type="text" name="cedula8_<?php echo $cnt1; ?>" id="cedula8_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsplanchas['cedula8']); ?>" size="32" maxlength="50" onchange="consulta('8');" onkeyup="consulta('8');" />
      <?php echo $tNGs->displayFieldHint("cedula8");?> <?php echo $tNGs->displayFieldError("planchas", "cedula8", $cnt1); ?> </td>
</tr>
<tr>
  <td class="KT_th"><label for="nombre3_<?php echo $cnt1; ?>">Nombre y apellidos:</label></td>
  <td><input type="text" name="nombre3_<?php echo $cnt1; ?>" id="nombre3_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsplanchas['nombre3']); ?>" size="32" maxlength="200" readonly="readonly" />
      <?php echo $tNGs->displayFieldHint("nombre3");?> <?php echo $tNGs->displayFieldError("planchas", "nombre3", $cnt1); ?> </td>
  <td class="KT_th"><label for="nombre8_<?php echo $cnt1; ?>">Nombre y apellidos:</label></td>
  <td><input type="text" name="nombre8_<?php echo $cnt1; ?>" id="nombre8_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsplanchas['nombre8']); ?>" size="32" maxlength="200" readonly="readonly" />
      <?php echo $tNGs->displayFieldHint("nombre8");?> <?php echo $tNGs->displayFieldError("planchas", "nombre8", $cnt1); ?> </td>
</tr>
<tr>
  <td class="KT_th"><label for="email3_<?php echo $cnt1; ?>">Correo electr&oacute;nico:</label></td>
  <td><input type="text" name="email3_<?php echo $cnt1; ?>" id="email3_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsplanchas['email3']); ?>" size="32" />
      <?php echo $tNGs->displayFieldHint("email3");?> <?php echo $tNGs->displayFieldError("planchas", "email3", $cnt1); ?> </td>
  <td class="KT_th"><label for="email8_<?php echo $cnt1; ?>">Correo electr&oacute;nico:</label></td>
  <td><input type="text" name="email8_<?php echo $cnt1; ?>" id="email8_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsplanchas['email8']); ?>" size="32" />
      <?php echo $tNGs->displayFieldHint("email8");?> <?php echo $tNGs->displayFieldError("planchas", "email8", $cnt1); ?> </td>
</tr>
<tr>
  <td class="KT_th">&nbsp;</td>
  <td>&nbsp;</td>
  <td class="KT_th">&nbsp;</td>
  <td>&nbsp;</td>
</tr>
<tr>
  <td class="KT_th"><label for="cedula4_<?php echo $cnt1; ?>">Identificaci&oacute;n:</label></td>
  <td><input type="text" name="cedula4_<?php echo $cnt1; ?>" id="cedula4_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsplanchas['cedula4']); ?>" size="32" maxlength="50" onchange="consulta('4');" onkeyup="consulta('4');" />
      <?php echo $tNGs->displayFieldHint("cedula4");?> <?php echo $tNGs->displayFieldError("planchas", "cedula4", $cnt1); ?> </td>
  <td class="KT_th"><label for="cedula9_<?php echo $cnt1; ?>">Identificaci&oacute;n:</label></td>
  <td><input type="text" name="cedula9_<?php echo $cnt1; ?>" id="cedula9_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsplanchas['cedula9']); ?>" size="32" maxlength="50" onchange="consulta('9');" onkeyup="consulta('9');" />
      <?php echo $tNGs->displayFieldHint("cedula9");?> <?php echo $tNGs->displayFieldError("planchas", "cedula9", $cnt1); ?> </td>
</tr>
<tr>
  <td class="KT_th"><label for="nombre4_<?php echo $cnt1; ?>">Nombre y apellidos:</label></td>
  <td><input type="text" name="nombre4_<?php echo $cnt1; ?>" id="nombre4_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsplanchas['nombre4']); ?>" size="32" maxlength="200" readonly="readonly" />
      <?php echo $tNGs->displayFieldHint("nombre4");?> <?php echo $tNGs->displayFieldError("planchas", "nombre4", $cnt1); ?> </td>
  <td class="KT_th"><label for="nombre9_<?php echo $cnt1; ?>">Nombre y apellidos:</label></td>
  <td><input type="text" name="nombre9_<?php echo $cnt1; ?>" id="nombre9_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsplanchas['nombre9']); ?>" size="32" maxlength="200" readonly="readonly" />
      <?php echo $tNGs->displayFieldHint("nombre9");?> <?php echo $tNGs->displayFieldError("planchas", "nombre9", $cnt1); ?> </td>
</tr>
<tr>
  <td class="KT_th"><label for="email4_<?php echo $cnt1; ?>">Correo electr&oacute;nico:</label></td>
  <td><input type="text" name="email4_<?php echo $cnt1; ?>" id="email4_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsplanchas['email4']); ?>" size="32" />
      <?php echo $tNGs->displayFieldHint("email4");?> <?php echo $tNGs->displayFieldError("planchas", "email4", $cnt1); ?> </td>
  <td class="KT_th"><label for="email9_<?php echo $cnt1; ?>">Correo electr&oacute;nico:</label></td>
  <td><input type="text" name="email9_<?php echo $cnt1; ?>" id="email9_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsplanchas['email9']); ?>" size="32" />
      <?php echo $tNGs->displayFieldHint("email9");?> <?php echo $tNGs->displayFieldError("planchas", "email9", $cnt1); ?> </td>
</tr>
<tr>
  <td class="KT_th">&nbsp;</td>
  <td>&nbsp;</td>
  <td class="KT_th">&nbsp;</td>
  <td>&nbsp;</td>
</tr>
<tr>
  <td class="KT_th"><label for="cedula5_<?php echo $cnt1; ?>">Identificaci&oacute;n:</label></td>
  <td><input type="text" name="cedula5_<?php echo $cnt1; ?>" id="cedula5_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsplanchas['cedula5']); ?>" size="32" maxlength="50" onchange="consulta('5');" onkeyup="consulta('5');" />
      <?php echo $tNGs->displayFieldHint("cedula5");?> <?php echo $tNGs->displayFieldError("planchas", "cedula5", $cnt1); ?> </td>
  <td class="KT_th"><label for="cedula10_<?php echo $cnt1; ?>">Identificaci&oacute;n:</label></td>
  <td><input type="text" name="cedula10_<?php echo $cnt1; ?>" id="cedula10_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsplanchas['cedula10']); ?>" size="32" maxlength="50" onchange="consulta('10');" onkeyup="consulta('10');" />
      <?php echo $tNGs->displayFieldHint("cedula10");?> <?php echo $tNGs->displayFieldError("planchas", "cedula10", $cnt1); ?> </td>
</tr>
<tr>
  <td class="KT_th"><label for="nombre5_<?php echo $cnt1; ?>">Nombre y apellidos:</label></td>
  <td><input type="text" name="nombre5_<?php echo $cnt1; ?>" id="nombre5_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsplanchas['nombre5']); ?>" size="32" maxlength="200" readonly="readonly" />
      <?php echo $tNGs->displayFieldHint("nombre5");?> <?php echo $tNGs->displayFieldError("planchas", "nombre5", $cnt1); ?> </td>
  <td class="KT_th"><label for="nombre10_<?php echo $cnt1; ?>">Nombre y apellidos:</label></td>
  <td><input type="text" name="nombre10_<?php echo $cnt1; ?>" id="nombre10_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsplanchas['nombre10']); ?>" size="32" maxlength="200" readonly="readonly" />
      <?php echo $tNGs->displayFieldHint("nombre10");?> <?php echo $tNGs->displayFieldError("planchas", "nombre10", $cnt1); ?> </td>
</tr>
<tr>
  <td class="KT_th"><label for="email5_<?php echo $cnt1; ?>">Correo electr&oacute;nico:</label></td>
  <td><input type="text" name="email5_<?php echo $cnt1; ?>" id="email5_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsplanchas['email5']); ?>" size="32" />
      <?php echo $tNGs->displayFieldHint("email5");?> <?php echo $tNGs->displayFieldError("planchas", "email5", $cnt1); ?> </td>
  <td class="KT_th"><label for="email10_<?php echo $cnt1; ?>">Correo electr&oacute;nico:</label></td>
  <td><input type="text" name="email10_<?php echo $cnt1; ?>" id="email10_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsplanchas['email10']); ?>" size="32" />
      <?php echo $tNGs->displayFieldHint("email10");?> <?php echo $tNGs->displayFieldError("planchas", "email10", $cnt1); ?> </td>
</tr>
<tr>
  <td class="KT_th">&nbsp;</td>
  <td>&nbsp;</td>
  <td class="KT_th">&nbsp;</td>
  <td>&nbsp;</td>
</tr>
<tr>
  <td class="KT_th"><label for="terminos_<?php echo $cnt1; ?>">Aceptaci&oacute;n:</label></td>
  <td colspan="3">
      <input  <?php if (!(strcmp(KT_escapeAttribute($row_rsplanchas['terminos']),"1"))) {echo "checked";} ?> type="checkbox" name="terminos_<?php echo $cnt1; ?>" id="terminos_<?php echo $cnt1; ?>" value="1" />
      <?php echo $tNGs->displayFieldError("registro", "terminos", $cnt1); ?> 

<div align="justify" style="width:600px; white-space: normal;">
Acepto la postulaci&oacute;n a los cargos

              </div>


</td>
  </tr>

<?php 
// Show IF Conditional show_cedula_on_update_only 
if (@$_GET['id'] != "") {
?>
  
  
  <?php } 
// endif Conditional show_cedula_on_update_only
?>
                </table>
<input type="hidden" name="kt_pk_planchas_<?php echo $cnt1; ?>" class="id_field" value="<?php echo KT_escapeAttribute($row_rsplanchas['kt_pk_planchas']); ?>" />
                  
                  <input type="hidden" name="tipo_<?php echo $cnt1; ?>" id="tipo_<?php echo $cnt1; ?>" value="<?php echo KT_escapeAttribute($row_rsplanchas['tipo']); ?>" />
                  <?php } while ($row_rsplanchas = mysql_fetch_assoc($rsplanchas)); ?>
                <div class="KT_bottombuttons">
                  <div>
                    <?php 
      // Show IF Conditional region1
      if (@$_GET['id'] == "") {
      ?>
                    <input type="submit" name="KT_Insert1" id="KT_Insert1" value="ENVIAR" class="junta_boton" />
                      <?php 
      // else Conditional region1
      } else { ?>
                      <input type="submit" name="KT_Update1" value="<?php echo NXT_getResource("Update_FB"); ?>" />
                      <?php 
// Show IF Conditional region8 
if (1 == 0) {
?>
                        <input type="submit" name="KT_Delete1" value="<?php echo NXT_getResource("Delete_FB"); ?>" onclick="return confirm('<?php echo NXT_getResource("Are you sure?"); ?>');" />
                        <?php } 
// endif Conditional region8
?>
                      <?php }
      // endif Conditional region1
      ?>
                    <?php 
// Show IF Conditional region4 
if (1 == 0) {
?>
                      <input type="button" name="KT_Cancel1" value="<?php echo NXT_getResource("Cancel_FB"); ?>" onclick="return UNI_navigateCancel(event, '../includes/nxt/back.php')" />
                      <?php } 
// endif Conditional region4
?>
                  </div>
                </div>
              </form>
            </div>
            <br class="clearfixplain" />
        </div>
        <p>&nbsp;</p></td>
    </tr>
    <?php } 
// endif Conditional region6
?>
</table>

<?php if($_GET['mod']!=''){ ?>
<div style="height:20px;"></div>
<div align="center"><a href="index.php" class="junta_boton">Regresar</a></div>
<?php } ?>

<?php if ($totalRows_rsCedula==0){ ?>
<script type="text/javascript">
//window.location='index.php';
</script>
<?php }?>

<script type="text/javascript">
//consulta('');
</script>

</body>
</html>
<?php
mysql_free_result($rsCedula);
?>
