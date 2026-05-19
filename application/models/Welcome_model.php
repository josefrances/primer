<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class welcome_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }



    //comprubea el acceso del usuario
    public function guardarAccion($datos) {

        $devolver["estado"] = "KO";

        if( $datos["accion"]==1 || $datos["accion"]==2 ){

            $sql = "SELECT * FROM usuarios WHERE dni = '" . $datos["codigo"] . "'";
            $respuesta = $this->db->query($sql)->result_array();

            if ($this->db->affected_rows() > 0)
            {
                $dni = $respuesta[0]["dni"];

                $fichaje["fecha"] = date("Y-m-d");
                $fichaje["hora"] = date("H:i:s");
                $fichaje["ip"] = getRealIP();
                $fichaje["idHito"] = $datos["accion"];
                $fichaje["idUsuario"] = $respuesta[0]["id"];

                $sqlUsuario = "SELECT * FROM fichajes WHERE idUsuario = '" . $respuesta[0]["id"] . "' ORDER BY fecha DESC, hora DESC limit 1";
                $respuestaUsuario = $this->db->query($sqlUsuario)->result_array();
                if ($this->db->affected_rows() > 0)
                {
                    $ultimoHito = $respuestaUsuario[0]["idHito"];

                    if( $ultimoHito == $datos["accion"] ) { //Si la ultima accion es la misma que la realizada ahora entonces mostramos error

                        if( $datos["accion"] == 1){
                            $devolver["mensaje"] = "Tu último fichaje ya era una entrada, ahora deberías de fichar una salida";
                        }
                        else{
                            $devolver["mensaje"] = "Tu último fichaje ya era una salida, ahora tendrás que fichar una entrada";
                        }
                    }
                    else{

                        $this->db->insert("fichajes", $fichaje);

                        if ($this->db->affected_rows() > 0) {
                            $devolver["estado"] = "OK";
                        }
                    }
                }
                else{ //Ficha por primera vez

                    $fichaje["fecha"] = date("Y-m-d");
                    $fichaje["hora"] = date("H:i:s");
                    $fichaje["ip"] = getRealIP();
                    $fichaje["idHito"] = $datos["accion"];
                    $fichaje["idUsuario"] = $respuesta[0]["id"];
                
                    $this->db->insert("fichajes", $fichaje);

                    if ($this->db->affected_rows() > 0) {
                        $devolver["estado"] = "OK";
                    }
                }
            }
            else
            {
                $devolver["mensaje"] = "No existe ese DNI en la plataforma";
            }

        }

        
        return $devolver;

        
    }


   

}