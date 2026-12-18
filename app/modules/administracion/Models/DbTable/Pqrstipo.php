<?php 
/**
* clase que genera la insercion y edicion  de tipo pqrs en la base de datos
*/
class Administracion_Model_DbTable_Pqrstipo extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'pqrs_tipo';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'tipo_id';

	/**
	 * insert recibe la informacion de un tipo pqrs y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		$tipo_nombre = $data['tipo_nombre'];
		$tipo_descripcion = $data['tipo_descripcion'];
		$tipo_destinatarios = $data['tipo_destinatarios'];
		$tipo_activo = $data['tipo_activo'];
		$query = "INSERT INTO pqrs_tipo( tipo_nombre, tipo_descripcion, tipo_destinatarios, tipo_activo) VALUES ( '$tipo_nombre', '$tipo_descripcion', '$tipo_destinatarios', '$tipo_activo')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un tipo pqrs  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$tipo_nombre = $data['tipo_nombre'];
		$tipo_descripcion = $data['tipo_descripcion'];
		$tipo_destinatarios = $data['tipo_destinatarios'];
		$tipo_activo = $data['tipo_activo'];
		$query = "UPDATE pqrs_tipo SET  tipo_nombre = '$tipo_nombre', tipo_descripcion = '$tipo_descripcion', tipo_destinatarios = '$tipo_destinatarios', tipo_activo = '$tipo_activo' WHERE tipo_id = '".$id."'";
		$res = $this->_conn->query($query);
	}
}