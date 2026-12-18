<!DOCTYPE html>
<html lang="es">
<head>
     <?php $infopageModel = new Page_Model_DbTable_Informacion();
    $infopage = $infopageModel->getById(1);
    ?>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, minimum-scale=0.5">
	<title><?= $this->_titlepage ?></title>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
	<meta name="description" content="<?= $this->_data['metadescription']; ?>" />
	<meta name="keywords" content="<?= $this->_data['metakeywords']; ?>"/>
	<link rel="stylesheet" type="text/css" href="/scripts/carousel/carousel.css">
	<link rel="stylesheet" href="/components/bootstrap/dist/css/bootstrap.min.css">
	<style>
		:root {
			--azulOscuro: <?= $infopage->info_pagina_color ?? '#1f3d82' ?>;
			--morado: <?= $infopage->info_pagina_color1 ?? '#670081' ?>;
			--azul: <?= $infopage->info_pagina_color2 ?? '#0094ff' ?>;
			--moradoClaro: <?= $infopage->info_pagina_color3 ?? '#735ca3' ?>;
			--gris: <?= $infopage->info_pagina_color4 ?? '#666768' ?>;
			--degrade: <?= $infopage->info_pagina_color5 ?? 'linear-gradient(to right, #60db3e, #beea06)' ?>;
		}
		.body-index::before {
			background: url("/images/<?= $infopage->info_pagina_imgfondo ?>") no-repeat center center;
		}

		.body-interno::before {
			background: url("/images/<?= $infopage->info_pagina_imgfondointerna ?>") no-repeat center center;
		}

		.custom-panel-home {
			background-image: url("/images/<?= $infopage->info_pagina_lateral ?>");
		}
	</style>
	<link rel="stylesheet" href="/skins/page/css/global.css?v=2.1">
	<!--<link rel="stylesheet" href="/skins/page/css/globalWeb.css">-->
	<link rel="shortcut icon" href="/favicon.ico">
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

	<?= $infopage->info_pagina_scripts; ?>

	<script src="/components/jquery/dist/jquery.min.js"></script>
	
		
	<!--<script src="https://www.google.com/recaptcha/api.js?render=6Ld0uaApAAAAAP_XAuDwqLfqHPnAJRkLZnVGiJnI" async defer></script>-->

</head>
<body>
	
	<?= $this->_content ?>

	<link rel="stylesheet" href="/components/bootstrap-fileinput/css/fileinput.css">
	<script src="/components/bootstrap-fileinput/js/fileinput.min.js"></script>
    <script src="/components/bootstrap-fileinput/js/locales/es.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/skins/page/js/main.js?v=1.07"></script>
    

</body>
</html>