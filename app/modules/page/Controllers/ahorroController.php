<?php 

/**
*
*/

class Page_ahorroController extends Page_mainController
{
    public function indexAction()
	{
		$this->_view->ahorro = $this->template->getContentseccion(10);
	
	}

	public function vistaAction()
	{
		$this->setLayout('blanco');
		$this->_view->lista_tipos = $this->getTipos();
		$this->_view->lista_tipo_solicitud = $this->getTipoSolicitud();
		$this->_view->lista_validacion = $this->getValidacion();
		$id = $this->_getSanitizedParam("id");
		$mainModel = new Administracion_Model_DbTable_Ahorros();
		$content = $mainModel->getById($id);
		
		$this->_view->content = $content;

		$ciudadModel = new Administracion_Model_DbTable_Ciudad();
        $this->_view->ciudades = $ciudadModel->getList(""," nombre ASC ");
        $ahorrosfirmaModel = new Administracion_Model_DbTable_Ahorrosfirma();
        $firma = $ahorrosfirmaModel->getList(" ahorrosfirma_ahorros = '$id' AND ahorrosfirma_tipo = '2' ","")[0];
        $this->_view->ahorrosfirma_fecha = $firma->ahorrosfirma_fecha;
	}
	
	public function asociadoAction()
    {

        $this->setLayout('blanco');
        
        $id = $this->_getSanitizedParam("id");

        $ahorrosfirmaModel = new Administracion_Model_DbTable_Ahorrosfirma();
        $firma = $ahorrosfirmaModel->getList(" ahorrosfirma_ahorros = '$id' AND ahorrosfirma_tipo = '1' ","")[0];

        $this->_view->firmaAsociado = $firma->ahorrosfirma_firma;
        
    }
    
    public function aprobadorAction()
    {

        $this->setLayout('blanco');
        
        $id = $this->_getSanitizedParam("id");
        $ahorrosfirmaModel = new Administracion_Model_DbTable_Ahorrosfirma();
        $firma = $ahorrosfirmaModel->getList(" ahorrosfirma_ahorros = '$id' AND ahorrosfirma_tipo = '2' ","")[0];

        $this->_view->firmaAprobador = $firma->ahorrosfirma_firma;
    }

	public function getTipoSolicitud() {

		$array = array();
		$array["1"] = "Creación";
		$array["2"] = "Modificación";
		
		return $array;

	}

	public function getValidacion() {

		$array = array();
		$array["0"] = "En espera";
		$array["1"] = "Aprobado";
		$array["2"] = "Rechazado";
		
		return $array;

	}

	public function getTipos() {
        
        $tipos = new Administracion_Model_DbTable_Ahorros();
        $lista = $tipos->getListTipoAll("","");
        $array = array();

        foreach ($lista as $value) {
            $array[$value->ahorrostipo_id] = $value;
        }

        return $array;
    }

}