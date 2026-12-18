<?php 
/**
* clase que genera la insercion y edicion  de ciudades en la base de datos
*/
class Administracion_Model_DbTable_Ahorros extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'ahorros';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'ahorros_id';

	/**
	 * insert recibe la informacion de un ciudad y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		
		$ahorros_fecha = $data["ahorros_fecha"];
        $ahorros_ciudad = $data["ahorros_ciudad"];
        $ahorros_solicitud = $data["ahorros_solicitud"];
        $ahorros_tipo = $data["ahorros_tipo"];
        $ahorros_valor = $data["ahorros_valor"];
        $ahorros_descuento1 = $data["ahorros_descuento1"];
        $ahorros_descuento2 = $data["ahorros_descuento2"];
        $ahorros_descuento3 = $data["ahorros_descuento3"];
        $ahorros_mes = $data["ahorros_mes"];
        $ahorros_ano = $data["ahorros_ano"];
        $ahorros_detalle = $data["ahorros_detalle"];
        $ahorros_autoriza = $data["ahorros_autoriza"];
        $ahorros_nombre = $data["ahorros_nombre"];
        $ahorros_documento = $data["ahorros_documento"];
		$ahorros_correo = $data["ahorros_correo"];
		$ahorros_celular = $data["ahorros_celular"];
        $ahorros_user = $data["ahorros_user"];
		$ahorros_validacion = $data["ahorros_validacion"];
		$ahorros_duracion = $data["ahorros_duracion"];
		
		$ahorros_estado = "1";

		$query = "INSERT INTO ahorros ( ahorros_fecha, ahorros_ciudad, ahorros_solicitud, ahorros_tipo, ahorros_valor, ahorros_descuento1, ahorros_descuento2, ahorros_descuento3, ahorros_mes, ahorros_ano, ahorros_detalle, ahorros_autoriza, ahorros_nombre, ahorros_documento, ahorros_user, ahorros_estado, ahorros_correo, ahorros_celular, ahorros_validacion, ahorros_duracion) VALUES ('$ahorros_fecha','$ahorros_ciudad','$ahorros_solicitud','$ahorros_tipo','$ahorros_valor','$ahorros_descuento1','$ahorros_descuento2','$ahorros_descuento3','$ahorros_mes','$ahorros_ano','$ahorros_detalle','$ahorros_autoriza','$ahorros_nombre','$ahorros_documento','$ahorros_user','$ahorros_estado','$ahorros_correo','$ahorros_celular', '$ahorros_validacion', '$ahorros_duracion')";
		$res = $this->_conn->query($query);
		// echo $query;
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un ciudad  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$nombre = $data['nombre'];
		$departamento = $data['departamento'];
		$pais = $data['pais'];
		$query = "UPDATE ciudad SET  nombre = '$nombre', departamento = '$departamento', pais = '$pais' WHERE codigo = '".$id."'";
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