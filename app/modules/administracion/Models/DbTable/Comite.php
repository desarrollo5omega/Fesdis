<?php 
/**
* clase que genera la insercion y edicion  de Auxilio en la base de datos
*/
class Administracion_Model_DbTable_Comite extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'comite';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'comite_id';

	public function insert($data) {
		
		$comite_nombres = $data['comite_nombres'];
		$comite_correo = $data['comite_correo'];
		$comite_fecha = $data['comite_fecha'];
		$comite_estado = $data['comite_estado'];
        
		$query = "INSERT INTO comite( comite_nombres, comite_correo, comite_fecha, comite_estado) VALUES ( '$comite_nombres', '$comite_correo', '$comite_fecha', '$comite_estado')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

    public function update($data,$id) {
		
		$comite_nombres = $data['comite_nombres'];
		$comite_correo = $data['comite_correo'];
		$comite_fecha = $data['comite_fecha'];
		$comite_estado = $data['comite_estado'];
        
		$query = "UPDATE comite SET comite_nombres = '$comite_nombres',comite_correo = '$comite_correo',comite_fecha = '$comite_fecha',comite_estado = '$comite_estado' WHERE comite_id = '$id' ";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	public function insertComite($data) {
		
		$comite_auxilios_aux = $data['comite_auxilios_aux'];
		$comite_auxilios_comite = $data['comite_auxilios_comite'];
		$comite_auxilios_estado = $data['comite_auxilios_estado'];
		$comite_auxilios_token = $data['comite_auxilios_token'];
		$comite_auxilios_comen = $data['comite_auxilios_comen'];
        
		$query = "INSERT INTO comite_auxilios ( comite_auxilios_aux, comite_auxilios_comite, comite_auxilios_estado, comite_auxilios_token, comite_auxilios_comen) VALUES ( '$comite_auxilios_aux', '$comite_auxilios_comite', '$comite_auxilios_estado', '$comite_auxilios_token', '$comite_auxilios_comen')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	public function getListComite($filters = '',$order = '')
    {
        $filter = '';
        if($filters != ''){
            $filter = ' WHERE '.$filters;
        }
        $orders ="";
        if($order != ''){
            $orders = ' ORDER BY '.$order;
        }
        $select = 'SELECT * FROM comite_auxilios '.$filter.' '.$orders;
        $res = $this->_conn->query( $select )->fetchAsObject();
        return $res;
    }

}