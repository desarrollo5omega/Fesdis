<?php 
/**
* clase que genera la insercion y edicion  de seguimiento pqrs en la base de datos
*/
class Administracion_Model_DbTable_Pqrsseguimiento extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'pqrs_seguimiento';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'seguimiento_id';

	/**
	 * insert recibe la informacion de un seguimiento pqrs y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		$seguimiento_quien = $data['seguimiento_quien'];
		$seguimiento_fecha = $data['seguimiento_fecha'];
		$sequimiento_pqr_id = $data['sequimiento_pqr_id'];
		$seguimiento_enviar = $data['seguimiento_enviar'];
		$seguimiento_fecha_envio = $data['seguimiento_fecha_envio'];
		$seguimiento_seguimiento = $data['seguimiento_seguimiento'];
		$seguimiento_adjunto1 = $data['seguimiento_adjunto1'];
		$seguimiento_adjunto2 = $data['seguimiento_adjunto2'];
		$seguimiento_adjunto3 = $data['seguimiento_adjunto3'];
		$query = "INSERT INTO pqrs_seguimiento( seguimiento_quien, seguimiento_fecha, sequimiento_pqr_id, seguimiento_enviar, seguimiento_fecha_envio, seguimiento_seguimiento, seguimiento_adjunto1, seguimiento_adjunto2, seguimiento_adjunto3) VALUES ( '$seguimiento_quien', '$seguimiento_fecha', '$sequimiento_pqr_id', '$seguimiento_enviar', '$seguimiento_fecha_envio', '$seguimiento_seguimiento', '$seguimiento_adjunto1', '$seguimiento_adjunto2', '$seguimiento_adjunto3')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un seguimiento pqrs  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$seguimiento_quien = $data['seguimiento_quien'];
		$seguimiento_fecha = $data['seguimiento_fecha'];
		$sequimiento_pqr_id = $data['sequimiento_pqr_id'];
		$seguimiento_enviar = $data['seguimiento_enviar'];
		$seguimiento_fecha_envio = $data['seguimiento_fecha_envio'];
		$seguimiento_seguimiento = $data['seguimiento_seguimiento'];
		$seguimiento_adjunto1 = $data['seguimiento_adjunto1'];
		$seguimiento_adjunto2 = $data['seguimiento_adjunto2'];
		$seguimiento_adjunto3 = $data['seguimiento_adjunto3'];
		
		//$query = "UPDATE pqrs_seguimiento SET  seguimiento_quien = '$seguimiento_quien', seguimiento_fecha = '$seguimiento_fecha', sequimiento_pqr_id = '$sequimiento_pqr_id', seguimiento_enviar = '$seguimiento_enviar', seguimiento_fecha_envio = '$seguimiento_fecha_envio', seguimiento_seguimiento = '$seguimiento_seguimiento', seguimiento_adjunto1 = '$seguimiento_adjunto1', seguimiento_adjunto2 = '$seguimiento_adjunto2', seguimiento_adjunto3 = '$seguimiento_adjunto3' WHERE seguimiento_id = '".$id."'";
		
		$query = "UPDATE pqrs_seguimiento SET  seguimiento_quien = '$seguimiento_quien', seguimiento_fecha = '$seguimiento_fecha', sequimiento_pqr_id = '$sequimiento_pqr_id', seguimiento_seguimiento = '$seguimiento_seguimiento', seguimiento_adjunto1 = '$seguimiento_adjunto1', seguimiento_adjunto2 = '$seguimiento_adjunto2', seguimiento_adjunto3 = '$seguimiento_adjunto3' WHERE seguimiento_id = '".$id."'";
		
		$res = $this->_conn->query($query);
	}
}