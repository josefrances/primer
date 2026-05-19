<?php

defined('BASEPATH') OR exit('No direct script access allowed');


class Facturas extends MY_Controller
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
        $data["datosClientes"] = $this->cliente_model->dameDatosClientes( );
        cargaVistas('facturas',$data);
    }

    public function listadoPaginado()
    {
        $datosDatatable = $this->input->post();
        $records = $this->factura_model->listadoPaginado($datosDatatable);

        echo json_encode($records);

    }

    public function modalFactura()
    {
        $idFactura = $this->input->post('idFactura');

        $data["datosFactura"] = $this->factura_model->dameDatosFactura( $idFactura );
        $data["datosClientes"] = $this->cliente_model->dameDatosClientes( );
        $this->load->view("modales/modal_factura", $data);

    }
    public function modalFacturaEmails()
    {
        $idFactura = $this->input->post('idFactura');

        $data["datosFactura"] = $this->factura_model->dameDatosFactura( $idFactura );
        $data["datosClientes"] = $this->cliente_model->dameDatosClientes( );
        $this->load->view("modales/modal_facturaEmails", $data);

    }
    public function guardarFactura()
    {
        $arrayDevolverGUARDAR["info"] = $this->factura_model->guardarFactura($this->input->post());
        $idFactura="";

        if($arrayDevolverGUARDAR["info"]["idDeFacturaInsertada"]!=""){
            $idFactura=$arrayDevolverGUARDAR["info"]["idDeFacturaInsertada"];
            $arrayDevolver["info"] = $this->factura_model->altaFactura($idFactura);
        }

        if($arrayDevolverGUARDAR["info"]["idDeFacturaModificada"]!=""){
            $idFactura=$arrayDevolverGUARDAR["info"]["idDeFacturaModificada"];
            $arrayDevolver["info"] = $this->factura_model->modificarFactura($idFactura);
        }
        
        $enviarEmail=$this->input->post("enviarEmail");
        if($enviarEmail=='1'){
            $sql = "SELECT * from usuarios where id='".$this->session->userdata('usuario')['id']."'";
            $resultado = $this->db->query($sql)->result_array();
            $plantillaFactura=$resultado[0]["plantillaFactura"];
            $idFacturaCifrada=cifrarAES($idFactura."-".$this->session->userdata('usuario')['id']);//$this->input->post("idFactura");
            $this->factura_model->enviarFacturaPorEmail($idFacturaCifrada, $plantillaFactura);
            $arrayDevolverGUARDAR["info"]['enviar']="emailEnviado";
        }

        echo json_encode($arrayDevolverGUARDAR);

    }
     public function facturaEmail()
    {
        $idFacturaCifrada = $this->input->post('idFactura');
        $sql = "SELECT * from usuarios where id='".$this->session->userdata('usuario')['id']."'";
        $resultado = $this->db->query($sql)->result_array();
        $plantillaFactura=$resultado[0]["plantillaFactura"];
        
        $this->factura_model->enviarFacturaPorEmail($idFacturaCifrada, $plantillaFactura);
        $arrayDevolverGUARDAR["info"]['enviar']="emailEnviado";
        $arrayDevolverGUARDAR["info"]['estado']="OK";

        echo json_encode($arrayDevolverGUARDAR);

    }

    public function borrarFactura()
    {
//      $arrayDevolver["info"] = $this->factura_model->borrarFactura($this->input->post('idFactura'));
//      echo json_encode($arrayDevolver);
        $arrayDevolver["info"] = $this->factura_model->anularFactura($this->input->post('idFactura'));
        echo json_encode($arrayDevolver);
    }

    public function listadoOrdenesFacturaPaginado()
    {
        $datosDatatable = $this->input->post();
        $records = $this->factura_model->listadoOrdenesFacturaPaginado($datosDatatable);

        echo json_encode($records);

    }

    public function anadirOrdenFactura()
    {
        $arrayDevolver["info"] = $this->factura_model->anadirOrdenFactura( $this->input->post() );
        echo json_encode($arrayDevolver);
    }

    public function borrarOrdenFactura()
    {
        $arrayDevolver["info"] = $this->factura_model->borrarOrdenFactura( $this->input->post('idOrdenFactura') );
        echo json_encode($arrayDevolver);
    }

    public function altaFactura()
    {
        $arrayDevolver["info"] = $this->factura_model->altaFactura($this->input->post('idFactura'));
        echo json_encode($arrayDevolver);
    }
    public function modificarFactura()
    {
        $arrayDevolver["info"] = $this->factura_model->modificarFactura($this->input->post('idFactura'));
        echo json_encode($arrayDevolver);
    }
    public function anularFactura()
    {
        $arrayDevolver["info"] = $this->factura_model->anularFactura($this->input->post('idFactura'));
        echo json_encode($arrayDevolver);
    }    


    


}

?>