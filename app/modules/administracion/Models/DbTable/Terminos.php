<?php 
/**
* clase que genera la insercion y edicion  de T&eacute;rminos en la base de datos
*/
class Administracion_Model_DbTable_Terminos extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'terminos';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'terminos_id';

	/**
	 * insert recibe la informacion de un T&eacute;rminos y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		$terminos_titulo = $data['terminos_titulo'];
		$terminos_descripcion = $data['terminos_descripcion'];
		$query = "INSERT INTO terminos( terminos_titulo, terminos_descripcion) VALUES ( '$terminos_titulo', '$terminos_descripcion')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un T&eacute;rminos  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$terminos_titulo = $data['terminos_titulo'];
		$terminos_descripcion = $data['terminos_descripcion'];
		$query = "UPDATE terminos SET  terminos_titulo = '$terminos_titulo', terminos_descripcion = '$terminos_descripcion' WHERE terminos_id = '".$id."'";
		$res = $this->_conn->query($query);
	}
}