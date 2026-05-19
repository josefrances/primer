<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {
    
    public function __construct() {
        
        parent::__construct();


        if (isset($this->session->userdata('usuario')['database']) && $this->session->userdata('usuario')['database']!="") {


            $new_db = array(
                'hostname' => $this->session->userdata('usuario')['hostname'],
                'username' => $this->session->userdata('usuario')['username'],
                'password' => $this->session->userdata('usuario')['password'],
                'database' => $this->session->userdata('usuario')['database'],
                'dsn'   => '',
                'dbdriver' => 'mysqli',
                'dbprefix' => '',
                'pconnect' => FALSE,
                'db_debug' => (ENVIRONMENT !== 'production'),
                'cache_on' => FALSE,
                'cachedir' => '',
                'char_set' => 'utf8',
                'dbcollat' => 'utf8_general_ci',
                'swap_pre' => '',
                'encrypt' => FALSE,
                'compress' => FALSE,
                'stricton' => FALSE,
                'failover' => array(),
                'save_queries' => TRUE
            );
            
            //print_r($this->db);
            // Al cargar la DB aquí, TODOS los modelos que uses después usarán esta configuración automáticamente.
            $this->db = $this->load->database($new_db, TRUE);
        }
    }
}

?>