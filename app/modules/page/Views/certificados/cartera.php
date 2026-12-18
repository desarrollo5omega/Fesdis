<div>
	<table>
		<tr>
			<td>
				<div align="left">
					<img src="/skins/page/images/firmaheader.jpg" height="80">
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



<div style="background-image: url(/skins/page/images/fondo.jpg);background-size: contain;">

	<table cellpadding="0" border="0" width="100%" align="center">
		<h3>LA SUSCRITA GERENTE DEL FONDO DE EMPLEADOS DE LA<br>
			SECRETAR&Iacute;A DISTRITAL DE INTEGRACI&Oacute;N SOCIAL
			"FESDIS"


			<br>
			<br>


			CERTIFICA



		</h3>


	</table>
	<table cellpadding="0" border="0" width="100%" align="justify" style="font-size:12px">
		<p>Que
			<?php echo $this->user->genero == 'M' ? 'el señor' : 'la señora'; ?>
			<?php echo $this->user->nombres." ".$this->user->apellidos; ?>,
			<?php echo $this->user->genero == 'M' ? 'identificado' : 'identificada'; ?> con cédula de ciudadanía No.
			<?php echo number_format($this->user->documento, 0, ",", ".") ?>, se
			encuentra
			<?php echo $this->user->genero == 'M' ? 'asociado' : 'asociada'; ?> a nuestro Fondo de Empleados y a la
			fecha del
			<?php echo $this->fecha_cargue; ?> presenta un saldo por concepto de cartera de:
		</p>

		<table style="width:100%" border="1" cellpadding="4" align="center">
			<tr style="font-weight:bold; text-align:center">
				<th width="125">Línea</th>
				<th>N° crédito</th>
				<th>Valor del préstamo</th>
				<th>Valor cuota</th>
				<th>Saldo a la fecha</th>
				<th>Pago</th>
				<th width="60">Días en mora</th>



			</tr>
			<?php $totalcartera = 0 ?>

			<?php foreach ($this->cartera as $cartera) { ?>
				<tr>

					<td>
						<?php echo $cartera->linea ?>
					</td>
					<td>
						<?php echo $cartera->pagare ?>
					</td>
					<td> $
						<?php echo number_format($cartera->monto, 0, ",", ".") ?>
					</td>
					<td> $
						<?php echo number_format($cartera->cuotafija, 0, ",", ".") ?>
					</td>
					<td> $
						<?php echo number_format($cartera->saldoactual, 0, ",", ".") ?>
					</td>
					<td>
						<?php echo $cartera->pagapor == 'N' ? 'Nómina' : 'Caja' ?>
					</td>
					<td>
						<?php echo $cartera->mora ?>
					</td>
					<?php $totalcartera += $cartera->saldoactual ?>

				</tr>
			<?php } ?>
			<tr>
				<td colspan="7" align="justify" style="font-size:12px" cellpadding="4">
					<b>TOTAL PRÉSTAMOS:</b>
					<?php echo $this->totalcartera ?> ($
					<?php echo number_format($totalcartera, 0, ",", ".") ?>)
				</td>
			</tr>

		</table>
		<br>

		<p>Para efectuar pago de sus obligaciones realizar consignación a nombre de FESDIS
			cuenta corriente 219003325 Banco Cooperativo COOPCENTRAL y enviar soporte de
			pago a los correos contabilidad@fesdis.com.co y cartera@fesdis.com.co. </p>
		<br>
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
		<img src="/skins/page/images/ngomez.png" height="60" width="225">
		<br>
		<strong>NATHALY PANCHE GOMEZ</strong><br>
		<span>Gerente</span>
	</table>

</div>