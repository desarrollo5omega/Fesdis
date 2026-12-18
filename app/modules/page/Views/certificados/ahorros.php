<div>
	<table>
		<tr>
			<td>
				<div align="left">
					<img src="/skins/page/images/firmaheader.jpg" height="70">
				</div>
			</td>
			<td>
				<div align="right">
					<img src="/skins/page/images/logo.png" height="100">

				</div>
			</td>
		</tr>
	</table>
</div>



<div>

	<br>
	<table cellpadding="0" border="0" width="100%" align="center">
		<h3>LA SUSCRITA GERENTE DEL FONDO DE EMPLEADOS DE LA<br>
			SECRETAR&Iacute;A DISTRITAL DE INTEGRACI&Oacute;N SOCIAL
			"FESDIS"

			<br><br>



			<br>CERTIFICA

			<br><br>

		</h3>


	</table>
	<table cellpadding="0" border="0" width="100%" align="justify" style="font-size:13px">
		<p>Que
			<?php echo $this->user->genero == 'M' ? 'el señor' : 'la señora'; ?>
			<?php echo $this->user->nombres." ".$this->user->apellidos; ?>,
			<?php echo $this->user->genero == 'M' ? 'identificado' : 'identificada'; ?> con cédula de ciudadanía No.
			<?php echo number_format($this->user->documento, 0, ",", ".") ?>, se
			encuentra <?php echo $this->user->genero == 'M' ? 'asociado' : 'asociada'; ?> a nuestro Fondo de Empleados desde el 
			<?php echo $this->fecha_afiliacion; ?> y a la fecha del <?php echo $this->fecha_cargue; ?> presenta un saldo por concepto de ahorros y aportes de:
		</p>

		<table style="width:100%;" border="0" cellpadding="0" align="center">
			<tr>
				<td style="width:20%;">
				</td>
				<td style="width:60%;">
					<table style="width:100%;" border="1" cellpadding="4" align="center">
						<tr style="font-weight:bold; text-align:center">
							<th>Modalidad</th>
							<th>Saldo</th>
						</tr>

						<?php if ($this->ahorros->ahorros) { ?>
							<tr>
								<td>AHORRO PERMANENTE</td>
								<td align="center"> $
									<?php echo number_format($this->ahorros->ahorros, 0, ",", ".") ?>
								</td>
							</tr>
						<?php } ?>
						<?php if ($this->ahorros->aportes) { ?>
							<tr>
								<td>APORTE SOCIAL</td>
								<td align="center"> $
									<?php echo number_format($this->ahorros->aportes, 0, ",", ".") ?>
								</td>
							</tr>
						<?php } ?>
					</table>
				</td>
				<td style="width:20%;">
				</td>
			</tr>

		</table>






		<p>La presente se expide a solicitud
			<?php echo $this->user->genero == 'M' ? 'del interesado' : 'de la interesada'; ?> y en constancia se firma
			en la ciudad de Bogotá D.C., a
			los
			<?php echo date('d'); ?> días del mes de
			<?php
			setlocale(LC_TIME, "spanish");
			echo strftime("%B"); ?> de
			<?php echo date("Y"); ?>.
		</p>





	</table>
	<table cellpadding="0" border="0" width="100%" align="justify" style="font-size:13px">

		<br>
		<br>
		<br>
		<br>
		<br>
		<br>
		<br>
		<br>
		<br>

		<br>
		<br>
		<img src="/skins/page/images/ngomez.png" height="60" width="225">
		<br>
		<strong>NATHALY PANCHE GOMEZ</strong><br>
		<span>Gerente</span>
	</table>

</div>