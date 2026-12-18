<h1 class="titulo-principal py-2"><i class="fas fa-file-invoice-dollar"></i> <?php echo $this->titlesection; ?></h1>

<div class="container-fluid">
    <div class="content-dashboard">

        <div class="row px-3">

            <div class="col-lg-4 col-12 mb-2">
                <label for="sol_fecha" class="form-label">Fecha</label>
                <div class="input-group">
                    <input type="date" name="sol_fecha" class="form-control" value="<?= $this->content->sol_fecha ?>" disabled>
                </div>
                <div class="help-block with-errors"></div>
            </div>

            <div class="col-md-12 mt-4">
                <label class="form-label d-block mb-2">Señores</label>
                <label class="form-label d-block mb-2">FONDO DE EMPLEADOS DE LA SECRETARÍA DISTRITAL DE INTEGRACIÓN SOCIAL - FESDIS</label>
            </div>
            <div class="col-lg-4 col-12 mb-3">
                <label for="sol_ciudad" class="form-label">Ciudad</label>
                <div class="input-group">
                    <select name="sol_ciudad" id="sol_ciudad" class="form-select" disabled>
                        <option value="">Seleccione una opción</option>
                        <option value="11001">BOGOTÁ (Bogotá D.C)</option>
                        <?php foreach ($this->ciudades as $ciudad): ?>
                        <option value="<?php echo $ciudad->CityId; ?>" <?php if ($ciudad->CityId == $this->content->sol_ciudad) { echo "selected"; } ?>>
                            <?php echo  utf8_encode($ciudad->Municipio)." (".utf8_encode($ciudad->Departamento).")"; ?>
                        </option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="help-block with-errors"></div>
            </div>
            

            <div class="text-center my-4">
                <span class="subtitle">REF: RETIRO DEFINITIVO DEL FONDO DE EMPLEADOS - FESDIS</span>
            </div>

            <div class="col-md-12 mb-2">
                <label class="form-label d-block mb-2">Por medio del presente solicito de manera voluntaria el retiro definitivo del Fondo de Empleados de la Secretaría Distrital de Integración Social - FESDIS</label>
            </div>

            <div class="col-lg-12 col-12 mb-3">
                <label for="sol_motivo" class="form-label">Motivo</label>
                <div class="input-group">
                    <select name="sol_motivo" id="sol_motivo" class="form-select" disabled>
                        <option value="">Seleccione una opción</option>
                        <option <?php if ($this->content->sol_motivo == "Voluntario") { echo "selected"; } ?> value="Voluntario">Voluntario</option>
                        <option <?php if ($this->content->sol_motivo == "Personal") { echo "selected"; } ?> value="Personal">Personal</option>
                        <option <?php if ($this->content->sol_motivo == "Endeudamiento") { echo "selected"; } ?> value="Endeudamiento">Endeudamiento</option>
                        <option <?php if ($this->content->sol_motivo == "Mora obligaciones") { echo "selected"; } ?> value="Mora obligaciones">Mora obligaciones</option>
                        <option <?php if ($this->content->sol_motivo == "Retiro SDIS") { echo "selected"; } ?> value="Retiro SDIS">Retiro SDIS</option>
                        <option <?php if ($this->content->sol_motivo == "Adquisición vivienda") { echo "selected"; } ?> value="Adquisición vivienda">Adquisición vivienda</option>
                    </select>
                </div>
                <div class="help-block with-errors"></div>
            </div>

            <div class="col-lg-12 col-12 mb-3">
                <label for="sol_descripcion" class="form-label">Describe en forma breve tu motivo</label>
                <div class="input-group">
                    <textarea name="sol_descripcion" id="sol_descripcion" class="form-control" rows="3" disabled><?= $this->content->sol_descripcion ?></textarea>
                </div>
                <div class="help-block with-errors"></div>
            </div>
            
            <div class="col-md-12 my-4">
                <label class="form-label d-block mb-2">Atentamente,</label>
            </div>

            <div class="col-lg-3 col-12 mb-3">
                <label for="sol_nombre" class="form-label">Nombre Completo</label>
                <div class="input-group">
                    <input type="text" name="sol_nombre" class="form-control" value="<?= $this->content->sol_nombre ?>" disabled>
                </div>
                <div class="help-block with-errors"></div>
            </div>

            <div class="col-lg-3 col-12 mb-3">
                <label for="sol_doc" class="form-label">No. de Documento</label>
                <div class="input-group">
                    <input type="text" name="sol_doc" class="form-control" value="<?= $this->content->sol_doc ?>" disabled>
                </div>
                <div class="help-block with-errors"></div>
            </div>

            <div class="col-lg-3 col-12 mb-3">
                <label for="sol_correo" class="form-label">Correo</label>
                <div class="input-group">
                    <input type="text" name="sol_correo" class="form-control" value="<?= $this->content->sol_correo ?>" disabled>
                </div>
                <div class="help-block with-errors"></div>
            </div>

            <div class="col-lg-3 col-12 mb-3">
                <label for="sol_celular" class="form-label">Celular</label>
                <div class="input-group">
                    <input type="text" name="sol_celular" class="form-control" value="<?= $this->content->sol_celular ?>" disabled>
                </div>
                <div class="help-block with-errors"></div>
            </div>

            <div class="col-lg-3 col-12 mb-3">
                <label for="sol_dependencia" class="form-label">Dependencia</label>
                <div class="input-group">
                    <input type="text" name="sol_dependencia" class="form-control" value="<?= $this->content->sol_dependencia ?>" disabled>
                </div>
                <div class="help-block with-errors"></div>
            </div>

            <div class="col-lg-3 col-12 mb-3">
                <label for="sol_banco" class="form-label">Banco</label>
                <div class="input-group">
                    <input type="text" name="sol_banco" class="form-control" value="<?= $this->content->sol_banco ?>" disabled>
                </div>
            </div>

            <div class="col-lg-3 col-12 mb-3">
                <label for="sol_nocuenta" class="form-label">No. de cuenta</label>
                <div class="input-group">
                    <input type="text" name="sol_nocuenta" class="form-control" value="<?= $this->content->sol_nocuenta ?>" disabled>
                </div>
                <div class="help-block with-errors"></div>
            </div>

            <div class="col-lg-3 col-12 mb-3">
                <label for="sol_tipocuenta" class="form-label">Tipo de cuenta</label>
                <div class="input-group">
                    <select name="sol_tipocuenta" id="sol_tipocuenta" class="form-select" disabled>
                        <option value="">Seleccione una opción</option>
                        <option <?php if ($this->content->sol_tipocuenta == "Ahorros") { echo "selected"; } ?> value="Ahorros">Ahorros</option>
                        <option <?php if ($this->content->sol_tipocuenta == "Corriente") { echo "selected"; } ?> value="Corriente">Corriente</option>
                    </select>
                </div>
                <div class="help-block with-errors"></div>
            </div>
            <div class="col-lg-5"></div>
			<div class="col-md-6 mb-3 align-self-end d-none">
                <div id="signatureShow" class="d-flex align-items-baseline">
                    <span class="mr-3 font-weight-bold">Firma: </span>
                    <h1  class="firmaAsociado"><?php echo $this->content->sol_firma?></h1>
                </div>
            </div>
			<div class="col-7">
                <label class="form-label">Firma del Solicitante</label>
                <div id="signatureShow" class="d-flex align-items-baseline">
                    <textarea id="<?= $this->content->firma ?>" disabled class="form-control fondoCampos areaSignature" style="height: 100px;"></textarea>
                    <input type="hidden" name="font-input" id="font-input">
                </div>
            </div>

            <div class="botones-acciones text-center mt-5 mb-0">
                <a href="/administracion/solretiro/generar?id=<?= $this->content->sol_id ?>" class="btn btn-guardar">Exportar</a>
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