<?php

defined('BASEPATH') OR exit('No direct script access allowed');


class Conceptosgenerales extends MY_Controller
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
        cargaVistas('conceptosgenerales');
	}

    
	public function listadoPaginado()
    {
        $datosDatatable = $this->input->post();
        $records = $this->conceptogeneral_model->listadoPaginado($datosDatatable);

        echo json_encode($records);

    }

    public function modalConceptogeneral()
    {
        $idConceptogeneral = $this->input->post('idConceptogeneral');

        $data["datosConceptogeneral"] = $this->conceptogeneral_model->dameDatosConceptogeneral( $idConceptogeneral );
        $this->load->view("modales/modal_conceptogeneral", $data);

    }

    public function guardarConceptogeneral()
    {
        $arrayDevolver["info"] = $this->conceptogeneral_model->guardarConceptogeneral($this->input->post());
        echo json_encode($arrayDevolver);
    }

    public function borrarConceptogeneral()
    {
        $arrayDevolver["info"] = $this->conceptogeneral_model->borrarConceptogeneral($this->input->post('idConceptogeneral'));
        echo json_encode($arrayDevolver);
    }
    

}

?>