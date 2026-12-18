<h1 class="titulo-principal py-2"><?php echo $this->titlesection; ?></h1>

        <form action="/oficina/certificados/validar" method="post" class="form-custom">
            <div class="row p-0 mx-0">
                <div class="col-12">
                    <div class="card  cuadro-validar">
                        <div class="card-header d-flex align-items-center cuadro-validar-text">
                            <i class="fas fa-certificate me-2"></i>
                            <span>Certificados</span>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6 mb-3 mx-auto">
                                    <label for="pqr_documento" style="color: white">Selecciona el certificado que necesitas</label>
                                    <div class="input-group">
                                        <select required class="input mb-2 form-select" name="certificado" id="certificado">
                                            <option value=""></option>
                                            <option value="1">Certificado de afiliación</option>
                                            <option value="2">Certificado de ahorros</option>
                                            <option value="3">Certificado de cartera</option>
                                        </select>
                                    </div>
                                    <div class="help-block with-errors"></div>
                                </div>
                                <input type="hidden" name="asociado" value="<?php echo $_SESSION['kt_oficina_login_name']; ?>">
                                <div class="botones-acciones text-center mb-0 mt-2">
                                    <button class="btn btn-guardar" type="submit" >Enviar</button>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <?php if ($this->error_data) { ?>
                                <div class="alert alert-danger w-50  m-auto text-center" role="alert">
                                    <?php echo $this->error_data; ?>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </form>
