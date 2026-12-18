<?php 
/**
* clase que genera la insercion y edicion  de ciudades en la base de datos
*/
class Administracion_Model_DbTable_Eventos extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'eventos';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'eventos_id';

	/**
	 * insert recibe la informacion de un ciudad y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		
		$eventos_nombre = $data["eventos_nombre"];
		$eventos_descripcion = $data["eventos_descripcion"];
        $eventos_inicio = $data["eventos_inicio"];
        $eventos_final = $data["eventos_final"];
		$eventos_arranca = $data["eventos_arranca"];
		$eventos_termina = $data["eventos_termina"];
        $eventos_precio = $data["eventos_precio"];
		$eventos_invitados = $data["eventos_invitados"];
		$eventos_limite = $data["eventos_limite"];
		$eventos_autorizaciones = $data["eventos_autorizaciones"];
		$eventos_img = $data["eventos_img"];
		$eventos_doc = $data["eventos_doc"];

		$eventos_invitados_nombre = $data["eventos_invitados_nombre"];
		$eventos_invitados_documento = $data["eventos_invitados_documento"];
		$eventos_invitados_correo = $data["eventos_invitados_correo"];
		$eventos_invitados_telefono = $data["eventos_invitados_telefono"];
		$eventos_invitados_edad = $data["eventos_invitados_edad"];
		$eventos_invitados_parentesco = $data["eventos_invitados_parentesco"];
		$eventos_invitados_adjunto = $data["eventos_invitados_adjunto"];
		
		$eventos_estado = "1";

		$query = "INSERT INTO eventos ( eventos_nombre, eventos_descripcion, eventos_inicio, eventos_final, eventos_arranca, eventos_termina, eventos_precio, eventos_invitados, eventos_limite, eventos_autorizaciones, eventos_img, eventos_doc, eventos_estado, eventos_invitados_nombre,eventos_invitados_documento,eventos_invitados_correo,eventos_invitados_telefono,eventos_invitados_edad,eventos_invitados_parentesco,eventos_invitados_adjunto) VALUES ('$eventos_nombre', '$eventos_descripcion','$eventos_inicio','$eventos_final', '$eventos_arranca', '$eventos_termina','$eventos_precio','$eventos_invitados', '$eventos_limite', '$eventos_autorizaciones', '$eventos_img', '$eventos_doc','$eventos_estado','$eventos_invitados_nombre','$eventos_invitados_documento','$eventos_invitados_correo','$eventos_invitados_telefono','$eventos_invitados_edad','$eventos_invitados_parentesco','$eventos_invitados_adjunto')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}


	public function update($data, $id){
		
		$eventos_nombre = $data["eventos_nombre"];
		$eventos_descripcion = $data["eventos_descripcion"];
        $eventos_inicio = $data["eventos_inicio"];
        $eventos_final = $data["eventos_final"];
		$eventos_arranca = $data["eventos_arranca"];
		$eventos_termina = $data["eventos_termina"];
        $eventos_precio = $data["eventos_precio"];
		$eventos_invitados = $data["eventos_invitados"];
		$eventos_limite = $data["eventos_limite"];
		
		$eventos_autorizaciones = $data["eventos_autorizaciones"];
		$eventos_img = $data["eventos_img"];
		$eventos_doc = $data["eventos_doc"];

		$eventos_invitados_nombre = $data["eventos_invitados_nombre"];
		$eventos_invitados_documento = $data["eventos_invitados_documento"];
		$eventos_invitados_correo = $data["eventos_invitados_correo"];
		$eventos_invitados_telefono = $data["eventos_invitados_telefono"];
		$eventos_invitados_edad = $data["eventos_invitados_edad"];
		$eventos_invitados_parentesco = $data["eventos_invitados_parentesco"];
		$eventos_invitados_adjunto = $data["eventos_invitados_adjunto"];

		$query = "
			UPDATE eventos SET
			eventos_nombre = '$eventos_nombre',
			eventos_descripcion = '$eventos_descripcion',
			eventos_inicio = '$eventos_inicio',
			eventos_final = '$eventos_final',
			eventos_arranca = '$eventos_arranca',
			eventos_termina = '$eventos_termina',
			eventos_precio = '$eventos_precio',
			eventos_invitados = '$eventos_invitados',
			eventos_limite = '$eventos_limite',
			eventos_autorizaciones = '$eventos_autorizaciones',
			eventos_img = '$eventos_img',
			eventos_doc = '$eventos_doc',
			eventos_invitados_nombre = '$eventos_invitados_nombre',
			eventos_invitados_documento = '$eventos_invitados_documento',
			eventos_invitados_correo = '$eventos_invitados_correo',
			eventos_invitados_telefono = '$eventos_invitados_telefono',
			eventos_invitados_edad = '$eventos_invitados_edad',
			eventos_invitados_parentesco = '$eventos_invitados_parentesco',
			eventos_invitados_adjunto = '$eventos_invitados_adjunto'
			
			WHERE eventos_id = '".$id."' ";
		$res = $this->_conn->query($query);
	}
    
}