<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class preferencia_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function guardarPreferencias($datos)
    {
        $arrayDevolver["estado"] = "KO";
        $arrayDevolver["error"] = "";

        $idUsuario = $this->session->userdata('usuario')['id'];
        unset($datos['id']);

        $sql = "SELECT * from usuarios WHERE id = '" . $idUsuario . "'";
        $resultado = $this->db->query($sql)->result_array();


        $passCifrado=cifrarAES($datos['pass']);
        $datos['pass']=$passCifrado;

        $usuario['nombre'] = $datos['nombre']; 
        $this->session->set_userdata('usuario', $usuario);

            $this->db->where("id", $idUsuario);
            $this->db->update("usuarios", $datos);
            
            //Por defecto, MySQL no realiza una actualización si los datos que envías son exactamente iguales a los que ya existen en la fila.
            //Si intentas hacer un UPDATE con los mismos valores, MySQL devuelve un valor de 0 filas afectadas
            
            //if ($this->db->affected_rows() > 0)
            //{
                $arrayDevolver["idDeUsuarioInsertado"] = 0;
                $arrayDevolver["estado"] = "OK";
            //}

        return $arrayDevolver;

    }

}