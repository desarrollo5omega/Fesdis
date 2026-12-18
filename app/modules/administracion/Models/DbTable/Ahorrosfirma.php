<?php 
/**
* clase que genera la insercion y edicion  de ciudades en la base de datos
*/
class Administracion_Model_DbTable_Ahorrosfirma extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'ahorrosfirma';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'ahorrosfirma_id';


	public function insert($data){
		
		$ahorrosfirma_ahorros = $data["ahorrosfirma_ahorros"];
		$ahorrosfirma_tipo = $data["ahorrosfirma_tipo"];
        $ahorrosfirma_firma = $data['ahorrosfirma_firma'];
		$ahorrosfirma_font = $data['ahorrosfirma_font'];
		$ahorrosfirma_fecha = date("Y-m-d H:i:s");
        $ahorrosfirma_estado = "1";

		$query = "INSERT INTO ahorrosfirma( ahorrosfirma_ahorros, ahorrosfirma_tipo, ahorrosfirma_firma, ahorrosfirma_font, ahorrosfirma_fecha, ahorrosfirma_estado) VALUES ( '$ahorrosfirma_ahorros', '$ahorrosfirma_tipo', '$ahorrosfirma_firma', '$ahorrosfirma_font', '$ahorrosfirma_fecha', '$ahorrosfirma_estado')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}
    
}