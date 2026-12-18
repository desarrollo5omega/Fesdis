<?php 
/**
* clase que genera la insercion y edicion  de afiliaciones Grupo familia en la base de datos
*/
class Administracion_Model_DbTable_Afiliaciongrupofamiliar extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'afiliacion_grupofamiliar';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'id';

	/**
	 * insert recibe la informacion de un afiliacion Grupofamilia y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		$afiliacion = $data['afiliacion'];
		$nombres_familia = $data['nombres_familia'];
		$apellidos_familia = $data['apellidos_familia'];
		$fecha_nacimiento_familia = $data['fecha_nacimiento_familia'];
		$lugar_nacimiento_familia = $data['lugar_nacimiento_familia'];
		$documento_familia = $data['documento_familia'];
		$tipo_identificacion_familia = $data['tipo_identificacion_familia'];
		$parentesco_familia = $data['parentesco_familia'];
		$devolucion_fallecimiento = $data['devolucion_fallecimiento'];
		$query = "INSERT INTO afiliacion_grupofamiliar( afiliacion, nombres_familia, apellidos_familia, fecha_nacimiento_familia, lugar_nacimiento_familia, documento_familia, tipo_identificacion_familia, parentesco_familia, devolucion_fallecimiento) VALUES ( '$afiliacion', '$nombres_familia', '$apellidos_familia', '$fecha_nacimiento_familia', '$lugar_nacimiento_familia', '$documento_familia', '$tipo_identificacion_familia', '$parentesco_familia', '$devolucion_fallecimiento')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un afiliacion Grupofamilia  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$afiliacion = $data['afiliacion'];
		$nombres_familia = $data['nombres_familia'];
		$apellidos_familia = $data['apellidos_familia'];
		$fecha_nacimiento_familia = $data['fecha_nacimiento_familia'];
		$lugar_nacimiento_familia = $data['lugar_nacimiento_familia'];
		$documento_familia = $data['documento_familia'];
		$tipo_identificacion_familia = $data['tipo_identificacion_familia'];
		$parentesco_familia = $data['parentesco_familia'];
		$devolucion_fallecimiento = $data['devolucion_fallecimiento'];
		$query = "UPDATE afiliacion_grupofamiliar SET  afiliacion = '$afiliacion', nombres_familia = '$nombres_familia', apellidos_familia = '$apellidos_familia', fecha_nacimiento_familia = '$fecha_nacimiento_familia', lugar_nacimiento_familia = '$lugar_nacimiento_familia', documento_familia = '$documento_familia', tipo_identificacion_familia = '$tipo_identificacion_familia', parentesco_familia = '$parentesco_familia', devolucion_fallecimiento = '$devolucion_fallecimiento' WHERE id = '".$id."'";
		$res = $this->_conn->query($query);
	}
	public function deleteAfiliacion($id)
    {
        $update = "DELETE FROM afiliacion_grupofamiliar WHERE afiliacion = '".$id."'";
        $this->_conn->query( $update );
    }
}