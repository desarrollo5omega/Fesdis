
<div class="text-left color-azul-oscuro mb-2 step-bck pb-2 pt-3">
  <div class="container">
    <span class="font-weight-bold">Paso 4 de 5 &nbsp;<i class="fa fa-angle-right" aria-hidden="true"></i></span>
  </div>
</div>

<div class="container afiliaciones py-4" >

    <form class="row g-3 needs-validation" novalidate action="/page/afiliacion/step5" method="post" enctype="multipart/form-data" onsubmit="return validarCorreo(),validarDocumento() " data-bs-toggle="validator">

        <input type="hidden" value="1" name="post_edit">
        <input type="hidden" name="id" value="<?php echo $this->af->id ?>">

        <div class="d-flex my-4 pe-1 ps-1">
            <span class="titulo-section">DESCRIPCIÓN DEL GRUPO FAMILIAR BÁSICO</span>
            <hr class="title-line">
        </div>
        
        <div class="row py-4 px-2 caja-form">

            <div class="col-md-6 mb-3 align-self-end">
                <label class="form-label" for="nombres_familia">Nombres</label>
                <input type="text" class="form-control" id="nombres_familia" name="familia[nombres_familia][]" >
            </div>

            <div class="col-md-6 mb-3 align-self-end">
                <label class="form-label" for="apellidos_familia">Apellidos</label>
                <input type="text" class="form-control" id="apellidos_familia" name="familia[apellidos_familia][]" >
            </div>
            <div class="col-md-3 mb-3 align-self-end">
                <label class="form-label" for="fecha_nacimiento_familia">Fecha de nacimiento</label>
                <input type="date" placeholder="yyyy-mm-dd" pattern="(?:19|20)[0-9]{2}-(?:(?:0[1-9]|1[0-2])-(?:0[1-9]|1[0-9]|2[0-9])|(?:(?!02)(?:0[1-9]|1[0-2])-(?:30))|(?:(?:0[13578]|1[02])-31))" class="form-control" id="fecha_nacimiento_familia" name="familia[fecha_nacimiento_familia][]"
                    >
            </div>
            <div class="col-md-3 mb-3 align-self-end">
                <label class="form-label" for="lugar_nacimiento_familia">Lugar de nacimiento</label>
                <select class="form-select" id="lugar_nacimiento_familia" name="familia[lugar_nacimiento_familia][]" >
                    <option value="" selected>Seleccione...</option>
                    <option value="11001">BOGOTÁ (Bogotá D.C)</option>
                    <?php foreach ($this->ciudades as $ciudad): ?>
                    <option value="<?php echo $ciudad->codigo; ?>"
                        <?php if($this->ciudad_documento==$ciudad->codigo){ echo 'selected'; } ?>>
                        <?php echo  utf8_encode($ciudad->nombre)." (".utf8_encode($ciudad->departamento).")"; ?>
                    </option>
                    <?php endforeach ?>
                </select>
            </div>
            <div class="col-md-3 mb-3 align-self-end">
                <label class="form-label" for="tipo_identificacion_familia">Tipo de identificación</label>
                <select class="form-select" id="tipo_identificacion_familia" name="familia[tipo_identificacion_familia][]">
                    <option value="" selected>Seleccione</option>
                    <option value="RC">RC</option>
                    <option value="TI">TI</option>
                    <option value="CC">CC</option>
                    <option value="CE">CE</option>
                    <option value="Pasaporte">Pasaporte</option>
                    <option value="Otro">Otro</option>
                </select>
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label class="form-label" for="documento_familia">Documento</label>
                <input type="text" class="form-control" id="documento_familia" name="familia[documento_familia][]" >
            </div>
            
            <div class="col-md-3 mb-3 align-self-end">
                <label class="form-label" for="parentesco_familia">Parentesco</label>
                <select class="form-select" id="parentesco_familia" name="familia[parentesco_familia][]">
                    <option value="" selected>Seleccione</option>
                    <option value="PADRE">PADRE</option>
                    <option value="MADRE">MADRE</option>
                    <option value="HIJO(A)">HIJO(A)</option>
                    <option value="CONYUGE">CONYUGE</option>
                    <option value="HERMANO(A)">HERMANO(A)</option>
                </select>
            </div>
            <div class="col-md-5 mb-3 align-self-end">
                <label class="form-label" for="devolucion_fallecimiento">% devolución aportes y ahorro en caso de fallecimiento</label>
                <input type="number" min="0" value="0"class="form-control" id="devolucion_fallecimiento" name="familia[devolucion_fallecimiento][]">
            </div>
            <div id="campos" class="row col-12"></div>
            <div class="col-12 mb-3 align-self-end pt-3">
                <span>
                    <a href="#campos" onclick="AgregarCampos()" class="texto-azul2 add-button">
                        <img src="/skins/page/images/corte/Icono-Incluir-boton.png"> Incluir más personas clic aquí
                    </a>
                </span>
                <span>
                    <a href="#campos" onclick="EliminarCamposF()" class="texto-azul2 add-button">
                        <img src="/skins/page/images/corte/Icono-Eliminar-boton.png"> Eliminar campos
                    </a>
                </span>
            </div>

            <?php if($this->familiares){ ?>
            <div class="col-12 py-3">
                <table class="tabla-personas">
                    <tr>
                        <th class="header-celda">Nombres</th>
                        <th class="header-celda">Apellidos</th> 
                        <th class="header-celda">Fecha de nacimiento</th>
                        <th class="header-celda">Lugar de nacimiento</th>
                        <th class="header-celda">Documento</th>
                        <th class="header-celda">Tipo de identificación</th>
                        <th class="header-celda">Parentesco</th>
                    </tr>
                <!-- Aquí puedes poner los datos de cada fila -->
                <?php foreach($this->familiares as $fm): ?>
                    <tr>
                    <td class="celda"><?php echo $fm->nombres_familia ?></td>
                    <td class="celda"><?php echo $fm->apellidos_familia ?></td> 
                    <td class="celda"><?php echo $fm->fecha_nacimiento_familia ?></td>
                    <td class="celda"><?php echo $this->ciudadesAll[$fm->lugar_nacimiento_familia]; ?></td>
                    <td class="celda"><?php echo $fm->documento_familia ?></td>
                    <td class="celda"><?php echo $fm->tipo_identificacion_familia ?></td>
                    <td class="celda"><?php echo $fm->parentesco_familia ?></td>
                    </tr>
                <?php endforeach; ?>
                </table>

            </div>
            <?php } ?>
            <div class="col-12 mb-3 align-self-end text-left">
                <span class="texto-azul2">De los anteriores beneficiarios en caso de ser menores de edad, como su
                    representante legal; autorizo
                    para que sus datos sean incorporados a una base de datos de responsabilidad de FESDIS. Declaro haber
                    sido informado de la posibilidad de ejercer el derecho de acceso, correción, supresión, revocación o
                    reclamo por infracción de estos datos, mediante escrito dirigido a FESDIS.</span>
            </div>

        </div>

        <div class="d-flex my-4 pe-1 ps-1">
            <span class="titulo-section">REFERENCIA FAMILIAR</span>
            <hr class="title-line">
        </div>

        <div class="row py-4 px-2 caja-form">

            <div class="col-md-6 mb-3">
                <label class="form-label" for="nombres_referencias_familiares">Nombres</label>
                <input type="text" class="form-control" id="nombres_referencias_familiares" name="nombres_referencias_familiares" required value="<?= $this->af->nombres_referencias_familiares ?>">
                <div class="invalid-feedback">Campo requerido</div>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="apellidos_referencias_familiares">Apellidos</label>
                <input type="text" class="form-control" id="apellidos_referencias_familiares" name="apellidos_referencias_familiares" required value="<?= $this->af->apellidos_referencias_familiares ?>">
                <div class="invalid-feedback">Campo requerido</div>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="celular_referencias_familiares">Celular</label>
                <input type="text" class="form-control" id="celular_referencias_familiares" name="celular_referencias_familiares" pattern="[0-9]{10}" placeholder="Ingrese un número de 10 dígitos" required=""  value="<?= $this->af->celular_referencias_familiares ?>" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);">
                <div class="invalid-feedback">Campo requerido</div>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="parentesco_referencias_familiares">Parentesco</label>
                <select class="form-select" id="parentesco_referencias_familiares" name="parentesco_referencias_familiares" required>
                    <option value="" selected>Seleccione</option>
                    <option value="CONYUGE" <?php if($this->af->parentesco_referencias_familiares == 'CONYUGE'){ echo 'selected'; } ?>>CONYUGE</option>
                    <option value="HIJO(A)" <?php if($this->af->parentesco_referencias_familiares == 'HIJO(A)'){ echo 'selected'; } ?>>HIJO(A)</option>
                    <option value="MADRE" <?php if($this->af->parentesco_referencias_familiares == 'MADRE'){ echo 'selected'; } ?>>MADRE</option>
                    <option value="PADRE" <?php if($this->af->parentesco_referencias_familiares == 'PADRE'){ echo 'selected'; } ?>>PADRE</option>
                    <option value="HERMANO(A)" <?php if($this->af->parentesco_referencias_familiares == 'HERMANO(A)'){ echo 'selected'; } ?>>HERMANO(A)</option>
                    <option value="TIO(A)" <?php if($this->af->parentesco_referencias_familiares == 'TIO(A)'){ echo 'selected'; } ?>>TIO(A)</option>
                    <option value="PRIMO(A)" <?php if($this->af->parentesco_referencias_familiares == 'PRIMO(A)'){ echo 'selected'; } ?>>PRIMO(A)</option>
                    <option value="ABUELO(A)" <?php if($this->af->parentesco_referencias_familiares == 'ABUELO(A)'){ echo 'selected'; } ?>>ABUELO(A)</option>
                    <option value="CUÑADO(A)" <?php if(utf8_encode($this->af->parentesco_referencias_familiares) == 'CUÑADO(A)'){ echo 'selected'; } ?>>CUÑADO(A)</option>
                    <option value="SOBRINO(A)" <?php if($this->af->parentesco_referencias_familiares == 'SOBRINO(A)'){ echo 'selected'; } ?>>SOBRINO(A)</option>
                    <option value="NIETO(A)" <?php if($this->af->parentesco_referencias_familiares == 'NIETO(A)'){ echo 'selected'; } ?>>NIETO(A)</option>
                    <option value="YERNO(A)" <?php if($this->af->parentesco_referencias_familiares == 'YERNO(A)'){ echo 'selected'; } ?>>YERNO(A)</option>
                    <option value="SUEGRA(O)" <?php if($this->af->parentesco_referencias_familiares == 'SUEGRA(O)'){ echo 'selected'; } ?>>SUEGRA(O)</option>
                </select>
                <div class="invalid-feedback">Campo requerido</div>
            </div>
        </div>

        <div class="d-flex my-4 pe-1 ps-1">
            <span class="titulo-section">REFERENCIA PERSONAL</span>
            <hr class="title-line">
        </div>

        <div class="row py-4 px-2 caja-form">
            <div class="col-md-6 mb-3">
                <label class="form-label" for="nombres_referencias_personales">Nombres</label>
                <input type="text" class="form-control" id="nombres_referencias_personales" name="nombres_referencias_personales" required value="<?= $this->af->nombres_referencias_personales ?>">
                <div class="invalid-feedback">Campo requerido</div>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="apellidos_referencias_personales">Apellidos</label>
                <input type="text" class="form-control" id="apellidos_referencias_personales" name="apellidos_referencias_personales" required value="<?= $this->af->apellidos_referencias_personales ?>">
                <div class="invalid-feedback">Campo requerido</div>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="celular_referencias_personales">Celular</label>
                <input type="text" class="form-control" id="celular_referencias_personales" name="celular_referencias_personales" pattern="[0-9]{10}"  placeholder="Ingrese un número de 10 dígitos" required value="<?= $this->af->celular_referencias_personales ?>" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);">
                <div class="invalid-feedback">Ingrese un número de 10 dígitos</div>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="parentesco_referencias_personales">Parentesco</label>
                <select class="form-control" id="parentesco_referencias_personales" name="parentesco_referencias_personales" value="<?= $this->af->parentesco_referencias_personales ?>">
                    <option value="" selected>Seleccione</option>
                    <option value="AMIGO(A)" <?php if($this->af->parentesco_referencias_personales == 'AMIGO(A)'){ echo 'selected'; } ?>>AMIGO(A)</option>
                    <option value="COMPAÑERO(A) DE TRABAJO" <?php if($this->af->parentesco_referencias_personales == 'COMPAÑERO(A) DE TRABAJO'){ echo 'selected'; } ?>>COMPAÑERO(A) DE TRABAJO</option>
                    <option value="CONOCIDO(A)" <?php if($this->af->parentesco_referencias_personales == 'CONOCIDO(A)'){ echo 'selected'; } ?>>CONOCIDO(A)</option>
                    <option value="NOVIO(A)" <?php if($this->af->parentesco_referencias_personales == 'NOVIO(A)'){ echo 'selected'; } ?>>NOVIO(A)</option>
                    <option value="VECINO(A)" <?php if($this->af->parentesco_referencias_personales == 'VECINO(A)'){ echo 'selected'; } ?>>VECINO(A)</option>
                </select>
            </div>
        </div>
        
        <div class="row justify-content-between pt-5">
            <a href="/page/afiliacion/step3?id=<?php echo $this->id ?>" type="submit" value="submit" class="btn btn-firma mb-2">
                <i class="fa fa-angle-left" aria-hidden="true"></i><i class="fa fa-angle-left" aria-hidden="true"></i>
                Anterior
            </a>
            <button type="submit" value="submit" class="btn btn-firma" id="boton-firma">
                Siguiente &nbsp;<i class="fa fa-angle-right" aria-hidden="true"></i><i class="fa fa-angle-right" aria-hidden="true"></i>
            </button>
        </div>
    
    </form>
</div>
<div class="modal fade" id="envio" tabindex="-1" role="dialog" aria-labelledby="envioLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-body text-center">
                <?php if($_GET['envio'] ==1){?>
                El formulario ha sido diligenciado correctamente, 
                Se ha enviado un enlace a su correo: <span
                    style="font-weight: bold;"><?php echo $_GET['correo'];?></span style="font-weight: bold;"> para firmar el documento.
                <?php }else{ ?>
                <span>Ha ocurrido un error al enviar el correo intentelo de nuevo</span>
                <?php }?>
            </div>

        </div>
    </div>
</div>
<div class="modal fade" id="firma" tabindex="-1" role="dialog" aria-labelledby="firmaLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-body text-center">
                <?php if($_GET['firma'] ==1){?>
                El formulario ha sido firmado y deligenciado correctamente.
                <?php }else{ ?>
                <span>Ha ocurrido un error al firmar el formato intentelo de nuevo</span>
                <?php }?>
            </div>

        </div>
    </div>
</div>
  <div class="flotantes2">

     <a  href="https://api.whatsapp.com/send?phone=573164729487" target="_blank"  data-bs-toggle="tooltip" data-placement="left" title="Whatsapp"><i class="fab fa-whatsapp" aria-hidden="true"></i></a>

</div>
<script type="text/javascript">
<?php
if ($_GET['envio'] != "" && $_GET['correo'] != "") {
    ?>
$('#envio').modal('show');
<?php
} ?>
<?php
if ($_GET['firma'] != "") {
    ?>
$('#firma').modal('show');
<?php
} ?>
$("#tipo_vinculacion").change(function() {
    var id = $(this).children(":selected").attr("id");
    if (id == "otro") {
        $("#campo_otro").addClass("d-block");
        $("#campo_otro").removeClass("d-none");
        $("#campo_otro input").prop('required', true);
    } else {
        $("#campo_otro").addClass("d-none");
        $("#campo_otro").removeClass("d-block");
        $("#campo_otro input").prop('required', false);
    }
});

    
$('body').on('keyup', '#campo_otro input', function() {
    $("#otro").val(this.value);
});


</script>

<script>
function AgregarCampos(){
var campo = '<div class="col-md-6 mb-3 align-self-end"> <label for="nombres_familia">Nombres</label> \n'
              + '<input type="text" class="form-control" id="nombres_familia" name="familia[nombres_familia][]" required>\n'
            +'</div>\n'
            +'<div class="col-md-6 mb-3 align-self-end">\n'
                +'<label for="apellidos_familia">Apellidos</label>\n'
                +'<input type="text" class="form-control" id="apellidos_familia" name="familia[apellidos_familia][]" required>\n'
            +'</div>\n'
            +'<div class="col-md-3 mb-3 align-self-end">\n'
                +'<label for="fecha_nacimiento_familia">Fecha de nacimiento</label>\n'
                +'<input type="date" placeholder="yyyy-mm-dd" pattern="(?:19|20)[0-9]{2}-(?:(?:0[1-9]|1[0-2])-(?:0[1-9]|1[0-9]|2[0-9])|(?:(?!02)(?:0[1-9]|1[0-2])-(?:30))|(?:(?:0[13578]|1[02])-31))" class="form-control" id="fecha_nacimiento_familia" name="familia[fecha_nacimiento_familia][]"\n'
                    +'required>\n'
            +'</div>\n'
            +'<div class="col-md-3 mb-3 align-self-end">\n'
                +'<label for="lugar_nacimiento_familia">Lugar de nacimiento</label>\n'
                +'<select class="form-control" id="lugar_nacimiento_familia" name="familia[lugar_nacimiento_familia][]" required>\n'
                    +'<option value="" selected>Seleccione...</option>\n'
                    +'<option value="11001">BOGOTÁ (Bogotá D.C)</option>\n'
                    +'<?php foreach ($this->ciudades as $ciudad): ?>\n'
                    +'<option value="<?php echo $ciudad->codigo; ?>"\n'
                       +'<?php if($this->ciudad_documento==$ciudad->codigo){ echo 'selected'; } ?>>\n'
                        +'<?php echo  utf8_encode($ciudad->nombre)." (".utf8_encode($ciudad->departamento).")"; ?>\n'
                   + '</option>\n'
                   + '<?php endforeach ?>\n'
                +'</select>\n'
            +'</div>\n'
            +'<div class="col-md-3 mb-3 align-self-end">\n'
                +'<label for="documento_familia">Documento</label>\n'
                +'<input type="text" class="form-control" id="documento_familia" name="familia[documento_familia][]" required>\n'
           +' </div>\n'
            +'<div class="col-md-3 mb-3 align-self-end">\n'
                +'<label for="tipo_identificacion_familia">Tipo de identificación</label>\n'
                +'<select class="form-control" id="tipo_identificacion_familia" name="familia[tipo_identificacion_familia][]">\n'
                   +'<option value="" selected>Seleccione</option>\n'
                   +'<option value="RC">RC</option>\n'
                   +'<option value="TI">TI</option>\n'
                   +'<option value="CC">CC</option>\n'
                   +'<option value="CE">CE</option>\n'
                   +'<option value="Pasaporte">Pasaporte</option>\n'
                   +'<option value="Otro">Otro</option>\n'
                   +'</select>\n'
                   +'</div>\n'
                   +'<div class="col-md-3 mb-3 align-self-end">\n'
                   +'<label for="parentesco_familia">Parentesco</label>\n'
                   +'<select class="form-control" id="lugar_nacimiento_familia" name="familia[lugar_nacimiento_familia][]" >\n'
                   +'<option value="" selected>Seleccione</option>\n'
                   +'<option value="CONYUGE">CONYUGE</option>\n'
                   +'<option value="HIJO(A)">HIJO(A)</option>\n'
                   +'<option value="MADRE">MADRE</option>\n'
                   +'<option value="PADRE">PADRE</option>\n'
                   +'<option value="HERMANO(A)">HERMANO(A)</option>\n'
                   +'</select>\n'
                   +'</div>\n'
                   +'<div class="col-md-5 mb-3 align-self-end">\n'
                   +'<label for="devolucion_fallecimiento">% devolución aportes y ahorro en caso de fallecimiento</label>\n'
                   +'<input type="number" min=0 class="form-control" id="devolucion_fallecimiento" name="familia[devolucion_fallecimiento][]"\n'
                   +'required>\n'
                   +'</div>';
$("#campos").append(campo);
}

function EliminarCamposF(){
    $("#campos div").remove();
}

</script>
<script>
    function validarCorreo() {
    var correo = $("#correo").val();
    var correo2 = $("#correo2").val();

    if (correo == correo2){
        return true;
       }
    else{
       alert("Los dos correos personales son distintos")
       event.preventDefault();
       return false;
}
  }
  function validarDocumento() {
    var documento = $("#documento").val();
    var documento2 = $("#documento2").val();

    if (documento == documento2){
        return true;
       }
    else{
       alert("Las 2 cédulas no coinciden")
       event.preventDefault();
       return false;
}
  }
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


function validarUsuario() {
    
    var documento = $("#documento").val();
    console.log(documento);
    $.post("/page/afiliacion/validarUsuario", {
        "documento": documento
    }, function(res) {
        if (parseInt(res.solicitud) >0) {
            $(".errorusuario").removeClass("d-none");
            $("#boton-firma").prop("disabled", true);
        } else {
            $(".errorusuario").addClass("d-none");
            $("#boton-firma").prop("disabled", false);
        
        
        }

    });

}
</script>

<script>
    // Example starter JavaScript for disabling form submissions if there are invalid fields
    (() => {
    'use strict'

    // Fetch all the forms we want to apply custom Bootstrap validation styles to
    const forms = document.querySelectorAll('.needs-validation')

    // Loop over them and prevent submission
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
            event.preventDefault()
            event.stopPropagation()
        }

        form.classList.add('was-validated')
        }, false)
    })
    })()
</script>
