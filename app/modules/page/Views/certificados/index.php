<div class="caja-solauxilios">
    <div class="container">
        <h1 class="text-center titulo-principal" style="margin: 20px 0px; font-weight: 600">CERTIFICADOS</h1>


        <?php if ($_SESSION['kt_login_id'] > 0) { ?>
            <div align="right" class="mt-1 mb-1"><a href="/page/login/logout"
                    class="btn btn-outline-danger mt-2 mb-2">Cerrar sesión <i class="fas fa-sign-out-alt"></i></a></i></div>
            <?php if ($this->error_data) { ?>
                <div class="alert alert-danger w-50  m-auto text-center" role="alert">
                    <?php echo $this->error_data; ?>
                </div>
            <?php } ?>
            <div class="">
                <form class="form shadow border-2 mx-auto mb-5 mt-4" action="/page/certificados/validar" onsubmit="return deshabilitarSubmit(this);" method="post">
                    <p class="title">Certificados </p>
                    <p class="message">Selecciona el certificado que necesitas <br>

                        <!-- <span class="nombre ">
                            <?php
                            // echo $_SESSION['kt_login_name']; 
                            ?>
                        </span> -->
                    </p>

                    <label>
                        <select required class="input mb-2" name="certificado" id="certificado">
                            <option value=""></option>
                            <option value="1">Certificado de afiliación</option>
                            <option value="2">Certificado de ahorros</option>
                            <option value="3">Certificado de cartera</option>
                            <!-- <option value="4">Certificado de renta</option> -->

                        </select>
                        <span>Certificado</span>
                    </label>
                    <input type="hidden" name="asociado" value="<?php echo $_SESSION['kt_login_name']; ?>">

                    <button class="submit" id="btn-submit">Enviar</button>
                </form>
            </div>

        <?php } else { ?>
            <div class="alert alert-primary mb-5" align="center" role="alert">
                Apreciado(a) asociado(a) descarga tus certificados inicia sesión ingresando <a
                    style="cursor: pointer; color:#76bc21; font-weight: bolder; font-size:18px" data-bs-toggle="modal" data-bs-target="#exampleModal">Aquí</a>.
            </div>
        <?php } ?>
    </div>
</div>

<style>
    .caja-solauxilios {
        margin-top: 215px;
    }

    .form {
        display: flex;
        flex-direction: column;
        gap: 10px;
        max-width: 450px;
        background-color: #fff;
        padding: 20px;
        border-radius: 20px;
        position: relative;
    }
</style>
<script>
    function deshabilitarSubmit(a) {
 // Deshabilitar el botón de envío
 document.getElementById('btn-submit').disabled = true;
        // Realizar otras operaciones si es necesario
        return true; // Esto permite que el formulario se envíe
    }
</script>