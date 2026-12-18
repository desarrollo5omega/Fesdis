<style>
    .toggle.btn {
        width: 50% !important;
    }
</style>

<h1 class="titulo-principal py-2"><i class="fas fa-file-invoice-dollar"></i> <?php echo $this->titlesection; ?></h1>

<div class="container-fluid">
    <form action="<?= $this->routeform ?>?debug=1" method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="content-dashboard">
            <div class="row px-3">

                <div class="title-auxilio p-2 text-center mb-4 mt-2" style="text-transform: uppercase;">
                    <div class="col-md-12">
                        <label class="form-check-label">
                            Descripción del Evento
                        </label>
                    </div>
                </div>

                <div class="col-2 mb-3">
                    <label for="eventos_nombre" class="form-label">Nombre del Evento</label>
                    <div class="input-group">
                        <input type="text" class="form-control" name="eventos_nombre" id="eventos_nombre" value="<?= $this->content->eventos_nombre; ?>" required oninvalid="invalidInput(this);">
                    </div>
                    <div class="help-block with-errors"></div>
                </div>
                
                <div class="col-2 mb-3">
                    <label for="eventos_descripcion" class="form-label">Descripción del Evento</label>
                    <textarea class="form-control" rows="1" name="eventos_descripcion" id="eventos_descripcion"><?= $this->content->eventos_descripcion; ?></textarea>
                    <div class="help-block with-errors"></div>
                </div>

                <div class="col-2 mb-3">
                    <label for="eventos_precio" class="form-label">Precio</label>
                    <div class="input-group">
                        <input type="text" class="form-control" id="eventos_precio" name="eventos_precio"
                            onkeyup="puntitos(this);" required oninvalid="invalidInput(this);" value="<?php echo $this->content->eventos_precio ?>">
                    </div>
                    <div class="help-block with-errors"></div>
                </div>

                <div class="col-2 mb-3">
                    <label for="eventos_invitados" class="form-label">Acompañantes</label>
                    <div class="input-group">
                        <select class="form-select" name="eventos_invitados" id="eventos_invitados" required oninvalid="invalidInput(this);">
                            <option value="">Seleccione</option>
                            <option value="SI" <?php if( $this->content->eventos_invitados == "SI" ) { echo "selected"; } ?>>SI</option>
                            <option value="NO" <?php if( $this->content->eventos_invitados == "NO" ) { echo "selected"; } ?>>NO</option>
                        </select>
                    </div>
                    <div class="help-block with-errors"></div>
                </div>

                <div class="col-2 mb-3 d-none div_acompanante">
                    <label for="eventos_limite" class="form-label">Limite de Acompañantes</label>
                    <div class="input-group">
                        <input type="number" class="form-control" name="eventos_limite" id="eventos_limite" value="<?= $this->content->eventos_limite; ?>" oninvalid="invalidInput(this);">
                    </div>
                    <div class="help-block with-errors"></div>
                </div>

                <div class="title-auxilio p-2 text-center mb-4 mt-4 d-none div_acompanante" style="text-transform: uppercase;">
                    <div class="col-md-12">
                        <label class="form-check-label">
                            Informacion de los invitados (Seleccione los campos los cuales el Asociado debera de diligenciar)
                        </label>
                    </div>
                </div>
                
                <div class="row d-none div_acompanante">
                    <div class="col-2 mb-3">
                        <label class="form-label" for="eventos_invitados_nombre">Nombres Completos</label><br>
                        <input type="checkbox" name="eventos_invitados_nombre" id="eventos_invitados_nombre" value="1" class="form-control switch-form " <?php if ($this->content->eventos_invitados_nombre == 1) { echo "checked";} ?>>
                        <div class="help-block with-errors"></div>
                    </div>
                    <div class="col-2 mb-3">
                        <label class="form-label" for="eventos_invitados_documento">No. Documento</label><br>
                        <input type="checkbox" name="eventos_invitados_documento" id="eventos_invitados_documento" value="1" class="form-control switch-form " <?php if ($this->content->eventos_invitados_documento == 1) { echo "checked";} ?>>
                        <div class="help-block with-errors"></div>
                    </div>
                    <div class="col-2 mb-3">
                        <label class="form-label" for="eventos_invitados_correo">Correo</label><br>
                        <input type="checkbox" name="eventos_invitados_correo" id="eventos_invitados_correo" value="1" class="form-control switch-form " <?php if ($this->content->eventos_invitados_correo == 1) { echo "checked";} ?>>
                        <div class="help-block with-errors"></div>
                    </div>
                    <div class="col-2 mb-3">
                        <label class="form-label" for="eventos_invitados_telefono">Teléfono</label><br>
                        <input type="checkbox" name="eventos_invitados_telefono" id="eventos_invitados_telefono" value="1" class="form-control switch-form " <?php if ($this->content->eventos_invitados_telefono == 1) { echo "checked";} ?>>
                        <div class="help-block with-errors"></div>
                    </div>
                    <div class="col-2 mb-3">
                        <label class="form-label" for="eventos_invitados_edad">Edad</label><br>
                        <input type="checkbox" name="eventos_invitados_edad" id="eventos_invitados_edad" value="1" class="form-control switch-form " <?php if ($this->content->eventos_invitados_edad == 1) { echo "checked";} ?>>
                        <div class="help-block with-errors"></div>
                    </div>
                    <div class="col-2 mb-3">
                        <label class="form-label" for="eventos_invitados_parentesco">Parentesco</label><br>
                        <input type="checkbox" name="eventos_invitados_parentesco" id="eventos_invitados_parentesco" value="1" class="form-control switch-form " <?php if ($this->content->eventos_invitados_parentesco == 1) { echo "checked";} ?>>
                        <div class="help-block with-errors"></div>
                    </div>
                    <div class="col-2 mb-3">
                        <label class="form-label" for="eventos_invitados_adjunto">Adjunto</label><br>
                        <input type="checkbox" name="eventos_invitados_adjunto" id="eventos_invitados_adjunto" value="1" class="form-control switch-form " <?php if ($this->content->eventos_invitados_adjunto == 1) { echo "checked";} ?>>
                        <div class="help-block with-errors"></div>
                    </div>
                </div>

                <div class="title-auxilio p-2 text-center mb-4 mt-4" style="text-transform: uppercase;">
                    <div class="col-md-12">
                        <label class="form-check-label">
                            Fechas del Evento
                        </label>
                    </div>
                </div>

                <div class="col-3 mb-3">
                    <label for="eventos_inicio" class="form-label">Fecha Inicio Registro</label>
                    <div class="input-group">
                        <input type="date" class="form-control" name="eventos_inicio" id="eventos_inicio" value="<?= $this->content->eventos_inicio; ?>" required oninvalid="invalidInput(this);">
                    </div>
                    <div class="help-block with-errors"></div>
                </div>

                <div class="col-3 mb-3">
                    <label for="eventos_final" class="form-label">Fecha Final Registro</label>
                    <div class="input-group">
                        <input type="date" class="form-control" name="eventos_final" id="eventos_final" value="<?= $this->content->eventos_final; ?>" required oninvalid="invalidInput(this);">
                    </div>
                    <div class="help-block with-errors"></div>
                </div>

                <div class="col-3 mb-3">
                    <label for="eventos_arranca" class="form-label">Fecha Inico del Evento</label>
                    <div class="input-group">
                        <input type="datetime-local" class="form-control" name="eventos_arranca" id="eventos_arranca" value="<?= $this->content->eventos_arranca; ?>" required oninvalid="invalidInput(this);">
                    </div>
                    <div class="help-block with-errors"></div>
                </div>

                <div class="col-3 mb-3">
                    <label for="eventos_termina" class="form-label">Fecha Final del Evento</label>
                    <div class="input-group">
                        <input type="datetime-local" class="form-control" name="eventos_termina" id="eventos_termina" value="<?= $this->content->eventos_termina; ?>" required oninvalid="invalidInput(this);">
                    </div>
                    <div class="help-block with-errors"></div>
                </div>

                <div class="col-12">
                    <div class="title-auxilio p-2 text-center mb-4 mt-4" style="text-transform: uppercase;">
                        <label class="form-check-label">
                            Autorizaciones y tratamiento de datos
                        </label>
                    </div>
                </div>

                <div class="col-12 mb-3">
                    <label for="eventos_autorizaciones" class="form-label">Autorizaciones y tratamiento de datos</label>
                    <textarea name="eventos_autorizaciones" id="eventos_autorizaciones" class="form-control tinyeditor"
                        rows="10"><?= $this->content->eventos_autorizaciones; ?></textarea>
                    <div class="help-block with-errors"></div>
                </div>

                <div class="col-6">
                    <div class="title-auxilio p-2 text-center mb-4 mt-3" style="text-transform: uppercase;">
                        <label class="form-check-label">
                            Adjuntos del Evento
                        </label>
                    </div>
                </div>

                <div class="col-6">
                    <div class="title-auxilio p-2 text-center mb-4 mt-3" style="text-transform: uppercase;">
                        <label class="form-check-label">
                            Imagen referente al Evento
                        </label>
                    </div>
                </div>


                <div class="col-6 mb-4">
                    <div class="row">
                        <div class="col-6">
                            <label for="eventos_doc" class="form-label">Adjuntar Documento</label>
                            <div class="input-group">
                                <input type="file" name="eventos_doc" id="eventos_doc" class="form-control file-document" accept=".pdf, .xlsx, .xls, .doc, .docx">
                            </div>
                        </div>
                        <div class="col-6">
                            <?php if ($this->content->eventos_doc) { ?>
                                <label class="form-label">Adjunto del Evento</label>
                                <iframe src="/files/<?= $this->content->eventos_doc ?>"></iframe>
                            <?php } ?>
                        </div>
                    </div>
                    <div class="help-block with-errors"></div>
                </div>
                <div class="col-6 mb-4">
                    <div class="row">
                        <div class="col-6">
                            <label for="eventos_img" class="form-label">Adjuntar Imagen</label>
                            <div class="input-group">
                                <input type="file" name="eventos_img" id="eventos_img" class="form-control file-image" accept=".jpg, .jpeg, .gif, .png">
                            </div>
                        </div>
                        <div class="col-6">
                            <?php if ($this->content->eventos_img) { ?>
                                <label class="form-label">Imagen del Evento</label>
                                <img src="/files/<?= $this->content->eventos_img ?>">
                            <?php } ?>
                        </div>
                    </div>
                    <div class="help-block with-errors"></div>
                </div>

            </div>
        </div>
        <input type="hidden" value="<?= $this->csrf ?>" name="csrf">
        <input type="hidden" value="<?= $this->csrf_section ?>" name="csrf_section">
        <input type="hidden" value="<?= $_GET["id"]; ?>" name="id">
        <div class="botones-acciones text-center mt-5 mb-5">
            <button class="btn btn-guardar" type="submit" value="1" name="submit">Guardar</button>
            <a href="<?php echo $this->route; ?>" class="btn btn-cancelar">Cancelar</a>
        </div>
    </form>
</div>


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

<script>
    $(document).ready(function() {
        $('#eventos_invitados').on('change', function() {
            invitados();
        });
    });
    
    function invitados() {
        const selectedValue = $("#eventos_invitados").val();
        const limiteAcompananteField = $('#limite_acompanante');
        const limiteAcompananteInput = $('#eventos_limite');
        const divLimiteAcompanante = $('.div_acompanante');

        if (selectedValue === 'SI') {
            divLimiteAcompanante.removeClass("d-none"); // Muestra el campo
            limiteAcompananteInput.prop('required', true); // Lo hace requerido
        } else {
            divLimiteAcompanante.addClass("d-none"); // Oculta el campo
            limiteAcompananteInput.prop('required', false); // No es requerido
            limiteAcompananteInput.val(''); // Limpia el valor del campo
        }
    }

    invitados();
</script>