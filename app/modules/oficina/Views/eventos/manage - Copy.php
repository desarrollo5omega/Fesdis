        <form class="form-custom" enctype="multipart/form-data" method="post" action="/oficina/eventos/insert" data-bs-toggle="validator">
            <div class="row mx-0 p-0">
                <div class="col-12">
                    <div class="img-container mb-5" style="position: relative; width: 100%;">
                        <?php
                            if (!$this->content->eventos_img) {
                                $img = 'avatar.jpg';  // Imagen por defecto
                            } else {
                                $img = $this->content->eventos_img;  // Imagen proporcionada
                            }
                        ?>
                        <img src="/files/<?= $img ?>" style="width: 100%; display: block;">

                        <!-- Cuadro de valor en esquina inferior derecha -->
                        <div class="suponer-img-eventos">
                            <span class="me-2 grisTitle">Valor a Cancelar:</span>
                            <div class="grisTitle" id="txttotal" style="font-weight: bold;">$ <?= $this->content->eventos_precio; ?></div>
                            <input type="hidden" id="input_total" name="eventos_registro_precio_total" value="<?= $this->content->eventos_precio; ?>">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-6 col-12 mb-3">
                            <label for="clasificados_documento" class="form-label">Documento</label>
                            <div class="input-group">
                                <input readonly type="text" value="<?= $this->buscar->user_user; ?>"  id="user_cedula" class="form-control"  required >
                            </div>
                            <div class="help-block with-errors"></div>
                            <input type="hidden" name="eventos_registro_documento" value="<?= $this->buscar->user_user; ?>">
                        </div>
                        <div class="col-lg-6 col-12 mb-3">
                            <label for="user_cedula" class="form-label">Nombre Asociado</label>
                            <div class="input-group">
                                <input readonly type="text" value="<?php echo $this->buscar->user_names . " " . $this->buscar->user_lastnames; ?>" id="user_cedula" name="inscripcionboleteria_nombre" class="form-control"  required >
                            </div>
                            <div class="help-block with-errors"></div>
                            <input type="hidden" name="eventos_registro_nombre" value="<?php echo $this->buscar->user_names . " " . $this->buscar->user_lastnames; ?>">
                        </div>
                        <div class="col-lg-6 col-12 mb-3">
                            <label for="user_email"  class="form-label">Correo</label>
                            <div class="input-group">
                                <input type="email" value="<?= $this->buscar->user_email; ?>" name="eventos_registro_correo" id="user_email" class="form-control"  required >
                            </div>
                            <div class="help-block with-errors"></div>
                        </div>
                        <div class="col-lg-6 col-12 mb-3">
                            <label for="clasificados_telefono"  class="form-label">Celular</label>
                            <div class="input-group">
                                <input type="text" value="<?= $this->buscar->user_celular; ?>" name="eventos_registro_celular" id="clasificados_telefono" class="form-control" required>
                            </div>
                            <div class="help-block with-errors"></div>
                        </div>
                
                        
                        <div class="col-md-12 text-center my-4">
                            <span class="subtitle">
                                Descripción del Evento
                            </span>
                        </div>
                
                        <div class="col-lg-6 col-12 mb-3">
                            <label for="eventos_arranca"  class="form-label">Fecha Inicio del Registro</label>
                            <div class="input-group">
                                <input disabled type="text" value="<?= $this->content->eventos_inicio; ?>" name="eventos_arranca" id="eventos_arranca" class="form-control" required>
                            </div>
                            <div class="help-block with-errors"></div>
                        </div>        
                        <div class="col-lg-6 col-12 mb-3">
                            <label for="eventos_termina"  class="form-label">Fecha Limite del Registro</label>
                            <div class="input-group">
                                <input disabled type="text" value="<?= $this->content->eventos_final; ?>" name="eventos_termina" id="eventos_termina" class="form-control" required>
                            </div>
                            <div class="help-block with-errors"></div>
                        </div>

                        <div class="col-lg-6 col-12 mb-3">
                            <label for="eventos_nombre"  class="form-label">Nombre del Evento</label>
                            <div class="input-group">
                                <input type="text" disabled value="<?= $this->content->eventos_nombre; ?>" name="eventos_nombre" id="eventos_nombre" class="form-control" required>
                            </div>
                            <div class="help-block with-errors"></div>
                        </div>
                        <div class="col-lg-6 col-12 mb-3">
                            <label for="eventos_descripcion"  class="form-label">Descripción del Evento</label>
                            <div class="input-group">
                                <input type="text" disabled value="<?= $this->content->eventos_descripcion; ?>" name="eventos_descripcion" id="eventos_descripcion" class="form-control" required>
                            </div>
                            <div class="help-block with-errors"></div>
                        </div>

                        <div class="col-lg-6 col-12 mb-3">
                            <label for="eventos_registro_precio"  class="form-label">Precio del Evento</label>
                            <div class="input-group">
                                <input type="text" readonly value="<?= $this->content->eventos_precio; ?>" name="eventos_registro_precio" id="eventos_registro_precio" class="form-control" required>
                            </div>
                            <div class="help-block with-errors"></div>
                        </div>
                    </div>
                </div>

                <?php if ($this->content->eventos_invitados == "SI") { ?>       
                <div class="col-md-12 text-center my-4">
                    <span class="subtitle">
                        Espacio para agregar invitados (<?= $this->content->eventos_limite ?>)
                    </span>
                </div>

                <div class="col-12">
                    <label for="eventos_precio"  class="form-label">Este Evento permite acompañantes, si desea registrelos aquí: </label>
                    <?php 
                        $name = $this->content->eventos_invitados_nombre;
                        $docu = $this->content->eventos_invitados_documento;
                        $corr = $this->content->eventos_invitados_correo;
                        $tele = $this->content->eventos_invitados_telefono;
                        $edad = $this->content->eventos_invitados_edad;
                        $pare = $this->content->eventos_invitados_parentesco;
                        $adju = $this->content->eventos_invitados_adjunto;
                        $limi = $this->content->eventos_limite;
                    ?>
                    <table class="table table-striped table-hover table-administrator table-responsive-custom">
                        <thead>
                            <tr>
                                <td class="<?php if($name==0) { echo "d-none"; } ?>">Nombre</td>
                                <td class="<?php if($docu==0) { echo "d-none"; } ?>">No. Documento</td>
                                <td class="<?php if($corr==0) { echo "d-none"; } ?>">Correo</td>
                                <td class="<?php if($tele==0) { echo "d-none"; } ?>">Teléfono</td>
                                <td class="<?php if($edad==0) { echo "d-none"; } ?>">Edad</td>
                                <td class="<?php if($pare==0) { echo "d-none"; } ?>">Parentesco</td>
                                <td class="<?php if($adju==0) { echo "d-none"; } ?>">Adjunto</td>
                                <td>
                                    <button id="add-row" class="btn btn-primary btn-sm btn-mas-custom btn-add-row" type="button">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </td>
                            </tr>
                        </thead>
                        <tbody id="table-body">
                            <tr>
                                <td class="<?php if($name==0) { echo "d-none"; } ?>">
                                    <label class="input-group">
                                        
                                        <input type="text" name="invitados_nombre[]" class="form-control" placeholder="Nombre">
                                    </label>
                                </td>
                                <td class="<?php if($docu==0) { echo "d-none"; } ?>">
                                    <label class="input-group">
                                        
                                        <input type="tel" name="invitados_documento[]" class="form-control" placeholder="No. Documento">
                                    </label>
                                </td>
                                <td class="<?php if($corr==0) { echo "d-none"; } ?>">
                                    <label class="input-group">
                                        
                                        <input type="email" name="invitados_correo[]" class="form-control" placeholder="Correo">
                                    </label>
                                </td>
                                <td class="<?php if($tele==0) { echo "d-none"; } ?>">
                                    <label class="input-group">
                                        
                                        <input type="tel" name="invitados_telefono[]" class="form-control" placeholder="Teléfono">
                                    </label>
                                </td>
                                <td class="<?php if($edad==0) { echo "d-none"; } ?>">
                                    <label class="input-group">
                                        
                                        <input type="number" name="invitados_edad[]" class="form-control" placeholder="Edad">
                                    </label>
                                </td>
                                <td class="<?php if($pare==0) { echo "d-none"; } ?>">
                                    <label class="input-group">
                                        
                                        <input type="text" name="invitados_parentesco[]" class="form-control" placeholder="Parentesco">
                                    </label>
                                </td>
                                <td class="<?php if($adju==0) { echo "d-none"; } ?>">
                                    <label class="input-group">
                                        
                                        <input type="file" name="invitados_adjunto[]" class="form-control" placeholder="Adjunto">
                                    </label>
                                </td>
                                <td class="d-flex">
                                    <button class="btn btn-danger btn-sm btn-delete"><i class="fas fa-minus"></i></button>
                                    <button id="add-row" class="btn btn-primary btn-sm btn-mas-custom-res ms-2 btn-add-row" type="button" style="display: none;">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <?php } ?> 
                

                <input type="hidden" name="eventos_registro_user" value="<?= $this->buscar->user_id ?>">
                <input type="hidden" name="eventos_registro_evento" value="<?= $_GET["id"] ?>">
                <input type="hidden" value="<?= $this->csrf ?>" name="csrf">
                <input type="hidden" value="<?= $this->csrf_section ?>" name="csrf_section">

                <div class="col-md-12 text-center my-4">
                    <span class="subtitle">
                        <input class="form-check-input" type="checkbox" id="bol-radio" required>
                        <label class="form-check-label">
                            Aceptación de protección de datos y autorizaciones de descuento.
                        </label>
                    </span>
                </div>

                <div class="col-12">
                    <?= $this->content->eventos_autorizaciones ?>
                </div>

                <div class="botones-acciones text-center my-5">
                    <button class="btn btn-guardar btn-boleteria" type="submit">Registrar</button>
                </div>
            </div>
        </form>


<script>
    $(document).ready(function() {
        var maxRows = <?php echo $limi; ?>; // Límite máximo de filas permitidas
        var rowCount = 1; // Contador de filas actuales
        $('.btn-add-row').on('click', function() {

            // Verificar si se ha alcanzado el límite de filas
            if (rowCount >= maxRows) {
                alert('No puedes agregar más de ' + maxRows + ' invitados.');
                return;
            }

            var nameVisible = "<?php echo $name; ?>" == "1" ? "" : "d-none";
            var docuVisible = "<?php echo $docu; ?>" == "1" ? "" : "d-none";
            var corrVisible = "<?php echo $corr; ?>" == "1" ? "" : "d-none";
            var teleVisible = "<?php echo $tele; ?>" == "1" ? "" : "d-none";
            var edadVisible = "<?php echo $edad; ?>" == "1" ? "" : "d-none";
            var pareVisible = "<?php echo $pare; ?>" == "1" ? "" : "d-none";
            var adjuVisible = "<?php echo $adju; ?>" == "1" ? "" : "d-none";

            var newRow = `
                <tr>
                    <td class="` + nameVisible + `">
                        <label class="input-group">
                            
                            <input type="text" name="invitados_nombre[]" class="form-control" placeholder="Nombre">
                        </label>
                    </td>
                    <td class="` + docuVisible + `">
                        <label class="input-group">
                            
                            <input type="tel" name="invitados_documento[]" class="form-control" placeholder="No. Documento">
                        </label>
                    </td>
                    <td class="` + corrVisible + `">
                        <label class="input-group">
                            
                            <input type="email" name="invitados_correo[]" class="form-control" placeholder="Correo">
                        </label>
                    </td>
                    <td class="` + teleVisible + `">
                        <label class="input-group">
                            
                            <input type="tel" name="invitados_telefono[]" class="form-control" placeholder="Teléfono">
                        </label>
                    </td>
                    <td class="` + edadVisible + `">
                        <label class="input-group">
                            
                            <input type="number" name="invitados_edad[]" class="form-control" placeholder="Edad">
                        </label>
                    </td>
                    <td class="` + pareVisible + `">
                        <label class="input-group">
                            
                            <input type="text" name="invitados_parentesco[]" class="form-control" placeholder="Parentesco">
                        </label>
                    </td>
                    <td class="` + adjuVisible + `">
                        <label class="input-group">
                            
                            <input type="file" name="invitados_adjunto[]" class="form-control" placeholder="Adjunto">
                        </label>
                    </td>
                    <td>
                        <button class="btn btn-danger btn-sm btn-delete"><i class="fas fa-minus"></i></button>
                    </td>
                </tr>
            `;

            $('#table-body').append(newRow);
            rowCount++; // Aumentar el contador de filas
        });

        // Función para eliminar una fila
        $('#table-body').on('click', '.btn-delete', function() {
            $(this).closest('tr').remove();
            rowCount--; // Disminuir el contador de filas
        });
    });
</script>



