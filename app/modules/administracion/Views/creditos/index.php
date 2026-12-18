<h1 class="titulo-principal py-2"><i class="fas fa-file-signature"></i> <?php echo $this->titlesection; ?></h1>

<div class="container-fluid">
    <div class="content-dashboard">
        <div class="row">
            <div class="ratio ratio-16x9">
                <?= $this->cedula; ?>
                <iframe src="https://creditos.fesdis.com.co/administracion/loginuser/index?user=<?= $this->cedula ?>&autologin=Fesdis.2018"></iframe>
            </div>
        </div>
    </div>
</div>