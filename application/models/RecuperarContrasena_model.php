<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class recuperarContrasena_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }


    public function guardarRecuperarContrasena($datos)
    {
        $arrayDevolver["estado"] = "KO";
        $idUsuario=descifrarAES($datos["user"]);
        
        unset($datos['user']);

        $passCifrado=cifrarAES($datos["pass"]);
        $datos["pass"]=$passCifrado;

        //ACTUALIZO EN LA BDD DEL ADMINISTRADOR CON LA NUEVA CONTRASEÑA
        $this->db->where("id", $idUsuario);
        $this->db->update("usuarios", $datos);


        //SACO LA BDD DEL USUARIO Y LA ACTUALIZO CON LA NUEVA CONTRASEÑA
        $sql = "select * from usuarios where id='".$idUsuario."'";
        $resultado = $this->db->query($sql);
        $query=$resultado->result_array();
        
        $session_data = array(
                'hostname' => 'bbdd.factumarc.es',
                'username' => $query[0]["userBDD"],
                'password' => $query[0]["passBDD"],
                'database' => $query[0]["nombreBDD"],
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

        // CONEXION A LA BDD DEL USUARIO
        $this->db = $this->load->database($session_data, TRUE);

        $this->db->where("id", $idUsuario);
        $this->db->update("usuarios", $datos);

        if ($this->db->affected_rows() > 0)
        {
            $arrayDevolver["idUsuario"] = 0;
            $arrayDevolver["estado"] = "OK";
        }

        return $arrayDevolver;
    }

}