<?php

defined('BASEPATH') OR exit('No direct script access allowed');


class Registro extends MY_Controller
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
        cargaVistas('registro');
	}

    public function enviarRegistro()
    {
        $arrayDevolver["info"] = $this->registro_model->enviarRegistro($this->input->post());
        echo json_encode($arrayDevolver);
    }
}
?>