<head>
  <meta charset="UTF-8">
</head>

<div class="container">
		<table width="100%" border="1">
			<tr>
			    <th>No. Documento</th>
				<th>Nombres</th>
                <th>Correo</th>
                <th>Teléfono</th>
                <th>Evento</th>
                <th>Precio del Evento</th>
                <th>Precio total</th>
                <?php for ($i=1; $i<= $this->maximo; $i++) { ?>
                    <th>Invitado Nombres</th>
                    <th>Invitado No. Documento</th>
                    <th>Invitado Correo</th>
                    <th>Invitado Teléfono</th>
                    <th>Invitado Edad</th>
                    <th>Invitado Parentezco</th>
                <?php } ?>
			</tr>
			
			<?php foreach ($this->info as $key => $value): ?>
				<?php $id =  $value->eventos_registro_id; ?>
				<tr>
				    <td><?php echo $value->eventos_registro_documento; ?></td>
                    <td><?php echo $value->eventos_registro_nombre; ?></td>
                    <td><?php echo $value->eventos_registro_correo; ?></td>
                    <td><?php echo $value->eventos_registro_celular; ?></td>					
                    <td><?php echo $this->eventos[$value->eventos_registro_evento]; ?></td>
                    <td><?php echo $value->eventos_registro_precio; ?></td>
                    <td><?php echo $value->eventos_registro_precio_total; ?></td>
                    <?php foreach ($this->invitados as $valor): ?>
                        <?php if ($value->eventos_registro_id == $valor->eventos_invitados_solicitud) { ?>
                            <td><?php echo $valor->eventos_invitados_nombre; ?></td>
                            <td><?php echo $valor->eventos_invitados_documento; ?></td>
                            <td><?php echo $valor->eventos_invitados_correo; ?></td>
                            <td><?php echo $valor->invitados_telefono; ?></td>
                            <td><?php echo $valor->invitados_edad; ?></td>
                            <td><?php echo $valor->invitados_parentesco; ?></td>
                        <?php } ?>
                    <?php endforeach ?>
				</tr>
			<?php endforeach ?>
		</table>
</div>