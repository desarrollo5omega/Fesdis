<table width="100%">
    <tr>
        <td width="50%"><img src="/images/logopequenio.png" style="width:180px"></td>
        <td width="50%"> 
            <table>
                <tr><td height="25"></td></tr>
            </table>
            <table>
                <tr>
                    <td style="text-align: right;"><h2>SOLICITUD DE AUXILIO NO. <?php echo $this->id?></h2></td>
                </tr>
                <tr>
                    <td style="text-align: right;"><h5>Fecha de exportación <?php echo $this->fecha ?></h5></td>
                </tr>
            </table>
        </td>
    </tr>
</table>

<table>
    <tr><td height="55"></td></tr>
</table>

<table>
    <tr> 
        <td><div><strong>Auxilio Solicitado:</strong> <?php echo $this->lista_auxilios[$this->content->auxiliosolicitar]->auxilio_nombre ?></div></td>
    </tr>
</table>

<table>
    <tr><td height="35"></td></tr>
</table>

<table width="100%">
    <tr>
        <td width="40%"><div><strong>Nombres:</strong> <?php echo $this->content->aux_nombres?></div></td>
        <td width="60%"><div><strong>Celular:</strong> <?php echo $this->content->aux_celular?></div></td>
    </tr>
    <tr>
        <td><div><strong>Identificación:</strong> <?php echo $this->content->aux_identificacion?></div></td>
        <td><div><strong>Correo Electrónico:</strong> <?php echo $this->content->aux_correoelectronico?></div></td>
    </tr>
    <tr>
        <td><div><strong>Fecha de solicitud:</strong> <?php echo $this->content->aux_fecha?></div></td>
        <td></td>
    </tr>

</table>

<table>
    <tr><td height="35"></td></tr>
</table>

<?php $hv = "350"; ?>

<table>
    <tr>
        <td height="20"><div><strong>Documentos adjuntos a la solicitud:</strong></div></td>
    </tr>
    <?php foreach ($this->lista_campos as $key => $valores) { ?>
        <?php if ($valores->auxiliosdocs_auxilio_id == $this->content->auxiliosolicitar) { ?>
            <?php $hv = $hv - 35; ?>
            <?php $nombre_file = $this->lista_files[$this->content->aux_id.$valores->auxiliosdocs_id.$this->lista_auxilios[$this->content->auxiliosolicitar]->auxilio_id]->auxiliosfiles_nombre; ?>
            <tr>
                <td><?= $valores->auxiliosdocs_nombre ?>: <a href="https://fesdis.com.co/files/<?= $nombre_file ?>" target="_blank">Ver Documento</a></td>
            </tr>
        <?php } ?>
    <?php } ?>
</table>

<table>
    <tr><td height="20"></td></tr>
</table>

<div style="text-align: center;">
    <h4>MOVIMIENTOS DEL COMITE</h4>
</div>


<table>
    <?php
        $nombres_comite_historico = [
            5  => 'Yuri Catherine Ipuz Perdomo',
            6  => 'Héctor Alfonso Cubides Parada',
            7  => 'Leila Ruth López Candia',
            8  => 'Norma Lila Martínez Barrios',
            9  => 'Maryury Johanna León Castro',
            10 => 'Johana Marcela Palacios Díaz'
        ];
        if ($this->content->aux_id <= 284) {
            $comite_real = array_values($this->list_comite);
            $ids_historico = array_keys($nombres_comite_historico);
            $nombres_ordenados = array_values($nombres_comite_historico);
            $comite_render = [];
            foreach ($nombres_ordenados as $i => $nombre_historico) {
                if (isset($comite_real[$i])) {
                    $item = clone $comite_real[$i];
                    $item->comite_nombres = $nombre_historico;
                } else {
                    $item = new stdClass();
                    $item->comite_id = $ids_historico[$i];
                    $item->comite_nombres = $nombre_historico;
                }
                $comite_render[] = $item;
            }
        } else {
            $comite_render = $this->list_comite;
        }
    ?>
    <?php foreach ($comite_render as $valor) { ?>
        <?php $estado = $this->lista_acta[$this->content->aux_id.'_'.$valor->comite_id]->auxiliosacta_estado; ?>
        <?php if (!$estado) { $estado = 3; } ?>
        <?php $hv = $hv - 40; ?>
        <tr>
            <td width="50%">Usuario comite: <?= $valor->comite_nombres; ?></td>
            <td width="50%">Estado revisión: <?= $this->lista_estados[$estado] ?></td>
        </tr>
        <tr>
            <td width="50%" height="35"><?php $fecha = $this->lista_acta[$this->content->aux_id.'_'.$valor->comite_id]->auxiliosacta_fecha; ?>Fecha revisión: <?= $fecha; ?></td>
            <td width="50%"><?php $observaciones = $this->lista_acta[$this->content->aux_id.'_'.$valor->comite_id]->auxiliosacta_observacion; ?>Observaciones: <?= $observaciones; ?></td>
        </tr>
    <?php } ?>
</table>



<table>
    <tr><td height="<?php echo $hv; ?>"></td></tr>
</table>



<table>

    <tr>

    <td>Firma persona(s) autorizada(s) de la entidad y/o pagador ______________________________<br>Fecha: <span style="color: #B7B7B7; text-decoration: underline;">DD/MM/AAAA</span>

    </td>

    </tr>

</table>