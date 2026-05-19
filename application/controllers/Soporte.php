<?php

defined('BASEPATH') OR exit('No direct script access allowed');


class Soporte extends MY_Controller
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
        cargaVistas('soporte');
	}

    public function enviarSoporte()
    {
        $arrayDevolver["info"] = $this->soporte_model->enviarSoporte($this->input->post());
        echo json_encode($arrayDevolver);
    }



}

?>