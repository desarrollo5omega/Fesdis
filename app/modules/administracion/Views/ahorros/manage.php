<h1 class="titulo-principal py-2"><i class="fas fa-file-invoice-dollar"></i> <?php echo $this->titlesection; ?></h1>

<div class="container-fluid">
    <div class="content-dashboard">

        <div class="row px-3">

            <div class="text-center mb-4">
                <strong>CREACIÓN O MODIFICACIÓN DE AHORROS</strong>
            </div>

            <div class="col-3 mb-3">
                <label for="ahorros_fecha" class="form-label">Fecha</label>
                <div class="input-group">
                    <input type="text" class="form-control" value="<?= $this->content->ahorros_fecha; ?>" disabled>
                </div>
                <div class="help-block with-errors"></div>
            </div>

            <div class="col-3 mb-3">
                <label for="ahorros_ciudad" class="form-label">Ciudad</label>
                <div class="input-group">
                    <?php
                        foreach ($this->ciudades as $ciudad){ 
                            if ($this->content->ahorros_ciudad == $ciudad->codigo) {
                                $ciudad_user =  $ciudad->nombre." (".$ciudad->departamento.")";
                            }
                        } 
                    ?>
                    <input type="text" class="form-control" value="<?= $ciudad_user; ?>" disabled>
                </div>
                <div class="help-block with-errors"></div>
            </div>

            <div class="col-3 mb-3">
                <label for="ahorros_solicitud" class="form-label">Tipo de Solicitud</label>
                <div class="input-group">
                    <input type="text" class="form-control" value="<?= $this->lista_tipo_solicitud[$this->content->ahorros_solicitud]; ?>" disabled>
                </div>
            </div>

            <div class="col-3 mb-3">
                <label for="ahorros_tipo" class="form-label">Tipo de Ahorro</label>
                <div class="input-group">
                    <input type="text" class="form-control" value="<?= $this->lista_tipos[$this->content->ahorros_tipo]->ahorrostipo_nombre; ?>" disabled>
                </div>
            </div>

            <div class="col-12">
                <div id="texto_tipo" class="justify-text"></div>
            </div>

            <div class="col-3 mb-3">
                <label for="ahorros_valor" class="form-label">Valor</label>
                <div class="input-group">
                    <input type="text" class="form-control" value="<?= $this->content->ahorros_valor ?>" disabled>
                </div>
                <div class="help-block with-errors"></div>
            </div>

            <div class="col-3 mb-3">
                <label for="ahorros_descuento">Tipo de Descuento</label>
                <div class="d-flex input-group mt-2">
                    <div class="col-4 align-self-end">
                        <input class="form-check-input" type="checkbox" <?php if ($this->content->ahorros_descuento1) { echo "checked disabled"; } ?>>
                        <label class="form-check-label" for="descuento1">Nómina</label>
                    </div>

                    <div class="col-4 align-self-end">
                        <input class="form-check-input" type="checkbox" <?php if ($this->content->ahorros_descuento2) { echo "checked disabled"; } ?>>
                        <label class="form-check-label" for="descuento2">Caja</label>
                    </div>

                    <div class="col-4 align-self-end">
                        <input class="form-check-input" type="checkbox" <?php if ($this->content->ahorros_descuento3) { echo "checked disabled"; } ?>>
                        <label class="form-check-label" for="descuento3">Débito</label>
                    </div>
                </div>
            </div>

            <div class="col-3 mb-3">
                <label for="ahorros_valor" class="form-label">Mes de Descuento</label>
                <div class="input-group">
                    <input type="text" class="form-control" value="<?= $this->content->ahorros_mes ?>" disabled>
                </div>
                <div class="help-block with-errors"></div>
            </div>

            <div class="col-3 mb-3">
                <label for="ahorros_valor" class="form-label">A Partir del Año</label>
                <div class="input-group">
                    <input type="text" class="form-control" value="<?= $this->content->ahorros_ano ?>" disabled>
                </div>
                <div class="help-block with-errors"></div>
            </div>

            <div class="col-3 mb-3">
                <label for="ahorros_valor" class="form-label">Origen de Recursos</label>
                <div class="input-group">
                    <input type="text" class="form-control" value="<?= $this->content->ahorros_detalle ?>" disabled>
                </div>
                <div class="help-block with-errors"></div>
            </div>

            <div class="col-md-12 d-flex mb-5 mt-4">
                <input class="form-check-input me-3" type="checkbox" id="bol-radio" value="1" name="ahorros_autoriza" checked disabled>
                <label class="form-check-label">
                    Autorizo a FESDIS para tomar las medidas correspondientes, en caso de detectar cualquier inconsistencia en la información consignada en esta declaración, eximiendo al Fondo de Empleados de toda responsabilidad que se derive de ello.
                </label>
            </div>
            
            <div class="col-6">
                <div class="row">
                    <div class="col-6 mb-3">
                        <label for="ahorros_nombre" class="form-label">Nombre Completo</label>
                        <div class="input-group">
                            <input type="text" class="form-control" value="<?= $this->content->ahorros_nombre ?>" disabled>
                        </div>
                        <div class="help-block with-errors"></div>
                    </div>

                    <div class="col-6 mb-3">
                        <label for="ahorros_documento" class="form-label">No. de Documento</label>
                        <div class="input-group">
                            <input type="text" class="form-control" value="<?= $this->content->ahorros_documento ?>" disabled>
                        </div>
                        <div class="help-block with-errors"></div>
                    </div>

                    <div class="col-6 mb-3">
                        <label for="ahorros_correo" class="form-label">Correo</label>
                        <div class="input-group">
                            <input type="text" class="form-control" value="<?= $this->content->ahorros_correo ?>" disabled>
                        </div>
                        <div class="help-block with-errors"></div>
                    </div>

                    <div class="col-6 mb-3">
                        <label for="ahorros_celular" class="form-label">Celular</label>
                        <div class="input-group">
                            <input type="text" class="form-control" value="<?= $this->content->ahorros_celular ?>" disabled>
                        </div>
                        <div class="help-block with-errors"></div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 mb-3 align-self-end d-none">
                <div id="signatureShow" class="d-flex align-items-baseline">
                    <span class="mr-3 font-weight-bold">Firma: </span>
                    <h1  class="firmaAsociado"><?php echo $this->firma->ahorrosfirma_firma?></h1>
                </div>
            </div>

            <div class="col-6">
                <label class="form-label">Firma del Solicitante</label>
                <div id="signatureShow" class="d-flex align-items-baseline">
                    <textarea id="<?php echo $this->firma->ahorrosfirma_font?>" disabled class="form-control fondoCampos areaSignature" style="height: 100px;"></textarea>
                    <input type="hidden" name="font-input" id="font-input">
                </div>
            </div>
            
            <div class="col-12 mt-2">
                <label>Vista previa de documento final</label>
                <a href="/administracion/pdf/generar2?url=/page/ahorro/vista/&id=<?= $this->id ?>&fa=<?= $this->fa ?>&view=1" class="btn btn-primary btn-sm" target="_blank">PDF DE LA SOLICITUD</a>
            </div>

                
            <div class="co-12" id="espacio">
                <div class="title-auxilio p-2 text-center mb-4 mt-5" style="text-transform: uppercase;">
                    <label>Espacio para uso exclusivo de FESDIS</label>
                </div>
            </div>

            <div class="text-center mb-4">
                <strong>AHORROS</strong>
            </div>

            <div class="col-sm-12 col-md-12 col-lg-12 align-self-end my-3">
                <!--<form method="post" action="/administracion/ahorros/validar" id="myForm" onsubmit="return confirmSubmit()">-->
                <form method="post" action="/administracion/ahorros/validar" id="myForm" onsubmit="return confirmSubmit(event)">
                    <div class="row mb-5">
                        <div class="col-4 mb-3">
                            <label for="ahorros_nombre" class="form-label">Descuento Actual</label>
                            <div class="input-group">
                                <input type="number" class="form-control" value="<?= $this->content->ahorros_actual ?>" name="ahorros_actual" id="ahorros_actual" required <?php if ($this->content->ahorros_actual) { echo "disabled"; } ?>>
                            </div>
                            <div class="help-block with-errors"></div>
                        </div>

                        <div class="col-4 mb-3">
                            <label for="ahorros_documento" class="form-label">Nuevo Descuento</label>
                            <div class="input-group">
                                <input type="number" class="form-control" value="<?= $this->content->ahorros_novedad ?>" name="ahorros_novedad" id="ahorros_novedad" required <?php if ($this->content->ahorros_novedad) { echo "disabled"; } ?>>
                            </div>
                            <div class="help-block with-errors"></div>
                        </div>

                        <div class="col-4 mb-3">
                            <label for="ahorros_correo" class="form-label">Observaciones</label>
                            <div class="input-group">
                                <input type="text" class="form-control" value="<?= $this->content->ahorros_observaciones ?>" name="ahorros_observaciones" id="ahorros_observaciones" required <?php if ($this->content->ahorros_observaciones) { echo "disabled"; } ?>>
                            </div>
                            <div class="help-block with-errors"></div>
                        </div>

                        <div class="col-4 mb-3">
                            <label for="ahorros_fecha_validacion" class="form-label">Fecha de la Validación</label>
                            <div class="input-group">
                                <input type="text" name="ahorros_fecha_validacion" id="ahorros_fecha_validacion" value="<?php if ($this->content->ahorros_fecha_validacion) { echo $this->content->ahorros_fecha_validacion; } else { echo date("Y-m-d H:i:s"); } ?>" class="form-control fondo-disabled" required readonly>
                            </div>
                            <div class="help-block with-errors"></div>
                        </div>
                    </div>
                    <?php if(!$this->existe){ ?>
                        <div id="signatureShowA" class="d-flex align-items-baseline">
                            <span class="mr-2 font-weight-bold">Firma: </span>
                            <h1 id="font-6"></h1>
                        </div>
                        <div class="row">
                            <div class="col-lg-1">
                                <label for="signatureA" class="mb-0 mr-2">Nombre</label>
                            </div>
                            <div class="col-lg-3">
                                <input type="text" class="form-control" name="firma" id="signatureA" placeholder="Ingrese su nombre" onkeyup="showSignatureT()" required>
                            </div>
                            <div class="col-lg-3">
                                <a href="#" class="btn btn-succes2" data-bs-toggle="modal" data-bs-target="#exampleModal">Escoja el estilo de la firma</a>
                            </div>
                        </div>

                        <input type="hidden" name="csrf" value="<?= $this->csrf ?>">
                        <input type="hidden" name="csrf_section" value="<?= $this->csrf_section ?>">
                        <input type="hidden" name="ahorros_id" value="<?= $_GET["id"] ?>">
                        <input type="hidden" name="font-inputA" id="font-inputA">

                        <div class="botones-acciones text-center mt-5 mb-0">
                            <button class="btn btn-guardar" type="submit" value="1" name="submit">Aprobar</button>
                            <button class="btn btn-cancelar" type="submit" value="2" name="submit">Negar</button>
                        </div>
                    <?php } else { ?>
                        <div class="col-12 text-center mt-5 mb-1">
                            <div class="alert alert-info">Usted ya dio su opinión respecto a la solicitud de este formato con un estado <strong><?= $this->lista_validacion[$this->content->ahorros_validacion] ?></strong></div>
                        </div>
                    <?php } ?>
                </form>
            </div>
            
        </div>

    </div>
</div>

<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Escoja una fuente</h5>
                <button type="button" class="close btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body radios">
                <div class="row no-gutters">
                    <div class="col-md-4 text-center d-flex justify-content-center align-items-center">
                        <label>
                            <input type="radio" name="font-radio" value="default" id="font1" checked>
                            <h4 id="default">Default</h4>
                        </label>
                    </div>
                    <div class="col-md-4 text-center d-flex justify-content-center align-items-center">
                        <label>
                            <input type="radio" name="font-radio" value="font-2r" id="font2">
                            <h4 id="font-2">Firma</h4>
                        </label>
                    </div>
                    <div class="col-md-4 text-center d-flex justify-content-center align-items-center">
                        <label>
                            <input type="radio" name="font-radio" value="font-3r" id="font3">
                            <h4 id="font-3">Firma</h4>
                        </label>
                    </div>
                    <div class="col-md-4 text-center d-flex justify-content-center align-items-center">
                        <label>
                            <input type="radio" name="font-radio" value="font-4r" id="font4">
                            <h4 id="font-4">Firma</h4>
                        </label>
                    </div>
                    <div class="col-md-4 text-center d-flex justify-content-center align-items-center">
                        <label>
                            <input type="radio" name="font-radio" value="font-5r" id="font5">
                            <h4 id="font-5">Firma</h4>
                        </label>
                    </div>
                    <div class="col-md-4 text-center d-flex justify-content-center align-items-center">
                        <label>
                            <input type="radio" name="font-radio" value="font-6r" id="font6">
                            <h4 id="font-6">Firma</h4>
                        </label>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-center">
                    <button type="button" class="btn btn-cancelar" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function showSignature() {
    var signature = $(".firmaAsociado").text();
    $("#signatureShow textarea").text(signature);
}
showSignature();
</script>

<script>
function showSignatureT() {
    var signature = $("#signatureA").val();
    $("#signatureShowA h1").text(signature);
}
</script>
<script type="text/javascript">
$(document).ready(function() {
    $("#font-inputA").val('font-6r');
    $("input[name=font-radio]").click(function() {
        $("#signatureShowA h1").attr('id', $(this).val());
        $("#font-inputA").val($(this).val());
    });
});
</script>

<script>
    function confirmSubmit(event) {
        const submitValue = event.submitter.value;
    
        let message = '';
    
        if (submitValue === "1") {
            message = "¿Estás seguro de que deseas APROBAR esta solicitud ?";
        } else if (submitValue === "2") {
            message = "¿Estás seguro de que deseas RECAHAZAR esta solicitud ?";
        }
    
        return confirm(message);
    }
</script>

<script>

function vermas() {
    
    var ahorrostipo_id = $("#ahorros_tipo").val();
    console.log(ahorrostipo_id);
    $.post("/oficina/ahorros/vermas", {
        "ahorrostipo_id": ahorrostipo_id
    }, function(res) {
        if (res.mas) {
            $('#texto_tipo').html('<div class="alert alert-info mt-2"><strong  style="text-transform: uppercase;">Caracteristicas de '+res.tipo+'</strong> '+res.mas+'</div>');
        } else {
            $('#texto_tipo').html('');
        }
    });

}

</script>