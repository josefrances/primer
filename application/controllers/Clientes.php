<?php

defined('BASEPATH') OR exit('No direct script access allowed');


class Clientes extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata("usuario"))
        {
            $this->session->sess_destroy();
            redirect(RAIZ_WEB);
        }
        else{
            if($this->session->userdata('usuario')['activo']==0){
                redirect(RAIZ_WEB.'/Preferencias');
            }
        }

    }

	public function index()
	{

        $data["nombres"] = $this->cliente_model->dameNombres();
        $data["apellidos1"] = $this->cliente_model->dameApellidos1();
        $data["apellidos2"] = $this->cliente_model->dameApellidos2();
        $data["telefonos1"] = $this->cliente_model->dameTelefonos1();
        $data["telefonos2"] = $this->cliente_model->dameTelefonos2();
        $data["emails"] = $this->cliente_model->dameEmails();
        $data["direcciones"] = $this->cliente_model->dameDirecciones();
        cargaVistas('clientes',$data);

	}

	public function listadoPaginado()
    {
        $datosDatatable = $this->input->post();
        
        $records = $this->cliente_model->listadoPaginado($datosDatatable);

        echo json_encode($records);

    }

    public function comprobarAcceso()
    {
        $records = $this->usuario_model->comprobarAcceso( $this->input->post() );

        echo json_encode($records);

    }

    public function modalCliente()
    {
        $idCliente = $this->input->post('idCliente');
        $data["numeroDeLicencias"] = $this->usuario_model->dameLicenciasContratadas()-$this->usuario_model->dameLicenciasUsadas(); 
        $data["datosCliente"] = $this->cliente_model->dameDatosCliente( $idCliente );

        $this->load->view("modales/modal_cliente", $data);

    }
    
    public function dameEmailCliente()
    {

        $arrayDevolver["info"] = $this->cliente_model->dameEmailCliente($this->input->post('idCliente'));
        echo json_encode($arrayDevolver);

    }


    public function guardarCliente()
    {
        //ESTO COMRPRUEBA SI ERA USUARIO Y AHORA ES CLIENTE (PORQUE LE HA DESMARCADO EL CHECK DE LICENCIA)   PASA DE USUARIO A CLIENTE
        if( $this->input->post('vengo') !='' ){
            $this->usuario_model->borrarUsuario($this->input->post('id'));
        }
        
        $arrayDevolver["info"] = $this->cliente_model->emailRepetido($this->input->post('email'), $this->input->post('id'));
    
        if($arrayDevolver["info"]["estado"]=='OK'){
            $arrayDevolver["info"] = $this->usuario_model->emailRepetido($this->input->post('email'), $this->input->post('id'));
        }

        if($arrayDevolver["info"]["estado"]=='OK'){
            if( isset($this->input->post()["licencia"]) && $this->input->post()["licencia"] == "false" ){ // No gasta licencia
                $arrayDevolver["info"] = $this->cliente_model->guardarCliente($this->input->post());
            }
            else{ // Si gasta licencia
                $arrayDevolver["info"] = $this->usuario_model->guardarUsuario($this->input->post(), 1);
           }
        }

        echo json_encode($arrayDevolver);
    }

    public function borrarCliente()
    {
        $arrayDevolver["info"] = $this->cliente_model->borrarCliente($this->input->post('idCliente'));
        echo json_encode($arrayDevolver);
    }


}

?>