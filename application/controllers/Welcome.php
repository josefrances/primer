<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends MY_Controller {


	public function index()
	{
		$this->session->unset_userdata('usuario');
	    $this->session->sess_destroy();
		$this->load->view('welcome_message');
	}


	public function guardarAccion()
	{
		$datos = $this->input->post();

        $records = $this->welcome_model->guardarAccion($datos);

        echo json_encode($records);

	}

	public function destruirSesion()
	{
		$this->session->unset_userdata('usuario');
	    $this->session->sess_destroy();
        session_destroy();

        echo json_encode(1);
	}


}
