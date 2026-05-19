<?php

defined('BASEPATH') OR exit('No direct script access allowed');


class Consultas extends MY_Controller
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
        $data["datosClientes"] = $this->cliente_model->dameDatosClientes( );
        cargaVistas('consultas',$data);
    }

    public function listadoPaginado()
    {
        $datosDatatable = $this->input->post();
        if($this->session->userdata("usuario")["sistema"]=='1') // SISTEMA VERIFACTU
            $records = $this->consulta_model->listadoPaginado($datosDatatable);
        if($this->session->userdata("usuario")["sistema"]=='2') // SISTEMA NO VERIFACTU
            $records = $this->consulta_model->listadoPaginadoNV($datosDatatable);

        echo json_encode($records);

    }



    public function modalConsulta()
    {
        $idConsulta = $this->input->post('idConsulta');

        $data["datosConsulta"] = $idConsulta;
        $this->load->view("modales/modal_consulta", $data);

    }


}

?>