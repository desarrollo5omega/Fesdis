<?php 
/**
* clase que genera la insercion y edicion  de pqrs en la base de datos
*/
class Administracion_Model_DbTable_Pqrs extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'pqrs';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'pqr_id';

	/**
	 * insert recibe la informacion de un pqrs y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		$pqr_documento = $data['pqr_documento'];
		$pqr_nombre = $data['pqr_nombre'];
		$pqr_correo = $data['pqr_correo'];
		$pqr_telefono = $data['pqr_telefono'];
		$pqr_fecha = $data['pqr_fecha'];
		$pqr_tipo = $data['pqr_tipo'];
		$pqr_estado = $data['pqr_estado'];
		$pqr_quien = $data['pqr_quien'];
		$pqr_fecha_estado = $data['pqr_fecha_estado'];
		$pqr_mensaje = $data['pqr_mensaje'];
		$pqr_adjunto = $data['pqr_adjunto'];
		$query = "INSERT INTO pqrs( pqr_documento, pqr_nombre, pqr_correo, pqr_telefono, pqr_fecha, pqr_tipo, pqr_estado, pqr_quien, pqr_fecha_estado, pqr_mensaje, pqr_adjunto) VALUES ( '$pqr_documento', '$pqr_nombre', '$pqr_correo', '$pqr_telefono', '$pqr_fecha', '$pqr_tipo', '$pqr_estado', '$pqr_quien', '$pqr_fecha_estado', '$pqr_mensaje', '$pqr_adjunto')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un pqrs  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$pqr_documento = $data['pqr_documento'];
		$pqr_nombre = $data['pqr_nombre'];
		$pqr_correo = $data['pqr_correo'];
		$pqr_telefono = $data['pqr_telefono'];
		$pqr_fecha = $data['pqr_fecha'];
		$pqr_tipo = $data['pqr_tipo'];
		$pqr_estado = $data['pqr_estado'];
		$pqr_quien = $data['pqr_quien'];
		$pqr_fecha_estado = $data['pqr_fecha_estado'];
		$pqr_mensaje = $data['pqr_mensaje'];
		$pqr_adjunto = $data['pqr_adjunto'];
		//$query = "UPDATE pqrs SET  pqr_documento = '$pqr_documento', pqr_nombre = '$pqr_nombre', pqr_correo = '$pqr_correo', pqr_telefono = '$pqr_telefono', pqr_fecha = '$pqr_fecha', pqr_tipo = '$pqr_tipo', pqr_estado = '$pqr_estado', pqr_quien = '$pqr_quien', pqr_fecha_estado = '$pqr_fecha_estado', pqr_mensaje = '$pqr_mensaje', pqr_adjunto = '$pqr_adjunto' WHERE pqr_id = '".$id."'";
		$query = "UPDATE pqrs SET  pqr_documento = '$pqr_documento', pqr_nombre = '$pqr_nombre', pqr_correo = '$pqr_correo', pqr_telefono = '$pqr_telefono', pqr_fecha = '$pqr_fecha', pqr_tipo = '$pqr_tipo', pqr_estado = '$pqr_estado', pqr_quien = '$pqr_quien', pqr_mensaje = '$pqr_mensaje', pqr_adjunto = '$pqr_adjunto' WHERE pqr_id = '".$id."'";
		$res = $this->_conn->query($query);
	}
}