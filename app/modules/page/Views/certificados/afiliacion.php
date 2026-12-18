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
<br><br>



<div style="background-image: url(/skins/page/images/fondo.jpg);background-size: contain;">
	<br>
	<br>
	<table cellpadding="0" border="0" width="100%" align="center">
		<h3>LA SUSCRITA GERENTE DEL FONDO DE EMPLEADOS DE LA<br>
			SECRETAR&Iacute;A DISTRITAL DE INTEGRACI&Oacute;N SOCIAL
			"FESDIS"
			<br><br>
			<br><br>



			<br>CERTIFICA

			<br><br>

		</h3>
		<br><br>

	</table>
	<table cellpadding="0" border="0" width="100%" align="justify" style="font-size:13px">
		<p>Que
			<?php echo $this->user->genero == 'M' ? 'el señor' : 'la señora'; ?>
			<?php echo $this->user->nombres." ".$this->user->apellidos; ?>,
			<?php echo $this->user->genero == 'M' ? 'identificado' : 'identificada'; ?> con cédula de ciudadanía No.
			<?php echo $this->user->documento ?>, se
			encuentra <?php echo $this->user->genero == 'M' ? 'asociado' : 'asociada'; ?> a nuestro Fondo de Empleados desde el
			<?php echo $this->fecha_afiliacion; ?>.
		</p>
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