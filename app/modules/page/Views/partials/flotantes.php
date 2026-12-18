<div class="flotantes d-block d-sm-block">
<?php foreach ($this->flotantes as $key => $flotante){ ?>
     <?php if ($flotante->publicidad_estado==1){ ?>
     <a  href="<?php echo $flotante->publicidad_enlace ?>"  <?php if ($flotante->publicidad_tipo_enlace==1){ ?>  target="_blank" <?php }?> data-bs-toggle="tooltip" data-placement="left" title="<?php echo $flotante->publicidad_nombre ?>"><img src="/images/<?php echo $flotante->publicidad_imagen ?>" alt=""></a>
     <?php }?>
     <?php }?>
</div>