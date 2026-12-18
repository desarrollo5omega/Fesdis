<?php 
/**
* clase que genera la insercion y edicion  de Auxilio en la base de datos
*/
class Administracion_Model_DbTable_Solicitudauxilios extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'solicitud_auxilios';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'aux_id';

	/**
	 * insert recibe la informacion de un Auxilio y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		$aux_nombres = $data['aux_nombres'];
		$aux_identificacion = $data['aux_identificacion'];
		$aux_celular = $data['aux_celular'];
		$aux_correoelectronico = $data['aux_correoelectronico'];
		$auxiliosolicitar = $data['auxiliosolicitar'];
		$archivo_eps_med = $data['archivo_eps_med'];
		$archivo_desastres_cal = $data['archivo_desastres_cal'];
		$archivo_libertad_cal = $data['archivo_libertad_cal'];
		$archivo_arrendamiento_cal = $data['archivo_arrendamiento_cal'];
		$archivo_defuncion_mue = $data['archivo_defuncion_mue'];
		$archivo_acreditado_mue = $data['archivo_acreditado_mue'];
		$archivo_identidad_mue = $data['archivo_identidad_mue'];
		$archivo_defuncion_fun = $data['archivo_defuncion_fun'];
		$archivo_parentesco_fun = $data['archivo_parentesco_fun'];
		$archivo_identidad_fun = $data['archivo_identidad_fun'];
		$aux_fecha = date('Y-m-d');
		$query = "INSERT INTO solicitud_auxilios( aux_nombres, aux_identificacion, aux_celular, aux_correoelectronico, auxiliosolicitar, archivo_eps_med, archivo_desastres_cal, archivo_libertad_cal, archivo_arrendamiento_cal, archivo_defuncion_mue, archivo_acreditado_mue, archivo_identidad_mue, archivo_defuncion_fun, archivo_parentesco_fun, archivo_identidad_fun, aux_fecha) VALUES ( '$aux_nombres', '$aux_identificacion', '$aux_celular', '$aux_correoelectronico', '$auxiliosolicitar', '$archivo_eps_med', '$archivo_desastres_cal', '$archivo_libertad_cal', '$archivo_arrendamiento_cal', '$archivo_defuncion_mue', '$archivo_acreditado_mue', '$archivo_identidad_mue', '$archivo_defuncion_fun', '$archivo_parentesco_fun', '$archivo_identidad_fun', '$aux_fecha')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un Auxilio  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$aux_nombres = $data['aux_nombres'];
		$aux_identificacion = $data['aux_identificacion'];
		$aux_celular = $data['aux_celular'];
		$aux_correoelectronico = $data['aux_correoelectronico'];
		$auxiliosolicitar = $data['auxiliosolicitar'];
		$archivo_eps_med = $data['archivo_eps_med'];
		$archivo_desastres_cal = $data['archivo_desastres_cal'];
		$archivo_libertad_cal = $data['archivo_libertad_cal'];
		$archivo_arrendamiento_cal = $data['archivo_arrendamiento_cal'];
		$archivo_defuncion_mue = $data['archivo_defuncion_mue'];
		$archivo_acreditado_mue = $data['archivo_acreditado_mue'];
		$archivo_identidad_mue = $data['archivo_identidad_mue'];
		$archivo_defuncion_fun = $data['archivo_defuncion_fun'];
		$archivo_parentesco_fun = $data['archivo_parentesco_fun'];
		$archivo_identidad_fun = $data['archivo_identidad_fun'];
		$aux_fecha = $data['aux_fecha'];
		$query = "UPDATE solicitud_auxilios SET  aux_nombres = '$aux_nombres', aux_identificacion = '$aux_identificacion', aux_celular = '$aux_celular', aux_correoelectronico = '$aux_correoelectronico', auxiliosolicitar = '$auxiliosolicitar', archivo_eps_med = '$archivo_eps_med', archivo_desastres_cal = '$archivo_desastres_cal', archivo_libertad_cal = '$archivo_libertad_cal', archivo_arrendamiento_cal = '$archivo_arrendamiento_cal', archivo_defuncion_mue = '$archivo_defuncion_mue', archivo_acreditado_mue = '$archivo_acreditado_mue', archivo_identidad_mue = '$archivo_identidad_mue', archivo_defuncion_fun = '$archivo_defuncion_fun', archivo_parentesco_fun = '$archivo_parentesco_fun', archivo_identidad_fun = '$archivo_identidad_fun', aux_fecha = '$aux_fecha' WHERE aux_id = '".$id."'";
		$res = $this->_conn->query($query);
	}
}