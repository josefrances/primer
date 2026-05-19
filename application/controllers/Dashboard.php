<?php

defined('BASEPATH') OR exit('No direct script access allowed');

//controlador principal
class Dashboard extends MY_Controller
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
        cargaVistas('dashboard');
	}

    

}

?>