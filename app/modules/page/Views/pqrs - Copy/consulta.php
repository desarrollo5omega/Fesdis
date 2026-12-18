<div class="container somos">
    <div class="row">
        <div class="col-lg-12 caja-contenido-simple">
            <h2>Sistema PQRSF</h2>
        </div>
        <div>El Sistema de Peticiones, Quejas, Reclamos y Sugerencias (PQRSF) es una herramienta que nos permite conocer las inquietudes y manifestaciones que tienen nuestros asociados para que tengamos la oportunidad de fortalecer nuestro servicio y seguir en el camino hacia la excelencia operativa.</div>
    </div>
</div>

<style>
    .campo{
        background:#EAEAEA;
        border:2px solid white;
        border-radius:15px;
        padding:7px;
        min-width: 300px;
        margin:10px;
        -webkit-box-shadow: 0px 2px 5px 0px rgba(0,0,0,0.45);
        -moz-box-shadow: 0px 2px 5px 0px rgba(0,0,0,0.45);
        box-shadow: 0px 2px 5px 0px rgba(0,0,0,0.45);

    }
    .titulo_consulta{
        color:#299BDA;
        font-size:20px;
        font-weight:bold;
    }
    .btn-azul{
        background:#299BDA;
        color:#FFFFFF;
        font-weight:bold;
        border-radius:15px;
    }
    
    .caja_solicitud{
        background:#EAEAEA;
        border:2px solid white;
        border-radius:15px;
        padding:25px;
        margin:10px;
        -webkit-box-shadow: 0px 2px 5px 0px rgba(0,0,0,0.45);
        -moz-box-shadow: 0px 2px 5px 0px rgba(0,0,0,0.45);
        box-shadow: 0px 2px 5px 0px rgba(0,0,0,0.45);
    }  
    
    .titulo_tabla{
        background:#299BDA;
        color: #FFFFFF;
        font-weight:bold;
        line-height:30px;
        padding:5px;
    }
    .titulo_tabla2{
        background:#FFFFFF;
        font-weight:bold;
        line-height:30px;
        padding:5px;
    }    
    
</style>

<div class="container caja-contenido-simple">
	<div class="row">
	    <div class="col-lg-12 mb-2"><h4>Consultar solicitud</h4></div>
	    <div class="col-12 text-center">
	        <form id="formulario_consulta" method="post" action="">
	            <div class="titulo_consulta mb-3">Consulta aquí por<br>N° de radicado o por N° de documento</div>
	            N° de radicado<br>
	            <input type="number" value="<?php echo $this->consecutivo; ?>" min="0" name="consecutivo" placeholder="Consecutivo de radicado" style="text-align:center" class="form-control1 campo"> 
	            <br>
	            No de documento<br>
	            <input type="number" value="<?php echo $this->documento; ?>" min="0" name="documento" placeholder="Documento de identidad" style="text-align:center" class="form-control1 campo">
	            
	           <br>
	           <button type="button" class="btn btn-azul mt-3 g-recaptcha"  
        data-sitekey="6Ld0uaApAAAAAP_XAuDwqLfqHPnAJRkLZnVGiJnI" 
        data-callback='onSubmit' 
        data-action='submit'>CONSULTAR</button>
	        </form>
	    </div>
	    
	    <?php if(count($this->solicitudes)>0){ ?>
	        <?php foreach($this->solicitudes as $pqrs){ ?>
    	    <div class="col-12 text-left mt-3 caja_solicitud">
        		<table  cellspacing="0" cellpadding="3" width="100%">
                	<tr>
                	    <td width="30%"><div class="titulo_tabla"><b>Documento: </b></div></td>
                	    <td><div class="titulo_tabla2"><?php echo $pqrs->pqr_documento; ?></div></td>
                	<tr>
                	<tr>
                	    <td><div class="titulo_tabla"><b>Nombre: </b></div></td>
                	    <td><div class="titulo_tabla2"><?php echo $pqrs->pqr_nombre; ?></div></td>
                	<tr>
                	<tr>
                	    <td><div class="titulo_tabla"><b>Dependencia: </b></div></td>
                	    <td><div class="titulo_tabla2"><?php echo $pqrs->pqr_dependencia; ?>&nbsp;</div></td>
                	<tr>		    
                	<tr>
                	    <td><div class="titulo_tabla"><b>Correo: </b></div></td>
                	    <td><div class="titulo_tabla2"><?php echo $pqrs->pqr_correo; ?></div></td>
                	<tr>
                	<tr>
                	    <td><div class="titulo_tabla"><b>Celular: </b></div></td>
                	    <td><div class="titulo_tabla2"><?php echo $pqrs->pqr_telefono; ?></div></td>
                	<tr>
                	<tr>
                	    <td><div class="titulo_tabla"><b>Fecha solicitud: </b></div></td>
                	    <td><div class="titulo_tabla2"><?php echo $pqrs->pqr_fecha; ?></div></td>
                	<tr>
                	<tr>
                	    <td><div class="titulo_tabla"><b>Tipo: </b></div></td>
                	    <td><div class="titulo_tabla2"><?php echo $this->list_pqr_tipo[$pqrs->pqr_tipo]; ?></div></td>
                	<tr>
                	<tr>
                	    <td><div class="titulo_tabla"><b>Consecutivo: </b></div></td>
                	    <td><div class="titulo_tabla2"><?php echo $pqrs->pqr_id; ?></div></td>
                	<tr>
                	<tr>
                	    <td><div class="titulo_tabla"><b>Mensaje: </b></div></td>
                	    <td><div class="titulo_tabla2"><?php echo $pqrs->pqr_mensaje; ?></div></td>
                	<tr>

                	<tr>
                	    <td><div class="titulo_tabla"><b>Estado: </b></div></td>
                	    <td><div class="titulo_tabla2"><?php echo $this->list_pqr_estado[$pqrs->pqr_estado]; ?></td>
                	<tr>                	    
                	
                	<?php if($pqrs->ultimo->seguimiento_enviar=="1"){ ?>    
                	<tr>
                	    <td><div class="titulo_tabla"><b>Fecha respuesta: </b></div></td>
                	    <td><div class="titulo_tabla2"><?php echo $pqrs->ultimo->seguimiento_fecha_envio; ?></div></td>
                	<tr>
                	<tr>
                	    <td><div class="titulo_tabla"><b>Usuario / &Aacute;rea: </b></div></td>
                	    <td><div class="titulo_tabla2"><?php echo $this->list_pqr_quien[$pqrs->ultimo->seguimiento_quien]; ?></div></td>
                	<tr>
                	<tr>
                	    <td><div class="titulo_tabla"><b>Respuesta: </b></div></td>
                	    <td><div class="titulo_tabla2"><?php echo $pqrs->ultimo->seguimiento_seguimiento; ?></div></td>
                	<tr> 
                	<?php } ?>
                	    		    
                </table>
    	    </div>
    	    <?php }?>
	   <?php }else{ ?>
	        <?php if($_POST['documento']!="" or $_POST['consecutivo']!=""){ ?>
	            <div class="col-12 text-center mt-3">Solicitud no encontrada</div>
	        <?php } ?>
	   <?php }?>
	</div>
</div>

 <script>
   function onSubmit(token) {
     document.getElementById("formulario_consulta").submit();
   }
 </script>

