<?php

defined('BASEPATH') OR exit('No direct script access allowed');


class Configuracionfacturas extends MY_Controller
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
        cargaVistas('configuracionfacturas');
	}

/*    public function guardarConfiguracionfacturas()
    {
        $arrayDevolver["info"] = $this->usuario_model->guardarConfiguracionfacturas($this->input->post());
        echo json_encode($arrayDevolver);
    }
*/
    public function subirLogo()
    {
        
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
        $url  = base_url('uploads/logotipos/' . $data['file_name']);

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


    public function subirDocumento()
    {
        
        // Respuesta siempre JSON
        $this->output->set_content_type('application/json');

        if (empty($_FILES['archivo']['name'])) {
            return $this->output->set_output(json_encode([
                'ok' => false,
                'message' => 'No se recibió ningún certificado.'
            ]));
        }

        $config['upload_path']   = FCPATH . 'uploads/certificados/';
        $config['allowed_types'] = '*';
        $config['max_size']      = 10240; // KB => 2MB
        $config['encrypt_name']  = false;

        if (!is_dir($config['upload_path'])) {
            @mkdir($config['upload_path'], 0755, true);
        }

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('archivo')) {
            return $this->output->set_output(json_encode([
                'ok' => false,
                'message' => strip_tags($this->upload->display_errors())
            ]));
        }

        $data = $this->upload->data();
        $url  = base_url('uploads/certificados/' . $data['file_name']);

        return $this->output->set_output(json_encode([
            'ok' => true,
            'message' => 'Certificado subido correctamente: '.$data['file_name'],
            'file' => [
                'file_name'   => $data['file_name'],
                'orig_name'   => $data['orig_name'],
                'file_ext'    => $data['file_ext'],
                'size_kb'     => round($data['file_size'], 1),
                'url'         => $url
            ]
        ]));
    }    


    public function borrarLogo()
    {
        $idUsuario=$this->session->userdata('usuario')['id'];
        $sql = "SELECT * from usuarios WHERE id = '" . $idUsuario . "'";
        echo $sql;
        die();
        $resultado = $this->db->query($sql)->result_array();

        if($resultado[0]['logo']!=""){
            unlink("uploads/logotipos/".$resultado[0]['logo']);
            $sql = "UPDATE usuarios SET logo='' WHERE id = '" . $idUsuario . "'";
            $resultado = $this->db->query($sql);
        }
    }

}

?>