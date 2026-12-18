<h1 class="titulo-principal py-2"><i class="fas fa-tasks"></i> <?php echo $this->titlesection; ?></h1>
<div class="container-fluid">
	<form class="text-left" enctype="multipart/form-data" method="post" action="<?php echo $this->routeform;?>" data-bs-toggle="validator">
		<div class="content-dashboard">
			<input type="hidden" name="csrf" id="csrf" value="<?php echo $this->csrf ?>">
			<input type="hidden" name="csrf_section" id="csrf_section" value="<?php echo $this->csrf_section ?>">
			<?php if ($this->content->seguimiento_id) { ?>
				<input type="hidden" name="id" id="id" value="<?= $this->content->seguimiento_id; ?>" />
			<?php }?>
			<div class="row">
				<div class="col-12 mb-3 d-none">
					<label class="form-label">quien</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-cafe " ><i class="far fa-list-alt"></i></span>
						</div>
						<select class="form-control" name="seguimiento_quien"   >
							<option value="">Seleccione...</option>
							<?php foreach ($this->list_seguimiento_quien AS $key => $value ){?>
								<option <?php if($this->getObjectVariable($this->content,"seguimiento_quien") == $key ){ echo "selected"; }?> value="<?php echo $key; ?>" /> <?= $value; ?></option>
							<?php } ?>
						</select>
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-lg-6 mb-3">
					<label for="seguimiento_fecha"  class="form-label">Fecha</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->seguimiento_fecha; ?>" name="seguimiento_fecha" id="seguimiento_fecha" class="form-control" readonly  >
					</label>
					<div class="help-block with-errors"></div>
				</div>

				<div class="col-lg-6 mb-3">
					<label class="form-label">Estado</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono"><i class="far fa-list-alt"></i></span>
						</div>
						<select class="form-select" name="pqr_estado"   >
							<option value="">Seleccione...</option>
							<?php foreach ($this->list_pqr_estado AS $key => $value ){?>
								<option <?php if($this->getObjectVariable($this->content1,"pqr_estado") == $key ){ echo "selected"; }?> value="<?php echo $key; ?>" /> <?= $value; ?></option>
							<?php } ?>
						</select>
					</label>
					<div class="help-block with-errors"></div>
				</div>				
				
				<input type="hidden" name="sequimiento_pqr_id"  value="<?php if($this->content->sequimiento_pqr_id){ echo $this->content->sequimiento_pqr_id; } else { echo $this->pqr_id; } ?>">
				<input type="hidden" name="seguimiento_enviar"  value="<?php echo $this->content->seguimiento_enviar ?>">
				<input type="hidden" name="seguimiento_fecha_envio"  value="<?php echo $this->content->seguimiento_fecha_envio ?>">
				
				
				<div class="col-12 mb-3">
					<label for="seguimiento_seguimiento" class="form-label" >Seguimiento / respuesta</label>
					<textarea name="seguimiento_seguimiento" id="seguimiento_seguimiento"   class="form-control tinyeditor" rows="10"   ><?= $this->content->seguimiento_seguimiento; ?></textarea>
					<div class="help-block with-errors"></div>
				</div>

				
				
				<div class="col-lg-4 mb-3">
					<label for="seguimiento_adjunto1" >Adjunto1</label>
					<label class="input-group">
						<input type="file" name="seguimiento_adjunto1" id="seguimiento_adjunto1" class="form-control  file-document" data-buttonName="btn-primary" onchange="validardocumento('seguimiento_adjunto1');" accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint, text/plain, application/pdf,image/*" >

						<?php if($this->content->seguimiento_adjunto1!=""){ ?>
							<div class="mt-1"><a target="_blank" href="/files/<?php echo $this->content->seguimiento_adjunto1; ?>" class="btn btn-primary btn-sm ms-4"><i class="fas fa-download"></i></a></div>
						<?php } ?>
					</label>			
					
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-lg-4 mb-3">
					<label for="seguimiento_adjunto2" >Adjunto2</label>
					<label class="input-group">
						<input type="file" name="seguimiento_adjunto2" id="seguimiento_adjunto2" class="form-control  file-document" data-buttonName="btn-primary" onchange="validardocumento('seguimiento_adjunto2');" accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint, text/plain, application/pdf,image/*" >

						<?php if($this->content->seguimiento_adjunto2!=""){ ?>
						<div class="mt-1"><a target="_blank" href="/files/<?php echo $this->content->seguimiento_adjunto2; ?>" class="btn btn-primary btn-sm ms-4"><i class="fas fa-download"></i></a></div>
						<?php } ?>
					</label>		
					
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-lg-4 mb-3">
					<label for="seguimiento_adjunto3" >Adjunto3</label>
					<label class="input-group">
						<input type="file" name="seguimiento_adjunto3" id="seguimiento_adjunto3" class="form-control  file-document" data-buttonName="btn-primary" onchange="validardocumento('seguimiento_adjunto3');" accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint, text/plain, application/pdf,image/*" >

						<?php if($this->content->seguimiento_adjunto3!=""){ ?>
						<div class="mt-1"><a target="_blank" href="/files/<?php echo $this->content->seguimiento_adjunto3; ?>" class="btn btn-primary btn-sm ms-4"><i class="fas fa-download"></i></a></div>
						<?php } ?>	
					</label>				
					
					<div class="help-block with-errors"></div>
				</div>
			</div>
		</div>
		<div class="botones-acciones">
		    
		    <input type="hidden" name="enviar" id="enviar" value="0" />
		    
			<button class="btn btn-guardar" type="submit" onclick="cambio_enviar(0);">Guardar</button>
			
			<button class="btn btn-guardar" type="submit" onclick="cambio_enviar(1);">Guardar y enviar</button>
			
			<a href="<?php echo $this->route; ?>?pqr_id=<?php if($this->content->sequimiento_pqr_id){ echo $this->content->sequimiento_pqr_id; } else { echo $this->pqr_id; } ?>" class="btn btn-cancelar">Cancelar</a>
		</div>
	</form>
</div>

<script>
    function cambio_enviar(x){
        $("#enviar").val(x);
    }
</script>