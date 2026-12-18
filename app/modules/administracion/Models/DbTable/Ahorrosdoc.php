<?php 
/**
* clase que genera la insercion y edicion  de firmas en la base de datos
*/
class Administracion_Model_DbTable_Ahorrosdoc extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'ahorrosdoc';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'ahorrosdoc_id';

	/**
	 * insert recibe la informacion de un firma y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
        
        $ahorrosdoc_ahorro = $data['ahorrosdoc_ahorro'];
		$ahorrosdoc_name = $data['ahorrosdoc_name'];
        $ahorrosdoc_fecha = $data['ahorrosdoc_fecha'];
        $ahorrosdoc_estado = "1";
        
		$query = "INSERT INTO ahorrosdoc(ahorrosdoc_ahorro, ahorrosdoc_name, ahorrosdoc_fecha, ahorrosdoc_estado) VALUES ('$ahorrosdoc_ahorro','$ahorrosdoc_name', '$ahorrosdoc_fecha','$ahorrosdoc_estado')";

		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}
}