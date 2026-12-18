<!-- Contenido a la derecha -->
<div class="orden-lista">
    <div class="lista-margin">
        <?php foreach ($acordioncontent as $key3 => $acordion): ?>
            <?php if ($acordion->contenido_tipo == 8 && $acordion->contenido_estado == 1): ?>
                <div class="contenido-detalle <?php echo ($key3 != 0) ? 'd-none' : ''; ?>" 
                    id="contenido-<?php echo $acordion->contenido_id; ?>">

                    <?php
                        $imagenes = explode(',', $acordion->contenido_imagen);
                        $carouselId = 'carousel-' . $acordion->contenido_id;
                        $disenio = $acordion->contenido_disenio;
                    ?>

                    <div class="contenido_columna row">
                        <?php if ($disenio == 1): ?>
                            <!-- Diseño 1: Título (2 columnas), Descripción y Contenido -->
                            <?php if ($acordion->contenido_titulo_ver == 1) { ?>
                                <div class="col-12 mb-3 contenido-titulo-lista">
                                    <span><?= $acordion->contenido_titulo ?></span>
                                </div>
                            <?php } ?>

                            <div class="col-md-6 descripcion-lista mb-3">
                                <?= $acordion->contenido_descripcion ?>
                            </div>

                            <div class="col-md-6">
                                <div id="<?= $carouselId ?>" class="carousel slide mb-3" data-bs-ride="carousel">
                                    <div class="carousel-inner">
                                        <?php foreach ($imagenes as $index => $img): ?>
                                            <div class="carousel-item <?= $index == 0 ? 'active' : '' ?>">
                                                <img src="/images/<?= trim($img) ?>" class="d-block w-100" alt="Imagen <?= $index + 1 ?>">
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <?php if (count($imagenes) > 1): ?>
                                        <button class="carousel-control-prev" type="button" data-bs-target="#<?= $carouselId ?>" data-bs-slide="prev">
                                            <span class="carousel-control-prev-icon"></span>
                                        </button>
                                        <button class="carousel-control-next" type="button" data-bs-target="#<?= $carouselId ?>" data-bs-slide="next">
                                            <span class="carousel-control-next-icon"></span>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>

                        <?php elseif ($disenio == 2): ?>
                            <!-- Diseño 2: Título (2 columnas), Contenido y Descripción -->
                            <?php if ($acordion->contenido_titulo_ver == 1) { ?>
                                <div class="col-12 mb-3 contenido-titulo-lista">
                                    <span><?= $acordion->contenido_titulo ?></span>
                                </div>
                            <?php } ?>

                            <div class="col-md-6">
                                <div id="<?= $carouselId ?>" class="carousel slide mb-3" data-bs-ride="carousel">
                                    <div class="carousel-inner">
                                        <?php foreach ($imagenes as $index => $img): ?>
                                            <div class="carousel-item <?= $index == 0 ? 'active' : '' ?>">
                                                <img src="/images/<?= trim($img) ?>" class="d-block w-100" alt="Imagen <?= $index + 1 ?>">
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <?php if (count($imagenes) > 1): ?>
                                        <button class="carousel-control-prev" type="button" data-bs-target="#<?= $carouselId ?>" data-bs-slide="prev">
                                            <span class="carousel-control-prev-icon"></span>
                                        </button>
                                        <button class="carousel-control-next" type="button" data-bs-target="#<?= $carouselId ?>" data-bs-slide="next">
                                            <span class="carousel-control-next-icon"></span>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="col-md-6 descripcion-lista mb-3">
                                <?= $acordion->contenido_descripcion ?>
                            </div>

                        <?php elseif ($disenio == 3): ?>
                            <!-- Diseño 3: Una columna, título, contenido, descripción -->
                            <?php if ($acordion->contenido_titulo_ver == 1) { ?>
                                <div class="col-12 mb-3 contenido-titulo-lista">
                                    <span><?= $acordion->contenido_titulo ?></span>
                                </div>
                            <?php } ?>

                            <div class="col-12">
                                <div id="<?= $carouselId ?>" class="carousel slide mb-3" data-bs-ride="carousel">
                                    <div class="carousel-inner">
                                        <?php foreach ($imagenes as $index => $img): ?>
                                            <div class="carousel-item <?= $index == 0 ? 'active' : '' ?>">
                                                <img src="/images/<?= trim($img) ?>" class="d-block w-100" alt="Imagen <?= $index + 1 ?>">
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <?php if (count($imagenes) > 1): ?>
                                        <button class="carousel-control-prev" type="button" data-bs-target="#<?= $carouselId ?>" data-bs-slide="prev">
                                            <span class="carousel-control-prev-icon"></span>
                                        </button>
                                        <button class="carousel-control-next" type="button" data-bs-target="#<?= $carouselId ?>" data-bs-slide="next">
                                            <span class="carousel-control-next-icon"></span>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="col-12 descripcion-lista mb-3">
                                <?= $acordion->contenido_descripcion ?>
                            </div>

                        <?php elseif ($disenio == 4): ?>
                            <!-- Diseño 4: Una columna, contenido, título, descripción -->
                            <div class="col-12">
                                <div id="<?= $carouselId ?>" class="carousel slide mb-3" data-bs-ride="carousel">
                                    <div class="carousel-inner">
                                        <?php foreach ($imagenes as $index => $img): ?>
                                            <div class="carousel-item <?= $index == 0 ? 'active' : '' ?>">
                                                <img src="/images/<?= trim($img) ?>" class="d-block w-100" alt="Imagen <?= $index + 1 ?>">
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <?php if (count($imagenes) > 1): ?>
                                        <button class="carousel-control-prev" type="button" data-bs-target="#<?= $carouselId ?>" data-bs-slide="prev">
                                            <span class="carousel-control-prev-icon"></span>
                                        </button>
                                        <button class="carousel-control-next" type="button" data-bs-target="#<?= $carouselId ?>" data-bs-slide="next">
                                            <span class="carousel-control-next-icon"></span>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <?php if ($acordion->contenido_titulo_ver == 1) { ?>
                                <div class="col-12 mb-3 contenido-titulo-lista">
                                    <span><?= $acordion->contenido_titulo ?></span>
                                </div>
                            <?php } ?>

                            <div class="col-12 descripcion-lista mb-3">
                                <?= $acordion->contenido_descripcion ?>
                            </div>
                            
                        <?php elseif ($disenio == 5): ?>
                            <!-- Diseño 5: Una columna,  título, descripción -->

                            <?php if ($acordion->contenido_titulo_ver == 1) { ?>
                                <div class="col-12 mb-3 contenido-titulo-lista">
                                    <span><?= $acordion->contenido_titulo ?></span>
                                </div>
                            <?php } ?>

                            <div class="col-12 descripcion-lista mb-3">
                                <?= $acordion->contenido_descripcion ?>
                            </div>
							
						<?php elseif ($disenio == 6): ?>
                            <!-- Diseño 6: Una columna,  título, descripción, Contenido -->

                            <?php if ($acordion->contenido_titulo_ver == 1) { ?>
                                <div class="col-12 mb-3 contenido-titulo-lista">
                                    <span><?= $acordion->contenido_titulo ?></span>
                                </div>
                            <?php } ?>

                            <div class="col-12 descripcion-lista mb-3">
                                <?= $acordion->contenido_descripcion ?>
                            </div>
							
							<div class="col-12">
                                <div id="<?= $carouselId ?>" class="carousel slide mb-3" data-bs-ride="carousel">
                                    <div class="carousel-inner">
                                        <?php foreach ($imagenes as $index => $img): ?>
                                            <div class="carousel-item <?= $index == 0 ? 'active' : '' ?>">
                                                <img src="/images/<?= trim($img) ?>" class="d-block w-100" alt="Imagen <?= $index + 1 ?>">
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <?php if (count($imagenes) > 1): ?>
                                        <button class="carousel-control-prev" type="button" data-bs-target="#<?= $carouselId ?>" data-bs-slide="prev">
                                            <span class="carousel-control-prev-icon"></span>
                                        </button>
                                        <button class="carousel-control-next" type="button" data-bs-target="#<?= $carouselId ?>" data-bs-slide="next">
                                            <span class="carousel-control-next-icon"></span>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                        <?php endif; ?>
                        
                        
                    </div>
                </div>


            <?php elseif ( ($acordion->contenido_tipo == 7 || $acordion->contenido_tipo == 9) && $acordion->contenido_estado == 1 ): ?>
                <div class="contenido-detalle <?php echo ($key3 != 0) ? 'd-none' : ''; ?>" 
                    id="contenido-<?php echo $acordion->contenido_id; ?>">

                    <?php $disenio = $acordion->contenido_disenio; ?>

                    <div class="contenido_columna row">
                        
                        <?php if ($disenio == 1): ?>
                            <!-- Diseño 1: Dos columnas → Título (2 cols), Descripción y Contenido -->
                            <?php if ($acordion->contenido_titulo_ver == 1): ?>
                                <div class="col-12 mb-3 contenido-titulo-lista">
                                    <span><?php echo $acordion->contenido_titulo; ?></span>
                                </div>
                            <?php endif; ?>
                        
                            <div class="col-md-6 descripcion-lista mb-3">
                                <?php echo $acordion->contenido_descripcion; ?>
                            </div>
                        
                            <div class="col-md-6">
                                <?php if ($acordion->contenido_imagen): ?>
                                    <?php 
                                        $extension = strtolower(pathinfo($acordion->contenido_imagen, PATHINFO_EXTENSION));
                                        $is_pdf = ($extension === 'pdf');
                                    ?>
                        
                                    <?php if ($is_pdf): ?>
                                        <iframe 
                                            src="/images/<?php echo $acordion->contenido_imagen; ?>" 
                                            type="application/pdf" 
                                            width="100%" 
                                            height="500px"
                                            style="border: none;"></iframe>
                                    <?php else: ?>
                                        <img src="/images/<?php echo $acordion->contenido_imagen; ?>" 
                                            alt="<?php echo $acordion->contenido_titulo; ?>" 
                                            class="img-fluid rounded mb-3">
                                    <?php endif; ?>
                                <?php endif; ?>
                        
                                <?php if ($acordion->contenido_enlace): ?>
                                    <a href="<?php echo $acordion->contenido_enlace; ?>" 
                                       class="btn btn-primary" 
                                       <?php if ($acordion->contenido_enlace_abrir == 1) echo 'target="_blank"'; ?>>
                                       <?php echo $acordion->contenido_vermas ?: 'Ver Más'; ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        
                        <?php elseif ($disenio == 2): ?>
                            <!-- Diseño 2: Dos columnas → Título (2 cols), Contenido y Descripción -->
                            <?php if ($acordion->contenido_titulo_ver == 1): ?>
                                <div class="col-12 mb-3 contenido-titulo-lista">
                                    <span><?php echo $acordion->contenido_titulo; ?></span>
                                </div>
                            <?php endif; ?>
                        
                            <div class="col-md-6">
                                <?php if ($acordion->contenido_imagen): ?>
                                    <?php 
                                        $extension = strtolower(pathinfo($acordion->contenido_imagen, PATHINFO_EXTENSION));
                                        $is_pdf = ($extension === 'pdf');
                                    ?>
                        
                                    <?php if ($is_pdf): ?>
                                        <iframe 
                                            src="/images/<?php echo $acordion->contenido_imagen; ?>" 
                                            type="application/pdf" 
                                            width="100%" 
                                            height="500px"
                                            style="border: none;"></iframe>
                                    <?php else: ?>
                                        <img src="/images/<?php echo $acordion->contenido_imagen; ?>" 
                                            alt="<?php echo $acordion->contenido_titulo; ?>" 
                                            class="img-fluid rounded mb-3">
                                    <?php endif; ?>
                                <?php endif; ?>
                        
                                <?php if ($acordion->contenido_enlace): ?>
                                    <a href="<?php echo $acordion->contenido_enlace; ?>" 
                                       class="btn btn-primary" 
                                       <?php if ($acordion->contenido_enlace_abrir == 1) echo 'target="_blank"'; ?>>
                                       <?php echo $acordion->contenido_vermas ?: 'Ver Más'; ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        
                            <div class="col-md-6 descripcion-lista mb-3">
                                <?php echo $acordion->contenido_descripcion; ?>
                            </div>
                        
                        <?php elseif ($disenio == 3): ?>
                            <!-- Diseño 3: Una columna → Título, Contenido, Descripción -->
                            <?php if ($acordion->contenido_titulo_ver == 1): ?>
                                <div class="col-12 mb-3 contenido-titulo-lista">
                                    <span><?php echo $acordion->contenido_titulo; ?></span>
                                </div>
                            <?php endif; ?>
                        
                            <div class="col-12 mb-3">
                                <?php if ($acordion->contenido_imagen): ?>
                                    <?php 
                                        $extension = strtolower(pathinfo($acordion->contenido_imagen, PATHINFO_EXTENSION));
                                        $is_pdf = ($extension === 'pdf');
                                    ?>
                        
                                    <?php if ($is_pdf): ?>
                                        <iframe 
                                            src="/images/<?php echo $acordion->contenido_imagen; ?>" 
                                            type="application/pdf" 
                                            width="100%" 
                                            height="500px"
                                            style="border: none;"></iframe>
                                    <?php else: ?>
                                        <img src="/images/<?php echo $acordion->contenido_imagen; ?>" 
                                            alt="<?php echo $acordion->contenido_titulo; ?>" 
                                            class="img-fluid rounded mb-3">
                                    <?php endif; ?>
                                <?php endif; ?>
                        
                                <?php if ($acordion->contenido_enlace): ?>
                                    <a href="<?php echo $acordion->contenido_enlace; ?>" 
                                       class="btn btn-primary" 
                                       <?php if ($acordion->contenido_enlace_abrir == 1) echo 'target="_blank"'; ?>>
                                       <?php echo $acordion->contenido_vermas ?: 'Ver Más'; ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        
                            <div class="col-12 descripcion-lista mb-3">
                                <?php echo $acordion->contenido_descripcion; ?>
                            </div>
                        
                        <?php elseif ($disenio == 4): ?>
                            <!-- Diseño 4: Una columna → Contenido, Título, Descripción -->
                            <div class="col-12 mb-3">
                                <?php if ($acordion->contenido_imagen): ?>
                                    <?php 
                                        $extension = strtolower(pathinfo($acordion->contenido_imagen, PATHINFO_EXTENSION));
                                        $is_pdf = ($extension === 'pdf');
                                    ?>
                        
                                    <?php if ($is_pdf): ?>
                                        <iframe 
                                            src="/images/<?php echo $acordion->contenido_imagen; ?>" 
                                            type="application/pdf" 
                                            width="100%" 
                                            height="500px"
                                            style="border: none;"></iframe>
                                    <?php else: ?>
                                        <img src="/images/<?php echo $acordion->contenido_imagen; ?>" 
                                            alt="<?php echo $acordion->contenido_titulo; ?>" 
                                            class="img-fluid rounded mb-3">
                                    <?php endif; ?>
                                <?php endif; ?>
                        
                                <?php if ($acordion->contenido_enlace): ?>
                                    <a href="<?php echo $acordion->contenido_enlace; ?>" 
                                       class="btn btn-primary" 
                                       <?php if ($acordion->contenido_enlace_abrir == 1) echo 'target="_blank"'; ?>>
                                       <?php echo $acordion->contenido_vermas ?: 'Ver Más'; ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        
                            <?php if ($acordion->contenido_titulo_ver == 1): ?>
                                <div class="col-12 mb-3 contenido-titulo-lista">
                                    <span><?php echo $acordion->contenido_titulo; ?></span>
                                </div>
                            <?php endif; ?>
                        
                            <div class="col-12 descripcion-lista mb-3">
                                <?php echo $acordion->contenido_descripcion; ?>
                            </div>
                            
                        <?php elseif ($disenio == 5): ?>
                            <!-- Diseño 5: Una columna →  Título, Descripción -->
                        
                            <?php if ($acordion->contenido_titulo_ver == 1): ?>
                                <div class="col-12 mb-3 contenido-titulo-lista">
                                    <span><?php echo $acordion->contenido_titulo; ?></span>
                                </div>
                            <?php endif; ?>
                        
                            <div class="col-12 descripcion-lista mb-3">
                                <?php echo $acordion->contenido_descripcion; ?>
                            </div>
							
						<?php elseif ($disenio == 6): ?>
                            <!-- Diseño 5: Una columna →  Título, Descripción, Contenido -->
                        
                            <?php if ($acordion->contenido_titulo_ver == 1): ?>
                                <div class="col-12 mb-3 contenido-titulo-lista">
                                    <span><?php echo $acordion->contenido_titulo; ?></span>
                                </div>
                            <?php endif; ?>
                        
                            <div class="col-12 descripcion-lista mb-3">
                                <?php echo $acordion->contenido_descripcion; ?>
                            </div>
							
							<div class="col-12 mb-3">
                                <?php if ($acordion->contenido_imagen): ?>
                                    <?php 
                                        $extension = strtolower(pathinfo($acordion->contenido_imagen, PATHINFO_EXTENSION));
                                        $is_pdf = ($extension === 'pdf');
                                    ?>
                        
                                    <?php if ($is_pdf): ?>
                                        <iframe 
                                            src="/images/<?php echo $acordion->contenido_imagen; ?>" 
                                            type="application/pdf" 
                                            width="100%" 
                                            height="500px"
                                            style="border: none;"></iframe>
                                    <?php else: ?>
                                        <img src="/images/<?php echo $acordion->contenido_imagen; ?>" 
                                            alt="<?php echo $acordion->contenido_titulo; ?>" 
                                            class="img-fluid rounded mb-3">
                                    <?php endif; ?>
                                <?php endif; ?>
                        
                                <?php if ($acordion->contenido_enlace): ?>
                                    <a href="<?php echo $acordion->contenido_enlace; ?>" 
                                       class="btn btn-primary" 
                                       <?php if ($acordion->contenido_enlace_abrir == 1) echo 'target="_blank"'; ?>>
                                       <?php echo $acordion->contenido_vermas ?: 'Ver Más'; ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                            
                        <?php endif; ?>

                    </div>
                </div>

            <?php endif; ?>
        <?php endforeach; ?>

    </div>
    <div class="lista" id="contenedorLista">
        <?php $in = 0; ?>
        <?php foreach ($acordioncontent as $key3 => $acordion): ?>
			<?php if ($acordion->contenido_estado == 1) { ?>
				<div class="item <?php echo ($in > 2) ? 'd-none' : ''; ?>" data-index="<?php echo $in; ?>">
					<div class="list-group-item list-group-item-action text-center" data-id="contenido-<?php echo $acordion->contenido_id; ?>">
						<?php
							$imagenes = explode(',', $acordion->contenido_imagen);
						?>
						<?php if ($imagenes && !empty($imagenes[0])): ?>
							<?php
								$extension = strtolower(pathinfo($imagenes[0], PATHINFO_EXTENSION));
								if ($extension === 'pdf'):
							?>
								<i class="fas fa-file-pdf fa-3x text-danger mb-1"></i>
							<?php else: ?>
								<img src="/images/<?php echo $imagenes[0]; ?>" class="img-fluid rounded mb-1 img-lista" alt="Imagen" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="<?php echo $acordion->contenido_titulo; ?>">
							<?php endif; ?>
						<?php endif; ?>
						<div class="titulo-item d-none"><?php echo $acordion->contenido_titulo; ?></div>
					</div>
				</div>
				<?php $in++; ?>
			<?php } ?>
        <?php endforeach; ?>

        
        <div class="lista-bottom">
            <hr class="line-item res-none">
            <!-- Botones fijos -->
            <div class="d-block">
                <button id="btnDown" class="btn btn-sm btn-lista btn-lista1 mb-1 res-none">
                    <i class="fa-solid fa-arrow-down"></i>
                </button>
            </div>
        </div>
        
        <!-- Línea vertical -->
        <hr class="line-item linea-vertical web-none">

        <!-- Botón en línea horizontal -->
        <div class="d-flex gap-1 justify-content-center web-none">
            <button id="btnRight" class="btn btn-sm btn-lista btn-lista4 web-none ">
                <i class="fa-solid fa-arrow-right"></i>
            </button>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.lista').forEach(lista => {
    const bottom = lista.querySelector('.lista-bottom'); 
    const btnDown  = lista.querySelector('#btnDown')  || lista.querySelector('.btn-lista1');
    const btnRight = lista.querySelector('#btnRight') || lista.querySelector('.btn-lista4');
    const contents = document.querySelectorAll('.contenido-detalle');

    let items = Array.from(lista.querySelectorAll('.item'));
    const visibleCount = 4;

    function render() {
      if (!bottom) return;
      items.forEach(el => lista.insertBefore(el, bottom));
      items.forEach((el, i) => el.classList.toggle('d-none', i >= Math.min(visibleCount, items.length)));
    }

    function rotateUp() {
      if (items.length === 0) return;
      const first = items.shift();
      items.push(first);
      render();
    }

    btnDown?.addEventListener('click', rotateUp);
    btnRight?.addEventListener('click', rotateUp);

    // 🔹 Click en miniatura
    lista.querySelectorAll('.list-group-item').forEach(item => {
      item.addEventListener('click', function () {
        // quitar active
        document.querySelectorAll('.list-group-item').forEach(i => i.classList.remove('active'));
        // ocultar todo (quitamos visible y también d-none por si viene en HTML)
        contents.forEach(c => {
          c.classList.remove('visible');
          c.classList.add('d-none');
        });

        // activar seleccionado
        this.classList.add('active');
        const contentId = this.getAttribute('data-id');
        const contenido = document.getElementById(contentId);

        if (contenido) {
          // quitamos d-none ANTES de animar
          contenido.classList.remove('d-none');
          setTimeout(() => contenido.classList.add('visible'), 10);
        }
      });
    });

    // Inicializar vista
    render();
    const firstLi = lista.querySelector('.list-group-item');
    if (firstLi) {
      firstLi.classList.add('active');
      const cid = firstLi.getAttribute('data-id');
      const contenidoInicial = document.getElementById(cid);
      if (contenidoInicial) {
        contenidoInicial.classList.remove('d-none');
        contenidoInicial.classList.add('visible');
      }
    }
  });
});


</script>
