<?php if($_GET['mod']!="detalle_solicitud"){ ?>
<?php
// Obtener la URL actual
$current_url = $_SERVER['REQUEST_URI'];

// Verificar si la URL contiene la palabra "step"
if (strpos($current_url, 'step') === false) {
    
	echo '
	<div class="header-content-home">
		<div class="container">
			<div class="row text-center justify-content-center mt-2 mb-2">

				<img src="/skins/page/images/corte2/logo.png" class="logo3">
			

			</div>
		</div>
	</div>';
    
} else {
    echo '
    <div class="header-content-home2 py-2">
        <div class="container">
            <div class="row">
                <div class="d-flex justify-content-between align-items-center col-12">
                    <img src="/skins/page/images/corte2/logo.png" class="logo3">
                    <div class="text-end">
                        <div class="align-items-center justify-content-center">
                            <span class="text-header">FORMATO VINCULACIÓN DE ASOCIADOS</span>
                            <img src="/skins/page/images/corte2/Icono-Header.png" class="icono-header">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>';
}
?>

<?php } ?>

