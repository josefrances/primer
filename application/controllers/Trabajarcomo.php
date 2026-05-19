<?php

defined('BASEPATH') OR exit('No direct script access allowed');


class Trabajarcomo extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        
        if (!$this->session->userdata("usuario") || ($this->session->userdata('usuario')['rol']!='administrador' && $this->session->userdata('usuario')['rol']!='asesoria') )
        {
            if($this->session->userdata("usuario")){
                redirect(RAIZ_WEB.'Preferencias');
            }
            else{
            $this->session->sess_destroy();
            redirect(RAIZ_WEB);
            }
        }
        else{
            if($this->session->userdata('usuario')['activo']==0){
                redirect(RAIZ_WEB.'/Preferencias');
            }
        }

    }

	public function index()
	{
        cargaVistas('trabajarcomo');
	}

    
	public function listadoPaginado()
    {
        $datosDatatable = $this->input->post();
        $records = $this->usuario_model->listadoPaginado($datosDatatable);

        echo json_encode($records);

    }

    public function guardarUsuario()
    { 
        $arrayDevolver["info"] = $this->usuario_model->guardarUsuario($this->input->post());
        echo json_encode($arrayDevolver);
    }

    public function borrarUsuario()
    {
        $arrayDevolver["info"] = $this->usuario_model->borrarUsuario($this->input->post('idUsuario'));
        echo json_encode($arrayDevolver);
    }
    
}

?>