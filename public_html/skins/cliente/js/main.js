$(document).ready(function(){

    $(".dropdown-link").on("click", function (e) {
        e.preventDefault();
        $(this).toggleClass("active");
        $(this).next().slideToggle();
        $(this).find(".dropdown-icon").toggleClass("rotate");
    });
    
    // Actualizar la etiqueta del archivo seleccionado
    $('#archivoCedula').on('change', function(){
        var fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').html(fileName);
    });
    
    // Actualizar la etiqueta del archivo seleccionado
    $('#archivoDesprendible').on('change', function(){
        var fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').html(fileName);
    });
    
    // Actualizar la etiqueta del archivo seleccionado
    $('#archivoPago').on('change', function(){
        var fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').html(fileName);
    });
      
  $('.modalForm').on('submit', function(e){
    e.preventDefault();
    var formData = new FormData(this);
    console.log(formData);
    $.ajax({
      url: '/administracion/afiliacion/editarArchivos',
      type: 'POST',
      data: formData,
      cache: false,
      contentType: false,
      processData: false,
      success: function(data){
        $('.success-message').show();
      }
    })
  })
})
$(document).ready(function(){
    tinyMCE.init({
        mode : "specific_textareas",
        editor_selector : "tinyeditor",
        theme: "modern",
        color_picker_callback: function(callback, value) {
            callback('#FF0000');
        },
        block_formats:'Parrafo=p;Titulo 1=h2;Titulo 2=h3;Titulo 3=h4;Titulo 4=h5',
        language_url: "/scripts/tinymce/langs/es.js",
        language: "es",
        plugins:"contextmenu,textcolor,colorpicker,link ,responsivefilemanager, table ,visualblocks,code,paste,image, charmap, print, preview, anchor,advlist,media, table, contextmenu, paste, lists" ,
        external_filemanager_path:"/scripts/tinymce/plugins/filemanager/",
        filemanager_title:"Responsive Filemanager" ,
        external_plugins: {
            "filemanager": "/scripts/tinymce/plugins/filemanager/plugin.min.js",
            "responsivefilemanager": "/scripts/tinymce/plugins/responsivefilemanager/plugin.min.js"
        },
        theme_modern_toolbar_location : "bottom",
        paste_auto_cleanup_on_paste : true,

        fontsize_formats: '12px 14px 16px 18px 20px 22px 24px 26px 28px 30px 32px 36px 38px 40px 45px 50px 55px 60px 65px 70px 75px',
        toolbar: "mybutton,|,formatselect,|,fontsizeselect,forecolor,|,bold,italic,underline,|,alignleft, aligncenter, alignright, alignjustify,bullist,numlist,|,link,unlink,image,media,responsivefilemanager,|,removeformat,code",
        menubar: false,
        resize: true,
        browser_spellcheck : true ,
        statusbar: true,
        relative_urls: false,
        image_title: true,
        image_advtab: true,
        style_formats: [
          {title: 'Image Left', selector: 'img', styles: {
            'float' : 'left',
            'margin': '0 10px 0 10px'
          }},
          {title: 'Image Right', selector: 'img', styles: {
            'float' : 'right',
            'margin': '0 10px 0 10px'
          }}
        ],
        setup: function (editor) {
            editor.on('init', function(e) {
                editor.getDoc().body.style.fontSize = '16px';
            });
            editor.addButton('mybutton', {
              type: 'listbox',
              text: 'Tema Claro',
              icon: false,
              onselect: function (e) {
                 editor.getWin().document.body.style.backgroundColor = this.value();
              },
              values: [
                { text: 'Tema Claro', value: "#FFFFFF" },
                { text: 'Tema Oscuro', value: "#333333" },
              ]
            });

        }
    });
    $(".file-image").fileinput({
        maxFileSize: 2048,
        previewFileType: "image",
        allowedFileExtensions: ["jpg", "jpeg", "gif", "png"],
        browseClass: "btn btnGris",
        showUpload: false,
        showRemove: false,
        browseIcon: "<i class=\"fas fa-image\"></i> ",
        browseLabel: "Imagen",
        language:"es",
        dropZoneEnabled: false
    });

    $(".file-document").fileinput({
        maxFileSize: 2048,
        previewFileType: "image",
         browseLabel: "Examinar",
         browseClass: "btn btn-Gris",
        allowedFileExtensions: ["pdf", "xlsx", "xls", "doc", "docx"],
        showUpload: false,
        showRemove: false,
        browseIcon: "<i class=\"fas fa-folder-open icono-examinar\"></i> ",
        language:"es",
        dropZoneEnabled: false
    });

    $(".file-robot").fileinput({
        maxFileSize: 2048,
        previewFileType: "image",
        allowedFileExtensions: ["txt",".txt"],
        browseClass: "btn btn-success btn-file-robot me-2 p-1",
        showUpload: false,
        showRemove: false,
        browseLabel: "Robot",
        browseIcon: "<i class=\"fas fa-robot\"></i> ",
        language:"es",
        dropZoneEnabled: false,
        showPreview: false
    });

    $(".file-sitemap").fileinput({
        maxFileSize: 2048,
        previewFileType: "image",
        allowedFileExtensions: ["xml",".xml"],
        browseClass: "btn btn-success btn-file-sitemap p-1",
        showUpload: false,
        showRemove: false,
        browseLabel: "SiteMap",
        browseIcon: "<i class=\"fas fa-sitemap\"></i> ",
        language:"es",
        dropZoneEnabled: false,
        showPreview: false
    });
    $('[data-toggle="tooltip"]').tooltip();
    $(".up_table,.down_table").click(function(){
        var row = $(this).parents("tr:first");
        var value = row.find("input").val();
        var content1 =  row.find("input").attr("id");
        var content2 = 0;
        if ($(this).is(".up_table")) {
            if(row.prev().find("input").val() > 0 ){
                row.find("input").val(row.prev().find("input").val());
                row.prev().find("input").val(value);
                content2 = row.prev().find("input").attr("id");
                row.insertBefore(row.prev());
            }
        } else {
            if(row.next().find("input").val() > 0 ){
                row.find("input").val(row.next().find("input").val());
                row.next().find("input").val(value);
                content2 = row.next().find("input").attr("id");
                row.insertAfter(row.next());
            }
        }
        var route = $("#order-route").val();
        var csrf = $("#csrf").val();
        console.log(route);
        if(route !=""){
            $.post(route, { 'csrf':csrf , 'id1': content1, 'id2': content2 });
        }
    });


    $(".selectpagination").change(function(){
        var route = $("#page-route").val();
        var pages = $(this).val();
        $.post(route,{'pages': pages },function(){
            location.reload();
        });
    });

    $(".changetheme").on("change",function(){
        var color = "#FFFFFF";

        var contenedor = $(this).attr("data-campo-tiny");
        if($(this).val() == 1){
           color = "#333333";
        }
        var editor = window.tinyMCE.get(contenedor);
        editor.getWin().document.body.style.backgroundColor = color;

    });


    $('.switch-form').bootstrapToggle({
        on: 'Si',
        off: 'No',
        onstyle: 'custom-on',
        offstyle: 'custom-off'
    });

    $("#contenido_tipo").on("change",function(){
        var value = $(this).val();
        if(parseInt(value) == 1){
            //Si es un banner
            $(".no-seccion").hide();
            $(".no-banner").hide();
            $(".no-contenido").hide();
            $(".si-banner").show();
        } else  if(parseInt(value) == 2){
            //Si es un Contenedor
            $(".no-seccion").hide();
            $(".no-banner").hide();
            $(".no-contenido").hide();
            $(".si-seccion").show();
        } else  if(parseInt(value) == 3){
            //Si es un contenido simple
            $(".no-seccion").hide();
            $(".no-banner").hide();
            $(".no-contenido").hide();
            $(".si-contenido").show();
        } else  if(parseInt(value) == 5){
            //Si es un contenido de Contenedor
            $(".no-acordion").hide();
            $(".no-carrousel").hide();
            $(".no-contenido2").hide();
            $(".si-contenido2").show();
        } else  if(parseInt(value) == 6 ){
            //Si es un contenido de Contenedor
            $(".no-contenido2").hide();
            $(".no-acordion").show();
            $(".no-carrousel").hide();
            $(".si-carrousel").show();
        } else  if( parseInt(value) == 7){
            //Si es un banner
            $(".no-acordion").hide();
            $(".no-contenido2").hide();
            $(".no-acordion").hide();
            $(".no-carrousel").hide();
            $(".si-acordion").show();
        }
    });
    $(".colorpicker").colorpicker({
        onChange: function(e){
            console.log("entro");
        }
    }).on('colorpickerChange colorpickerCreate', function (e) {
        console.log("entro");
           // console.log( e.colorpicker.picker.parents('.input-group'));
            //e.colorpicker.picker.parents('.input-group').find('input').css('background-color', e.value);
        }).on('create', function(e){ 
            var val =  $(this).val();
            $(this).css({backgroundColor:$(this).val()});
        }).on('change', function(e){ 
            var val =  $(this).val();
            $(this).css({backgroundColor:$(this).val()});
        });
        $('.colorpicker').colorpicker();
});

function eliminarImagen(campo,ruta){
    var csrf = $("#csrf").val();
    var csrf_section = $("#csrf_section").val();
    var id = $("#id").val();
    if(confirm("¿Esta seguro de borrar esta imagen?") == true){
        $.post(ruta,{"id":id,"csrf":csrf,"csrf_section":csrf_section,"campo":campo}, function(data){
            if(parseInt(data.elimino) == 1){
                $("#imagen_"+campo).hide();
            }
        });

    }
    return false;
}

/* Boletería */
$(document).ready(function(){
    $("input[name=cproducto]").change(function () {
        let value = $('input[name=cproducto]:checked').val();
        $.ajax({
            type: "POST",
            url: "/oficina/boleteria/filtercategory",
            dataType : "json",
            data: {
                cproducto: value  
            },
            success: function (res) {
                //alert(res);
                $("#evento").html(res.output);
            }
        });
    });
});

$(document).ready(function(){
    $( function() {
        $("input[name=cproducto]").change( function() {
            let value = $('input[name=cproducto]:checked').val();
            //console.log(value);
            if(value == "1"){
                $(".rad-vir").click();
                $(".rad-1").show();
                $(".rad-2").hide();
                $("#boleta").val('').change();
                $("#evento").val('').change();
                //$("#cantidad").val('1').change();
                //$("#cuotas").val('1').change();
                $("#inscripcionboleteria_fechaobra").val('');
                $("#inscripcionboleteria_obra").val('');
                $("#inscripcionboleteria_silla").val('');
                $("#inscripcionboleteria_valorboleta").val('');
                $(".alert-bol").hide();
            }else if(value == "2"){
                $(".rad-ofi").click();
                $(".rad-1").hide();
                $(".rad-2").show();
                $("#boleta").val('').change();
                $("#evento").val('').change();
                //$("#cantidad").val('1').change();
                //$("#cuotas").val('1').change();
                $("#inscripcionboleteria_fechaobra").val('');
                $("#inscripcionboleteria_obra").val('');
                $("#inscripcionboleteria_silla").val('');
                $("#inscripcionboleteria_valorboleta").val('')
                $(".alert-bol").show();
            }else if(value == "3"){
                $(".rad-vir").click();
                $(".rad-1").show();
                $(".rad-2").hide();
                $("#boleta").val('').change();
                $("#evento").val('').change();
                //$("#cantidad").val('1').change();
                //$("#cuotas").val('1').change();
                $("#inscripcionboleteria_fechaobra").val('');
                $("#inscripcionboleteria_obra").val('');
                $("#inscripcionboleteria_silla").val('');
                $("#inscripcionboleteria_valorboleta").val('')
                $(".alert-bol").hide();
            }
        });
    });
});



$(document).ready(function(){
$( function() {
    $("input[name=centrega]").change( function() {
        let value = $('input[name=centrega]:checked').val();
        if(value == "1"){
            $(".ins-a").show();
            $(".ins-b").hide();
        }else if(value == "2"){
            $(".ins-a").hide();
            $(".ins-b").show();
        } 
    });
});
});

$( function() {
    $("input[name=centrega]").change( function() {
        $("#inscripcionboleteria_email").val('');
        $("#inscripcionboleteria_oficina").val('').change();
    });
});

$(document).ready(function(){
    $( function() {
        $("#evento").change( function() {
            let value = $('input[name=cproducto]:checked').val();
            if(value == "3"){
                $(".obra-fecha").show();
                $(".obra-obra").show();
                $(".obra-silla").show();
                $(".obra-hora").show();
                $(".obra-periodo").show();
                $(".obra-valor").show();
                $(".obra-valor").show();
                $(".tipo-bol").hide();
                $("#inscripcionboleteria_fechaobra").prop('required', true);
                $("#inscripcionboleteria_obra").prop('required', true);
                $("#inscripcionboleteria_silla").prop('required', true);
                $("#inscripcionboleteria_hora").prop('required', true);
                $("#inscripcionboleteria_periodo").prop('required', true);
                $("#inscripcionboleteria_valorboleta").prop('required', true);
                $("#boleta").prop('required', false);
                
                
            }else if(boleta != "3"){
                $(".obra-fecha").hide();
                $(".obra-obra").hide();
                $(".obra-silla").hide();
                $(".obra-hora").hide();
                $(".obra-periodo").hide();
                $(".obra-valor").hide();
                $(".tipo-bol").show();
                $("#inscripcionboleteria_fechaobra").prop('required', false);
                $("#inscripcionboleteria_obra").prop('required', false);
                $("#inscripcionboleteria_silla").prop('required', false);
                $("#inscripcionboleteria_hora").prop('required', false);
                $("#inscripcionboleteria_periodo").prop('required', false);
                $("#inscripcionboleteria_valorboleta").prop('required', false);
                $("#boleta").prop('required', true);
            } 
        });
    });
});

/* Fin Boletería */

function puntitos(donde){
	var caracter = donde.value.charAt(donde.value.length-1);
	var pat = /[\*,\+,\(,\),\?,\,$,\[,\],\^]/
	var valor = donde.value;
	var largo = valor.length;
	var crtr = true;

	if(isNaN(caracter) || pat.test(caracter) == true){
		if (pat.test(caracter)==true){
		//caracter = '\' + caracter;
		}
		carcter = new RegExp(caracter,"g")
		valor = valor.replace(carcter,"")
		donde.value = valor
		crtr = false
	}
	else{
		var nums = new Array()
		cont = 0
		for(m=0;m<largo;m++){
			if(valor.charAt(m) == "." || valor.charAt(m) == " ")
				{continue;}
			else{
				nums[cont] = valor.charAt(m)
				cont++
			}
		}
	}

	var cad1="",cad2="",tres=0
	if(largo > 3 && crtr == true){
		for (k=nums.length-1;k>=0;k--){
			cad1 = nums[k];
			cad2 = cad1 + cad2;
			tres++;
			if((tres%3) == 0){
				if(k!=0){
					cad2 = "." + cad2;
				}
			}
		}
		donde.value = cad2
	}
	if(donde.value==""){
		//donde.value=0;
	}
}

$(document).ready(function() {
    $('form').on('submit', function(event) {
        var isValid = true;
        var firstInvalidField = null;
  
        // Recorrer todos los campos requeridos
        $(this).find('input[required], select[required], textarea[required]').each(function() {
            var fieldType = $(this).attr('type');
  
            if (fieldType === 'checkbox') {
                // Validar checkbox
                if (!$(this).is(':checked')) {
                    isValid = false;
                    if (firstInvalidField === null) {
                        firstInvalidField = $(this);
                    }
                    $(this).addClass('is-invalid'); // Agregar clase de error de Bootstrap
                } else {
                    $(this).removeClass('is-invalid');
                }
            } else {
                // Validar otros tipos de input y select
                if (!$(this).val().trim()) {
                    isValid = false;
                    if (firstInvalidField === null) {
                        firstInvalidField = $(this);
                    }
                    $(this).addClass('is-invalid'); // Agregar clase de error de Bootstrap
                } else {
                    $(this).removeClass('is-invalid');
                }
            }
        });
  
        if (!isValid) {
            event.preventDefault(); // Evitar el envío del formulario
            $('html, body').animate({
                scrollTop: firstInvalidField.offset().top - 100 // Ajusta el desplazamiento según sea necesario
            }, 500);
            firstInvalidField.focus(); // Enfocar el primer campo inválido
        }
    });
});