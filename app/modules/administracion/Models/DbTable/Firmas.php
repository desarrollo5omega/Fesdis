<?php 
/**
* clase que genera la insercion y edicion  de firmas en la base de datos
*/
class Administracion_Model_DbTable_Firmas extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'firmas';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'id';

	/**
	 * insert recibe la informacion de un firma y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		$afiliacion = $data['afiliacion'];
		$fecha_firma = $data['fecha_firma'];
		$ip = $data['ip'];
		$firma = $data['firma'];
		$font = $data['font'];
		$validacion = $data['validacion'];
		$query = "INSERT INTO firmas( afiliacion, fecha_firma, ip, firma, font,validacion) VALUES ( '$afiliacion', '$fecha_firma', '$ip', '$firma', '$font',$validacion)";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un firma  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$afiliacion = $data['afiliacion'];
		$fecha_firma = $data['fecha_firma'];
		$ip = $data['ip'];
		$firma = $data['firma'];
		$font = $data['font'];
		$query = "UPDATE firmas SET  afiliacion = '$afiliacion', fecha_firma = '$fecha_firma', ip = '$ip', firma = '$firma', font = '$font' WHERE id = '".$id."'";
		$res = $this->_conn->query($query);
	}
		public function getList2($filters = '',$order = '')
    {
        $filter = '';
        if($filters != ''){
            $filter = ' WHERE '.$filters;
        }
        $orders ="";
        if($order != ''){
            $orders = ' ORDER BY '.$order;
        }
        $select = 'SELECT afiliaciones.*, firmas.*, afiliaciones.validacion AS afiliaciones_validacion, firmas.validacion AS firmas_validacion 
           FROM afiliaciones 
           JOIN firmas ON afiliaciones.id = firmas.afiliacion 
           ' . $filter . ' ' . $orders;

        $res = $this->_conn->query( $select )->fetchAsObject();
        return $res;
    }
    
    public function deleteFirma($id){
		$query = "DELETE FROM firmas WHERE afiliacion = '".$id."'";
		$res = $this->_conn->query($query);
	}
}