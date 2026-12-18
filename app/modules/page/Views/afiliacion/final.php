<div class="container py-2 pt-3 mb-5">
  <div class="row justify-content-center align-items-center">
    <div class="col-12 text-center mt-5">
      <svg xmlns="http://www.w3.org/2000/svg" height="20em" viewBox="0 0 512 512"><!--! Font Awesome Free 6.4.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2023 Fonticons, Inc. -->
        <style>
          svg {
            fill: #88a231
          }
        </style>
        <path d="M256 48a208 208 0 1 1 0 416 208 208 0 1 1 0-416zm0 464A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-111 111-47-47c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l64 64c9.4 9.4 24.6 9.4 33.9 0L369 209z" />
      </svg>
    </div>
    <div class="col-12 text-center mt-4">
      <span class="span">
        <?php if ($_GET['envio'] == 1) { ?>
          El formulario ha sido diligenciado correctamente,
          Se ha enviado un enlace al correo: <span style="font-weight: bold;"><?php echo $_GET['correo']; ?></span style="font-weight: bold;"> para
          firmar el documento.
        <?php } else { ?>
          <span>Ha ocurrido un error al enviar el correo inténtelo de nuevo</span>
        <?php } ?>
      </span>
    </div>
  </div>
</div>
<style>
  .span{
    font-size: 2rem;

  }
</style>