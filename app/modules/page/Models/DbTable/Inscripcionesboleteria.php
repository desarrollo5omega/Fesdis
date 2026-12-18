<?php 

/**
* 
*/
class Page_Model_DbTable_Inscripcionesboleteria extends Db_Table
{
	protected $_name = 'inscripcionboleteria';
	protected $_id = 'inscripcionboleteria_id';


	public function insert($data){
		$inscripcionboleteria_estado = $data['inscripcionboleteria_estado'];
		$inscripcionboleteria_documento = $data['inscripcionboleteria_documento'];
		$inscripcionboleteria_nombre = $data['inscripcionboleteria_nombre'];
		$inscripcionboleteria_correo = $data['inscripcionboleteria_correo'];
		$inscripcionboleteria_telefono = $data['inscripcionboleteria_telefono'];
		$cproducto = $data['cproducto'];
		$inscripcionboleteria_direccion = $data['inscripcionboleteria_direccion'];
		$inscripcionboleteria_email = $data['inscripcionboleteria_email'];
		$inscripcionboleteria_oficina = $data['inscripcionboleteria_oficina'];
		$inscripcionboleteria_evento = $data['inscripcionboleteria_evento'];
		$inscripcionboleteria_tipoboleta = $data['inscripcionboleteria_tipoboleta'];
		$inscripcionboleteria_cantidad = $data['inscripcionboleteria_cantidad'];
		$inscripcionboleteria_cuotas = $data['inscripcionboleteria_cuotas'];
		$centrega = $data['centrega'];
		$inscripcionboleteria_fechaobra = $data['inscripcionboleteria_fechaobra'];
		$inscripcionboleteria_obra = $data['inscripcionboleteria_obra'];
		$inscripcionboleteria_silla = $data['inscripcionboleteria_silla'];
		$inscripcionboleteria_hora = $data['inscripcionboleteria_hora'];
		$inscripcionboleteria_periodo = $data['inscripcionboleteria_periodo'];
		$inscripcionboleteria_valorboleta = $data['inscripcionboleteria_valorboleta'];
		$inscripcionboleteria_total = $data['inscripcionboleteria_total'];
		$inscripcionboleteria_fecha = date('Y-m-d');
		$inscripcionboleteria_observaciones = $data['inscripcionboleteria_observaciones'];
		$query = "INSERT INTO inscripcionboleteria( inscripcionboleteria_estado, inscripcionboleteria_documento, inscripcionboleteria_nombre, inscripcionboleteria_correo, inscripcionboleteria_telefono, cproducto, inscripcionboleteria_direccion, inscripcionboleteria_email, inscripcionboleteria_oficina, inscripcionboleteria_evento, inscripcionboleteria_tipoboleta, inscripcionboleteria_cantidad, inscripcionboleteria_cuotas, centrega, inscripcionboleteria_fechaobra, inscripcionboleteria_obra, inscripcionboleteria_silla, inscripcionboleteria_hora, inscripcionboleteria_periodo, inscripcionboleteria_valorboleta, inscripcionboleteria_total, inscripcionboleteria_fecha, inscripcionboleteria_observaciones) VALUES ( '$inscripcionboleteria_estado', '$inscripcionboleteria_documento', '$inscripcionboleteria_nombre', '$inscripcionboleteria_correo', '$inscripcionboleteria_telefono', '$cproducto', '$inscripcionboleteria_direccion', '$inscripcionboleteria_email', '$inscripcionboleteria_oficina','$inscripcionboleteria_evento', '$inscripcionboleteria_tipoboleta', '$inscripcionboleteria_cantidad', '$inscripcionboleteria_cuotas', '$centrega', '$inscripcionboleteria_fechaobra', '$inscripcionboleteria_obra', '$inscripcionboleteria_silla', '$inscripcionboleteria_hora', '$inscripcionboleteria_periodo','$inscripcionboleteria_valorboleta', '$inscripcionboleteria_total', '$inscripcionboleteria_fecha', '$inscripcionboleteria_observaciones')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}
}