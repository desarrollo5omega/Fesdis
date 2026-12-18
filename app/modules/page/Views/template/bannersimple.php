<?php 
$index = 0; // reinicio para imágenes
?>

<!-- Bloque de imágenes -->
<div class="image-container-home">
    <?php foreach ($this->contenidos as $rescontenido): ?>
        <?php foreach ($rescontenido['hijos'] as $resbanner) { 
            $banner = $resbanner['detalle']; 
            $hasLink = !empty($banner->contenido_enlace);
            $target = '';
            if ($hasLink) {
                if ($banner->contenido_enlace_abrir == 1) {
                    $target = ' target="_blank"';
                } else {
                    $target = '';
                }
            }
            ?>
            
            <?php if ($hasLink): ?>
                <a href="<?php echo $banner->contenido_enlace; ?>"<?php echo $target; ?> class="banner-link">
            <?php endif; ?>
            
            <img src="/images/<?php echo $banner->contenido_imagen; ?>"
                 alt="<?php echo $banner->contenido_titulo ?: 'Imagen '.$index; ?>"
                 class="img-carousel-home img <?php echo $index === 0 ? 'active' : 'd-none'; ?> animate-hover<?php echo $hasLink ? ' clickable' : ''; ?>"
                 data-index="<?php echo $index; ?>">
            
            <?php if ($hasLink): ?>
                </a>
            <?php endif; ?>
            
            <?php $index++; ?>
        <?php } ?>
    <?php endforeach ?>
</div>

<script>
const circles = document.querySelectorAll('.list-circle .rounded-circle');
const images = document.querySelectorAll('.image-container-home img');
const bannerLinks = document.querySelectorAll('.image-container-home .banner-link');
let currentIndex = 0;
let total = images.length;

function showSlide(index) {
    circles.forEach(c => c.classList.remove('active'));
    images.forEach(img => img.classList.add('d-none'));
    
    // También ocultar los enlaces si existen
    bannerLinks.forEach(link => link.style.display = 'none');

    circles[index].classList.add('active');
    images[index].classList.remove('d-none');
    
    // Mostrar el enlace correspondiente si existe
    if (bannerLinks[index]) {
        bannerLinks[index].style.display = 'block';
    }

    currentIndex = index;
}

circles.forEach((circle, i) => {
    circle.addEventListener('click', (e) => {
        e.preventDefault();
        showSlide(i);
    });
});

// Auto-advance carousel
let autoSlideInterval = setInterval(() => {
    let nextIndex = (currentIndex + 1) % total;
    showSlide(nextIndex);
}, 4000); // Aumentado a 4 segundos para dar más tiempo al usuario

// Pausar auto-advance cuando el usuario interactúa
const imageContainer = document.querySelector('.image-container-home');
if (imageContainer) {
    imageContainer.addEventListener('mouseenter', () => {
        clearInterval(autoSlideInterval);
    });
    
    imageContainer.addEventListener('mouseleave', () => {
        autoSlideInterval = setInterval(() => {
            let nextIndex = (currentIndex + 1) % total;
            showSlide(nextIndex);
        }, 4000);
    });
}

// Inicializar mostrando el primer slide correctamente
if (total > 0) {
    showSlide(0);
}
</script>