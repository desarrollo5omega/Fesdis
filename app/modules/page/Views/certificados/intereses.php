<div>
    <table>
        <tr>
            <td>
                <br>
                <br>
                <br>NIT: 860.516.532-2<br>Teléfono: (+57)320 8320 ext 3031/3032/<br>Transversal 5 No 42A - 65 2 piso,
                edificio Iemanya<br>www.fej.com.co
            </td>
            <td>
                <div align="right">
                    <img src="/skins/page/images/logo.png" height="50">

                </div>
            </td>
        </tr>
    </table>
</div>

<div>
    <br>
    <br>
    <table cellpadding="0" border="0" width="100%" align="center">
        <h2>EL FONDO DE EMPLEADOS DE LA PONTIFICIA UNIVERSIDAD JAVERIANA<br>NIT. 860.516.532-2<br><br>CERTIFICA
        </h2>

    </table>
    <table cellpadding="0" border="0" width="100%" align="justify" style="font-size:13px">
        <p>Que el señor (a) <?php echo $_POST["asociado"]?>, identificado(a) con cédula de ciudadanía No.
            <?php echo number_format($this->cc,0,",",".") ?>, se
            encuentra asociado a nuestra entidad y actualmente presenta los siguientes intereses sobre los ahorros:
        </p>

        <table class="tabla" cellpadding="0" cellspacing="1.3" align="center" border="0" width="100%"
        style="border-color: #ffffff; font-size:7px">
        <tr>
            <th colspan="3" style="background-color:#1D266C; color: #ffffff; font-size:10px;" align="center">
                <b><br>Información de Intereses <br></b>
            </th>
        </tr>


        <tr style="background-color:#DCDCDC; color: #000000; font-size:8px; " width="100%">
            <th width="19%">
                <div><strong>Modalidad</strong><br></div>
            </th>
            <th width="16,6%">
                <div><strong>I Trimestre 31/03/2023</strong><br></div>
            </th>
            <th width="16,6%">
                <div><strong>II Trimestre 30/06/2023</strong><br></div>
            </th>
            <th width="16,6%">
                <div><strong>III Trimestre 30/09/2023</strong><br></div>
            </th>
            <th width="16,6%">
                <div><strong>IV Trimestre 31/12/2023</strong><br></div>
            </th>
            <th width="16,6%">
                <div><strong>Total Año 2023</strong><br></div>
            </th>
        </tr>

        <tbody>
            

            <?php foreach ($this->bf as $key => $value) { ?>
            <tr cellpadding="3" style="background-color: #E9E9E9; color: #000; font-size:8px;">
                <td>
                    <div>Beneficios Flexibles<br></div>
                </td>
                <td>
                    <div>
                        <?php echo "$".number_format((double) $value->tri_uno); ?><br>
                    </div>
                </td>
                <td>
                    <div>
                        <?php echo "$".number_format((double) $value->tri_dos); ?><br>
                    </div>
                </td>
                <td>
                    <div>
                        <?php echo "$".number_format((double) $value->tri_tres); ?><br>
                    </div>
                </td>
                <td>
                    <div>
                        <?php echo "$".number_format((double) $value->tri_cuatro); ?><br>
                    </div>
                </td>
                <td>
                    <div>
                        <?php echo "$".number_format((double) $value->acumulado); ?><br>
                    </div>
                </td>
            </tr>
            <?php } ?>


            <?php foreach ($this->fj as $key => $value) { ?>
            
            <tr cellpadding="3" style="background-color: #E9E9E9; color: #000; font-size:8px;">
                <td>
                    <div>Fondo de Empleados<br></div>
                </td>
                <td>
                    <div>
                        <?php echo "$".number_format((double) $value->tri_uno); ?><br>
                    </div>
                </td>
                <td>
                    <div>
                        <?php echo "$".number_format((double) $value->tri_dos); ?><br>
                    </div>
                </td>
                <td>
                    <div>
                        <?php echo "$".number_format((double) $value->tri_tres); ?><br>
                    </div>
                </td>
                <td>
                    <div>
                        <?php echo "$".number_format((double) $value->tri_cuatro); ?><br>
                    </div>
                </td>
                <td>
                    <div>
                        <?php echo "$".number_format((double) $value->acumulado); ?><br>
                    </div>
                </td>
            </tr>
            
            <?php } ?>
            
            
            

            <?php foreach ($this->fv as $key => $value) { ?>
            
            <tr cellpadding="3" style="background-color: #E9E9E9; color: #000; font-size:8px;">
                <td>
                    <div>Fonvivienda<br></div>
                </td>
                <td>
                    <div>
                        <?php echo "$".number_format((double) $value->tri_uno); ?><br>
                    </div>
                </td>
                <td>
                    <div>
                        <?php echo "$".number_format((double) $value->tri_dos); ?><br>
                    </div>
                </td>
                <td>
                    <div>
                        <?php echo "$".number_format((double) $value->tri_tres); ?><br>
                    </div>
                </td>
                <td>
                    <div>
                        <?php echo "$".number_format((double) $value->tri_cuatro); ?><br>
                    </div>
                </td>
                <td>
                    <div>
                        <?php echo "$".number_format((double) $value->acumulado); ?><br>
                    </div>
                </td>
            </tr>
            <?php } ?>
            
        </tbody>
    </table>

        <p>La presente se expide a solicitud del interesado(a) y en constancia se firma en la ciudad de Bogotá D.C., a
            los
            <?php echo date('d');?> días del mes de <?php 
			setlocale(LC_TIME, "spanish");
			echo strftime("%B");?> de <?php echo date("Y"); ?>
        </p>
        <tr>
            <td>

            </td>
        </tr>
        <tr>
            <td>

            </td>
        </tr>





    </table>
    <table cellpadding="0" border="0" width="100%" align="justify" style="font-size:13px">
        <span>Cordialmente,</span>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <strong>Edith Bernal Poveda</strong><br>
        <span>Gerente FEJ</span>
    </table>

</div>