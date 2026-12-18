<?php 
/**
* clase que genera la insercion y edicion  de ciudades en la base de datos
*/
class Administracion_Model_DbTable_Categoriadocs extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'categoriadocs';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'categoriadocs_id';

	/**
	 * insert recibe la informacion de un ciudad y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		
		$categoriadocs_name = $data["categoriadocs_name"];
		$categoriadocs_fecha = $data["categoriadocs_fecha"];

		$query = "INSERT INTO categoriadocs ( categoriadocs_name, categoriadocs_fecha) VALUES ('$categoriadocs_name', '$categoriadocs_fecha')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

    
}