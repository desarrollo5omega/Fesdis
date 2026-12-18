<?php 
/**
* clase que genera la insercion y edicion  de comite afiliacion en la base de datos
*/
class Administracion_Model_DbTable_Comiteafiliacion extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'comite_afiliacion';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'id';

	/**
	 * insert recibe la informacion de un comite afiliacion y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		$id_afiliacion = $data['id_afiliacion'];
		$id_firma = $data['id_firma'];
		$comite_aprobacion = $data['comite_aprobacion'];
		$comite_observacion = $data['comite_observacion'];
		$comite_user_id = $data['comite_user_id'];
		$comite_fecha = $data['comite_fecha'];
		$comite_tipo = $data['comite_tipo'];
		$comite_firma = $data['comite_firma'];
		$font = $data['font'];
		$numero_consulta = $data['numero_consulta'];
		$codigo_asociado = $data['codigo_asociado'];
		$query = "INSERT INTO comite_afiliacion( id_afiliacion, id_firma, comite_aprobacion, comite_observacion, comite_user_id, comite_fecha, comite_tipo, comite_firma, font, numero_consulta, codigo_asociado) VALUES ( '$id_afiliacion', '$id_firma', '$comite_aprobacion', '$comite_observacion', '$comite_user_id', '$comite_fecha', '$comite_tipo', '$comite_firma', '$font', '$numero_consulta', '$codigo_asociado')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un comite afiliacion  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$id_afiliacion = $data['id_afiliacion'];
		$id_firma = $data['id_firma'];
		$comite_aprobacion = $data['comite_aprobacion'];
		$comite_observacion = $data['comite_observacion'];
		$comite_user_id = $data['comite_user_id'];
		$comite_fecha = $data['comite_fecha'];
		$comite_tipo = $data['comite_tipo'];
		$comite_firma = $data['comite_firma'];
		$font = $data['font'];
		$numero_consulta = $data['numero_consulta'];
		$codigo_asociado = $data['codigo_asociado'];
		$query = "UPDATE comite_afiliacion SET  id_afiliacion = '$id_afiliacion', id_firma = '$id_firma', comite_aprobacion = '$comite_aprobacion', comite_observacion = '$comite_observacion', comite_user_id = '$comite_user_id', comite_fecha = '$comite_fecha', comite_tipo = '$comite_tipo', comite_firma = '$comite_firma', font = '$font', numero_consulta = '$numero_consulta', codigo_asociado = '$codigo_asociado' WHERE id = '".$id."'";
		$res = $this->_conn->query($query);
	}
	
	public function deleteComite($id){
		$query = "DELETE FROM comite_afiliacion WHERE id_afiliacion = '".$id."'";
		$res = $this->_conn->query($query);
	}
}