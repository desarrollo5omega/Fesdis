<?php 
/**
* clase que genera la insercion y edicion  de ciudades en la base de datos
*/
class Administracion_Model_DbTable_Eventosinvitados extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'eventos_invitados';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'eventos_invitados_id';

	/**
	 * insert recibe la informacion de un ciudad y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		
		$eventos_invitados_solicitud = $data["eventos_invitados_solicitud"];
		$eventos_invitados_nombre = $data["eventos_invitados_nombre"];
        $eventos_invitados_documento = $data["eventos_invitados_documento"];
        $eventos_invitados_correo = $data["eventos_invitados_correo"];
		$invitados_telefono = $data["invitados_telefono"];
		$invitados_edad = $data["invitados_edad"];
		$invitados_parentesco = $data["invitados_parentesco"];
		$invitados_adjunto = $data["invitados_adjunto"];

		$query = "INSERT INTO eventos_invitados ( eventos_invitados_solicitud, eventos_invitados_nombre, eventos_invitados_documento, eventos_invitados_correo, invitados_telefono,invitados_edad,invitados_parentesco,invitados_adjunto) VALUES ('$eventos_invitados_solicitud', '$eventos_invitados_nombre','$eventos_invitados_documento','$eventos_invitados_correo','$invitados_telefono','$invitados_edad','$invitados_parentesco','$invitados_adjunto')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}


	public function getListMax()
    {
        $select = 	' SELECT 
						eventos_invitados_solicitud, 
						COUNT(*) AS total_invitados
					FROM 
						eventos_invitados
					GROUP BY 
						eventos_invitados_solicitud
					ORDER BY 
						total_invitados DESC
					LIMIT 1;';
        $res = $this->_conn->query( $select )->fetchAsObject();
        return $res;
    }

    
}