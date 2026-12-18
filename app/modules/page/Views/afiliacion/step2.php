
<div class="text-left color-azul-oscuro mb-2 step-bck pb-2 pt-3">
  <div class="container">
    <span class="font-weight-bold">Paso 2 de 5 &nbsp;<i class="fa fa-angle-right" aria-hidden="true"></i></span>
  </div>
</div>

<div class="container afiliaciones py-5" >

    <form class="row g-3 needs-validation" novalidate action="/page/afiliacion/step3" method="post" enctype="multipart/form-data" onsubmit="return validarCorreo(),validarDocumento()">
        
        <input type="hidden" value="1" name="post_edit">
        <input type="hidden" name="id" value="<?php echo $this->af->id ?>">

        <div class="d-flex my-4 pe-1 ps-1">
            <span class="titulo-section">APORTE Y AHORRO MENSUAL</span>
            <hr class="title-line">
        </div>

        <div class="row py-4 px-2 caja-form">

            <div class="col-12">
                <span class="texto-azul2">Autorizo a mi empleador y/o pagador, para que me sea descontado por concepto de aporte y ahorro permanente, la suma de:</span>
            </div>

            <div class="col-lg-12 mb-3 mt-2 row">
                <div class="col-auto">
                    <input type="text" class="form-control taf puntitos" id="suma_aporteahorro" name="suma_aporteahorro" value="<?= $this->af->suma_aporteahorro ?>" pattern="^[0-9.,]*${5,}" minlength="5" required onkeyup="puntitos(this);">
                    <div class="invalid-feedback">Campo requerido</div>
                </div>
                <div class="col-auto p-0">
                    <span class="texto-azul2">Correspondiente al (mínimo el 3% máximo el 10%)</span>
                </div>
                <div class="col-auto">
                    <input type="number" class="form-control taf" id="porcentaje_aporteahorro" name="porcentaje_aporteahorro" min="3" max="10" value="<?= $this->af->porcentaje_aporteahorro ?>" oninput="validarPorcentaje(this)">
                    <div class="invalid-feedback">Campo requerido</div>
                </div>
                <div class="col-auto p-0">
                    <span class="texto-azul2">de mi sueldo básico a partir del mes de</span>
                </div>
            </div>

            <div class="col-12 mb-3 mt-2 row">
                <div class="col-2">
                    <select class="form-select" id="mes_aporteahorro" name="mes_aporteahorro" required>
                        <option value="" selected>Seleccione...</option>
                        <option value="Enero" <?php if($this->af->mes_aporteahorro == 'Enero'){ echo 'selected'; } ?>>Enero</option>
                        <option value="Febrero" <?php if($this->af->mes_aporteahorro == 'Febrero'){ echo 'selected'; } ?>>Febrero</option>
                        <option value="Marzo" <?php if($this->af->mes_aporteahorro == 'Marzo'){ echo 'selected'; } ?>>Marzo</option>
                        <option value="Abril" <?php if($this->af->mes_aporteahorro == 'Abril'){ echo 'selected'; } ?>>Abril</option>
                        <option value="Mayo" <?php if($this->af->mes_aporteahorro == 'Mayo'){ echo 'selected'; } ?>>Mayo</option>
                        <option value="Junio" <?php if($this->af->mes_aporteahorro == 'Junio'){ echo 'selected'; } ?>>Junio</option>
                        <option value="Julio" <?php if($this->af->mes_aporteahorro == 'Julio'){ echo 'selected'; } ?>>Julio</option>
                        <option value="Agosto" <?php if($this->af->mes_aporteahorro == 'Agosto'){ echo 'selected'; } ?>>Agosto</option>
                        <option value="Septiembre" <?php if($this->af->mes_aporteahorro == 'Septiembre'){ echo 'selected'; } ?>>Septiembre</option>
                        <option value="Octubre" <?php if($this->af->mes_aporteahorro == 'Octubre'){ echo 'selected'; } ?>>Octubre</option>
                        <option value="Noviembre" <?php if($this->af->mes_aporteahorro == 'Noviembre'){ echo 'selected'; } ?>>Noviembre</option>
                        <option value="Diciembre" <?php if($this->af->mes_aporteahorro == 'Diciembre'){ echo 'selected'; } ?>>Diciembre</option>
                    </select>
                    <div class="invalid-feedback">Campo requerido</div>
                </div>
                <div class="col-10">
                    <span class="texto-azul2">del año en vigencia y sea ajustado anualmente el valor de acuerdo al porcentaje autorizado por mí y así dar cumplimiento al Estatuto vigente.</span>
                </div>
            </div>
        </div>

        <div class="d-flex my-4 pe-1 ps-1">
            <span class="titulo-section">AHORRO VOLUNTARIO</span>
            <hr class="title-line">
        </div>

        <div class="row py-4 px-2 caja-form">

            <div class="col-lg-12">
                <span class="texto-azul2">Autorizo a mi empleador y/o pagador, para que me sea descontado por concepto de ahorro voluntario, la suma de:</span>                
            </div>

            <div class="col-lg-12 mb-3 mt-2 row">
                <div class="col-auto">
                    <input type="text" onkeyup="puntitos(this);" class="form-control taf puntitos" id="suma_ahorrovol" name="suma_ahorrovol" value="<?= $this->af->suma_ahorrovol ?>">
                    <div class="invalid-feedback">Campo requerido</div>
                </div>
                <div class="col-auto">
                    <span class="texto-azul2">pesos, a partir del mes de </span>
                </div>
                <div class="col-auto">
                    <select class="form-select mx-2 taf" id="mes_ahorrovol" name="mes_ahorrovol" required>
                        <option value="" selected>Seleccione...</option>
                        <option value="Enero" <?php if($this->af->mes_ahorrovol == 'Enero'){ echo 'selected'; } ?>>Enero</option>
                        <option value="Febrero" <?php if($this->af->mes_ahorrovol == 'Febrero'){ echo 'selected'; } ?>>Febrero</option>
                        <option value="Marzo" <?php if($this->af->mes_ahorrovol == 'Marzo'){ echo 'selected'; } ?>>Marzo</option>
                        <option value="Abril" <?php if($this->af->mes_ahorrovol == 'Abril'){ echo 'selected'; } ?>>Abril</option>
                        <option value="Mayo" <?php if($this->af->mes_ahorrovol == 'Mayo'){ echo 'selected'; } ?>>Mayo</option>
                        <option value="Junio" <?php if($this->af->mes_ahorrovol == 'Junio'){ echo 'selected'; } ?>>Junio</option>
                        <option value="Julio" <?php if($this->af->mes_ahorrovol == 'Julio'){ echo 'selected'; } ?>>Julio</option>
                        <option value="Agosto" <?php if($this->af->mes_ahorrovol == 'Agosto'){ echo 'selected'; } ?>>Agosto</option>
                        <option value="Septiembre" <?php if($this->af->mes_ahorrovol == 'Septiembre'){ echo 'selected'; } ?>>Septiembre</option>
                        <option value="Octubre" <?php if($this->af->mes_ahorrovol == 'Octubre'){ echo 'selected'; } ?>>Octubre</option>
                        <option value="Noviembre" <?php if($this->af->mes_ahorrovol == 'Noviembre'){ echo 'selected'; } ?>>Noviembre</option>
                        <option value="Diciembre" <?php if($this->af->mes_ahorrovol == 'Diciembre'){ echo 'selected'; } ?>>Diciembre</option>
                    </select>
                    <div class="invalid-feedback">Campo requerido</div>
                </div>
                <div class="col-auto">
                    <span class="texto-azul2">del año en vigencia.</span>
                </div>
            </div>
        </div>

        <div class="d-flex my-4 pe-1 ps-1">
            <span class="titulo-section">REGISTRO CUENTA DÉBITO AUTOMÁTICO</span>
            <hr class="title-line">
        </div>

        <div class="row py-4 px-2 caja-form">
            <div class="col-md-4 mb-3 align-self-end">
                <label class="form-label" for="cuenta_nomina">Cuenta de nómina Nº</label>
                <input type="text" class="form-control taf" id="cuenta_nomina" name="cuenta_nomina" value="<?= $this->af->cuenta_nomina ?>" required>
                <div class="invalid-feedback">Campo requerido</div>
            </div>

            <div class="col-md-4 mb-3 align-self-end">
                <label class="form-label" ="banco">Banco</label>
                <select class="form-select taf" id="banco" name="banco" required>
                    <option value="" selected>Seleccione..</option>
                    <option value="Davivienda" <?php if($this->af->banco == 'Davivienda'){ echo 'selected'; } ?>>Davivienda</option>
                    <option value="Coopcentral" <?php if($this->af->banco == 'Coopcentral'){ echo 'selected'; } ?>>Coopcentral</option>
                    <option value="BBVA" <?php if($this->af->banco == 'BBVA'){ echo 'selected'; } ?>>BBVA</option>
                    <option value="Pichincha" <?php if($this->af->banco == 'Pichincha'){ echo 'selected'; } ?>>Pichincha</option>
                    <option value="Procredit" <?php if($this->af->banco == 'Procredit'){ echo 'selected'; } ?>>Procredit</option>
                    <option value="ITAU" <?php if($this->af->banco == 'ITAU'){ echo 'selected'; } ?>>ITAU</option>
                    <option value="Caja Social" <?php if($this->af->banco == 'Caja Social'){ echo 'selected'; } ?>>Caja Social</option>
                    <option value="Banco Popular" <?php if($this->af->banco == 'Banco Popular'){ echo 'selected'; } ?>>Banco Popular</option>
                    <option value="Banco avvillas" <?php if($this->af->banco == 'Banco avvillas'){ echo 'selected'; } ?>>Banco avvillas</option>
                    <option value="Banco Falabella" <?php if($this->af->banco == 'Banco Falabella'){ echo 'selected'; } ?>>Banco Falabella</option>
                    <option value="GNB sudameri" <?php if($this->af->banco == 'GNB sudameri'){ echo 'selected'; } ?>>GNB sudameri</option>
                    <option value="Banco del Occidente" <?php if($this->af->banco == 'Banco del Occidente'){ echo 'selected'; } ?>>Banco del Occidente</option>
                    <option value="Bancolombia" <?php if($this->af->banco == 'Bancolombia'){ echo 'selected'; } ?>>Bancolombia</option>
                    <option value="Banco agrario" <?php if($this->af->banco == 'Banco agrario'){ echo 'selected'; } ?>>Banco agrario</option>
                    <option value="Bancoomeva" <?php if($this->af->banco == 'Bancoomeva'){ echo 'selected'; } ?>>Bancoomeva</option>
                    <option value="Scotiabank" <?php if($this->af->banco == 'Scotiabank'){ echo 'selected'; } ?>>Scotiabank</option>
                    <option value="Banco de Bogotá" <?php if($this->af->banco == 'Banco de Bogotá'){ echo 'selected'; } ?>>Banco de Bogotá</option>
                    <option value="Santander" <?php if($this->af->banco == 'Santander'){ echo 'selected'; } ?>>Santander</option>
                    <option value="Daviplata" <?php if($this->af->banco == 'Daviplata'){ echo 'selected'; } ?>>Daviplata</option>
                    <option value="Confiar cooperativa financiera" <?php if($this->af->banco == 'Confiar cooperativa financiera'){ echo 'selected'; } ?>>Confiar cooperativa financiera</option>
                    <option value="Bancamia" <?php if($this->af->banco == 'Bancamia'){ echo 'selected'; } ?>>Bancamia</option>
                </select>
                <div class="invalid-feedback">Campo requerido</div>
            </div>
            <div class="col-md-4 mb-3 align-self-end">
                <label class="form-label" for="tipo_cuenta">Tipo de cuenta</label>
                <select class="form-select taf" id="tipo_cuenta" name="tipo_cuenta" required>
                    <option value="" selected>Seleccione..</option>
                    <option value="AHORROS" <?php if($this->af->tipo_cuenta == 'AHORROS'){ echo 'selected'; } ?>>AHORROS</option>
                    <option value="CORRIENTE" <?php if($this->af->tipo_cuenta == 'CORRIENTE'){ echo 'selected'; } ?>>CORRIENTE</option>
                </select>
                <div class="invalid-feedback">Campo requerido</div>
            </div>
        </div>
        
        <div class="row justify-content-between pt-5">
            <a href="/page/afiliacion/step1?id=<?php echo $this->id ?>&edit=1" type="submit" value="submit" class="btn btn-firma mb-2">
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
document.addEventListener("DOMContentLoaded", function() {
    // Obtener todos los elementos con la clase "form-control"
    var elementos = document.querySelectorAll('.puntitos');

    // Iterar sobre cada elemento y llamar a la función puntitos()
    elementos.forEach(function(elemento) {
        puntitos(elemento);
    });
});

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
    function validarPorcentaje(input) {
        // Obtener el valor ingresado por el usuario
        var valor = parseInt(input.value);

        // Verificar si está dentro del rango permitido
        if (valor < 3) {
            input.value = 3; // Establecer el valor mínimo permitido
        } else if (valor > 10) {
            input.value = 10; // Establecer el valor máximo permitido
        }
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
