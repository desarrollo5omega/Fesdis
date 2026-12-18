<?php 
/**
* clase que genera la insercion y edicion  de Modulos en la base de datos
*/
class Administracion_Model_DbTable_Modulos extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'modulos';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'modulos_id';

	/**
	 * insert recibe la informacion de un Usuario y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		
        $modulos_nombre = $data['modulos_nombre'];
		$modulos_estado = $data['modulos_estado'];

		$query = "INSERT INTO modulos( modulos_nombre, modulos_estado) VALUES ( '$modulos_nombre', '$modulos_estado')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un Usuario  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$modulos_nombre = $data['modulos_nombre'];
		$modulos_estado = $data['modulos_estado'];
        
		$query = "UPDATE modulos SET  modulos_nombre = '$modulos_nombre', modulos_estado = '$modulos_estado' WHERE modulos_id = '".$id."'";
		$res = $this->_conn->query($query);
	}

    public function getListSub($filters = '',$order = '')
    {
        $filter = '';
        if($filters != ''){
            $filter = ' WHERE '.$filters;
        }
        $orders ="";
        if($order != ''){
            $orders = ' ORDER BY '.$order;
        }
        $select = 'SELECT * FROM modulos_sub '.$filter.' '.$orders;
        $res = $this->_conn->query( $select )->fetchAsObject();
        return $res;
    }

    public function getListPermisos($filters = '',$order = '')
    {
        $filter = '';
        if($filters != ''){
            $filter = ' WHERE '.$filters;
        }
        $orders ="";
        if($order != ''){
            $orders = ' ORDER BY '.$order;
        }
        $select = 'SELECT * FROM user_mod '.$filter.' '.$orders;
        $res = $this->_conn->query( $select )->fetchAsObject();
        return $res;
    }

}