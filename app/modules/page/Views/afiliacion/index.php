<div class="afiliaciones afiliaciones_bck">
  <div class="general-container login-container">
    
      <div class="row col-12">
        <div class="col-sm-12 col-md-12 col-lg-7 order-2 order-lg-1">
        </div>
        <div class="col-sm-12 col-md-12 col-lg-5 order-1 order-lg-2">
          <div class="row">
            <div class="col-12">
              <div class="d-flex">
                <img src="/skins/page/images/corte2/welcome2.png" alt="" class="step-number">
              </div>
            </div>
            <div class="col-12">
                <div class="row mt-5 lista-btns d-flex justify-content-center align-items-center">
                  <div class="col-auto text-center">
                    <a href="/page/afiliacion/step1?type=1" class="custom-btn-home">
                      <span class="add-button-home lf-part">Vinculación 1º Vez</span>
                      <span class="rg-part"><i class="fas fa-address-card"></i></span>
                    </a>
                  </div>
                  <div class="col-auto text-center">
                    <div class="custom-btn-home">
                      <span class="add-button-home lf-part" data-bs-toggle="modal" data-bs-target="#envio">Reingreso</span>
                      <span class="rg-part"><i class="fas fa-undo"></i></span>
                    </div>
                  </div>
                </div>

                <!-- Modal -->
                <div class="modal fade" id="envio" tabindex="-1" role="dialog" aria-labelledby="ventanaLabel" data-backdrop="static"
     data-keyboard="false" aria-hidden="true">
                  <div class="modal-dialog" role="document">
                    <div class="modal-content">
                      <div class="modal-header title-modal-important model-header-reingreso">
                        <label class="modal-title text-center w-100">
                          REINGRESO
                        </label>
                        <button type="button" class="close btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>

                      <div class="modal-body">
                        <div class="row interno-body-modal modal-body-reingreso">
                          <span>Ingresa los datos correspondientes</span>

                          <div class="my-3 row ps-1">
                            <div class="col-md-6 col-lg-6">
                              <label for="tipo_identificacion">Tipo de identificación</label>
                              <select class="form-select" id="tipo_identificacion" name="tipo_identificacion" required
                                      oninvalid="invalidInput(this);" >
                                <option value="" selected>Seleccione</option>
                                <option value="CC" <?php if($this->af->tipo_identificacion == 'CC'){ echo 'selected'; } ?>>CC</option>
                                <option value="CE" <?php if($this->af->tipo_identificacion == 'CE'){ echo 'selected'; } ?>>CE</option>
                              </select>
                            </div>
                            <div class="col-md-6 col-lg-6">
                              <label for="documento">Documento</label>
                              <input type="number" pattern="[0-9]" class="form-control" id="documento" name="documento"
                                    onkeyup="valerrores();"
                                    required oninvalid="invalidInput(this);" value="<?php echo $this->af->documento ?>">
                            </div>
                            
                            <div class="col-lg-12 align-self-end text-right my-3">
                              <button type="button" value="submit" class="btn btn-firma-modal" onclick="validarRegistro()">
                                Siguiente &nbsp;<i class="fa fa-angle-right" aria-hidden="true"></i><i class="fa fa-angle-right" aria-hidden="true"></i>
                              </button>
                            </div>

                          </div>

                          <div class="alert alert-danger d-none" role="alert" id="alertaRegistro">
                            No se encuentra una afiliación con este numero y tipo de Documento
                          </div>

                        </div>
                        
                      </div>

                    </div>
                  </div>
                </div>
              
            </div>
          </div>
        </div>
      </div>
    
  </div>
</div>