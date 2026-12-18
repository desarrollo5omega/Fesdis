<?php 
/**
* clase que genera la insercion y edicion  de ciudades en la base de datos
*/
class Administracion_Model_DbTable_Docs extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'documentos';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'documentos_id';

	/**
	 * insert recibe la informacion de un ciudad y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		
		$documentos_name = $data["documentos_name"];
		$documentos_categoria = $data["documentos_categoria"];
		$documentos_archivo = $data["documentos_archivo"];
        $documentos_fecha = $data["documentos_fecha"];

		$query = "INSERT INTO documentos ( documentos_name, documentos_categoria, documentos_archivo, documentos_fecha) VALUES ('$documentos_name', '$documentos_categoria', '$documentos_archivo','$documentos_fecha')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

    
}