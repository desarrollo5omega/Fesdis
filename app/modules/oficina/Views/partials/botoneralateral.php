
<div class="name_login">Hola ! <?= $_SESSION["kt_oficina_login_name"]; ?></div>
<ul class="nav-list">	
	<!-- Proyecta tu futuro -->
	<li class="nav-item">
		<div class="accordion-header">
			<i class="fas fa-piggy-bank"></i> Proyecta tu futuro
			<span class="icon-chevron"><i class="fas fa-chevron-down"></i></span>
		</div>
		<ul class="accordion-content">
			<li><a href="/oficina/ahorros"><i class="fas fa-file-invoice-dollar"></i><span>Creación o modificación de ahorro</span></a></li>
			<li><a href="/oficina/simulador"><i class="fas fa-calculator"></i><span>Simulador de ahorro</span></a></li>
			<li><a href="/oficina/retiro"><i class="fas fa-piggy-bank"></i><span>Retiro ahorros a la vista</span></a></li>
		</ul>
	</li>

	<!-- Solicita tu crédito -->
	<li class="nav-item">
		<a class="accordion-header" href="/oficina/creditos">
			<i class="fas fa-file-signature"></i> Solicita tu crédito
		</a>
	</li>

	<!-- Retiro definitivo -->
	<li class="nav-item">
		<a class="accordion-header"  href="/oficina/solretiro">
			<i class="fa-solid fa-person-walking-dashed-line-arrow-right"></i> Solicitud retiro definitivo
		</a>
	</li>

	<!-- Auxilios de solidaridad -->
	<li class="nav-item">
		<a class="accordion-header"  href="/oficina/solicitudauxilios">
			<i class="fas fa-hands-helping"></i> Auxilios de solidaridad
		</a>
	</li>

	<!-- Boletería convenios -->
	<li class="nav-item">
		<a class="accordion-header"  href="/oficina/boleteria">
			<i class="fas fa-ticket"></i> Boletería convenios
		</a>
	</li>

	<!-- Actividades -->
	<li class="nav-item">
		<div class="accordion-header">
			<i class="fas fa-ticket-alt"></i> Actividades
			<span class="icon-chevron"><i class="fas fa-chevron-down"></i></span>
		</div>
		<ul class="accordion-content">
			<li><a href="/oficina/eventos"><i class="fas fa-ticket-alt"></i><span>Eventos</span></a></li>
		</ul>
	</li>

	<!-- Certificados -->
	<li class="nav-item">
		<a class="accordion-header"  href="/oficina/certificados">
			<i class="fas fa-certificate"></i> Certificados
		</a>
	</li>

	<!-- Estado de Cuenta -->
	<li class="nav-item">
		<a class="accordion-header"  href="https://zonapfesdis.cyfsoluciones.co/zonapnvo/#/" target="_blank">
			<i class="fas fa-receipt"></i> Estado de Cuenta
		</a>
	</li>

	<!-- Zona de Pagos -->
	<li class="nav-item">
		<a class="accordion-header"  href="https://www.zonapagos.net/formulariosNV/?cod=BTK3a53qAPJK5dFzuUb9xobMt82PxvAv86yxLPCK%2BkkFHsP61J%2BYeagzcYq8BL1CA5qnGoAcK7ahcoXHhu9cv%2BDKQETb%2FEREyYtDSt67%2BzHP3ujyDiVC47BEEVdrlBjdbKidOg2zVREANAYTcYivK4FGEgbYprZzK1Rmz3GfgylZMMXEPiKm0wRKf210dqk1%2FP6PRK%2B7AyUcf3UxPUzszDb5CNzjkdQSnKGIehcF8OJ1elIzEQ1Zdf0nwKvJEt5k18HhqEOUWj4DJJHen4JeUONA4drFvdoYSE2z3ESvTBtwOx69iUTAe3K8GnXnKPMjDvH9hsny3m3oY3ufToBpaQ%3D%3D"
		target="_blank">
			<i class="fas fa-cash-register"></i> Pagos PSE
		</a>
	</li>

	<!-- P.Q.R.S.F -->
	<li class="nav-item">
		<div class="accordion-header">
			<i class="fas fa-info-circle"></i> P.Q.R.S.F
			<span class="icon-chevron"><i class="fas fa-chevron-down"></i></span>
		</div>
		<ul class="accordion-content">
			<li><a href="/oficina/pqrs/registro"><i class="fas fa-comments"></i><span>Radicar PQRSF</span></a></li>
			<li><a href="/oficina/pqrs/consulta"><i class="far fa-comment-dots"></i><span>Consultar PQRSF</span></a></li>
		</ul>
	</li>

	<!-- Normatividad -->
	<li class="nav-item d-none">
		<a class="accordion-header"  href="/oficina/habeas">
			<i class="fas fa-file-download"></i> Normatividad
		</a>
	</li>


</ul>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const currentPath = window.location.pathname;

  // SUBITEMS (dentro de .accordion-content)
  document.querySelectorAll('.accordion-content a').forEach(link => {
    const linkPath = link.getAttribute('href');
    
    if (currentPath === linkPath) {
      link.classList.add('active');

      // Flecha al lado del botón (afuera del <a>)
      if (!link.parentElement.querySelector('.arrow-right')) {
        const flecha = document.createElement('span');
        flecha.textContent = '›';
        flecha.classList.add('arrow-right'); // azul
        link.parentElement.appendChild(flecha);
      }

      const content = link.closest('.accordion-content');
      const header = content.previousElementSibling;
      const icon = header.querySelector('.icon-chevron i');

      content.style.display = 'block';
      header.classList.add('active');
      icon.classList.remove('fa-chevron-down');
      icon.classList.add('fa-chevron-up');
    }
  });

  // ÍTEMS DIRECTOS (que están en .accordion-header con href)
  document.querySelectorAll('.accordion-header[href]').forEach(link => {
    const linkPath = link.getAttribute('href');

    if (currentPath === linkPath) {
      link.classList.add('active');

      if (!link.parentElement.querySelector('.arrow-right')) {
        const flecha = document.createElement('span');
        flecha.textContent = '›';
        flecha.classList.add('arrow-right', 'direct-item'); // morado
        link.parentElement.appendChild(flecha);
      }
    }
  });

  // Lógica de toggle (tu acordeón original)
  document.querySelectorAll('.accordion-header').forEach(header => {
    header.addEventListener('click', () => {
      const content = header.nextElementSibling;
      const icon = header.querySelector('.icon-chevron i');

      document.querySelectorAll('.accordion-content').forEach(c => {
        if (c !== content) c.style.display = 'none';
      });

      document.querySelectorAll('.accordion-header').forEach(h => {
        if (h !== header) h.classList.remove('active');
      });

      document.querySelectorAll('.icon-chevron i').forEach(i => {
        if (i !== icon) {
          i.classList.remove('fa-chevron-up');
          i.classList.add('fa-chevron-down');
        }
      });

      if (content && content.style.display === 'block') {
        content.style.display = 'none';
        icon.classList.remove('fa-chevron-up');
        icon.classList.add('fa-chevron-down');
        header.classList.remove('active');
      } else if (content) {
        content.style.display = 'block';
        icon.classList.remove('fa-chevron-down');
        icon.classList.add('fa-chevron-up');
        header.classList.add('active');
      }
    });
  });
});

document.addEventListener("DOMContentLoaded", function () {
	const toggle = document.getElementById("open-menu");
	const menu = document.querySelector(".nav-list");

	// Verifica si estás en la página de inicio
	const esInicio =
		window.location.pathname === "/" ||
		window.location.pathname.endsWith("/micuenta");

	// Solo abre el menú automáticamente en la página de inicio
	if (esInicio) {
		menu.classList.add("show");
	}

	// Evento para abrir/cerrar el menú manualmente
	toggle.addEventListener("click", function () {
		menu.classList.toggle("show");
	});
});

</script>
