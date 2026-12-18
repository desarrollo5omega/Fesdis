<!doctype html>
<html>
<head>
    <?php $infopageModel = new Page_Model_DbTable_Informacion();
    $infopage = $infopageModel->getById(1);
    ?>
    <meta charset="UTF-8">
    <meta name=viewport content="width=device-width, initial-scale=1.0">
    <title><?= $this->_titlepage ?></title>
    <style>
    :root {
    --azulOscuro: <?= $infopage->info_pagina_color ?? '#1f3d82' ?>;
    --morado: <?= $infopage->info_pagina_color1 ?? '#670081' ?>;
    --azul: <?= $infopage->info_pagina_color2 ?? '#0094ff' ?>;
    --moradoClaro: <?= $infopage->info_pagina_color3 ?? '#735ca3' ?>;
    --gris: <?= $infopage->info_pagina_color4 ?? '#666768' ?>;
    --degrade: <?= $infopage->info_pagina_color5 ?? 'linear-gradient(to right, #60db3e, #beea06)' ?>;
    }
    </style>
    <link rel="stylesheet" href="/components/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/skins/oficina/css/global.css">
    <link rel="stylesheet" href="/components/Font-Awesome/css/all.css">
    <link rel="stylesheet" href="/components/bootstrap-fileinput/css/fileinput.css">
    <script src="/components/jquery/dist/jquery.min.js"></script>
    <!-- SweetAlert -->
	<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="login-fondo">

    <?= $this->_content ?>

    
    <script src="/components/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="/components/bootstrap-validator/dist/validator.min.js"></script>
    <script src="/skins/oficina/js/main.js?v=1"></script>
    <script src="/components/tinymce/tinymce.min.js"></script>
    <script src="/components/bootstrap-fileinput/js/fileinput.min.js"></script>
    <script src="/components/bootstrap-fileinput/js/locales/es.js"></script>
</body>
</html>
