<div class="footer-redes">
	<div class="container">
		<div class="row">
			<div class="col-md-3">
				<img src="/images/logogrande.png" alt="">
			</div>
			<div class="col-md-3 text-left footer-seccion">
				<div class="enlacered">
					<div class="row">
						<div class="col-sm-3 whatsapp">
							<img src="/images/whastsapp.png" alt="">
						</div>
						<div class="col-sm-9 align-self-center telefonos">
							<p>Teléfonos:</p>
						<?php if($this->infopage->info_pagina_whatsapp) {?>
						<?php $whatsapp = intval(preg_replace('/[^0-9]+/', '', $this->infopage->info_pagina_whatsapp), 10);  ?>
						<a href="https://api.whatsapp.com/send?phone=<?php echo $whatsapp; ?>" target="_blank" class="red" >
						<span class="wha">Cels: <?php echo $this->infopage->info_pagina_whatsapp ?></span>
						</a>
					<?php } ?>
					<?php if($this->infopage->info_pagina_telefono) {?>
					<?php $telefono = intval(preg_replace('/[^0-9]+/', '', $this->infopage->info_pagina_telefono), 10);  ?>
						<a href="tel:<?php echo $telefono; ?>" target="_blank" class="red">
							PBX: <?php echo $this->infopage->info_pagina_telefono ?>
						</a>
					<?php } ?>
						</div>
					</div>
				</div>
			</div>
			<div class="col-md-3 footer-seccion">
			
				<div class="row">
				
					<div class="col-sm-3 align-self-center ubicacion">
						<img src="/images/ubicacion.png" alt="">
					</div>
					<div class="col-sm-9 align-self-center direccion">
					<p>Dirección</p>
						<span class="red"> <?php echo $this->infopage->info_pagina_direccion_contacto; ?></span>
					</div>
				</div>
			</div>
			<div class="col-md-3 redes text-center align-self-center redes-footer">
			<?php if($this->infopage->info_pagina_facebook) {?>
						<a href="<?php echo $this->infopage->info_pagina_facebook ?>" target="_blank" class="red1">
							<i class="fab fa-facebook-f"></i>
						</a>
					<?php } ?>
					<?php if($this->infopage->info_pagina_twitter) {?>
						<a href="<?php echo $this->infopage->info_pagina_twitter ?>" target="_blank" class="red1">
							<i class="fab fa-twitter"></i>
						</a>
					<?php } ?>
					<?php if($this->infopage->info_pagina_instagram) {?>
						<a href="<?php echo $this->infopage->info_pagina_instagram ?>" target="_blank" class="red1">
							<i class="fab fa-instagram"></i>
						</a>
					<?php } ?>
					<?php if($this->infopage->info_pagina_pinterest) {?>
						<a href="<?php echo $this->infopage->info_pagina_pinterest ?>" target="_blank" class="red1">
							<i class="fab fa-pinterest-p"></i>
						</a>
					<?php } ?>
					<?php if($this->infopage->info_pagina_youtube) {?>
						<a href="<?php echo $this->infopage->info_pagina_youtube ?>" target="_blank" class="red1">
							<i class="fab fa-youtube"></i>
						</a>
					<?php } ?>
					<?php if($this->infopage->info_pagina_linkedin) {?>
						<a href="<?php echo $this->infopage->info_pagina_linkedin ?>" target="_blank" class="red1">
							<i class="fab fa-linkedin-in"></i>
						</a>
					<?php } ?>
					<?php if($this->infopage->info_pagina_google) {?>
						<a href="<?php echo $this->infopage->info_pagina_google ?>" target="_blank" class="red1">
							<i class="fab fa-google-plus-g"></i>
						</a>
					<?php } ?>
					<?php if($this->infopage->info_pagina_flickr) {?>
						<a href="<?php echo $this->infopage->info_pagina_flickr ?>" target="_blank" class="red1">
							<i class="fab fa-flickr"></i>
						</a>
					<?php } ?>
			</div>
		</div>
	</div>
	<div class="container foot">
	<div class="derechos">
		<div class="row">
			<div class="col-md-12 dere text-left footer-seccion">
			<span class="red">
			© Todos los Derechos Reservados 2020 - Diseñado por<a href="http://www.why.com.co/" target="_blank" class="enlacered1"> Why Creative Solutions </a>  
			</span>
			</div>
		</div>
	</div>
</div>
</div>

