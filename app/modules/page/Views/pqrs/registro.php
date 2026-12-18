<div class="container-fluid body-index contenido-web">
    <div class="row g-0">
        <div class="col-lg-10 mx-auto">

            <img src="/images/logo_png.png" class="img-logo">

            <div class="linea-arriba-movil" style="display: none;">
                <div class="flechax"></div>
                <div class="flechax-punta"></div>
            </div>

            <?php 
            $index = 0; // índice lineal
            ?>

            <!-- Bloque de círculos -->
            <div class="d-flex">
                <div class="list-circle">
                    <?php if (!empty($this->contenidos)): ?>
                        <?php foreach ($this->contenidos as $rescontenido): ?>
                            <?php foreach ($rescontenido['hijos'] as $resbanner) { ?>
                                <div class="rounded-circle <?php echo $index === 0 ? 'active' : ''; ?>" 
                                    data-index="<?php echo $index; ?>">&nbsp;
                                </div>
                                <?php $index++; ?>
                            <?php } ?>
                        <?php endforeach ?>
                    <?php endif; ?>
                </div>
                <?php echo isset($this->slides) ? $this->slides : ''; ?>
            </div>

            <div class="d-flex">
                <div class="container-fluid body-interno pqrs-seccion-interno pqrs-registro">
                    <div class="row g-0">
                        <div class="col-lg-10 mx-auto">
                            <div class="contenido-interno py-2">
                                <div class="container caja-contenido-simple">
                                    <h1 class="titulo-principal mb-3 mb-lg-4"><?php echo isset($this->titlesection) ? $this->titlesection : 'Radicar PQRSF'; ?></h1>

<form id="formulario_registro" class="form-custom" enctype="multipart/form-data" method="post" action="/page/pqrs/guardar" data-bs-toggle="validator">
    <div class="row p-0 mx-0">
        <div class="col-lg-12 mb-3">
            <div id="texto_tipo"></div>
        </div>

        <div class="col-lg-4 mb-3">
            <label for="pqr_documento" class="form-label">Documento de Identificación (*)</label>
            <div class="input-group">
                <input type="text" value="<?php echo isset($_SESSION['kt_login_user']) ? htmlspecialchars($_SESSION['kt_login_user']) : (isset($this->content->pqr_documento) && $this->content->pqr_documento != '' ? $this->content->pqr_documento : ''); ?>" name="pqr_documento" id="pqr_documento" class="form-control contact" required>
            </div>
            <div class="help-block with-errors"></div>
        </div>
        <div class="col-lg-4 mb-3">
            <label for="pqr_nombre" class="form-label">Nombres y Apellidos (*)</label>
            <div class="input-group">
                <input type="text" value="<?php echo isset($_SESSION['kt_login_name']) ? htmlspecialchars($_SESSION['kt_login_name']) : (isset($this->content->pqr_nombre) && $this->content->pqr_nombre != '' ? $this->content->pqr_nombre : ''); ?>" name="pqr_nombre" id="pqr_nombre" class="form-control contact" required>
            </div>
            <div class="help-block with-errors"></div>
        </div>

        <div class="col-lg-4 mb-3">
            <label for="pqr_dependencia" class="form-label">Dependencia (*)</label>
            <div class="input-group">
                <input type="text" value="<?= isset($this->content->pqr_dependencia) ? $this->content->pqr_dependencia : ''; ?>" name="pqr_dependencia" id="pqr_dependencia" class="form-control contact" required>
            </div>
            <div class="help-block with-errors"></div>
        </div>

        <div class="col-lg-4 mb-3">
            <label for="pqr_correo" class="form-label">Correo Electrónico (*)</label>
            <div class="input-group">
                <input type="email" value="<?php echo isset($_SESSION['kt_login_email']) ? htmlspecialchars($_SESSION['kt_login_email']) : (isset($this->content->pqr_correo) && $this->content->pqr_correo != '' ? $this->content->pqr_correo : ''); ?>" name="pqr_correo" id="pqr_correo" class="form-control contact" required>
            </div>
            <div class="help-block with-errors"></div>
        </div>
        <div class="col-lg-4 mb-3">
            <label for="pqr_telefono" class="form-label">Celular (*)</label>
            <div class="input-group">
                <input type="text" value="<?php echo isset($_SESSION['kt_login_celular']) ? htmlspecialchars($_SESSION['kt_login_celular']) : (isset($this->content->pqr_telefono) && $this->content->pqr_telefono != '' ? $this->content->pqr_telefono : ''); ?>" name="pqr_telefono" id="pqr_telefono" class="form-control contact" required>
            </div>
            <div class="help-block with-errors"></div>
        </div>
        <div class="col-lg-4 mb-3 d-none">
            <label for="pqr_fecha" class="form-label">fecha</label>
            <div class="input-group">
                <input type="text" value="<?= isset($this->content->pqr_fecha) ? $this->content->pqr_fecha : ''; ?>" name="pqr_fecha" id="pqr_fecha" class="form-control">
            </div>
            <div class="help-block with-errors"></div>
        </div>
        <div class="col-lg-4 mb-3">
            <label class="form-label">Tipo de Solicitud (*)</label>
            <div class="input-group">
                <select class="form-select contact" id="pqr_tipo" name="pqr_tipo" required onchange="validar_tipo()">
                    <option value="">Seleccione...</option>
                    <?php foreach ($this->list_pqr_tipo AS $key => $value) { ?>
                        <option <?php if ($this->getObjectVariable($this->content, "pqr_tipo") == $key) { echo "selected"; } ?> value="<?php echo $key; ?>"><?= $value; ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="help-block with-errors"></div>
        </div>

        <div class="col-lg-12 d-flex mb-3">
            <div class="row">
                <div class="col-12 col-lg-3">
                    <label for="pqr_adjunto" class="form-label me-2">Adjunto (opcional)</label>
                </div>
                <div class="col-12 col-lg-9 d-flex">
                    <input type="file" name="pqr_adjunto" id="pqr_adjunto" class="form-control contact file-document" data-buttonName="btn-primary" onchange="validardocumento('pqr_adjunto');" accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint, text/plain, application/pdf,image/*">
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-3 d-none">
            <label class="form-label">estado</label>
            <div class="input-group">
                <select class="form-select" name="pqr_estado">
                    <option value="">Seleccione...</option>
                    <?php foreach (isset($this->list_pqr_estado) ? $this->list_pqr_estado : [] AS $key => $value) { ?>
                        <option <?php if ($this->getObjectVariable($this->content, "pqr_estado") == $key) { echo "selected"; } ?> value="<?php echo $key; ?>"><?= $value; ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="help-block with-errors"></div>
        </div>
        <div class="col-lg-6 mb-3 d-none">
            <label class="form-label">gestor asignado</label>
            <div class="input-group">
                <select class="form-select" name="pqr_quien">
                    <option value="">Seleccione...</option>
                    <?php foreach (isset($this->list_pqr_quien) ? $this->list_pqr_quien : [] AS $key => $value) { ?>
                        <option <?php if ($this->getObjectVariable($this->content, "pqr_quien") == $key) { echo "selected"; } ?> value="<?php echo $key; ?>"><?= $value; ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="help-block with-errors"></div>
        </div>
        <input type="hidden" name="pqr_fecha_estado" value="<?php echo isset($this->content->pqr_fecha_estado) ? $this->content->pqr_fecha_estado : ''; ?>">

        <div class="col-lg-12 mb-3">
            <label for="pqr_mensaje" class="form-label">Mensaje (*)</label>
            <textarea name="pqr_mensaje" id="pqr_mensaje" class="form-control contact" rows="5" required><?= isset($this->content->pqr_mensaje) ? $this->content->pqr_mensaje : ''; ?></textarea>
            <div class="help-block with-errors"></div>
        </div>

        <input type="hidden" name="hash" value="<?php echo md5(date("Y-m-d")."OMEGA"); ?>">
        <div class="botones-acciones text-center">
            <button class="btn btn-guardar" type="submit" id="btnEnviar">Radicar</button>
            <div id="mensajeEnviando" class="mt-3 d-none btn-guardar">
                <span class="spinner-border spinner-border-sm"></span> Enviando...
            </div>
        </div>
    </div>
</form>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="arrow flecha-y">
                <div class="flechay-punta"></div>
                <div class="flechay-vertical"></div>
                <div class="flechay"></div>
            </div>

            <div class="linea-abajo-movil" style="display: none;">
                <div class="flechay"></div>
                <div class="flechay-punta"></div>
            </div>

            <span class="footer-copy">&copy; Todos los derechos reservados FESDIS - 2025</span>
        </div>
		
		<div class="custom-panel-interno-movil" style="display: none;">
			<div class="container-right">
				<div class="social-icons-interno d-flex gap-custom-1">
					<a href="/page/index/" class="icon-home">
						<i class="fa-solid fa-house <?= ($_GET["kt_m"] == 1) ? '' : 'd-none' ?>"></i>
						<span class="<?= ($_GET["kt_m"] == 1) ? '' : 'd-none' ?>">Home</span>
					</a>
					<div class="icon-circle" id="open-menu-movil">
						<i class="fa-solid fa-bars"></i>
					</div>
				</div>
			</div>
		</div>

        <div class="custom-panel-movil" style="display: none;">
            <div class="row content-list g-0 g-lg-3">
				<div class="btn-content col-12">
					<a href="https://www.fesdis.com.co/oficina" class="btn btn-home btn-custom btn-lg" target="_blank">
						<i class="fa-solid fa-display"></i>
						Oficina Virtual
					</a>
				</div>
                <div class="btn-content col-12">
                    <a href="https://www.fesdis.com.co/page/afiliacion" class="btn btn-home btn-custom btn-lg" target="_blank">
                        <i class="fa-regular fa-circle-check"></i>
                        Vincúlate aquí
                    </a>
                </div>
                <div class="btn-content col-12">
                    <a href="https://www.zonapagos.com/t_fesdisbas/pagos.asp" class="btn btn-home btn-custom btn-lg" target="_blank">
                        <i class="fa-solid fa-credit-card"></i>
                        Pagos PSE
                    </a>
                </div>
                <div class="btn-content col-12">
                    <a href="https://www.fesdis.com.co/page/pqrs/" class="btn btn-home btn-custom btn-lg" target="_blank">
                        <i class="fa-solid fa-credit-card"></i>
                        PQRSF
                    </a>
                </div>
            </div>
        </div>

        <div class="footer-copy-movil" style="display: none;">
            <div class="footer-text-movil">
                <span>&copy; Todos los derechos reservados FESDIS</span>
                <a href="#" class="text-decoration-none fw-bold text-primary">Aviso Legal</a>
                <span> - </span>
                <a href="#" class="text-decoration-none fw-bold text-primary">Política de privacidad</a>
            </div>
            <div class="social-icons-interno-footer d-flex gap-custom-1">
                <a class="icon-circle" href="https://web.whatsapp.com/send?phone=<?= $this->infopage->info_pagina_whatsapp ?>" target="_blank">
                    <i class="fa-brands fa-whatsapp"></i>
                </a>
                <a class="icon-circle" href="<?= $this->infopage->info_pagina_instagram ?>" target="_blank">
                    <i class="fa-brands fa-instagram"></i>
                </a>
            </div>
        </div>
		
		<div class="overlay-menu" id="side-menu-movil">
			<div class="menu-header <?= ($_GET["kt_m"] == 1) ? 'active' : '' ?>">
				<span>Menú</span>
				<i class="fa-solid fa-xmark" id="close-menu-movil"></i>
			</div>
			<ul class="menu-items">
				<li><a href="/page/somos/" class="<?= ($selected == 17) ? 'active' : '' ?>">Nosotros</a></li>
				<li><a href="/page/ahorro/" class="<?= ($selected == 10) ? 'active' : '' ?>">Ahorros</a></li>
				<li><a href="/page/convenios/" class="<?= ($selected == 14) ? 'active' : '' ?>">Convenios</a></li>
				<li><a href="/page/credito/" class="<?= ($selected == 15) ? 'active' : '' ?>">Créditos</a></li>
				<li><a href="/page/calamidad/" class="<?= ($selected == 12) ? 'active' : '' ?>">Auxilios</a></li>
				<li><a href="/page/clasificados/" class="<?= ($selected == 21) ? 'active' : '' ?>">Clasificados</a></li>
				<li><a href="/page/galeria/" class="<?= ($selected == 22) ? 'active' : '' ?>">Galería</a></li>
				<li><a href="/page/equipo/" class="<?= ($selected == 9) ? 'active' : '' ?>">Nuestro equipo</a></li>
				<li><a href="/page/contacto/" class="<?= ($selected == 23) ? 'active' : '' ?>">Contáctanos</a></li>
				<li><a href="/page/normatividad/" class="<?= ($selected == 24) ? 'active' : '' ?>">Normatividad</a></li>
			</ul>
		</div>

        <div class="custom-panel-home">
            <?php $_GET['kt_m'] = ""; include(APP_PATH."modules/page/Views/template/anglar.php"); ?>
        </div>
        
    </div>
</div>

<script>
function validar_tipo() {
    var tipo = $("#pqr_tipo").val();
    var texto = $("#tipo" + tipo).val();
    if (texto) {
        $("#texto_tipo").html('<div class="alert alert-warning">' + texto + '</div>');
    } else {
        $("#texto_tipo").html('');
    }
}
</script>

<?php foreach ($this->list_pqr_tipo2 AS $key => $value) { ?>
    <input type="hidden" id="tipo<?php echo $key; ?>" value="<?php echo htmlspecialchars($value); ?>">
<?php } ?>

<script>
document.addEventListener("DOMContentLoaded", function () {
    var form = document.querySelector(".form-custom");
    var btn = document.getElementById("btnEnviar");
    var mensaje = document.getElementById("mensajeEnviando");
    if (form && btn) {
        form.addEventListener("submit", function () {
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Enviando...';
            if (mensaje) mensaje.classList.remove("d-none");
        });
    }
});
</script>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const preloader = document.querySelector('.preloader');
  const contenido = document.querySelector('.contenido-web');
  const delay = preloader ? 1500 : 0;
  setTimeout(() => {
    if (preloader) preloader.classList.add('oculto');
    if (contenido) contenido.classList.add('visible');
  }, delay);
});
</script>
