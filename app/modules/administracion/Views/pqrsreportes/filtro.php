<?php
function formato_pesos($x){
    return number_format($x);
}
?>


<div class="col-6 mb-3">
  <label for="tipo_nombre" class="form-label">Rango de fechas</label>
  <div class="d-flex">
    <label class="input-group me-2">
      <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
      <input type="date" name="fecha1" id="fecha1" value="<?php echo $_GET['fecha1']; ?>" class="form-control">
    </label>
    <label class="input-group ms-2">
      <span class="input-group-text input-icono" ><i class="fas fa-pencil-alt"></i></span>
      <input type="date" name="fecha2" id="fecha2" value="<?php echo $_GET['fecha2']; ?>" class="form-control">
    </label>
  </div>
</div>
<div class="col-2 mb-3">
  <label class="form-label">&nbsp;</label>
  <label class="input-group me-2">
    <input name="filtro" type="submit" class="btn w-100 btn-azul" id="filtro" value="Filtrar" />
  </label>
</div>
<div class="col-2 mb-3">
  <label class="form-label">&nbsp;</label>
  <label class="input-group me-2">
    <a href="<?php echo explode("?",$_SERVER['REQUEST_URI'])[0]; ?>" class="enlace_verde btn w-100 btn-azul-claro">Limpiar</a>
  </label>
</div>
