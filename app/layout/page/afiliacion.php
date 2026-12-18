<!DOCTYPE html>
<html lang="es">
<head>
     <?php $infopageModel = new Page_Model_DbTable_Informacion();
    $infopage = $infopageModel->getById(1);
    ?>
	<meta charset="UTF-8">
	<title><?= $this->_titlepage ?></title>
	<meta name="description" content="<?= $this->_data['metadescription']; ?>" />
	<meta name="keywords" content="<?= $this->_data['metakeywords']; ?>"/>
	<link rel="stylesheet" type="text/css" href="/scripts/carousel/carousel.css">
	<link rel="stylesheet" href="/components/bootstrap/dist/css/bootstrap.min.css">
		<link rel="stylesheet" href="/components/bootstrap-fileinput/css/fileinput.css">
	<link rel="stylesheet" href="/skins/page/css/globalaf.css?v=1.6">
	<link rel="stylesheet" href="/skins/page/css/sive.css">
	<link rel="shortcut icon" href="/favicon.ico">
		<link href='https://fonts.googleapis.com/css?family=Arizonia' rel='stylesheet' type='text/css'>
	<link href='https://fonts.googleapis.com/css?family=Great+Vibes' rel='stylesheet' type='text/css'>
	<link href="https://fonts.googleapis.com/css2?family=Euphoria+Script&family=Homemade+Apple&family=Miss+Fajardose&display=swap" rel="stylesheet">
	<script type="text/javascript" id="www-widgetapi-script" src="https://s.ytimg.com/yts/jsbin/www-widgetapi-vflS50iB-/www-widgetapi.js" async=""></script>
	<script src="https://www.youtube.com/player_api"></script>
	<?= $infopage->info_pagina_scripts; ?>
	<meta name="viewport" content="width=device-width, user-scalable=no">
		<script src="/components/jquery/dist/jquery.min.js"></script>
	<script src="/scripts/popper.min.js"></script>
	<script src="/components/bootstrap/dist/js/bootstrap.min.js"></script>
	<script type="text/javascript" src="/scripts/carousel/carousel.js"></script>
		<script src="/skins/page/js/main.js?v=1.0"></script>
	
	<script src="https://www.google.com/recaptcha/api.js?render=6Ld0uaApAAAAAP_XAuDwqLfqHPnAJRkLZnVGiJnI" async defer></script>
	
</head>
<body class="mt-0">
	<header class="position-relative header-afil">
		<?= $this->_data['header']; ?>
	</header>
	<div><?= $this->_data['flotantes']; ?></div>
	<div><?= $this->_content ?></div>
	<footer>
		<?= $this->_data['footer']; ?>
	</footer>


				<link rel="stylesheet" href="/components/bootstrap-fileinput/css/fileinput.css">
	<script src="/components/bootstrap-fileinput/js/fileinput.min.js"></script>
    <script src="/components/bootstrap-fileinput/js/locales/es.js"></script>
    

</body>
</html>