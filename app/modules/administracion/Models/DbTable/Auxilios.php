<?php 
/**
* clase que genera la insercion y edicion  de Auxilio en la base de datos
*/
class Administracion_Model_DbTable_Auxilios extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'auxilios';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'auxilio_id';

	public function insert($data) {
		
		$auxilio_nombre = $data['auxilio_nombre'];
		$auxilio_requisitos = $data['auxilio_requisitos'];
		$auxilio_plazo = $data['auxilio_plazo'];
		$auxilio_fecha = $data['auxilio_fecha'];
        $auxilio_observaciones = $data['auxilio_observaciones'];
        
		$query = "INSERT INTO auxilios( auxilio_nombre, auxilio_requisitos, auxilio_plazo, auxilio_fecha, auxilio_observaciones) VALUES ( '$auxilio_nombre', '$auxilio_requisitos', '$auxilio_plazo', '$auxilio_fecha', '$auxilio_observaciones')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	public function update($data,$id) {
		
		$auxilio_nombre = $data['auxilio_nombre'];
		$auxilio_requisitos = $data['auxilio_requisitos'];
		$auxilio_plazo = $data['auxilio_plazo'];
		$auxilio_fecha = $data['auxilio_fecha'];
        $auxilio_observaciones = $data['auxilio_observaciones'];
        
		$query = "UPDATE auxilios SET auxilio_nombre = '$auxilio_nombre', auxilio_requisitos = '$auxilio_requisitos', auxilio_plazo = '$auxilio_plazo', auxilio_observaciones = '$auxilio_observaciones' WHERE auxilio_id = '".$id."' ";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	public function insertCampos($data) {
		
		$auxiliosdocs_auxilio_id = $data['auxiliosdocs_auxilio_id'];
		$auxiliosdocs_nombre = $data['auxiliosdocs_nombre'];
		$auxiliosdocs_tipo = 'File';

		$query = "INSERT INTO auxiliosdocs( auxiliosdocs_auxilio_id, auxiliosdocs_nombre, auxiliosdocs_tipo) VALUES ( '$auxiliosdocs_auxilio_id', '$auxiliosdocs_nombre', '$auxiliosdocs_tipo')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	public function insertBloqueos($data) {
		
		$auxiliosbloqueos_solicitud = $data['auxiliosbloqueos_solicitud'];
		$auxiliosbloqueos_fecha = $data['auxiliosbloqueos_fecha'];
		$auxiliosbloqueos_intentos = $data['auxiliosbloqueos_intentos'];

		$query = "INSERT INTO auxiliosbloqueos( auxiliosbloqueos_solicitud, auxiliosbloqueos_fecha, auxiliosbloqueos_intentos) VALUES ( '$auxiliosbloqueos_solicitud', '$auxiliosbloqueos_fecha', '$auxiliosbloqueos_intentos')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	public function insertComite($data) {
		
		$auxiliosacta_solicitud = $data['auxiliosacta_solicitud'];
		$auxiliosacta_usuario = $data['auxiliosacta_usuario'];
		$auxiliosacta_fecha = $data['auxiliosacta_fecha'];
		$auxiliosacta_estado = $data['auxiliosacta_estado'];
		$auxiliosacta_observacion = $data['auxiliosacta_observacion'];

		$query = "INSERT INTO auxiliosacta( auxiliosacta_solicitud, auxiliosacta_usuario, auxiliosacta_fecha, auxiliosacta_estado, auxiliosacta_observacion) VALUES ( '$auxiliosacta_solicitud', '$auxiliosacta_usuario', '$auxiliosacta_fecha', '$auxiliosacta_estado' , '$auxiliosacta_observacion')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}


	public function getListActa() {
        $query = "SELECT * FROM auxiliosacta";
		$res = $this->_conn->query( $query )->fetchAsObject();
        return $res;
    }

	public function getListActaAll($filters = '',$order = '')
    {
        $filter = '';
        if($filters != ''){
            $filter = ' WHERE '.$filters;
        }
        $orders ="";
        if($order != ''){
            $orders = ' ORDER BY '.$order;
        }
        $select = 'SELECT * FROM auxiliosacta '.$filter.' '.$orders;
        $res = $this->_conn->query( $select )->fetchAsObject();
        return $res;
    }

    public function getListCampos($id) {
        $query = "SELECT * FROM auxiliosdocs WHERE auxiliosdocs_auxilio_id = '".$id."' ";
		$res = $this->_conn->query( $query )->fetchAsObject();
        return $res;
    }

	public function getListCamposAll() {
        $query = "SELECT * FROM auxiliosdocs";
		$res = $this->_conn->query( $query )->fetchAsObject();
        return $res;
    }

	public function getListFilesAll() {
        $query = "SELECT * FROM auxiliosfiles";
		$res = $this->_conn->query( $query )->fetchAsObject();
        return $res;
    }

	public function getListBloqueos($filters = '',$order = '')
    {
        $filter = '';
        if($filters != ''){
            $filter = ' WHERE '.$filters;
        }
        $orders ="";
        if($order != ''){
            $orders = ' ORDER BY '.$order;
        }
        $select = 'SELECT * FROM auxiliosbloqueos '.$filter.' '.$orders;
        $res = $this->_conn->query( $select )->fetchAsObject();
        return $res;
    }

	public function updateCampos($data,$id) {
		
		$auxiliosdocs_nombre = $data['auxiliosdocs_nombre'];
        
		$query = "UPDATE auxiliosdocs SET auxiliosdocs_nombre = '$auxiliosdocs_nombre' WHERE auxiliosdocs_id = '".$id."' ";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

    public function deleteCampos($id) {
        $query = "DELETE FROM auxiliosdocs WHERE auxiliosdocs_id = '".$id."' ";
		$res = $this->_conn->query( $query );
        return $res;
    }

	public function deleteBloqueo($id) {
        $query = "DELETE FROM auxiliosbloqueos WHERE auxiliosbloqueos_id = '".$id."' ";
		$res = $this->_conn->query( $query );
        return $res;
    }
	
	public function deleteFiles($id) {
        $query = "DELETE FROM auxiliosfiles WHERE auxiliosfiles_solicitud = '".$id."' ";
		$res = $this->_conn->query( $query );
        return $res;
    }

	public function insertFiles($data) {
		
		$auxiliosfiles_auxilio = $data['auxiliosfiles_auxilio'];
		$auxiliosfiles_auxilio_doc = $data['auxiliosfiles_auxilio_doc'];
		$auxiliosfiles_solicitud = $data['auxiliosfiles_solicitud'];
		$auxiliosfiles_nombre = $data['auxiliosfiles_nombre'];
		$auxiliosfiles_fecha = $data['auxiliosfiles_fecha'];

		$query = "INSERT INTO auxiliosfiles( auxiliosfiles_auxilio, auxiliosfiles_auxilio_doc, auxiliosfiles_solicitud, auxiliosfiles_nombre, auxiliosfiles_fecha) VALUES ( '$auxiliosfiles_auxilio', '$auxiliosfiles_auxilio_doc' , '$auxiliosfiles_solicitud', '$auxiliosfiles_nombre', '$auxiliosfiles_fecha')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

}