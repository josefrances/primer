<?php

defined('BASEPATH') OR exit('No direct script access allowed');
//use phpseclib3\File\ASN1;
//use phpseclib3\Crypt\PKCS12;

class Usuarios extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata("usuario"))
        {
            $this->session->sess_destroy();
            redirect(RAIZ_WEB);
        }

        /*// Definir la ruta absoluta al archivo
        $configPath = APPPATH . 'config/openssl_legacy.cnf'; 
        
        if (file_exists($configPath)) {
            putenv("OPENSSL_CONF=$configPath");
        }*/
        /*
        else{
            if($this->session->userdata('usuario')['rol']!='administrador' && $this->session->userdata('usuario')['rol']!='asesoria'){
                //redirect(RAIZ_WEB.'/Clientes');
            }
            if($this->session->userdata('usuario')['activo']==0){
                //redirect(RAIZ_WEB.'/Preferencias');
            }
        }
            */

    }

	public function index()
	{
        cargaVistas('usuarios');
	}

    
	public function listadoPaginado()
    {
        $datosDatatable = $this->input->post();
        $records = $this->usuario_model->listadoPaginado($datosDatatable);

        echo json_encode($records);

    }

    public function modalUsuario()
    {
        $idUsuario = $this->input->post('idUsuario');

        $data["numeroDeLicencias"] = $this->usuario_model->dameLicenciasContratadas()-$this->usuario_model->dameLicenciasUsadas(); 
        $data["datosUsuario"] = $this->usuario_model->dameDatosUsuario( $idUsuario );
        $this->load->view("modales/modal_usuario", $data);

    }

    

    public function guardarUsuario()
    { 

        //ESTO COMRPRUEBA SI ERA USUARIO Y AHORA ES CLIENTE (PORQUE LE HA DESMARCADO EL CHECK DE LICENCIA)   PASA DE USUARIO A CLIENTE
        if( $this->input->post('vengo') !='' ){
            $this->cliente_model->borrarCliente($this->input->post('id'));
        }
        
        $arrayDevolver["info"] = $this->usuario_model->emailRepetido($this->input->post('email'), $this->input->post('id'));
    
        if($arrayDevolver["info"]["estado"]=='OK'){
            $arrayDevolver["info"] = $this->cliente_model->emailRepetido($this->input->post('email'), $this->input->post('id'));
        }

        if($arrayDevolver["info"]["estado"]=='OK'){
            $arrayDevolver["info"] = $this->usuario_model->guardarUsuario($this->input->post(), 1);
        }
        else{ // Si gasta licencia
            $arrayDevolver["info"] = $this->cliente_model->guardarCliente($this->input->post());
        }

        echo json_encode($arrayDevolver);
    }

    public function guardarPreferencias()
    {
        $arrayDevolver["info"] = $this->usuario_model->guardarPreferencias($this->input->post());
        echo json_encode($arrayDevolver);
    }

    public function guardarConfiguracionfacturas()
    {
        $arrayDevolver["info"] = $this->usuario_model->guardarConfiguracionfacturas($this->input->post());
        echo json_encode($arrayDevolver);
    }

    public function guardarCertificado()
    {
        //$this->check_openssl();
        $arrayDevolver["info"] = $this->usuario_model->guardarCertificado($this->input->post());
        echo json_encode($arrayDevolver);
    }

    public function borrarUsuario()
    {
        $arrayDevolver["info"] = $this->usuario_model->borrarUsuario($this->input->post('idUsuario'));
        echo json_encode($arrayDevolver);
    }

    public function trabajarcomoUsuario()
    {
        $arrayDevolver["info"] = $this->usuario_model->trabajarcomoUsuario($this->input->post('idUsuario'));
        echo json_encode($arrayDevolver);
    }

    public function volverUsuarioOriginal()
    {
        $arrayDevolver["info"] = $this->usuario_model->volverUsuarioOriginal();
        echo json_encode($arrayDevolver);
    }
    
    public function check_openssl() {
        // 1. Verificar la ruta del archivo
        $configPath = APPPATH . 'config/openssl_legacy.cnf'; 
        echo "Ruta esperada: " . $configPath . "<br>";

        if (!file_exists($configPath)) {
            die("❌ ERROR: El archivo .cnf no existe en esa ruta.");
        }

        // 2. Aplicar la configuración
        putenv("OPENSSL_CONF=$configPath");

        // 3. Verificar si la variable de entorno se grabó
        echo "Variable OPENSSL_CONF en sistema: " . getenv('OPENSSL_CONF') . "<br>";

        // 4. LA PRUEBA DE FUEGO: ¿Está disponible el algoritmo MD4 o RC2?
        // Estos algoritmos SOLO están en el Legacy Provider en OpenSSL 3.
        $md_methods = openssl_get_md_methods();
        $cipher_methods = openssl_get_cipher_methods();

        $hasLegacyMD = in_array('md4', $md_methods) || in_array('MD4', $md_methods);
        $hasLegacyCipher = in_array('rc2-cbc', $cipher_methods);

        echo "<h3>Resultados:</h3>";

        if ($hasLegacyMD || $hasLegacyCipher) {
            echo "<b style='color:green;'>✅ ÉXITO: El Legacy Provider está CARGADO correctamente.</b><br>";
            echo "Algoritmos antiguos detectados (ej. MD4 o RC2).";
        } else {
            echo "<b style='color:red;'>❌ FALLO: El Legacy Provider NO está activo.</b><br>";
            echo "PHP sigue usando la configuración por defecto del sistema.";
            
            // Mostrar error de OpenSSL si existe
            while ($msg = openssl_error_string()) {
                echo "<br>Error OpenSSL: " . $msg;
            }
        }
        $ciphers = openssl_get_cipher_methods();
        $legacy_ciphers = ['rc2-cbc', 'des-ede3-cbc', 'rc4'];

        foreach ($legacy_ciphers as $check) {
            if (in_array(strtolower($check), $ciphers)) {
                echo "✅ Cifrado detectado: $check <br>";
            } else {
                echo "❌ Cifrado NO detectado: $check <br>";
            }
        }
        
        // Opcional: ver todos los métodos cargados (solo para curiosidad)
         print_r($md_methods);


        /*$asn1 = new ASN1();
        $decoded = $asn1->decodeBER($p12_content);

        echo "<pre>";
        print_r($decoded);
        echo "</pre>";*/
        
    }

}

?>