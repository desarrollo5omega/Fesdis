<?php 
/**
* clase que genera la insercion y edicion  de certificadoslog en la base de datos
*/
class Administracion_Model_DbTable_Certificadoslog extends Db_Table
{

	protected $_name = 'certificadoslog';

	protected $_id = 'certificadoslog_id';

	public function insert($data){
		$certificadoslog_user = $data['certificadoslog_user'];
		$certificadoslog_certificado = $data['certificadoslog_certificado'];
		$certificadoslog_fecha = $data['certificadoslog_fecha'];
		$query = "INSERT INTO certificadoslog( certificadoslog_user, certificadoslog_certificado, certificadoslog_fecha) VALUES ( '$certificadoslog_user', '$certificadoslog_certificado', '$certificadoslog_fecha')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un certificadoslog  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$certificadoslog_user = $data['certificadoslog_user'];
		$certificadoslog_certificado = $data['certificadoslog_certificado'];
		$certificadoslog_fecha = $data['certificadoslog_fecha'];
		$query = "UPDATE certificadoslog SET  certificadoslog_user = '$certificadoslog_user', certificadoslog_certificado = '$certificadoslog_certificado', certificadoslog_fecha = '$certificadoslog_fecha' WHERE certificadoslog_id = '".$id."'";
		$res = $this->_conn->query($query);
	}
}