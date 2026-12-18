<?php 
/**
* clase que genera la insercion y edicion  de ciudades en la base de datos
*/
class Administracion_Model_DbTable_Solretiro extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'sol_retiro';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'sol_id';

	/**
	 * insert recibe la informacion de un ciudad y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){

		$sol_fecha = $data["sol_fecha"];
		$sol_ciudad = $data["sol_ciudad"];
		$sol_motivo = $data["sol_motivo"];
		$sol_descripcion = $data["sol_descripcion"];
		$sol_nombre = $data["sol_nombre"];
		$sol_doc = $data["sol_doc"];
		$sol_correo = $data["sol_correo"];
		$sol_celular = $data["sol_celular"];
		$sol_dependencia = $data["sol_dependencia"];
		$sol_banco = $data["sol_banco"];
		$sol_nocuenta = $data["sol_nocuenta"];
		$sol_tipocuenta = $data["sol_tipocuenta"];
		$firma = $data["firma"];
		$sol_firma = $data["sol_firma"];
		
		$query = "INSERT INTO sol_retiro (sol_fecha, sol_ciudad, sol_motivo, sol_descripcion, sol_nombre, sol_doc, sol_correo, sol_celular, sol_dependencia, sol_banco, sol_nocuenta, sol_tipocuenta, firma, sol_firma) VALUES ( '$sol_fecha', '$sol_ciudad', '$sol_motivo', '$sol_descripcion', '$sol_nombre', '$sol_doc', '$sol_correo', '$sol_celular', '$sol_dependencia', '$sol_banco', '$sol_nocuenta', '$sol_tipocuenta', '$firma', '$sol_firma')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	    
}