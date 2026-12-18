		<table class=" table table-striped  table-hover table-administrator text-left" border="1">
			<thead>
				<tr>
					<td>id</td>
					<td>documento</td>
					<td>nombre</td>
					<td>dependencia</td>
					<td>correo</td>
					<td>celular</td>
					<td>fecha</td>
					<td>tipo</td>
					<td>estado</td>
					<td>gestor asignado</td>
					<td>mensaje</td>
				</tr>
			</thead>
			<tbody>
				<?php foreach($this->lists as $content){ ?>
				<?php $id =  $content->pqr_id; ?>
					<tr>
					    <td><?=$id ?></td>
						<td><?=$content->pqr_documento;?></td>
						<td><?=$content->pqr_nombre;?></td>
						<td><?=$content->pqr_dependencia;?></td>
						<td><div style="word-break: break-all;"><?=$content->pqr_correo;?></div></td>
						<td><div style="word-break: break-all;"><?=$content->pqr_telefono;?></div></td>
						<td><?=$content->pqr_fecha;?></td>
						<td><?= $this->list_pqr_tipo[$content->pqr_tipo];?></td>
						<td><?= $this->list_pqr_estado[$content->pqr_estado];?></td>
						<td><?= $this->list_pqr_quien[$content->pqr_quien];?></td>
						<td><?=utf8_decode($content->pqr_mensaje);?></td>
					</tr>
				<?php } ?>
			</tbody>
		</table>