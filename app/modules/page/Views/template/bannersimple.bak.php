<?php 
$index = 0; // reinicio para imágenes
?>

<!-- Bloque de imágenes -->
<div class="image-container-home">
    <?php foreach ($this->contenidos as $rescontenido): ?>
        <?php foreach ($rescontenido['hijos'] as $resbanner) { 
            $banner = $resbanner['detalle']; ?>
            <img src="/images/<?php echo $banner->contenido_imagen; ?>"
                 alt="<?php echo $banner->contenido_titulo ?: 'Imagen '.$index; ?>"
                 class="img-carousel-home img <?php echo $index === 0 ? 'active' : 'd-none'; ?> animate-hover"
                 data-index="<?php echo $index; ?>">
            <?php $index++; ?>
        <?php } ?>
    <?php endforeach ?>
</div>

<script>
const circles = document.querySelectorAll('.list-circle .rounded-circle');
const images = document.querySelectorAll('.image-container-home img');
let currentIndex = 0;
let total = images.length;

function showSlide(index) {
    circles.forEach(c => c.classList.remove('active'));
    images.forEach(img => img.classList.add('d-none'));

    circles[index].classList.add('active');
    images[index].classList.remove('d-none');

    currentIndex = index;
}

circles.forEach((circle, i) => {
    circle.addEventListener('click', () => {
        showSlide(i);
    });
});

setInterval(() => {
    let nextIndex = (currentIndex + 1) % total;
    showSlide(nextIndex);
}, 3000);
</script>