<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Check extends MY_Controller {

    public function __construct() {
        parent::__construct();
        // Cargamos la librería de sesión por si no está en el autoload
        $this->load->library('session');
    }

    public function get_session() {
        // Obtenemos todos los datos de la sesión
        $userdata = $this->session->userdata();

        // Configuramos la cabecera para que sea tratado como JSON
        header('Content-Type: application/json');
        
        // Imprimimos los datos en formato JSON
        echo json_encode($userdata);
    }
    
    // Si solo quieres una variable específica (ej. el nombre de usuario)
    public function get_user() {
        $nombre = $this->session->userdata('usuario')['nombre']; // Cambia por tu clave
        echo $nombre ? $nombre : "No hay sesión activa";
    }
}

?>