<?php 

/**

* clase que genera la insercion y edicion  de inscripcionesboleteria en la base de datos

*/

class Administracion_Model_DbTable_Inscripcionesboleteria extends Db_Table

{

	/**

	 * [ nombre de la tabla actual]

	 * @var string

	 */

	protected $_name = 'inscripcionboleteria';



	/**

	 * [ identificador de la tabla actual en la base de datos]

	 * @var string

	 */

	protected $_id = 'inscripcionboleteria_id';



	/**

	 * insert recibe la informacion de un inscripcionesboleteria y la inserta en la base de datos

	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos

	 * @return integer      identificador del  registro que se inserto

	 */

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

		$inscripcionboleteria_obra = $data['inscripcionboleteria_obra'];

		$inscripcionboleteria_silla = $data['inscripcionboleteria_silla'];

		$inscripcionboleteria_valorboleta = $data['inscripcionboleteria_valorboleta'];

		$inscripcionboleteria_fechaobra = $data['inscripcionboleteria_fechaobra'];

		$inscripcionboleteria_total = $data['inscripcionboleteria_total'];

		$inscripcionboleteria_observaciones = $data['inscripcionboleteria_observaciones'];
		
		$estado_validacion = $data['estado_validacion'];

		$query = "INSERT INTO inscripcionboleteria( inscripcionboleteria_estado, inscripcionboleteria_documento, inscripcionboleteria_nombre, inscripcionboleteria_correo, inscripcionboleteria_telefono, cproducto, inscripcionboleteria_direccion, inscripcionboleteria_email, inscripcionboleteria_oficina, inscripcionboleteria_evento, inscripcionboleteria_tipoboleta, inscripcionboleteria_cantidad, inscripcionboleteria_cuotas, centrega, inscripcionboleteria_obra, inscripcionboleteria_valorboleta, inscripcionboleteria_fechaobra, inscripcionboleteria_silla,inscripcionboleteria_total, inscripcionboleteria_observaciones, estado_validacion) VALUES ( '$inscripcionboleteria_estado', '$inscripcionboleteria_documento', '$inscripcionboleteria_nombre', '$inscripcionboleteria_correo', '$inscripcionboleteria_telefono', '$cproducto', '$inscripcionboleteria_direccion', '$inscripcionboleteria_email', '$inscripcionboleteria_oficina','$inscripcionboleteria_evento', '$inscripcionboleteria_tipoboleta', '$inscripcionboleteria_cantidad', '$inscripcionboleteria_cuotas', '$centrega', '$inscripcionboleteria_obra', '$inscripcionboleteria_silla', '$inscripcionboleteria_valorboleta', '$inscripcionboleteria_fechaobra', '$inscripcionboleteria_total', '$inscripcionboleteria_observaciones', '$estado_validacion')";

		$res = $this->_conn->query($query);

        return mysqli_insert_id($this->_conn->getConnection());

	}



	/**

	 * update Recibe la informacion de un inscripcionesboleteria  y actualiza la informacion en la base de datos

	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos

	 * @param  integer    identificador al cual se le va a realizar la actualizacion

	 * @return void

	 */

	public function update($data,$id){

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

		$inscripcionboleteria_obra = $data['inscripcionboleteria_obra'];

		$inscripcionboleteria_silla = $data['inscripcionboleteria_silla'];

		$inscripcionboleteria_valorboleta = $data['inscripcionboleteria_valorboleta'];

		$inscripcionboleteria_fechaobra = $data['inscripcionboleteria_fechaobra'];

		$inscripcionboleteria_total = $data['inscripcionboleteria_total'];

		$inscripcionboleteria_observaciones = $data['inscripcionboleteria_observaciones'];

		$query = "UPDATE inscripcionboleteria SET  inscripcionboleteria_estado = '$inscripcionboleteria_estado', inscripcionboleteria_documento = '$inscripcionboleteria_documento', inscripcionboleteria_nombre = '$inscripcionboleteria_nombre', inscripcionboleteria_correo = '$inscripcionboleteria_correo', inscripcionboleteria_telefono = '$inscripcionboleteria_telefono', cproduco = '$cproducto', inscripcionboleteria_direccion = '$inscripcionboleteria_direccion', inscripcionboleteria_email = '$inscripcionboleteria_email', inscripcionboleteria_oficina = '$inscripcionboleteria_oficina', inscripcionboleteria_evento = '$inscripcionboleteria_evento', inscripcionboleteria_tipoboleta = '$inscripcionboleteria_tipoboleta', inscripcionboleteria_cantidad = '$inscripcionboleteria_cantidad', inscripcionboleteria_cuotas = '$inscripcionboleteria_cuotas' , centrega = '$centrega', inscripcionboleteria_obra = '$inscripcionboleteria_obra', inscripcionboleteria_silla = '$inscripcionboleteria_silla', inscripcionboleteria_valorboleta = '$inscripcionboleteria_valorboleta', inscripcionboleteria_fechaobra = '$inscripcionboleteria_fechaobra', inscripcionboleteria_total = '$inscripcionboleteria_total', inscripcionboleteria_observaciones = '$inscripcionboleteria_observaciones' WHERE inscripcionboleteria_id = '".$id."'";

		$res = $this->_conn->query($query);

	}

}