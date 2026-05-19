<?php

defined('BASEPATH') OR exit('No direct script access allowed');


class RecuperarContrasena extends MY_Controller
{

	public function __construct()
    {
        parent::__construct();

    }

	public function index()
	{
        cargaVistas('recuperarContrasena');
	}


    public function guardarRecuperarContrasena()
    {
        $arrayDevolver["info"] = $this->recuperarContrasena_model->guardarRecuperarContrasena($this->input->post());
        echo json_encode($arrayDevolver);
    }


}

?>