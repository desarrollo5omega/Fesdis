<?php 
/**
* clase que genera la insercion y edicion  de departamentos en la base de datos
*/
class Administracion_Model_DbTable_Departamentos extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'departamento';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'StateId';

	/**
	 * insert recibe la informacion de un departamento y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		$Description = $data['Description'];
		$CountryId = $data['CountryId'];
		$query = "INSERT INTO departamento( Description, CountryId) VALUES ( '$Description', '$CountryId')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un departamento  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$Description = $data['Description'];
		$CountryId = $data['CountryId'];
		$query = "UPDATE departamento SET  Description = '$Description', CountryId = '$CountryId' WHERE StateId = '".$id."'";
		$res = $this->_conn->query($query);
	}
}