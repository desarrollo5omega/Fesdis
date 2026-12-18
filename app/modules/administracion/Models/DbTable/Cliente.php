<?php 
/**
* clase que genera la insercion y edicion  de cliente en la base de datos
*/
class Administracion_Model_DbTable_Cliente extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'cliente';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'cliente_id';

	/**
	 * insert recibe la informacion de un departamento y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		$cliente_fecha = $data["cliente_fecha"];
        $cliente_ingreso = $data["cliente_ingreso"];
        $cliente_departamento = $data["cliente_departamento"];
        $cliente_ciudad = $data["cliente_ciudad"];
        $solicitud_asignado = $data["solicitud_asignado"];
        $cliente_nombre = $data["cliente_nombre"];
        $cliente_documento = $data["cliente_documento"];
        $cliente_direccion = $data["cliente_direccion"];
        $cliente_telefono = $data["cliente_telefono"];
        $cliente_celular = $data["cliente_celular"];
        $cliente_objetivo = $data["cliente_objetivo"];
        $cliente_ciiu = $data["cliente_ciiu"];
        $cliente_representante = $data["cliente_representante"];
        $cliente_representante_documento = $data["cliente_representante_documento"];
        $cliente_representante_correo = $data["cliente_representante_correo"];
        $cliente_representante_celular = $data["cliente_representante_celular"];
        $cliente_representante = $data["cliente_representante"];
        $cliente_representante_documento = $data["cliente_representante_documento"];
        $cliente_representante_correo = $data["cliente_representante_correo"];
        $cliente_representante_celular = $data["cliente_representante_celular"];
        $cliente_contacto = $data["cliente_contacto"];
        $cliente_contacto_documento = $data["cliente_contacto_documento"];
        $cliente_contacto_correo = $data["cliente_contacto_correo"];
        $cliente_contacto_celular = $data["cliente_contacto_celular"];
        $cliente_autoretenedor = $data["cliente_autoretenedor"];
        $cliente_autoretenedor_resolucion = $data["cliente_autoretenedor_resolucion"];
        $cliente_contribuyente = $data["cliente_contribuyente"];
        $cliente_contribuyente_resolucion = $data["cliente_contribuyente_resolucion"];
        $cliente_responsable_ventas = $data["cliente_responsable_ventas"];
        $cliente_retencion = $data["cliente_retencion"];
        $cliente_regimen = $data["cliente_regimen"];
        $cliente_pago = $data["cliente_pago"];
        $cliente_entidad = $data["cliente_entidad"];
        $cliente_tipo_cuenta = $data["cliente_tipo_cuenta"];
        $cliente_no_cuenta = $data["cliente_no_cuenta"];
        $cliente_archivo_camara = $data["cliente_archivo_camara"];
        $cliente_archivo_rut = $data["cliente_archivo_rut"];
        $cliente_archivo_cc = $data["cliente_archivo_cc"];
        $cliente_archivo_balance = $data["cliente_archivo_balance"];
        $cliente_archivo_certificados = $data["cliente_archivo_certificados"];
        $cliente_archivo_certificacion = $data["cliente_archivo_certificacion"];
		
        $query = "INSERT INTO cliente (
            cliente_fecha, cliente_ingreso, cliente_departamento, cliente_ciudad, solicitud_asignado, 
            cliente_nombre, cliente_documento, cliente_direccion, cliente_telefono, cliente_celular, 
            cliente_objetivo, cliente_ciiu, cliente_representante, 
            cliente_representante_documento, cliente_representante_correo, cliente_representante_celular, 
            cliente_contacto, cliente_contacto_documento, cliente_contacto_correo, cliente_contacto_celular,
            cliente_autoretenedor, cliente_autoretenedor_resolucion, cliente_contribuyente, cliente_contribuyente_resolucion, 
            cliente_responsable_ventas, cliente_retencion, cliente_regimen, cliente_pago, cliente_entidad, 
            cliente_tipo_cuenta, cliente_no_cuenta, cliente_archivo_camara, cliente_archivo_rut, 
            cliente_archivo_cc, cliente_archivo_balance, cliente_archivo_certificados, cliente_archivo_certificacion
        ) VALUES (
            '$cliente_fecha', '$cliente_ingreso', '$cliente_departamento', '$cliente_ciudad', '$solicitud_asignado', 
            '$cliente_nombre', '$cliente_documento', '$cliente_direccion', '$cliente_telefono', '$cliente_celular', 
            '$cliente_objetivo', '$cliente_ciiu', '$cliente_representante', 
            '$cliente_representante_documento', '$cliente_representante_correo', '$cliente_representante_celular',
            '$cliente_contacto', '$cliente_contacto_documento', '$cliente_contacto_correo', '$cliente_contacto_celular',
            '$cliente_autoretenedor', '$cliente_autoretenedor_resolucion', '$cliente_contribuyente', '$cliente_contribuyente_resolucion', 
            '$cliente_responsable_ventas', '$cliente_retencion', '$cliente_regimen', '$cliente_pago', '$cliente_entidad', 
            '$cliente_tipo_cuenta', '$cliente_no_cuenta', '$cliente_archivo_camara', '$cliente_archivo_rut', 
            '$cliente_archivo_cc', '$cliente_archivo_balance', '$cliente_archivo_certificados', '$cliente_archivo_certificacion'
        )";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

    public function insert_servicios($data){
		
        $cliente_servicios_cliente = $data["cliente_servicios_cliente"];
        $cliente_servicios_name = $data["cliente_servicios_name"];

        $query = "INSERT INTO cliente_servicios (
            cliente_servicios_cliente, cliente_servicios_name
        ) VALUES (
            '$cliente_servicios_cliente', '$cliente_servicios_name'
        )";

		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

    public function insert_referencia($data){
		
        $cliente_referencia_cliente = $data["cliente_referencia_cliente"];
        $cliente_referencia_empresa = $data["cliente_referencia_empresa"];
        $cliente_referencia_direccion = $data["cliente_referencia_direccion"];
        $cliente_referencia_ciudad = $data["cliente_referencia_ciudad"];
        $cliente_referencia_telefono = $data["cliente_referencia_telefono"];
        
        $query = "INSERT INTO cliente_referencia (
            cliente_referencia_cliente, cliente_referencia_empresa, cliente_referencia_direccion, cliente_referencia_ciudad, cliente_referencia_telefono
        ) VALUES (
            '$cliente_referencia_cliente', '$cliente_referencia_empresa', '$cliente_referencia_direccion', '$cliente_referencia_ciudad', '$cliente_referencia_telefono'
        )";

		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}
	
	public function insert_verifica($data){
		
        $cliente_verifica_cliente = $data["cliente_verifica_cliente"];
        $cliente_verifica_empresa = $data["cliente_verifica_empresa"];
        $cliente_verifica_conforme = $data["cliente_verifica_conforme"];
        $cliente_verifica_info = $data["cliente_verifica_info"];
        
        $query = "INSERT INTO cliente_verifica (
            cliente_verifica_cliente, cliente_verifica_empresa, cliente_verifica_conforme, cliente_verifica_info
        ) VALUES (
            '$cliente_verifica_cliente', '$cliente_verifica_empresa', '$cliente_verifica_conforme', '$cliente_verifica_info'
        )";

		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un departamento  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$Description = $data['Description'];
		$CountryId = $data['CountryId'];
		$query = "UPDATE departamento SET  Description = '$Description', CountryId = '$CountryId' WHERE StateId = '".$id."'";
		$res = $this->_conn->query($query);
	}
	
	public function getListServicios($filters = '',$order = '')
    {
        $filter = '';
        if($filters != ''){
            $filter = ' WHERE '.$filters;
        }
        $orders ="";
        if($order != ''){
            $orders = ' ORDER BY '.$order;
        }
        $select = 'SELECT * FROM cliente_servicios '.$filter.' '.$orders;
        $res = $this->_conn->query( $select )->fetchAsObject();
        return $res;
    }
    
    public function getListReferencia($filters = '',$order = '')
    {
        $filter = '';
        if($filters != ''){
            $filter = ' WHERE '.$filters;
        }
        $orders ="";
        if($order != ''){
            $orders = ' ORDER BY '.$order;
        }
        $select = 'SELECT * FROM cliente_referencia '.$filter.' '.$orders;
        $res = $this->_conn->query( $select )->fetchAsObject();
        return $res;
    }
	
	
	
	
}