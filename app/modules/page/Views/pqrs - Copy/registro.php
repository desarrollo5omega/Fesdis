<div class="container somos">
    <div class="row">
        <div class="col-lg-12 caja-contenido-simple">
            <h2>Sistema PQRSF</h2>
        </div>
        <div>El Sistema de Peticiones, Quejas, Reclamos y Sugerencias (PQRSF) es una herramienta que nos permite conocer las inquietudes y manifestaciones que tienen nuestros asociados para que tengamos la oportunidad de fortalecer nuestro servicio y seguir en el camino hacia la excelencia operativa.</div>
    </div>
</div>

<div class="container caja-contenido-simple">
	<form id="formulario_registro" class="text-left" enctype="multipart/form-data" method="post" action="/page/pqrs/guardar" data-bs-toggle="validator">
		<div class="content-dashboard">

			<div class="row">
			    <div class="col-lg-12 mb-2"><h4>Registrar solicitud</h4></div>
				<div class="col-lg-4 mb-3">
					<label for="pqr_documento"  class="form-label">Documento de identificación (*)</label>
					<div class="input-group">
	
						<input type="text" value="<?php if($this->content->pqr_documento!=""){ echo $this->content->pqr_documento; } else { echo $_SESSION['kt_login_user']; } ?>" name="pqr_documento" id="pqr_documento" class="form-control contact" required  >
					</div>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-lg-8 mb-3">
					<label for="pqr_nombre"  class="form-label">Nombres y apellidos (*)</label>
					<div class="input-group">

						<input type="text" value="<?php if($this->content->pqr_nombre!=""){ echo $this->content->pqr_nombre; } else { echo $_SESSION['kt_login_name']; } ?>" name="pqr_nombre" id="pqr_nombre" class="form-control contact" required  >
					</div>
					<div class="help-block with-errors"></div>
				</div>

				<div class="col-lg-4 mb-3">
					<label for="pqr_dependencia"  class="form-label">Dependencia (*)</label>
					<div class="input-group">

						<input type="text" value="<?= $this->content->pqr_dependencia; ?>" name="pqr_dependencia" id="pqr_dependencia" class="form-control contact" required  >
					</div>
					<div class="help-block with-errors"></div>
				</div>				
				
				<div class="col-lg-4 mb-3">
					<label for="pqr_correo"  class="form-label">Correo electrónico (*)</label>
					<div class="input-group">
	
						<input type="email" value="<?php if($this->content->pqr_correo!=""){ echo $this->content->pqr_correo; } else { echo $_SESSION['kt_login_email']; } ?>" name="pqr_correo" id="pqr_correo" class="form-control contact" required  >
					</div>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-lg-4 mb-3">
					<label for="pqr_telefono"  class="form-label">
					Celular (*)</label>
					<div class="input-group">

						<input type="text" value="<?php if($this->content->pqr_telefono!=""){ echo $this->content->pqr_telefono; } else { echo $_SESSION['kt_login_celular']; } ?>" name="pqr_telefono" id="pqr_telefono" class="form-control contact"  required >
					</div>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-lg-4 mb-3 d-none">
					<label for="pqr_fecha"  class="form-label">fecha</label>
					<div class="input-group">

						<input type="text" value="<?= $this->content->pqr_fecha; ?>" name="pqr_fecha" id="pqr_fecha" class="form-control"   >
					</div>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-lg-4 mb-3">
					<label class="form-label">Tipo de solicitud (*)</label>
					<div class="input-group">

						<select class="form-control contact" id="pqr_tipo" name="pqr_tipo" required onchange="validar_tipo()"  >
							<option value="">Seleccione...</option>
							<?php foreach ($this->list_pqr_tipo AS $key => $value ){?>
								<option <?php if($this->getObjectVariable($this->content,"pqr_tipo") == $key ){ echo "selected"; }?> value="<?php echo $key; ?>" /> <?= $value; ?></option>
							<?php } ?>
						</select>
					</div>
					<div class="help-block with-errors"></div>
				</div>
				
				<div class="col-lg-6 mb-3">
					<label for="pqr_adjunto" >Adjunto (opcional)</label>
					<input type="file" name="pqr_adjunto" id="pqr_adjunto" class="form-control contact file-document" data-buttonName="btn-primary" onchange="validardocumento('pqr_adjunto');" accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint, text/plain, application/pdf,image/*" >
					<div class="help-block with-errors"></div>
				</div>				
				
				<div id="texto_tipo" class="col-12"></div>
				
				<div class="col-lg-6 mb-3 d-none">
					<label class="form-label">estado</label>
					<div class="input-group">
	
						<select class="form-select" name="pqr_estado"   >
							<option value="">Seleccione...</option>
							<?php foreach ($this->list_pqr_estado AS $key => $value ){?>
								<option <?php if($this->getObjectVariable($this->content,"pqr_estado") == $key ){ echo "selected"; }?> value="<?php echo $key; ?>" /> <?= $value; ?></option>
							<?php } ?>
						</select>
					</div>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-lg-6 mb-3 d-none">
					<label class="form-label">gestor asignado</label>
					<div class="input-group">

						<select class="form-select" name="pqr_quien"   >
							<option value="">Seleccione...</option>
							<?php foreach ($this->list_pqr_quien AS $key => $value ){?>
								<option <?php if($this->getObjectVariable($this->content,"pqr_quien") == $key ){ echo "selected"; }?> value="<?php echo $key; ?>" /> <?= $value; ?></option>
							<?php } ?>
						</select>
					</div>
					<div class="help-block with-errors"></div>
				</div>
				<input type="hidden" name="pqr_fecha_estado"  value="<?php echo $this->content->pqr_fecha_estado ?>">

				
				
				<div class="col-lg-12 mb-3">
					<label for="pqr_mensaje" class="form-label" >Mensaje (*)</label>
					<textarea name="pqr_mensaje" id="pqr_mensaje"   class="form-control  contact" rows="5" required  ><?= $this->content->pqr_mensaje; ?></textarea>
					<div class="help-block with-errors"></div>
				</div>

			</div>
		</div>
		<input type="hidden" name="hash" value="<?php echo md5(date("Y-m-d")."OMEGA"); ?>" />
		<div class="botones-acciones text-center">
			<button class="btn btn-primary g-recaptcha"  
        data-sitekey="6Ld0uaApAAAAAP_XAuDwqLfqHPnAJRkLZnVGiJnI" 
        data-callback='onSubmit' 
        data-action='submit' type="button" >Guardar</button>
			<a href="<?php echo $this->route; ?>" class="btn btn-secondary d-none">Cancelar</a>
		</div>
	</form>
</div>

<script>
    function validar_tipo(){
        var tipo = $("#pqr_tipo").val();
        var texto = $("#tipo"+tipo).val();
        console.log("tipo:"+tipo);
        console.log("texto:"+texto);
        $("#texto_tipo").html('<div class="alert alert-info">'+texto+'</div>');
    }
</script>

<?php foreach ($this->list_pqr_tipo2 AS $key => $value ){?>
    <input type="hidden" id="tipo<?php echo $key; ?>" value='<?php echo $value; ?>'; />
<?php } ?>

 <script>
   function onSubmit(token) {
     document.getElementById("formulario_registro").submit();
   }
 </script>
