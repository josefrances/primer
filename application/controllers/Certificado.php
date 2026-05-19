<?php

defined('BASEPATH') OR exit('No direct script access allowed');


class Certificado extends MY_Controller
{

	public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata("usuario"))
        {
            $this->session->sess_destroy();
            redirect(RAIZ_WEB);
        }

    }

	public function index()
	{
        cargaVistas('certificado');
	}

    public function guardarCertificado()
    {
        $this->load->library('phpseclib_loader');
        $arrayDevolver["info"] = $this->usuario_model->guardarCertificado($this->input->post());
        echo json_encode($arrayDevolver);
    }

    public function dameActivo()
    {
        $activo = $this->session->userdata('usuario')['activo'];
        echo json_encode($activo);
    }

    public function damePaso1()
    {
        $p1 = $this->session->userdata('usuario')['p1'];
        echo json_encode($p1);
    }
    
    public function damePaso2()
    {
        $p2 = $this->session->userdata('usuario')['p2'];
        echo json_encode($p1);
    }
    
    public function damePaso3()
    {
        $p3 = $this->session->userdata('usuario')['p3'];
        echo json_encode($p3);
    }
}

?>