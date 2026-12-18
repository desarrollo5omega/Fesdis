<?php
/**
* Controlador de Usuario que permite la  creacion, edicion  y eliminacion de los Usuarios del Sistema
*/
class Administracion_usuarioController extends Administracion_mainController
{
	public $botonpanel = 4;
	/**
	 * $mainModel  instancia del modelo de  base de datos Usuarios
	 * @var modeloContenidos
	 */
	public $mainModel;

	/**
	 * $route  url del controlador base
	 * @var string
	 */
	protected $route;

	/**
	 * $pages cantidad de registros a mostrar por pagina]
	 * @var integer
	 */
	protected $pages ;

	/**
	 * $namefilter nombre de la variable a la fual se le van a guardar los filtros
	 * @var string
	 */
	protected $namefilter;

	/**
	 * $_csrf_section  nombre de la variable general csrf  que se va a almacenar en la session
	 * @var string
	 */
	protected $_csrf_section = "administracion_usuario";

	/**
	 * $namepages nombre de la pvariable en la cual se va a guardar  el numero de seccion en la paginacion del controlador
	 * @var string
	 */
	protected $namepages;



	/**
     * Inicializa las variables principales del controlador usuario .
     *
     * @return void.
     */
	public function init()
	{
		$this->mainModel = new Administracion_Model_DbTable_Usuario();
		$this->namefilter = "parametersfilterusuario";
		$this->route = "/administracion/usuario";
		$this->namepages ="pages_usuario";
		$this->namepageactual ="page_actual_usuario";
		$this->_view->route = $this->route;
		if(Session::getInstance()->get($this->namepages)){
			$this->pages = Session::getInstance()->get($this->namepages);
		} else {
			$this->pages = 20;
		}
		parent::init();
	}


	/**
     * Recibe la informacion y  muestra un listado de  Usuarios con sus respectivos filtros.
     *
     * @return void.
     */
	public function indexAction()
	{
		$title = "Administrar Usuarios";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;
		$this->filters();
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$filters =(object)Session::getInstance()->get($this->namefilter);
        $this->_view->filters = $filters;		
		$filters = $this->getFilter();
		$order = " user_id DESC";
		$list = $this->mainModel->getList($filters,$order);
		$amount = $this->pages;
		$page = $this->_getSanitizedParam("page");
		if (!$page && Session::getInstance()->get($this->namepageactual)) {
		   	$page = Session::getInstance()->get($this->namepageactual);
		   	$start = ($page - 1) * $amount;
		} else if(!$page){
			$start = 0;
		   	$page=1;
			Session::getInstance()->set($this->namepageactual,$page);
		} else {
			Session::getInstance()->set($this->namepageactual,$page);
		   	$start = ($page - 1) * $amount;
		}
		$this->_view->register_number = count($list);
		$this->_view->pages = $this->pages;
		$this->_view->totalpages = ceil(count($list)/$amount);
		$this->_view->page = $page;
		$this->_view->lists = $this->mainModel->getListPages($filters,$order,$start,$amount);
		$this->_view->csrf_section = $this->_csrf_section;
		$this->_view->list_user_state = $this->getUserstate();
		$this->_view->list_user_level = $this->getUserlevel();
		$this->_view->list_modulos = $this->getModulos();
		$this->_view->list_modulos_sub = $this->getModulosSub();
		$this->_view->permisos = $this->getPermisos();
	}

	/**
     * Genera la Informacion necesaria para editar o crear un  Usuario  y muestra su formulario
     *
     * @return void.
     */
	public function manageAction()
	{
		$this->_view->route = $this->route;
		$this->_csrf_section = "manage_usuario_".date("YmdHis");
		$this->_csrf->generateCode($this->_csrf_section);
		$this->_view->csrf_section = $this->_csrf_section;
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$this->_view->list_user_state = $this->getUserstate();
		$this->_view->list_user_level = $this->getUserlevel();
		$this->_view->list_modulos = $this->getModulos();
		$id = $this->_getSanitizedParam("id");
		if ($id > 0) {
			$content = $this->mainModel->getById($id);
			if($content->user_id){
				$this->_view->content = $content;
				$this->_view->routeform = $this->route."/update";
				$title = "Actualizar Usuario";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}else{
				$this->_view->routeform = $this->route."/insert";
				$title = "Crear Usuario";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}
		} else {
			$this->_view->routeform = $this->route."/insert";
			$title = "Crear Usuario";
			$this->getLayout()->setTitle($title);
			$this->_view->titlesection = $title;
		}
	}

	/**
     * Inserta la informacion de un Usuario  y redirecciona al listado de Usuarios.
     *
     * @return void.
     */
	public function insertAction(){
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {	
			$data = $this->getData();
			$id = $this->mainModel->insert($data);

			//LOG
			$data['log_log'] = print_r($data,true);
			$data['log_tipo'] = "CREAR USUARIO";
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);
		}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe un identificador  y Actualiza la informacion de un Usuario  y redirecciona al listado de Usuarios.
     *
     * @return void.
     */
	public function updateAction(){
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {
			$id = $this->_getSanitizedParam("id");
			$content = $this->mainModel->getById($id);
			if ($content->user_uid) {
				$data = $this->getData();
					$this->mainModel->update($data,$id);

				//LOG
				$data['user_id']=$id;
				$data['log_log'] = print_r($data,true);
				$data['log_tipo'] = "ACTUALIZAR USUARIO";
				$logModel = new Administracion_Model_DbTable_Log();
				$logModel->insert($data);
			}
		}
		header('Location: '.$this->route.''.'');
	}

	public function permisosAction(){

        $user_id = $this->_getSanitizedParam("user_id");
		$content = $this->mainModel->getById($user_id);
		
		$this->mainModel->delete_permisos($content->user_id);

		$modulos = $_POST["modulos_id"];

        $data = array();
        $data["user_mod_user"] = $content->user_id;
        $data["user_mod_mod"] = print_r($modulos,true);
		
        foreach ($modulos as $valores) {
            $data2 = array();
            $data2["user_mod_user"] = $content->user_id;
            $data2["user_mod_mod"] = $valores;
            $this->mainModel->insert_permisos($data2);
        }
        
        //LOG
        $data['log_log'] = print_r($data,true);
        $data['log_tipo'] = "CREAR PERMISOS";
        $logModel = new Administracion_Model_DbTable_Log();
        $logModel->insert($data);
		
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe un identificador  y elimina un Usuario  y redirecciona al listado de Usuarios.
     *
     * @return void.
     */
	public function deleteAction()
	{
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_csrf_section] == $csrf ) {
			$id =  $this->_getSanitizedParam("id");
			if (isset($id) && $id > 0) {
				$content = $this->mainModel->getById($id);
				if (isset($content)) {
					$this->mainModel->deleteRegister($id);

					//LOG
					$data['user_id']=$id;
					$data['log_log'] = print_r($data,true);
					$data['log_tipo'] = "BORRAR USUARIO";
					$logModel = new Administracion_Model_DbTable_Log();
					$logModel->insert($data);
				}
			}
		}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe la informacion del formulario y la retorna en forma de array para la edicion y creacion de Usuario.
     *
     * @return array con toda la informacion recibida del formulario.
     */
	private function getData()
	{
		$data = array();
		if($this->_getSanitizedParam("user_state") == '' ) {
			$data['user_state'] = '0';
		} else {
			$data['user_state'] = $this->_getSanitizedParam("user_state");
		}
		$data['user_date'] = date("Y-m-d");
		$data['user_names'] = $this->_getSanitizedParam("user_names");
		$data['user_email'] = $this->_getSanitizedParam("user_email");
		if($this->_getSanitizedParam("user_level") == '' ) {
			$data['user_level'] = '0';
		} else {
			$data['user_level'] = $this->_getSanitizedParam("user_level");
		}
		$data['user_user'] = $this->_getSanitizedParam("user_user");
		$data['user_password'] = $this->_getSanitizedParam("user_password");
		$data['user_delete'] = '1' ;
		$data['user_current_user'] = '1' ;
		$data['user_code'] = '1' ;
		return $data;
	}

	/**
     * Genera los valores del campo Estado.
     *
     * @return array cadena con los valores del campo Estado.
     */
	private function getUserstate()
	{
		$array = array();
		$array['1'] = 'Activo';
		$array['2'] = 'Inactivo';
		return $array;
	}

	private function getModulos()
	{
		$modulosModel = new Administracion_Model_DbTable_Modulos();
		$lista = $modulosModel->getList();
		$array = array();
		foreach ($lista as $value) {
			$array[$value->modulos_config] = $value;
		}
		return $array;
	}

	private function getModulosSub()
	{
		$modulosModel = new Administracion_Model_DbTable_Modulos();
		$lista = $modulosModel->getListSub();
		$array = array();
		foreach ($lista as $value) {
			$array[] = $value;
		}
		return $array;
	}

	public function getPermisos(){

		$modulosModel = new Administracion_Model_DbTable_Modulos();
		$permisos = $modulosModel->getListPermisos("","");

		$array = array();
		foreach ($permisos as $valor) {
			$array[$valor->user_mod_user."*".$valor->user_mod_mod] = $valor->user_mod_mod;
		}

		if (!$array) {
			return array("100");
		} else {
			return $array;
		}

	}


	/**
     * Genera los valores del campo Nivel.
     *
     * @return array cadena con los valores del campo Nivel.
     */
	private function getUserlevel()
	{
		$array = array();
		$array['1'] = 'Administrador';
		$array['2'] = 'Gestor';
		$array['12'] = 'General';
		//$array['13'] = 'General2';
		$array['14'] = 'General 3';
		$array['8'] = 'Gerencia';
		$array['16'] = 'Asociado';
		
		return $array;
	}

	/**
     * Genera la consulta con los filtros de este controlador.
     *
     * @return array cadena con los filtros que se van a asignar a la base de datos
     */
    protected function getFilter()
    {
    	$filtros = " 1 = 1 ";

        if (Session::getInstance()->get($this->namefilter)!="") {
            $filters =(object)Session::getInstance()->get($this->namefilter);
            if ($filters->user_state != '') {
                $filtros = $filtros." AND user_state ='".$filters->user_state."'";
            }
            if ($filters->user_email != '') {
                $filtros = $filtros." AND user_email LIKE '%".$filters->user_email."%'";
            }
            if ($filters->user_names != '') {
                $filtros = $filtros." AND user_names LIKE '%".$filters->user_names."%'";
            }
            if ($filters->user_level != '') {
                $filtros = $filtros." AND user_level ='".$filters->user_level."'";
            }
            if ($filters->user_user != '') {
                $filtros = $filtros." AND user_user LIKE '%".$filters->user_user."%'";
            }
		} else {
			$filtros = $filtros." AND (user_level != '16')";
		}
        return $filtros;
    }

    /**
     * Recibe y asigna los filtros de este controlador
     *
     * @return void
     */
    protected function filters()
    {
        if ($this->getRequest()->isPost()== true) {
        	Session::getInstance()->set($this->namepageactual,1);
            $parramsfilter = array();
			$parramsfilter['user_state'] =  $this->_getSanitizedParam("user_state");
			$parramsfilter['user_email'] =  $this->_getSanitizedParam("user_email");
			$parramsfilter['user_names'] =  $this->_getSanitizedParam("user_names");
			$parramsfilter['user_level'] =  $this->_getSanitizedParam("user_level");
			$parramsfilter['user_user'] =  $this->_getSanitizedParam("user_user");
			Session::getInstance()->set($this->namefilter, $parramsfilter);
        }
        if ($this->_getSanitizedParam("cleanfilter") == 1) {
            Session::getInstance()->set($this->namefilter, '');
            Session::getInstance()->set($this->namepageactual,1);
        }
    }
	
	/*public function filluseridAction(){
		$existe = $this->mainModel->getList(" user_uid='' OR user_uid IS NULL ","");
		foreach($existe as $usuario){
		  $id = $usuario->user_id;
		  $user_uid = strtoupper(dechex(mt_rand(1000, 9999)) . str_replace('.', '', uniqid('', true)));
		  $this->mainModel->editField($id,"user_uid",$user_uid);
		}
	}*/
	
	public function viewUserAction()
	{
		// 1. OBTENER TODOS LOS USUARIOS
		$usuarios = $this->mainModel->getList("", "user_user ASC");

		// Reorganizar por user_user
		$porUser = [];
		foreach ($usuarios as $u) {
			if (!isset($porUser[$u->user_user])) {
				$porUser[$u->user_user] = [];
			}
			$porUser[$u->user_user][] = $u;
		}

		echo "<h2>ANÁLISIS DE DUPLICADOS POR user_user</h2>";
		echo "<table border='1' cellpadding='5' style='border-collapse: collapse; margin-bottom:20px'>
		<tr>
		<th>user_user</th>
		<th>ID principal</th>
		<th>ID duplicados</th>
		<th>ANTES (registros encontrados)</th>
		<th>DESPUÉS (registro fusionado)</th>
		</tr>";

		foreach ($porUser as $username => $grupo) {

			// Si NO hay duplicados, continuar
			if (count($grupo) <= 1) continue;

			// 2. Identificar registro principal
			$principal = $grupo[0];
			$idPrincipal = $principal->user_id;

			// Campos que deben fusionarse
			$campos = [
				"user_lastnames",
				"user_names",
				"user_empresa",
				"user_email",
				"user_celular",
				"user_level",
				"user_state",
				"user_password",
				"user_delete",
				"user_current_user",
				"user_code",
				"user_certificado",
				"user_codigo",
				"user_salario"
			];

			// Copia del principal para mostrar el resultado final
			$final = clone $principal;

			// IDs que se eliminarían
			$idsEliminar = [];

			// 3. Fusionar datos
			foreach ($grupo as $index => $dup) {
				if ($dup->user_id == $idPrincipal) continue;

				$idsEliminar[] = $dup->user_id;

				// Copiar solo si el principal NO tiene dato
				foreach ($campos as $campo) {
					if (empty($final->$campo) && !empty($dup->$campo)) {
						// Esto se EJECUTARÍA si descomentas
						// $this->mainModel->editField($idPrincipal, $campo, $dup->$campo);

						// Solo para mostrar en pantalla
						$final->$campo = $dup->$campo;
					}
				}
			}

			// 4. Mostrar tabla comparativa
			echo "<tr>";
			echo "<td>{$username}</td>";
			echo "<td>{$idPrincipal}</td>";
			echo "<td>" . implode(", ", $idsEliminar) . "</td>";

			// Antes
			echo "<td><pre>";
			print_r($grupo);
			echo "</pre></td>";

			// Después
			echo "<td><pre>";
			print_r($final);
			echo "</pre></td>";

			echo "</tr>";

			// 5. Eliminar duplicados (COMENTADO)
			/*
			foreach ($idsEliminar as $idBorrar) {
				$this->mainModel->deleteRegister($idBorrar);
			}
			*/

			// 6. Actualizar registro principal (COMENTADO)
			/*
			foreach ($campos as $campo) {
				$this->mainModel->editField($idPrincipal, $campo, $final->$campo);
			}
			*/
		}

		echo "</table>";
	}

}