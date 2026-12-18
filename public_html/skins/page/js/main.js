var videos = [];


document.addEventListener("DOMContentLoaded", function () {
  const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
  tooltipTriggerList.forEach(el => new bootstrap.Tooltip(el));
});



$(document).ready(function(){
    $('.dropdown-toggle').dropdown();
    $(".carouselsection").carousel({
        quantity : 4,
        sizes : {
          '900' : 3,
          '500' : 1
        }
    });
    $(".banner-video-youtube").each(function(){
        console.log($(this).attr("data-video"));
        var datavideo = $(this).attr("data-video");
        var idvideo = $(this).attr("id");
        var playerDefaults = {autoplay: 0, autohide: 1, modestbranding: 0, rel: 0, showinfo: 0, controls: 0, disablekb: 1, enablejsapi: 0, iv_load_policy: 3};
        var video = {'videoId':datavideo, 'suggestedQuality': 'hd720'};
        videos[videos.length] = new YT.Player(idvideo,{ 'videoId':datavideo, playerVars: playerDefaults,events: {
          'onReady': onAutoPlay,
          'onStateChange': onFinish
        }});
    });
    function onAutoPlay(event){
        event.target.playVideo();
        event.target.mute();
    }
    function onFinish(event) {
        if(event.data === 0) {
            event.target.playVideo();
        }
    }


    $(".file-image").fileinput({
        maxFileSize: 10240,
        previewFileType: "image",
        allowedFileExtensions: ["jpg", "jpeg", "gif", "png"],
        browseClass: "btn  btn-verde",
        showUpload: false,
        showRemove: false,
        browseIcon: "<i class=\"fas fa-image\"></i> ",
        browseLabel: "Imagen",
        language:"es",
        dropZoneEnabled: false
    });

    $(".file-document").fileinput({
        maxFileSize: 10240,
        previewFileType: "image",
         browseLabel: "Examinar",
         browseClass: "btn btn-bck-gris",
        allowedFileExtensions: ["pdf","jpg", "jpeg", "gif", "png", "xls", "xlsx", "docx"],
        showUpload: false,
        showRemove: false,
        browseIcon: "<i class=\"fas fa-folder-open\"></i> ",
        language:"es",
        dropZoneEnabled: false
    });

    $(".file-robot").fileinput({
        maxFileSize: 10240,
        previewFileType: "image",
        allowedFileExtensions: ["txt",".txt"],
        browseClass: "btn btn-success btn-file-robot",
        showUpload: false,
        showRemove: false,
        browseLabel: "Robot",
        browseIcon: "<i class=\"fas fa-robot\"></i> ",
        language:"es",
        dropZoneEnabled: false,
        showPreview: false
    });

    $(".file-sitemap").fileinput({
        maxFileSize: 10240,
        previewFileType: "image",
        allowedFileExtensions: ["xml",".xml"],
        browseClass: "btn btn-success btn-file-sitemap",
        showUpload: false,
        showRemove: false,
        browseLabel: "SiteMap",
        browseIcon: "<i class=\"fas fa-sitemap\"></i> ",
        language:"es",
        dropZoneEnabled: false,
        showPreview: false
    });

    if($("#linea") && $("#id1").val()!=""){
        //seleccionar_linea();
        //$("#linea").change();
    }
    if($("#recoge")){
       //recoger();
    }


      $(".selectpagination").change(function () {
        var route = $("#page-route").val();
        var pages = $(this).val();
        $.post(route, { 'pages': pages }, function () {
          location.reload();
        });
      });

  
      // Solo habilita funcionalidad escritorio (Menu)
      const openMenu = document.getElementById("open-menu");
      const closeMenu = document.getElementById("close-menu");
      const sideMenu = document.getElementById("side-menu");

      openMenu?.addEventListener("click", () => {
        sideMenu.classList.add("show");
      });

      closeMenu?.addEventListener("click", () => {
        sideMenu.classList.remove("show");
      });

      // Solo habilita funcionalidad escritorio (Menu)
      const openMenuMovil = document.getElementById("open-menu-movil");
      const closeMenuMovil = document.getElementById("close-menu-movil");
      const sideMenuMovil = document.getElementById("side-menu-movil");

      openMenuMovil?.addEventListener("click", () => {
        sideMenuMovil.classList.add("show");
      });

      closeMenuMovil?.addEventListener("click", () => {
        sideMenuMovil.classList.remove("show");
      });
      
});


document.addEventListener('DOMContentLoaded', function () {
    // Seleccionamos todos los modales
    var modals = document.querySelectorAll('.modal');
  
    // Recorremos cada modal y configuramos las opciones
    modals.forEach(function (modal) {
      var bootstrapModal = new bootstrap.Modal(modal, {
        backdrop: 'static',  // Impide el cierre al hacer clic fuera
        keyboard: false      // Impide el cierre con la tecla ESC
      });
  
      // Configuraci��n aplicada, no se abre autom��ticamente
      // Solo se aplican las opciones sin abrir las modales
    });
});
  
 var intentosFallidos = 0;

function bloquearBoton(boton) {
  boton.disabled = true;
  boton.style.display = 'none';
  
  // Guardar el estado del botón en localStorage para persistencia
  localStorage.setItem('botonBloqueado', true);
  
  // Desbloquear el botón después de 15 minutos
  setTimeout(function() {
    boton.disabled = false;
    boton.style.display = 'block';
    
    // Eliminar el estado del botón del localStorage
    localStorage.removeItem('botonBloqueado');
  }, 900000); // 900000 milisegundos = 15 minutos
}

// Verificar si el botón debe estar bloqueado al cargar la página
window.onload = function() {
  var boton = document.getElementById('btn-firma-modal');
  var botonBloqueado = localStorage.getItem('botonBloqueado');
  if (botonBloqueado === 'true') {
    bloquearBoton(boton);
  }
}

function validarRegistro() {
    var documento = $("#documento").val();
    
    intentosFallidos++;
    intentos = 3 - intentosFallidos;
    
    var boton = document.getElementById('btn-firma-modal');
    
    if (intentosFallidos >= 3) {
      bloquearBoton(boton);
    }
    
    grecaptcha.ready(function() {
      // Enviar solicitud de puntuación a reCAPTCHA v3
      grecaptcha.execute('6Ld0uaApAAAAAP_XAuDwqLfqHPnAJRkLZnVGiJnI', {action: 'formulario'}).then(function(token) {
        // Verificar si se obtuvo el token de reCAPTCHA v3
        if (!token) {
          $("#alertaRegistro").text("Por favor, complete el reCAPTCHA.");
          $("#alertaRegistro").removeClass("d-none");
          // Después de 3 segundos, volver a ocultar la alerta
          setTimeout(function() {
            $("#alertaRegistro").addClass("d-none");
          }, 3000); // 3000 milisegundos = 3 segundos
          return;
        }
  
        // Enviar token junto con otros datos del formulario al backend
        $.post("/page/afiliacion/validarReingreso", {
          "documento": documento,
          "token": token
        }, function (res) {
          
          if (res.captcha) {
            
            bloquearBoton();
    
            $("#alertaRegistro").text(res.captcha);
            $("#alertaRegistro").removeClass("d-none");
            // Después de 3 segundos, volver a ocultar la alerta
            setTimeout(function() {
              $("#alertaRegistro").addClass("d-none");
            }, 3000); // 3000 milisegundos = 3 segundos
          } else {
            if (parseInt(res.solicitud) > 0) {
              window.location.href = "/page/afiliacion/step1?id="+res.id+"&type=2";
            } else {
              
              if (intentos == 0) {
                $("#alertaRegistro").text("No se encuentra una afiliación con este numero y tipo de Documento, espere 15 min y vuelve a intentar." );
              } else {
                $("#alertaRegistro").text("No se encuentra una afiliación con este numero y tipo de Documento, quedan " +intentos+ " intentos." );
              }
              
              $("#alertaRegistro").removeClass("d-none");
              // Después de 3 segundos, volver a ocultar la alerta
              setTimeout(function() {
                $("#alertaRegistro").addClass("d-none");
              }, 3000); // 3000 milisegundos = 3 segundos
            }
          }
        });
      });
    });
  }



