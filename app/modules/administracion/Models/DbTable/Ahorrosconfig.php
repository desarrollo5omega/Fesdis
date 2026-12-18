<?php 
/**
* clase que genera la insercion y edicion  de ciudades en la base de datos
*/
class Administracion_Model_DbTable_Ahorrosconfig extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'ahorrostipo';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'ahorrostipo_id';

	/**
	 * insert recibe la informacion de un ciudad y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		
		$ahorrostipo_nombre = $data["ahorrostipo_nombre"];
        $ahorrostipo_descripcion = $data["ahorrostipo_descripcion"];
        $ahorrostipo_interes = $data["ahorrostipo_interes"];
        $ahorrostipo_tipovalor = $data["ahorrostipo_tipovalor"];
        $ahorrostipo_minimo = $data["ahorrostipo_minimo"];
        $ahorrostipo_porcentaje = $data["ahorrostipo_porcentaje"];
		$ahorrostipo_duracion = $data["ahorrostipo_duracion"];
        $ahorrostipo_estado = $data["ahorrostipo_estado"];

		$query = "INSERT INTO ahorrostipo ( ahorrostipo_nombre, ahorrostipo_descripcion, ahorrostipo_interes, ahorrostipo_tipovalor, ahorrostipo_minimo, ahorrostipo_porcentaje, ahorrostipo_duracion, ahorrostipo_estado) VALUES ('$ahorrostipo_nombre','$ahorrostipo_descripcion','$ahorrostipo_interes', '$ahorrostipo_tipovalor','$ahorrostipo_minimo','$ahorrostipo_porcentaje','$ahorrostipo_duracion','$ahorrostipo_estado')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un ciudad  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$ahorrostipo_nombre = $data["ahorrostipo_nombre"];
        $ahorrostipo_descripcion = $data["ahorrostipo_descripcion"];
        $ahorrostipo_interes = $data["ahorrostipo_interes"];
        $ahorrostipo_tipovalor = $data["ahorrostipo_tipovalor"];
        $ahorrostipo_minimo = $data["ahorrostipo_minimo"];
        $ahorrostipo_porcentaje = $data["ahorrostipo_porcentaje"];
		$ahorrostipo_duracion = $data["ahorrostipo_duracion"];
        $ahorrostipo_estado = $data["ahorrostipo_estado"];
		
		$query = "UPDATE ahorrostipo SET ahorrostipo_nombre = '$ahorrostipo_nombre', ahorrostipo_descripcion = '$ahorrostipo_descripcion', ahorrostipo_interes = '$ahorrostipo_interes', ahorrostipo_tipovalor = '$ahorrostipo_tipovalor', ahorrostipo_minimo = '$ahorrostipo_minimo', ahorrostipo_porcentaje = '$ahorrostipo_porcentaje', ahorrostipo_estado = '$ahorrostipo_estado', ahorrostipo_duracion = '$ahorrostipo_duracion' WHERE ahorrostipo_id = '".$id."'";
		$res = $this->_conn->query($query);
	}

    public function getListTipoAll($filters = '',$order = '')
    {
        $filter = '';
        if($filters != ''){
            $filter = ' WHERE '.$filters;
        }
        $orders ="";
        if($order != ''){
            $orders = ' ORDER BY '.$order;
        }
        $select = 'SELECT * FROM ahorrostipo '.$filter.' '.$orders;
        $res = $this->_conn->query( $select )->fetchAsObject();
        return $res;
    }


    
}