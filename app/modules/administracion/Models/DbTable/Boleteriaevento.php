<?php 

/**

* clase que genera la insercion y edicion  de boleteriaevento en la base de datos

*/

class Administracion_Model_DbTable_Boleteriaevento extends Db_Table

{

	/**

	 * [ nombre de la tabla actual]

	 * @var string

	 */

	protected $_name = 'boleteriaevento';



	/**

	 * [ identificador de la tabla actual en la base de datos]

	 * @var string

	 */

	protected $_id = 'boleteriaevento_id';



	/**

	 * insert recibe la informacion de un boleteriaevento y la inserta en la base de datos

	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos

	 * @return integer      identificador del  registro que se inserto

	 */

	public function insert($data){

		$boleteriaevento_nombre = $data['boleteriaevento_nombre'];

		$boleteriaevento_teatro = $data['boleteriaevento_teatro'];

		$boleteriaevento_fechalimite = $data['boleteriaevento_fechalimite'];

		$boleteriaevento_categoria = $data['boleteriaevento_categoria'];

		$query = "INSERT INTO boleteriaevento( boleteriaevento_nombre, boleteriaevento_teatro, boleteriaevento_fechalimite, boleteriaevento_categoria) VALUES ( '$boleteriaevento_nombre', '$boleteriaevento_teatro', '$boleteriaevento_fechalimite', '$boleteriaevento_categoria')";

		$res = $this->_conn->query($query);

        return mysqli_insert_id($this->_conn->getConnection());

	}



	/**

	 * update Recibe la informacion de un boleteriaevento  y actualiza la informacion en la base de datos

	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos

	 * @param  integer    identificador al cual se le va a realizar la actualizacion

	 * @return void

	 */

	public function update($data,$id){

		

		$boleteriaevento_nombre = $data['boleteriaevento_nombre'];

		$boleteriaevento_teatro = $data['boleteriaevento_teatro'];

		$boleteriaevento_fechalimite = $data['boleteriaevento_fechalimite'];

		$boleteriaevento_categoria = $data['boleteriaevento_categoria'];

		$query = "UPDATE boleteriaevento SET  boleteriaevento_nombre = '$boleteriaevento_nombre', boleteriaevento_teatro = '$boleteriaevento_teatro', boleteriaevento_fechalimite = '$boleteriaevento_fechalimite',  boleteriaevento_categoria = '$boleteriaevento_categoria' WHERE boleteriaevento_id = '".$id."'";

		$res = $this->_conn->query($query);

	}

}