<?php

defined('BASEPATH') OR exit('No direct script access allowed');
//use phpseclib3\File\ASN1;
//use phpseclib3\Crypt\PKCS12;

class UsuariosAdmin extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata("usuario"))
        {
            $this->session->sess_destroy();
            redirect(RAIZ_WEB);
        }

        /*// Definir la ruta absoluta al archivo
        $configPath = APPPATH . 'config/openssl_legacy.cnf'; 
        
        if (file_exists($configPath)) {
            putenv("OPENSSL_CONF=$configPath");
        }*/
        /*
        else{
            if($this->session->userdata('usuario')['rol']!='administrador' && $this->session->userdata('usuario')['rol']!='asesoria'){
                //redirect(RAIZ_WEB.'/Clientes');
            }
            if($this->session->userdata('usuario')['activo']==0){
                //redirect(RAIZ_WEB.'/Preferencias');
            }
        }
            */

    }

	public function index()
	{
        cargaVistas('usuariosAdmin');
	}

    
	public function listadoPaginado()
    {
        $datosDatatable = $this->input->post();
        $records = $this->usuario_model->listadoPaginado($datosDatatable);

        echo json_encode($records);

    }

    public function modalUsuarioAdmin()
    {
        $idUsuario = $this->input->post('idUsuario');

        $data["numeroDeLicencias"] = $this->usuarioAdmin_model->dameLicenciasContratadas()-$this->usuario_model->dameLicenciasUsadas(); 
        $data["datosUsuario"] = $this->usuarioAdmin_model->dameDatosUsuario( $idUsuario );
        $this->load->view("modales/modal_usuarioAdmin", $data);

    }

    

    public function guardarUsuario()
    { 
        $arrayDevolver["info"] = $this->usuarioAdmin_model->guardarUsuario($this->input->post(), 1);
        echo json_encode($arrayDevolver);
    }

    public function borrarUsuario()
    {
        $arrayDevolver["info"] = $this->usuarioAdmin_model->borrarUsuario($this->input->post('idUsuario'));
        echo json_encode($arrayDevolver);
    }



}

?>