<?php 
/**
* clase que genera la insercion y edicion  de ciudades en la base de datos
*/
class Administracion_Model_DbTable_Eventosregistro extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'eventos_registro';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'eventos_registro_id';

	/**
	 * insert recibe la informacion de un ciudad y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		
		$eventos_registro_evento = $data["eventos_registro_evento"];
		$eventos_registro_user = $data["eventos_registro_user"];
        $eventos_registro_fecha = $data["eventos_registro_fecha"];
		$eventos_registro_documento = $data["eventos_registro_documento"];
		$eventos_registro_nombre = $data["eventos_registro_nombre"];
		$eventos_registro_correo = $data["eventos_registro_correo"];
		$eventos_registro_celular = $data["eventos_registro_celular"];
        $eventos_registro_precio = $data["eventos_registro_precio"];
		$eventos_registro_precio_total = $data["eventos_registro_precio_total"];
		
		$eventos_registro_estado = "1";

		$query = "INSERT INTO eventos_registro ( eventos_registro_evento, eventos_registro_user, eventos_registro_fecha, eventos_registro_documento, eventos_registro_nombre, eventos_registro_correo, eventos_registro_celular, eventos_registro_precio, eventos_registro_precio_total, eventos_registro_estado) VALUES ('$eventos_registro_evento', '$eventos_registro_user','$eventos_registro_fecha', '$eventos_registro_documento', '$eventos_registro_nombre', '$eventos_registro_correo', '$eventos_registro_celular','$eventos_registro_precio', '$eventos_registro_precio_total', '$eventos_registro_estado')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

    
}