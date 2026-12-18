<?php if($contenido->contenido_estado == 1){ ?>
	<div class="caja-contenido-simple diseno-4" style="background-color: <?php if($contenido->contenido_fondo_color){ echo  $contenido->contenido_fondo_color;  } else if($colorfondo){ echo $colorfondo; }   ?>">
		
		<?php if($contenido->contenido_titulo_ver == 1){ ?>
			<div class="mb-3 d-flex contenido-titulo-lista">
				<span><?php echo $contenido->contenido_titulo; ?></span>
			</div>
		<?php } ?>
		<?php if($contenido->contenido_imagen){ ?>
			<div class="imagen-contenido">
				<div><img src="/images/<?php echo $contenido->contenido_imagen; ?>"></div>
			</div>
		<?php } ?>

		<div>
			<div class="descripcion">
				<?php echo $contenido->contenido_descripcion; ?>
			</div>
			<?php if ($contenido->contenido_enlace) { ?>
				<div>
					<a href="<?php echo $contenido->contenido_enlace ?>" <?php if ($contenido->contenido_enlace_abrir == 1) { ?> target="blank" <?php } ?> class="btn btn-block btn-vermas"> <?php if( $contenido->contenido_vermas){ ?><?php echo $contenido->contenido_vermas; ?><?php } else { ?>Ver Más<?php } ?></a>
				</div>
			<?php } ?>
		</div>
	</div>
<?php } ?>