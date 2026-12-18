<!--<div class="header-redes">
	<div class="container">
		<?php if ($this->infopage->info_pagina_telefono) { ?>
			<?php $telefono = intval(preg_replace('/[^0-9]+/', '', $this->infopage->info_pagina_telefono), 10);  ?>
			<a href="tel:<?php echo $telefono; ?>" target="_blank" class="red">
				<i class="fas fa-phone"></i>
				<span><?php echo $this->infopage->info_pagina_telefono ?></span>
			</a>
		<?php } ?>
		<?php if ($this->infopage->info_pagina_whatsapp) { ?>
			<?php $whatsapp = intval(preg_replace('/[^0-9]+/', '', $this->infopage->info_pagina_whatsapp), 10);  ?>
			<a href="https://api.whatsapp.com/send?phone=<?php echo $whatsapp; ?>" target="_blank" class="red" >
				<i class="fab fa-whatsapp"></i>
				<span><?php echo $this->infopage->info_pagina_whatsapp ?></span>
			</a>
		<?php } ?>
		<?php if ($this->infopage->info_pagina_facebook) { ?>
			<a href="<?php echo $this->infopage->info_pagina_facebook ?>" target="_blank" class="red">
				<i class="fab fa-facebook-f"></i>
			</a>
		<?php } ?>
		<?php if ($this->infopage->info_pagina_twitter) { ?>
			<a href="<?php echo $this->infopage->info_pagina_twitter ?>" target="_blank" class="red">
				<i class="fab fa-twitter"></i>
			</a>
		<?php } ?>
		<?php if ($this->infopage->info_pagina_instagram) { ?>
			<a href="<?php echo $this->infopage->info_pagina_instagram ?>" target="_blank" class="red">
				<i class="fab fa-instagram"></i>
			</a>
		<?php } ?>
		<?php if ($this->infopage->info_pagina_pinterest) { ?>
			<a href="<?php echo $this->infopage->info_pagina_pinterest ?>" target="_blank" class="red">
				<i class="fab fa-pinterest-p"></i>
			</a>
		<?php } ?>
		<?php if ($this->infopage->info_pagina_youtube) { ?>
			<a href="<?php echo $this->infopage->info_pagina_youtube ?>" target="_blank" class="red">
				<i class="fab fa-youtube"></i>
			</a>
		<?php } ?>
		<?php if ($this->infopage->info_pagina_linkdn) { ?>
			<a href="<?php echo $this->infopage->info_pagina_linkdn ?>" target="_blank" class="red">
				<i class="fab fa-linkedin-in"></i>
			</a>
		<?php } ?>
		<?php if ($this->infopage->info_pagina_google) { ?>
			<a href="<?php echo $this->infopage->info_pagina_google ?>" target="_blank" class="red">
				<i class="fab fa-google-plus-g"></i>
			</a>
		<?php } ?>
		<?php if ($this->infopage->info_pagina_flickr) { ?>
			<a href="<?php echo $this->infopage->info_pagina_flickr ?>" target="_blank" class="red">
				<i class="fab fa-flickr"></i>
			</a>
		<?php } ?>

	</div>
</div>-->
<div class="header-content align-self-center">
    <div class="parteAzul d-flex align-items-center">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-6 d-flex align-items-center">
                    <img src="/images/whastsapp.png" alt="" class="iconosHeader">
                    <b class="green m-0">Teléfonos:</b>
                    <?php if($this->infopage->info_pagina_whatsapp) {?>
                        <?php $whatsapp = intval(preg_replace('/[^0-9]+/', '', $this->infopage->info_pagina_whatsapp), 10);  ?>
                        <a href="https://api.whatsapp.com/send?phone=<?php echo $whatsapp; ?>" target="_blank" class="red" >
                            <span class="wha"><?php echo $this->infopage->info_pagina_whatsapp ?></span>
                        </a>
                    <?php } ?>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6 d-flex align-items-center">
                    <img src="/images/ubicacion.png" alt="" class="iconosHeader">
                    <b class="green m-0">Dirección:</b>
                    <span class="red"><?php echo $this->infopage->info_pagina_direccion_contacto; ?></span>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-md-3 col-8">
                <img src="/images/logopequenio.png" class="logo">
            </div>
            <div class="col-sm-7 d-none d-sm-none d-md-block">
                <nav>
                    <ul id="menu">
                        <li><a href="/"><span>INICIO</span></a></li>
                        <li><a href="/page/somos"><span>NOSOTROS</span></a>
                            <ul>
                                <li><a href="/page/somos"><i class="icon-menu fas fa-caret-right"></i>¿Quiénes
                                        Somos?</a></li>
                                <li><a href="/page/principios"><i class="icon-menu fas fa-caret-right"></i>Principios y
                                        Valores</a></li>
                                <li><a href="/page/administracionycontrol"><i class="icon-menu fas fa-caret-right"></i>Administración y control</a></li>
                                <?php foreach ($this->nosotros as $key => $item) { ?>
                                    <li>
                                        <a href="/page/nosotros/detalle/#<?php echo $item->contenido_id ?>"><i class="icon-menu fas fa-caret-right"></i><?php echo $item->contenido_titulo ?></a>
                                    </li>
                                <?php } ?>
                            </ul>
                        </li>
                        <li><a href="#"><span>SERVICIOS</span></a>
                            <ul>
                                <li><a href="/page/ahorro"><i class="icon-menu fas fa-caret-right"></i>Ahorro</a></li>
                                <li><a href="/page/credito"><i class="icon-menu fas fa-caret-right"></i>Créditos</a>
                                </li>
                                <li><a href="/page/convenios"><i class="icon-menu fas fa-caret-right"></i>Convenios</a>
                                <!--<li><a href="/page/micuenta/login/"><i class="icon-menu fas fa-caret-right"></i>Convenios</a>-->
                                </li>
                                <li><a href="/page/calamidad"><i class="icon-menu fas fa-caret-right"></i>Auxilios</a>
                                <!--<li><a href="/page/micuenta/login/"><i class="icon-menu fas fa-caret-right"></i>Auxilios</a>-->
                                </li>
                                <?php foreach ($this->servicios as $key => $item) { ?>
                                    <li>
                                        <a href="/page/servicios/detalle?id=<?php echo $item->contenido_id ?>"><i class="icon-menu fas fa-caret-right"></i><?php echo $item->contenido_titulo ?></a>
                                    </li>
                                <?php } ?>
                                <!--<li><a href="/page/certificados"><i class="icon-menu fas fa-caret-right"></i>Certificados</a>-->

                            </ul>
                        </li>
                        <!--<li><a href="/page/micuenta/login"><span>OFICINA VIRTUAL</span></a>
                            <?php if (count($this->cuenta) != 0) { ?>
                                <ul>
                                    <?php foreach ($this->cuenta as $key => $item) { ?>
                                        <li>
                                            <a href="/page/cuenta/detalle/#<?php echo $item->contenido_id ?>"><i class="icon-menu fas fa-caret-right"></i><?php echo $item->contenido_titulo ?></a>
                                        </li>
                                    <?php } ?>
                                </ul>
                            <?php } ?>
                        </li>-->
                        <li><a href="/oficina/"><span>OFICINA VIRTUAL</span></a></li>
                        <li><a href="/page/contacto"><span>CONTACTO</span></a></li>
                        <!--<li><a href="/page/certificados"><span>Certificados</span></a>-->

                    </ul>
                </nav>

            </div>
            <div class="col-4 d-block d-sm-block d-md-none d-flex justify-content-center align-items-center">
                <div class=" main">
                    <a class="btn-menu d-block d-sm-block d-md-none fa-1x"><i class="fas fa-bars fa-2x" style="color:#005681"></i></a>
                </div>
            </div>
            <div class="col-sm-2 align-self-center d-none d-sm-none d-md-block">
                <!--<?php if ($this->infopage->info_pagina_telefono) { ?>
				<?php $telefono = intval(preg_replace('/[^0-9]+/', '', $this->infopage->info_pagina_telefono), 10);  ?>
				<a href="tel:<?php echo $telefono; ?>" target="_blank" class="red">
					<i class="fas fa-phone"></i>
					<!--<span><?php echo $this->infopage->info_pagina_telefono ?></span>
				</a>
				<?php } ?>
				<?php if ($this->infopage->info_pagina_whatsapp) { ?>
					<?php $whatsapp = intval(preg_replace('/[^0-9]+/', '', $this->infopage->info_pagina_whatsapp), 10);  ?>
					<a href="https://api.whatsapp.com/send?phone=<?php echo $whatsapp; ?>" target="_blank" class="red" >
						<i class="fab fa-whatsapp"></i>
						<span><?php echo $this->infopage->info_pagina_whatsapp ?></span>
					</a>
				<?php } ?>-->
                <?php if ($this->infopage->info_pagina_facebook) { ?>
                    <a href="<?php echo $this->infopage->info_pagina_facebook ?>" target="_blank" class="red">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                <?php } ?>
                <?php if ($this->infopage->info_pagina_twitter) { ?>
                    <a href="<?php echo $this->infopage->info_pagina_twitter ?>" target="_blank" class="red">
                        <i class="fab fa-twitter"></i>
                    </a>
                <?php } ?>
                <?php if ($this->infopage->info_pagina_instagram) { ?>
                    <a href="<?php echo $this->infopage->info_pagina_instagram ?>" target="_blank" class="red">
                        <i class="fab fa-instagram"></i>
                    </a>
                <?php } ?>
                <?php if ($this->infopage->info_pagina_pinterest) { ?>
                    <a href="<?php echo $this->infopage->info_pagina_pinterest ?>" target="_blank" class="red">
                        <i class="fab fa-pinterest-p"></i>
                    </a>
                <?php } ?>
                <?php if ($this->infopage->info_pagina_youtube) { ?>
                    <a href="<?php echo $this->infopage->info_pagina_youtube ?>" target="_blank" class="red">
                        <i class="fab fa-youtube"></i>
                    </a>
                <?php } ?>
                <?php if ($this->infopage->info_pagina_linkedin) { ?>
                    <a href="<?php echo $this->infopage->info_pagina_linkdn ?>" target="_blank" class="red">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                <?php } ?>
                <?php if ($this->infopage->info_pagina_google) { ?>
                    <a href="<?php echo $this->infopage->info_pagina_google ?>" target="_blank" class="red">
                        <i class="fab fa-google-plus-g"></i>
                    </a>
                <?php } ?>
                <?php if ($this->infopage->info_pagina_flickr) { ?>
                    <a href="<?php echo $this->infopage->info_pagina_flickr ?>" target="_blank" class="red">
                        <i class="fab fa-flickr"></i>
                    </a>
                <?php } ?>
            </div>
        </div>

    </div>
</div>

<div class="botonera-resposive">
    <div class=" col-12 col-md-8">
        <div class="col-md-4">
            <a class="btn-menu"><i class="fas fa-times-circle"></i></a>
        </div>
    </div>
    <table class="table table-striped">
        <tbody>
            <tr>
                <td>
                    <li class="item"><a href="/" rel="noopener noreferrer"><i class="fas fa-home"></i> Inicio</a></li>
                </td>
            </tr>
            <tr>
                <td>
                    <li class="item">
                        <a href="/page/somos" rel="noopener noreferrer" data-bs-toggle="collapse" data-bs-target="#sub-menu"><span><i class="fas fa-users"></i> Nosotros</span></a>
                        <ul class="collapse" id="sub-menu">
                            <li id="item2"><a href="/page/somos"><i class="fas fa-question-circle"></i> ¿Quienes
                                    Somos?</a></li>
                            <li id="item2"><a href="/page/principios"><i class="fas fa-hands"></i> Principios y
                                    Valores</a></li>
                            <li id="item2"><a href="/page/administracionycontrol"><i class="fas fa-users-cog"></i>
                                    Administración y Control</a></li>
                            <?php foreach ($this->nosotros as $key => $item) { ?>
                                <li>
                                    <a href="/page/nosotros/detalle/#<?php echo $item->contenido_id ?>"><i class="icon-menu fas fa-caret-right"></i><?php echo $item->contenido_titulo ?></a>
                                </li>
                            <?php } ?>
                            <!--<li id="item2"><a href="/page/certificados"><i class="fas fa-hands"></i>Certificados</a></li>-->

                        </ul>
                    </li>
                </td>
            </tr>

            <tr>
                <td>
                    <li class="item">
                        <a href="/page/ahorro" rel="noopener noreferrer" data-bs-toggle="collapse" data-bs-target="#sub-menu2"><span><i class="fas fa-thumbs-up"></i> Servicios</span></a>
                        <ul class="collapse" id="sub-menu2">
                            <li id="item2"><a href="/page/ahorro"><i class="fas fa-coins"></i> Ahorro</a></li>
                            <li id="item2"><a href="/page/credito"><i class="far fa-credit-card"></i> Créditos</a></li>
                            <!--<li id="item2"><a href="/page/convenios"><i class="fas fa-handshake"></i> Convenios</a></li>
                            <li id="item2"><a href="/page/calamidad"><i class="fas fa-check-square"></i> Auxilios</a></li>-->
                            <li id="item2"><a href="/page/micuenta/login/"><i class="fas fa-handshake"></i> Convenios</a></li>
                            <li id="item2"><a href="/page/micuenta/login/"><i class="fas fa-check-square"></i> Auxilios</a></li>
                            <!--<li id="item2"><a href="/page/certificados"><i class="fas fa-clipboard-list"></i> Certificados</a></li>-->
                            <?php foreach ($this->servicios as $key => $item) { ?>
                                <li id="item2">
                                      <a href="/page/servicios/detalle?id=<?php echo $item->contenido_id ?>"><i class="icon-menu fas fa-caret-right"></i><?php echo $item->contenido_titulo ?></a>
                                </li>
                            <?php } ?>
                        </ul>
                    </li>
                </td>
            </tr>

            <tr>
                <td>
                    <li class="item"><a href="/page/micuenta/login"><i class="fas fa-shield-alt"></i><span>Oficina Virtual</span></a>
                    </li>
                </td>
            </tr>
            <tr>
                <td>
                    <li class="item"><a href="/page/contacto"><i class="fas fa-newspaper"></i><span> Contacto</span></a>
                    </li>
                    </li>
                </td>
            </tr>

        </tbody>
    </table>
    <div class="col-12 text-center align-self-center">
        <!--<?php if ($this->infopage->info_pagina_telefono) { ?>
				<?php $telefono = intval(preg_replace('/[^0-9]+/', '', $this->infopage->info_pagina_telefono), 10);  ?>
				<a href="tel:<?php echo $telefono; ?>" target="_blank" class="red">
					<i class="fas fa-phone"></i>
					<!--<span><?php echo $this->infopage->info_pagina_telefono ?></span>
				</a>
				<?php } ?>
				<?php if ($this->infopage->info_pagina_whatsapp) { ?>
					<?php $whatsapp = intval(preg_replace('/[^0-9]+/', '', $this->infopage->info_pagina_whatsapp), 10);  ?>
					<a href="https://api.whatsapp.com/send?phone=<?php echo $whatsapp; ?>" target="_blank" class="red" >
						<i class="fab fa-whatsapp"></i>
						<span><?php echo $this->infopage->info_pagina_whatsapp ?></span>
					</a>
				<?php } ?>-->
        <?php if ($this->infopage->info_pagina_facebook) { ?>
            <a href="<?php echo $this->infopage->info_pagina_facebook ?>" target="_blank" class="red">
                <i class="fab fa-facebook-f"></i>
            </a>
        <?php } ?>
        <?php if ($this->infopage->info_pagina_twitter) { ?>
            <a href="<?php echo $this->infopage->info_pagina_twitter ?>" target="_blank" class="red">
                <i class="fab fa-twitter"></i>
            </a>
        <?php } ?>
        <?php if ($this->infopage->info_pagina_instagram) { ?>
            <a href="<?php echo $this->infopage->info_pagina_instagram ?>" target="_blank" class="red">
                <i class="fab fa-instagram"></i>
            </a>
        <?php } ?>
        <?php if ($this->infopage->info_pagina_pinterest) { ?>
            <a href="<?php echo $this->infopage->info_pagina_pinterest ?>" target="_blank" class="red">
                <i class="fab fa-pinterest-p"></i>
            </a>
        <?php } ?>
        <?php if ($this->infopage->info_pagina_youtube) { ?>
            <a href="<?php echo $this->infopage->info_pagina_youtube ?>" target="_blank" class="red">
                <i class="fab fa-youtube"></i>
            </a>
        <?php } ?>
        <?php if ($this->infopage->info_pagina_linkedin) { ?>
            <a href="<?php echo $this->infopage->info_pagina_linkdn ?>" target="_blank" class="red">
                <i class="fab fa-linkedin-in"></i>
            </a>
        <?php } ?>
        <?php if ($this->infopage->info_pagina_google) { ?>
            <a href="<?php echo $this->infopage->info_pagina_google ?>" target="_blank" class="red">
                <i class="fab fa-google-plus-g"></i>
            </a>
        <?php } ?>
        <?php if ($this->infopage->info_pagina_flickr) { ?>
            <a href="<?php echo $this->infopage->info_pagina_flickr ?>" target="_blank" class="red">
                <i class="fab fa-flickr"></i>
            </a>
        <?php } ?>
    </div>
</div>

</div>

</div>
</div>
</div>