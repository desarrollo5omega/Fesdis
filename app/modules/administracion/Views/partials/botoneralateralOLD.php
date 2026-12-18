<?php if($_SESSION['kt_login_level']!="15"){ ?>
<ul>
	<li class="nav-item <?php if($this->botonpanel == 1){ ?>activo<?php } ?>"><a href="/administracion/panel"><i class="fas fa-info-circle"></i> Información pagina</a></li>
	<li class="nav-item <?php if($this->botonpanel == 2){ ?>activo<?php } ?>"><a href="/administracion/publicidad"><i class="far fa-images"></i> Administrar Banner</a></li>
	<li class="nav-item <?php if($this->botonpanel == 3){ ?>activo<?php } ?>"><a href="/administracion/contenido"><i class="fas fa-file-invoice"></i> Administrar Contenidos</a></li>
	<li class="nav-item <?php if($this->botonpanel == 4){ ?>activo<?php } ?>"><a href="/administracion/usuario"><i class="fas fa-users"></i> Administrar Usuarios</a></li>
	<li class="nav-item <?php if($this->botonpanel == 16){ ?>activo<?php } ?>"><a href="/administracion/firmas/"><i class="fas fa-file-invoice"></i> Afiliaciones firmadas</a></li>
	<li class="nav-item <?php if($this->botonpanel == 17){ ?>activo<?php } ?>"><a href="/administracion/afiliacion/"><i class="fas fa-file-invoice"></i> Afiliaciones</a></li>
	<li class="nav-item <?php if($this->botonpanel == 17){ ?>activo<?php } ?>"><a href="/administracion/archivos/"><i class="fas fa-file-invoice"></i> Administrar Archivo Asociados</a></li>
	<li class="nav-item <?php if($this->botonpanel == 19){ ?>activo<?php } ?>"><a href="/administracion/boleteriaevento/"><i class="fas fa-file-invoice"></i> Administrar Categoria Eventos</a></li>
	<li class="nav-item <?php if($this->botonpanel == 18){ ?>activo<?php } ?>"><a href="/administracion/boletaevento/"><i class="fas fa-file-invoice"></i> Administrar Tipo Eventos</a></li>
	<li class="nav-item <?php if($this->botonpanel == 20){ ?>activo<?php } ?>"><a href="/administracion/inscripcionesboleteria/"><i class="fas fa-file-invoice"></i> Administrar Inscripciones Boletería</a></li>
	<li class="nav-item <?php if($this->botonpanel == 21){ ?>activo<?php } ?>"><a href="/administracion/terminos/"><i class="fas fa-file-invoice"></i> Administrar Terminos Boletería</a></li>
	<li class="nav-item <?php if($this->botonpanel == 22){ ?>activo<?php } ?>"><a href="/administracion/solicitudauxilios/"><i class="fas fa-file-invoice"></i> Administrar Solicitudes Auxilios</a></li>
</ul>
<?php }else{ ?>
<ul>
	<li class="nav-item <?php if($this->botonpanel == 25){ ?>activo<?php } ?>"><a href="/administracion/pqrsreportes/dashboard"><i class="fas fa-info-circle"></i> Dashboard PQRSF</a></li>    
	<li class="nav-item <?php if($this->botonpanel == 23){ ?>activo<?php } ?>"><a href="/administracion/pqrs"><i class="fas fa-info-circle"></i> Solicitudes PQRSF</a></li>
	<li class="nav-item <?php if($this->botonpanel == 24){ ?>activo<?php } ?>"><a href="/administracion/pqrstipo"><i class="fas fa-info-circle"></i> Tipos PQRSF</a></li>
	<li class="nav-item <?php if($this->botonpanel == 25){ ?>activo<?php } ?>"><a href="/administracion/pqrsreportes"><i class="fas fa-info-circle"></i> Reportes PQRSF</a></li>
</ul>
<?php } ?>