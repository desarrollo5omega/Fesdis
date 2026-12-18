<?php echo $this->bannerprincipal; ?>
<div class="internas pt-5">
    <?php echo $this->contenido; ?>
</div>

<style>
    .internas {
        margin-top: 100px;
    }

    @media (max-width:576px) {
        .internas {
            margin-top: 50px;
        }
    }
</style>