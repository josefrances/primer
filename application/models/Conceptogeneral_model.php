<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class conceptogeneral_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }



   
     //Devuelve todos los usuarios con paginado
    public function listadoPaginado($datosDatatable)
    {
        $condicionTitulo = "";
        $condicionClientesUsuario = "";
        $condicionPrecio = "";


        if (isset($datosDatatable["titulo"]) && trim($datosDatatable["titulo"]) != "")
        {
            $condicionTitulo = ' AND titulo LIKE "%' . $datosDatatable["titulo"] . '%"';
        }
        if (isset($datosDatatable["precio"]) && trim($datosDatatable["precio"]) != "")
        {
            $condicionPrecio = ' AND id LIKE "%' . $datosDatatable["precio"] . '%"';
        }

        if ( $this->session->userdata("usuario")["rol"] != "administrador" ){ // Si no es admistrador se filtran por clientes del usuario 

            if (isset($this->session->userdata("usuario")["trabajarComo"]) && trim($this->session->userdata("usuario")["trabajarComo"]) != "") { //Si tiene variables de cliente de cliente

                $condicionClientesUsuario = ' AND idUsuario = "' . $this->session->userdata("usuario")["trabajarComo"] . '"';
            }
            else{
                $condicionClientesUsuario = ' AND idUsuario = "' . $this->session->userdata("usuario")["id"] . '"';
            }
        }
        $ordenado="";
        if (isset($datosDatatable["order"]) && count($datosDatatable["order"]) > 0) {
            foreach ($datosDatatable["order"] as $key => $campoOrdenar) {

                if (isset($datosDatatable["columns"][$campoOrdenar["column"]]) && $datosDatatable["columns"][$campoOrdenar["column"]]["orderable"]) {

                    $nombreColumna = $datosDatatable["columns"][$campoOrdenar["column"]]["name"];
                    $ordenado .= $nombreColumna . " " . $campoOrdenar["dir"] . ",";

                }
            }
            if ($ordenado != "") {

                $ordenado = "ORDER BY " . $ordenado;
                $ordenado = trim($ordenado, ",");

            }   
        }
        $sql = "SELECT
                        id,
                        titulo,
                        precio,
                        idUsuario
                FROM
                        conceptosgenerales
                WHERE 1 = 1
                
                " . $condicionTitulo . "
                " . $condicionClientesUsuario . "
                " . $condicionPrecio . "
                " . $ordenado;

        $sqlCount = "SELECT COUNT(*) as cuantos FROM (" . $sql . ") AS cuenta";

        $resultadoCount = $this->db->query($sqlCount);

        $cuantos = $resultadoCount->row_array();

        $iTotalRecords = $cuantos["cuantos"];

        $records = array();
        $records["data"] = array();

        $iDisplayStart = 0;
        $iDisplayLength = 10;
        
        $iDisplayLength = intval($datosDatatable["length"]);
        $iDisplayLength = $iDisplayLength < 0 ? $iTotalRecords : $iDisplayLength;
        $iDisplayStart = intval($datosDatatable["start"]);
        $sEcho = intval($datosDatatable["draw"]);
        
        $end = $iDisplayStart + $iDisplayLength;
        $end = $end > $iTotalRecords ? $iTotalRecords : $end;


        $sql .= " LIMIT " . $iDisplayStart . ", " . $iDisplayLength;

        $resultado = $this->db->query($sql);

        if ($resultado->num_rows() > 0) {

            foreach ($resultado->result_array() as $key => $valor) {

                $idConceptoCifrado=cifrarAES($valor["id"]);

                $botonEditar = '<button type="button" class="btn btn-info btn-sm btn-view-conceptogeneral" style="margin-right:5px;font-size:16px;" value="' . $idConceptoCifrado . '" data-toggle="modal" data-backdrop="static" data-keyboard="false" data-target="#modal_conceptogeneral" title="EDITAR"><i class="fas fa-pencil-alt"></i></button><button class="btn btn-danger btn-sm btn-borrar-conceptogeneral" value="' . $idConceptoCifrado . '" style="font-size:16px;" title="BORRAR"><i class="fas fa-trash-alt"></i></button>';

                $records["data"][] = array
                    (
                    "titulo" => $valor["titulo"],
                    "precio" => number_format($valor["precio"],2,',','.')." €",
                    "idUsuario" => $valor["idUsuario"],
                    "acciones" => $botonEditar
                );
            }
        }

        //$records["draw"] = $sEcho;
        $records["recordsTotal"] = $iTotalRecords;
        $records["recordsFiltered"] = $iTotalRecords;

        return $records;

    }


    public function dameDatosConceptogeneral($idConceptoCifrado)
    {

        $arrayDevolver = array();
        
        $idConcepto=descifrarAES($idConceptoCifrado);

        $sql = "SELECT * from conceptosgenerales WHERE id = '" . $idConcepto . "'";
        $resultado = $this->db->query($sql);

        if ($resultado->num_rows() > 0)
        {
            $arrayDevolver["datosConceptogeneral"] = $resultado->result_array();
        }

        return $arrayDevolver;

    }

    public function guardarConceptogeneral($datos)
    {

        $arrayDevolver["estado"] = "KO";
        $datos["idUsuario"]=$this->session->userdata("usuario")["id"];

        if ($datos["id"] == "") //Inserción
        {   
            
            $this->db->insert("conceptosgenerales", $datos);

            if ($this->db->affected_rows() > 0)
            {
                $arrayDevolver["idDeConceptoInsertado"] = $this->db->insert_id();
                $arrayDevolver["accion"] = "insercion";
                $arrayDevolver["estado"] = "OK";
            }
            
        }
        else //Actualización
        {

            $idConcepto=descifrarAES($datos["id"]);
            unset($datos['id']);

            $this->db->where("id", $idConcepto);
            $this->db->update("conceptosgenerales", $datos);
            if ($this->db->affected_rows() > 0)
            {
                $arrayDevolver["idDeConceptoInsertado"] = 0;
                $arrayDevolver["estado"] = "OK";
            }

        }

        return $arrayDevolver;

    }


    public function borrarConceptogeneral($idConceptoCifrado = 0)
    {

        $arrayDevolver["estado"] = "KO";
        $idConcepto=descifrarAES($idConceptoCifrado);

        if ($idConcepto != 0)
        {
            $this->db->where("id", $idConcepto);
            $this->db->delete("conceptosgenerales");


            if ($this->db->affected_rows() > 0){
                $arrayDevolver["estado"] = "OK";
            }
            
           
        }
        
        return $arrayDevolver;

    }


}