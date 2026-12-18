<div class="row">
    
    <!-- Contenido a la derecha -->
    <div class="col-lg-10  contenido-wrapper">
        <div class="ms-3">
            <?php foreach ($acordioncontent as $key3 => $acordion): ?>
                <?php if ($acordion->contenido_tipo == 8): ?>
                    <div class="contenido-detalle <?php echo ($key3 != 0) ? 'd-none' : ''; ?>" 
                        id="contenido-<?php echo $acordion->contenido_id; ?>">

                        <?php
                            $imagenes = explode(',', $acordion->contenido_imagen);
                            $carouselId = 'carousel-' . $acordion->contenido_id;
                        ?>
                        <?php if ($imagenes): ?>
                            <div class="mb-3 d-flex contenido-titulo-lista">
                                <span><?php echo $acordion->contenido_titulo; ?></span>
                            </div>
                        <?php endif; ?>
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

                        <div class="descripcion-lista mb-3">
                            <?= $acordion->contenido_descripcion ?>
                        </div>
                    </div>

                <?php elseif ($acordion->contenido_tipo == 7 || $acordion->contenido_tipo == 9): ?>
                    <div class="contenido-detalle <?php echo ($key3 != 0) ? 'd-none' : ''; ?>" 
                        id="contenido-<?php echo $acordion->contenido_id; ?>">

                        <?php if ($acordion->contenido_imagen): ?>
                            <div class="mb-3 d-flex contenido-titulo-lista">
                                <span><?php echo $acordion->contenido_titulo; ?></span>
                                <img src="/images/<?php echo $acordion->contenido_imagen; ?>" class="img-fluid ms-3" alt="Imagen">
                            </div>
                        <?php endif; ?>

                        <div class="descripcion-lista mb-3">
                            <?php echo $acordion->contenido_descripcion; ?>
                        </div>

                        <?php if ($acordion->contenido_enlace): ?>
                            <div>
                                <a href="<?php echo $acordion->contenido_enlace; ?>" 
                                class="btn btn-primary" 
                                <?php if ($acordion->contenido_enlace_abrir == 1) echo 'target="_blank"'; ?>>
                                    <?php echo $acordion->contenido_vermas ?: 'Ver Más'; ?>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>

        </div>
    </div>
    
    <div class="col-lg-2">
        <div class="lista" id="contenedorLista">
            <?php $in = 0; ?>
            <?php foreach ($acordioncontent as $key3 => $acordion): ?>
                <div class="item <?php echo ($in > 2) ? 'd-none' : ''; ?>" data-index="<?php echo $in; ?>">
                    <div class="list-group-item list-group-item-action text-center p-2" data-id="contenido-<?php echo $acordion->contenido_id; ?>">
                        <?php
                            $imagenes = explode(',', $acordion->contenido_imagen);
                        ?>
                        <?php if ($imagenes): ?>
                            <img src="/images/<?php echo $imagenes[0]; ?>" class="img-fluid rounded mb-1 img-lista" alt="Imagen">
                        <?php endif; ?>
                        <div class="titulo-item"><?php echo $acordion->contenido_titulo; ?></div>
                    </div>
                </div>
                <?php $in++; ?>
            <?php endforeach; ?>

            <hr class="line-item">
            <!-- Botones fijos -->
            <div class="d-block">
                <button id="btnDown" class="btn btn-sm btn-lista btn-lista1 mb-1"><i class="fa-solid fa-arrow-down"></i></button>
                <button id="btnUp" class="btn btn-sm d-none btn-lista btn-lista2 mb-2"><i class="fa-solid fa-arrow-up"></i></button>
            </div>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.lista').forEach(lista => {
        const allItems = lista.querySelectorAll('.item');
        const listGroupItems = lista.querySelectorAll('.list-group-item');
        const btnDown = lista.querySelector('.btn-lista1');
        const btnUp = lista.querySelector('.btn-lista2');
        const visibleCount = 3;
        let startIndex = 0;

        const contents = document.querySelectorAll('.contenido-detalle');

        function updateList() {
            allItems.forEach((item, i) => {
                item.classList.toggle('d-none', i < startIndex || i >= startIndex + visibleCount);
            });
            btnUp.classList.toggle('d-none', startIndex === 0);
            btnDown.classList.toggle('d-none', startIndex + visibleCount >= allItems.length);
        }

        // Scroll hacia abajo
        btnDown?.addEventListener('click', () => {
            if (startIndex + visibleCount < allItems.length) {
                startIndex++;
                updateList();
            }
        });

        // Scroll hacia arriba
        btnUp?.addEventListener('click', () => {
            if (startIndex > 0) {
                startIndex--;
                updateList();
            }
        });

        // Activar ítem y mostrar contenido relacionado
        listGroupItems.forEach(item => {
            item.addEventListener('click', function () {
                // Quitar clase active en todos los ítems de todas las listas
                document.querySelectorAll('.list-group-item').forEach(i => i.classList.remove('active'));
                // Ocultar todos los contenidos
                contents.forEach(c => c.classList.add('d-none'));
                // Activar el actual
                this.classList.add('active');
                const contentId = this.getAttribute('data-id');
                document.getElementById(contentId)?.classList.remove('d-none');
            });
        });

        updateList(); // Inicial
    });
});
</script>
