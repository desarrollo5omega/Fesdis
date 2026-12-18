
<?php $itemsInicio = array(34); ?>
<?php $itemsCertificados = array(39); ?>
<?php $itemsRetiros = array(50, 51); ?>
<?php $itemsCreditos = array(40); ?>
<?php $itemsPagina = array(1, 2, 3); ?>
<?php $itemsAfiliaciones = array(16, 27); ?>
<?php $itemsConfig = array(4, 17, 33); ?>
<?php $itemsEventos = array(18, 19, 20, 21); ?>
<?php $itemsPqrs = array(23, 24, 25, 26, 32); ?>
<?php $itemsAuxilios = array(30, 22, 31); ?>
<?php $itemsAhorros = array(36, 37, 38); ?>
<?php $itemsReventos = array(41,42); ?>
<?php $itemsDocs = array(43, 44); ?>
<?php $itemsProv = array(45, 46); ?>

<ul>

	<!-- Inicio -->
	<li class="<?php if (in_array($this->botonpanel, $this->permisos) && in_array($this->botonpanel, $itemsInicio)) { echo 'active'; } ?> <?php if (!array_intersect($itemsInicio, $this->permisos)) { echo 'd-none'; } ?>">
		<a href="/administracion/dash">
			<i class="fas fa-home"></i> Inicio
		</a>
	</li>

	<!--Admin Pagina-->
	<li class="nav-item dropdown-li <?php if (in_array($this->botonpanel, $this->permisos) && in_array($this->botonpanel, $itemsPagina)) { echo 'active'; } ?> <?php if (!array_intersect($itemsPagina, $this->permisos)) { echo 'd-none'; } ?>">
		<a href="/administracion/usuario" class="dropdown-link <?php if (in_array($this->botonpanel, $this->permisos) && in_array($this->botonpanel, $itemsPagina)) { echo 'active'; } ?>">
			<i class="fas fa-tools"></i> Administrar Pagina <span class="dropdown-icon"><i class="fas fa-chevron-right"></i></span>
		</a>
		<ul <?php if (in_array($this->botonpanel, $this->permisos) && in_array($this->botonpanel, $itemsPagina)) { echo ' style="display: block;" '; } ?> >
			<li class="nav-item <?php if($this->botonpanel == 1){ ?>active<?php } ?> <?php $botonpanel = 1; if (!in_array($botonpanel, $this->permisos)) { echo "d-none"; } ?>"><a href="/administracion/panel"><i class="fas fa-info-circle"></i> Información pagina</a></li>
			<!--<li class="nav-item <?php if($this->botonpanel == 2){ ?>active<?php } ?> <?php $botonpanel = 2; if (!in_array($botonpanel, $this->permisos)) { echo "d-none"; } ?>"><a href="/administracion/publicidad"><i class="far fa-images"></i> Administrar Banners</a></li>-->
			<li class="nav-item <?php if($this->botonpanel == 3){ ?>active<?php } ?> <?php $botonpanel = 3; if (!in_array($botonpanel, $this->permisos)) { echo "d-none"; } ?>"><a href="/administracion/contenido"><i class="fas fa-file-invoice"></i> Administrar Contenidos</a></li>
		</ul>
	</li>
	
	<!--Admin Afiliaciones-->

	<li class="nav-item dropdown-li <?php if (in_array($this->botonpanel, $this->permisos) && in_array($this->botonpanel, $itemsAfiliaciones)) { echo 'active'; } ?> <?php if (!array_intersect($itemsAfiliaciones, $this->permisos)) { echo 'd-none'; } ?>">
		<a href="/administracion/usuario" class="dropdown-link <?php if (in_array($this->botonpanel, $itemsAfiliaciones)) { echo 'active'; } ?>">
			<i class="fas fa-id-card"></i> Administrar Afiliaciones <span class="dropdown-icon"><i class="fas fa-chevron-right"></i></span>
		</a>
		<ul <?php if (in_array($this->botonpanel, $itemsAfiliaciones)) { echo ' style="display: block;" '; } ?> >
			<li class="nav-item <?php if($this->botonpanel == 27){ ?>active<?php } ?> <?php $botonpanel = 27; if (!in_array($botonpanel, $this->permisos)) { echo "d-none"; } ?>"><a href="/administracion/afiliacion/"><i class="fas fa-file-invoice"></i> Afiliaciones</a></li>
			<li class="nav-item <?php if($this->botonpanel == 16){ ?>active<?php } ?> <?php $botonpanel = 16; if (!in_array($botonpanel, $this->permisos)) { echo "d-none"; } ?>"><a href="/administracion/firmas/"><i class="fas fa-file-invoice"></i> Afiliaciones firmadas</a></li>
		</ul>
	</li>

	<!--Admin Eventos-->
	
	<li class="nav-item dropdown-li <?php if (in_array($this->botonpanel, $this->permisos) && in_array($this->botonpanel, $itemsEventos)) { echo 'active'; } ?> <?php if (!array_intersect($itemsEventos, $this->permisos)) { echo 'd-none'; } ?>">
		<a href="/administracion/usuario" class="dropdown-link <?php if (in_array($this->botonpanel, $this->permisos) && in_array($this->botonpanel, $itemsEventos)) { echo 'active'; } ?>">
			<i class="fas fa-ticket-alt"></i> Boletería <span class="dropdown-icon"><i class="fas fa-chevron-right"></i></span>
		</a>
		<ul <?php if (in_array($this->botonpanel, $this->permisos) && in_array($this->botonpanel, $itemsEventos)) { echo ' style="display: block;" '; } ?> >
			<li class="nav-item <?php if($this->botonpanel == 18){ ?>active<?php } ?> <?php $botonpanel = 18; if (!in_array($botonpanel, $this->permisos)) { echo "d-none"; } ?> "><a href="/administracion/boletaevento/"><i class="fas fa-file-invoice"></i> Boletería</a></li>
			<li class="nav-item <?php if($this->botonpanel == 19){ ?>active<?php } ?> <?php $botonpanel = 19; if (!in_array($botonpanel, $this->permisos)) { echo "d-none"; } ?> "><a href="/administracion/boleteriaevento/"><i class="fas fa-file-invoice"></i> Categoria Eventos</a></li>
			<li class="nav-item <?php if($this->botonpanel == 20){ ?>active<?php } ?> <?php $botonpanel = 20; if (!in_array($botonpanel, $this->permisos)) { echo "d-none"; } ?> "><a href="/administracion/inscripcionesboleteria/"><i class="fas fa-ticket-alt"></i> Inscripciones Boletería</a></li>
			<li class="nav-item <?php if($this->botonpanel == 21){ ?>active<?php } ?> <?php $botonpanel = 21; if (!in_array($botonpanel, $this->permisos)) { echo "d-none"; } ?> "><a href="/administracion/terminos/"><i class="fas fa-ticket-alt"></i> Terminos Boletería</a></li>
		</ul>
	</li>

	<!-- Registro de Eventos-->
	
	<li class="nav-item dropdown-li <?php if (in_array($this->botonpanel, $this->permisos) && in_array($this->botonpanel, $itemsReventos)) { echo 'active'; } ?> <?php if (!array_intersect($itemsReventos, $this->permisos)) { echo 'd-none'; } ?>">
		<a href="/administracion/usuario" class="dropdown-link <?php if (in_array($this->botonpanel, $this->permisos) && in_array($this->botonpanel, $itemsReventos)) { echo 'active'; } ?>">
			<i class="fas fa-calendar-check"></i> Registro de Eventos <span class="dropdown-icon"><i class="fas fa-chevron-right"></i></span>
		</a>
		<ul <?php if (in_array($this->botonpanel, $this->permisos) && in_array($this->botonpanel, $itemsReventos)) { echo ' style="display: block;" '; } ?> >
			<li class="nav-item <?php if($this->botonpanel == 41){ ?>active<?php } ?> <?php $botonpanel = 41; if (!in_array($botonpanel, $this->permisos)) { echo "d-none"; } ?> "><a href="/administracion/eventos/"><i class="fas fa-ticket-alt"></i> Crear Evento</a></li>
			<li class="nav-item <?php if($this->botonpanel == 42){ ?>active<?php } ?> <?php $botonpanel = 42; if (!in_array($botonpanel, $this->permisos)) { echo "d-none"; } ?> "><a href="/administracion/eventossolicitud/"><i class="fas fa-ticket-alt"></i> Solicitud de Registros</a></li>
		</ul>
	</li>

	<!-- Admin Auxilios -->

	<li class="nav-item dropdown-li <?php if (in_array($this->botonpanel, $this->permisos) && in_array($this->botonpanel, $itemsAuxilios)) { echo 'active'; } ?> <?php if (!array_intersect($itemsAuxilios, $this->permisos)) { echo 'd-none'; } ?>">
		<a href="/administracion/usuario" class="dropdown-link <?php if (in_array($this->botonpanel, $this->permisos) && in_array($this->botonpanel, $itemsAuxilios)) { echo 'active'; } ?>">
			<i class="fas fa-hands-helping"></i> Auxilios <span class="dropdown-icon"><i class="fas fa-chevron-right"></i></span>
		</a>
		<ul <?php if (in_array($this->botonpanel, $this->permisos) && in_array($this->botonpanel, $itemsAuxilios)) { echo ' style="display: block;" '; } ?> >
			<li class="nav-item <?php if($this->botonpanel == 30){ ?>active<?php } ?> <?php $botonpanel = 30; if (!in_array($botonpanel, $this->permisos)) { echo "d-none"; } ?> "><a href="/administracion/auxilios/"><i class="fas fa-list"></i> Administrar Auxilio</a></li>
			<li class="nav-item <?php if($this->botonpanel == 22){ ?>active<?php } ?> <?php $botonpanel = 22; if (!in_array($botonpanel, $this->permisos)) { echo "d-none"; } ?> "><a href="/administracion/solicitudauxilios/"><i class="fas fa-hands-helping"></i> Solicitudes de Auxilio</a></li>
			<li class="nav-item <?php if($this->botonpanel == 31){ ?>active<?php } ?> <?php $botonpanel = 31; if (!in_array($botonpanel, $this->permisos)) { echo "d-none"; } ?> "><a href="/administracion/comite/"><i class="fas fa-chalkboard-teacher"></i> Comite</a></li>
		</ul>
	</li>
	 

	<!--Admin PQRS-->

	<li class="nav-item dropdown-li <?php if (in_array($this->botonpanel, $this->permisos) && in_array($this->botonpanel, $itemsPqrs)) { echo 'active'; } ?> <?php if (!array_intersect($itemsPqrs, $this->permisos)) { echo 'd-none'; } ?>">
		<a href="/administracion/usuario" class="dropdown-link <?php if (in_array($this->botonpanel, $this->permisos) && in_array($this->botonpanel, $itemsPqrs)) { echo 'active'; } ?>">
			<i class="fas fa-clipboard"></i> PQRSF <span class="dropdown-icon"><i class="fas fa-chevron-right"></i></span>
		</a>
		<ul <?php if (in_array($this->botonpanel, $this->permisos) && in_array($this->botonpanel, $itemsPqrs)) { echo ' style="display: block;" '; } ?> >
			<li class="nav-item <?php if($this->botonpanel == 26){ ?>active<?php } ?> <?php $botonpanel = 26; if (!in_array($botonpanel, $this->permisos)) { echo "d-none"; } ?>"><a href="/administracion/pqrsreportes/dashboard"><i class="fas fa-info-circle"></i> Dashboard PQRSF</a></li>    
			<li class="nav-item <?php if($this->botonpanel == 23){ ?>active<?php } ?> <?php $botonpanel = 23; if (!in_array($botonpanel, $this->permisos)) { echo "d-none"; } ?>"><a href="/administracion/pqrs"><i class="fas fa-comments"></i> Solicitudes PQRSF</a></li>
			<li class="nav-item <?php if($this->botonpanel == 24){ ?>active<?php } ?> <?php $botonpanel = 24; if (!in_array($botonpanel, $this->permisos)) { echo "d-none"; } ?>"><a href="/administracion/pqrstipo"><i class="fas fa-comment-dots"></i> Tipos PQRSF</a></li>
			<li class="nav-item <?php if($this->botonpanel == 25){ ?>active<?php } ?> <?php $botonpanel = 25; if (!in_array($botonpanel, $this->permisos)) { echo "d-none"; } ?>"><a href="/administracion/pqrsreportes/reporte_tipo"><i class="fas fa-chart-bar"></i> Reportes Tipo PQRSF</a></li>
			<li class="nav-item <?php if($this->botonpanel == 32){ ?>active<?php } ?> <?php $botonpanel = 32; if (!in_array($botonpanel, $this->permisos)) { echo "d-none"; } ?>"><a href="/administracion/pqrsreportes/reporte_estado"><i class="fas fa-chart-bar"></i> Reportes Estado PQRSF</a></li>
		</ul>
	</li>
	
	<li class="nav-item dropdown-li <?php if (in_array($this->botonpanel, $this->permisos) && in_array($this->botonpanel, $itemsRetiros)) { echo 'active'; } ?> <?php if (!array_intersect($itemsRetiros, $this->permisos)) { echo 'd-none'; } ?>">
		<a href="/administracion/usuario" class="dropdown-link <?php if (in_array($this->botonpanel, $this->permisos) && in_array($this->botonpanel, $itemsRetiros)) { echo 'active'; } ?>">
			<i class="fas fa-clipboard"></i> Retiro definitivo <span class="dropdown-icon"><i class="fas fa-chevron-right"></i></span>
		</a>
		<ul <?php if (in_array($this->botonpanel, $this->permisos) && in_array($this->botonpanel, $itemsRetiros)) { echo ' style="display: block;" '; } ?> >
			<li class="nav-item <?php if($this->botonpanel == 50){ ?>active<?php } ?> <?php $botonpanel = 50; if (!in_array($botonpanel, $this->permisos)) { echo "d-none"; } ?>"><a href="/administracion/solretiro"><i class="fas fa-info-circle"></i> Solicitud de retiros</a></li>    
			<li class="nav-item <?php if($this->botonpanel == 51){ ?>active<?php } ?> <?php $botonpanel = 51; if (!in_array($botonpanel, $this->permisos)) { echo "d-none"; } ?>"><a href="/administracion/solretiromotivo"><i class="fas fa-comments"></i> Motivo de retiro</a></li>
		</ul>
	</li>

	<!-- Créditos -->
	<li class="<?php if (in_array($this->botonpanel, $this->permisos) && in_array($this->botonpanel, $itemsCreditos)) { echo 'active'; } ?> <?php if (!array_intersect($itemsCreditos, $this->permisos)) { echo 'd-none'; } ?>">
		<a href="/administracion/creditos">
			<i class="fas fa-file-signature"></i> Créditos
		</a>
	</li>


	<!-- Certificados -->
	<li class="<?php if (in_array($this->botonpanel, $this->permisos) && in_array($this->botonpanel, $itemsCertificados)) { echo 'active'; } ?> <?php if (!array_intersect($itemsCertificados, $this->permisos)) { echo 'd-none'; } ?>">
		<a href="/administracion/certificados">
			<i class="fas fa-certificate"></i> Certificados
		</a>
	</li>

	<!-- Ahorros -->
	<li class="nav-item dropdown-li <?php if (in_array($this->botonpanel, $this->permisos) && in_array($this->botonpanel, $itemsAhorros)) { echo 'active'; } ?> <?php if (!array_intersect($itemsAhorros, $this->permisos)) { echo 'd-none'; } ?>">
		<a href="/administracion/ahorros" class="dropdown-link <?php if (in_array($this->botonpanel, $this->permisos) && in_array($this->botonpanel, $itemsAhorros)) { echo 'active'; } ?>">
			<i class="fas fa-file-invoice-dollar"></i> Ahorros <span class="dropdown-icon"><i class="fas fa-chevron-right"></i></span>
		</a>
		<ul <?php if (in_array($this->botonpanel, $this->permisos) && in_array($this->botonpanel, $itemsAhorros)) { echo ' style="display: block;" '; } ?> >
			<li class="nav-item <?php if($this->botonpanel == 36){ ?>active<?php } ?> <?php $botonpanel = 36; if (!in_array($botonpanel, $this->permisos)) { echo "d-none"; } ?>"><a href="/administracion/ahorros"><i class="fas fa-users"></i> Solicitud Ahorros</a></li>
			<li class="nav-item <?php if($this->botonpanel == 37){ ?>active<?php } ?> <?php $botonpanel = 37; if (!in_array($botonpanel, $this->permisos)) { echo "d-none"; } ?>"><a href="/administracion/ahorrosconfig"><i class="fas fa-file-invoice"></i> Configuracion Ahorros</a></li>
			<li class="nav-item <?php if($this->botonpanel == 38){ ?>active<?php } ?> <?php $botonpanel = 38; if (!in_array($botonpanel, $this->permisos)) { echo "d-none"; } ?>"><a href="/administracion/ahorrosretiro"><i class="fas fa-piggy-bank"></i> Retiro Ahorros</a></li>
		</ul>
	</li>

	
	<!-- Documentos -->
	<li class="nav-item dropdown-li <?php if (in_array($this->botonpanel, $this->permisos) && in_array($this->botonpanel, $itemsDocs)) { echo 'active'; } ?> <?php if (!array_intersect($itemsDocs, $this->permisos)) { echo 'd-none'; } ?>">
		<a href="/administracion/usuario" class="dropdown-link <?php if (in_array($this->botonpanel, $this->permisos) && in_array($this->botonpanel, $itemsDocs)) { echo 'active'; } ?>">
			<i class="fas fa-file"></i> Documentos <span class="dropdown-icon"><i class="fas fa-chevron-right"></i></span>
		</a>
		<ul <?php if (in_array($this->botonpanel, $this->permisos) && in_array($this->botonpanel, $itemsDocs)) { echo ' style="display: block;" '; } ?> >
			<li class="nav-item <?php if($this->botonpanel == 43){ ?>active<?php } ?> <?php $botonpanel = 4; if (!in_array($botonpanel, $this->permisos)) { echo "d-none"; } ?>"><a href="/administracion/categoriadocs"><i class="fas fa-cogs"></i> Categorias Documentos</a></li>
			<li class="nav-item <?php if($this->botonpanel == 44){ ?>active<?php } ?> <?php $botonpanel = 17; if (!in_array($botonpanel, $this->permisos)) { echo "d-none"; } ?>"><a href="/administracion/docs/"><i class="fas fa-file"></i> Documentos</a></li>
		</ul>
	</li>
    
    <!-- Configuracion -->
	 
	<li class="nav-item dropdown-li <?php if (in_array($this->botonpanel, $this->permisos) && in_array($this->botonpanel, $itemsConfig)) { echo 'active'; } ?> <?php if (!array_intersect($itemsConfig, $this->permisos)) { echo 'd-none'; } ?>">
		<a href="/administracion/usuario" class="dropdown-link <?php if (in_array($this->botonpanel, $this->permisos) && in_array($this->botonpanel, $itemsConfig)) { echo 'active'; } ?>">
			<i class="fas fa-cog"></i> Configuración <span class="dropdown-icon"><i class="fas fa-chevron-right"></i></span>
		</a>
		<ul <?php if (in_array($this->botonpanel, $this->permisos) && in_array($this->botonpanel, $itemsConfig)) { echo ' style="display: block;" '; } ?> >
			<li class="nav-item <?php if($this->botonpanel == 4){ ?>active<?php } ?> <?php $botonpanel = 4; if (!in_array($botonpanel, $this->permisos)) { echo "d-none"; } ?>"><a href="/administracion/usuario"><i class="fas fa-users"></i> Administrar Usuarios</a></li>
			<li class="nav-item <?php if($this->botonpanel == 17){ ?>active<?php } ?> <?php $botonpanel = 17; if (!in_array($botonpanel, $this->permisos)) { echo "d-none"; } ?>"><a href="/administracion/archivos/"><i class="fas fa-file-invoice"></i> Administrar Archivo Asociados</a></li>
			<li class="nav-item <?php if($this->botonpanel == 33){ ?>active<?php } ?> <?php $botonpanel = 33; if (!in_array($botonpanel, $this->permisos)) { echo "d-none"; } ?>"><a href="/administracion/modulos/"><i class="fas fa-ellipsis-v"></i> Administrar Modulos</a></li>
		</ul>
	</li>
	

</ul>
