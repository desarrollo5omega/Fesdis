<?php 

/**

* clase que genera la insercion y edicion  de boletaevento en la base de datos

*/

class Administracion_Model_DbTable_Boletaevento extends Db_Table

{

	/**

	 * [ nombre de la tabla actual]

	 * @var string

	 */

	protected $_name = 'boletaevento';



	/**

	 * [ identificador de la tabla actual en la base de datos]

	 * @var string

	 */

	protected $_id = 'boletaevento_id';



	/**

	 * insert recibe la informacion de un boletaevento y la inserta en la base de datos

	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos

	 * @return integer      identificador del  registro que se inserto

	 */

	public function insert($data){

		$boletaevento_tipo = $data['boletaevento_tipo'];

		$boletaevento_detalle = $data['boletaevento_detalle'];

		$boletaevento_cantidad = $data['boletaevento_cantidad'];

		$boletaevento_precio = $data['boletaevento_precio'];

		$boletaevento_evento = $data['boletaevento_evento'];

		$boletaevento_categoria = $data['boletaevento_categoria'];

		$query = "INSERT INTO boletaevento( boletaevento_tipo, boletaevento_detalle, boletaevento_cantidad, boletaevento_precio, boletaevento_evento, boletaevento_categoria) VALUES ( '$boletaevento_tipo', '$boletaevento_detalle', '$boletaevento_cantidad', '$boletaevento_precio', '$boletaevento_evento', '$boletaevento_categoria')";

		$res = $this->_conn->query($query);

        return mysqli_insert_id($this->_conn->getConnection());

	}



	/**

	 * update Recibe la informacion de un boletaevento  y actualiza la informacion en la base de datos

	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos

	 * @param  integer    identificador al cual se le va a realizar la actualizacion

	 * @return void

	 */

	public function update($data,$id){

		

		$boletaevento_tipo = $data['boletaevento_tipo'];

		$boletaevento_detalle = $data['boletaevento_detalle'];

		$boletaevento_cantidad = $data['boletaevento_cantidad'];

		$boletaevento_precio = $data['boletaevento_precio'];

		$boletaevento_evento = $data['boletaevento_evento'];

		$query = "UPDATE boletaevento SET  boletaevento_tipo = '$boletaevento_tipo', boletaevento_detalle = '$boletaevento_detalle', boletaevento_cantidad = '$boletaevento_cantidad', boletaevento_precio = '$boletaevento_precio', boletaevento_evento = '$boletaevento_evento' WHERE boletaevento_id = '".$id."'";

		$res = $this->_conn->query($query);

	}

	public function insertRecarga($data){

		$recarga_evento = $data['recarga_evento'];
		$recarga_fecha = $data['recarga_fecha'];
		$recarga_user = $data['recarga_user'];
		$recarga_cantidad = $data['recarga_cantidad'];

		$query = "INSERT INTO boletarecarga( recarga_evento, recarga_fecha, recarga_user, recarga_cantidad) VALUES ( '$recarga_evento', '$recarga_fecha', '$recarga_user', '$recarga_cantidad')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());

	}

	public function verRecarga(){

		$query = "SELECT * FROM boletarecarga ORDER BY recarga_id DESC";
		$res = $this->_conn->query( $query )->fetchAsObject();
        return $res;

	}

	public function verRecarga2($id){

		$query = "SELECT * FROM boletarecarga WHERE recarga_evento = '".$id."' ";
		$res = $this->_conn->query( $query )->fetchAsObject();
        return $res;

	}

}