<?php 
/**
* clase que genera la insercion y edicion  de ciudades en la base de datos
*/
class Administracion_Model_DbTable_Ahorrosretiro extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'ahorrosretiro';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'ahorrosretiro_id';

	/**
	 * insert recibe la informacion de un ciudad y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		
		$ahorrosretiro_ahorro = $data["ahorrosretiro_ahorro"];
        $ahorrosretiro_fecha = $data["ahorrosretiro_fecha"];		
		$ahorrosretiro_estado = "1";

		$query = "INSERT INTO ahorrosretiro ( ahorrosretiro_ahorro, ahorrosretiro_fecha, ahorrosretiro_estado) VALUES ('$ahorrosretiro_ahorro','$ahorrosretiro_fecha','$ahorrosretiro_estado')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	    
}