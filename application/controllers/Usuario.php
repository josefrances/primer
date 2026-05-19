<?php

defined('BASEPATH') OR exit('No direct script access allowed');

//controlador principal
class Usuario extends MY_Controller
{
    
    public function index()
	{
	    $this->load->model('usuario_model');
        $this->load->view('welcome_message');

	}


    public function comprobarAcceso()
    {

       
        $this->load->database('default'); 
    
        if (!$this->db->conn_id) {
            echo 'No se pudo conectar a la base de datos por defecto';
        }

        //BUSCO LA BDD DEL USUARIO (En la BDD maestra por defecto)
        $user=addslashes(trim($this->input->post('user')));
        $sql = "select * from usuarios where user='".$user."'";
        $queryBDD = $this->db->query($sql)->result_array();

        if (!empty($queryBDD)) {

            if($queryBDD[0]["passBDD"]!="" && $queryBDD[0]["passBDD"]!="")
                $passwordBDD=descifrarAES($queryBDD[0]["passBDD"]);
            else
                $passwordBDD="";

            // Guardamos los datos de SU base de datos en la sesión
            $session_data = array(
                'hostname' => 'bbdd.factumarc.es',
                'username' => $queryBDD[0]["userBDD"],
                'password' => $passwordBDD,
                'database' => $queryBDD[0]["nombreBDD"],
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

            $this->db = $this->load->database($session_data, TRUE);

            $usuario = array(
                'hostname' => 'bbdd.factumarc.es',
                'username' => $queryBDD[0]["userBDD"],
                'password' => $passwordBDD,
                'database' => $queryBDD[0]["nombreBDD"],
            );
            $this->session->set_userdata('usuario', $usuario);

            $records = $this->usuario_model->comprobarAcceso($this->input->post());
            
            echo json_encode($records);

        } else {
            // Manejar el error si el usuario no existe en la maestra
            echo json_encode(['error' => 'Usuario no encontrado']);
        }

    }


    public function recuperarPass()
    {
        $records = $this->usuario_model->recuperarPass( $this->input->post() );

        echo json_encode($records);

    }

    public function subirLogo()
    {
        
        // Respuesta siempre JSON
        $this->output->set_content_type('application/json');

        if (empty($_FILES['imagen']['name'])) {
            return $this->output->set_output(json_encode([
                'ok' => false,
                'message' => 'No se recibió ninguna imagen.'
            ]));
        }

        $config['upload_path']   = FCPATH . 'uploads/logotipos/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif|webp';
        $config['max_size']      = 2048; // KB => 2MB
        $config['encrypt_name']  = true;

        if (!is_dir($config['upload_path'])) {
            @mkdir($config['upload_path'], 0755, true);
        }

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('imagen')) {
            return $this->output->set_output(json_encode([
                'ok' => false,
                'message' => strip_tags($this->upload->display_errors())
            ]));
        }

        $data = $this->upload->data();
        $url  = RAIZ_WEB.'/uploads/logotipos/' . $data['file_name'];

        return $this->output->set_output(json_encode([
            'ok' => true,
            'message' => 'Logotipo subido correctamente.',
            'file' => [
                'file_name' => $data['file_name'],
                'url' => $url,
                'size_kb' => round($data['file_size'], 1),
                'is_image' => (bool)$data['is_image'],
                'image_width' => (int)$data['image_width'],
                'image_height' => (int)$data['image_height'],
            ]
        ]));
    }


    public function borrarLogotipo()
    {
        $idUsuario=$this->session->userdata('usuario')['id'];
        $sql = "SELECT * from usuarios WHERE id = '" . $idUsuario . "'";
        $resultado = $this->db->query($sql)->result_array();

        if($resultado[0]['logo']!=""){
            unlink(RAIZ_WEB . "uploads/logotipos/".$resultado[0]['logo']);
            $sql = "UPDATE usuarios SET logo='' WHERE id = '" . $idUsuario . "'";
            $resultado = $this->db->query($sql);
        }
    }

    

    
    public function subirDocumento()
    {
        
        // Respuesta siempre JSON
        $this->output->set_content_type('application/json');

        if (empty($_FILES['archivo']['name'])) {
            return $this->output->set_output(json_encode([
                'ok' => false,
                'message' => 'No se recibió ningún certificado.',
                'file' => $_FILES['archivo']['name']
            ]));
        }



        $config['upload_path']   = "uploads/certificados/";
        $config['allowed_types'] = '*';
        $config['max_size']      = 10240; // KB => 2MB
        $config['encrypt_name']  = true;

        if (!is_dir($config['upload_path'])) {
            @mkdir($config['upload_path'], 0755, true);
        }

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('archivo')) {
            return $this->output->set_output(json_encode([
                'ok' => false,
                'message' => strip_tags($this->upload->display_errors()),
                'path' => $config['upload_path']
            ]));
        }


        $data = $this->upload->data();
        $url  = RAIZ_WEB.'/uploads/certificados/' . $data['file_name'];

        // VALIDAR CERTIFICADO .PEM o .P12

        $ruta='uploads/certificados/' . $data['file_name'];

        if (!file_exists($ruta)) return "Archivo no encontrado";

        $ext = strtolower(substr($ruta, -4));

        if ($ext === ".pem") {
            $cert = file_get_contents($ruta);
            $info = openssl_x509_parse($cert);

            if ($info === false) {
                
                $ok="KO";
                $mensaje="Certificado .pem no valido";
                unlink($ruta);

                return $this->output->set_output(json_encode([
                'ok' => false,
                'message' => '¡Certificado .pem no valido! ',
                'file' => [
                    'file_name'   => $data['file_name'],
                    'orig_name'   => $data['orig_name'],
                    'file_ext'    => $data['file_ext'],
                    'size_kb'     => round($data['file_size'], 1),
                    'url'         => $url
                    ]
                ]));

            } else {

                $mensaje="Certificado .pem correcto ";
                $ok="OK";

                return $this->output->set_output(json_encode([
                'ok' => true,
                'message' => '¡Certificado .pem correcto! ',
                'file' => [
                    'file_name'   => $data['file_name'],
                    'orig_name'   => $data['orig_name'],
                    'file_ext'    => $data['file_ext'],
                    'size_kb'     => round($data['file_size'], 1),
                    'url'         => $url
                    ]
                ]));                

            }
            
        } 
        
        if ($ext === ".p12" || $ext === ".pfx" || $ext === ".cer") {
            $p12 = file_get_contents($ruta);
            /*$certs = [];
            $p12_binario = base64_decode($p12);

            // Intentar leer para forzar el error de OpenSSL
            openssl_pkcs12_read($p12_binario, $certs, "");
            $error = openssl_error_string();
            
            // Si el error contiene 'mac' es que el archivo es un P12 bien formado*/
            if ($p12 !== false) {
               
                $mensaje="¡Certificado .p12 correcto!";
                $ok=true;

                return $this->output->set_output(json_encode([
                'ok' => true,
                'message' => '¡Certificado .p12 correcto! ',
                'file' => [
                    'file_name'   => $data['file_name'],
                    'orig_name'   => $data['orig_name'],
                    'file_ext'    => $data['file_ext'],
                    'size_kb'     => round($data['file_size'], 1),
                    'url'         => $url
                    ]
                ]));

            }else{

                $mensaje="¡Certificado .p12 no valido!".$error;
                $ok=false;
                unlink($ruta);

                return $this->output->set_output(json_encode([
                'ok' => false,
                'message' => '¡Certificado .p12 no valido! '.$error,
                'file' => [
                    'file_name'   => $data['file_name'],
                    'orig_name'   => $data['orig_name'],
                    'file_ext'    => $data['file_ext'],
                    'size_kb'     => round($data['file_size'], 1),
                    'url'         => $url
                    ]
                ]));
                
            }
        }
    }


 
}

?>  