<!doctype html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name=viewport content="width=device-width, initial-scale=1.0">
    <title><?= $this->_titlepage ?></title>

    <link rel="stylesheet" href="/components/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/skins/oficina/css/global.css">
    <link rel="stylesheet" href="/components/Font-Awesome/css/all.css">
    <link rel="stylesheet" href="/components/bootstrap-fileinput/css/fileinput.css">
    <script src="/components/jquery/dist/jquery.min.js"></script>
    <!-- SweetAlert -->
	<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body id="contenido_panel2">


        <?= $this->_content ?>

    
    <script src="/components/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="/components/bootstrap-validator/dist/validator.min.js"></script>
    <script src="/skins/oficina/js/main.js"></script>
    <script src="/components/tinymce/tinymce.min.js"></script>
    <script src="/components/bootstrap-fileinput/js/fileinput.min.js"></script>
    <script src="/components/bootstrap-fileinput/js/locales/es.js"></script>
</body>
</html>
