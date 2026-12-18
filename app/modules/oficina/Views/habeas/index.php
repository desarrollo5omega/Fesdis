<style>
    a {
        text-decoration: none;
        color: black;
    }
    
	.containers {
		margin-left: 23px !important;
    	margin-right: 7px !important;
		margin-top: 10px;
	}

	.card-custom {
		display: flex;
		border-radius: 8px;
		cursor: pointer;
		text-align: justify;
	}

	.card-custom i {
		font-size: 25px;
	}

	.bg-1 {
		background-color: #d1e7dd;
		border-color: #badbcc;
	}

	.bg-2 {
		background-color: #cfe2ff;
		border-color: #b6d4fe;
	}

	.bg-3 {
		background-color: #e2e3e5;
		border-color: #d3d6d8;
	}

	.bg-4 {
		background-color: #fff3cd;
		border-color: #ffecb5;
	}

	.bg-5 {
		background-color: #cff4fc;
		border-color: #b6effb;
	}

	.bg-7 {
		background-color: #d3d3d4;
		border-color: #bcbebf;
	}


	.hv-1:hover {
		background-color: #d1e7dd;
		border-color: #badbcc;
	}

	.hv-2:hover {
		background-color: #cfe2ff;
		border-color: #b6d4fe;
	}

	.hv-3:hover {
		background-color: #e2e3e5;
		border-color: #d3d6d8;
	}

	.hv-4:hover {
		background-color: #fff3cd;
		border-color: #ffecb5;
	}

	.hv-5:hover {
		background-color: #cff4fc;
		border-color: #b6effb;
	}

	.hv-7:hover {
		background-color: #d3d3d4;
		border-color: #bcbebf;
	}

	.icono-menu-home {
		width: 60px;
		height: 60px;
		display: flex;
		justify-content: center;
		align-items: center;
		border-radius: 10px;
	}

</style>

<h1 class="titulo-principal py-2"><?php echo $this->titlesection; ?></h1>

<div class="container-fluid">
    <div class="content-dashboard">
        <?php
        // Agrupar documentos por categoría
        $categoriasAgrupadas = [];
        foreach ($this->lists as $content) {
            $categoria = $this->getCategoria[$content->documentos_categoria];
            if (!isset($categoriasAgrupadas[$categoria])) {
                $categoriasAgrupadas[$categoria] = [];
            }
            $categoriasAgrupadas[$categoria][] = $content;
        }

        // Mostrar las categorías con sus respectivos documentos
        foreach ($categoriasAgrupadas as $categoria => $documentos) { ?>
            <div class="row">
                <!-- Título de la categoría -->
                <div class="col-12">
					<div class="text-center mb-4">
						<span class="subtitle">Categoría <?= $categoria ?></span>
					</div>
                </div>

                <?php foreach ($documentos as $content) { ?>
                    <div class="col-lg-6 col-12 card-custom">
                        <a href="/files/<?= $content->documentos_archivo; ?>" target="_blank">
                            <div class="row m-1">
                                <div class="col-1 icono-menu-home">
                                    <i class="fas fa-folder-open"></i>
                                </div>
                                <div class="col">
                                    <label><b><?= $content->documentos_fecha; ?></b></label>
                                    <p class="m-0"><?= $content->documentos_name; ?></p>
                                    <small style="font-size: 10px"><?= $categoria; ?></small>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php } ?>
            </div>
        <?php } ?>
    </div>
</div>


<script>
    // Lista de clases de fondo y hover
    const bgClasses = ['bg-1', 'bg-2', 'bg-3', 'bg-4', 'bg-5', 'bg-7'];
    const hvClasses = ['hv-1', 'hv-2', 'hv-3', 'hv-4', 'hv-5', 'hv-7'];
    
    // Selecciona todos los divs con la clase "card-custom"
    const cards = document.querySelectorAll('.card-custom');
    const dentro = document.querySelectorAll('.icono-menu-home');
    
    // Recorre cada tarjeta y el contenido dentro
    cards.forEach((card, index) => {
        // Generar un índice aleatorio para el fondo y el hover
        const randomIndex = Math.floor(Math.random() * bgClasses.length);
        const randomIndex2 = Math.floor(Math.random() * hvClasses.length);
        
        // Aplicar la clase de fondo al correspondiente "icono-menu-home"
        if (dentro[index]) {
            dentro[index].classList.add(bgClasses[randomIndex2]);
        }
        
        // Aplicar la clase de hover a la tarjeta correspondiente
        card.classList.add(hvClasses[randomIndex2]);
    });

</script>
