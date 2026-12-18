
<div class="text-left color-azul-oscuro mb-2 step-bck pb-2 pt-3">
  <div class="container">
    <span class="font-weight-bold">Paso 3 de 5 &nbsp;<i class="fa fa-angle-right" aria-hidden="true"></i></span>
  </div>
</div>

<div class="container afiliaciones py-4" >

    <form class="row g-3 needs-validation" novalidate action="/page/afiliacion/step4" method="post" enctype="multipart/form-data" onsubmit="return validarCorreo(),validarDocumento() " data-bs-toggle="validator">
        
        <input type="hidden" value="1" name="post_edit">
        <input type="hidden" name="id" value="<?php echo $this->af->id ?>">

        <div class="d-flex my-4 pe-1 ps-1">
            <span class="titulo-section">INFORMACIÓN FINANCIERA</span>
            <hr class="title-line">
        </div>

        <div class="row py-4 px-2 caja-form">

            <div class="col-md-4 mb-3">
                <label class="form-label" for="total_activos">Total activos</label>
                <input type="text" minlength="2" class="form-control puntitos" id="total_activos" name="total_activos" onkeyup="puntitos(this);" required value="<?= $this->af->total_activos ?>">
                <div class="invalid-feedback">Campo requerido</div>
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label" for="total_pasivos">Total pasivos</label>
                <input type="text" minlength="2" class="form-control puntitos" id="total_pasivos" name="total_pasivos" onkeyup="puntitos(this);" required value="<?= $this->af->total_pasivos ?>">
                <div class="invalid-feedback">Campo requerido</div>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label" for="total_patrimonio">Total patrimonio</label>
                <input type="text" minlength="2" class="form-control puntitos" id="total_patrimonio" name="total_patrimonio" onkeyup="puntitos(this);" required value="<?= $this->af->total_patrimonio ?>">
                <div class="invalid-feedback">Campo requerido</div>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label" for="ingresos_mensuales">Ingresos mensuales (Actividad principal)</label>
                <input type="text" minlength="2" class="form-control puntitos" id="ingresos_mensuales" name="ingresos_mensuales" onkeyup="puntitos(this);" required value="<?= $this->af->ingresos_mensuales ?>">
                <div class="invalid-feedback">Campo requerido</div>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label" for="otros_ingresos">Otros ingresos mensuales</label>
                <input type="text" onkeyup="puntitos(this);" class="form-control puntitos" id="otros_ingresos" name="otros_ingresos" value="<?= $this->af->otros_ingresos ?>">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label" for="egresos_mensuales">Egresos (Gastos) mensuales</label>
                <input type="text" class="form-control puntitos" id="egresos_mensuales" name="egresos_mensuales" onkeyup="puntitos(this);" required value="<?= $this->af->egresos_mensuales ?>">
                <div class="invalid-feedback">Campo requerido</div>
            </div>
            <div class="col-md-12 mb-3">
                <div class="d-flex">
                    <label class="form-label col-auto me-2" for="descripcion_otros_ingresos">Descripción otros ingresos</label>
                    <input type="text" class="form-control" id="descripcion_otros_ingresos" name="descripcion_otros_ingresos" value="<?= $this->af->descripcion_otros_ingresos ?>">
                </div>
            </div>
        </div>

        <div class="d-flex my-4 pe-1 ps-1">
            <span class="titulo-section">PEP Y OPERACIONES EN MONEDA EXTRANJERA</span>
            <hr class="title-line">
        </div>

        <div class="row py-4 px-2 caja-form">

            <div class="col-md-6 mb-3 align-self-end">
                <label class="form-label" for="poder_publico">¿Por su cargo o actividad ejerce algún grado de poder público?</label>
                <select class="form-select" id="poder_publico" name="poder_publico" required>
                    <option value="">Seleccione..</option>
                    <option value="SI" <?php if($this->af->poder_publico == 'SI'){ echo 'selected'; } ?>>SI</option>
                    <option value="NO" <?php if($this->af->poder_publico == 'NO'){ echo 'selected'; } ?>>NO</option>
                </select>
                <div class="invalid-feedback">Campo requerido</div>
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label class="form-label" for="recursos_publicos">¿Maneja recursos públicos?</label>
                <select class="form-select" id="recursos_publicos" name="recursos_publicos" required>
                    <option value="">Seleccione..</option>
                    <option value="SI" <?php if($this->af->recursos_publicos == 'SI'){ echo 'selected'; } ?>>SI</option>
                    <option value="NO" <?php if($this->af->recursos_publicos == 'NO'){ echo 'selected'; } ?>>NO</option>
                </select>
                <div class="invalid-feedback">Campo requerido</div>
            </div>
            <div class="col-md-6 mb-3 align-self-end align-self-end">
                <label class="form-label" for="reconocimiento_publico">¿Goza de reconocimiento público?</label>
                <select class="form-select" id="reconocimiento_publico" name="reconocimiento_publico" required>
                    <option value="">Seleccione..</option>
                    <option value="SI" <?php if($this->af->reconocimiento_publico == 'SI'){ echo 'selected'; } ?>>SI</option>
                    <option value="NO" <?php if($this->af->reconocimiento_publico == 'NO'){ echo 'selected'; } ?>>NO</option>
                </select>
                <div class="invalid-feedback">Campo requerido</div>
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label class="form-label" for="familiares">¿Tiene familiares hasta el segundo grado de consanguinidad y afinidad que
                    encajen
                    en los escenarios descritos previamente?</label>
                <select class="form-select" id="familiares" name="familiares" required>
                    <option value="">Seleccione..</option>
                    <option value="SI" <?php if($this->af->familiares == 'SI'){ echo 'selected'; } ?>>SI</option>
                    <option value="NO" <?php if($this->af->familiares == 'NO'){ echo 'selected'; } ?>>NO</option>
                </select>
                <div class="invalid-feedback">Campo requerido</div>
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label class="form-label" for="operaciones_moneda_extranjera">¿Realiza operaciones en moneda extranjera?</label>
                <select class="form-select" id="operaciones_moneda_extranjera" name="operaciones_moneda_extranjera"
                    required>
                    <option value="">Seleccione..</option>
                    <option value="SI" <?php if($this->af->operaciones_moneda_extranjera == 'SI'){ echo 'selected'; } ?>>SI</option>
                    <option value="NO" <?php if($this->af->operaciones_moneda_extranjera == 'NO'){ echo 'selected'; } ?>>NO</option>
                </select>
                <div class="invalid-feedback">Campo requerido</div>
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label class="form-label" for="cuentas_moneda_extranjera">¿Posee cuentas en moneda extranjera?</label>
                <select class="form-select" id="cuentas_moneda_extranjera" name="cuentas_moneda_extranjera" required>
                    <option value="">Seleccione..</option>
                    <option value="SI" <?php if($this->af->cuentas_moneda_extranjera == 'SI'){ echo 'selected'; } ?>>SI</option>
                    <option value="NO" <?php if($this->af->cuentas_moneda_extranjera == 'NO'){ echo 'selected'; } ?>>NO</option>
                </select>
                <div class="invalid-feedback">Campo requerido</div>
            </div>
            <div class="col-md-p mb-3 align-self-end">
                <label class="form-label" for="banco_pep">Banco</label>
                <input type="text" class="form-control" id="banco_pep" name="banco_pep" value="<?= $this->af->banco_pep ?>">
            </div>
            <div class="col-md-p mb-3 align-self-end">
                <label class="form-label" for="cuenta_pep">Nº de cuenta</label>
                <input type="text" class="form-control" id="cuenta_pep" name="cuenta_pep" value="<?= $this->af->cuenta_pep ?>">
            </div>
            <div class="col-md-p mb-3 align-self-end">
                <label class="form-label" for="moneda">Moneda</label>
                <input type="text" class="form-control" id="moneda" name="moneda" value="<?= $this->af->moneda ?>">
            </div>
            <div class="col-md-p mb-3 align-self-end">
                <label class="form-label" for="ciudad_pep">Ciudad</label>
                <input type="text" class="form-control" id="ciudad_pep" name="ciudad_pep" value="<?= $this->af->ciudad_pep ?>">
            </div>
            <div class="col-md-p mb-3 align-self-end">
                <label class="form-label" for="pais">País</label>
                <input type="text" class="form-control" id="pais_pep" name="pais_pep" value="<?= $this->af->pais_pep ?>">
            </div>
        </div>

        <div class="row justify-content-between pt-5">
            <a href="/page/afiliacion/step2?id=<?php echo $this->id ?>" type="submit" value="submit" class="btn btn-firma mb-2">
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